<?php

namespace App\Core;

class Router
{
    private string $routesFile;
    private array $routes = [];

    public function __construct(string $routesFile)
    {
        $this->routesFile = $routesFile;
        $this->loadRoutes();
    }

    private function loadRoutes(): void
    {
        if (!is_file($this->routesFile)) {
            return;
        }

        $lines = file($this->routesFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $lines[0] = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);

        array_shift($lines);

        foreach ($lines as $line) {
            $parts = explode(';', $line);
            if (count($parts) < 4) {
                continue;
            }
            [$method, $path, $controller, $action] = $parts;
            $this->routes[$method . ' ' . $path] = [trim($controller), trim($action)];
        }
    }

    public function match(string $method, string $uri): ?array
    {
        $path = parse_url($uri, PHP_URL_PATH);
        if ($path === null || $path === false || $path === '') {
            $path = '/';
        }
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $this->routes[$method . ' ' . $path] ?? null;
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}
