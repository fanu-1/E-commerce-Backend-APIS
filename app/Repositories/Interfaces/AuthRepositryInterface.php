<?php

namespace App\Repositries\Interfaces;

interface AuthRepositryInterface
{
    public function register(array $data);
    public function login(string $email);
    public function logout();
}
