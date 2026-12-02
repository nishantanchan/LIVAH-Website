<?php
/** Props: rows (enquiries). */
use App\Models\Enquiry;
?>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>#</th><th>Received</th><th>Type</th><th>Name</th><th>Company</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr<?= $row['status'] === 'new' ? ' class="is-new"' : '' ?>>
                    <td><a href="<?= e(url('admin/enquiries/' . $row['id'])) ?>"><?= (int) $row['id'] ?></a></td>
                    <td><?= e(format_date($row['created_at'])) ?></td>
                    <td><?= e(Enquiry::TYPES[$row['type']] ?? $row['type']) ?><?= isset($row['item_count']) && $row['item_count'] ? ' (' . (int) $row['item_count'] . ')' : '' ?></td>
                    <td><a href="<?= e(url('admin/enquiries/' . $row['id'])) ?>"><?= e($row['name']) ?></a></td>
                    <td><?= e($row['company']) ?></td>
                    <td><span class="badge badge--<?= e($row['status']) ?>"><?= e(Enquiry::STATUSES[$row['status']] ?? $row['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
