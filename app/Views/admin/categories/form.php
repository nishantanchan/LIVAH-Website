<?php
$isEdit = $category !== null;
$action = $isEdit ? 'admin/categories/' . $category['id'] : 'admin/categories';
$parentOptions = ['' => '— None (top-level collection) —'] + array_column($parents, 'name', 'id');
?>
<form class="panel form" action="<?= e(url($action)) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="form-grid">
        <?php component('field', ['name' => 'name', 'label' => 'Name', 'required' => true, 'value' => $category['name'] ?? '', 'attrs' => ['maxlength' => 120]]); ?>
        <?php component('field', ['name' => 'parent_id', 'label' => 'Parent collection', 'type' => 'select', 'options' => $parentOptions, 'value' => $category['parent_id'] ?? '']); ?>
        <?php component('field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $category['slug'] ?? '', 'hint' => 'Leave empty to create from the name.', 'attrs' => ['maxlength' => 140, 'pattern' => '[a-z0-9]+(-[a-z0-9]+)*']]); ?>
        <?php component('field', ['name' => 'sort_order', 'label' => 'Display order', 'type' => 'number', 'value' => $category['sort_order'] ?? 0, 'attrs' => ['min' => 0, 'max' => 9999]]); ?>
    </div>
    <?php component('field', ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 3, 'value' => $category['description'] ?? '', 'attrs' => ['maxlength' => 2000]]); ?>

    <div class="field-image">
        <?php if (!empty($category['image'])): ?>
            <img src="<?= e(upload_url($category['image'])) ?>" alt="" class="thumb">
        <?php endif; ?>
        <div>
            <?php component('field', ['name' => 'image', 'label' => 'Image', 'type' => 'file', 'hint' => 'JPG, PNG or WebP, max 5 MB. Shown on the collection card / sub-category icon.']); ?>
            <?php if (!empty($category['image'])): ?>
                <?php component('field', ['name' => 'remove_image', 'label' => 'Remove current image', 'type' => 'checkbox']); ?>
            <?php endif; ?>
        </div>
    </div>

    <?php component('field', ['name' => 'is_active', 'label' => 'Visible on the website', 'type' => 'checkbox', 'value' => $category['is_active'] ?? 1]); ?>

    <div class="form__actions">
        <button class="btn btn--primary" type="submit">Save category</button>
        <a class="btn btn--ghost" href="<?= e(url('admin/categories')) ?>">Cancel</a>
    </div>
</form>

<?php if ($isEdit): ?>
    <div class="danger-zone">
        <p>Categories can be deleted only when they have no sub-categories or products.</p>
        <?php component('delete-button', ['action' => 'admin/categories/' . $category['id'] . '/delete', 'confirm' => 'Delete this category?', 'label' => 'Delete category']); ?>
    </div>
<?php endif; ?>
