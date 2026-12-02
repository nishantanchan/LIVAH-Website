<?php component('page-header', ['title' => 'Search', 'crumbs' => ['Search' => null]]); ?>
<section class="section section--flush-top">
    <div class="container">
        <form class="search-form" action="<?= e(url('search')) ?>" method="get" role="search">
            <label class="visually-hidden" for="search-q">Search products</label>
            <input id="search-q" type="search" name="q" value="<?= e($q) ?>" placeholder="Search by product name or reference" maxlength="100" minlength="2" required>
            <button class="btn btn--primary" type="submit"><?php component('icon', ['name' => 'search']); ?> Search</button>
        </form>

        <?php if ($q !== ''): ?>
            <?php if ($products): ?>
                <p class="results-count"><?= count($products) ?> result<?= count($products) === 1 ? '' : 's' ?> for “<?= e($q) ?>”</p>
                <?php component('product-grid', ['products' => $products]); ?>
            <?php else: ?>
                <?php component('empty-state', [
                    'title'  => 'No products found',
                    'text'   => 'Try another word — or tell us what you are looking for and we will source it.',
                    'action' => ['Request a product', 'customize'],
                ]); ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
