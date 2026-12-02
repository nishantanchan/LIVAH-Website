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

    /** Store old input + errors and go back to the form. */
    public static function withErrors(array $errors, string $fallback = '/'): never
    {
        $input = $_POST;
        unset($input['_token'], $input['password'], $input['password_confirmation'], $input['current_password']);
        Session::flash('errors', $errors);
        Session::flash('old', $input);
        Session::flash('error', 'Please correct the highlighted fields.');
        self::back($fallback);
    }
}
