<?php
/** Notification email to the LIVAH team. Props: id, enquiry, items. Inline styles are required for email clients. */
use App\Models\Enquiry;

$rows = [
    'Name'         => $enquiry['name'],
    'Company'      => $enquiry['company'],
    'Email'        => $enquiry['email'],
    'Phone'        => $enquiry['phone'],
    'Project type' => $enquiry['project_type'],
];
$td = 'padding:8px 12px;border-bottom:1px solid #E4DDCF;font:14px Arial,sans-serif;color:#1C2430;';
?>
<!doctype html>
<html lang="en">
<body style="margin:0;background:#F8F5EE;padding:24px;">
<table role="presentation" width="100%" style="max-width:640px;margin:0 auto;background:#ffffff;border:1px solid #E4DDCF;border-collapse:collapse;">
    <tr><td style="background:#1E3250;padding:20px 24px;font:600 18px Georgia,serif;color:#F8F5EE;letter-spacing:2px;">LIVAH</td></tr>
    <tr><td style="padding:24px;">
        <p style="margin:0 0 4px;font:12px Arial,sans-serif;letter-spacing:1px;text-transform:uppercase;color:#9C8350;"><?= e(Enquiry::TYPES[$enquiry['type']]) ?> #<?= (int) $id ?></p>
        <h1 style="margin:0 0 16px;font:500 22px Georgia,serif;color:#1E3250;">New website enquiry</h1>
        <p style="margin:0 0 16px;font:14px Arial,sans-serif;color:#5F6673;">Reply to this email to respond directly to the customer.</p>

        <table role="presentation" width="100%" style="border-collapse:collapse;margin-bottom:20px;">
            <?php foreach ($rows as $label => $value): if ((string) $value === '') continue; ?>
                <tr><td style="<?= $td ?>width:130px;color:#5F6673;"><?= e($label) ?></td><td style="<?= $td ?>"><?= e($value) ?></td></tr>
            <?php endforeach; ?>
        </table>

        <?php if ($items): ?>
            <h2 style="margin:0 0 8px;font:600 15px Arial,sans-serif;color:#1E3250;">Products</h2>
            <table role="presentation" width="100%" style="border-collapse:collapse;margin-bottom:20px;">
                <tr><th align="left" style="<?= $td ?>background:#F1ECE1;">Product</th><th align="left" style="<?= $td ?>background:#F1ECE1;">Ref.</th><th align="right" style="<?= $td ?>background:#F1ECE1;">Qty</th></tr>
                <?php foreach ($items as $item): ?>
                    <tr><td style="<?= $td ?>"><?= e($item['product_name']) ?></td><td style="<?= $td ?>"><?= e($item['sku'] ?? '') ?></td><td align="right" style="<?= $td ?>"><?= (int) $item['quantity'] ?></td></tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <?php if (trim((string) $enquiry['message']) !== ''): ?>
            <h2 style="margin:0 0 8px;font:600 15px Arial,sans-serif;color:#1E3250;">Message</h2>
            <div style="font:14px/1.6 Arial,sans-serif;color:#1C2430;"><?= nl2br(e($enquiry['message'])) ?></div>
        <?php endif; ?>

        <p style="margin:24px 0 0;"><a href="<?= e(absolute_url('admin/enquiries/' . (int) $id)) ?>" style="display:inline-block;background:#BFA673;color:#1E3250;padding:10px 18px;text-decoration:none;font:600 14px Arial,sans-serif;">Open in admin</a></p>
    </td></tr>
</table>
</body>
</html>
