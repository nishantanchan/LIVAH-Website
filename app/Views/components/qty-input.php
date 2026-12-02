<?php /** Quantity stepper. Props: name, value, min (opt), id (opt), label (opt). */
$min = max(1, (int) ($min ?? 1));
$id ??= 'qty-' . preg_replace('/[^a-z0-9]/i', '-', $name);
?>
<div class="qty" data-qty>
    <label class="visually-hidden" for="<?= e($id) ?>"><?= e($label ?? 'Quantity') ?></label>
    <button type="button" class="qty__btn" data-qty-step="-1" aria-label="Decrease quantity"><?php component('icon', ['name' => 'minus']); ?></button>
    <input class="qty__input" id="<?= e($id) ?>" type="number" name="<?= e($name) ?>" value="<?= (int) $value ?>" min="<?= $min ?>" max="<?= \App\Services\EnquiryBasket::MAX_QTY ?>" step="1" inputmode="numeric" required>
    <button type="button" class="qty__btn" data-qty-step="1" aria-label="Increase quantity"><?php component('icon', ['name' => 'plus']); ?></button>
</div>
