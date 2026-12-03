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
$router->get('/unsubscribe', [App\Controllers\UnsubscribeController::class, 'show']);
$router->post('/unsubscribe', [App\Controllers\UnsubscribeController::class, 'confirm']);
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

$router->get('/admin/arrange', [Admin\ArrangeController::class, 'index'], $auth);
$router->post('/admin/arrange', [Admin\ArrangeController::class, 'save'], $auth);

$router->get('/admin/enquiries', [Admin\EnquiryController::class, 'index'], $auth);
$router->get('/admin/enquiries/{id}', [Admin\EnquiryController::class, 'show'], $auth);
$router->post('/admin/enquiries/{id}/status', [Admin\EnquiryController::class, 'status'], $auth);
$router->post('/admin/enquiries/{id}/delete', [Admin\EnquiryController::class, 'destroy'], $auth);

$router->get('/admin/content', [Admin\ContentController::class, 'index'], $auth);
$router->get('/admin/content/{slug}', [Admin\ContentController::class, 'edit'], $auth);
$router->post('/admin/content/{slug}', [Admin\ContentController::class, 'update'], $auth);

$router->get('/admin/email', [Admin\CampaignController::class, 'index'], $auth);
$router->get('/admin/email/campaigns', [Admin\CampaignController::class, 'index'], $auth);
$router->get('/admin/email/compose', [Admin\CampaignController::class, 'compose'], $auth);
$router->post('/admin/email/campaigns', [Admin\CampaignController::class, 'store'], $auth);
$router->get('/admin/email/campaigns/{id}', [Admin\CampaignController::class, 'show'], $auth);
$router->post('/admin/email/campaigns/{id}/batch', [Admin\CampaignController::class, 'batch'], $auth);
$router->post('/admin/email/campaigns/{id}/status', [Admin\CampaignController::class, 'status'], $auth);
$router->post('/admin/email/campaigns/{id}/delete', [Admin\CampaignController::class, 'destroy'], $auth);
$router->get('/admin/email/contacts', [Admin\EmailController::class, 'contacts'], $auth);
$router->get('/admin/email/contacts/export', [Admin\EmailController::class, 'exportContacts'], $auth);
$router->post('/admin/email/contacts/subscription', [Admin\EmailController::class, 'subscription'], $auth);
$router->get('/admin/email/templates', [Admin\EmailController::class, 'templates'], $auth);
$router->get('/admin/email/templates/create', [Admin\EmailController::class, 'createTemplate'], $auth);
$router->post('/admin/email/templates', [Admin\EmailController::class, 'storeTemplate'], $auth);
$router->get('/admin/email/templates/{id}/edit', [Admin\EmailController::class, 'editTemplate'], $auth);
$router->post('/admin/email/templates/{id}', [Admin\EmailController::class, 'updateTemplate'], $auth);
$router->post('/admin/email/templates/{id}/delete', [Admin\EmailController::class, 'deleteTemplate'], $auth);
$router->get('/admin/email/automatic', [Admin\EmailController::class, 'automatic'], $auth);
$router->post('/admin/email/automatic', [Admin\EmailController::class, 'saveAutomatic'], $auth);
$router->get('/admin/email/setup', [Admin\EmailController::class, 'setup'], $auth);
$router->post('/admin/email/setup', [Admin\EmailController::class, 'saveSetup'], $auth);
$router->post('/admin/email/setup/test', [Admin\EmailController::class, 'testSetup'], $auth);
$router->post('/admin/email/preview', [Admin\EmailController::class, 'preview'], $auth);
$router->get('/admin/email/preview/frame', [Admin\EmailController::class, 'previewFrame'], $auth);
$router->post('/admin/email/test', [Admin\EmailController::class, 'test'], $auth);

$router->get('/admin/settings', [Admin\SettingsController::class, 'edit'], $auth);
$router->post('/admin/settings', [Admin\SettingsController::class, 'update'], $auth);
$router->post('/admin/settings/password', [Admin\SettingsController::class, 'password'], $auth);

return $router;
