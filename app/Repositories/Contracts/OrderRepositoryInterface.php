<?php

namespace App\Repositories\Contracts;

use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?Order;

    public function findByNumber(string $orderNumber): ?Order;

    public function create(array $data): Order;

    public function updateStatus(int $id, string $status): bool;
}
