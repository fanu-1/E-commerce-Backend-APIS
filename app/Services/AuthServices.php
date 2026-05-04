<?php

namespace App\Services;

use App\Repositories\AuthRepositry;

class AuthServices
{

    public function __construct(protected AuthRepositry $AuhRepo)
    {
        $this->AuhRepo = $AuhRepo;
    }

    public function register(array $data)
    {
        return $this->AuhRepo->register($data);
    }
    public function login(string $email)
    {
        return $this->AuhRepo->login($email);
    }
    public function logout()
    {
        return $this->AuhRepo->logout();
    }
}
