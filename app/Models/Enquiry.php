<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Enquiry extends Model
{
    protected static string $table = 'enquiries';

    public const TYPES = ['order' => 'Product enquiry', 'custom' => 'Customisation', 'contact' => 'Contact'];
    public const STATUSES = ['new' => 'New', 'in_progress' => 'In progress', 'closed' => 'Closed'];

    /** Save an enquiry and its product lines in one transaction. Returns the new id. */
    public static function store(array $data, array $items = []): int
    {
        return Database::transaction(static function () use ($data, $items): int {
            $id = self::create($data + ['ip' => client_ip()]);
            foreach ($items as $item) {
                Database::insert('enquiry_items', [
                    'enquiry_id'   => $id,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'sku'          => $item['sku'],
                    'quantity'     => $item['quantity'],
                ]);
            }
            return $id;
        });
    }

    public static function items(int $enquiryId): array
    {
        return Database::all('SELECT * FROM enquiry_items WHERE enquiry_id = ? ORDER BY id', [$enquiryId]);
    }

    public static function adminList(?string $status, int $page, int $perPage = 25): array
    {
        $where = $status && isset(self::STATUSES[$status]) ? 'WHERE e.status = ?' : '';
        $params = $where ? [$status] : [];
        $total = (int) Database::value("SELECT COUNT(*) FROM enquiries e $where", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $offset = ($page - 1) * $perPage;
        $rows = Database::all(
            "SELECT e.*, (SELECT COUNT(*) FROM enquiry_items i WHERE i.enquiry_id = e.id) AS item_count
             FROM enquiries e $where ORDER BY e.created_at DESC LIMIT $perPage OFFSET $offset",
            $params
        );
        return ['rows' => $rows, 'page' => $page, 'pages' => $pages, 'total' => $total];
    }

    public static function recent(int $limit = 6): array
    {
        return Database::all('SELECT * FROM enquiries ORDER BY created_at DESC LIMIT ' . max(1, $limit));
    }

    public static function countByStatus(string $status): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM enquiries WHERE status = ?', [$status]);
    }
}
