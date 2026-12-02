<?php
$textareas = ['contact_address', 'hero_subtitle'];
$types = ['contact_email' => 'email', 'notify_email' => 'email', 'contact_phone' => 'tel', 'instagram_url' => 'url', 'linkedin_url' => 'url'];
$heroImage = $settings['hero_image'] ?? '';
?>
<form class="panel form" action="<?= e(url('admin/settings')) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Website content &amp; contact details</h2></div>
    <div class="form-grid">
        <?php foreach ($fields as $key => $label): ?>
            <?php component('field', [
                'name'  => $key,
                'label' => $label,
                'type'  => in_array($key, $textareas, true) ? 'textarea' : ($types[$key] ?? 'text'),
                'rows'  => 3,
                'value' => $settings[$key] ?? '',
            ]); ?>
        <?php endforeach; ?>
    </div>
    <div class="field-image">
        <?php if ($heroImage): ?><img src="<?= e(upload_url($heroImage)) ?>" alt="" class="thumb thumb--wide"><?php endif; ?>
        <?php component('field', ['name' => 'hero_image', 'label' => 'Homepage hero image', 'type' => 'file', 'hint' => 'A wide landscape photo (at least 1920 px wide), max 5 MB.']); ?>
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
