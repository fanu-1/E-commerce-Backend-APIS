<?php

namespace App\Repositories;

use App\Models\Cart;


class CartRepository implements Interfaces\CartRepositoryInterface
{
    public function getCart(int $userId)
    {
        return Cart::with('items.product')->where('user_id', $userId)->first();
    }

    public function addItem(int $userId, array $data)
    {
        $cart = Cart::firstOrCreate(['user_id' => $userId]);
        return $cart->items()->create($data);
    }

    public function clearCart(int $userId)
    {
        $cart = Cart::where('user_id', $userId)->first();
        if ($cart) {
            $cart->items()->delete();
        }
    }
}
