<?php

namespace App\Core;

class Router
{
    protected $routes = [];

    public function get($path, $handler)
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post($path, $handler)
    {
        $this->addRoute('POST', $path, $handler);
    }

    protected function addRoute($method, $path, $handler)
    {
        $this->routes[$method][$path] = $handler;
    }

    public function dispatch($uri, $method)
    {
        $path = parse_url($uri, PHP_URL_PATH);

        // Remove query string
        if (strpos($path, '?') !== false) {
            $path = substr($path, 0, strpos($path, '?'));
        }

        if (isset($this->routes[$method][$path])) {
            $handler = $this->routes[$method][$path];
            $this->callAction($handler);
        } else {
            http_response_code(404);
            echo "404 Not Found";
        }
    }

    protected function callAction($handler)
    {
        list($controller, $action) = explode('@', $handler);
        $controllerClass = "App\\Controllers\\{$controller}";

        if (class_exists($controllerClass)) {
            $controllerInstance = new $controllerClass();
            if (method_exists($controllerInstance, $action)) {
                $controllerInstance->$action();
            } else {
                echo "Method {$action} not found in controller {$controller}";
            }
        } else {
            echo "Controller {$controller} not found";
        }
    }
}
