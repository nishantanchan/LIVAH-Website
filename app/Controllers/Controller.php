<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Router;
use App\Core\View;

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        View::render($view, $data, $layout);
    }

    /** Return the record or show the 404 page. */
    protected function orNotFound(?array $record): array
    {
        return $record ?? Router::notFound();
    }

    protected function queryInt(string $key, int $default = 0): int
    {
        $value = $_GET[$key] ?? '';
        return is_string($value) && ctype_digit($value) ? (int) $value : $default;
    }

    protected function postInt(string $key, int $default = 0): int
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) && ctype_digit($value) ? (int) $value : $default;
    }

    protected function queryString(string $key, int $maxLength = 100): string
    {
        $value = $_GET[$key] ?? '';
        return is_string($value) ? mb_substr(trim($value), 0, $maxLength) : '';
    }
}
