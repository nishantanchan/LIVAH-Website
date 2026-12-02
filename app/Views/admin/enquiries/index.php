<?php use App\Models\Enquiry; ?>
<nav class="tabs" aria-label="Filter by status">
    <a class="tabs__link<?= $status === null ? ' is-active' : '' ?>" href="<?= e(url('admin/enquiries')) ?>">All</a>
    <?php foreach (Enquiry::STATUSES as $key => $label): ?>
        <a class="tabs__link<?= $status === $key ? ' is-active' : '' ?>" href="<?= e(url('admin/enquiries', ['status' => $key])) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>
<div class="panel">
    <?php if ($list['rows']): ?>
        <?php component('admin-enquiry-table', ['rows' => $list['rows']]); ?>
        <?php component('pagination', ['page' => $list['page'], 'pages' => $list['pages'], 'path' => 'admin/enquiries', 'query' => array_filter(['status' => $status])]); ?>
    <?php else: ?>
        <p class="panel__empty">No enquiries here.</p>
    <?php endif; ?>
</div>
