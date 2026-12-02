<?php /** Bento grid of collections. Props: categories. */ ?>
<div class="category-grid" data-reveal-stagger>
    <?php foreach ($categories as $i => $category): ?>
        <?php component('category-card', ['category' => $category, 'index' => $i]); ?>
    <?php endforeach; ?>
</div>
