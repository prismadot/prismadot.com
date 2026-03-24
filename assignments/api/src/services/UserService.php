<?php
/**
 * User Service
 */

namespace App\Services;

use App\Database\Database;
use App\Utils\UUID;

class UserService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAllUsers($page = 1, $pageSize = 10)
    {
        $offset = ($page - 1) * $pageSize;

        $total = $this->db->fetch('SELECT COUNT(*) as count FROM users');
        $total = $total['count'] ?? 0;

        $users = $this->db->fetchAll(
            'SELECT id, name, email, role, created_at, updated_at FROM users LIMIT ? OFFSET ?',
            [$pageSize, $offset]
        );

        return [
            'users' => $users,
            'total' => $total
        ];
    }

    public function getUserById($userId)
    {
        return $this->db->fetch(
            'SELECT id, name, email, role, created_at, updated_at FROM users WHERE id = ?',
            [$userId]
        );
    }

    public function createUser($name, $email, $password, $role = 'student')
    {
        // Check if user already exists
        $existing = $this->db->fetch(
            'SELECT id FROM users WHERE email = ?',
            [$email]
        );

        if ($existing) {
            throw new \Exception('User with this email already exists');
        }

        // Validate input
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email format');
        }

        if (strlen($password) < 6) {
            throw new \Exception('Password must be at least 6 characters');
        }

        if (!in_array($role, ['student', 'admin'])) {
            throw new \Exception('Invalid role');
        }

        // Hash password
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $userId = UUID::v4();

        // Insert user
        $this->db->execute(
            'INSERT INTO users (id, name, email, password_hash, role, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
            [$userId, $name, $email, $passwordHash, $role]
        );

        return $this->getUserById($userId);
    }

    public function updateUser($userId, $data)
    {
        $updates = [];
        $params = [];

        if (isset($data['name'])) {
            $updates[] = 'name = ?';
            $params[] = $data['name'];
        }

        if (isset($data['email'])) {
            $updates[] = 'email = ?';
            $params[] = $data['email'];
        }

        if (isset($data['password'])) {
            $updates[] = 'password_hash = ?';
            $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        if (empty($updates)) {
            return $this->getUserById($userId);
        }

        $updates[] = 'updated_at = NOW()';
        $params[] = $userId;

        $sql = 'UPDATE users SET ' . implode(', ', $updates) . ' WHERE id = ?';
        $this->db->execute($sql, $params);

        return $this->getUserById($userId);
    }

    public function deleteUser($userId)
    {
        $this->db->execute('DELETE FROM users WHERE id = ?', [$userId]);
    }
}
