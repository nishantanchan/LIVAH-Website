<?php
/** Customer details shared by every enquiry form. Props: projectTypes, messageLabel (opt), messageRequired (opt). */
?>
<div class="form-grid">
    <?php component('field', ['name' => 'name', 'label' => 'Full name', 'required' => true, 'attrs' => ['autocomplete' => 'name', 'maxlength' => 120]]); ?>
    <?php component('field', ['name' => 'company', 'label' => 'Company / property', 'attrs' => ['autocomplete' => 'organization', 'maxlength' => 150]]); ?>
    <?php component('field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'attrs' => ['autocomplete' => 'email', 'maxlength' => 190]]); ?>
    <?php component('phone-field'); ?>
    <?php component('field', ['name' => 'project_type', 'label' => 'Project type', 'type' => 'select', 'options' => ['' => 'Select…'] + array_combine($projectTypes, $projectTypes)]); ?>
</div>
<?php component('field', [
    'name'     => 'message',
    'label'    => $messageLabel ?? 'Message',
    'type'     => 'textarea',
    'required' => !empty($messageRequired),
    'rows'     => 5,
    'attrs'    => ['maxlength' => 5000] + (!empty($messageRequired) ? ['minlength' => 10] : []),
]); ?>
<div class="field field--consent">
    <label class="checkbox">
        <input type="checkbox" name="marketing_consent" value="1"<?= old('marketing_consent') ? ' checked' : '' ?>>
        <span>Send me occasional news, new products and offers from LIVAH. You can unsubscribe at any time.</span>
    </label>
</div>
<div class="hp" aria-hidden="true">
    <label for="f-website">Leave this field empty</label>
    <input id="f-website" type="text" name="website" tabindex="-1" autocomplete="off">
</div>
<?= csrf_field() ?>
