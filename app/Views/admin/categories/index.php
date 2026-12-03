<div class="toolbar">
    <p class="muted">Top-level categories are the collections on the homepage. Add sub-categories (e.g. “Waste bins”) under them.</p>
    <div class="btn-row">
        <a class="btn btn--outline" href="<?= e(url('admin/arrange')) ?>"><?php component('icon', ['name' => 'sort']); ?> Change order</a>
        <a class="btn btn--primary" href="<?= e(url('admin/categories/create')) ?>"><?php component('icon', ['name' => 'plus']); ?> New category</a>
    </div>
</div>
<div class="panel">
    <?php if ($categories): ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Name</th><th>Products</th><th>Order</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td class="<?= $c['depth'] ? 'is-child' : 'is-parent' ?>">
                                <a href="<?= e(url('admin/categories/' . $c['id'] . '/edit')) ?>"><?= e($c['name']) ?></a>
                            </td>
                            <td><a href="<?= e(url('admin/products', ['category' => $c['id']])) ?>"><?= (int) $c['product_count'] ?></a></td>
                            <td><?= (int) $c['sort_order'] ?></td>
                            <td><span class="badge badge--<?= $c['is_active'] ? 'active' : 'hidden' ?>"><?= $c['is_active'] ? 'Visible' : 'Hidden' ?></span></td>
                            <td class="table__actions">
                                <a class="btn btn--ghost btn--sm" href="<?= e(url('admin/categories/' . $c['id'] . '/edit')) ?>">Edit</a>
                                <a class="btn btn--ghost btn--sm" href="<?= e(url('collections/' . $c['slug'])) ?>" target="_blank" rel="noopener">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="panel__empty">No categories yet.</p>
    <?php endif; ?>
</div>
