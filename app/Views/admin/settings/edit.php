<?php
$textareas = ['contact_address'];
$types = ['contact_email' => 'email', 'notify_email' => 'email', 'contact_phone' => 'tel', 'instagram_url' => 'url', 'linkedin_url' => 'url'];
?>
<form class="panel form" action="<?= e(url('admin/settings')) ?>" method="post">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Contact details</h2></div>
    <p class="muted">Shown in the footer, on the Contact page and in the floating contact button. Leave a field empty to hide it. Page texts and photos are edited under <a href="<?= e(url('admin/content')) ?>">Website content</a>; who receives the enquiry emails is set under <a href="<?= e(url('admin/email/automatic')) ?>">Email → Automatic emails</a>.</p>
    <div class="form-grid">
        <?php foreach ($fields as $key => $label): ?>
            <?php component('field', [
                'name'  => $key,
                'label' => $label,
                'type'  => in_array($key, $textareas, true) ? 'textarea' : ($types[$key] ?? 'text'),
                'rows'  => 3,
                'value' => ($settings[$key] ?? '') ?: (App\Models\Setting::DEFAULTS[$key] ?? ''),
            ]); ?>
        <?php endforeach; ?>
    </div>
    <div class="form__actions"><button class="btn btn--primary" type="submit">Save settings</button></div>
</form>

<form class="panel form" action="<?= e(url('admin/settings/password')) ?>" method="post">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Change password</h2></div>
    <div class="form-grid">
        <?php component('field', ['name' => 'current_password', 'label' => 'Current password', 'type' => 'password', 'required' => true, 'attrs' => ['autocomplete' => 'current-password']]); ?>
        <?php component('field', ['name' => 'password', 'label' => 'New password', 'type' => 'password', 'required' => true, 'hint' => 'At least 10 characters.', 'attrs' => ['autocomplete' => 'new-password', 'minlength' => 10]]); ?>
        <?php component('field', ['name' => 'password_confirmation', 'label' => 'Confirm new password', 'type' => 'password', 'required' => true, 'attrs' => ['autocomplete' => 'new-password']]); ?>
    </div>
    <div class="form__actions"><button class="btn btn--outline" type="submit">Change password</button></div>
</form>
