<?php
namespace App\Core;

final class Router
{
    protected array $routes = [];

    public function add($method, $uri, $controller, $action)
    { 
        $this->routes[] = [
            'uri' => $uri,
            'controller' => $controller,
            'method' => $method,
            'action' => $action,
        ];
        return $this;
    }

    public function get($uri, $controller, $action) 
    {
        return $this->add('GET', $uri, $controller, $action);
    }

    public function post($uri, $controller, $action) 
    {
        return $this->add('POST', $uri, $controller, $action);
    }

    public function put($uri, $controller, $action) 
    {
        return $this->add('PUT', $uri, $controller, $action);
    }

    public function delete($uri, $controller, $action) 
    {
        return $this->add('DELETE', $uri, $controller, $action);
    }
    public function patch($uri, $controller, $action) 
    {
        return $this->add('PATCH', $uri, $controller, $action);
    }
    
    // public function route($uri, $method) 
    // {
    //     foreach ($this->routes as $route) {
    //         if ($route['uri'] === $uri && $route['method'] === strtoupper($method)) {
    //             $controller = $route['controller'];
    //             $action = $route['action'];
    //             return (new $controller())->$action();
    //         }
    //     }
    //         $this->abort();
    // }

    public function route($uri, $method): mixed   {
        foreach ($this->routes as $route) {
            if ($route['method'] === strtoupper(string: $method))
                if ($route['uri'] === $uri) {
                    $controller = $route['controller'];
                    $action = $route['action'];
                    return (new $controller())->$action();
                }
                else {
                    if (str_contains(haystack: $route['uri'], needle: '{')) {
                        $pattern ="%^".preg_replace('/{([a-zA-Z0-9]+)}/', '(?<$1>[0-9]+)', $route['uri'])."$%";
                        preg_match(pattern: $pattern, subject: $uri, matches: $matches);
                        array_shift(array: $matches);
                        if ($matches) {
                                $controller = $route['controller'];
                                $action = $route['action'];
                                return (new $controller())->$action($matches);
                        }
                    }
                }
        }
        $this->abort();   
    }

    protected function abort($code = 404) {
        http_response_code($code);
        die();
    }    
}
