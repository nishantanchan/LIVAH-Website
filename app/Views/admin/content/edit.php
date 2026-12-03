<?php
/** Admin → Website content. Props: pages, page, fields, values. */
$previews = ['home' => '/', 'about' => 'about', 'services' => 'about', 'contact' => 'contact', 'bespoke' => 'customize', 'collections' => 'collections', 'footer' => '/'];
$rows = ['textarea' => 4, 'lines' => 6, 'pairs' => 8];
$open = false;
?>
<nav class="tabs" aria-label="Website pages">
    <?php foreach ($pages as $slug => [$label]): ?>
        <a class="tabs__link<?= $slug === $page ? ' is-active' : '' ?>" href="<?= e(url('admin/content/' . $slug)) ?>"<?= $slug === $page ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>

<div class="toolbar">
    <p class="muted">Edit the wording and photos, then click <strong>Save</strong>; changes go live immediately. Put <strong>*stars*</strong> around words to show them in gold italics. Empty a text box to go back to the original wording.<br>The <strong>email, phone, WhatsApp and address</strong> are under <a href="<?= e(url('admin/settings')) ?>">Contact &amp; settings</a>.</p>
    <a class="btn btn--outline" href="<?= e(url($previews[$page] ?? '/')) ?>" target="_blank" rel="noopener">View page <?php component('icon', ['name' => 'external']); ?></a>
</div>

<form class="form" action="<?= e(url('admin/content/' . $page)) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php foreach ($fields as $key => $field):
        [$label, $type] = $field;
        $hint = $field[3] ?? null;
        if ($type === 'heading' || !$open):
            if ($open): ?></div></section><?php endif;
            $open = true; ?>
            <section class="panel">
                <div class="panel__head"><h2><?= e($type === 'heading' ? $label : $pages[$page][0]) ?></h2></div>
                <div class="form-grid">
            <?php if ($type === 'heading') { continue; }
        endif; ?>

        <?php if ($type === 'image'):
            $image = $values[$key]; ?>
            <div class="field-image">
                <?php if ($image): ?><img src="<?= e(upload_url($image)) ?>" alt="" class="thumb thumb--wide"><?php endif; ?>
                <div>
                    <?php component('field', ['name' => $key, 'label' => $label, 'type' => 'file', 'hint' => $hint ?? 'JPG, PNG or WebP, max 5 MB.']); ?>
                    <?php if ($image): ?><?php component('field', ['name' => 'remove_' . $key, 'label' => 'Remove this photo', 'type' => 'checkbox']); ?><?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <?php component('field', [
                'name'  => $key,
                'label' => $label,
                'type'  => $type === 'text' ? 'text' : 'textarea',
                'rows'  => $rows[$type] ?? 4,
                'value' => $values[$key],
                'hint'  => $hint,
                'attrs' => ['maxlength' => App\Support\SiteContent::MAX[$type]],
            ]); ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php if ($open): ?></div></section><?php endif; ?>

    <div class="form__actions form__actions--sticky">
        <button class="btn btn--primary" type="submit">Save <?= e(strtolower($pages[$page][0])) ?></button>
    </div>
</form>
