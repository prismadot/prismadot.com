<?php
/**
 * Middleware - CORS (Cross-Origin Resource Sharing)
 */

namespace App\Middleware;

class CORS
{
    public static function handle()
    {
        // Get allowed origins from environment or constants
        $corsValue = defined('CORS_ALLOWED_ORIGINS') ? CORS_ALLOWED_ORIGINS : getenv('CORS_ALLOWED_ORIGINS');
        
        // Handle both array and string formats
        if (is_array($corsValue)) {
            $allowedOrigins = $corsValue;
        } else {
            $allowedOrigins = $corsValue ? array_map('trim', explode(',', $corsValue)) : [];
        }
        
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

        // Check if origin is allowed
        if (!empty($origin) && (in_array($origin, $allowedOrigins) || in_array('*', $allowedOrigins))) {
            header("Access-Control-Allow-Origin: $origin");
            header('Access-Control-Allow-Credentials: true');
        } elseif (in_array('*', $allowedOrigins)) {
            header('Access-Control-Allow-Origin: *');
        }

        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Max-Age: 86400');

        // Handle preflight requests
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
}
