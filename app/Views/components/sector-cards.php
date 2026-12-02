<?php use App\Support\Content; ?>
<div class="card-grid" data-reveal-stagger>
    <?php foreach (Content::SECTORS as $i => [$name, $text]): ?>
        <div class="info-card">
            <span class="info-card__num"><?= sprintf('%02d', $i + 1) ?></span>
            <h3 class="info-card__title"><?= e($name) ?></h3>
            <p><?= e($text) ?></p>
        </div>
    <?php endforeach; ?>
</div>
