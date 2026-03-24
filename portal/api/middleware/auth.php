<?php

// Authentication Middleware
class AuthMiddleware {
    private static $secretKey = 'your-secret-key-change-in-production';
    
    // Generate JWT Token
    public static function generateToken($userId, $email, $role) {
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
        $payload = json_encode([
            'userId' => $userId,
            'email' => $email,
            'role' => $role,
            'iat' => time(),
            'exp' => time() + (86400 * 7) // 7 days expiration
        ]);
        
        $header = base64_encode($header);
        $payload = base64_encode($payload);
        
        $signature = hash_hmac('sha256', "$header.$payload", self::$secretKey, true);
        $signature = base64_encode($signature);
        
        return "$header.$payload.$signature";
    }
    
    // Verify JWT Token
    public static function verifyToken($token) {
        if (!$token) {
            return null;
        }
        
        $parts = explode('.', $token);
        if (count($parts) != 3) {
            return null;
        }
        
        list($header, $payload, $signature) = $parts;
        
        // Verify signature
        $data = hash_hmac('sha256', "$header.$payload", self::$secretKey, true);
        $dataSignature = base64_encode($data);
        
        if ($dataSignature !== $signature) {
            return null;
        }
        
        // Decode payload
        $decoded = json_decode(base64_decode($payload), true);
        
        // Check expiration
        if (isset($decoded['exp']) && $decoded['exp'] < time()) {
            return null;
        }
        
        return $decoded;
    }
    
    // Get token from headers
    public static function getTokenFromHeader() {
        $headers = getallheaders();
        $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
        
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
    
    // Check if user is authenticated
    public static function isAuthenticated() {
        $token = self::getTokenFromHeader();
        $decoded = self::verifyToken($token);
        return $decoded !== null;
    }
    
    // Get authenticated user
    public static function getAuthenticatedUser() {
        $token = self::getTokenFromHeader();
        return self::verifyToken($token);
    }
    
    // Require authentication
    public static function requireAuth() {
        $user = self::getAuthenticatedUser();
        if (!$user) {
            http_response_code(401);
            die(json_encode(['error' => 'Unauthorized', 'message' => 'Authentication required']));
        }
        return $user;
    }
    
    // Require specific role
    public static function requireRole($role) {
        $user = self::requireAuth();
        if ($user['role'] !== $role) {
            http_response_code(403);
            die(json_encode(['error' => 'Forbidden', 'message' => 'Insufficient permissions']));
        }
        return $user;
    }
}

?>
