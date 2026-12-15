<?php

namespace App\Core;

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, array $action): void
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, array $action): void
    {
        $this->routes['POST'][$path] = $action;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $method = strtoupper($method);
        $action = $this->routes[$method][$path] ?? null;

        if (!$action) {
            http_response_code(404);
            exit('Halaman tidak ditemukan');
        }

        [$class, $fn] = $action;
        (new $class())->$fn();
    }
}
