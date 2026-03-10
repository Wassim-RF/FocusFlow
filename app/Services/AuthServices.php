<?php

namespace App\Services;

use App\Models\User;

class AuthServices {
    public function existeEmail(string $email) {
        return User::where('email' , $email)->exists();
    }

    public function createAccount(array $data) {
        return User::create($data);
    }
}