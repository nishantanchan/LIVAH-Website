<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Key/value site settings editable from the admin panel. */
final class Setting
{
    /** Keys the admin may edit, with their form labels. */
    public const FIELDS = [
        'contact_email'   => 'Public contact email',
        'notify_email'    => 'Send enquiries to (email)',
        'contact_phone'   => 'Phone number',
        'whatsapp_number' => 'WhatsApp number (digits with country code, e.g. 919876543210)',
        'contact_address' => 'Address',
        'hero_title'      => 'Homepage headline',
        'hero_subtitle'   => 'Homepage sub-headline',
        'instagram_url'   => 'Instagram URL',
        'linkedin_url'    => 'LinkedIn URL',
    ];

    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            foreach (Database::all('SELECT `key`, `value` FROM settings') as $row) {
                self::$cache[$row['key']] = (string) $row['value'];
            }
        }
        return self::$cache;
    }

    public static function get(string $key, string $default = ''): string
    {
        $value = self::all()[$key] ?? '';
        return $value !== '' ? $value : $default;
    }

    public static function set(string $key, string $value): void
    {
        Database::run(
            'INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)',
            [$key, $value]
        );
        self::$cache = null;
    }
}
