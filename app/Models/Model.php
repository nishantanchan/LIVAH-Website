<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Shared table helpers. Table names come from code only, never from input. */
abstract class Model
{
    protected static string $table;

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM `' . static::$table . '` WHERE id = ?', [$id]);
    }

    public static function create(array $data): int
    {
        return Database::insert(static::$table, $data);
    }

    public static function update(int $id, array $data): void
    {
        Database::update(static::$table, $id, $data);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM `' . static::$table . '` WHERE id = ?', [$id]);
    }

    /** Make a slug from a name that is unique within the table. */
    public static function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = slugify($text);
        $slug = $base;
        for ($i = 2; ; $i++) {
            $exists = Database::value(
                'SELECT id FROM `' . static::$table . '` WHERE slug = ?' . ($ignoreId ? ' AND id <> ?' : ''),
                $ignoreId ? [$slug, $ignoreId] : [$slug]
            );
            if (!$exists) {
                return $slug;
            }
            $slug = "$base-$i";
        }
    }
}
