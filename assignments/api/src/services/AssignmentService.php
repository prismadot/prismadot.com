<?php
/**
 * Assignment Service
 */

namespace App\Services;

use App\Database\Database;
use App\Utils\UUID;

class AssignmentService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAllAssignments($page = 1, $pageSize = 10)
    {
        $offset = ($page - 1) * $pageSize;

        $total = $this->db->fetch('SELECT COUNT(*) as count FROM assignments');
        $total = $total['count'] ?? 0;

        $assignments = $this->db->fetchAll(
            'SELECT a.*, u.name as created_by_name FROM assignments a JOIN users u ON a.created_by = u.id ORDER BY a.deadline DESC LIMIT ? OFFSET ?',
            [$pageSize, $offset]
        );

        foreach ($assignments as &$assignment) {
            $assignment = $this->convertToCamelCase($assignment);
            $assignment['students'] = $this->getAssignmentStudents($assignment['id']);
            // Extract fileId from fileUrl if it exists
            $assignment['fileId'] = $this->extractFileId($assignment['fileUrl'] ?? null);
        }

        return [
            'assignments' => $assignments,
            'total' => $total
        ];
    }

    public function getAssignmentById($assignmentId)
    {
        $assignment = $this->db->fetch(
            'SELECT a.*, u.name as created_by_name FROM assignments a JOIN users u ON a.created_by = u.id WHERE a.id = ?',
            [$assignmentId]
        );

        if ($assignment) {
            $assignment = $this->convertToCamelCase($assignment);
            $assignment['students'] = $this->getAssignmentStudents($assignmentId);
            // Extract fileId from fileUrl if it exists
            $assignment['fileId'] = $this->extractFileId($assignment['fileUrl'] ?? null);
        }

        return $assignment;
    }

    public function createAssignment($title, $description, $deadline, $createdBy, $studentIds = [], $fileUrl = null)
    {
        $assignmentId = UUID::v4();

        // Convert ISO 8601 datetime to MySQL format
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $deadline)) {
            // Remove the 'Z' and milliseconds if present
            $deadline = preg_replace('/\.\d+Z?$/', '', $deadline);
            $deadline = str_replace('T', ' ', $deadline);
        }

        \App\Utils\Logger::info("Creating assignment: $title with " . count($studentIds) . " students");

        $this->db->beginTransaction();

        try {
            $this->db->execute(
                'INSERT INTO assignments (id, title, description, deadline, file_url, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())',
                [$assignmentId, $title, $description, $deadline, $fileUrl, $createdBy]
            );

            // Assign to students
            foreach ($studentIds as $studentId) {
                $this->db->execute(
                    'INSERT INTO assignment_students (id, assignment_id, student_id, created_at) VALUES (?, ?, ?, NOW())',
                    [UUID::v4(), $assignmentId, $studentId]
                );

                // Create submission record
                $this->db->execute(
                    'INSERT INTO submissions (id, student_id, assignment_id, status, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())',
                    [UUID::v4(), $studentId, $assignmentId, 'Pending']
                );
            }

            $this->db->commit();

            return $this->getAssignmentById($assignmentId);
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updateAssignment($assignmentId, $data)
    {
        $updates = [];
        $params = [];

        if (isset($data['title'])) {
            $updates[] = 'title = ?';
            $params[] = $data['title'];
        }

        if (isset($data['description'])) {
            $updates[] = 'description = ?';
            $params[] = $data['description'];
        }

        if (isset($data['deadline'])) {
            $deadline = $data['deadline'];
            // Convert ISO 8601 datetime to MySQL format
            if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $deadline)) {
                $deadline = preg_replace('/\.\d+Z?$/', '', $deadline);
                $deadline = str_replace('T', ' ', $deadline);
            }
            $updates[] = 'deadline = ?';
            $params[] = $deadline;
        }

        if (isset($data['fileUrl'])) {
            $updates[] = 'file_url = ?';
            $params[] = $data['fileUrl'];
        }

        if (!empty($updates)) {
            $updates[] = 'updated_at = NOW()';
            $params[] = $assignmentId;

            $sql = 'UPDATE assignments SET ' . implode(', ', $updates) . ' WHERE id = ?';
            $this->db->execute($sql, $params);
        }

        return $this->getAssignmentById($assignmentId);
    }

    public function deleteAssignment($assignmentId)
    {
        $this->db->execute('DELETE FROM assignments WHERE id = ?', [$assignmentId]);
    }

    private function convertToCamelCase($data)
    {
        $result = [];
        foreach ($data as $key => $value) {
            // Convert snake_case to camelCase
            $camelKey = preg_replace_callback('/_([a-z])/', function($matches) {
                return strtoupper($matches[1]);
            }, $key);
            $result[$camelKey] = $value;
        }
        return $result;
    }

    private function getAssignmentStudents($assignmentId)
    {
        return $this->db->fetchAll(
            'SELECT u.id, u.name, u.email FROM users u JOIN assignment_students a ON u.id = a.student_id WHERE a.assignment_id = ?',
            [$assignmentId]
        );
    }

    /**
     * Extract file ID from fileUrl
     * Examples:
     * - /api/files/12345678 -> 12345678
     * - /uploads/12345678.pdf -> 12345678
     */
    private function extractFileId($fileUrl)
    {
        if (empty($fileUrl)) {
            return null;
        }

        // Try to extract from /api/files/{fileId} format
        if (preg_match('/\/api\/files\/([a-f0-9\-]+)$/', $fileUrl, $matches)) {
            return $matches[1];
        }

        // Try to extract from /uploads/{fileId}.{ext} format
        if (preg_match('/\/uploads\/([a-f0-9\-]+)\.[a-zA-Z0-9]+$/', $fileUrl, $matches)) {
            return $matches[1];
        }

        // Try to extract UUID format (last path segment before extension)
        if (preg_match('/\/([a-f0-9\-]{36})(?:\.[a-zA-Z0-9]+)?$/', $fileUrl, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
