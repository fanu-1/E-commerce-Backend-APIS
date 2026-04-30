<?php

namespace App\Services;

use App\Repositories\CartRepository;


class CartService
{
    protected $cartRepository;

    public function __construct(CartRepository $cartRepository)
    {
        $this->cartRepository = $cartRepository;
    }

    public function getCart(int $userId)
    {
        return $this->cartRepository->getCart($userId);
    }

    public function addItem(int $userId, array $data)
    {
        return $this->cartRepository->addItem($userId, $data);
    }

    public function clearCart(int $userId)
    {
        $this->cartRepository->clearCart($userId);
    }
}
