<?php

// Simple API without Model dependencies to test basic routing

// Load bootstrap with autoloader
require_once __DIR__ . '/bootstrap.php';

use App\Router;

// Create router instance
$router = new Router();

// Simple test routes without Model dependencies
$router->group('/api', function($router) {
    
    // Health check endpoint
    $router->get('/health', function() {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 200,
            'success' => true,
            'message' => 'Simple API is running',
            'data' => [
                'version' => '1.0.0',
                'timestamp' => date('Y-m-d H:i:s'),
                'server' => $_SERVER['SERVER_NAME'] ?? 'localhost',
                'request_uri' => $_SERVER['REQUEST_URI'],
                'request_method' => $_SERVER['REQUEST_METHOD'],
                'php_version' => PHP_VERSION
            ]
        ]);
        exit;
    });
    
    // Test endpoint
    $router->get('/test', function() {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 200,
            'success' => true,
            'message' => 'Test endpoint working',
            'data' => [
                'timestamp' => date('Y-m-d H:i:s'),
                'autoloader_working' => class_exists('App\\Router'),
                'database_class_exists' => class_exists('App\\Config\\Database'),
                'querybuilder_class_exists' => class_exists('App\\Config\\QueryBuilder')
            ]
        ]);
        exit;
    });
    
    // Class loading test
    $router->get('/classes', function() {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 200,
            'success' => true,
            'message' => 'Class loading status',
            'data' => [
                'App\\Router' => class_exists('App\\Router'),
                'App\\Config\\Database' => class_exists('App\\Config\\Database'),
                'App\\Config\\QueryBuilder' => class_exists('App\\Config\\QueryBuilder'),
                'App\\Model' => class_exists('App\\Model')
            ]
        ]);
        exit;
    });
    
});

// Dispatch the request
$router->dispatch();
