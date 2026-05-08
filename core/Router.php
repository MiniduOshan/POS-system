<?php

namespace Core;

class Router {
    protected $routes = [];

    public function add($route, $controller, $action, $method = 'GET') {
        $this->routes[] = [
            'route' => $route,
            'controller' => $controller,
            'action' => $action,
            'method' => $method
        ];
    }

    public function dispatch($url, $method) {
        // Remove query string
        $url = explode('?', $url)[0];
        
        // Basic routing logic
        foreach ($this->routes as $route) {
            if ($route['route'] === $url && $route['method'] === $method) {
                $controllerName = "App\\Controllers\\" . $route['controller'];
                $action = $route['action'];

                if (class_exists($controllerName)) {
                    $controller = new $controllerName();
                    if (method_exists($controller, $action)) {
                        $controller->$action();
                        return;
                    }
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "404 Not Found";
    }
}
