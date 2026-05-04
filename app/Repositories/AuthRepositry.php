<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\AuthRepositryInterface;

class AuthRepositry implements AuthRepositryInterface
{
    public function register(array $data)
    {
        return User::create($data);
    }

    public function login(string $email)
    {
        return User::where('email', $email)->first();
    }

    public function logout()
    {
        return auth()->user()->currentAccessToken()->delete();
    }
}
