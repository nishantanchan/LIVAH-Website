<?php
/** Email → one sent message. Props: campaign, progress, recipients, limit, sentToday. */
$labels = ['sending' => 'Sending…', 'paused' => 'Paused', 'sent' => 'Finished', 'cancelled' => 'Cancelled'];
$statusLabels = ['pending' => 'Waiting', 'sending' => 'Sending', 'sent' => 'Sent', 'failed' => 'Failed', 'skipped' => 'Skipped'];
$statusBadges = ['pending' => 'hidden', 'sending' => 'new', 'sent' => 'active', 'failed' => 'danger', 'skipped' => 'hidden'];
$p = $progress;
$pct = $p['total'] ? round(($p['sent'] + $p['failed'] + $p['skipped']) / $p['total'] * 100) : 100;
require __DIR__ . '/_nav.php';
?>
<p><a class="link" href="<?= e(url('admin/email/campaigns')) ?>">← All messages</a></p>

<section class="panel" data-campaign data-batch-url="<?= e(url('admin/email/campaigns/' . $campaign['id'] . '/batch')) ?>" data-status="<?= e($campaign['status']) ?>">
    <?= csrf_field() ?>
    <div class="panel__head">
        <h2><?= e($campaign['subject']) ?></h2>
        <span class="badge badge--<?= $campaign['status'] === 'sent' ? 'active' : 'new' ?>" data-campaign-status><?= e($labels[$campaign['status']] ?? $campaign['status']) ?></span>
    </div>
    <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int) $pct ?>" data-progress>
        <span class="progress__bar" data-progress-bar data-pct="<?= (int) $pct ?>"></span>
    </div>
    <dl class="mail-stats">
        <div><dt>Sent</dt><dd data-count="sent"><?= (int) $p['sent'] ?></dd></div>
        <div><dt>Waiting</dt><dd data-count="pending"><?= (int) ($p['pending'] + $p['sending']) ?></dd></div>
        <div><dt>Failed</dt><dd data-count="failed"><?= (int) $p['failed'] ?></dd></div>
        <div><dt>Skipped</dt><dd data-count="skipped"><?= (int) $p['skipped'] ?></dd></div>
        <div><dt>Total</dt><dd><?= (int) $p['total'] ?></dd></div>
    </dl>
    <p class="mail-note" data-campaign-note>
        <?php if ($campaign['status'] === 'sending'): ?>Keep this page open while it sends. Emails go out a few at a time so your mailbox isn’t flagged as spam.<?php endif; ?>
    </p>
    <p class="muted mail-note">Daily sending limit: <?= (int) $sentToday ?> of <?= (int) $limit ?> emails used in the last 24 hours (change it under Sending setup).</p>

    <div class="btn-row">
        <?php foreach (['pause' => ['Pause', ['sending']], 'resume' => ['Continue sending', ['paused']], 'cancel' => ['Cancel the rest', ['sending', 'paused']], 'retry' => ['Retry failed', ['sent', 'cancelled']]] as $action => [$label, $when]):
            if (!in_array($campaign['status'], $when, true) || ($action === 'retry' && !$p['failed'])) continue; ?>
            <form action="<?= e(url('admin/email/campaigns/' . $campaign['id'] . '/status')) ?>" method="post"<?= $action === 'cancel' ? ' data-confirm="Stop sending to the people who have not received it yet?"' : '' ?>>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="<?= e($action) ?>">
                <button class="btn <?= $action === 'cancel' ? 'btn--danger' : 'btn--outline' ?>" type="submit"><?= e($label) ?></button>
            </form>
        <?php endforeach; ?>
        <?php if ($campaign['status'] !== 'sending'): ?>
            <form action="<?= e(url('admin/email/campaigns/' . $campaign['id'] . '/delete')) ?>" method="post" data-confirm="Remove this message from the list?">
                <?= csrf_field() ?>
                <button class="btn btn--ghost" type="submit">Delete from list</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<section class="panel">
    <div class="panel__head"><h2>Recipients</h2><span class="muted">Refresh the page to update this list</span></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Note</th></tr></thead>
            <tbody>
                <?php foreach ($recipients as $r): $vars = json_decode($r['vars'], true) ?: []; ?>
                    <tr>
                        <td><?= e((string) ($vars['name'] ?? '')) ?></td>
                        <td><?= e($r['email']) ?></td>
                        <td><span class="badge badge--<?= e($statusBadges[$r['status']] ?? 'hidden') ?>"><?= e($statusLabels[$r['status']] ?? $r['status']) ?></span></td>
                        <td class="muted"><?= e($r['error']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<details class="panel">
    <summary><strong>The message as written</strong></summary>
    <pre class="mail-source"><?= e($campaign['body']) ?></pre>
</details>
