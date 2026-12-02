<?php component('page-header', [
    'eyebrow' => 'Bespoke',
    'title'   => 'Customise your product',
    'intro'   => $description,
    'crumbs'  => ['Customise' => null],
]); ?>
<section class="section section--flush-top">
    <div class="container contact">
        <aside class="contact__info">
            <?php if ($product): ?>
                <div class="mini-product">
                    <div class="mini-product__media"><?php component('media', ['path' => $product['cover'], 'alt' => $product['name']]); ?></div>
                    <div>
                        <p class="eyebrow">Customising</p>
                        <p class="mini-product__name"><?= e($product['name']) ?></p>
                        <a class="link-arrow" href="<?= e(url('customize')) ?>">Request something else <?php component('icon', ['name' => 'arrow']); ?></a>
                    </div>
                </div>
            <?php endif; ?>
            <h2 class="contact__heading">What we can customise</h2>
            <ul class="tick-list">
                <li>Dimensions, shapes and capacities</li>
                <li>Materials, colours and finishes</li>
                <li>Logos — engraved, embossed or printed</li>
                <li>Packaging and in-room presentation</li>
                <li>Entirely new products from your sketch</li>
            </ul>
            <p class="form-note">Have drawings or reference images? Mention it in your message and we’ll reply with an email address to send them to.</p>
        </aside>

        <form class="card" action="<?= e(url('customize')) ?>" method="post">
            <?php if ($product): ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <div class="field">
                    <span class="field__label">Estimated quantity</span>
                    <?php component('qty-input', ['name' => 'quantity', 'value' => (int) old('quantity', max(1, (int) $product['min_quantity']))]); ?>
                </div>
            <?php endif; ?>
            <?php component('enquiry-fields', [
                'projectTypes'    => $projectTypes,
                'messageLabel'    => 'Describe what you need (sizes, finishes, branding, quantities, timeline)',
                'messageRequired' => true,
            ]); ?>
            <button class="btn btn--primary btn--block" type="submit">Send customisation request</button>
        </form>
    </div>
</section>
