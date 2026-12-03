<?php
/** Email → Messages. Props: campaigns, contactCount, usesSmtp. */
$labels = ['sending' => ['Sending', 'new'], 'paused' => ['Paused', 'in_progress'], 'sent' => ['Sent', 'active'], 'cancelled' => ['Cancelled', 'hidden']];
require __DIR__ . '/_nav.php';
?>
<?php if (!$usesSmtp): ?>
    <div class="notice notice--warn">Emails are not connected to your mailbox yet, so they may land in spam. Add the info@ password under <a href="<?= e(url('admin/email/setup')) ?>">Sending setup</a> first.</div>
<?php endif; ?>

<div class="toolbar">
    <p class="muted">Send a message to the people who have sent you enquiries (<?= (int) $contactCount ?> so far) or to any addresses you add. Everyone gets their own copy with their name filled in, and an unsubscribe link at the bottom.</p>
    <a class="btn btn--primary" href="<?= e(url('admin/email/compose')) ?>"><?php component('icon', ['name' => 'plus']); ?> New message</a>
</div>

<div class="panel">
    <?php if ($campaigns): ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Subject</th><th>Created</th><th>Sent</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                    <?php foreach ($campaigns as $c): [$label, $badge] = $labels[$c['status']] ?? [$c['status'], 'hidden']; ?>
                        <tr>
                            <td><a href="<?= e(url('admin/email/campaigns/' . $c['id'])) ?>"><?= e($c['subject']) ?></a></td>
                            <td><?= e(date('j M Y, g:i a', strtotime($c['created_at']))) ?></td>
                            <td><?= (int) $c['sent_count'] ?> / <?= (int) $c['total'] ?></td>
                            <td><span class="badge badge--<?= e($badge) ?>"><?= e($label) ?></span></td>
                            <td class="table__actions"><a class="btn btn--ghost btn--sm" href="<?= e(url('admin/email/campaigns/' . $c['id'])) ?>">Open</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="panel__empty">No messages sent yet. Click “New message” to write your first one.</p>
    <?php endif; ?>
</div>
