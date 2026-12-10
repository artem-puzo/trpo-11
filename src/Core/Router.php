<?php

namespace App\Core;

class Router
{
    private string $routesFile;
    private array $routes = [];

    // путь к csv передаём в конструкторе, чтобы Router не зависел от места запуска
    public function __construct(string $routesFile)
    {
        $this->routesFile = $routesFile;
        $this->loadRoutes();
    }

    // читаем routes.csv: method;path;controller;action
    private function loadRoutes(): void
    {
        if (!is_file($this->routesFile)) {
            return; // пустая таблица -> любой адрес даст 404
        }

        $lines = file($this->routesFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        // в файле в начале стоит BOM, его надо убрать, иначе заголовок "method" не совпадёт
        $lines[0] = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);

        array_shift($lines); // первая строка - заголовок

        foreach ($lines as $line) {
            $parts = explode(';', $line);
            if (count($parts) < 4) {
                continue;
            }
            [$method, $path, $controller, $action] = $parts;
            $this->routes[$method . ' ' . $path] = [trim($controller), trim($action)];
        }
    }

    // возвращает [Контроллер, метод] или null, если маршрута нет
    public function match(string $method, string $uri): ?array
    {
        $path = parse_url($uri, PHP_URL_PATH);
        if ($path === null || $path === false || $path === '') {
            $path = '/';
        }
        // /catalog/ и /catalog считаем одним адресом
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
