<?php 
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php'
;
use App\Core\{ DotEnv, Router};

use App\Core\{Request, Kernel};


(new DotEnv(dirname(__DIR__) . '/.env'))->load();

// function uri() {
//     return trim($_SERVER['REQUEST_URI'], '/');
// }

function template($view, $context) {
    $file = dirname(__DIR__)."/views/$view.php";
    ob_start();
    extract($context);
    include($file);
    return ob_get_clean();
}

function render($view, $context = [], $layout = "app") {
    ob_start();
    $content = template($view, $context);
    $layout = dirname(__DIR__)."/views/layouts/$layout.php";
    require_once($layout);
    return str_replace("{{ content }}", $content, ob_get_clean());
}

// $router = new Router();

// include dirname(__DIR__) . '/config/routes.php';

// $router->route(uri(), 'GET');

$kernel = new Kernel(enviroment: getenv(name: 'APP_ENV'));
$request = Request::createFromGlobals();
$kernel->handler($request);