<?php
/**
 * Student Assignment Tracker - PHP REST API
 * Main Entry Point
 */

// Handle CORS headers immediately - before anything else
$corsOrigins = [
    // Production Domains
    'https://assignments.prismadot.com',
    'https://www.assignments.prismadot.com',
    // Development (local) Domains
    'http://localhost:5173',
    'http://localhost:3001',
    'http://localhost:3010',
    'http://127.0.0.1:5173',
    'http://127.0.0.1:3001',
    'http://127.0.0.1:3010'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $corsOrigins)) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Credentials: true');
}

header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Max-Age: 86400');
header('X-Powered-By: PHP');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Load environment variables
require_once __DIR__ . '/src/config/env.php';

// Autoloader for project classes
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) === 0) {
        $relative_class = substr($class, strlen($prefix));
        // Convert namespace to path: App\Controllers\HealthController -> controllers/HealthController.php
        $parts = explode('\\', $relative_class);
        $file_path = implode('/', array_map('strtolower', array_slice($parts, 0, -1))) . '/' . end($parts) . '.php';
        $file = __DIR__ . '/src/' . $file_path;
        
        // Debug logging
        if (getenv('APP_DEBUG') === 'true' || defined('APP_DEBUG') && APP_DEBUG) {
            error_log("Autoloader: Looking for class '$class' in file '$file'");
        }
        
        if (file_exists($file)) {
            require_once $file;
        } else {
            // Log file not found for debugging
            error_log("Autoloader: File not found for class '$class': $file");
        }
    }
});

require_once __DIR__ . '/src/config/database.php';
require_once __DIR__ . '/src/utils/Logger.php';
require_once __DIR__ . '/src/utils/Response.php';
require_once __DIR__ . '/src/utils/JWT.php';
require_once __DIR__ . '/src/middleware/CORS.php';
require_once __DIR__ . '/src/middleware/Auth.php';
require_once __DIR__ . '/src/middleware/ErrorHandler.php';

use App\Utils\Response;
use App\Utils\Logger;
use App\Middleware\CORS;
use App\Middleware\ErrorHandler;

try {
    // Set up error handling
    set_error_handler([ErrorHandler::class, 'handleError']);
    set_exception_handler([ErrorHandler::class, 'handleException']);

    // Set response headers first
    header('Content-Type: application/json');
    header('Accept: application/json');

    // Enable CORS - must be before any other output
    CORS::handle();

    // Log request
    Logger::info("Request: {$_SERVER['REQUEST_METHOD']} {$_SERVER['REQUEST_URI']}");

    // Route the request
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    // No path replacement needed - REQUEST_URI is already /api/... on Hostinger
    
    // Debug: log the parsed path
    Logger::info("Parsed path: '$path' from REQUEST_URI: '{$_SERVER['REQUEST_URI']}'");

    // Route mapping
    $routes = [
        // Authentication Routes
        'POST /api/auth/login' => 'App\Controllers\AuthController@login',
        'POST /api/auth/register' => 'App\Controllers\AuthController@register',
        'POST /api/auth/logout' => 'App\Controllers\AuthController@logout',
        'POST /api/auth/refresh' => 'App\Controllers\AuthController@refreshToken',

        // User Routes
        'GET /api/users' => 'App\Controllers\UserController@getAllUsers',
        'POST /api/users' => 'App\Controllers\UserController@createUser',
        'GET /api/users/:id' => 'App\Controllers\UserController@getUserById',
        'PUT /api/users/:id' => 'App\Controllers\UserController@updateUser',
        'DELETE /api/users/:id' => 'App\Controllers\UserController@deleteUser',
        'GET /api/users/profile/me' => 'App\Controllers\UserController@getProfile',

        // Assignment Routes
        'GET /api/assignments' => 'App\Controllers\AssignmentController@getAllAssignments',
        'GET /api/assignments/:id' => 'App\Controllers\AssignmentController@getAssignmentById',
        'POST /api/assignments' => 'App\Controllers\AssignmentController@createAssignment',
        'PUT /api/assignments/:id' => 'App\Controllers\AssignmentController@updateAssignment',
        'DELETE /api/assignments/:id' => 'App\Controllers\AssignmentController@deleteAssignment',

        // Submission Routes
        'GET /api/submissions' => 'App\Controllers\SubmissionController@getAllSubmissions',
        'GET /api/submissions/:id' => 'App\Controllers\SubmissionController@getSubmissionById',
        'POST /api/submissions' => 'App\Controllers\SubmissionController@createSubmission',
        'PUT /api/submissions/:id/submit' => 'App\Controllers\SubmissionController@submitAssignment',
        'PUT /api/submissions/:id/status' => 'App\Controllers\SubmissionController@updateSubmissionStatus',
        'DELETE /api/submissions/:id' => 'App\Controllers\SubmissionController@deleteSubmission',

        // File Upload Routes
        'POST /api/files/upload' => 'App\Controllers\FileController@uploadFile',
        'GET /api/files/:fileId' => 'App\Controllers\FileController@downloadFile',
        'DELETE /api/files/:fileId' => 'App\Controllers\FileController@deleteFile',

        // Health Check
        'GET /api/health' => 'App\Controllers\HealthController@check',
    ];

    // Find matching route
    $matched = false;
    $params = [];
    foreach ($routes as $route => $handler) {
        if (matchRoute($route, $method, $path, $params)) {
            $matched = true;
            list($controllerClass, $method) = explode('@', $handler);
            $controller = new $controllerClass();
            // Store params in a global variable for controllers to access
            $GLOBALS['routeParams'] = $params;
            $controller->$method();
            break;
        }
    }

    if (!$matched) {
        Logger::error("Route not matched - Method: $method, Path: $path");
        http_response_code(404);
        Response::error('Route not found', 404);
    }

} catch (Exception $e) {
    http_response_code(500);
    Logger::error("Exception: " . $e->getMessage() . " | File: " . $e->getFile() . " | Line: " . $e->getLine());
    
    // Show detailed error if APP_DEBUG is true
    $debugMode = getenv('APP_DEBUG') === 'true' || (defined('APP_DEBUG') && APP_DEBUG);
    if ($debugMode) {
        Response::error('DEBUG: ' . $e->getMessage(), 500, [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => array_slice($e->getTrace(), 0, 3) // First 3 trace items
        ]);
    } else {
        Response::error('Internal Server Error', 500);
    }
}

/**
 * Match route pattern with request
 */
function matchRoute($route, $method, $path, &$params = [])
{
    $parts = explode(' ', $route);
    $routeMethod = $parts[0];
    $routePath = $parts[1];

    if ($method !== $routeMethod) {
        return false;
    }

    // Convert route pattern to regex
    $pattern = '@^' . preg_replace('/:([a-zA-Z_]+)/', '(?P<\1>[^/]+)', $routePath) . '$@';
    
    if (preg_match($pattern, $path, $matches)) {
        $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        return true;
    }

    return false;
}
