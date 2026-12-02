<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\Admin;

final class Auth
{
    private const SESSION_KEY = 'admin_id';
    private const IDLE_TIMEOUT = 7200; // seconds

    public static function attempt(string $email, string $password): bool
    {
        $admin = Admin::findByEmail($email);

        // Verify against a dummy hash when the user does not exist, so timing does not reveal valid emails.
        $hash = $admin['password_hash'] ?? '$2y$10$usesomesillystringforsaltuJqWkC4Oeg4oVfWxkbN0cvcTvYqTe';
        if (!password_verify($password, $hash) || !$admin) {
            return false;
        }

        if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
            Admin::updatePassword((int) $admin['id'], $password);
        }

        self::login((int) $admin['id']);
        return true;
    }

    public static function login(int $adminId): void
    {
        Session::regenerate();
        Session::set(self::SESSION_KEY, $adminId);
        Session::set('admin_last_seen', time());
        Admin::touchLogin($adminId);
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    public static function id(): ?int
    {
        $id = Session::get(self::SESSION_KEY);
        if (!is_int($id)) {
            return null;
        }
        if (time() - (int) Session::get('admin_last_seen', 0) > self::IDLE_TIMEOUT) {
            self::logout();
            return null;
        }
        Session::set('admin_last_seen', time());
        return $id;
    }

    public static function check(): bool
    {
        return self::id() !== null;
    }

    public static function user(): ?array
    {
        static $user = null;
        $id = self::id();
        return $id === null ? null : ($user ??= Admin::find($id));
    }
}
