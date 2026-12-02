<?php /** Props: products, swipe (opt bool: a swipeable row on phones). */ ?>
<div class="product-grid<?= !empty($swipe) ? ' product-grid--swipe' : '' ?>" data-reveal-stagger>
    <?php foreach ($products as $product): ?>
        <?php component('product-card', ['product' => $product]); ?>
    <?php endforeach; ?>
</div>
