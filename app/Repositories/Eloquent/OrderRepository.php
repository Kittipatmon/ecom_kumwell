<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class OrderRepository implements OrderRepositoryInterface
{
    public function all(): Collection
    {
        return Order::with('orderItems.product')->get();
    }

    public function find(int $id): ?Order
    {
        return Order::with('orderItems.product')->find($id);
    }

    public function findByNumber(string $orderNumber): ?Order
    {
        return Order::with('orderItems.product')->where('order_number', $orderNumber)->first();
    }

    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $order = $this->find($id);
        if ($order) {
            return $order->update(['status' => $status]);
        }
        return false;
    }
}
