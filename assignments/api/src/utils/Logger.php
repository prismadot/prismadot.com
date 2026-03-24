<?php
/**
 * Logger Utility Class
 */

namespace App\Utils;

if (class_exists('App\Utils\Logger')) {
    return;
}

class Logger
{
    private static $logFile = null;

    private static function getLogFile()
    {
        if (self::$logFile === null) {
            self::$logFile = __DIR__ . '/../../logs/' . date('Y-m-d') . '.log';
            if (!is_dir(dirname(self::$logFile))) {
                mkdir(dirname(self::$logFile), 0755, true);
            }
        }
        return self::$logFile;
    }

    public static function info($message, $context = [])
    {
        self::log('INFO', $message, $context);
    }

    public static function error($message, $context = [])
    {
        self::log('ERROR', $message, $context);
    }

    public static function debug($message, $context = [])
    {
        if (APP_DEBUG) {
            self::log('DEBUG', $message, $context);
        }
    }

    private static function log($level, $message, $context = [])
    {
        $logEntry = sprintf(
            "[%s] %s: %s %s\n",
            date('Y-m-d H:i:s'),
            $level,
            $message,
            !empty($context) ? json_encode($context) : ''
        );

        file_put_contents(self::getLogFile(), $logEntry, FILE_APPEND);

        if (APP_DEBUG && $level === 'ERROR') {
            error_log($logEntry);
        }
    }
}
