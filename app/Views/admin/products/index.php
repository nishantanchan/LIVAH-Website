<div class="toolbar">
    <form class="filters" action="<?= e(url('admin/products')) ?>" method="get">
        <label class="visually-hidden" for="p-q">Search</label>
        <input id="p-q" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name or SKU">
        <label class="visually-hidden" for="p-cat">Category</label>
        <select id="p-cat" name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>"<?= $categoryId === (int) $c['id'] ? ' selected' : '' ?>><?= $c['depth'] ? '— ' : '' ?><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn--outline" type="submit">Filter</button>
    </form>
    <div class="btn-row">
        <a class="btn btn--outline" href="<?= e(url('admin/arrange', array_filter(['type' => 'products', 'id' => $categoryId]))) ?>"><?php component('icon', ['name' => 'sort']); ?> Change order</a>
        <a class="btn btn--primary" href="<?= e(url('admin/products/create')) ?>"><?php component('icon', ['name' => 'plus']); ?> New product</a>
    </div>
</div>

<div class="panel">
    <?php if ($list['rows']): ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th><span class="visually-hidden">Image</span></th><th>Name</th><th>Category</th><th>SKU</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                    <?php foreach ($list['rows'] as $p): ?>
                        <tr>
                            <td><?php if ($p['cover']): ?><img class="thumb thumb--sm" src="<?= e(upload_url($p['cover'])) ?>" alt="" loading="lazy"><?php endif; ?></td>
                            <td><a href="<?= e(url('admin/products/' . $p['id'] . '/edit')) ?>"><?= e($p['name']) ?></a><?= $p['is_featured'] ? ' <span class="badge badge--gold">Featured</span>' : '' ?></td>
                            <td><?= e($p['category_name']) ?></td>
                            <td><?= e($p['sku']) ?></td>
                            <td><span class="badge badge--<?= $p['is_active'] ? 'active' : 'hidden' ?>"><?= $p['is_active'] ? 'Visible' : 'Hidden' ?></span></td>
                            <td class="table__actions"><a class="btn btn--ghost btn--sm" href="<?= e(url('admin/products/' . $p['id'] . '/edit')) ?>">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php component('pagination', ['page' => $list['page'], 'pages' => $list['pages'], 'path' => 'admin/products', 'query' => array_filter(['q' => $q, 'category' => $categoryId])]); ?>
    <?php else: ?>
        <p class="panel__empty">No products found.</p>
    <?php endif; ?>
</div>
