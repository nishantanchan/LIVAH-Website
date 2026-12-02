<?php
$email = setting('contact_email');
$phone = setting('contact_phone');
$whatsapp = setting('whatsapp_number');
$address = setting('contact_address');

component('page-header', [
    'eyebrow' => 'Contact',
    'title'   => 'Start a conversation',
    'intro'   => 'Tell us about your property and project. We’ll get back to you within one business day.',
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
            <div class="contact__item"><?php component('icon', ['name' => 'edit']); ?><div><h2>Need something custom?</h2><a href="<?= e(url('customize')) ?>">Use our customisation form</a></div></div>
        </aside>

        <form class="card" action="<?= e(url('contact')) ?>" method="post">
            <?php component('enquiry-fields', ['projectTypes' => $projectTypes, 'messageLabel' => 'How can we help?', 'messageRequired' => true]); ?>
            <button class="btn btn--primary btn--block" type="submit">Send message</button>
        </form>
    </div>
</section>
