<?php

namespace App\Repositories;

use App\Models\User;
use App\Interfaces\AuthInterface;

class AuthRepository implements AuthInterface {
    public function createUser(array $data) {
        return User::create($data);
    }

    public function findByEmail(string $email) {
        return User::where('email', $email)->first();
    }
}