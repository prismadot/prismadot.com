<?php
/**
 * User Controller
 */

namespace App\Controllers;

use App\Services\UserService;
use App\Middleware\Auth;
use App\Utils\Response;
use App\Utils\Logger;
use App\Utils\RouteParams;

class UserController
{
    private $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    public function getProfile()
    {
        try {
            $user = Auth::verify();
            $userData = $this->userService->getUserById($user['id']);
            Response::success($userData, 'Profile retrieved successfully');
        } catch (\Exception $e) {
            Logger::error('Get profile failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function getAllUsers()
    {
        try {
            Auth::requireRole('admin');
            
            $page = $_GET['page'] ?? 1;
            $pageSize = $_GET['pageSize'] ?? 10;

            $result = $this->userService->getAllUsers($page, $pageSize);
            Response::paginated(
                $result['users'],
                $result['total'],
                $page,
                $pageSize,
                'Users retrieved successfully'
            );
        } catch (\Exception $e) {
            Logger::error('Get all users failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function createUser()
    {
        try {
            Auth::requireRole('admin');
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data || !isset($data['name'], $data['email'], $data['password'])) {
                Response::error('Missing required fields: name, email, password', 400);
            }

            $result = $this->userService->createUser(
                $data['name'],
                $data['email'],
                $data['password'],
                $data['role'] ?? 'student'
            );

            Response::success($result, 'User created successfully', 201);
        } catch (\Exception $e) {
            Logger::error('Create user failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function getUserById()
    {
        try {
            Auth::verify();
            $id = RouteParams::get('id');
            if (!$id) {
                Response::error('User ID is required', 400);
                return;
            }

            $user = $this->userService->getUserById($id);
            if (!$user) {
                Response::error('User not found', 404);
                return;
            }

            Response::success($user, 'User retrieved successfully');
        } catch (\Exception $e) {
            Logger::error('Get user by ID failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function updateUser()
    {
        try {
            $currentUser = Auth::verify();
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = RouteParams::get('id');

            if (!$userId) {
                Response::error('User ID is required', 400);
                return;
            }

            if ($currentUser['id'] !== $userId && $currentUser['role'] !== 'admin') {
                Response::error('Insufficient permissions', 403);
                return;
            }

            $updated = $this->userService->updateUser($userId, $data);
            Response::success($updated, 'User updated successfully');
        } catch (\Exception $e) {
            Logger::error('Update user failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function deleteUser()
    {
        try {
            Auth::requireRole('admin');
            $userId = RouteParams::get('id');

            if (!$userId) {
                Response::error('User ID is required', 400);
                return;
            }

            $this->userService->deleteUser($userId);
            Response::success(null, 'User deleted successfully');
        } catch (\Exception $e) {
            Logger::error('Delete user failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }
}
