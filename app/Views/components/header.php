<?php
use App\Services\EnquiryBasket;

$links = [
    '/'            => 'Home',
    '/collections' => 'Collections',
    '/customize'   => 'Bespoke',
    '/about'       => 'About',
    '/contact'     => 'Contact',
];
$basketCount = EnquiryBasket::count();
?>
<header class="site-header" data-header>
    <div class="container site-header__inner">
        <a class="brand" href="<?= e(url('/')) ?>" aria-label="LIVAH Hospitality Solutions, home">
            <img class="brand__logo" src="<?= e(asset('img/logo.webp')) ?>" alt="LIVAH" width="519" height="607">
        </a>

        <nav class="site-nav" id="site-nav" aria-label="Main" data-nav data-lenis-prevent>
            <ul class="site-nav__list">
                <?php foreach ($links as $path => $label): ?>
                    <li><a class="site-nav__link<?= is_active_path($path) ? ' is-active' : '' ?>" href="<?= e(url($path)) ?>"<?= is_active_path($path) ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <form class="site-nav__search" action="<?= e(url('search')) ?>" method="get" role="search">
                <label class="visually-hidden" for="nav-search">Search products</label>
                <input id="nav-search" type="search" name="q" placeholder="Search products" maxlength="100">
                <button type="submit" aria-label="Search"><?php component('icon', ['name' => 'search']); ?></button>
            </form>
        </nav>

        <div class="site-header__actions">
            <a class="icon-btn" href="<?= e(url('enquiry')) ?>" aria-label="Enquiry list, <?= $basketCount ?> item<?= $basketCount === 1 ? '' : 's' ?>">
                <?php component('icon', ['name' => 'bag']); ?>
                <?php if ($basketCount > 0): ?><span class="icon-btn__badge"><?= $basketCount ?></span><?php endif; ?>
            </a>
            <button class="icon-btn nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="Open menu" data-nav-toggle>
                <?php component('icon', ['name' => 'menu', 'class' => 'nav-toggle__open']); ?>
                <?php component('icon', ['name' => 'close', 'class' => 'nav-toggle__close']); ?>
            </button>
        </div>
    </div>
</header>
