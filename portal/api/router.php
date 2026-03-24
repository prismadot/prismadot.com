<?php

// Router Class for handling API routes
class Router {
    private $routes = [];
    private $requestMethod;
    private $requestPath;
    private $pathParams = [];
    
    public function __construct() {
        $this->requestMethod = $_SERVER['REQUEST_METHOD'];
        $this->requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        // Remove base path if needed
        $this->requestPath = str_replace('/api', '', $this->requestPath);
        if ($this->requestPath === '') {
            $this->requestPath = '/';
        }
    }
    
    // Register GET route
    public function get($path, $callback) {
        $this->registerRoute('GET', $path, $callback);
    }
    
    // Register POST route
    public function post($path, $callback) {
        $this->registerRoute('POST', $path, $callback);
    }
    
    // Register PUT route
    public function put($path, $callback) {
        $this->registerRoute('PUT', $path, $callback);
    }
    
    // Register DELETE route
    public function delete($path, $callback) {
        $this->registerRoute('DELETE', $path, $callback);
    }
    
    // Register PATCH route
    public function patch($path, $callback) {
        $this->registerRoute('PATCH', $path, $callback);
    }
    
    private function registerRoute($method, $path, $callback) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'callback' => $callback
        ];
    }
    
    // Match and execute route
    public function dispatch() {
        foreach ($this->routes as $route) {
            if ($this->matchRoute($route)) {
                return call_user_func($route['callback'], $this->pathParams);
            }
        }
        
        // Route not found
        http_response_code(404);
        echo json_encode(['error' => 'Route not found', 'path' => $this->requestPath]);
        exit;
    }
    
    private function matchRoute($route) {
        if ($route['method'] !== $this->requestMethod) {
            return false;
        }
        
        $pattern = preg_replace_callback(
            '/{([a-zA-Z_][a-zA-Z0-9_]*)}/',
            function($matches) {
                return '(?P<' . $matches[1] . '>[^/]+)';
            },
            $route['path']
        );
        
        $pattern = '#^' . $pattern . '$#';
        
        if (preg_match($pattern, $this->requestPath, $matches)) {
            $this->pathParams = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return true;
        }
        
        return false;
    }
}

?>
