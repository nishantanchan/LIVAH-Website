<?php /** Unsubscribe page. Props: email, token, valid, done. */ ?>
<section class="section">
    <div class="container narrow center">
        <?php if (!$valid): ?>
            <h1 class="page-header__title">Link not valid</h1>
            <p class="lead">This unsubscribe link is incomplete or has expired. Please use the link in the email again, or write to <a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a>.</p>
        <?php elseif ($done): ?>
            <div class="thanks__icon"><?php component('icon', ['name' => 'check']); ?></div>
            <h1 class="page-header__title">You are unsubscribed</h1>
            <p class="lead"><strong><?= e($email) ?></strong> will no longer receive news or offers from LIVAH. Replies to your own enquiries are not affected.</p>
        <?php else: ?>
            <h1 class="page-header__title">Unsubscribe</h1>
            <p class="lead">Stop receiving news and offers from LIVAH at <strong><?= e($email) ?></strong>?</p>
            <form action="<?= e(url('unsubscribe')) ?>" method="post" class="btn-row btn-row--center">
                <?= csrf_field() ?>
                <input type="hidden" name="e" value="<?= e($email) ?>">
                <input type="hidden" name="t" value="<?= e($token) ?>">
                <button class="btn btn--primary" type="submit">Yes, unsubscribe me</button>
            </form>
        <?php endif; ?>
        <div class="btn-row btn-row--center">
            <a class="btn btn--ghost" href="<?= e(url('/')) ?>">Back to the website</a>
        </div>
    </div>
</section>
