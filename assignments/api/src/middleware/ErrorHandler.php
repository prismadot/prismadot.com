<?php
/**
 * Middleware - Error Handler
 */

namespace App\Middleware;

use App\Utils\Logger;
use App\Utils\Response;

class ErrorHandler
{
    public static function handleError($severity, $message, $file, $line)
    {
        Logger::error("PHP Error: $message (File: $file, Line: $line)");
        
        if (APP_DEBUG) {
            throw new \ErrorException($message, 0, $severity, $file, $line);
        }
    }

    public static function handleException(\Throwable $exception)
    {
        Logger::error("Exception: " . $exception->getMessage());
        
        if (APP_DEBUG) {
            Response::error(
                $exception->getMessage(),
                500,
                [
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                    'trace' => $exception->getTraceAsString()
                ]
            );
        } else {
            Response::error('Internal Server Error', 500);
        }
    }
}
