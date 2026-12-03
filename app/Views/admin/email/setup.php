<?php
/** Email → Sending setup. Props: values, hasPassword, sentToday, log, adminEmail. */
require __DIR__ . '/_nav.php';
?>
<?php if (!$hasPassword): ?>
    <div class="notice notice--warn">
        <strong>Not connected yet.</strong> Enter the password of the <?= e($values['mail_from_email']) ?> mailbox below so emails are sent properly from your own mailbox and don’t land in spam.
    </div>
<?php elseif ($smtpStatus === 'ok'): ?>
    <div class="notice notice--ok">
        <strong>Connected.</strong> Emails are sent from <?= e($values['mail_from_email']) ?> through <?= e($values['smtp_host']) ?><?= $checkedAt ? ' (last checked ' . e(date('j M, g:i a', strtotime($checkedAt))) . ')' : '' ?>.
    </div>
<?php elseif ($smtpStatus !== ''): ?>
    <div class="notice notice--error">
        <strong>Not working: emails are not being sent.</strong> <?= e(App\Controllers\Admin\EmailController::explainSmtp($smtpStatus)) ?>
    </div>
<?php else: ?>
    <div class="notice notice--warn">
        <strong>Password saved but not checked yet.</strong> Click Save again (you don’t need to retype the password) to check it with the mail server.
    </div>
<?php endif; ?>

<form class="panel form" action="<?= e(url('admin/email/setup')) ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Your mailbox</h2></div>
    <div class="form-grid">
        <?php component('field', ['name' => 'mail_from_name', 'label' => 'Sender name (what people see)', 'value' => $values['mail_from_name'], 'required' => true, 'attrs' => ['maxlength' => 120]]); ?>
        <?php component('field', ['name' => 'mail_from_email', 'label' => 'Send from', 'type' => 'email', 'value' => $values['mail_from_email'], 'required' => true, 'hint' => 'Your Hostinger mailbox, e.g. info@livahhospitality.com. The website logs in to this mailbox to send.']); ?>
        <?php component('field', ['name' => 'smtp_password', 'label' => 'Mailbox password', 'type' => 'password',
            'hint' => $hasPassword ? 'Saved (hidden for safety). Leave empty to keep it, or type a new one to change it.' : 'The password you use to log in to this mailbox (Hostinger webmail). It is stored encrypted.',
            'attrs' => ['autocomplete' => 'new-password', 'maxlength' => 200, 'placeholder' => $hasPassword ? '•••••••• (saved)' : '']]); ?>
        <?php component('field', ['name' => 'mail_daily_limit', 'label' => 'Most emails to send per day', 'type' => 'number', 'value' => $values['mail_daily_limit'], 'hint' => 'Keeps you within your Hostinger email plan’s sending limit.', 'attrs' => ['min' => 1, 'max' => 100000]]); ?>
    </div>
    <label class="checkbox mail-show-pass"><input type="checkbox" data-show-password="f-smtp_password"> Show the password while typing</label>
    <?php if ($hasPassword): ?><?php component('field', ['name' => 'smtp_forget', 'label' => 'Remove the saved password', 'type' => 'checkbox']); ?><?php endif; ?>

    <details class="mail-advanced">
        <summary>Advanced server settings (already filled in for Hostinger)</summary>
        <div class="form-grid">
            <?php component('field', ['name' => 'smtp_host', 'label' => 'Outgoing server (SMTP)', 'value' => $values['smtp_host']]); ?>
            <?php component('field', ['name' => 'smtp_port', 'label' => 'Port', 'value' => $values['smtp_port']]); ?>
            <?php component('field', ['name' => 'smtp_secure', 'label' => 'Security', 'type' => 'select', 'value' => $values['smtp_secure'], 'options' => ['ssl' => 'SSL (port 465)', 'tls' => 'STARTTLS (port 587)', 'none' => 'None']]); ?>
        </div>
    </details>
    <div class="form__actions"><button class="btn btn--primary" type="submit">Save</button></div>
</form>

<form class="panel form" action="<?= e(url('admin/email/setup/test')) ?>" method="post">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Send a test email</h2></div>
    <div class="filters">
        <label class="visually-hidden" for="f-test_to">Send a test to</label>
        <input id="f-test_to" type="email" name="test_to" value="<?= e($adminEmail) ?>" required placeholder="your@email.com">
        <button class="btn btn--outline" type="submit">Send test</button>
    </div>
</form>

<section class="panel">
    <div class="panel__head"><h2>Recent emails</h2><span class="muted"><?= (int) $sentToday ?> sent in the last 24 hours</span></div>
    <?php if ($log): ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>When</th><th>Type</th><th>To</th><th>Subject</th><th>Result</th></tr></thead>
                <tbody>
                    <?php $kinds = ['alert' => 'Enquiry alert', 'autoreply' => 'Thank-you', 'campaign' => 'Message', 'test' => 'Test'];
                    foreach ($log as $row): ?>
                        <tr>
                            <td><?= e(date('j M, g:i a', strtotime($row['created_at']))) ?></td>
                            <td><?= e($kinds[$row['kind']] ?? $row['kind']) ?></td>
                            <td><?= e($row['to_email']) ?></td>
                            <td><?= e($row['subject']) ?></td>
                            <td><?= $row['ok'] ? '<span class="badge badge--active">Sent</span>' : '<span class="badge badge--danger" title="' . e($row['error']) . '">Failed</span> <span class="muted">' . e($row['error']) . '</span>' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="panel__empty">No emails sent yet.</p>
    <?php endif; ?>
</section>
