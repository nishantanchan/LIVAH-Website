<?php component('page-header', [
    'eyebrow' => content('collections_eyebrow'),
    'title'   => content('collections_title'),
    'intro'   => content('collections_intro'),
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
