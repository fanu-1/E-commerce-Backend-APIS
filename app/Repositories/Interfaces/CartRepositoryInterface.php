<?php

namespace App\Repositories\Interfaces;

interface CartRepositoryInterface
{
    public function getCart(int $userId);
    public function addItem(int $userId, array $data);
    public function clearCart(int $userId);
}
