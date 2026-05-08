<?php
// Main Entry Point / Router

require_once 'config/config.php';
require_once 'core/Router.php';
require_once 'core/Controller.php';

// Autoloader (Simple version)
spl_autoload_register(function ($class) {
    $path = str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

use Core\Router;

$router = new Router();

// Define Routes
$router->add('/', 'DashboardController', 'index');
$router->add('/dashboard', 'DashboardController', 'index');
$router->add('/products', 'ProductController', 'index');
$router->add('/products/add', 'ProductController', 'create');

// Get the URL and Method
$url = $_SERVER['REQUEST_URI'];
// Handle subdirectories (e.g., /POS-system/)
$url = str_replace('/POS-system', '', $url);
if ($url == '') $url = '/';

$method = $_SERVER['REQUEST_METHOD'];

// Dispatch the route
$router->dispatch($url, $method);
