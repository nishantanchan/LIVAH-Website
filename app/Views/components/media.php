<?php
/**
 * An uploaded image, or an elegant placeholder when there is none.
 * Props: path, alt, class (opt), eager (opt bool), label (opt: placeholder text).
 */
$classes = 'media' . (!empty($class) ? ' ' . $class : '');
?>
<?php if (!empty($path)): ?>
    <img class="<?= e($classes) ?>" src="<?= e(upload_url($path)) ?>" alt="<?= e($alt ?? '') ?>" <?= !empty($eager) ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async">
<?php else: ?>
    <div class="<?= e($classes) ?> media--placeholder" role="img" aria-label="<?= e($alt ?? '') ?>">
        <img src="<?= e(asset('img/swan.webp')) ?>" alt="" loading="lazy">
        <?php if (!empty($label)): ?><span><?= e($label) ?></span><?php endif; ?>
    </div>
<?php endif; ?>
