<?php
/** Email → Templates. Props: templates. */
require __DIR__ . '/_nav.php';
?>
<div class="toolbar">
    <p class="muted">Ready-made messages you can reuse, for example a festive greeting, a new-collection announcement or a follow-up. Pick one when writing a new message.</p>
    <a class="btn btn--primary" href="<?= e(url('admin/email/templates/create')) ?>"><?php component('icon', ['name' => 'plus']); ?> New template</a>
</div>
<div class="panel">
    <?php if ($templates): ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Name</th><th>Subject</th><th>Last changed</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                    <?php foreach ($templates as $t): ?>
                        <tr>
                            <td><a href="<?= e(url('admin/email/templates/' . $t['id'] . '/edit')) ?>"><?= e($t['name']) ?></a></td>
                            <td><?= e($t['subject']) ?></td>
                            <td><?= e(date('j M Y', strtotime($t['updated_at']))) ?></td>
                            <td class="table__actions">
                                <a class="btn btn--ghost btn--sm" href="<?= e(url('admin/email/compose', ['template' => $t['id']])) ?>">Use</a>
                                <a class="btn btn--ghost btn--sm" href="<?= e(url('admin/email/templates/' . $t['id'] . '/edit')) ?>">Edit</a>
                                <form class="inline-form" action="<?= e(url('admin/email/templates/' . $t['id'] . '/delete')) ?>" method="post" data-confirm="Delete this template?">
                                    <?= csrf_field() ?><button class="btn btn--ghost btn--sm" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="panel__empty">No templates yet.</p>
    <?php endif; ?>
</div>
