<?php

// Load bootstrap with autoloader
require_once __DIR__ . '/bootstrap.php';

// Load model classes
require_once __DIR__ . '/app/Models/User.php';
require_once __DIR__ . '/app/Models/Product.php';
require_once __DIR__ . '/app/Models/Category.php';
require_once __DIR__ . '/app/Models/Order.php';
require_once __DIR__ . '/app/Models/OrderItem.php';
require_once __DIR__ . '/app/Models/UserProfile.php';
require_once __DIR__ . '/app/Models/Post.php';
require_once __DIR__ . '/app/Models/Comment.php';
require_once __DIR__ . '/app/Controllers/BaseController.php';
require_once __DIR__ . '/app/Controllers/UserController.php';
require_once __DIR__ . '/app/Controllers/ProductController.php';

use App\Router;

// Create router instance
$router = new Router();

// API Routes
$router->group('/api', function($router) {
    
    // User routes
    $router->get('/users', 'UserController@index');
    $router->get('/users/{id}', 'UserController@show');
    $router->post('/users', 'UserController@store');
    $router->put('/users/{id}', 'UserController@update');
    $router->delete('/users/{id}', 'UserController@destroy');
    $router->get('/users/{id}/orders', 'UserController@orders');
    $router->get('/users/{id}/profile', 'UserController@profile');
    $router->post('/users/{id}/profile', 'UserController@updateProfile');
    
    // Product routes
    $router->get('/products', 'ProductController@index');
    $router->get('/products/{id}', 'ProductController@show');
    $router->post('/products', 'ProductController@store');
    $router->put('/products/{id}', 'ProductController@update');
    $router->delete('/products/{id}', 'ProductController@destroy');
    $router->get('/products/{id}/category', 'ProductController@category');
    $router->get('/products/{id}/orders', 'ProductController@orders');
    $router->patch('/products/{id}/stock', 'ProductController@updateStock');
    
    // Health check endpoint
    $router->get('/health', function() {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 200,
            'success' => true,
            'message' => 'API is running',
            'data' => [
                'version' => '1.0.0',
                'timestamp' => date('Y-m-d H:i:s'),
                'server' => $_SERVER['SERVER_NAME'] ?? 'localhost'
            ]
        ]);
        exit;
    });
    
});

// Dispatch the request
$router->dispatch();
