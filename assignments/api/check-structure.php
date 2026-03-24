<?php
/**
 * Directory Structure Verification Script
 * 
 * Run this to check if all required files and directories exist
 * Access via: https://assignments.prismadot.com/api/check-structure.php
 */

echo "<h1>Backend File Structure Check</h1>";
echo "<pre>";

$baseDir = __DIR__;
echo "Base Directory: " . $baseDir . "\n\n";

// Check essential files
$essentialFiles = [
    'index.php',
    '.htaccess',
    'database.sql',
    'src/config/env.php',
    'src/config/database.php',
    'src/utils/Logger.php',
    'src/utils/Response.php',
    'src/utils/JWT.php',
    'src/middleware/Auth.php',
    'src/middleware/CORS.php',
    'src/middleware/ErrorHandler.php',
    'src/controllers/AuthController.php',
    'src/controllers/UserController.php',
    'src/controllers/AssignmentController.php',
    'src/controllers/SubmissionController.php',
    'src/controllers/FileController.php',
    'src/controllers/HealthController.php',
    'src/services/AuthService.php',
    'src/services/UserService.php',
    'src/services/AssignmentService.php',
    'src/services/SubmissionService.php',
    'src/services/FileService.php',
];

echo "=== ESSENTIAL FILES CHECK ===\n";
foreach ($essentialFiles as $file) {
    $fullPath = $baseDir . '/' . $file;
    if (file_exists($fullPath)) {
        $size = filesize($fullPath);
        echo "✓ $file ($size bytes)\n";
    } else {
        echo "✗ MISSING: $file\n";
    }
}

// Check directories
echo "\n=== DIRECTORY CHECK ===\n";
$dirs = ['src', 'src/config', 'src/utils', 'src/middleware', 'src/controllers', 'src/services', 'uploads', 'logs'];
foreach ($dirs as $dir) {
    $fullPath = $baseDir . '/' . $dir;
    if (is_dir($fullPath)) {
        $perms = substr(sprintf('%o', fileperms($fullPath)), -4);
        echo "✓ $dir/ (perms: $perms)\n";
        
        // List files in directory
        $files = scandir($fullPath);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                echo "  - $file\n";
            }
        }
    } else {
        echo "✗ MISSING: $dir/\n";
    }
}

// Check if classes can be autoloaded
echo "\n=== CLASS AUTOLOAD TEST ===\n";
require_once __DIR__ . '/src/config/env.php';

// Simple autoloader test
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) === 0) {
        $relative_class = substr($class, strlen($prefix));
        $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative_class) . '.php';
        echo "Trying to load: $class from $file\n";
        if (file_exists($file)) {
            require_once $file;
            echo "  ✓ Loaded\n";
        } else {
            echo "  ✗ File not found\n";
        }
    }
}, true);

// Test loading a controller
try {
    $controller = new \App\Controllers\AuthController();
    echo "✓ AuthController loaded successfully\n";
} catch (Exception $e) {
    echo "✗ Failed to load AuthController: " . $e->getMessage() . "\n";
}

echo "</pre>";
echo "<p>If you see ✗ marks, those files/folders are missing and need to be uploaded.</p>";
