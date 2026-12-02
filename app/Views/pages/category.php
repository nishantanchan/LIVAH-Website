<?php
$crumbs = ['Collections' => 'collections'];
if ($parent) {
    $crumbs[$parent['name']] = 'collections/' . $parent['slug'];
}
$crumbs[$category['name']] = null;

component('page-header', [
    'eyebrow' => $parent ? $parent['name'] : 'Collection',
    'title'   => $category['name'],
    'intro'   => (string) $category['description'],
    'crumbs'  => $crumbs,
]);
?>

<?php if ($children): ?>
    <section class="section section--flush-top">
        <div class="container">
            <h2 class="visually-hidden">Product types</h2>
            <div class="sub-grid" data-reveal-stagger>
                <?php foreach ($children as $child): ?>
                    <?php component('subcategory-tile', ['category' => $child]); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($products): ?>
    <section class="section<?= $children ? '' : ' section--flush-top' ?>">
        <div class="container">
            <?php if ($children): ?><?php component('section-heading', ['title' => 'More from ' . $category['name']]); ?><?php endif; ?>
            <?php component('product-grid', ['products' => $products]); ?>
        </div>
    </section>
<?php elseif (!$children): ?>
    <section class="section section--flush-top">
        <div class="container">
            <?php component('empty-state', [
                'title'  => 'Products are being added',
                'text'   => 'Our range here is being updated. Tell us what you need and we will source or make it for you.',
                'action' => ['Request a product', 'customize'],
            ]); ?>
        </div>
    </section>
<?php endif; ?>

<?php component('cta-band', [
    'title'   => 'Need something specific?',
    'text'    => 'Custom sizes, finishes and branding are available across the collection.',
    'primary' => ['Customise a product', 'customize'],
]); ?>
