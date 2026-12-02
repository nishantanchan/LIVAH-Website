<?php
declare(strict_types=1);

namespace App\Core;

/** Counts actions per IP in a time window, e.g. login attempts or form submissions. */
final class RateLimiter
{
    public static function tooMany(string $bucket, int $max, int $windowSeconds): bool
    {
        $count = (int) Database::value(
            'SELECT COUNT(*) FROM rate_limits WHERE bucket = ? AND ip = ? AND created_at > (NOW() - INTERVAL ? SECOND)',
            [$bucket, client_ip(), $windowSeconds]
        );
        return $count >= $max;
    }

    public static function hit(string $bucket): void
    {
        Database::insert('rate_limits', ['bucket' => $bucket, 'ip' => client_ip()]);

        // Occasionally clear out old rows so the table stays small.
        if (random_int(1, 50) === 1) {
            Database::run('DELETE FROM rate_limits WHERE created_at < (NOW() - INTERVAL 1 DAY)');
        }
    }

    public static function clear(string $bucket): void
    {
        Database::run('DELETE FROM rate_limits WHERE bucket = ? AND ip = ?', [$bucket, client_ip()]);
    }
}
