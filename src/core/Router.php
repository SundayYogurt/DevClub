<?php
class Router
{
    public static function dispatch(): void
    {
        $url = $_GET['url'] ?? 'home';
        $url = trim($url, characters: '/');
        $parts = explode('/', $url);

        $controllerName = ucfirst($parts[0] ?? 'student') . "Controller";
        $method = $parts[1] ?? 'index';
        $param = $parts[2] ?? null;

        $controllerFile = __DIR__ . "/../controllers/{$controllerName}.php";
        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "Controller not found";
            return;
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            http_response_code(500);
            echo "Controller class not found";
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            http_response_code(404);
            echo "Method not found";
            return;
        }

        $controller->$method($param);
    }
}