<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderCreateRequest;
use App\Http\Requests\OrderStatusUpdateRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $service) {}

    public function store(OrderCreateRequest $request)
    {
        try {
            $order = $this->service->createOrder($request->user(), $request->validated()['items']);
            return new OrderResource($order->load('items.product'));
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function index(Request $request)
    {
        $per = (int)($request->get('per_page', 15));
        $orders = $this->service->listForUser($request->user(), $per);
        return OrderResource::collection($orders);
    }

    public function updateStatus(OrderStatusUpdateRequest $request, int $id)
    {
        $order = Order::findOrFail($id);
        $order = $this->service->updateStatus($order, $request->validated()['status']);
        return new OrderResource($order);
    }
}
