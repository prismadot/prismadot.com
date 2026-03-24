<?php
/**
 * Route Parameters Helper
 */

namespace App\Utils;

class RouteParams
{
    /**
     * Get a route parameter by name
     * @param string $name Parameter name
     * @param mixed $default Default value if not found
     * @return mixed Parameter value or default
     */
    public static function get($name, $default = null)
    {
        return $GLOBALS['routeParams'][$name] ?? $default;
    }

    /**
     * Get all route parameters
     * @return array All route parameters
     */
    public static function all()
    {
        return $GLOBALS['routeParams'] ?? [];
    }

    /**
     * Check if route parameter exists
     * @param string $name Parameter name
     * @return bool True if exists
     */
    public static function has($name)
    {
        return isset($GLOBALS['routeParams'][$name]);
    }
}
