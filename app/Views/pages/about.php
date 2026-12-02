<?php
component('page-header', [
    'eyebrow' => 'About LIVAH',
    'title'   => 'Everything your hospitality project needs',
    'intro'   => 'LIVAH Hospitality Solutions LLP delivers comprehensive FF&E and OS&E solutions for hotels, resorts, restaurants and hospitality spaces.',
    'crumbs'  => ['About' => null],
]);
?>
<section class="section section--flush-top">
    <div class="container split">
        <div class="split__media">
            <?php component('image-stack', ['images' => $showcase, 'badge' => 'FF&E · OS&E · Project delivery · ']); ?>
        </div>
        <div class="split__body prose" data-reveal>
            <h2 class="section-heading__title">One partner, from concept to <em>completion</em></h2>
            <p>From sourcing and procurement to logistics, installation and project handover, we bring products and services together under one coordinated approach — so owners, operators and designers deal with a single, accountable team.</p>
            <p>We work with a trusted network of manufacturers to supply both ready ranges and fully bespoke pieces, matched to your brand standards, budget and opening date.</p>
            <div class="stat-row">
                <div><strong>FF&amp;E</strong><span>Furniture, fixtures &amp; equipment</span></div>
                <div><strong>OS&amp;E</strong><span>Operating supplies &amp; equipment</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section section--tint">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => 'Who we serve', 'title' => 'Our', 'accent' => 'sectors']); ?>
        <?php component('sector-cards'); ?>
    </div>
</section>

<section class="section section--navy section--pattern">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => 'What we do', 'title' => 'Our', 'accent' => 'services']); ?>
        <?php component('service-list'); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php component('section-heading', ['eyebrow' => 'Our approach', 'title' => 'How we', 'accent' => 'work', 'center' => true]); ?>
        <?php component('process-steps'); ?>
    </div>
</section>

<?php component('cta-band', [
    'title'   => 'Let’s talk about your project',
    'text'    => 'Share your brief and we’ll come back with ideas, samples and a proposal.',
    'primary' => ['Contact us', 'contact'],
]); ?>
