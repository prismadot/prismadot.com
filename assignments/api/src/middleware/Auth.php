<?php
/**
 * Middleware - Authentication
 */

namespace App\Middleware;

use App\Utils\JWT;
use App\Utils\Response;
use App\Utils\Logger;

class Auth
{
    public static function verify()
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? null;

        if (!$authHeader) {
            Response::error('Missing authorization header', 401);
        }

        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            Response::error('Invalid authorization header format', 401);
        }

        $token = $matches[1];

        try {
            $payload = JWT::decode($token);
            return $payload;
        } catch (\Exception $e) {
            Logger::error('JWT verification failed: ' . $e->getMessage());
            Response::error('Invalid or expired token', 401);
        }
    }

    public static function requireRole($role)
    {
        $user = self::verify();
        // Only admin can bypass role checks
        if ($user['role'] === 'admin') {
            return $user;
        }
        // For non-admin users, role must exactly match
        if ($user['role'] !== $role) {
            Response::error('Insufficient permissions', 403);
        }
        return $user;
    }
}
