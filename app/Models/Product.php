<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Product extends Model
{
    protected static string $table = 'products';

    /** Cover image: the first image by sort order. */
    private const COVER_SQL = '(SELECT pi.path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.sort_order, pi.id LIMIT 1)';

    private const PUBLIC_SELECT = 'SELECT p.*, ' . self::COVER_SQL . ' AS cover, c.name AS category_name, c.slug AS category_slug
                                   FROM products p JOIN categories c ON c.id = p.category_id';

    public static function featured(int $limit = 8): array
    {
        return Database::all(
            self::PUBLIC_SELECT . ' WHERE p.is_active = 1 AND p.is_featured = 1 AND c.is_active = 1
             ORDER BY p.sort_order, p.created_at DESC LIMIT ' . max(1, $limit)
        );
    }

    /** Active products in a category and (optionally) all its sub-categories. */
    public static function inCategory(int $categoryId, bool $includeChildren = false): array
    {
        $where = $includeChildren
            ? '(p.category_id = ? OR p.category_id IN (SELECT id FROM categories WHERE parent_id = ? AND is_active = 1))'
            : 'p.category_id = ?';
        return Database::all(
            self::PUBLIC_SELECT . " WHERE p.is_active = 1 AND $where ORDER BY p.sort_order, p.name",
            $includeChildren ? [$categoryId, $categoryId] : [$categoryId]
        );
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::one(self::PUBLIC_SELECT . ' WHERE p.slug = ? AND p.is_active = 1 AND c.is_active = 1', [$slug]);
    }

    public static function search(string $term, int $limit = 48): array
    {
        $like = '%' . addcslashes($term, '%_\\') . '%';
        return Database::all(
            self::PUBLIC_SELECT . ' WHERE p.is_active = 1 AND c.is_active = 1
             AND (p.name LIKE ? OR p.sku LIKE ? OR p.summary LIKE ? OR c.name LIKE ?)
             ORDER BY p.name LIMIT ' . max(1, $limit),
            [$like, $like, $like, $like]
        );
    }

    /** Active products by id, keyed by id (used for the enquiry basket). */
    public static function findManyActive(array $ids): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $rows = Database::all(self::PUBLIC_SELECT . " WHERE p.is_active = 1 AND p.id IN ($marks)", $ids);
        return array_column($rows, null, 'id');
    }

    public static function related(array $product, int $limit = 4): array
    {
        return Database::all(
            self::PUBLIC_SELECT . ' WHERE p.is_active = 1 AND p.category_id = ? AND p.id <> ?
             ORDER BY RAND() LIMIT ' . max(1, $limit),
            [$product['category_id'], $product['id']]
        );
    }

    /** Admin list with optional search/category filter and pagination. */
    public static function adminList(string $q, ?int $categoryId, int $page, int $perPage = 20): array
    {
        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(p.name LIKE ? OR p.sku LIKE ?)';
            $like = '%' . addcslashes($q, '%_\\') . '%';
            array_push($params, $like, $like);
        }
        if ($categoryId) {
            $where[] = 'p.category_id = ?';
            $params[] = $categoryId;
        }
        $whereSql = implode(' AND ', $where);
        $total = (int) Database::value("SELECT COUNT(*) FROM products p WHERE $whereSql", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $offset = ($page - 1) * $perPage;

        $rows = Database::all(
            self::PUBLIC_SELECT . " WHERE $whereSql ORDER BY p.created_at DESC LIMIT $perPage OFFSET $offset",
            $params
        );
        return ['rows' => $rows, 'page' => $page, 'pages' => $pages, 'total' => $total];
    }

    /** Every product filed directly in a category (hidden ones too), in website order, for the admin "Arrange order" page. */
    public static function forArranging(int $categoryId): array
    {
        return Database::all(
            'SELECT p.id, p.name, p.sku, p.is_active, ' . self::COVER_SQL . ' AS cover
             FROM products p WHERE p.category_id = ? ORDER BY p.sort_order, p.name',
            [$categoryId]
        );
    }

    public static function images(int $productId): array
    {
        return Database::all('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$productId]);
    }

    public static function addImage(int $productId, string $path): void
    {
        $next = (int) Database::value('SELECT COALESCE(MAX(sort_order), -1) + 1 FROM product_images WHERE product_id = ?', [$productId]);
        Database::insert('product_images', ['product_id' => $productId, 'path' => $path, 'sort_order' => $next]);
    }

    public static function findImage(int $productId, int $imageId): ?array
    {
        return Database::one('SELECT * FROM product_images WHERE id = ? AND product_id = ?', [$imageId, $productId]);
    }

    public static function deleteImage(int $imageId): void
    {
        Database::run('DELETE FROM product_images WHERE id = ?', [$imageId]);
    }

    /** Make an image the cover by moving it to the front. */
    public static function setCover(int $productId, int $imageId): void
    {
        Database::run('UPDATE product_images SET sort_order = sort_order + 1 WHERE product_id = ?', [$productId]);
        Database::run('UPDATE product_images SET sort_order = 0 WHERE id = ? AND product_id = ?', [$imageId, $productId]);
    }

    public static function count(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM products');
    }

    /** "Key: Value" lines → [[key, value], ...] for the spec table. */
    public static function specs(?string $text): array
    {
        $specs = [];
        foreach (preg_split('/\R/', (string) $text) as $line) {
            if (trim($line) === '') {
                continue;
            }
            [$k, $v] = array_pad(explode(':', $line, 2), 2, '');
            $specs[] = [trim($k), trim($v)];
        }
        return $specs;
    }
}
