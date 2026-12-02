<?php use App\Support\Content; ?>
<ol class="service-list" data-reveal-stagger>
    <?php foreach (Content::SERVICES as $i => [$name, $text]): ?>
        <li class="service-list__item">
            <span class="service-list__num"><?= sprintf('%02d', $i + 1) ?></span>
            <h3 class="service-list__title"><?= e($name) ?></h3>
            <p><?= e($text) ?></p>
        </li>
    <?php endforeach; ?>
</ol>
