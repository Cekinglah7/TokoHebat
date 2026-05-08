<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\AuthResource;
use App\Services\AuthService;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService) {
        $this->authService = $authService;
    }

    public function register(RegisterRequest $request) {
        $user = $this->authService->registerUser($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Registrasi berhasil',
            'data' => new UserResource($user)
        ], 201);
    }

    public function login(LoginRequest $request) {
        try {
            $result = $this->authService->loginUser($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Login berhasil',
                'data' => new UserResource($result['user']),
                'token' => $result['token']
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public function logout(Request $request) {
        $this->authService->logoutUser($request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil logout'
        ], 200);
    }
    
    public function me(Request $request) {
        return response()->json([
            'status' => 'success',
            'data' => new UserResource($request->user())
        ], 200);
    }
}