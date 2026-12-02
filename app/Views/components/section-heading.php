<?php
/** Props: title (*words* in gold italics), accent (opt: italic gold words after the title), eyebrow, text, link ([label, path]), center (bool). */
?>
<div class="section-heading<?= !empty($center) ? ' section-heading--center' : '' ?>" data-reveal>
    <div>
        <?php if (!empty($eyebrow)): ?><p class="eyebrow"><?= e($eyebrow) ?></p><?php endif; ?>
        <h2 class="section-heading__title"><?= rich($title) ?><?php if (!empty($accent)): ?> <em><?= e($accent) ?></em><?php endif; ?></h2>
        <?php if (!empty($center)): ?><?php component('ornament'); ?><?php endif; ?>
        <?php if (!empty($text)): ?><p class="section-heading__text"><?= e($text) ?></p><?php endif; ?>
    </div>
    <?php if (!empty($link)): ?>
        <a class="link-arrow" href="<?= e(url($link[1])) ?>"><?= e($link[0]) ?> <?php component('icon', ['name' => 'arrow']); ?></a>
    <?php endif; ?>
</div>
