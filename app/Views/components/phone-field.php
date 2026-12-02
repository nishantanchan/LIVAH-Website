<?php
/**
 * Phone number with an international country-code picker.
 * Without JavaScript it is a normal dropdown; site.js turns it into a searchable list.
 * Posts phone_country (ISO code) and phone (the number without the country code).
 */
use App\Support\Countries;

$error = field_error('phone');
$selected = (string) old('phone_country', Countries::DEFAULT);
if (!isset(Countries::LIST[$selected])) {
    $selected = Countries::DEFAULT;
}
?>
<div class="field field--phone<?= $error ? ' has-error' : '' ?>">
    <label class="field__label" for="f-phone">Phone</label>
    <div class="phone-input">
        <label class="visually-hidden" for="f-phone-country">Country code</label>
        <select id="f-phone-country" name="phone_country" class="phone-input__country" data-country-select autocomplete="tel-country-code">
            <?php foreach (Countries::LIST as $iso => [$name, $code]): ?>
                <option value="<?= e($iso) ?>" data-flag="<?= e(Countries::flag($iso)) ?>" data-name="<?= e($name) ?>" data-code="+<?= e($code) ?>"<?= $iso === $selected ? ' selected' : '' ?>><?= e(Countries::flag($iso) . ' ' . $name . ' (+' . $code . ')') ?></option>
            <?php endforeach; ?>
        </select>
        <input id="f-phone" type="tel" name="phone" value="<?= e((string) old('phone')) ?>" maxlength="19" autocomplete="tel-national" inputmode="tel" placeholder="98765 43210"<?= $error ? ' aria-invalid="true" aria-describedby="f-phone-error"' : '' ?>>
    </div>
    <?php if ($error): ?><p class="field__error" id="f-phone-error"><?= e($error) ?></p><?php endif; ?>
</div>
