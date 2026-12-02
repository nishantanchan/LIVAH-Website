<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Models\Setting;

/** Read a config value with dot notation, e.g. config('db.host'). */
function config(string $key, mixed $default = null): mixed
{
    $value = $GLOBALS['__config'] ?? [];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Escape for HTML output. Use for every dynamic value printed in a view. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Path prefix when the site is installed in a sub-folder (from app.url). */
function base_path(): string
{
    static $base = null;
    return $base ??= rtrim((string) parse_url((string) config('app.url', ''), PHP_URL_PATH), '/');
}

function url(string $path = '/', array $query = []): string
{
    $url = base_path() . '/' . ltrim($path, '/');
    return $query ? $url . '?' . http_build_query($query) : $url;
}

function absolute_url(string $path = '/'): string
{
    $parts = parse_url((string) config('app.url', ''));
    $origin = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '') . (isset($parts['port']) ? ':' . $parts['port'] : '');
    return $origin . url($path);
}

/** Public asset URL with a cache-busting version based on the file's modification time. */
function asset(string $path): string
{
    $file = PUBLIC_PATH . '/assets/' . ltrim($path, '/');
    $version = is_file($file) ? (string) filemtime($file) : '1';
    return url('assets/' . ltrim($path, '/'), ['v' => $version]);
}

function upload_url(?string $path): ?string
{
    return $path ? url('uploads/' . ltrim($path, '/')) : null;
}

function setting(string $key, string $default = ''): string
{
    return Setting::get($key, $default);
}

/** Editable website text (admin → Website content), falling back to the default wording. */
function content(string $key): string
{
    return App\Support\SiteContent::get($key);
}

/** @return string[] */
function content_lines(string $key): array
{
    return App\Support\SiteContent::lines($key);
}

/** @return array<int, array{0: string, 1: string}> */
function content_pairs(string $key): array
{
    return App\Support\SiteContent::pairs($key);
}

/** Escape text, then turn *words* into gold italics (<em>). Safe for any input. */
function rich(?string $text): string
{
    return (string) preg_replace('/\*([^*\n]+)\*/', '<em>$1</em>', e($text));
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

/** Previously submitted value after a failed validation redirect. */
function old(string $key, mixed $default = ''): mixed
{
    $old = Session::getFlash('old', []);
    return $old[$key] ?? $default;
}

/** True when the previous request was a failed form submission (old input was flashed). */
function has_old(): bool
{
    return Session::getFlash('old') !== null;
}

function field_error(string $key): ?string
{
    $errors = Session::getFlash('errors', []);
    return $errors[$key] ?? null;
}

function component(string $name, array $props = []): void
{
    View::component($name, $props);
}

/** Path of the current request, without the install sub-folder. */
function current_path(): string
{
    $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $base = base_path();
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base));
    }
    return '/' . trim($path, '/');
}

function is_active_path(string $prefix): bool
{
    $path = current_path();
    return $prefix === '/' ? $path === '/' : str_starts_with($path, $prefix);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = str_replace('&', ' and ', $text);
    $text = (string) preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'item';
}

function excerpt(?string $text, int $length = 140): string
{
    $text = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $text)));
    return mb_strlen($text) > $length ? rtrim(mb_substr($text, 0, $length - 1)) . '…' : $text;
}

/** Plain text to safe HTML paragraphs. */
function paragraphs(?string $text): string
{
    $blocks = preg_split('/\R{2,}/', trim((string) $text)) ?: [];
    return implode('', array_map(
        static fn (string $p): string => '<p>' . nl2br(e(trim($p))) . '</p>',
        array_filter($blocks, static fn (string $p): bool => trim($p) !== '')
    ));
}

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function format_date(?string $datetime, string $format = 'd M Y, H:i'): string
{
    return $datetime ? date($format, (int) strtotime($datetime)) : '';
}
