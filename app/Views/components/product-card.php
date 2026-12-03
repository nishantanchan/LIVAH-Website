<?php /** Props: product (with cover, category_name). */ ?>
<article class="product-card">
    <a class="product-card__link" href="<?= e(url('product/' . $product['slug'])) ?>">
        <div class="product-card__media">
            <?php component('media', ['path' => $product['cover'], 'alt' => $product['name']]); ?>
        </div>
        <div class="product-card__body">
            <?php if (!empty($product['category_name'])): ?><p class="product-card__cat"><?= e($product['category_name']) ?></p><?php endif; ?>
            <h3 class="product-card__title"><?= e($product['name']) ?></h3>
            <?php if (!empty($product['sku'])): ?><p class="product-card__sku"><?= e($product['sku']) ?></p><?php endif; ?>
            <?php if ($product['summary'] !== ''): ?><p class="product-card__summary"><?= e(excerpt($product['summary'], 90)) ?></p><?php endif; ?>
            <span class="btn btn--outline btn--sm product-card__cta">View details</span>
        </div>
    </a>
</article>
