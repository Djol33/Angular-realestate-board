<?php
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);

class Router {
    private $routes = [];
    private $middlewares = [];
    
    public function addRoute($method, $path, $controller, $action) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }
    
    public function get($path, $controller, $action) {
        $this->addRoute('GET', $path, $controller, $action);
    }
    
    public function post($path, $controller, $action) {
        $this->addRoute('POST', $path, $controller, $action);
    }
    
    public function put($path, $controller, $action) {
        $this->addRoute('PUT', $path, $controller, $action);
    }
    
    public function delete($path, $controller, $action) {
        $this->addRoute('DELETE', $path, $controller, $action);
    }
    
    public function addMiddleware($middleware) {
        $this->middlewares[] = $middleware;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $basePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', __DIR__ . '/../..');
        $path = str_replace($basePath, '', $path);
        $path = rtrim($path, '/');

        if ($method === 'OPTIONS') {

            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
            header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
            header("Access-Control-Max-Age: 3600");
            http_response_code(200);
            exit;
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchPath($route['path'], $path)) {
                $this->executeRoute($route);
                return;
            }
        }

        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Route not found'
        ]);
    }

    private function matchPath($routePath, $requestPath) {
        $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $routePath);
        $pattern = '#^' . $pattern . '$#';

        return preg_match($pattern, $requestPath);
    }

    private function executeRoute($route) {
        $controllerName = $route['controller'];
        $actionName = $route['action'];

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
        if (!file_exists($controllerFile)) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Controller not found'
            ]);
            return;
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Controller class not found'
            ]);
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $actionName)) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Action method not found'
            ]);
            return;
        }

         $controller->$actionName();
    }
}
