<?php

// Simple test script to verify API endpoints

echo "<h1>API Test Results</h1>";

$baseUrl = 'http://localhost/api';

$endpoints = [
    'GET /health' => $baseUrl . '/health',
    'GET /users' => $baseUrl . '/users',
    'GET /products' => $baseUrl . '/products',
];

foreach ($endpoints as $method => $url) {
    echo "<h2>Testing: $method</h2>";
    echo "<p><strong>URL:</strong> $url</p>";
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => 'Content-Type: application/json',
            'timeout' => 10
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    
    if ($response === false) {
        echo "<p style='color: red;'><strong>Error:</strong> Failed to connect to API</p>";
        echo "<p>HTTP Status: " . ($http_response_header[0] ?? 'Unknown') . "</p>";
    } else {
        echo "<p style='color: green;'><strong>Success:</strong> API responded</p>";
        echo "<p>HTTP Status: " . ($http_response_header[0] ?? 'Unknown') . "</p>";
        
        $data = json_decode($response, true);
        if ($data) {
            echo "<p><strong>Response:</strong></p>";
            echo "<pre>" . json_encode($data, JSON_PRETTY_PRINT) . "</pre>";
        } else {
            echo "<p><strong>Raw Response:</strong></p>";
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
        }
    }
    
    echo "<hr>";
}

echo "<h2>Manual Test Commands</h2>";
echo "<p>You can also test manually with these cURL commands:</p>";
echo "<pre>";
echo "curl http://localhost/api/health\n";
echo "curl http://localhost/api/users\n";
echo "curl http://localhost/api/products\n";
echo "</pre>";

echo "<h2>Troubleshooting</h2>";
echo "<ul>";
echo "<li>Make sure Docker containers are running: <code>docker-compose ps</code></li>";
echo "<li>Check Nginx logs: <code>docker-compose logs nginx</code></li>";
echo "<li>Check PHP logs: <code>docker-compose logs app</code></li>";
echo "<li>Test with debug version: <a href='/api-debug.php/health'>/api-debug.php/health</a></li>";
echo "</ul>";
?>
