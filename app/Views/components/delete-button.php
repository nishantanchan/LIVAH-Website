<?php /** POST delete form with confirmation. Props: action (path), confirm (message), label (opt), small (opt). */ ?>
<form action="<?= e(url($action)) ?>" method="post" class="inline-form" data-confirm="<?= e($confirm) ?>">
    <?= csrf_field() ?>
    <button class="btn btn--danger<?= !empty($small) ? ' btn--sm' : '' ?>" type="submit"><?php component('icon', ['name' => 'trash']); ?> <?= e($label ?? 'Delete') ?></button>
</form>
