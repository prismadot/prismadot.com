<?php
/**
 * Authentication Controller
 */

namespace App\Controllers;

use App\Services\AuthService;
use App\Utils\Response;
use App\Utils\Logger;

class AuthController
{
    private $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function register()
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data || !isset($data['name'], $data['email'], $data['password'])) {
                Response::error('Missing required fields', 400);
            }

            $result = $this->authService->register(
                $data['name'],
                $data['email'],
                $data['password'],
                $data['role'] ?? 'student'
            );

            Response::success($result, 'User registered successfully', 201);
        } catch (\Exception $e) {
            Logger::error('Registration failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function login()
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data || !isset($data['email'], $data['password'])) {
                Response::error('Email and password are required', 400);
            }

            $result = $this->authService->login($data['email'], $data['password']);
            Response::success($result, 'Login successful');
        } catch (\Exception $e) {
            Logger::error('Login failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 401);
        }
    }

    public function logout()
    {
        try {
            $user = \App\Middleware\Auth::verify();
            Response::success(null, 'Logout successful');
        } catch (\Exception $e) {
            Response::error('Logout failed', 400);
        }
    }

    public function refreshToken()
    {
        try {
            $user = \App\Middleware\Auth::verify();
            $token = $this->authService->generateToken($user);
            Response::success(['token' => $token], 'Token refreshed successfully');
        } catch (\Exception $e) {
            Response::error('Token refresh failed', 401);
        }
    }
}
