<?php
use App\Models\Category;

$email = setting('contact_email');
$phone = setting('contact_phone');
$address = setting('contact_address');
$whatsapp = setting('whatsapp_number');
$socials = array_filter(['instagram' => setting('instagram_url'), 'linkedin' => setting('linkedin_url')]);
$collections = array_slice(Category::topLevel(), 0, 6);
?>
<footer class="site-footer">
    <img class="site-footer__mark" src="<?= e(asset('img/swan.webp')) ?>" alt="" aria-hidden="true" loading="lazy">
    <div class="site-footer__rule" aria-hidden="true"><?php component('ornament', ['light' => true]); ?></div>

    <div class="container site-footer__main" data-reveal-stagger>
        <div class="site-footer__intro">
            <a class="site-footer__logo" href="<?= e(url('/')) ?>" aria-label="LIVAH Hospitality Solutions, home">
                <img src="<?= e(asset('img/logo.webp')) ?>" alt="LIVAH Hospitality Solutions" width="519" height="607" loading="lazy">
            </a>
            <p class="site-footer__lead"><?= rich(content('footer_lead')) ?></p>
            <a class="btn btn--gold" href="<?= e(url('contact')) ?>"><?= e(content('footer_button')) ?> <?php component('icon', ['name' => 'arrow']); ?></a>
            <?php if ($socials): ?>
                <ul class="social" aria-label="Follow LIVAH">
                    <?php foreach ($socials as $network => $href): ?>
                        <li><a href="<?= e($href) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(ucfirst($network)) ?>"><?php component('icon', ['name' => $network]); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <nav class="site-footer__col" aria-label="Collections">
            <h2 class="site-footer__title">Collections</h2>
            <ul class="site-footer__links">
                <?php foreach ($collections as $cat): ?>
                    <li><a href="<?= e(url('collections/' . $cat['slug'])) ?>"><?= e($cat['name']) ?></a></li>
                <?php endforeach; ?>
                <li><a class="site-footer__all" href="<?= e(url('collections')) ?>">All collections <?php component('icon', ['name' => 'arrow']); ?></a></li>
            </ul>
        </nav>

        <nav class="site-footer__col" aria-label="Company">
            <h2 class="site-footer__title">Company</h2>
            <ul class="site-footer__links">
                <li><a href="<?= e(url('about')) ?>">About us</a></li>
                <li><a href="<?= e(url('customize')) ?>">Bespoke products</a></li>
                <li><a href="<?= e(url('enquiry')) ?>">Your enquiry</a></li>
                <li><a href="<?= e(url('contact')) ?>">Contact</a></li>
            </ul>
        </nav>

        <div class="site-footer__col site-footer__col--contact">
            <h2 class="site-footer__title">Get in touch</h2>
            <ul class="site-footer__contact">
                <?php if ($email): ?><li><?php component('icon', ['name' => 'mail']); ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li><?php endif; ?>
                <?php if ($phone): ?><li><?php component('icon', ['name' => 'phone']); ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a></li><?php endif; ?>
                <?php if ($whatsapp): ?><li><?php component('icon', ['name' => 'whatsapp']); ?><a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a></li><?php endif; ?>
                <?php if ($address): ?><li><?php component('icon', ['name' => 'pin']); ?><span><?= nl2br(e($address)) ?></span></li><?php endif; ?>
                <li><?php component('icon', ['name' => 'edit']); ?><a href="<?= e(url('customize')) ?>">Request a custom product</a></li>
                <li><?php component('icon', ['name' => 'bag']); ?><a href="<?= e(url('enquiry')) ?>">Send an enquiry list</a></li>
            </ul>
        </div>
    </div>

    <div class="container site-footer__bottom">
        <p>&copy; <?= date('Y') ?> <?= e(config('app.name')) ?>. All rights reserved.</p>
        <p class="site-footer__made"><?= e(content('footer_tagline')) ?></p>
        <a class="site-footer__top" href="#main" aria-label="Back to top"><?php component('icon', ['name' => 'arrow']); ?></a>
    </div>
</footer>
