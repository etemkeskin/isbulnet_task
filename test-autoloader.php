<?php

echo "<h1>Autoloader Test</h1>";

// Load bootstrap
require_once __DIR__ . '/bootstrap.php';

echo "<h2>Testing Class Loading</h2>";

$classes = [
    'App\\Config\\Database',
    'App\\Config\\QueryBuilder', 
    'App\\Model',
    'App\\Router'
];

foreach ($classes as $class) {
    echo "<p>Testing <strong>$class</strong>: ";
    
    if (class_exists($class)) {
        echo "<span style='color: green;'>✓ Loaded successfully</span></p>";
        
        // Try to instantiate if possible
        try {
            if ($class === 'App\\Config\\Database') {
                $instance = $class::getInstance();
                echo "<p style='margin-left: 20px;'>✓ Instance created successfully</p>";
            } elseif ($class === 'App\\Config\\QueryBuilder') {
                $instance = new $class();
                echo "<p style='margin-left: 20px;'>✓ Instance created successfully</p>";
            } elseif ($class === 'App\\Router') {
                $instance = new $class();
                echo "<p style='margin-left: 20px;'>✓ Instance created successfully</p>";
            }
        } catch (Exception $e) {
            echo "<p style='margin-left: 20px; color: orange;'>⚠ Instance creation failed: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<span style='color: red;'>✗ Class not found</span></p>";
    }
}

echo "<h2>File Structure Check</h2>";

$files = [
    'app/Config/Database.php',
    'app/Config/QueryBuilder.php',
    'app/Model.php',
    'app/Router.php',
    'vendor/autoload.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    echo "<p><strong>$file</strong>: ";
    
    if (file_exists($path)) {
        echo "<span style='color: green;'>✓ Exists</span>";
        echo " (" . filesize($path) . " bytes)</p>";
    } else {
        echo "<span style='color: red;'>✗ Not found</span></p>";
    }
}

echo "<h2>Composer Autoloader</h2>";

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    echo "<p style='color: green;'>✓ Composer autoloader found</p>";
    
    // Check if composer is properly installed
    if (file_exists(__DIR__ . '/composer.json')) {
        echo "<p style='color: green;'>✓ composer.json found</p>";
        
        // Try to regenerate autoloader
        echo "<p><strong>To regenerate autoloader, run:</strong></p>";
        echo "<pre>composer dump-autoload</pre>";
    }
} else {
    echo "<p style='color: orange;'>⚠ Composer autoloader not found</p>";
    echo "<p>Run: <code>composer install</code> to generate the autoloader</p>";
}

echo "<h2>Manual Test</h2>";
echo "<p>Try creating a QueryBuilder instance:</p>";

try {
    $qb = new App\Config\QueryBuilder();
    echo "<p style='color: green;'>✓ QueryBuilder created successfully!</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ QueryBuilder creation failed: " . $e->getMessage() . "</p>";
}

?>
