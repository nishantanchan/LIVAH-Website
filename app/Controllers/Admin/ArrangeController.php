<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\Response;
use App\Core\Session;
use App\Models\Category;
use App\Models\Product;

/**
 * Admin → Arrange order: drag collections, sub-categories and products into the
 * order they should appear on the website (stored in each row's sort_order).
 */
final class ArrangeController extends Controller
{
    public const TYPES = [
        'collections' => 'Collections',
        'sub'         => 'Sub-categories',
        'products'    => 'Products',
    ];

    public function index(): void
    {
        $type = $this->queryString('type', 20);
        $type = isset(self::TYPES[$type]) ? $type : 'collections';
        [$scopes, $scopeId] = $this->scopes($type, $this->queryInt('id'));

        $this->view('admin/arrange/index', [
            'title'   => 'Arrange order',
            'type'    => $type,
            'scopes'  => $scopes,
            'scopeId' => $scopeId,
            'items'   => $this->items($type, $scopeId),
            'viewUrl' => $this->websiteUrl($type, $scopeId, $scopes),
        ], 'admin');
    }

    public function save(): void
    {
        $type = (string) ($_POST['type'] ?? '');
        if (!isset(self::TYPES[$type])) {
            Response::redirect('admin/arrange');
        }
        $scopeId = $this->postInt('id');
        $back = ['type' => $type, 'id' => $scopeId ?: null];

        $posted = $_POST['order'] ?? [];
        $order = is_array($posted) ? array_map('intval', array_filter($posted, fn ($v) => is_string($v) && ctype_digit($v))) : [];
        $allowed = array_map('intval', array_column($this->items($type, $scopeId), 'id'));

        // The list must be exactly the items on the page (no extras, none missing), so nothing else can be touched.
        $sortedPosted = $order;
        $sortedAllowed = $allowed;
        sort($sortedPosted);
        sort($sortedAllowed);
        if (!$allowed || $sortedPosted !== $sortedAllowed) {
            Session::flash('error', 'The list changed while you were editing it. Please try again.');
            Response::redirect('admin/arrange', array_filter($back));
        }

        $table = $type === 'products' ? 'products' : 'categories';
        Database::transaction(function () use ($table, $order) {
            foreach ($order as $position => $id) {
                Database::run("UPDATE $table SET sort_order = ? WHERE id = ?", [$position + 1, $id]);
            }
        });

        Session::flash('success', 'New order saved. It is live on the website now.');
        Response::redirect('admin/arrange', array_filter($back));
    }

    /** The choices for "which list?" and the chosen one (null for collections). */
    private function scopes(string $type, int $id): array
    {
        if ($type === 'collections') {
            return [[], null];
        }
        if ($type === 'sub') {
            $scopes = array_values(array_filter(Category::tree(), fn ($c) => !$c['depth'] && Category::hasChildren((int) $c['id'])));
        } else {
            $scopes = Category::tree();
        }
        $ids = array_map('intval', array_column($scopes, 'id'));
        if (in_array($id, $ids, true)) {
            return [$scopes, $id];
        }
        // Start on the first category that actually has products to arrange.
        foreach ($type === 'products' ? $scopes : [] as $scope) {
            if ((int) $scope['product_count'] > 0) {
                return [$scopes, (int) $scope['id']];
            }
        }
        return [$scopes, $ids[0] ?? null];
    }

    /** Items to arrange, normalised to id, name, image, sku, hidden. */
    private function items(string $type, ?int $scopeId): array
    {
        if ($type === 'products') {
            $rows = $scopeId ? Product::forArranging($scopeId) : [];
            return array_map(fn ($p) => ['id' => (int) $p['id'], 'name' => $p['name'], 'image' => $p['cover'], 'sku' => $p['sku'], 'hidden' => !$p['is_active']], $rows);
        }
        if ($type === 'sub' && !$scopeId) {
            return [];
        }
        $rows = $type === 'sub'
            ? Category::children($scopeId, false)
            : array_values(array_filter(Category::tree(), fn ($c) => !$c['depth']));
        return array_map(fn ($c) => ['id' => (int) $c['id'], 'name' => $c['name'], 'image' => $c['image'], 'sku' => '', 'hidden' => !$c['is_active']], $rows);
    }

    /** Where the arranged list can be seen on the website. */
    private function websiteUrl(string $type, ?int $scopeId, array $scopes): string
    {
        if ($type === 'collections' || !$scopeId) {
            return 'collections';
        }
        foreach ($scopes as $scope) {
            if ((int) $scope['id'] === $scopeId) {
                return 'collections/' . $scope['slug'];
            }
        }
        return 'collections';
    }
}
