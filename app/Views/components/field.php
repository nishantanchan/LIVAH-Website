<?php
/**
 * A labelled form field with old-input and error handling.
 * Props: name, label, type (text|email|tel|number|password|url|textarea|select|checkbox|file),
 *        value (opt), required (opt), options (select: [value => label]), placeholder, hint,
 *        rows, attrs (opt: extra attributes as [name => value]), multiple (file), accept (file).
 */
$type ??= 'text';
$id = 'f-' . preg_replace('/[^a-z0-9_-]/i', '-', $name);
$inputName = $name . (!empty($multiple) ? '[]' : '');
$error = field_error($name);
$value = in_array($type, ['password', 'file'], true) ? '' : (string) old($name, $value ?? '');
$required = !empty($required);
$extra = '';
foreach (($attrs ?? []) as $attr => $attrValue) {
    $extra .= ' ' . e($attr) . '="' . e($attrValue) . '"';
}
$describedBy = trim((!empty($hint) ? "$id-hint " : '') . ($error ? "$id-error" : ''));
$common = 'id="' . e($id) . '" name="' . e($inputName) . '"'
    . ($required ? ' required' : '')
    . ($error ? ' aria-invalid="true"' : '')
    . ($describedBy ? ' aria-describedby="' . e($describedBy) . '"' : '')
    . $extra;
?>
<div class="field field--<?= e($type) ?><?= $error ? ' has-error' : '' ?>">
    <?php if ($type === 'checkbox'): ?>
        <?php $checked = has_old() ? old($name) !== '' : !empty($value); ?>
        <label class="checkbox">
            <input type="checkbox" value="1" <?= $common ?><?= $checked ? ' checked' : '' ?>>
            <span><?= e($label) ?></span>
        </label>
    <?php else: ?>
        <label class="field__label" for="<?= e($id) ?>"><?= e($label) ?><?= $required ? ' <span class="field__req" aria-hidden="true">*</span>' : '' ?></label>
        <?php if ($type === 'textarea'): ?>
            <textarea <?= $common ?> rows="<?= (int) ($rows ?? 5) ?>"<?= !empty($placeholder) ? ' placeholder="' . e($placeholder) . '"' : '' ?>><?= e($value) ?></textarea>
        <?php elseif ($type === 'select'): ?>
            <select <?= $common ?>>
                <?php foreach ($options as $optValue => $optLabel): ?>
                    <option value="<?= e($optValue) ?>"<?= (string) $optValue === $value ? ' selected' : '' ?>><?= e($optLabel) ?></option>
                <?php endforeach; ?>
            </select>
        <?php elseif ($type === 'file'): ?>
            <input type="file" <?= $common ?> accept="<?= e($accept ?? 'image/jpeg,image/png,image/webp') ?>"<?= !empty($multiple) ? ' multiple' : '' ?>>
        <?php else: ?>
            <input type="<?= e($type) ?>" <?= $common ?> value="<?= e($value) ?>"<?= !empty($placeholder) ? ' placeholder="' . e($placeholder) . '"' : '' ?>>
        <?php endif; ?>
    <?php endif; ?>
    <?php if (!empty($hint)): ?><p class="field__hint" id="<?= e($id) ?>-hint"><?= e($hint) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="field__error" id="<?= e($id) ?>-error"><?= e($error) ?></p><?php endif; ?>
</div>
