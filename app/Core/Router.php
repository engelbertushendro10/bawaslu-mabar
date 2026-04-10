<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<string, callable|array{class-string, string}>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, callable|array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = App::pathWithoutBase($path);

        $handler = $this->routes[$method][$path] ?? null;
        if ($handler === null) {
            if (str_starts_with($path, '/api/')) {
                Response::json(['ok' => false, 'error' => 'not_found'], 404);
            }
            Response::html('<h1>404</h1>', 404);
        }

        if (is_array($handler)) {
            [$class, $action] = $handler;
            $obj = new $class();
            $obj->{$action}();
            return;
        }

        $handler();
    }
}
