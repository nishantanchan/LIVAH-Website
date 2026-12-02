<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Models\Product;

/**
 * The visitor's enquiry list ("basket"), kept in the session as productId => quantity.
 * Nothing is sold online: the list is sent as an enquiry email.
 */
final class EnquiryBasket
{
    private const KEY = 'basket';
    public const MAX_QTY = 100000;

    public static function raw(): array
    {
        return Session::get(self::KEY, []);
    }

    public static function count(): int
    {
        return count(self::raw());
    }

    public static function set(int $productId, int $qty): void
    {
        $basket = self::raw();
        if ($qty <= 0) {
            unset($basket[$productId]);
        } else {
            $basket[$productId] = min($qty, self::MAX_QTY);
        }
        Session::set(self::KEY, $basket);
    }

    public static function add(int $productId, int $qty): void
    {
        self::set($productId, (self::raw()[$productId] ?? 0) + max(1, $qty));
    }

    public static function clear(): void
    {
        Session::forget(self::KEY);
    }

    /** Basket lines with product data; silently drops products that were removed or hidden. */
    public static function lines(): array
    {
        $basket = self::raw();
        $products = Product::findManyActive(array_keys($basket));
        $lines = [];
        foreach ($basket as $id => $qty) {
            if (isset($products[$id])) {
                $lines[] = ['product' => $products[$id], 'quantity' => $qty];
            }
        }
        return $lines;
    }
}
