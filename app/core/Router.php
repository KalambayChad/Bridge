<?php

class Router
{
    public function dispatch(): void
    {
        $controllerName = $_GET['controller'] ?? 'home';
        $action = $_GET['action'] ?? 'index';

        $controllerClass = ucfirst(strtolower($controllerName)) . 'Controller';
        $controllerFile = __DIR__ . '/../controllers/' . $controllerClass . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            exit('Contrôleur introuvable.');
        }

        require_once $controllerFile;

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            exit('Classe du contrôleur introuvable.');
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            http_response_code(404);
            exit('Action introuvable.');
        }

        $controller->$action();
    }
}