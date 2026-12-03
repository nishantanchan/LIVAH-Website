<?php /** Props: title, text (opt), action (opt: [label, path]). */ ?>
<div class="empty-state">
    <img src="<?= e(asset('img/swan.webp')) ?>" alt="" width="80" height="68" loading="lazy">
    <h2 class="empty-state__title"><?= e($title) ?></h2>
    <?php if (!empty($text)): ?><p><?= e($text) ?></p><?php endif; ?>
    <?php if (!empty($action)): ?><a class="btn btn--primary" href="<?= e(url($action[1])) ?>"><?= e($action[0]) ?></a><?php endif; ?>
</div>
