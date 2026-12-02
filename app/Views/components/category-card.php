<?php /** Image card with text over a gradient. Props: category, index (opt, for numbering). */ ?>
<a class="category-card" href="<?= e(url('collections/' . $category['slug'])) ?>">
    <div class="category-card__media">
        <?php component('media', ['path' => $category['image'], 'alt' => '']); ?>
    </div>
    <div class="category-card__body">
        <?php if (isset($index)): ?><span class="category-card__num"><?= sprintf('%02d', $index + 1) ?></span><?php endif; ?>
        <h3 class="category-card__title"><?= e($category['name']) ?></h3>
        <span class="category-card__more">Explore <?php component('icon', ['name' => 'arrow']); ?></span>
    </div>
</a>
