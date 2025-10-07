<?php

// Bootstrap file to load all dependencies and autoloader

// Load Composer autoloader if it exists
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    // Fallback manual autoloader
    spl_autoload_register(function ($class) {
        // Convert namespace to file path
        $prefix = 'App\\';
        $baseDir = __DIR__ . '/app/';
        
        // Check if the class uses the namespace prefix
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            // No, move to the next registered autoloader
            return;
        }
        
        // Get the relative class name
        $relativeClass = substr($class, $len);
        
        // Replace the namespace prefix with the base directory, replace namespace
        // separators with directory separators in the relative class name, append
        // with .php
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        
        // If the file exists, require it
        if (file_exists($file)) {
            require $file;
        }
    });
}

// Load core classes manually as backup
$coreFiles = [
    'app/Config/Database.php',
    'app/Config/QueryBuilder.php',
    'app/Model.php',
    'app/Router.php'
];

foreach ($coreFiles as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        require_once __DIR__ . '/' . $file;
    }
}
