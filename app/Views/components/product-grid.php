<?php /** Props: products. */ ?>
<div class="product-grid" data-reveal-stagger>
    <?php foreach ($products as $product): ?>
        <?php component('product-card', ['product' => $product]); ?>
    <?php endforeach; ?>
</div>
