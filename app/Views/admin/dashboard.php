<div class="stats">
    <?php foreach ($stats as $stat): ?>
        <a class="stat" href="<?= e(url($stat['link'])) ?>">
            <span class="stat__value"><?= (int) $stat['value'] ?></span>
            <span class="stat__label"><?= e($stat['label']) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="btn-row">
    <a class="btn btn--primary" href="<?= e(url('admin/products/create')) ?>"><?php component('icon', ['name' => 'plus']); ?> Add product</a>
    <a class="btn btn--outline" href="<?= e(url('admin/categories/create')) ?>"><?php component('icon', ['name' => 'plus']); ?> Add category</a>
</div>

<section class="panel">
    <div class="panel__head"><h2>Latest enquiries</h2><a href="<?= e(url('admin/enquiries')) ?>">View all</a></div>
    <?php if ($recent): ?>
        <?php component('admin-enquiry-table', ['rows' => $recent]); ?>
    <?php else: ?>
        <p class="panel__empty">No enquiries yet.</p>
    <?php endif; ?>
</section>
