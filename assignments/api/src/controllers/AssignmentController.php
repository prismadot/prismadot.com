<?php
/**
 * Assignment Controller
 */

namespace App\Controllers;

use App\Services\AssignmentService;
use App\Middleware\Auth;
use App\Utils\Response;
use App\Utils\Logger;
use App\Utils\RouteParams;

class AssignmentController
{
    private $assignmentService;

    public function __construct()
    {
        $this->assignmentService = new AssignmentService();
    }

    public function getAllAssignments()
    {
        try {
            Auth::verify();

            $page = $_GET['page'] ?? 1;
            $pageSize = $_GET['pageSize'] ?? 10;

            $result = $this->assignmentService->getAllAssignments($page, $pageSize);
            Response::paginated(
                $result['assignments'],
                $result['total'],
                $page,
                $pageSize,
                'Assignments retrieved successfully'
            );
        } catch (\Exception $e) {
            Logger::error('Get all assignments failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function getAssignmentById()
    {
        try {
            Auth::verify();
            $id = RouteParams::get('id');

            if (!$id) {
                Response::error('Assignment ID is required', 400);
                return;
            }

            $assignment = $this->assignmentService->getAssignmentById($id);
            if (!$assignment) {
                Response::error('Assignment not found', 404);
                return;
            }

            Response::success($assignment, 'Assignment retrieved successfully');
        } catch (\Exception $e) {
            Logger::error('Get assignment failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function createAssignment()
    {
        try {
            $user = Auth::requireRole('admin');
            $data = json_decode(file_get_contents('php://input'), true);

            if (!isset($data['title'], $data['deadline'])) {
                Response::error('Title and deadline are required', 400);
            }

            $assignment = $this->assignmentService->createAssignment(
                $data['title'],
                $data['description'] ?? '',
                $data['deadline'],
                $user['id'],
                $data['studentIds'] ?? [],
                $data['fileUrl'] ?? null
            );

            Response::success($assignment, 'Assignment created successfully', 201);
        } catch (\Exception $e) {
            Logger::error('Create assignment failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function updateAssignment()
    {
        try {
            Auth::requireRole('admin');
            $data = json_decode(file_get_contents('php://input'), true);
            $id = RouteParams::get('id');

            if (!$id) {
                Response::error('Assignment ID is required', 400);
                return;
            }

            $updated = $this->assignmentService->updateAssignment($id, $data);
            Response::success($updated, 'Assignment updated successfully');
        } catch (\Exception $e) {
            Logger::error('Update assignment failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function deleteAssignment()
    {
        try {
            Auth::requireRole('admin');
            $id = RouteParams::get('id');

            if (!$id) {
                Response::error('Assignment ID is required', 400);
                return;
            }

            $this->assignmentService->deleteAssignment($id);
            Response::success(null, 'Assignment deleted successfully');
        } catch (\Exception $e) {
            Logger::error('Delete assignment failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }
}
