<?php
/**
 * Production Configuration File
 * For Hostinger/Production Server Deployment
 * 
 * This file is automatically loaded by env.php when present
 * No need to create or commit .env file in production
 */

// Database Configuration - Production Server
define('DB_HOST', 'localhost');
define('DB_PORT', 3306);
define('DB_NAME', 'u946701582_assignment');
define('DB_USER', 'u946701582_assignment');
define('DB_PASSWORD', 'N#u3zLjD');

// JWT Configuration
define('JWT_SECRET', '7f8e9d0c1b2a3f4e5d6c7b8a9f0e1d2c3b4a5f6e7d8c9b0a1f2e3d4c5b6a7f');
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRATION', 86400);

// Application Settings - Production
define('APP_ENV', 'production');
define('APP_DEBUG', false);
define('APP_URL', 'https://assignments.prismadot.com/');

// CORS Settings - Production Domain
define('CORS_ALLOWED_ORIGINS', [
    'https://assignments.prismadot.com',
    'https://www.assignments.prismadot.com'
]);

// File Upload Settings
define('MAX_FILE_SIZE', 10485760); // 10MB
define('UPLOAD_DIR', __DIR__ . '/../../uploads');
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif', 'zip']);

// Email Configuration (Optional)
define('MAIL_DRIVER', 'smtp');
define('MAIL_HOST', 'smtp.mailtrap.io');
define('MAIL_PORT', 465);
define('MAIL_USERNAME', '');
define('MAIL_PASSWORD', '');
define('MAIL_FROM', 'noreply@assignments.prismadot.com');

// Logging
define('LOG_FILE', __DIR__ . '/../../logs/app.log');
define('LOG_LEVEL', 'error'); // In production, only log errors

?>
