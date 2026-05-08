<?php

namespace App\Services;

use App\Interfaces\AuthInterface;
use Illuminate\Support\Facades\Hash;
use Exception;

class AuthService {
    
    protected $authRepo;

    public function __construct(AuthInterface $authRepo) {
        $this->authRepo = $authRepo;
    }

    public function registerUser(array $data) {
        $data['password'] = Hash::make($data['password']);
        return $this->authRepo->createUser($data);
    }

    public function loginUser(array $credentials) {
        $user = $this->authRepo->findByEmail($credentials['email']);

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw new Exception("Email atau Password salah.");
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function logoutUser($user) {
        $user->currentAccessToken()->delete();
    }
}