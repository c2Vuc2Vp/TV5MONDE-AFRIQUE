<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/inc/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Pas besoin de "use" pour AltoRouter
$router = new AltoRouter();

// Définis la base path si ton projet n'est pas à la racine du serveur
$basePath = '/TV5/public';  // Remplace par le chemin de ton projet
$router->setBasePath($basePath);

// Définis les routes
$router->map('GET', '/', 'HomeController#index', 'home');
$router->map('GET|POST', '/login', 'AuthController#login', 'login');
$router->map('POST', '/ajax-login', 'AuthController#handleLogin', 'ajax_login');
$router->map('GET', '/test', function() {
    echo "Test route works!";
}, 'test');
$router->map('GET', '/simple', function() {
    echo "Simple route works!";
}, 'simple');

error_log("Current URI: " . $_SERVER['REQUEST_URI']);
// Match la route actuelle
$match = $router->match();

// Gère la route
if ($match) {
    list($controller, $action) = explode('#', $match['target']);
    error_log("Controller: $controller, Action: $action");
    require __DIR__ . "/../app/controllers/$controller.php";
    $controller = new $controller();
    $controller->$action();
} else {
    error_log("No match for route: " . $_SERVER['REQUEST_URI']);
    header("HTTP/1.0 404 Not Found");
    echo "Page not found";
}