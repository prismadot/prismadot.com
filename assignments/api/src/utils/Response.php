<?php
/**
 * Response Utility Class
 */

namespace App\Utils;

if (class_exists('App\Utils\Response')) {
    return;
}

class Response
{
    public static function success($data = null, $message = 'Success', $code = 200)
    {
        http_response_code($code);
        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // Ensure proper JSON encoding
        $json = json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            // Fallback: return error if JSON encoding fails
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'JSON encoding error: ' . json_last_error_msg()]);
        } else {
            echo $json;
        }
        exit;
    }

    public static function error($message, $code = 400, $data = null)
    {
        http_response_code($code);
        $response = [
            'success' => false,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // Ensure proper JSON encoding
        $json = json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            // Fallback: return error if JSON encoding fails
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'JSON encoding error: ' . json_last_error_msg()]);
        } else {
            echo $json;
        }
        exit;
    }

    public static function paginated($data, $total, $page, $pageSize, $message = 'Success')
    {
        http_response_code(200);
        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'pageSize' => $pageSize,
                'pages' => ceil($total / $pageSize)
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // Ensure proper JSON encoding
        $json = json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            // Fallback: return error if JSON encoding fails
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'JSON encoding error: ' . json_last_error_msg()]);
        } else {
            echo $json;
        }
        exit;
    }
}
