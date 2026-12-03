<?php $css = 'site.css'; ?>
<!doctype html>
<html lang="en">
<head>
    <?php require __DIR__ . '/head.php'; ?>
</head>
<body<?= !empty($bodyClass) ? ' class="' . e($bodyClass) . '"' : '' ?>>
    <a class="skip-link" href="#main">Skip to content</a>
    <?php if (($bodyClass ?? '') === 'has-hero'): ?>
        <div class="intro-curtain" aria-hidden="true">
            <div class="intro-curtain__content">
                <div class="intro-curtain__mark">
                    <svg class="intro-curtain__ring" viewBox="0 0 200 200" focusable="false"><circle cx="100" cy="100" r="98"/></svg>
                    <span class="intro-curtain__logo"><img src="<?= e(asset('img/logo-header.webp')) ?>" alt="" width="599" height="643"></span>
                </div>
                <span class="intro-curtain__line"></span>
                <span class="intro-curtain__tag"><?= e(content('intro_tagline')) ?></span>
            </div>
        </div>
    <?php endif; ?>
    <?php component('header'); ?>
    <main id="main">
        <div class="container flash-area"><?php component('flash'); ?></div>
        <?= $content ?>
    </main>
    <?php component('footer'); ?>
    <?php component('contact-fab'); ?>
    <?php foreach (['vendor/gsap.min.js', 'vendor/ScrollTrigger.min.js', 'vendor/SplitText.min.js', 'vendor/lenis.min.js', 'js/motion.js', 'js/site.js'] as $script): ?>
        <script src="<?= e(asset($script)) ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>
