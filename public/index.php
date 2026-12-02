<?php
declare(strict_types=1);

// Local development (php -S): let the built-in server serve real files such as CSS and images.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

require dirname(__DIR__) . '/app/bootstrap.php';

// Security headers. The CSP allows no inline scripts or styles.
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; script-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'; object-src 'none'");
if (is_https()) {
    header('Strict-Transport-Security: max-age=31536000');
}
if (str_starts_with(current_path(), '/admin')) {
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
}

$router = require APP_PATH . '/routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'] === 'POST' ? 'POST' : 'GET', current_path());
