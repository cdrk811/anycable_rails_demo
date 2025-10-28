<?php

namespace App\Controllers;

use Config\Env;
use Config\Config;

class BaseController
{
    protected function view($viewName, $data = [])
    {
        extract($data);
        
        $viewPath = __DIR__ . '/../../views/' . $viewName . '.php';
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            throw new \Exception("View not found: {$viewName}");
        }
    }

    protected function redirect($url)
    {
        header("Location: {$url}");
        exit;
    }

    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
