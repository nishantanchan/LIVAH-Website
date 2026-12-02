<?php
use App\Models\Enquiry;

$details = [
    'Type'         => Enquiry::TYPES[$enquiry['type']] ?? $enquiry['type'],
    'Received'     => format_date($enquiry['created_at']),
    'Name'         => $enquiry['name'],
    'Company'      => $enquiry['company'],
    'Phone'        => $enquiry['phone'],
    'Project type' => $enquiry['project_type'],
];
$replySubject = 'Re: Your LIVAH enquiry #' . $enquiry['id'];
?>
<p class="toolbar"><a class="link" href="<?= e(url('admin/enquiries')) ?>">← All enquiries</a></p>

<div class="detail-grid">
    <section class="panel">
        <div class="panel__head"><h2><?= e($enquiry['name']) ?></h2><span class="badge badge--<?= e($enquiry['status']) ?>"><?= e(Enquiry::STATUSES[$enquiry['status']]) ?></span></div>
        <dl class="details">
            <div><dt>Email</dt><dd><a href="mailto:<?= e($enquiry['email']) ?>"><?= e($enquiry['email']) ?></a></dd></div>
            <?php foreach ($details as $label => $value): if ((string) $value === '') continue; ?>
                <div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
            <?php endforeach; ?>
        </dl>

        <?php if ($items): ?>
            <h3 class="panel__subtitle">Products</h3>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Product</th><th>Ref.</th><th class="num">Qty</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php if ($item['product_id']): ?><a href="<?= e(url('admin/products/' . $item['product_id'] . '/edit')) ?>"><?= e($item['product_name']) ?></a><?php else: ?><?= e($item['product_name']) ?><?php endif; ?></td>
                                <td><?= e($item['sku']) ?></td>
                                <td class="num"><?= (int) $item['quantity'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if (trim((string) $enquiry['message']) !== ''): ?>
            <h3 class="panel__subtitle">Message</h3>
            <div class="prose"><?= paragraphs($enquiry['message']) ?></div>
        <?php endif; ?>
    </section>

    <aside class="panel stack">
        <a class="btn btn--primary btn--block" href="mailto:<?= e($enquiry['email']) ?>?subject=<?= e(rawurlencode($replySubject)) ?>"><?php component('icon', ['name' => 'mail']); ?> Reply in Outlook</a>
        <form action="<?= e(url('admin/enquiries/' . $enquiry['id'] . '/status')) ?>" method="post" class="stack">
            <?= csrf_field() ?>
            <?php component('field', ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => Enquiry::STATUSES, 'value' => $enquiry['status']]); ?>
            <button class="btn btn--outline btn--block" type="submit">Update status</button>
        </form>
        <?php component('delete-button', ['action' => 'admin/enquiries/' . $enquiry['id'] . '/delete', 'confirm' => 'Delete this enquiry permanently?', 'label' => 'Delete enquiry']); ?>
    </aside>
</div>
