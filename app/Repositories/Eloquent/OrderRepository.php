<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface
{
    public function forUserPaginate(int $userId, int $perPage = 15)
    {
        return Order::with('items.product')->where('user_id', $userId)->latest()->paginate($perPage);
    }
    public function find(int $id): ?Order
    {
        return Order::with('items.product')->find($id);
    }
    public function create(array $data): Order
    {
        return Order::create($data);
    }
    public function addItems(Order $order, array $items): void
    {
        $order->items()->createMany($items);
    }
    public function updateStatus(Order $order, string $status): Order
    {
        $order->update(['status' => $status]);
        return $order->fresh('items.product');
    }
}
