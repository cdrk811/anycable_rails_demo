<?php

// Bootstrap the application
require_once __DIR__ . '/../bootstrap.php';

use Config\Env;
use Config\Config;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Config::get('app.name'); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 { color: #333; }
        .env-item {
            padding: 10px;
            margin: 10px 0;
            background: #f9f9f9;
            border-left: 4px solid #4CAF50;
        }
        .label { font-weight: bold; color: #666; }
        .value { color: #333; margin-left: 10px; }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>PHP .env Configuration Example</h1>
        
        <h2>Environment Variables Loaded:</h2>
        
        <div class="env-item">
            <span class="label">App Name:</span>
            <span class="value"><?php echo Env::get('APP_NAME', 'Not Set'); ?></span>
        </div>
        
        <div class="env-item">
            <span class="label">Environment:</span>
            <span class="value"><?php echo Env::get('APP_ENV', 'Not Set'); ?></span>
        </div>
        
        <div class="env-item">
            <span class="label">Debug Mode:</span>
            <span class="value"><?php echo Env::toBool(Env::get('APP_DEBUG')) ? 'Enabled' : 'Disabled'; ?></span>
        </div>
        
        <div class="env-item">
            <span class="label">App URL:</span>
            <span class="value"><?php echo Env::get('APP_URL', 'Not Set'); ?></span>
        </div>
        
        <div class="env-item">
            <span class="label">Database Host:</span>
            <span class="value"><?php echo Env::get('DB_HOST', 'Not Set'); ?></span>
        </div>
        
        <div class="env-item">
            <span class="label">Database Name:</span>
            <span class="value"><?php echo Env::get('DB_NAME', 'Not Set'); ?></span>
        </div>

        <h2>Using Config Helper (Dot Notation):</h2>
        
        <div class="env-item">
            <span class="label">Config::get('app.name'):</span>
            <span class="value"><?php echo Config::get('app.name'); ?></span>
        </div>
        
        <div class="env-item">
            <span class="label">Config::get('database.host'):</span>
            <span class="value"><?php echo Config::get('database.host'); ?></span>
        </div>
        
        <div class="env-item">
            <span class="label">Config::get('mail.host'):</span>
            <span class="value"><?php echo Config::get('mail.host', 'Not Set'); ?></span>
        </div>
    </div>
</body>
</html>
