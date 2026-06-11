<?php

namespace App\Repositories\Mock;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MockOrderRepository implements OrderRepositoryInterface
{
    public function all(): Collection
    {
        return new Collection();
    }

    public function find(int $id): ?Order
    {
        return null;
    }

    public function findByNumber(string $orderNumber): ?Order
    {
        return null;
    }

    public function create(array $data): Order
    {
        $order = new Order($data);
        $order->id = 123;
        $order->order_number = $data['order_number'] ?? 'ORD-' . time();
        $order->exists = true;
        $order->setRelation('orderItems', new Collection());
        return $order;
    }

    public function updateStatus(int $id, string $status): bool
    {
        return true;
    }
}
