<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(\App\Services\CartService $cartService)
    {
        $this->cartService = $cartService;
    }



    public function show($userId)
    {
        $cart = $this->cartService->getCart($userId);
        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }
        return response()->json($cart);
    }

    public function addItem(Request $request, $userId)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric',
        ]);

        $item = $this->cartService->addItem($userId, $data);
        return response()->json($item, 201);
    }

    public function clear($userId)
    {
        $this->cartService->clearCart($userId);
        return response()->json(['message' => 'Cart cleared successfully']);
    }
}
