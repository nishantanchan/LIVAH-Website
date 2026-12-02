<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Product;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->view('admin/dashboard', [
            'title' => 'Dashboard',
            'stats' => [
                ['label' => 'New enquiries', 'value' => Enquiry::countByStatus('new'), 'link' => 'admin/enquiries?status=new'],
                ['label' => 'In progress', 'value' => Enquiry::countByStatus('in_progress'), 'link' => 'admin/enquiries?status=in_progress'],
                ['label' => 'Products', 'value' => Product::count(), 'link' => 'admin/products'],
                ['label' => 'Categories', 'value' => Category::count(), 'link' => 'admin/categories'],
            ],
            'recent' => Enquiry::recent(),
        ], 'admin');
    }
}
