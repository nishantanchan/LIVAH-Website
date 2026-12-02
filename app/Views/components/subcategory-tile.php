<?php /** Round icon-style tile for a sub-category. Props: category. */ ?>
<a class="sub-tile" href="<?= e(url('collections/' . $category['slug'])) ?>">
    <span class="sub-tile__icon">
        <?php if ($category['image']): ?>
            <img src="<?= e(upload_url($category['image'])) ?>" alt="" loading="lazy">
        <?php else: ?>
            <span class="sub-tile__initial"><?= e(mb_strtoupper(mb_substr($category['name'], 0, 1))) ?></span>
        <?php endif; ?>
    </span>
    <span class="sub-tile__name"><?= e($category['name']) ?></span>
    <span class="sub-tile__count"><?= (int) $category['product_count'] ?> item<?= (int) $category['product_count'] === 1 ? '' : 's' ?></span>
</a>
