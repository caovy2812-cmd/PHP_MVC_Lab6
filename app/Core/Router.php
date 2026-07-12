<?php
namespace App\Core;

class Router {
    private array $routes = [];

    
    public function get(string $route, array|callable $callback): void {
        $this->routes['GET'][$route] = $callback;
    }

    public function post(string $route, array|callable $callback): void {
        $this->routes['POST'][$route] = $callback;
    }

    public function dispatch(string $method, string $path): void {
        $path = parse_url($path, PHP_URL_PATH) ?: '/';

        
        $routeExists = false;
        foreach ($this->routes as $m => $paths) {
            if (isset($paths[$path])) { 
                $routeExists = true; 
                break; 
            }
        }

        
        if (isset($this->routes[$method][$path])) {
            $callback = $this->routes[$method][$path];
            
            
            if (is_callable($callback)) {
                $callback();
                return;
            }
            
            
            [$controllerClass, $action] = $callback;
            if (class_exists($controllerClass)) {
                $controller = new $controllerClass();
                $controller->$action();
                return;
            }
        }

        
        if ($routeExists) {
            http_response_code(405);
            header('Content-Type: application/json');
            echo json_encode(['error' => '405 Method Not Allowed']);
            return;
        }

    
        http_response_code(404);
        echo "<h1>404 Not Found</h1><p>Đường dẫn không tồn tại trên hệ thống.</p>";
    }
}