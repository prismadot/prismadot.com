<?php
/**
 * File Service
 */

namespace App\Services;

use App\Database\Database;
use App\Utils\UUID;
use App\Utils\Logger;

class FileService
{
    private $db;
    private $uploadDir;
    private $maxFileSize;
    private $allowedTypes;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->uploadDir = UPLOAD_DIR;
        $this->maxFileSize = MAX_FILE_SIZE;
        // Handle ALLOWED_FILE_TYPES as either array or comma-separated string
        $this->allowedTypes = is_array(ALLOWED_FILE_TYPES) ? ALLOWED_FILE_TYPES : explode(',', ALLOWED_FILE_TYPES);
    }

    public function uploadFile($file)
    {
        // Validate file
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('File upload error');
        }

        if ($file['size'] > $this->maxFileSize) {
            throw new \Exception('File size exceeds limit');
        }

        // Validate file type
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowedTypes)) {
            throw new \Exception('File type not allowed');
        }

        // Create upload directory if not exists
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }

        // Generate unique filename
        $fileId = UUID::v4();
        $filename = "{$fileId}.{$ext}";
        $filepath = $this->uploadDir . '/' . $filename;

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new \Exception('Failed to move uploaded file');
        }

        // Save metadata file with original filename
        $metafile = $this->uploadDir . '/' . $fileId . '.meta.json';
        $metadata = [
            'id' => $fileId,
            'originalName' => $file['name'],
            'mimeType' => $file['type'],
            'size' => $file['size'],
            'uploadedAt' => date('Y-m-d H:i:s'),
            'extension' => $ext
        ];
        file_put_contents($metafile, json_encode($metadata, JSON_PRETTY_PRINT));

        Logger::info("File uploaded: {$file['name']} -> $filename");

        // Return the file ID (not the full URL) - frontend will construct the download URL
        return [
            'id' => $fileId,
            'filename' => $filename,
            'originalName' => $file['name'],
            'size' => $file['size'],
            'type' => $file['type'],
            'url' => "/api/files/{$fileId}"  // API endpoint for downloading - requires auth
        ];
    }

    public function downloadFile($fileId)
    {
        $files = glob($this->uploadDir . '/' . $fileId . '.*');

        if (empty($files)) {
            throw new \Exception('File not found');
        }

        $filepath = $files[0];
        $filename = basename($filepath);
        
        // Get the original filename if stored in a metadata file
        $metafile = $this->uploadDir . '/' . $fileId . '.meta.json';
        $originalName = $filename;
        if (file_exists($metafile)) {
            $meta = json_decode(file_get_contents($metafile), true);
            if (isset($meta['originalName'])) {
                $originalName = $meta['originalName'];
            }
        }
        
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $originalName . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));

        readfile($filepath);
        exit;
    }

    public function deleteFile($fileId)
    {
        $files = glob($this->uploadDir . '/' . $fileId . '.*');

        if (empty($files)) {
            throw new \Exception('File not found');
        }

        foreach ($files as $filepath) {
            unlink($filepath);
        }

        // Also delete metadata file if it exists
        $metafile = $this->uploadDir . '/' . $fileId . '.meta.json';
        if (file_exists($metafile)) {
            unlink($metafile);
        }

        Logger::info("File deleted: $fileId");
    }
}
