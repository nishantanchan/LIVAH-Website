<?php
use App\Models\Category;

$email = setting('contact_email');
$phone = setting('contact_phone');
$address = setting('contact_address');
$socials = array_filter(['instagram' => setting('instagram_url'), 'linkedin' => setting('linkedin_url')]);
?>
<footer class="site-footer">
    <div class="container site-footer__signature">
        <img src="<?= e(asset('img/logo.webp')) ?>" alt="LIVAH Hospitality Solutions" width="519" height="607" loading="lazy">
        <?php component('ornament', ['light' => true]); ?>
        <p>Sourcing, customising and delivering <em>FF&amp;E</em> and <em>OS&amp;E</em> for hotels, resorts and restaurants.</p>
    </div>
    <div class="container site-footer__grid<?= $socials ? '' : ' site-footer__grid--3' ?>">
        <?php if ($socials): ?>
            <div class="site-footer__brand">
                <h2 class="site-footer__title">Follow</h2>
                <ul class="social">
                    <?php foreach ($socials as $network => $href): ?>
                        <li><a href="<?= e($href) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(ucfirst($network)) ?>"><?php component('icon', ['name' => $network]); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div>
            <h2 class="site-footer__title">Collections</h2>
            <ul class="site-footer__links">
                <?php foreach (array_slice(Category::topLevel(), 0, 6) as $cat): ?>
                    <li><a href="<?= e(url('collections/' . $cat['slug'])) ?>"><?= e($cat['name']) ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?= e(url('collections')) ?>">View all</a></li>
            </ul>
        </div>

        <div>
            <h2 class="site-footer__title">Company</h2>
            <ul class="site-footer__links">
                <li><a href="<?= e(url('about')) ?>">About us</a></li>
                <li><a href="<?= e(url('customize')) ?>">Bespoke products</a></li>
                <li><a href="<?= e(url('enquiry')) ?>">Your enquiry</a></li>
                <li><a href="<?= e(url('contact')) ?>">Contact</a></li>
            </ul>
        </div>

        <div>
            <h2 class="site-footer__title">Get in touch</h2>
            <ul class="site-footer__contact">
                <?php if ($email): ?><li><?php component('icon', ['name' => 'mail']); ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li><?php endif; ?>
                <?php if ($phone): ?><li><?php component('icon', ['name' => 'phone']); ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a></li><?php endif; ?>
                <?php if ($address): ?><li><?php component('icon', ['name' => 'pin']); ?><span><?= e($address) ?></span></li><?php endif; ?>
                <li><a class="link-arrow" href="<?= e(url('contact')) ?>">Send us a message <?php component('icon', ['name' => 'arrow']); ?></a></li>
            </ul>
        </div>
    </div>
    <div class="container site-footer__bottom">
        <p>&copy; <?= date('Y') ?> <?= e(config('app.name')) ?>. All rights reserved.</p>
    </div>
</footer>
