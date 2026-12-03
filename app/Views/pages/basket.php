<?php component('page-header', [
    'eyebrow' => 'Request a quotation',
    'title'   => 'Your cart',
    'intro'   => 'Review the products and quantities, add your details and send your enquiry. There is no online payment: our team will reply by email with pricing and lead times.',
    'crumbs'  => ['Your cart' => null],
]); ?>
<section class="section section--flush-top">
    <div class="container">
        <?php if (!$lines): ?>
            <?php component('empty-state', [
                'title'  => 'Your cart is empty',
                'text'   => 'Browse our collections and add the products you are interested in.',
                'action' => ['Browse collections', 'collections'],
            ]); ?>
        <?php else: ?>
            <form class="basket" action="<?= e(url('enquiry/submit')) ?>" method="post">
                <div class="basket__items">
                    <h2 class="basket__heading">Products (<?= count($lines) ?>)</h2>
                    <ul class="basket__list">
                        <?php foreach ($lines as ['product' => $p, 'quantity' => $qty]): ?>
                            <li class="basket-line">
                                <a class="basket-line__media" href="<?= e(url('product/' . $p['slug'])) ?>">
                                    <?php component('media', ['path' => $p['cover'], 'alt' => $p['name']]); ?>
                                </a>
                                <div class="basket-line__body">
                                    <a class="basket-line__name" href="<?= e(url('product/' . $p['slug'])) ?>"><?= e($p['name']) ?></a>
                                    <p class="basket-line__meta"><?= e($p['category_name']) ?><?= $p['sku'] ? ' · Ref. ' . e($p['sku']) : '' ?></p>
                                    <div class="basket-line__actions">
                                        <?php component('qty-input', [
                                            'name'  => 'quantity[' . (int) $p['id'] . ']',
                                            'id'    => 'qty-' . (int) $p['id'],
                                            'value' => $qty,
                                            'min'   => (int) $p['min_quantity'],
                                            'label' => 'Quantity for ' . $p['name'],
                                        ]); ?>
                                        <button class="text-btn" type="submit" formaction="<?= e(url('enquiry/remove')) ?>" formnovalidate name="product_id" value="<?= (int) $p['id'] ?>">
                                            <?php component('icon', ['name' => 'trash']); ?> Remove
                                        </button>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="btn-row">
                        <button class="btn btn--outline btn--sm" type="submit" formaction="<?= e(url('enquiry/update')) ?>" formnovalidate>Update quantities</button>
                        <a class="btn btn--ghost btn--sm" href="<?= e(url('collections')) ?>">Add more products</a>
                    </div>
                </div>

                <div class="basket__form card">
                    <h2 class="basket__heading">Your details</h2>
                    <?php component('enquiry-fields', ['projectTypes' => $projectTypes, 'messageLabel' => 'Notes (delivery location, timeline, customisation…)']); ?>
                    <button class="btn btn--primary btn--block" type="submit">Send enquiry</button>
                    <p class="form-note">We reply within one business day. Your details are used only to respond to this enquiry.</p>
                </div>
            </form>
        <?php endif; ?>
    </div>
</section>
