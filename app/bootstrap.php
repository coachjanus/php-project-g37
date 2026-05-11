<?php 
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
use App\Core\DotEnv;
use App\Core\{Request, Kernel};

(new DotEnv(dirname(__DIR__) . '/.env'))->load();

$kernel = new Kernel(enviroment: getenv(name: 'APP_ENV'));
$request = Request::createFromGlobals();
$kernel->handler($request);