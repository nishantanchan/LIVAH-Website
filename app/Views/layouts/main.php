<?php $css = 'site.css'; ?>
<!doctype html>
<html lang="en">
<head>
    <?php require __DIR__ . '/head.php'; ?>
</head>
<body<?= !empty($bodyClass) ? ' class="' . e($bodyClass) . '"' : '' ?>>
    <a class="skip-link" href="#main">Skip to content</a>
    <?php if (($bodyClass ?? '') === 'has-hero'): ?>
        <div class="intro-curtain" aria-hidden="true"><img src="<?= e(asset('img/logo.webp')) ?>" alt=""></div>
    <?php endif; ?>
    <?php component('header'); ?>
    <main id="main">
        <div class="container flash-area"><?php component('flash'); ?></div>
        <?= $content ?>
    </main>
    <?php component('footer'); ?>
    <?php component('customize-fab', ['product' => $product ?? null]); ?>
    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
</body>
</html>
