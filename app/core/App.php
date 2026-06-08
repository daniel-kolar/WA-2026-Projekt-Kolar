<?php
declare(strict_types=1);

class App
{
    public function run(): void
    {
        $router = new Router();
        $route  = $router->parse($_SERVER['REQUEST_URI'] ?? '/');

        $controllerName = ucfirst(strtolower($route['controller'])) . 'Controller';

        // Autoloader (registered in public/index.php) resolves the file path.
        if (!class_exists($controllerName)) {
            $this->renderNotFound();
            return;
        }

        $controller = new $controllerName();
        $action     = $route['action'];

        if (!method_exists($controller, $action)) {
            $this->renderNotFound();
            return;
        }

        call_user_func_array([$controller, $action], $route['params']);
    }

    private function renderNotFound(): void
    {
        http_response_code(404);
        echo '<h1>404 — Stránka nenalezena</h1>';
    }
}
