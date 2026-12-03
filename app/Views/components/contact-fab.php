<?php
/**
 * Floating contact button (bottom-right on every public page) with a small welcome card,
 * plus a "back to top" button that appears after scrolling. Behaviour lives in site.js.
 */
$email = setting('contact_email');
$phone = setting('contact_phone');
$whatsapp = setting('whatsapp_number');
?>
<div class="contact-fab" data-contact-fab>
    <section class="contact-fab__card" id="contact-fab-card" aria-labelledby="contact-fab-title" hidden data-lenis-prevent>
        <button class="contact-fab__close" type="button" aria-label="Close" data-contact-fab-close><?php component('icon', ['name' => 'close']); ?></button>
        <p class="contact-fab__title" id="contact-fab-title"><?= rich(content('fab_title')) ?></p>
        <p class="contact-fab__text"><?= e(content('fab_text')) ?></p>
        <a class="btn btn--primary btn--block" href="<?= e(url('contact')) ?>"><?= e(content('fab_button')) ?> <?php component('icon', ['name' => 'arrow']); ?></a>
        <?php if ($whatsapp || $phone || $email): ?>
            <ul class="contact-fab__links">
                <?php if ($whatsapp): ?><li><a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer"><?php component('icon', ['name' => 'whatsapp']); ?>WhatsApp</a></li><?php endif; ?>
                <?php if ($phone): ?><li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?php component('icon', ['name' => 'phone']); ?>Call</a></li><?php endif; ?>
                <?php if ($email): ?><li><a href="mailto:<?= e($email) ?>"><?php component('icon', ['name' => 'mail']); ?>Email</a></li><?php endif; ?>
            </ul>
        <?php endif; ?>
    </section>
    <button class="contact-fab__toggle" type="button" aria-expanded="false" aria-controls="contact-fab-card" aria-label="Contact us" data-contact-fab-toggle>
        <?php component('icon', ['name' => 'chat', 'class' => 'contact-fab__open']); ?>
        <?php component('icon', ['name' => 'close', 'class' => 'contact-fab__shut']); ?>
    </button>
    <a class="contact-fab__top" href="#main" aria-label="Back to top" data-back-to-top>
        <?php component('icon', ['name' => 'up']); ?>
        <span>Top</span>
    </a>
</div>
