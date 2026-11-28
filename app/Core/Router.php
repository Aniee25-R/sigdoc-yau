<?php
namespace App\Core;

class Router {
    private array $routes = [];

    public function get(string $path, array $handler): void { $this->addRoute('GET', $path, $handler); }
    public function post(string $path, array $handler): void { $this->addRoute('POST', $path, $handler); }

    private function addRoute(string $method, string $path, array $handler): void {
        $this->routes[] = ['method' => $method, 'path' => $path, 'handler' => $handler];
    }

    public function dispatch(Request $request): void {
        $method = $request->method();
        $uri = $request->uri();
        $uri = preg_replace('/\?.*/', '', $uri);
        $uri = rtrim($uri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                [$controllerClass, $methodName] = $route['handler'];

                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    if (method_exists($controller, $methodName)) {
                        $controller->$methodName($params);
                        return;
                    }
                }
                http_response_code(500);
                echo "Error: Controller or method not found";
                return;
            }
        }

        http_response_code(404);
        echo "404 - Página no encontrada";
    }
}
