<?php component('page-header', [
    'eyebrow' => 'Our collections',
    'title'   => 'Collections',
    'intro'   => 'Explore our range by area of your property. Select a collection to see its product types.',
    'crumbs'  => ['Collections' => null],
]); ?>
<section class="section section--flush-top">
    <div class="container">
        <?php if ($categories): ?>
            <?php component('category-grid', ['categories' => $categories]); ?>
        <?php else: ?>
            <?php component('empty-state', ['title' => 'Collections coming soon', 'text' => 'Please check back shortly.']); ?>
        <?php endif; ?>
    </div>
</section>
