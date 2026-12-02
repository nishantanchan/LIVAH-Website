<?php
declare(strict_types=1);

use App\Controllers\Admin;
use App\Controllers\CatalogController;
use App\Controllers\EnquiryController;
use App\Controllers\SiteController;
use App\Core\Router;

$router = new Router();

// Public site
$router->get('/', [SiteController::class, 'home']);
$router->get('/about', [SiteController::class, 'about']);
$router->get('/contact', [SiteController::class, 'contact']);
$router->post('/contact', [EnquiryController::class, 'contact']);

$router->get('/collections', [CatalogController::class, 'index']);
$router->get('/collections/{slug}', [CatalogController::class, 'category']);
$router->get('/product/{slug}', [CatalogController::class, 'product']);
$router->get('/search', [CatalogController::class, 'search']);

$router->get('/enquiry', [EnquiryController::class, 'basket']);
$router->post('/enquiry/add', [EnquiryController::class, 'add']);
$router->post('/enquiry/update', [EnquiryController::class, 'update']);
$router->post('/enquiry/remove', [EnquiryController::class, 'remove']);
$router->post('/enquiry/submit', [EnquiryController::class, 'submit']);
$router->get('/enquiry/thank-you', [EnquiryController::class, 'thankYou']);
$router->get('/customize', [EnquiryController::class, 'customizeForm']);
$router->post('/customize', [EnquiryController::class, 'customize']);

// Admin: sign-in
$router->get('/admin/login', [Admin\AuthController::class, 'loginForm']);
$router->post('/admin/login', [Admin\AuthController::class, 'login']);
$router->post('/admin/logout', [Admin\AuthController::class, 'logout']);
$router->get('/admin/setup', [Admin\AuthController::class, 'setupForm']);
$router->post('/admin/setup', [Admin\AuthController::class, 'setup']);

// Admin: protected
$auth = ['auth'];
$router->get('/admin', [Admin\DashboardController::class, 'index'], $auth);

$router->get('/admin/categories', [Admin\CategoryController::class, 'index'], $auth);
$router->get('/admin/categories/create', [Admin\CategoryController::class, 'create'], $auth);
$router->post('/admin/categories', [Admin\CategoryController::class, 'store'], $auth);
$router->get('/admin/categories/{id}/edit', [Admin\CategoryController::class, 'edit'], $auth);
$router->post('/admin/categories/{id}', [Admin\CategoryController::class, 'update'], $auth);
$router->post('/admin/categories/{id}/delete', [Admin\CategoryController::class, 'destroy'], $auth);

$router->get('/admin/products', [Admin\ProductController::class, 'index'], $auth);
$router->get('/admin/products/create', [Admin\ProductController::class, 'create'], $auth);
$router->post('/admin/products', [Admin\ProductController::class, 'store'], $auth);
$router->get('/admin/products/{id}/edit', [Admin\ProductController::class, 'edit'], $auth);
$router->post('/admin/products/{id}', [Admin\ProductController::class, 'update'], $auth);
$router->post('/admin/products/{id}/delete', [Admin\ProductController::class, 'destroy'], $auth);
$router->post('/admin/products/{id}/images/{imageId}/delete', [Admin\ProductController::class, 'deleteImage'], $auth);
$router->post('/admin/products/{id}/images/{imageId}/cover', [Admin\ProductController::class, 'setCover'], $auth);

$router->get('/admin/enquiries', [Admin\EnquiryController::class, 'index'], $auth);
$router->get('/admin/enquiries/{id}', [Admin\EnquiryController::class, 'show'], $auth);
$router->post('/admin/enquiries/{id}/status', [Admin\EnquiryController::class, 'status'], $auth);
$router->post('/admin/enquiries/{id}/delete', [Admin\EnquiryController::class, 'destroy'], $auth);

$router->get('/admin/content', [Admin\ContentController::class, 'index'], $auth);
$router->get('/admin/content/{slug}', [Admin\ContentController::class, 'edit'], $auth);
$router->post('/admin/content/{slug}', [Admin\ContentController::class, 'update'], $auth);

$router->get('/admin/settings', [Admin\SettingsController::class, 'edit'], $auth);
$router->post('/admin/settings', [Admin\SettingsController::class, 'update'], $auth);
$router->post('/admin/settings/password', [Admin\SettingsController::class, 'password'], $auth);

return $router;
