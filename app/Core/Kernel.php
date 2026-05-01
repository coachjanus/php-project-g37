<?php
declare(strict_types=1);

namespace App\Core;

use App\Core\{Request};
use App\Core\Router;

final class Kernel
{
    public function __construct(private string $enviroment)
    {
        $this->enviroment = $enviroment;
        \error_reporting(error_level: 0);
        if($enviroment === 'dev') {
            \error_reporting(error_level: E_ALL);
            \ini_set(option: 'display_errors',value: '1');
        }
        $this->boot();

    }
    private function boot(): void
    {
        date_default_timezone_set(timezoneId: getenv(name: 'APP_TIMEZONE') ?? 'UTC');
    }

    public function handler(Request $request): void
    {
        $router = new Router();

        require_once dirname(path: __DIR__, levels: 2)."/config/routes.php";
       
        $router->route(uri: $request->uri(), method: $request->getMethod());
    }
}