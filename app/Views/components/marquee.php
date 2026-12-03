<?php
/**
 * Endless scrolling band of links. Props: items: [[label, target], ...].
 * Target: a collection slug, a site path such as "customize", or empty (searches for the label).
 * The list is shown twice for a seamless loop; the copy is hidden from screen readers and the keyboard.
 */
$links = [];
foreach ($items as [$label, $target]) {
    if ($label === '') {
        continue;
    }
    $target = trim($target, " /");
    $href = match (true) {
        $target === ''                                 => url('search', ['q' => $label]),
        str_contains($target, '/'), $target === 'customize', $target === 'about', $target === 'contact', $target === 'collections' => url($target),
        default                                        => url('collections/' . $target),
    };
    $links[] = [$label, $href];
}
if (!$links) {
    return;
}
?>
<nav class="marquee" aria-label="Browse by area">
    <div class="marquee__track">
        <?php for ($copy = 0; $copy < 2; $copy++): ?>
            <ul class="marquee__list"<?= $copy ? ' aria-hidden="true"' : '' ?>>
                <?php foreach ($links as [$label, $href]): ?><li><a href="<?= e($href) ?>"<?= $copy ? ' tabindex="-1"' : '' ?>><?= e($label) ?></a></li><?php endforeach; ?>
            </ul>
        <?php endfor; ?>
    </div>
</nav>
