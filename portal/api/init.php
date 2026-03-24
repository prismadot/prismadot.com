<?php
/**
 * Entry point for API requests
 * 
 * This file is used when the API is served from a subdirectory or when
 * you need a separate entry point for routing
 */

// Set the base path for the API
define('API_BASE_PATH', dirname(__FILE__));

// Include the main index file
require_once API_BASE_PATH . '/index.php';

?>
