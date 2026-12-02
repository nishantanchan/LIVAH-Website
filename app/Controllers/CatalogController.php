<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Product;

final class CatalogController extends Controller
{
    /** All collections. */
    public function index(): void
    {
        $this->view('pages/collections', [
            'title'      => 'Collections',
            'categories' => Category::topLevel(),
        ]);
    }

    /** A collection (shows its sub-categories + products) or a sub-category (shows its products). */
    public function category(string $slug): void
    {
        $category = $this->orNotFound(Category::findBySlug($slug));
        $parent = $category['parent_id'] ? Category::find((int) $category['parent_id']) : null;
        $children = $parent ? [] : Category::children((int) $category['id']);

        $this->view('pages/category', [
            'title'       => $category['name'],
            'description' => excerpt($category['description'], 155),
            'category'    => $category,
            'parent'      => $parent,
            'children'    => $children,
            // On a collection with sub-categories, list products filed directly under it;
            // otherwise list everything in it.
            'products'    => Product::inCategory((int) $category['id'], !$parent && !$children),
        ]);
    }

    public function product(string $slug): void
    {
        $product = $this->orNotFound(Product::findBySlug($slug));
        $category = Category::find((int) $product['category_id']);
        $parent = $category && $category['parent_id'] ? Category::find((int) $category['parent_id']) : null;

        $this->view('pages/product', [
            'title'       => $product['name'],
            'description' => excerpt($product['summary'] ?: $product['description'], 155),
            'ogImage'     => $product['cover'] ? absolute_url('uploads/' . $product['cover']) : null,
            'product'     => $product,
            'images'      => Product::images((int) $product['id']),
            'specs'       => Product::specs($product['specifications']),
            'category'    => $category,
            'parent'      => $parent,
            'related'     => Product::related($product),
        ]);
    }

    public function search(): void
    {
        $q = $this->queryString('q');
        $this->view('pages/search', [
            'title'    => 'Search',
            'q'        => $q,
            'products' => mb_strlen($q) >= 2 ? Product::search($q) : [],
        ]);
    }
}
