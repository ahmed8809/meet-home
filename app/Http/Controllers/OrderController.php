<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusChange;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $order = Order::create([
                'customer_id' => $request->customer_id,
                'total_price' => 0
            ]);

            $totalPrice = 0;

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price
                ]);

                $totalPrice += $item['quantity'] * $product->price;
            }

            $order->update(['total_price' => $totalPrice]);

            OrderStatusChange::create([
                'order_id'   => $order->id,
                'status'     => 'pending',
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'message'      => 'Order created successfully',
                'order_id'     => $order->id,
                'total_price'  => $totalPrice,
                'status'       => 'pending'
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to create order',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $order = Order::findOrFail($orderId);

        OrderStatusChange::create([
            'order_id'   => $order->id,
            'status'     => $request->status,
            'created_at' => now()
        ]);

        return response()->json([
            'message'    => 'Order status updated successfully',
            'order_id'   => $order->id,
            'new_status' => $request->status
        ]);
    }
    public function getStatusHistory($orderId)
    {
        $order = Order::with(['statusChanges' => function ($query) {
            $query->orderBy('created_at', 'asc');
        }])->find($orderId);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        $history = $order->statusChanges->map(function ($statusChange) {
            $changedAt = $statusChange->created_at instanceof \Carbon\Carbon
                ? $statusChange->created_at
                : Carbon::parse($statusChange->created_at);

            return [
                'status' => $statusChange->status,
                'changed_at' => $changedAt->toDateTimeString(),
            ];
        });

        return response()->json([
            'order_id' => $order->id,
            'status_history' => $history
        ]);
}

}
