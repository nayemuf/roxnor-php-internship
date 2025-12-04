<?php

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

use App\Core\Router;
use App\Core\Database;

// Load environment variables (simple implementation for this project)
// In a real project, use vlucas/phpdotenv
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && substr($line, 0, 1) !== '#') {
            list($name, $value) = explode('=', $line, 2);
            $_ENV[$name] = $value;
            putenv("$name=$value");
        }
    }
}

// Define routes
$router = new Router();

// Auth Routes
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@authenticate');
$router->get('/register', 'AuthController@register');
$router->post('/register', 'AuthController@store');
$router->get('/logout', 'AuthController@logout');

// Protected Routes
$router->get('/', 'SubmissionController@index'); // Dashboard/Form
$router->post('/submission', 'SubmissionController@store');
$router->get('/reports', 'ReportController@index');

// Run the router
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
