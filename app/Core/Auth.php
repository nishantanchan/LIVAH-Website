<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\Admin;

final class Auth
{
    private const SESSION_KEY = 'admin_id';
    private const IDLE_TIMEOUT = 7200; // seconds
    /** Valid bcrypt hash of a random string, only used when no admin account exists yet. */
    private const DUMMY_HASH = '$2y$12$kRfpQmPxHpJGNNC.QkLns.6FS3stUty85MdunIrtGtGKLi2B48i6i';

    public static function attempt(string $email, string $password): bool
    {
        $admin = Admin::findByEmail($email);

        // When the email is unknown, still check the password against a real hash (same algorithm and cost),
        // so the response time does not reveal which emails have an account.
        $hash = $admin['password_hash'] ?? Admin::anyPasswordHash() ?? self::DUMMY_HASH;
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
