<?php
/** Admin → Arrange order. Props: type, scopes, scopeId, items, viewUrl. */
use App\Controllers\Admin\ArrangeController;

$intro = [
    'collections' => 'The collections in the order they appear on the homepage and the Collections page.',
    'sub'         => 'The sub-categories shown inside a collection.',
    'products'    => 'The products inside one category, in the order visitors see them.',
];
$placeholder = asset('img/swan.webp');
?>
<nav class="tabs" aria-label="What to arrange">
    <?php foreach (ArrangeController::TYPES as $key => $label): ?>
        <a class="tabs__link<?= $key === $type ? ' is-active' : '' ?>" href="<?= e(url('admin/arrange', ['type' => $key])) ?>"<?= $key === $type ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>

<div class="toolbar">
    <p class="muted"><?= e($intro[$type]) ?> <strong>Drag a row</strong> by its handle (or use the arrows) to move it, check the preview, then click <strong>Save order</strong>.</p>
    <?php if ($scopes): ?>
        <form class="filters" action="<?= e(url('admin/arrange')) ?>" method="get" data-auto-submit>
            <input type="hidden" name="type" value="<?= e($type) ?>">
            <label class="visually-hidden" for="arrange-scope"><?= $type === 'sub' ? 'Collection' : 'Category' ?></label>
            <select id="arrange-scope" name="id">
                <?php foreach ($scopes as $s): ?>
                    <option value="<?= (int) $s['id'] ?>"<?= (int) $s['id'] === $scopeId ? ' selected' : '' ?>><?= !empty($s['depth']) ? '— ' : '' ?><?= e($s['name']) ?><?= $type === 'products' ? ' (' . (int) $s['product_count'] . ')' : '' ?></option>
                <?php endforeach; ?>
            </select>
            <noscript><button class="btn btn--outline" type="submit">Show</button></noscript>
        </form>
    <?php endif; ?>
</div>

<?php if (!$items): ?>
    <div class="panel"><p class="panel__empty">
        <?= $type === 'sub' && !$scopes ? 'No collection has sub-categories yet.' : 'There is nothing to arrange here yet.' ?>
    </p></div>
<?php else: ?>
    <form class="arrange" action="<?= e(url('admin/arrange')) ?>" method="post" data-arrange>
        <?= csrf_field() ?>
        <input type="hidden" name="type" value="<?= e($type) ?>">
        <?php if ($scopeId): ?><input type="hidden" name="id" value="<?= (int) $scopeId ?>"><?php endif; ?>

        <div class="arrange__layout">
            <section class="panel">
                <div class="panel__head"><h2>Order</h2><span class="muted"><?= count($items) ?> item<?= count($items) === 1 ? '' : 's' ?></span></div>
                <ol class="sort-list" data-sort-list aria-label="Drag to change the order">
                    <?php foreach ($items as $i => $item): ?>
                        <li class="sort-item<?= $item['hidden'] ? ' is-hidden' : '' ?>"
                            data-name="<?= e($item['name']) ?>"
                            data-image="<?= e(upload_url($item['image']) ?? $placeholder) ?>"
                            data-placeholder="<?= $item['image'] ? '0' : '1' ?>"
                            data-sku="<?= e($item['sku']) ?>"
                            data-hidden="<?= $item['hidden'] ? '1' : '0' ?>">
                            <input type="hidden" name="order[]" value="<?= (int) $item['id'] ?>">
                            <span class="sort-item__handle" data-sort-handle title="Drag to move"><?php component('icon', ['name' => 'drag']); ?></span>
                            <span class="sort-item__num"><?= sprintf('%02d', $i + 1) ?></span>
                            <img class="sort-item__thumb<?= $item['image'] ? '' : ' is-placeholder' ?>" src="<?= e(upload_url($item['image']) ?? $placeholder) ?>" alt="" loading="lazy" draggable="false">
                            <span class="sort-item__name">
                                <?= e($item['name']) ?>
                                <?php if ($item['sku'] !== ''): ?><small><?= e($item['sku']) ?></small><?php endif; ?>
                                <?php if ($item['hidden']): ?><span class="badge badge--hidden">Hidden</span><?php endif; ?>
                            </span>
                            <span class="sort-item__moves">
                                <button class="sort-item__move" type="button" data-move="-1" aria-label="Move <?= e($item['name']) ?> up"><?php component('icon', ['name' => 'up']); ?></button>
                                <button class="sort-item__move" type="button" data-move="1" aria-label="Move <?= e($item['name']) ?> down"><?php component('icon', ['name' => 'down']); ?></button>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <section class="panel arrange__preview">
                <div class="panel__head"><h2>Preview</h2><a href="<?= e(url($viewUrl)) ?>" target="_blank" rel="noopener">View on website <?php component('icon', ['name' => 'external']); ?></a></div>
                <p class="muted arrange__hint">How it will look on the website<?= $type === 'collections' ? ' (homepage collections)' : '' ?>. Hidden items are left out.</p>
                <div class="preview preview--<?= e($type) ?>" data-preview="<?= e($type) ?>" aria-hidden="true"></div>
            </section>
        </div>

        <div class="form__actions form__actions--sticky">
            <button class="btn btn--primary" type="submit">Save order</button>
            <button class="btn btn--ghost" type="reset" data-sort-reset disabled>Undo changes</button>
            <span class="arrange__status muted" data-sort-status role="status"></span>
        </div>
    </form>
<?php endif; ?>
