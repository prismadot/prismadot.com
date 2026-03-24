<?php
/**
 * JWT Utility Class
 */

namespace App\Utils;
if (class_exists('App\Utils\JWT')) {
    return;
}
class JWT
{
    public static function encode($payload)
    {
        // Verify required constants are defined
        if (!defined('JWT_ALGORITHM')) {
            throw new \Exception('JWT_ALGORITHM constant not defined');
        }
        if (!defined('JWT_SECRET')) {
            throw new \Exception('JWT_SECRET constant not defined');
        }
        if (!defined('JWT_EXPIRATION')) {
            throw new \Exception('JWT_EXPIRATION constant not defined');
        }
        
        $header = json_encode(['typ' => 'JWT', 'alg' => JWT_ALGORITHM]);
        if ($header === false) {
            throw new \Exception('Failed to encode JWT header: ' . json_last_error_msg());
        }
        
        $payload['iat'] = time();
        $payload['exp'] = time() + JWT_EXPIRATION;
        $payloadJson = json_encode($payload);
        
        if ($payloadJson === false) {
            throw new \Exception('Failed to encode JWT payload: ' . json_last_error_msg());
        }

        $headerEncoded = self::base64UrlEncode($header);
        $payloadEncoded = self::base64UrlEncode($payloadJson);
        
        $signature = hash_hmac(
            'sha256',
            "$headerEncoded.$payloadEncoded",
            JWT_SECRET,
            true
        );
        $signatureEncoded = self::base64UrlEncode($signature);

        return "$headerEncoded.$payloadEncoded.$signatureEncoded";
    }

    public static function decode($token)
    {
        // Verify required constants are defined
        if (!defined('JWT_SECRET')) {
            throw new \Exception('JWT_SECRET constant not defined');
        }
        
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new \Exception('Invalid token format');
        }

        list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;

        $signature = hash_hmac(
            'sha256',
            "$headerEncoded.$payloadEncoded",
            JWT_SECRET,
            true
        );
        $expectedSignature = self::base64UrlEncode($signature);

        if ($signatureEncoded !== $expectedSignature) {
            throw new \Exception('Invalid token signature');
        }

        $payload = json_decode(self::base64UrlDecode($payloadEncoded), true);

        if ($payload['exp'] < time()) {
            throw new \Exception('Token expired');
        }

        return $payload;
    }

    private static function base64UrlEncode($data)
    {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }

    private static function base64UrlDecode($data)
    {
        $data = str_replace(['-', '_'], ['+', '/'], $data);
        $data = base64_decode($data);
        if ($data === false) {
            throw new \Exception('Invalid base64 encoding');
        }
        return $data;
    }
}
