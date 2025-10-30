<?php

namespace App\Repositories\Contracts;

use App\Models\Order;

interface OrderRepositoryInterface
{
    public function forUserPaginate(int $userId, int $perPage = 15);
    public function find(int $id): ?Order;
    public function create(array $data): Order;
    public function addItems(Order $order, array $items): void;
    public function updateStatus(Order $order, string $status): Order;
}
