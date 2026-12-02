<?php use App\Support\Content; ?>
<ol class="steps" data-reveal-stagger>
    <?php foreach (Content::STEPS as $i => [$name, $text]): ?>
        <li class="steps__item">
            <span class="steps__num"><?= sprintf('%02d', $i + 1) ?></span>
            <h3 class="steps__title"><?= e($name) ?></h3>
            <p><?= e($text) ?></p>
        </li>
    <?php endforeach; ?>
</ol>
