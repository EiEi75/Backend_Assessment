<?php

namespace App\Services;

use App\Events\OrderConfirmed;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;
use DomainException;

class OrderService
{
    // Inject the Order repository.
    public function __construct(private OrderRepositoryInterface $orders) {}

    public function createOrder(User $user, array $itemsPayload): Order
    {
        return DB::transaction(function () use ($user, $itemsPayload) {
            $order = $this->orders->create([
                'user_id' => $user->id,
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $total = 0;
            $items = [];

            foreach ($itemsPayload as $it) {
                $product = Product::lockForUpdate()->findOrFail($it['product_id']);
                $qty = (int)$it['quantity'];
                if ($product->stock < $qty) {
                    throw new \DomainException("Insufficient stock for SKU {$product->sku}");
                }
                $price = $product->price;
                $subtotal = $price * $qty;

                $product->decrement('stock', $qty);

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }

            $this->orders->addItems($order, $items);
            $order->update(['total_amount' => $total]);

            return $order->fresh(['items.product']);
        });
    }

    public function listForUser(User $user, int $perPage = 15)
    {
        return $this->orders->forUserPaginate($user->id, $perPage);
    }

    public function updateStatus(Order $order, string $status): Order
    {
        $this->orders->updateStatus($order, $status);

        if ($status === 'confirmed') {
            event(new OrderConfirmed($order->fresh('items.product')));
        }

        return $order->fresh('items.product');
    }
}
