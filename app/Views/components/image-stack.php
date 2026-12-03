<?php
/**
 * Two overlapping framed photos.
 * Props: images (upload paths). Falls back to the logo artwork without images.
 */
$images = array_values(array_filter($images ?? []));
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
</div>
