<?php
$heroImage = setting('hero_image');
$heroWords = preg_split('/\s+/', trim(setting('hero_title', 'Hospitality products, thoughtfully sourced'))) ?: [];
$accentIndex = count($heroWords) > 2 ? count($heroWords) - 1 : -1; // last word in gold italic
?>
<section class="hero<?= $heroImage ? ' hero--image' : '' ?>">
    <?php if ($heroImage): ?>
        <div class="hero__media" data-parallax><img class="hero__bg" src="<?= e(upload_url($heroImage)) ?>" alt="" fetchpriority="high"></div>
    <?php endif; ?>
    <div class="hero__frame" aria-hidden="true"></div>
    <div class="container hero__inner">
        <p class="eyebrow eyebrow--light hero__eyebrow">FF&amp;E · OS&amp;E · Bespoke hospitality products</p>
        <h1 class="hero__title">
            <?php foreach ($heroWords as $i => $word): ?><span class="hero__word"><span><?= $i === $accentIndex ? '<em>' . e($word) . '</em>' : e($word) ?></span></span> <?php endforeach; ?>
        </h1>
        <p class="hero__text"><?= e(setting('hero_subtitle')) ?></p>
        <div class="btn-row hero__actions">
            <a class="btn btn--gold" href="<?= e(url('collections')) ?>">Explore collections <?php component('icon', ['name' => 'arrow']); ?></a>
            <a class="btn btn--ghost-light" href="<?= e(url('customize')) ?>">Customise a product</a>
        </div>
    </div>
    <a class="hero__scroll" href="#intro"><span>Scroll</span></a>
</section>

<?php component('marquee', ['items' => ['Guest rooms', 'Banqueting', 'Food & beverage', 'Spa & wellness', 'Pool & outdoor', 'Bespoke FF&E', 'Signage', 'Eco-friendly']]); ?>

<section class="section intro" id="intro">
    <div class="container intro__inner">
        <div data-reveal>
            <p class="eyebrow">Welcome to LIVAH</p>
            <p class="intro__statement">We bring sourcing, craftsmanship and project delivery together, so every space your guests touch feels <em>considered</em>.</p>
            <a class="link-arrow" href="<?= e(url('about')) ?>">Discover our story <?php component('icon', ['name' => 'arrow']); ?></a>
        </div>
        <?php component('stats', ['items' => [
            [count($categories), '', 'Product collections'],
            [8, '', 'Project services'],
            [100, '%', 'Customisable'],
        ]]); ?>
    </div>
</section>

<section class="section section--flush-top">
    <div class="container">
        <?php component('section-heading', [
            'eyebrow' => 'Our collections',
            'title'   => 'Everything a property',
            'accent'  => 'needs',
            'text'    => 'Browse by area of your hotel, resort or restaurant. Every product can be adapted to your brand.',
            'link'    => ['All collections', 'collections'],
        ]); ?>
        <?php if ($categories): ?>
            <?php component('category-grid', ['categories' => $categories]); ?>
        <?php else: ?>
            <?php component('empty-state', ['title' => 'Collections coming soon']); ?>
        <?php endif; ?>
    </div>
</section>

<?php if ($featured): ?>
    <section class="section section--tint">
        <div class="container">
            <?php component('section-heading', ['eyebrow' => 'Featured', 'title' => 'Selected', 'accent' => 'pieces', 'link' => ['View collections', 'collections']]); ?>
            <?php component('product-grid', ['products' => $featured]); ?>
        </div>
    </section>
<?php endif; ?>

<section class="section">
    <div class="container split">
        <div class="split__media"><?php component('image-stack', ['images' => $showcase]); ?></div>
        <div class="split__body" data-reveal>
            <p class="eyebrow">Bespoke</p>
            <h2 class="section-heading__title">Can’t find it? <em>We’ll make it.</em></h2>
            <p>Every property has its own character. Share a sketch, a reference photo or simply an idea. We develop custom finishes, sizes, materials and branding with our manufacturing partners, and present samples before production.</p>
            <ul class="tick-list">
                <li>Custom colours, materials and finishes</li>
                <li>Logo engraving, embossing and printing</li>
                <li>Samples and mock-ups before you commit</li>
            </ul>
            <a class="btn btn--primary" href="<?= e(url('customize')) ?>">Start a custom request <?php component('icon', ['name' => 'arrow']); ?></a>
        </div>
    </div>
</section>

<section class="section section--navy section--pattern">
    <div class="container">
        <?php component('section-heading', [
            'eyebrow' => 'What we do',
            'title'   => 'More than',
            'accent'  => 'procurement',
            'text'    => 'End-to-end project support that keeps your opening on time and on budget.',
        ]); ?>
        <?php component('service-list'); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => 'How we work', 'title' => 'From brief to', 'accent' => 'first guest', 'center' => true]); ?>
        <?php component('process-steps'); ?>
    </div>
</section>

<section class="section section--tint">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => 'Who we serve', 'title' => 'Made for', 'accent' => 'hospitality']); ?>
        <?php component('sector-cards'); ?>
    </div>
</section>

<?php component('cta-band', [
    'title'     => 'Planning a new opening or refurbishment?',
    'text'      => 'Tell us about your project and we’ll prepare a tailored proposal.',
    'primary'   => ['Start a conversation', 'contact'],
    'secondary' => ['Browse collections', 'collections'],
]); ?>
