<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Minimal router. Patterns support {slug} and {id} placeholders.
 * Every POST request is CSRF-checked before reaching a controller.
 */
final class Router
{
    private array $routes = [];

    private const PLACEHOLDERS = [
        '{slug}' => '([a-z0-9-]+)',
        '{id}'   => '(\d+)',
        '{imageId}' => '(\d+)',
    ];

    public function get(string $path, array $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    private function add(string $method, string $path, array $handler, array $middleware): void
    {
        $regex = '#^' . strtr(rtrim($path, '/') ?: '/', self::PLACEHOLDERS) . '$#';
        $this->routes[$method][] = compact('regex', 'handler', 'middleware');
    }

    public function dispatch(string $method, string $path): void
    {
        $path = rtrim($path, '/') ?: '/';

        foreach ($this->routes[$method] ?? [] as $route) {
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            if ($method === 'POST' && !Csrf::verify($_POST['_token'] ?? null)) {
                http_response_code(419);
                View::render('pages/error', ['code' => 419, 'message' => 'Your session expired. Please go back, refresh the page and try again.']);
                return;
            }

            if (in_array('auth', $route['middleware'], true) && !Auth::check()) {
                Response::redirect('admin/login');
            }

            [$class, $action] = $route['handler'];
            $args = array_map(
                static fn (string $v): string|int => ctype_digit($v) ? (int) $v : $v,
                array_slice($matches, 1)
            );
            (new $class())->$action(...$args);
            return;
        }

        self::notFound();
    }

    public static function notFound(): never
    {
        http_response_code(404);
        View::render('pages/error', ['code' => 404, 'message' => 'The page you are looking for could not be found.']);
        exit;
    }
}
