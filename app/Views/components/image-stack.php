<?php
/**
 * Two overlapping framed photos with a slowly rotating text badge.
 * Props: images (upload paths), badge (opt text). Falls back to the logo artwork without images.
 */
$images = array_values(array_filter($images ?? []));
$badge ??= 'Bespoke · Hospitality · Products · ';
?>
<div class="image-stack<?= count($images) < 2 ? ' image-stack--single' : '' ?>" data-reveal>
    <?php if ($images): ?>
        <figure class="image-stack__main"><img src="<?= e(upload_url($images[0])) ?>" alt="" loading="lazy"></figure>
        <?php if (isset($images[1])): ?>
            <figure class="image-stack__second"><img src="<?= e(upload_url($images[1])) ?>" alt="" loading="lazy"></figure>
        <?php endif; ?>
    <?php else: ?>
        <div class="image-stack__main image-stack__art"><img src="<?= e(asset('img/logo.webp')) ?>" alt="" loading="lazy"></div>
    <?php endif; ?>
    <div class="spin-badge" aria-hidden="true">
        <svg viewBox="0 0 120 120" focusable="false">
            <defs><path id="badge-circle" d="M60 60m-46 0a46 46 0 1 1 92 0a46 46 0 1 1-92 0"/></defs>
            <text><textPath href="#badge-circle"><?= e(str_repeat($badge, 2)) ?></textPath></text>
        </svg>
        <img src="<?= e(asset('img/swan.webp')) ?>" alt="">
    </div>
</div>
