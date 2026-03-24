<?php
/**
 * Environment Configuration Loader
 * Supports both .env file and production.php config
 */

// Check if production config exists (for Hostinger)
$productionConfig = __DIR__ . '/production.php';
if (file_exists($productionConfig)) {
    require_once $productionConfig;
    return; // Use production.php constants instead of .env
}

// Otherwise, use .env file for local development
$envFile = __DIR__ . '/../../.env';

if (!file_exists($envFile)) {
    die('Please create a .env file from .env.example or use production.php for Hostinger');
}

$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lines as $line) {
    if (strpos(trim($line), '#') === 0) {
        continue;
    }

    if (strpos($line, '=') === false) {
        continue;
    }

    list($key, $value) = explode('=', $line, 2);
    $key = trim($key);
    $value = trim($value);

    // Remove quotes if present
    if (preg_match('/^"(.+)"$/', $value)) {
        $value = substr($value, 1, -1);
    }

    $_ENV[$key] = $value;
    putenv("$key=$value");
}

// Define constants for easier access
define('DB_HOST', getenv('DB_HOST'));
define('DB_PORT', getenv('DB_PORT'));
define('DB_NAME', getenv('DB_NAME'));
define('DB_USER', getenv('DB_USER'));
define('DB_PASSWORD', getenv('DB_PASSWORD'));
define('JWT_SECRET', getenv('JWT_SECRET'));
define('JWT_ALGORITHM', getenv('JWT_ALGORITHM'));
define('JWT_EXPIRATION', getenv('JWT_EXPIRATION'));
define('APP_ENV', getenv('APP_ENV'));
define('APP_DEBUG', getenv('APP_DEBUG') === 'true');
define('MAX_FILE_SIZE', getenv('MAX_FILE_SIZE'));
define('UPLOAD_DIR', getenv('UPLOAD_DIR'));
define('ALLOWED_FILE_TYPES', getenv('ALLOWED_FILE_TYPES') ?: 'pdf,doc,docx,txt,jpg,jpeg,png,zip');
