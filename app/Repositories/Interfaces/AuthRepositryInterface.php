<?php

namespace App\Repositories\Interfaces;

interface AuthRepositryInterface
{
    public function register(array $data);
    public function login(string $email);
    public function logout();
}
