<?php
$aboutImages = array_values(array_filter([setting('about_image_1'), setting('about_image_2')])) ?: $showcase;
component('page-header', [
    'eyebrow' => content('about_eyebrow'),
    'title'   => content('about_title'),
    'intro'   => content('about_intro'),
    'crumbs'  => ['About' => null],
]);
?>
<section class="section section--flush-top">
    <div class="container split">
        <div class="split__media">
            <?php component('image-stack', ['images' => $aboutImages, 'badge' => content('about_badge')]); ?>
        </div>
        <div class="split__body prose" data-reveal>
            <h2 class="section-heading__title"><?= rich(content('about_story_title')) ?></h2>
            <?= paragraphs(content('about_story_text')) ?>
            <?php if ($highlights = content_pairs('about_highlights')): ?>
                <div class="stat-row">
                    <?php foreach ($highlights as [$name, $text]): ?>
                        <div><strong><?= e($name) ?></strong><span><?= e($text) ?></span></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section section--tint">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => content('about_sectors_eyebrow'), 'title' => content('about_sectors_title')]); ?>
        <?php component('sector-cards'); ?>
    </div>
</section>

<section class="section section--navy section--pattern">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => content('about_services_eyebrow'), 'title' => content('about_services_title')]); ?>
        <?php component('service-list'); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => content('about_steps_eyebrow'), 'title' => content('about_steps_title'), 'center' => true]); ?>
        <?php component('process-steps'); ?>
    </div>
</section>

<?php component('cta-band', [
    'title'   => content('about_cta_title'),
    'text'    => content('about_cta_text'),
    'primary' => [content('about_cta_button'), 'contact'],
]); ?>
