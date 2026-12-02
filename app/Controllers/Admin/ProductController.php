<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\Category;
use App\Models\Product;
use App\Services\EnquiryBasket;

final class ProductController extends Controller
{
    private const MAX_IMAGES = 12;

    public function index(): void
    {
        $q = $this->queryString('q');
        $categoryId = $this->queryInt('category') ?: null;

        $this->view('admin/products/index', [
            'title'      => 'Products',
            'q'          => $q,
            'categoryId' => $categoryId,
            'categories' => Category::tree(),
            'list'       => Product::adminList($q, $categoryId, $this->queryInt('page', 1)),
        ], 'admin');
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(int $id): void
    {
        $this->form($this->orNotFound(Product::find($id)));
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(int $id): void
    {
        $this->save($this->orNotFound(Product::find($id)));
    }

    public function destroy(int $id): void
    {
        $this->orNotFound(Product::find($id));
        $images = Product::images($id);
        Product::delete($id); // images rows cascade
        foreach ($images as $image) {
            Uploader::delete($image['path']);
        }
        Session::flash('success', 'Product deleted.');
        Response::redirect('admin/products');
    }

    public function deleteImage(int $id, int $imageId): void
    {
        $image = $this->orNotFound(Product::findImage($id, $imageId));
        Product::deleteImage($imageId);
        Uploader::delete($image['path']);
        Session::flash('success', 'Image removed.');
        Response::redirect("admin/products/$id/edit");
    }

    public function setCover(int $id, int $imageId): void
    {
        $this->orNotFound(Product::findImage($id, $imageId));
        Product::setCover($id, $imageId);
        Session::flash('success', 'Cover image updated.');
        Response::redirect("admin/products/$id/edit");
    }

    private function form(?array $product): void
    {
        $this->view('admin/products/form', [
            'title'      => $product ? 'Edit product' : 'New product',
            'product'    => $product,
            'images'     => $product ? Product::images((int) $product['id']) : [],
            'categories' => Category::tree(),
            'maxImages'  => self::MAX_IMAGES,
        ], 'admin');
    }

    private function save(?array $product): void
    {
        $id = $product ? (int) $product['id'] : null;
        $back = $id ? "admin/products/$id/edit" : 'admin/products/create';

        $v = Validator::make($_POST, [
            'name'           => 'required|max:180',
            'slug'           => 'slug|max:200',
            'category_id'    => 'required|int',
            'sku'            => 'max:60',
            'summary'        => 'max:300',
            'description'    => 'max:10000',
            'specifications' => 'max:5000',
            'min_quantity'   => 'int|min:1|max:' . EnquiryBasket::MAX_QTY,
            'sort_order'     => 'int|min:0|max:9999',
        ], ['category_id' => 'Category', 'sku' => 'SKU', 'min_quantity' => 'Minimum quantity']);
        $data = $v->validated();
        $errors = $v->errors();

        if ($data['category_id'] !== null && !Category::find($data['category_id'])) {
            $errors['category_id'] = 'Please choose a valid category.';
        }

        $uploads = Uploader::files('images');
        $existing = $id ? count(Product::images($id)) : 0;
        if ($existing + count($uploads) > self::MAX_IMAGES) {
            $errors['images'] = 'A product can have at most ' . self::MAX_IMAGES . ' images.';
        }
        if ($errors) {
            Response::withErrors($errors, $back);
        }

        // Store images first so a bad file stops the save before anything is written.
        $paths = [];
        try {
            foreach ($uploads as $file) {
                $paths[] = Uploader::image($file, 'products');
            }
        } catch (\RuntimeException $e) {
            array_map([Uploader::class, 'delete'], $paths);
            Response::withErrors(['images' => $e->getMessage()], $back);
        }

        $row = [
            'category_id'    => $data['category_id'],
            'name'           => $data['name'],
            'slug'           => Product::uniqueSlug($data['slug'] ?: $data['name'], $id),
            'sku'            => $data['sku'] ?: null,
            'summary'        => $data['summary'],
            'description'    => $data['description'],
            'specifications' => $data['specifications'],
            'min_quantity'   => $data['min_quantity'] ?? 1,
            'sort_order'     => $data['sort_order'] ?? 0,
            'is_featured'    => empty($_POST['is_featured']) ? 0 : 1,
            'is_active'      => empty($_POST['is_active']) ? 0 : 1,
        ];

        if ($id) {
            Product::update($id, $row);
        } else {
            $id = Product::create($row);
        }
        foreach ($paths as $path) {
            Product::addImage($id, $path);
        }

        Session::flash('success', 'Product saved.');
        Response::redirect("admin/products/$id/edit");
    }
}
