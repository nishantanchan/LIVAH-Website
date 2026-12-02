<?php
/** Floating "Customise your product" button shown on every public page. Props: product (optional). */
if (is_active_path('/customize')) {
    return;
}
$href = !empty($product['slug']) ? url('customize', ['product' => $product['slug']]) : url('customize');
?>
<a class="customize-fab" href="<?= e($href) ?>">
    <?php component('icon', ['name' => 'edit']); ?>
    <span class="customize-fab__label">Customise your product</span>
</a>
