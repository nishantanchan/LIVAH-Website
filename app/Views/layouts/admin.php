<?php
use App\Core\Auth;
use App\Models\Enquiry;

$css = 'admin.css';
$robots = 'noindex, nofollow';
$newCount = Enquiry::countByStatus('new');
$menu = [
    ['/admin', 'Dashboard', 'home'],
    ['/admin/enquiries', 'Enquiries', 'inbox'],
    ['/admin/email', 'Email', 'mail'],
    ['/admin/products', 'Products', 'box'],
    ['/admin/categories', 'Categories', 'grid'],
    ['/admin/arrange', 'Arrange order', 'sort'],
    ['/admin/content', 'Website content', 'edit'],
    ['/admin/settings', 'Contact & settings', 'settings'],
];
$path = current_path();
?>
<!doctype html>
<html lang="en">
<head>
    <?php require __DIR__ . '/head.php'; ?>
</head>
<body class="admin">
    <aside class="sidebar" id="sidebar" data-sidebar>
        <a class="sidebar__brand" href="<?= e(url('admin')) ?>">
            <img src="<?= e(asset('img/logo.webp')) ?>" alt="" width="40" height="40">
            <span>LIVAH Admin</span>
        </a>
        <nav class="sidebar__nav" aria-label="Admin">
            <?php foreach ($menu as [$href, $label, $icon]):
                $active = $href === '/admin' ? $path === '/admin' : str_starts_with($path, $href); ?>
                <a class="sidebar__link<?= $active ? ' is-active' : '' ?>" href="<?= e(url($href)) ?>"<?= $active ? ' aria-current="page"' : '' ?>>
                    <?php component('icon', ['name' => $icon]); ?>
                    <span><?= e($label) ?></span>
                    <?php if ($href === '/admin/enquiries' && $newCount > 0): ?><span class="badge badge--gold"><?= $newCount ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar__footer">
            <a class="sidebar__link" href="<?= e(url('/')) ?>" target="_blank" rel="noopener"><?php component('icon', ['name' => 'external']); ?><span>View website</span></a>
            <form action="<?= e(url('admin/logout')) ?>" method="post">
                <?= csrf_field() ?>
                <button class="sidebar__link" type="submit"><?php component('icon', ['name' => 'logout']); ?><span>Sign out</span></button>
            </form>
        </div>
    </aside>

    <div class="admin__main">
        <header class="topbar">
            <button class="topbar__toggle" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle menu" data-sidebar-toggle><?php component('icon', ['name' => 'menu']); ?></button>
            <h1 class="topbar__title"><?= e($title ?? 'Admin') ?></h1>
            <span class="topbar__user"><?= e(Auth::user()['name'] ?? '') ?></span>
        </header>
        <main class="admin__content">
            <?php component('flash'); ?>
            <?= $content ?>
        </main>
    </div>
    <script src="<?= e(asset('js/admin.js')) ?>" defer></script>
</body>
</html>
