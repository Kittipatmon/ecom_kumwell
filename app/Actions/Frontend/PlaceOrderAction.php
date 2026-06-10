<?php

namespace App\Actions\Frontend;

use App\Services\OrderService;
use App\Models\Order;

class PlaceOrderAction
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Coordinate placing an order.
     */
    public function execute(array $data): Order
    {
        $customerData = [
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'shipping_address' => $data['shipping_address'],
        ];

        $items = $data['items']; // array of ['product_id' => X, 'quantity' => Y]

        return $this->orderService->placeOrder($customerData, $items);
    }
}
