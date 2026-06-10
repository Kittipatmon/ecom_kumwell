<?php

namespace App\Services;

use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class OrderService
{
    protected OrderRepositoryInterface $orderRepository;
    protected ProductRepositoryInterface $productRepository;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        ProductRepositoryInterface $productRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
    }

    public function getAllOrders(): Collection
    {
        return $this->orderRepository->all();
    }

    public function getOrderById(int $id): ?Order
    {
        return $this->orderRepository->find($id);
    }

    public function getOrderByNumber(string $orderNumber): ?Order
    {
        return $this->orderRepository->findByNumber($orderNumber);
    }

    /**
     * Place a new order with stock validation and calculations.
     *
     * @throws Exception
     */
    public function placeOrder(array $customerData, array $items): Order
    {
        return DB::transaction(function () use ($customerData, $items) {
            $totalAmount = 0;
            $itemsToCreate = [];

            // 1. Validate items and calculate total amount
            foreach ($items as $item) {
                $product = $this->productRepository->find($item['product_id']);

                if (!$product) {
                    throw new Exception("Product ID {$item['product_id']} not found.");
                }

                if ($product->stock < $item['quantity']) {
                    throw new Exception("Insufficient stock for product: {$product->name}. Requested: {$item['quantity']}, Available: {$product->stock}.");
                }

                $itemPrice = $product->price;
                $lineTotal = $itemPrice * $item['quantity'];
                $totalAmount += $lineTotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $itemPrice,
                ];
            }

            // 2. Generate unique order number
            $orderNumber = 'ORD-' . strtoupper(Str::random(10));

            // 3. Create order record
            $order = $this->orderRepository->create([
                'order_number' => $orderNumber,
                'customer_name' => $customerData['customer_name'],
                'customer_email' => $customerData['customer_email'],
                'customer_phone' => $customerData['customer_phone'] ?? null,
                'shipping_address' => $customerData['shipping_address'],
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            // 4. Create order items and decrement product stocks
            foreach ($itemsToCreate as $itemData) {
                $order->orderItems()->create($itemData);
                $this->productRepository->decreaseStock($itemData['product_id'], $itemData['quantity']);
            }

            return $order;
        });
    }

    public function updateOrderStatus(int $id, string $status): bool
    {
        $validStatuses = ['pending', 'paid', 'shipping', 'completed', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            throw new Exception("Invalid order status: {$status}");
        }

        return $this->orderRepository->updateStatus($id, $status);
    }
}
