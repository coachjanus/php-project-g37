<?php

// echo "<a href='/'>Home</a> | <a href='/about'>About</a> | <a href='/contact'>Contact</a>";

function uri() {
    return trim($_SERVER['REQUEST_URI'], '/');
}

function template($view, $context) {
    $file = dirname(__DIR__)."/views/$view.php";
    ob_start();
    extract($context);
    include($file);
    return ob_get_clean();
}

function render($view, $context = []) {
    ob_start();
    $content = template($view, $context);
    $layout = dirname(__DIR__)."/views/layouts/app.php";
    require_once($layout);
    return str_replace("{{ content }}", $content, ob_get_clean());
}

require_once dirname(__DIR__)."/app/Core/DotEnv.php";
(new DotEnv(dirname(__DIR__) . '/.env'))->load();

$routes = include dirname(__DIR__) . '/config/routes.php';
$request = uri();

if (array_key_exists($request, $routes)) {
    include_once "Controllers/{$routes[$request]}.php";
    $controller = new $routes[$request]();
    $controller->index();
} else {
    echo "404 Not Found";
}