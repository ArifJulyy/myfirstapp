<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class UserService
{
    public function attemptLogin($email, $password)
    {
        return Auth::attempt(['email' => $email, 'password' => $password]);
    }
}
