<?php
/** Props: title, eyebrow (opt), intro (opt), crumbs (opt: [label => path|null]). */
?>
<section class="page-header">
    <img class="page-header__mark" src="<?= e(asset('img/swan.webp')) ?>" alt="" aria-hidden="true">
    <div class="container">
        <?php if (!empty($crumbs)): ?>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol>
                    <li><a href="<?= e(url('/')) ?>">Home</a></li>
                    <?php foreach ($crumbs as $label => $path): ?>
                        <li><?php if ($path): ?><a href="<?= e(url($path)) ?>"><?= e($label) ?></a><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?></li>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>
        <?php if (!empty($eyebrow)): ?><p class="eyebrow"><?= e($eyebrow) ?></p><?php endif; ?>
        <h1 class="page-header__title"><?= e($title) ?></h1>
        <?php component('ornament'); ?>
        <?php if (!empty($intro)): ?><p class="page-header__intro"><?= e($intro) ?></p><?php endif; ?>
    </div>
</section>
