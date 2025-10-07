<?php

namespace App;

class Router
{
    private $routes = [];
    private $basePath = '';

    public function __construct($basePath = '')
    {
        $this->basePath = rtrim($basePath, '/');
    }

    /**
     * Add a route
     */
    public function addRoute($method, $path, $handler)
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->basePath . $path,
            'handler' => $handler
        ];
    }

    /**
     * Add GET route
     */
    public function get($path, $handler)
    {
        $this->addRoute('GET', $path, $handler);
    }

    /**
     * Add POST route
     */
    public function post($path, $handler)
    {
        $this->addRoute('POST', $path, $handler);
    }

    /**
     * Add PUT route
     */
    public function put($path, $handler)
    {
        $this->addRoute('PUT', $path, $handler);
    }

    /**
     * Add PATCH route
     */
    public function patch($path, $handler)
    {
        $this->addRoute('PATCH', $path, $handler);
    }

    /**
     * Add DELETE route
     */
    public function delete($path, $handler)
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    /**
     * Dispatch the request
     */
    public function dispatch()
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod) {
                $pattern = $this->convertToRegex($route['path']);
                
                if (preg_match($pattern, $requestUri, $matches)) {
                    array_shift($matches); // Remove the full match
                    
                    if (is_callable($route['handler'])) {
                        return call_user_func_array($route['handler'], $matches);
                    } elseif (is_string($route['handler'])) {
                        return $this->callControllerMethod($route['handler'], $matches);
                    }
                }
            }
        }

        // No route found
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 404,
            'success' => false,
            'message' => 'Route not found',
            'data' => null,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        exit;
    }

    /**
     * Convert route pattern to regex
     */
    private function convertToRegex($path)
    {
        // Escape forward slashes
        $pattern = str_replace('/', '\/', $path);
        
        // Replace {param} with regex capture groups
        $pattern = preg_replace('/\{([^}]+)\}/', '([^\/]+)', $pattern);
        
        // Add anchors and return
        return '/^' . $pattern . '$/';
    }

    /**
     * Call controller method
     */
    private function callControllerMethod($handler, $params = [])
    {
        if (strpos($handler, '@') !== false) {
            list($controllerClass, $method) = explode('@', $handler);
            
            // Ensure controller class has namespace
            if (strpos($controllerClass, '\\') === false) {
                $controllerClass = 'App\\Controllers\\' . $controllerClass;
            }
            
            if (class_exists($controllerClass)) {
                $controller = new $controllerClass();
                
                if (method_exists($controller, $method)) {
                    return call_user_func_array([$controller, $method], $params);
                }
            }
        }
        
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 500,
            'success' => false,
            'message' => 'Controller method not found',
            'data' => null,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        exit;
    }

    /**
     * Group routes with a common prefix
     */
    public function group($prefix, $callback)
    {
        $originalBasePath = $this->basePath;
        $this->basePath .= $prefix;
        
        $callback($this);
        
        $this->basePath = $originalBasePath;
    }

    /**
     * Get all routes (for debugging)
     */
    public function getRoutes()
    {
        return $this->routes;
    }
}
