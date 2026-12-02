<?php /** Bento grid of collections. Props: categories, swipe (opt bool: a swipeable row on phones). */ ?>
<div class="category-grid<?= !empty($swipe) ? ' category-grid--swipe' : '' ?>" data-reveal-stagger>
    <?php foreach ($categories as $i => $category): ?>
        <?php component('category-card', ['category' => $category, 'index' => $i]); ?>
    <?php endforeach; ?>
</div>
