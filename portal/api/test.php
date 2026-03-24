<?php
/**
 * PHP API for PrismaDot Internship Portal
 * 
 * This is a test/demo file to verify the API structure and database connection.
 * Use this during development to test the API.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/utils/helper.php';

// Test database connection
function testDatabaseConnection() {
    global $conn;
    try {
        $result = $conn->query("SELECT 1");
        if ($result) {
            return ['status' => 'success', 'message' => 'Database connected successfully'];
        }
    } catch (Exception $e) {
        return ['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()];
    }
}

// Test database tables
function testDatabaseTables() {
    global $conn;
    $tables = ['users', 'applications', 'interviews', 'notifications', 'payments'];
    $results = [];
    
    foreach ($tables as $table) {
        try {
            $stmt = $conn->query("SELECT COUNT(*) as count FROM $table");
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            $results[$table] = ['exists' => true, 'records' => $count];
        } catch (Exception $e) {
            $results[$table] = ['exists' => false, 'error' => $e->getMessage()];
        }
    }
    
    return $results;
}

// Get API info
function getApiInfo() {
    return [
        'name' => 'PrismaDot Internship Portal API',
        'version' => '1.0.0',
        'status' => 'running',
        'baseUrl' => 'https://portal.prismadot.com/api',
        'environment' => getenv('APP_ENV') ?: 'development',
        'phpVersion' => phpversion(),
        'database' => DB_NAME . ' @ ' . DB_HOST
    ];
}

// Main test endpoint
if ($_GET['test'] ?? false) {
    header('Content-Type: application/json');
    
    $tests = [
        'api_info' => getApiInfo(),
        'database_connection' => testDatabaseConnection(),
        'database_tables' => testDatabaseTables()
    ];
    
    echo json_encode($tests, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

// Default response
header('Content-Type: application/json');
echo json_encode([
    'message' => 'PrismaDot API Test File',
    'instructions' => 'Add ?test=1 to run diagnostics',
    'example' => getenv('APP_URL') . '/api/test.php?test=1'
], JSON_PRETTY_PRINT);
?>
