<?php
$heroImage = $heroImages[0] ?? '';
$heroWords = preg_split('/\s+/', trim(content('hero_title'))) ?: [];
$accentIndex = count($heroWords) > 2 ? count($heroWords) - 1 : -1; // last word in gold italic
$stats = array_map(static function (array $pair): array {
    preg_match('/^(\d+)\s*(.*)$/u', $pair[0], $m);
    return [(int) ($m[1] ?? 0), $m[2] ?? '', $pair[1]];
}, content_pairs('home_stats'));
$bespokeImages = array_values(array_filter([setting('home_bespoke_image_1'), setting('home_bespoke_image_2')])) ?: $showcase;
?>
<section class="hero<?= $heroImage ? ' hero--image' : '' ?>">
    <?php if ($heroImage): ?>
        <div class="hero__media">
            <?php foreach ($heroImages as $i => $image): ?>
                <div class="hero__slide<?= $i === 0 ? ' is-active' : '' ?>" data-hero-slide>
                    <img class="hero__bg" src="<?= e(upload_url($image)) ?>" alt=""<?= $i === 0 ? ' fetchpriority="high"' : ' fetchpriority="low" decoding="async"' ?>>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="hero__frame" aria-hidden="true"></div>
    <div class="container hero__inner">
        <p class="eyebrow hero__eyebrow"><?= e(content('hero_eyebrow')) ?></p>
        <h1 class="hero__title">
            <?php foreach ($heroWords as $i => $word): ?><span class="hero__word"><span><?= $i === $accentIndex ? '<em>' . e($word) . '</em>' : e($word) ?></span></span> <?php endforeach; ?>
        </h1>
        <p class="hero__text"><?= e(content('hero_subtitle')) ?></p>
        <div class="btn-row hero__actions">
            <a class="btn btn--gold" href="<?= e(url('collections')) ?>"><?= e(content('hero_button_1')) ?> <?php component('icon', ['name' => 'arrow']); ?></a>
            <a class="btn btn--outline" href="<?= e(url('customize')) ?>"><?= e(content('hero_button_2')) ?></a>
        </div>
    </div>
</section>

<?php component('marquee', ['items' => content_pairs('home_marquee')]); ?>

<section class="section intro" id="intro">
    <div class="container intro__inner">
        <div data-reveal>
            <p class="eyebrow"><?= e(content('home_intro_eyebrow')) ?></p>
            <p class="intro__statement"><?= rich(content('home_intro_text')) ?></p>
            <a class="link-arrow" href="<?= e(url('about')) ?>"><?= e(content('home_intro_link')) ?> <?php component('icon', ['name' => 'arrow']); ?></a>
        </div>
        <?php if ($stats): ?><?php component('stats', ['items' => $stats]); ?><?php endif; ?>
    </div>
</section>

<section class="section section--flush-top">
    <div class="container">
        <?php component('section-heading', [
            'eyebrow' => content('home_collections_eyebrow'),
            'title'   => content('home_collections_title'),
            'text'    => content('home_collections_text'),
            'link'    => ['All collections', 'collections'],
        ]); ?>
        <?php if ($categories): ?>
            <?php component('category-grid', ['categories' => $categories, 'swipe' => true]); ?>
        <?php else: ?>
            <?php component('empty-state', ['title' => 'Collections coming soon']); ?>
        <?php endif; ?>
    </div>
</section>

<?php if ($featured): ?>
    <section class="section section--tint">
        <div class="container">
            <?php component('section-heading', ['eyebrow' => content('home_featured_eyebrow'), 'title' => content('home_featured_title'), 'link' => ['View collections', 'collections']]); ?>
            <?php component('product-grid', ['products' => $featured, 'swipe' => true]); ?>
        </div>
    </section>
<?php endif; ?>

<section class="section">
    <div class="container split">
        <div class="split__media"><?php component('image-stack', ['images' => $bespokeImages]); ?></div>
        <div class="split__body" data-reveal>
            <p class="eyebrow"><?= e(content('home_bespoke_eyebrow')) ?></p>
            <h2 class="section-heading__title"><?= rich(content('home_bespoke_title')) ?></h2>
            <?= paragraphs(content('home_bespoke_text')) ?>
            <ul class="tick-list">
                <?php foreach (content_lines('home_bespoke_list') as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
            </ul>
            <a class="btn btn--primary" href="<?= e(url('customize')) ?>"><?= e(content('home_bespoke_button')) ?> <?php component('icon', ['name' => 'arrow']); ?></a>
        </div>
    </div>
</section>

<section class="section section--navy section--pattern">
    <div class="container">
        <?php component('section-heading', [
            'eyebrow' => content('home_services_eyebrow'),
            'title'   => content('home_services_title'),
            'text'    => content('home_services_text'),
        ]); ?>
        <?php component('service-list'); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => content('home_steps_eyebrow'), 'title' => content('home_steps_title'), 'center' => true]); ?>
        <?php component('process-steps'); ?>
    </div>
</section>

<section class="section section--tint">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => content('home_sectors_eyebrow'), 'title' => content('home_sectors_title')]); ?>
        <?php component('sector-cards'); ?>
    </div>
</section>

<?php component('cta-band', [
    'title'     => content('home_cta_title'),
    'text'      => content('home_cta_text'),
    'primary'   => [content('home_cta_button_1'), 'contact'],
    'secondary' => [content('home_cta_button_2'), 'collections'],
]); ?>
