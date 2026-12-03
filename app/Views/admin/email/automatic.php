<?php
/** Email → Automatic emails sent for every enquiry. Props: values, adminEmail. */
$v = fn (string $k) => (string) old($k, $values[$k]);
$checked = fn (string $k) => (has_old() ? old($k) : $values[$k] === '1') ? ' checked' : '';
require __DIR__ . '/_nav.php';
?>
<form class="form" action="<?= e(url('admin/email/automatic')) ?>" method="post">
    <?= csrf_field() ?>

    <section class="panel">
        <div class="panel__head"><h2>Alert to you for every new enquiry</h2></div>
        <label class="checkbox mail-switch"><input type="checkbox" name="notify_enabled" value="1"<?= $checked('notify_enabled') ?>> Send me an email when someone sends an enquiry</label>
        <div class="form-grid">
            <?php component('field', ['name' => 'notify_email', 'label' => 'Send the alert to', 'value' => $values['notify_email'], 'hint' => 'One or more addresses, separated by commas. Replying to the alert answers the customer directly.', 'attrs' => ['maxlength' => 500]]); ?>
        </div>
        <?php
        $ed = ['context' => 'notify', 'kind' => 'enquiry', 'subjectName' => 'notify_subject', 'bodyName' => 'notify_body',
               'subject' => $values['notify_subject'], 'body' => $values['notify_body'], 'adminEmail' => $adminEmail];
        require __DIR__ . '/_editor.php';
        ?>
    </section>

    <section class="panel">
        <div class="panel__head"><h2>Thank-you email to the customer</h2></div>
        <label class="checkbox mail-switch"><input type="checkbox" name="autoreply_enabled" value="1"<?= $checked('autoreply_enabled') ?>> Send the customer a thank-you email straight after they enquire</label>
        <?php
        $ed = ['context' => 'autoreply', 'kind' => 'enquiry', 'subjectName' => 'autoreply_subject', 'bodyName' => 'autoreply_body',
               'subject' => $values['autoreply_subject'], 'body' => $values['autoreply_body'], 'adminEmail' => $adminEmail];
        require __DIR__ . '/_editor.php';
        ?>
    </section>

    <div class="form__actions form__actions--sticky">
        <button class="btn btn--primary" type="submit">Save automatic emails</button>
        <span class="muted">Tip: empty a subject or message box and save to go back to the original wording.</span>
    </div>
</form>
