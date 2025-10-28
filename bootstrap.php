<?php

// Autoloader (simple PSR-4 style autoloader)
spl_autoload_register(function ($class) {
    $prefix = '';
    $base_dir = __DIR__ . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Load environment variables
require_once __DIR__ . '/config/Env.php';

use Config\Env;

// Load .env file
Env::load(__DIR__ . '/.env');

// Set error reporting based on environment
if (Env::get('APP_ENV') === 'development' || Env::toBool(Env::get('APP_DEBUG'))) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Set timezone
date_default_timezone_set('UTC');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
