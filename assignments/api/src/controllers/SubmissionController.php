<?php
/**
 * Submission Controller
 */

namespace App\Controllers;

use App\Services\SubmissionService;
use App\Middleware\Auth;
use App\Utils\Response;
use App\Utils\Logger;
use App\Utils\RouteParams;

class SubmissionController
{
    private $submissionService;

    public function __construct()
    {
        $this->submissionService = new SubmissionService();
    }

    public function getAllSubmissions()
    {
        try {
            $user = Auth::verify();

            $page = $_GET['page'] ?? 1;
            $pageSize = $_GET['pageSize'] ?? 10;

            $result = $this->submissionService->getAllSubmissions(
                $page,
                $pageSize,
                $user['id'],
                $user['role']
            );

            Response::paginated(
                $result['submissions'],
                $result['total'],
                $page,
                $pageSize,
                'Submissions retrieved successfully'
            );
        } catch (\Exception $e) {
            Logger::error('Get all submissions failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function getSubmissionById()
    {
        try {
            Auth::verify();
            $id = RouteParams::get('id');

            if (!$id) {
                Response::error('Submission ID is required', 400);
                return;
            }

            $submission = $this->submissionService->getSubmissionById($id);
            if (!$submission) {
                Response::error('Submission not found', 404);
                return;
            }

            Response::success($submission, 'Submission retrieved successfully');
        } catch (\Exception $e) {
            Logger::error('Get submission failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function createSubmission()
    {
        try {
            $user = Auth::verify();
            $data = json_decode(file_get_contents('php://input'), true);

            if (!isset($data['assignmentId'])) {
                Response::error('Assignment ID is required', 400);
            }

            $submission = $this->submissionService->createSubmission(
                $data['assignmentId'],
                $user['id']
            );

            Response::success($submission, 'Submission created successfully', 201);
        } catch (\Exception $e) {
            Logger::error('Create submission failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function submitAssignment()
    {
        try {
            $user = Auth::verify();
            $submissionId = RouteParams::get('id');
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$submissionId) {
                Response::error('Submission ID is required', 400);
                return;
            }

            // Support both single fileUrl and multiple fileUrls
            $fileUrl = $data['fileUrl'] ?? null;
            $fileUrls = $data['fileUrls'] ?? null;

            $submission = $this->submissionService->submitAssignment(
                $submissionId,
                $user['id'],
                $fileUrl,
                $fileUrls,
                $data['studentComment'] ?? ''
            );

            Response::success($submission, 'Assignment submitted successfully');
        } catch (\Exception $e) {
            Logger::error('Submit assignment failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function updateSubmissionStatus()
    {
        try {
            $user = Auth::requireRole('admin');
            $submissionId = RouteParams::get('id');
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$submissionId || !isset($data['status'])) {
                Response::error('Submission ID and status are required', 400);
                return;
            }

            $submission = $this->submissionService->updateSubmissionStatus(
                $submissionId,
                $data['status'],
                $data['adminFeedback'] ?? '',
                $user['id']
            );

            Response::success($submission, 'Submission status updated successfully');
        } catch (\Exception $e) {
            Logger::error('Update submission status failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function deleteSubmission()
    {
        try {
            Auth::requireRole('admin');
            $id = RouteParams::get('id');

            if (!$id) {
                Response::error('Submission ID is required', 400);
                return;
            }

            $this->submissionService->deleteSubmission($id);
            Response::success(null, 'Submission deleted successfully');
        } catch (\Exception $e) {
            Logger::error('Delete submission failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }
}
