<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    /** Redirect to an internal path. Only local paths are accepted, so this can't be used as an open redirect. */
    public static function redirect(string $path, array $query = []): never
    {
        header('Location: ' . url($path, $query), true, 303);
        exit;
    }

    public static function back(string $fallback = '/'): never
    {
        $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
        $host = (string) parse_url((string) config('app.url'), PHP_URL_HOST);
        if ($referer !== '' && parse_url($referer, PHP_URL_HOST) === $host) {
            header('Location: ' . $referer, true, 303);
            exit;
        }
        self::redirect($fallback);
    }

    /** JSON answer for the admin's background requests. */
    public static function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /** Store old input + errors and go back to the form. */
    public static function withErrors(array $errors, string $fallback = '/'): never
    {
        $input = $_POST;
        unset($input['_token'], $input['password'], $input['password_confirmation'], $input['current_password'], $input['smtp_password']);
        Session::flash('errors', $errors);
        Session::flash('old', $input);
        Session::flash('error', 'Please correct the highlighted fields.');
        self::back($fallback);
    }
}
