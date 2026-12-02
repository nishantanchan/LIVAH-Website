<?php
/** Props: page, pages, path, query (opt: other query params to keep). */
if ($pages <= 1) {
    return;
}
$query ??= [];
$link = static fn (int $p): string => url($path, array_filter($query + ['page' => $p > 1 ? $p : null]));
?>
<nav class="pagination" aria-label="Pagination">
    <?php if ($page > 1): ?><a href="<?= e($link($page - 1)) ?>" rel="prev">Previous</a><?php endif; ?>
    <span>Page <?= (int) $page ?> of <?= (int) $pages ?></span>
    <?php if ($page < $pages): ?><a href="<?= e($link($page + 1)) ?>" rel="next">Next</a><?php endif; ?>
</nav>
