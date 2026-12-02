<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Renders a page view inside a layout. Views are plain PHP templates;
 * every dynamic value must be printed through e().
 */
final class View
{
    private const DIR = APP_PATH . '/Views/';

    public static function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $content = self::capture($view, $data);
        echo self::capture('layouts/' . $layout, $data + ['content' => $content]);
    }

    public static function capture(string $view, array $data = []): string
    {
        $file = self::DIR . $view . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("View not found: $view");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }

    public static function component(string $name, array $props = []): void
    {
        echo self::capture('components/' . $name, $props);
    }
}
