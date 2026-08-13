<?php

$routes = [
    '/' => [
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

// if (isset($route['method']) && $_SERVER['REQUEST_METHOD'] !== $route['method']) {
//     header('Location: /');
//     exit;
// }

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
