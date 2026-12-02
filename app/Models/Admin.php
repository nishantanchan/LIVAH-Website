<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Admin extends Model
{
    protected static string $table = 'admins';

    public static function findByEmail(string $email): ?array
    {
        return Database::one('SELECT * FROM admins WHERE email = ?', [mb_strtolower(trim($email))]);
    }

    /** Any existing password hash, used to keep failed sign-ins for unknown emails equally slow. */
    public static function anyPasswordHash(): ?string
    {
        $hash = Database::value('SELECT password_hash FROM admins ORDER BY id LIMIT 1');
        return is_string($hash) ? $hash : null;
    }

    public static function count(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM admins');
    }

    public static function register(string $name, string $email, string $password): int
    {
        return self::create([
            'name' => $name,
            'email' => mb_strtolower(trim($email)),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }

    public static function updatePassword(int $id, string $password): void
    {
        self::update($id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    public static function touchLogin(int $id): void
    {
        Database::run('UPDATE admins SET last_login_at = NOW() WHERE id = ?', [$id]);
    }
}
