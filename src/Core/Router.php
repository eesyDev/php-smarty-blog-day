<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Минимальный роутер: сопоставляет путь запроса с шаблоном вида /post/{id}
 * и вызывает метод контроллера, передавая параметры по имени.
 */
final class Router
{
    /** @var array<int, array{string, string, array{class-string, string}}> */
    private array $routes = [];

    public function __construct(private readonly View $view)
    {
    }

    /** @param array{class-string, string} $handler */
    public function get(string $pattern, array $handler): void
    {
        $this->routes[] = ['GET', $pattern, $handler];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = rtrim(parse_url($uri, PHP_URL_PATH) ?: '/', '/') ?: '/';

        foreach ($this->routes as [$routeMethod, $pattern, [$class, $action]]) {
            if ($routeMethod !== $method) {
                continue;
            }

            if (preg_match($this->toRegex($pattern), $path, $matches)) {
                $params = array_map('intval', array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
                (new $class($this->view))->$action(...$params);
                return;
            }
        }

        throw new NotFoundException();
    }

    /** /post/{id} -> #^/post/(?P<id>\d+)$# — параметры маршрутов только числовые */
    private function toRegex(string $pattern): string
    {
        return '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $pattern) . '$#';
    }
}
