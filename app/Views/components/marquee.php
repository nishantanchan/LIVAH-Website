<?php /** Endless scrolling band of words. Props: items. */ ?>
<div class="marquee" aria-hidden="true">
    <div class="marquee__track">
        <?php for ($copy = 0; $copy < 2; $copy++): ?>
            <ul class="marquee__list">
                <?php foreach ($items as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
            </ul>
        <?php endfor; ?>
    </div>
</div>
