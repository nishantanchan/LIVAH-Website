<?php
$email = setting('contact_email');
$phone = setting('contact_phone');
$whatsapp = setting('whatsapp_number');
$address = setting('contact_address');

component('page-header', [
    'eyebrow' => content('contact_eyebrow'),
    'title'   => content('contact_title'),
    'intro'   => content('contact_intro'),
    'crumbs'  => ['Contact' => null],
]);
?>
<section class="section section--flush-top">
    <div class="container contact">
        <aside class="contact__info">
            <?php if ($email): ?>
                <div class="contact__item"><?php component('icon', ['name' => 'mail']); ?><div><h2>Email</h2><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></div></div>
            <?php endif; ?>
            <?php if ($phone): ?>
                <div class="contact__item"><?php component('icon', ['name' => 'phone']); ?><div><h2>Phone</h2><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a></div></div>
            <?php endif; ?>
            <?php if ($whatsapp): ?>
                <div class="contact__item"><?php component('icon', ['name' => 'whatsapp']); ?><div><h2>WhatsApp</h2><a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer">Chat with us</a></div></div>
            <?php endif; ?>
            <?php if ($address): ?>
                <div class="contact__item"><?php component('icon', ['name' => 'pin']); ?><div><h2>Office</h2><p><?= e($address) ?></p></div></div>
            <?php endif; ?>
            <div class="contact__item"><?php component('icon', ['name' => 'edit']); ?><div><h2><?= e(content('contact_custom_title')) ?></h2><a href="<?= e(url('customize')) ?>"><?= e(content('contact_custom_link')) ?></a></div></div>
        </aside>

        <form class="card" action="<?= e(url('contact')) ?>" method="post">
            <?php component('enquiry-fields', ['projectTypes' => $projectTypes, 'messageLabel' => content('contact_message_label'), 'messageRequired' => true]); ?>
            <button class="btn btn--primary btn--block" type="submit"><?= e(content('contact_button')) ?></button>
        </form>
    </div>
</section>
