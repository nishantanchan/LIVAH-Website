<?php
/** Email → Contacts. Props: filter, contacts. */
require __DIR__ . '/_nav.php';
?>
<div class="toolbar">
    <form class="filters" action="<?= e(url('admin/email/contacts')) ?>" method="get">
        <label class="visually-hidden" for="c-q">Search</label>
        <input id="c-q" type="search" name="q" value="<?= e($filter['q']) ?>" placeholder="Search name, email or company">
        <label class="visually-hidden" for="c-consent">Show</label>
        <select id="c-consent" name="consent">
            <option value="all">Everyone</option>
            <option value="yes"<?= $filter['consent'] === 'yes' ? ' selected' : '' ?>>Ticked “send me news”</option>
        </select>
        <button class="btn btn--outline" type="submit">Filter</button>
    </form>
    <a class="btn btn--outline" href="<?= e(url('admin/email/contacts/export')) ?>">Download as Excel (CSV)</a>
</div>
<p class="muted">Everyone who has sent an enquiry, one line per email address with their latest details. <?= count($contacts) ?> shown.</p>

<div class="panel">
    <?php if ($contacts): ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Company</th><th>Enquiries</th><th>Last enquiry</th><th>News</th><th>Messages</th></tr></thead>
                <tbody>
                    <?php foreach ($contacts as $c): ?>
                        <tr>
                            <td><?= e($c['name']) ?></td>
                            <td><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a></td>
                            <td><?= e($c['company']) ?></td>
                            <td><?= (int) $c['enquiry_count'] ?></td>
                            <td><?= e(date('j M Y', strtotime($c['last_at']))) ?></td>
                            <td><?= $c['consent'] ? '<span class="badge badge--active">Yes</span>' : '<span class="muted">—</span>' ?></td>
                            <td>
                                <form action="<?= e(url('admin/email/contacts/subscription')) ?>" method="post" class="inline-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="email" value="<?= e($c['email']) ?>">
                                    <?php if ($c['unsubscribed']): ?>
                                        <span class="badge badge--hidden">Unsubscribed</span>
                                        <button class="btn btn--ghost btn--sm" type="submit" name="action" value="resubscribe">Allow again</button>
                                    <?php else: ?>
                                        <button class="btn btn--ghost btn--sm" type="submit" name="action" value="unsubscribe">Stop messages</button>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="panel__empty">Nobody here yet. People appear as soon as they send an enquiry.</p>
    <?php endif; ?>
</div>
