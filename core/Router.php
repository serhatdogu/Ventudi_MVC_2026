<?php

namespace Core;

class Router
{
    public function dispatch()
    {
        $url = $_GET['url'] ?? 'home/index';

        $parts = explode('/', trim($url, '/'));

        $controllerName = ucfirst($parts[0]) . 'Controller';
        $method = $parts[1] ?? 'index';
        $params = array_slice($parts, 2);

        $controllerClass = "App\\Controllers\\$controllerName";

        if (!class_exists($controllerClass)) {
            die("Controller bulunamadı: $controllerClass");
        }

        $controller = new $controllerClass;

        if (!method_exists($controller, $method)) {
            die("Metot bulunamadı: $method");
        }

        call_user_func_array([$controller, $method], $params);
    }
}
