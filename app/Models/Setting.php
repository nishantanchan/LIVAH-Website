<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Key/value site settings editable from the admin panel. */
final class Setting
{
    /** Keys the admin may edit, with their form labels. */
    public const FIELDS = [
        'contact_email'   => 'Email shown on the website',
        'notify_email'    => 'Send enquiries to (email; empty = the email above)',
        'contact_phone'   => 'Phone number shown on the website (with country code, e.g. +91 98765 43210)',
        'whatsapp_number' => 'WhatsApp number (digits with country code, e.g. 919876543210)',
        'contact_address' => 'Address',
        'instagram_url'   => 'Instagram URL',
        'linkedin_url'    => 'LinkedIn URL',
    ];

    /** Homepage slideshow photos, in order (edited under Website content → Homepage). */
    public const HERO_IMAGES = ['hero_image', 'hero_image_2', 'hero_image_3', 'hero_image_4'];

    /** Used when a setting has never been filled in. */
    public const DEFAULTS = [
        'contact_email' => 'info@livahhospitality.com',
    ];

    private static ?array $cache = null;

    /** @return string[] upload paths of the hero slides that are set */
    public static function heroImages(): array
    {
        return array_values(array_filter(array_map([self::class, 'get'], self::HERO_IMAGES)));
    }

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
        if ($value !== '') {
            return $value;
        }
        return $default !== '' ? $default : (self::DEFAULTS[$key] ?? '');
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
