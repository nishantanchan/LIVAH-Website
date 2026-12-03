<?php
declare(strict_types=1);

namespace App\Support;

/**
 * Server-only secret key (storage/keys/app.key, created automatically and never in the database or git).
 * Used to encrypt the email password stored in the database and to sign unsubscribe links.
 */
final class Secret
{
    private static ?string $key = null;

    private static function key(): string
    {
        if (self::$key !== null) {
            return self::$key;
        }
        $configured = (string) config('app.key', '');
        if ($configured !== '') {
            return self::$key = hash('sha256', $configured, true);
        }
        $dir = BASE_PATH . '/storage/keys';
        $file = $dir . '/app.key';
        if (!is_file($file)) {
            if (!is_dir($dir)) {
                @mkdir($dir, 0700, true);
            }
            @file_put_contents($dir . '/.htaccess', "Require all denied\n");
            $handle = @fopen($file, 'x'); // 'x' fails if another request created it first
            if ($handle) {
                fwrite($handle, bin2hex(random_bytes(32)));
                fclose($handle);
                @chmod($file, 0600);
            }
        }
        $hex = trim((string) @file_get_contents($file));
        if (strlen($hex) !== 64 || !ctype_xdigit($hex)) {
            throw new \RuntimeException('The secret key file storage/keys/app.key could not be read or created.');
        }
        return self::$key = hex2bin($hex);
    }

    /** AES-256-GCM via OpenSSL (available on every host, unlike the sodium extension). */
    public static function encrypt(string $plain): string
    {
        $iv = random_bytes(12);
        $tag = '';
        $cipher = openssl_encrypt($plain, 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, $iv, $tag);
        if ($cipher === false) {
            throw new \RuntimeException('Encryption is not available on this server.');
        }
        return 'g1:' . base64_encode($iv . $tag . $cipher);
    }

    public static function decrypt(string $stored): ?string
    {
        if (!str_starts_with($stored, 'g1:')) {
            return null;
        }
        $raw = base64_decode(substr($stored, 3), true);
        if ($raw === false || strlen($raw) < 29) {
            return null;
        }
        $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', self::key(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
        return $plain === false ? null : $plain;
    }

    /** Short URL-safe signature, e.g. for unsubscribe links. */
    public static function sign(string $data): string
    {
        return rtrim(strtr(base64_encode(substr(hash_hmac('sha256', $data, self::key(), true), 0, 18)), '+/', '-_'), '=');
    }

    public static function verify(string $data, string $signature): bool
    {
        return hash_equals(self::sign($data), $signature);
    }
}
