<?php
/** Props: title, text, primary ([label, path]), secondary (opt: [label, path]). Uses the homepage photo as a backdrop when set. */
$backdrop = setting('cta_image') ?: setting('hero_image');
?>
<section class="cta-band">
    <?php if ($backdrop): ?><img class="cta-band__bg" src="<?= e(upload_url($backdrop)) ?>" alt="" loading="lazy"><?php endif; ?>
    <div class="container cta-band__inner" data-reveal>
        <?php component('ornament', ['light' => true]); ?>
        <h2 class="cta-band__title"><?= rich($title) ?></h2>
        <p><?= e($text) ?></p>
        <div class="btn-row btn-row--center">
            <a class="btn btn--gold" href="<?= e(url($primary[1])) ?>"><?= e($primary[0]) ?></a>
            <?php if (!empty($secondary)): ?><a class="btn btn--ghost-light" href="<?= e(url($secondary[1])) ?>"><?= e($secondary[0]) ?></a><?php endif; ?>
        </div>
    </div>
</section>
