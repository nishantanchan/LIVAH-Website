<?php /** Animated counters. Props: items: [[number, suffix, label], ...]. */ ?>
<dl class="stats" data-reveal>
    <?php foreach ($items as [$number, $suffix, $label]): ?>
        <div class="stats__item">
            <dt class="stats__value"><span data-count="<?= (int) $number ?>"><?= (int) $number ?></span><?= e($suffix) ?></dt>
            <dd class="stats__label"><?= e($label) ?></dd>
        </div>
    <?php endforeach; ?>
</dl>
