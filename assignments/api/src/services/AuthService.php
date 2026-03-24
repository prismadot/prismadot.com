<?php
/**
 * Authentication Service
 */

namespace App\Services;

use App\Database\Database;
use App\Utils\JWT;
use App\Utils\UUID;
use App\Utils\Logger;

class AuthService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function register($name, $email, $password, $role = 'student')
    {
        // Check if user exists
        $existing = $this->db->fetch(
            'SELECT id FROM users WHERE email = ?',
            [$email]
        );

        if ($existing) {
            throw new \Exception('User already exists');
        }

        // Validate input
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email format');
        }

        if (strlen($password) < 6) {
            throw new \Exception('Password must be at least 6 characters');
        }

        // Hash password
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $userId = UUID::v4();

        // Insert user
        $this->db->execute(
            'INSERT INTO users (id, name, email, password_hash, role, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
            [$userId, $name, $email, $passwordHash, $role]
        );

        Logger::info("User registered: $email");

        // Generate token
        $token = $this->generateToken([
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'role' => $role
        ]);

        return [
            'user' => [
                'id' => $userId,
                'name' => $name,
                'email' => $email,
                'role' => $role
            ],
            'token' => $token
        ];
    }

    public function login($email, $password)
    {
        // Find user - select only needed columns
        $user = $this->db->fetch(
            'SELECT id, name, email, password_hash, role FROM users WHERE email = ?',
            [$email]
        );

        if (!$user) {
            throw new \Exception('Invalid credentials');
        }

        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            throw new \Exception('Invalid credentials');
        }

        Logger::info("User logged in: $email");

        // Generate token
        $token = $this->generateToken([
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ]);

        return [
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ],
            'token' => $token
        ];
    }

    public function generateToken($user)
    {
        return JWT::encode([
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ]);
    }
}
