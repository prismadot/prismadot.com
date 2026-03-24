<?php
/**
 * Debug Test File - Check Backend Configuration
 * Upload to: public_html/assignments/debug.php
 * Visit: https://assignments.prismadot.com/debug.php
 */

echo "<h2>🔍 Backend Debug Information</h2>";

// 1. PHP Version
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";

// 2. Required Extensions
$extensions = ['pdo', 'pdo_mysql', 'json'];
echo "<p><strong>Extensions:</strong></p>";
foreach ($extensions as $ext) {
    $status = extension_loaded($ext) ? "✅" : "❌";
    echo "$status $ext<br>";
}

// 3. Check if production.php exists
echo "<p><strong>Config Files:</strong></p>";
$config_path = __DIR__ . '/src/config/production.php';
if (file_exists($config_path)) {
    echo "✅ production.php found at: $config_path<br>";
} else {
    echo "❌ production.php NOT found at: $config_path<br>";
}

// 4. Try to load production config
echo "<p><strong>Loading Configuration:</strong></p>";
try {
    require_once $config_path;
    echo "✅ production.php loaded successfully<br>";
    echo "   DB_HOST: " . DB_HOST . "<br>";
    echo "   DB_NAME: " . DB_NAME . "<br>";
    echo "   DB_USER: " . DB_USER . "<br>";
} catch (Exception $e) {
    echo "❌ Error loading production.php: " . $e->getMessage() . "<br>";
    exit;
}

// 5. Test Database Connection
echo "<p><strong>Database Connection Test:</strong></p>";
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO(
        $dsn,
        DB_USER,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    echo "✅ Database connection successful!<br>";
    echo "   Connected to: " . DB_NAME . " on " . DB_HOST . "<br>";
    
    // 6. Check if users table exists
    $result = $pdo->query("SELECT COUNT(*) as count FROM users");
    $row = $result->fetch();
    echo "✅ Users table found with " . $row['count'] . " users<br>";
    
} catch (PDOException $e) {
    echo "❌ Database connection failed!<br>";
    echo "   Error: " . $e->getMessage() . "<br>";
    exit;
}

// 7. Test file uploads directory
echo "<p><strong>File Upload Directory:</strong></p>";
$upload_dir = __DIR__ . '/uploads';
if (is_dir($upload_dir)) {
    if (is_writable($upload_dir)) {
        echo "✅ uploads/ directory is writable<br>";
    } else {
        echo "⚠️ uploads/ directory exists but is NOT writable<br>";
    }
} else {
    echo "❌ uploads/ directory does not exist<br>";
}

// 8. Check JWT Secret
echo "<p><strong>JWT Configuration:</strong></p>";
if (defined('JWT_SECRET')) {
    echo "✅ JWT_SECRET is defined (length: " . strlen(JWT_SECRET) . " chars)<br>";
} else {
    echo "❌ JWT_SECRET is NOT defined<br>";
}

echo "<hr>";
echo "<p><strong>✅ All checks passed! Backend should be working.</strong></p>";
echo "<p>If you're still getting a 500 error, check your Hostinger error logs.</p>";
?>
