<?php
/**
 * Submission Service
 */

namespace App\Services;

use App\Database\Database;
use App\Utils\UUID;

class SubmissionService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAllSubmissions($page = 1, $pageSize = 10, $userId = null, $userRole = null)
    {
        $offset = ($page - 1) * $pageSize;

        // Use legacy column only - submitted_file_urls will be added in a migration
        $query = 'SELECT s.id, s.student_id, s.assignment_id, s.submitted_file_url, s.student_comment, s.status, s.submission_date, s.admin_feedback, s.reviewed_by, s.reviewed_at, s.created_at, s.updated_at, u.name as student_name, a.title as assignment_title FROM submissions s JOIN users u ON s.student_id = u.id JOIN assignments a ON s.assignment_id = a.id';
        $params = [];

        if ($userRole === 'student') {
            $query .= ' WHERE s.student_id = ?';
            $params[] = $userId;
        }

        $query .= ' ORDER BY s.created_at DESC LIMIT ? OFFSET ?';
        $params[] = $pageSize;
        $params[] = $offset;

        $countQuery = 'SELECT COUNT(*) as count FROM submissions';
        if ($userRole === 'student') {
            $countQuery .= ' WHERE student_id = ?';
            $total = $this->db->fetch($countQuery, [$userId]);
        } else {
            $total = $this->db->fetch($countQuery);
        }

        $submissions = $this->db->fetchAll($query, $params);
        
        // Convert snake_case to camelCase for frontend compatibility
        $submissions = array_map(function($s) {
            return $this->convertToCamelCase($s);
        }, $submissions);
        
        \App\Utils\Logger::info("getAllSubmissions for user $userId (role: $userRole): found " . count($submissions) . " submissions");

        return [
            'submissions' => $submissions,
            'total' => $total['count'] ?? 0
        ];
    }

    private function convertToCamelCase($data)
    {
        $result = [];
        foreach ($data as $key => $value) {
            // Convert snake_case to camelCase
            $camelKey = preg_replace_callback('/_([a-z])/', function($matches) {
                return strtoupper($matches[1]);
            }, $key);
            
            // Parse JSON arrays if they are JSON strings
            if ($camelKey === 'submittedFileUrls' && is_string($value) && !empty($value)) {
                try {
                    $decoded = json_decode($value, true);
                    if (is_array($decoded)) {
                        $result[$camelKey] = $decoded;
                    } else {
                        $result[$camelKey] = $value;
                    }
                } catch (\Exception $e) {
                    $result[$camelKey] = $value;
                }
            } else {
                $result[$camelKey] = $value;
            }
        }
        return $result;
    }

    public function getSubmissionById($submissionId)
    {
        // Use legacy column only - submitted_file_urls will be added in a migration
        $submission = $this->db->fetch(
            'SELECT s.id, s.student_id, s.assignment_id, s.submitted_file_url, s.student_comment, s.status, s.submission_date, s.admin_feedback, s.reviewed_by, s.reviewed_at, s.created_at, s.updated_at, u.name as student_name, a.title as assignment_title FROM submissions s JOIN users u ON s.student_id = u.id JOIN assignments a ON s.assignment_id = a.id WHERE s.id = ?',
            [$submissionId]
        );
        
        if ($submission) {
            $submission = $this->convertToCamelCase($submission);
        }
        
        return $submission;
    }

    public function createSubmission($assignmentId, $studentId)
    {
        $submissionId = UUID::v4();

        $this->db->execute(
            'INSERT INTO submissions (id, student_id, assignment_id, status, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())',
            [$submissionId, $studentId, $assignmentId, 'Pending']
        );

        return $this->getSubmissionById($submissionId);
    }

    public function submitAssignment($submissionId, $studentId, $fileUrl = null, $fileUrls = null, $studentComment = '')
    {
        // Support both single file and multiple files
        $fileUrlsJson = null;
        $singleFileUrl = $fileUrl;
        
        if ($fileUrls && is_array($fileUrls) && count($fileUrls) > 0) {
            // Multiple files provided - store as JSON array
            $fileUrlsJson = json_encode($fileUrls);
            $singleFileUrl = $fileUrls[0]; // Keep first file in legacy column for backward compatibility
        } elseif ($fileUrl) {
            // Single file provided - store in both columns
            $fileUrlsJson = json_encode([$fileUrl]);
            $singleFileUrl = $fileUrl;
        }

        // Try to update with the new column, fall back to legacy if column doesn't exist
        try {
            $this->db->execute(
                'UPDATE submissions SET submitted_file_url = ?, submitted_file_urls = ?, student_comment = ?, status = ?, submission_date = NOW(), updated_at = NOW() WHERE id = ? AND student_id = ?',
                [$singleFileUrl, $fileUrlsJson, $studentComment, 'Completed', $submissionId, $studentId]
            );
        } catch (\Exception $e) {
            // If column doesn't exist, fall back to legacy single file column
            if (strpos($e->getMessage(), 'submitted_file_urls') !== false || strpos($e->getMessage(), '1054') !== false) {
                \App\Utils\Logger::warning('submitted_file_urls column not found, using legacy single file column');
                $this->db->execute(
                    'UPDATE submissions SET submitted_file_url = ?, student_comment = ?, status = ?, submission_date = NOW(), updated_at = NOW() WHERE id = ? AND student_id = ?',
                    [$singleFileUrl, $studentComment, 'Completed', $submissionId, $studentId]
                );
            } else {
                throw $e;
            }
        }

        return $this->getSubmissionById($submissionId);
    }

    public function updateSubmissionStatus($submissionId, $status, $adminFeedback = '', $reviewedBy = null)
    {
        $this->db->execute(
            'UPDATE submissions SET status = ?, admin_feedback = ?, reviewed_by = ?, reviewed_at = NOW(), updated_at = NOW() WHERE id = ?',
            [$status, $adminFeedback, $reviewedBy, $submissionId]
        );

        return $this->getSubmissionById($submissionId);
    }

    public function deleteSubmission($submissionId)
    {
        $this->db->execute('DELETE FROM submissions WHERE id = ?', [$submissionId]);
    }
}
