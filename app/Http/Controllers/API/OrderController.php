<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\{Order, OrderItem, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Complément (étape 18) – liste avec chargement eager (évite le N+1)
    public function index()
    {
        return OrderResource::collection(Order::with(['client', 'items.product'])->paginate(10));
    }

    // Étape 15 – création avec transaction
    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();
        DB::transaction(function () use ($data) {
            $order = Order::create([
                'client_id' => $data['client_id'],
                'total_amount' => 0,
                'status' => 'pending',
            ]);
            $total = 0;
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                ]);
                $total += $product->price * $item['quantity'];
            }
            $order->update(['total_amount' => $total]);
        });
        return response()->json(['message' => 'Order created successfully'], 201);
    }

    public function show(Order $order)
    {
        return new OrderResource($order->load(['client', 'items.product']));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,paid,shipped,cancelled',
        ]);
        $order->update($data);
        return new OrderResource($order->load(['client', 'items.product']));
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return response()->noContent();
    }
}
