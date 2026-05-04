<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderService
{

    public function placeOrder($userId)
    {
        return DB::transaction(function () use ($userId) {
            $cart = Cart::with('items.product')->where('user_id', $userId)->firstOrFail();

            if (!$cart || $cart->items->isEmpty()) {
               return response()->json(['success' => false, 'message' => 'Cart is empty'], 400);
            }

            $total = 0;
            foreach ($cart->items as $item) {
                $total += $item->quantity * $item->product->price;
            }

            $order = Order::create([
                'user_id' => $userId,
                'total_price' => $total,
                'status' => 'pending',
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }
            $cart->items()->delete();

            return $order->load('items');
        });
    }
}
