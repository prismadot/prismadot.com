<?php

// Database Configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'u946701582_portal');
define('DB_PASS', getenv('DB_PASS') ?: 'Prismadot@123');
define('DB_NAME', getenv('DB_NAME') ?: 'u946701582_portal');

// Database Connection using PDO
try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $conn = new PDO($dsn, DB_USER, DB_PASS);
    
    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode(['error' => 'Database connection failed', 'message' => $e->getMessage()]));
}

?>
