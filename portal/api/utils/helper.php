<?php

// Helper Functions
class Helper {
    // Hash password
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT);
    }
    
    // Verify password
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    // Generate unique ID
    public static function generateId() {
        return uniqid(mt_rand(), true);
    }
    
    // Sanitize input
    public static function sanitize($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }
        return htmlspecialchars(stripslashes(trim($data)));
    }
    
    // Validate email
    public static function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    // Validate date format
    public static function isValidDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    // Get JSON input
    public static function getJsonInput() {
        $input = file_get_contents('php://input');
        return json_decode($input, true);
    }
    
    // Get query parameter
    public static function getQueryParam($key, $default = null) {
        return isset($_GET[$key]) ? Helper::sanitize($_GET[$key]) : $default;
    }
    
    // Get POST data
    public static function getPostData() {
        return Helper::sanitize($_POST);
    }
    
    // Format date
    public static function formatDate($date) {
        return date('Y-m-d', strtotime($date));
    }
    
    // Format timestamp
    public static function formatTimestamp($timestamp) {
        return date('Y-m-d H:i:s', strtotime($timestamp));
    }
}

?>
