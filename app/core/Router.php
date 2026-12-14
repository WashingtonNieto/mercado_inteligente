<?php
declare(strict_types=1);

class Router
{
    public function dispatch(): void
    {
        $url = $_GET['url'] ?? 'home/index';
        $url = trim(filter_var($url, FILTER_SANITIZE_URL), '/');
        $segments = explode('/', $url);

        $controllerName = !empty($segments[0]) ? ucfirst(strtolower($segments[0])) . 'Controller' : 'HomeController';
        $methodName     = $segments[1] ?? 'index';
        $params         = array_slice($segments, 2);

        $controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            die("Controlador no encontrado: {$controllerName}");
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            http_response_code(500);
            die("Clase de controlador inválida: {$controllerName}");
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $methodName)) {
            http_response_code(404);
            die("Acción no encontrada: {$methodName}");
        }

        call_user_func_array([$controller, $methodName], $params);
    }
}
