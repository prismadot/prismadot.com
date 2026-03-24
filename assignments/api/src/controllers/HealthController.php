<?php
/**
 * Health Check Controller
 */

namespace App\Controllers;

use App\Utils\Response;

class HealthController
{
    public function check()
    {
        $health = [
            'status' => 'healthy',
            'timestamp' => date('Y-m-d H:i:s'),
            'environment' => APP_ENV,
            'php_version' => phpversion(),
            'database' => $this->checkDatabase()
        ];

        Response::success($health, 'Health check passed');
    }

    private function checkDatabase()
    {
        try {
            global $db;
            $result = $db->fetch('SELECT 1');
            return ['status' => 'connected'];
        } catch (\Exception $e) {
            return ['status' => 'disconnected', 'error' => $e->getMessage()];
        }
    }
}
