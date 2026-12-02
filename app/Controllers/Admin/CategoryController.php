<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\Category;

final class CategoryController extends Controller
{
    public function index(): void
    {
        $this->view('admin/categories/index', ['title' => 'Categories', 'categories' => Category::tree()], 'admin');
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(int $id): void
    {
        $this->form($this->orNotFound(Category::find($id)));
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(int $id): void
    {
        $this->save($this->orNotFound(Category::find($id)));
    }

    public function destroy(int $id): void
    {
        $category = $this->orNotFound(Category::find($id));
        if (Category::hasChildren($id) || Category::hasProducts($id)) {
            Session::flash('error', 'Move or delete its sub-categories and products first.');
            Response::redirect('admin/categories');
        }
        Category::delete($id);
        Uploader::delete($category['image']);
        Session::flash('success', 'Category deleted.');
        Response::redirect('admin/categories');
    }

    private function form(?array $category): void
    {
        $this->view('admin/categories/form', [
            'title'    => $category ? 'Edit category' : 'New category',
            'category' => $category,
            'parents'  => Category::parentOptions($category ? (int) $category['id'] : null),
        ], 'admin');
    }

    private function save(?array $category): void
    {
        $id = $category ? (int) $category['id'] : null;
        $back = $id ? "admin/categories/$id/edit" : 'admin/categories/create';

        $v = Validator::make($_POST, [
            'name'        => 'required|max:120',
            'slug'        => 'slug|max:140',
            'parent_id'   => 'int',
            'description' => 'max:2000',
            'sort_order'  => 'int|min:0|max:9999',
        ]);
        $data = $v->validated();
        $errors = $v->errors();

        $validParents = array_column(Category::parentOptions($id), 'id');
        if ($data['parent_id'] !== null && !in_array($data['parent_id'], array_map('intval', $validParents), true)) {
            $errors['parent_id'] = 'Please choose a valid parent collection.';
        }
        if ($id && $data['parent_id'] !== null && Category::hasChildren($id)) {
            $errors['parent_id'] = 'This collection has sub-categories, so it must stay top-level.';
        }
        if ($errors) {
            Response::withErrors($errors, $back);
        }

        $image = $category['image'] ?? null;
        $upload = Uploader::files('image')[0] ?? null;
        if ($upload) {
            try {
                $image = Uploader::image($upload, 'categories');
            } catch (\RuntimeException $e) {
                Response::withErrors(['image' => $e->getMessage()], $back);
            }
        }
        if ($category && !empty($_POST['remove_image']) && !$upload) {
            $image = null;
        }

        $row = [
            'name'        => $data['name'],
            'slug'        => Category::uniqueSlug($data['slug'] ?: $data['name'], $id),
            'parent_id'   => $data['parent_id'],
            'description' => $data['description'],
            'sort_order'  => $data['sort_order'] ?? 0,
            'is_active'   => empty($_POST['is_active']) ? 0 : 1,
            'image'       => $image,
        ];

        if ($id) {
            Category::update($id, $row);
            if ($image !== $category['image']) {
                Uploader::delete($category['image']);
            }
        } else {
            Category::create($row);
        }

        Session::flash('success', 'Category saved.');
        Response::redirect('admin/categories');
    }
}
