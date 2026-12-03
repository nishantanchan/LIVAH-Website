<?php
declare(strict_types=1);

use App\Core\Database;
use App\Core\Session;

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// PHPMailer (bundled in app/Lib/PHPMailer, no Composer needed)
spl_autoload_register(static function (string $class): void {
    $prefix = 'PHPMailer\\PHPMailer\\';
    if (strncmp($class, $prefix, strlen($prefix)) === 0) {
        $file = APP_PATH . '/Lib/PHPMailer/' . substr($class, strlen($prefix)) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = APP_PATH . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require APP_PATH . '/helpers.php';

$configFile = BASE_PATH . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Configuration missing: copy config/config.example.php to config/config.php.');
}
$GLOBALS['__config'] = require $configFile;

$isDev = config('app.env') === 'development';
error_reporting(E_ALL);
ini_set('display_errors', $isDev ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');
date_default_timezone_set((string) config('app.timezone', 'UTC'));

set_exception_handler(static function (Throwable $e) use ($isDev): void {
    error_log((string) $e);
    http_response_code(500);
    if ($isDev) {
        echo '<pre>' . e((string) $e) . '</pre>';
        return;
    }
    echo 'Something went wrong. Please try again later.';
});

Database::connect(config('db'));
Session::start();
