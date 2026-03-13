<?php
/**
 * Digital Frame Store - Main Entry Point
 * 
 * @package DigitalFrameStore
 * @version 1.0.0
 */

// Load configuration
if (file_exists(__DIR__ . '/../config/config.php')) {
    require_once __DIR__ . '/../config/config.php';
}

// Autoloader
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(defined('SESSION_NAME') ? SESSION_NAME : 'dfs_session');
    session_start();
}

// Error handling
if (defined('DEBUG_MODE') && DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Simple router
$request = $_SERVER['REQUEST_URI'];
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
if ($basePath !== '/') {
    $request = substr($request, strlen($basePath));
}
$request = parse_url($request, PHP_URL_PATH);

// Route mapping
$routes = [
    '' => 'home',
    '/' => 'home',
    '/products' => 'products',
    '/product' => 'product_detail',
    '/cart' => 'cart',
    '/checkout' => 'checkout',
    '/account' => 'account',
    '/admin' => 'admin',
    '/api' => 'api',
];

// Determine controller
$controller = 'home';
foreach ($routes as $route => $ctrl) {
    if (strpos($request, $route) === 0 || preg_match('#^' . str_replace('/', '\/', $route) . '(/|$)#', $request)) {
        $controller = $ctrl;
        break;
    }
}

// Load controller
$controllerFile = __DIR__ . '/../src/Controllers/' . ucfirst($controller) . 'Controller.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClass = 'App\\Controllers\\' . ucfirst($controller) . 'Controller';
    $controllerInstance = new $controllerClass();
    $controllerInstance->handle();
} else {
    // Default home controller inline
    require_once __DIR__ . '/../templates/header.php';
    require_once __DIR__ . '/../templates/home.php';
    require_once __DIR__ . '/../templates/footer.php';
}
