<?php component('page-header', [
    'eyebrow' => content('bespoke_eyebrow'),
    'title'   => content('bespoke_title'),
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
            <h2 class="contact__heading"><?= e(content('bespoke_list_title')) ?></h2>
            <ul class="tick-list">
                <?php foreach (content_lines('bespoke_list') as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
            </ul>
            <p class="form-note"><?= e(content('bespoke_note')) ?></p>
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
                'messageLabel'    => content('bespoke_message_label'),
                'messageRequired' => true,
            ]); ?>
            <button class="btn btn--primary btn--block" type="submit"><?= e(content('bespoke_button')) ?></button>
        </form>
    </div>
</section>
