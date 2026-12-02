<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Categories are a two-level tree: top-level collections (parent_id NULL)
 * and their sub-categories.
 */
final class Category extends Model
{
    protected static string $table = 'categories';

    private const COUNT_SQL = '(SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1)';

    /** Active top-level collections with sub-category and product counts, for the public site. */
    public static function topLevel(): array
    {
        return Database::all(
            'SELECT c.*, ' . self::COUNT_SQL . ' AS product_count,
                    (SELECT COUNT(*) FROM categories s WHERE s.parent_id = c.id AND s.is_active = 1) AS child_count
             FROM categories c
             WHERE c.parent_id IS NULL AND c.is_active = 1
             ORDER BY c.sort_order, c.name'
        );
    }

    public static function children(int $parentId, bool $activeOnly = true): array
    {
        return Database::all(
            'SELECT c.*, ' . self::COUNT_SQL . ' AS product_count FROM categories c
             WHERE c.parent_id = ?' . ($activeOnly ? ' AND c.is_active = 1' : '') . '
             ORDER BY c.sort_order, c.name',
            [$parentId]
        );
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::one('SELECT * FROM categories WHERE slug = ? AND is_active = 1', [$slug]);
    }

    /** All categories ordered as a tree, for admin lists and select boxes. */
    public static function tree(): array
    {
        $rows = Database::all(
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count
             FROM categories c ORDER BY c.sort_order, c.name'
        );
        $byParent = [];
        foreach ($rows as $row) {
            $byParent[(int) $row['parent_id']][] = $row;
        }
        $tree = [];
        foreach ($byParent[0] ?? [] as $parent) {
            $parent['depth'] = 0;
            $tree[] = $parent;
            foreach ($byParent[(int) $parent['id']] ?? [] as $child) {
                $child['depth'] = 1;
                $tree[] = $child;
            }
        }
        return $tree;
    }

    /** Top-level categories that can be chosen as a parent (excluding the category itself). */
    public static function parentOptions(?int $exceptId = null): array
    {
        return Database::all(
            'SELECT id, name FROM categories WHERE parent_id IS NULL AND id <> ? ORDER BY sort_order, name',
            [$exceptId ?? 0]
        );
    }

    public static function hasChildren(int $id): bool
    {
        return (bool) Database::value('SELECT 1 FROM categories WHERE parent_id = ? LIMIT 1', [$id]);
    }

    public static function hasProducts(int $id): bool
    {
        return (bool) Database::value('SELECT 1 FROM products WHERE category_id = ? LIMIT 1', [$id]);
    }

    /** Image paths of active categories (collections first), for decorative photo collages. */
    public static function showcaseImages(int $limit = 3): array
    {
        return array_column(Database::all(
            "SELECT image FROM categories WHERE is_active = 1 AND image IS NOT NULL AND image <> ''
             ORDER BY parent_id IS NOT NULL, sort_order LIMIT " . max(1, $limit)
        ), 'image');
    }

    public static function count(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM categories');
    }
}
