<?php

$routes = [
     '/' => [
        'controller' => 'auth',
        'action' => 'login'
    ],
    '/note' => [
        'controller' => 'note',
        'action' => 'dashboard'
    ],
    '/login' => [
        'controller' => 'auth',
        'action' => 'login'
    ],
      '/logout' => [
        'controller' => 'auth',
        'action' => 'logout'
    ]
];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$route = $routes[$uri] ?? null;

if ($route === null) {
    http_response_code(404);
    echo "page introuvable";
    return;
}

if (
    $uri !== '/login' &&
    $uri !== '/' &&
    (!isset($_SESSION['connexion']) || $_SESSION['connexion']['role_id'] != 1)
) {
    header('Location: /login');
    exit;
}

$controller = $route['controller'];
$action = $route['action'];
$controllerFile = dirname(__DIR__) . "/controllers/$controller.controller.php";

if (file_exists($controllerFile)) {
    require $controllerFile;
    if (function_exists($action)) {
        $action();
    }
} else {
    http_response_code(404);
    echo "Not found";
}
