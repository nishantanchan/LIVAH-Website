<?php
$crumbs = ['Collections' => 'collections'];
if ($parent) {
    $crumbs[$parent['name']] = 'collections/' . $parent['slug'];
}
if ($category) {
    $crumbs[$category['name']] = 'collections/' . $category['slug'];
}
$minQty = max(1, (int) $product['min_quantity']);
?>
<div class="container">
    <nav class="breadcrumbs breadcrumbs--page" aria-label="Breadcrumb">
        <ol>
            <li><a href="<?= e(url('/')) ?>">Home</a></li>
            <?php foreach ($crumbs as $label => $path): ?>
                <li><a href="<?= e(url($path)) ?>"><?= e($label) ?></a></li>
            <?php endforeach; ?>
            <li><span aria-current="page"><?= e($product['name']) ?></span></li>
        </ol>
    </nav>
</div>

<section class="section section--flush-top">
    <div class="container product">
        <div class="gallery" data-gallery data-reveal>
            <div class="gallery__main">
                <?php if ($images): ?>
                    <button class="gallery__zoom" type="button" data-lightbox-open aria-label="View larger image">
                        <img class="gallery__image" src="<?= e(upload_url($images[0]['path'])) ?>" alt="<?= e($product['name']) ?>" fetchpriority="high" data-gallery-main>
                        <span class="gallery__hint"><?php component('icon', ['name' => 'expand']); ?></span>
                    </button>
                <?php else: ?>
                    <?php component('media', ['path' => null, 'alt' => $product['name'], 'class' => 'gallery__image']); ?>
                <?php endif; ?>
            </div>
            <?php if (count($images) > 1): ?>
                <ul class="gallery__thumbs">
                    <?php foreach ($images as $i => $image): ?>
                        <li>
                            <button type="button" class="gallery__thumb<?= $i === 0 ? ' is-active' : '' ?>" data-gallery-thumb data-src="<?= e(upload_url($image['path'])) ?>" aria-label="Show image <?= $i + 1 ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>>
                                <img src="<?= e(upload_url($image['path'])) ?>" alt="" loading="lazy">
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="product__info">
            <?php if ($category): ?><p class="eyebrow"><?= e($category['name']) ?></p><?php endif; ?>
            <h1 class="product__title"><?= e($product['name']) ?></h1>
            <?php if ($product['sku']): ?><p class="product__sku">Ref. <?= e($product['sku']) ?></p><?php endif; ?>
            <?php if ($product['summary'] !== ''): ?><p class="product__summary"><?= e($product['summary']) ?></p><?php endif; ?>

            <form class="product__buy" action="<?= e(url('enquiry/add')) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <div class="product__qty">
                    <span class="field__label">Quantity<?= $minQty > 1 ? ' (minimum ' . $minQty . ')' : '' ?></span>
                    <?php component('qty-input', ['name' => 'quantity', 'value' => $minQty, 'min' => $minQty]); ?>
                </div>
                <button class="btn btn--primary btn--block" type="submit"><?php component('icon', ['name' => 'cart']); ?> Add to cart</button>
            </form>
            <a class="btn btn--outline btn--block" href="<?= e(url('customize', ['product' => $product['slug']])) ?>"><?php component('icon', ['name' => 'edit']); ?> Customise this product</a>
            <p class="product__note">No online payment. Add products to your cart and send it as an enquiry; our team will reply with pricing and lead times.</p>

            <?php if ($product['description'] || $specs): ?>
                <div class="product__details">
                    <?php if ($product['description']): ?>
                        <h2 class="product__heading">Description</h2>
                        <div class="prose"><?= paragraphs($product['description']) ?></div>
                    <?php endif; ?>
                    <?php if ($specs): ?>
                        <h2 class="product__heading">Specifications</h2>
                        <dl class="specs">
                            <?php foreach ($specs as [$key, $val]): ?>
                                <div><dt><?= e($key) ?></dt><dd><?= e($val) ?></dd></div>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($related): ?>
    <section class="section section--tint">
        <div class="container">
            <?php component('section-heading', ['title' => 'You may also like', 'link' => $category ? ['View all', 'collections/' . $category['slug']] : null]); ?>
            <?php component('product-grid', ['products' => $related, 'swipe' => true]); ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($images): ?>
    <dialog class="lightbox" data-lightbox data-lenis-prevent aria-label="<?= e($product['name']) ?> images">
        <button class="lightbox__close" type="button" data-lightbox-close aria-label="Close"><?php component('icon', ['name' => 'close']); ?></button>
        <?php if (count($images) > 1): ?>
            <button class="lightbox__nav lightbox__nav--prev" type="button" data-lightbox-step="-1" aria-label="Previous image"><?php component('icon', ['name' => 'chevron']); ?></button>
            <button class="lightbox__nav lightbox__nav--next" type="button" data-lightbox-step="1" aria-label="Next image"><?php component('icon', ['name' => 'chevron']); ?></button>
        <?php endif; ?>
        <img class="lightbox__image" src="<?= e(upload_url($images[0]['path'])) ?>" alt="<?= e($product['name']) ?>" data-lightbox-image>
    </dialog>
<?php endif; ?>
