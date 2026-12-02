<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Services\EnquiryService;

final class SiteController extends Controller
{
    public function home(): void
    {
        $this->view('pages/home', [
            'bodyClass'  => 'has-hero',
            'heroImages' => Setting::heroImages(),
            'categories' => Category::topLevel(),
            'featured'   => Product::featured(8),
            'showcase'   => Category::showcaseImages(3),
        ]);
    }

    public function about(): void
    {
        $this->view('pages/about', ['title' => 'About us', 'showcase' => Category::showcaseImages(3)]);
    }

    public function contact(): void
    {
        $this->view('pages/contact', [
            'title'        => 'Contact',
            'projectTypes' => EnquiryService::PROJECT_TYPES,
        ]);
    }
}
