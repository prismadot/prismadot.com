<?php
/**
 * File Controller
 */

namespace App\Controllers;

use App\Services\FileService;
use App\Middleware\Auth;
use App\Utils\Response;
use App\Utils\Logger;
use App\Utils\RouteParams;

class FileController
{
    private $fileService;

    public function __construct()
    {
        $this->fileService = new FileService();
    }

    public function uploadFile()
    {
        try {
            Auth::verify();

            if (empty($_FILES['file'])) {
                Response::error('No file provided', 400);
            }

            $fileInfo = $this->fileService->uploadFile($_FILES['file']);
            Response::success($fileInfo, 'File uploaded successfully', 201);
        } catch (\Exception $e) {
            Logger::error('File upload failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function downloadFile()
    {
        try {
            Auth::verify();
            $fileId = RouteParams::get('fileId');

            if (!$fileId) {
                Response::error('File ID is required', 400);
                return;
            }

            $this->fileService->downloadFile($fileId);
        } catch (\Exception $e) {
            Logger::error('File download failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }

    public function deleteFile()
    {
        try {
            Auth::verify();
            $fileId = RouteParams::get('fileId');

            if (!$fileId) {
                Response::error('File ID is required', 400);
                return;
            }

            $this->fileService->deleteFile($fileId);
            Response::success(null, 'File deleted successfully');
        } catch (\Exception $e) {
            Logger::error('File deletion failed: ' . $e->getMessage());
            Response::error($e->getMessage(), 400);
        }
    }
}
