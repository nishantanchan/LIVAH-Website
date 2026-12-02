<?php
$isEdit = $product !== null;
$action = $isEdit ? 'admin/products/' . $product['id'] : 'admin/products';
$categoryOptions = ['' => 'Select a category…'];
foreach ($categories as $c) {
    $categoryOptions[$c['id']] = ($c['depth'] ? '— ' : '') . $c['name'];
}
$remaining = $maxImages - count($images);
?>
<?php if ($isEdit && $product['is_active']): ?>
    <p class="toolbar"><a class="link" href="<?= e(url('product/' . $product['slug'])) ?>" target="_blank" rel="noopener">View on website <?php component('icon', ['name' => 'external']); ?></a></p>
<?php endif; ?>

<form class="panel form" action="<?= e(url($action)) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="form-grid">
        <?php component('field', ['name' => 'name', 'label' => 'Product name', 'required' => true, 'value' => $product['name'] ?? '', 'attrs' => ['maxlength' => 180]]); ?>
        <?php component('field', ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'required' => true, 'options' => $categoryOptions, 'value' => $product['category_id'] ?? '']); ?>
        <?php component('field', ['name' => 'sku', 'label' => 'SKU / reference', 'value' => $product['sku'] ?? '', 'attrs' => ['maxlength' => 60]]); ?>
        <?php component('field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $product['slug'] ?? '', 'hint' => 'Leave empty to create from the name.', 'attrs' => ['maxlength' => 200, 'pattern' => '[a-z0-9]+(-[a-z0-9]+)*']]); ?>
        <?php component('field', ['name' => 'min_quantity', 'label' => 'Minimum order quantity', 'type' => 'number', 'value' => $product['min_quantity'] ?? 1, 'attrs' => ['min' => 1]]); ?>
        <?php component('field', ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'value' => $product['sort_order'] ?? 0, 'attrs' => ['min' => 0, 'max' => 9999]]); ?>
    </div>
    <?php component('field', ['name' => 'summary', 'label' => 'Short summary', 'value' => $product['summary'] ?? '', 'hint' => 'One line shown on product cards.', 'attrs' => ['maxlength' => 300]]); ?>
    <?php component('field', ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 6, 'value' => $product['description'] ?? '', 'hint' => 'Leave an empty line between paragraphs.']); ?>
    <?php component('field', ['name' => 'specifications', 'label' => 'Specifications', 'type' => 'textarea', 'rows' => 5, 'value' => $product['specifications'] ?? '', 'placeholder' => "Material: Stainless steel\nFinish: Brushed gold\nCapacity: 12 L", 'hint' => 'One per line, as “Name: Value”.']); ?>

    <?php if ($remaining > 0): ?>
        <?php component('field', ['name' => 'images', 'label' => 'Add images', 'type' => 'file', 'multiple' => true, 'hint' => "JPG, PNG or WebP, max 5 MB each. Up to $remaining more. The first image is the cover."]); ?>
    <?php endif; ?>

    <div class="form-inline">
        <?php component('field', ['name' => 'is_active', 'label' => 'Visible on the website', 'type' => 'checkbox', 'value' => $product['is_active'] ?? 1]); ?>
        <?php component('field', ['name' => 'is_featured', 'label' => 'Feature on the homepage', 'type' => 'checkbox', 'value' => $product['is_featured'] ?? 0]); ?>
    </div>

    <div class="form__actions">
        <button class="btn btn--primary" type="submit">Save product</button>
        <a class="btn btn--ghost" href="<?= e(url('admin/products')) ?>">Back to list</a>
    </div>
</form>

<?php if ($images): ?>
    <section class="panel">
        <div class="panel__head"><h2>Images</h2></div>
        <ul class="image-grid">
            <?php foreach ($images as $i => $image): ?>
                <li class="image-grid__item">
                    <img src="<?= e(upload_url($image['path'])) ?>" alt="">
                    <div class="image-grid__actions">
                        <?php if ($i === 0): ?>
                            <span class="badge badge--gold">Cover</span>
                        <?php else: ?>
                            <form action="<?= e(url('admin/products/' . $product['id'] . '/images/' . $image['id'] . '/cover')) ?>" method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <button class="btn btn--ghost btn--sm" type="submit">Make cover</button>
                            </form>
                        <?php endif; ?>
                        <?php component('delete-button', ['action' => 'admin/products/' . $product['id'] . '/images/' . $image['id'] . '/delete', 'confirm' => 'Remove this image?', 'label' => 'Remove', 'small' => true]); ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php if ($isEdit): ?>
    <div class="danger-zone">
        <p>Deleting a product also removes its images. Past enquiries keep the product name.</p>
        <?php component('delete-button', ['action' => 'admin/products/' . $product['id'] . '/delete', 'confirm' => 'Delete this product permanently?', 'label' => 'Delete product']); ?>
    </div>
<?php endif; ?>
