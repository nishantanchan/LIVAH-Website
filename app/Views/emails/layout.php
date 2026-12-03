<?php
/**
 * Branded wrapper for every email. Props: body (HTML), preheader (text), unsubscribe (URL or null).
 * Email apps need inline styles and tables; this file is not used on the website.
 */
$site = (string) config('app.name', 'LIVAH Hospitality Solutions');
$email = setting('contact_email');
$phone = setting('contact_phone');
$address = setting('contact_address');
$footer = 'font:12px/1.6 Arial,Helvetica,sans-serif;color:#8B8F98;';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title><?= e($site) ?></title>
</head>
<body style="margin:0;padding:0;background:#F4F1EA;">
<?php if ($preheader !== ''): ?><div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#F4F1EA;"><?= e($preheader) ?></div><?php endif; ?>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F4F1EA;">
<tr><td align="center" style="padding:28px 12px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;background:#FFFFFF;border:1px solid #E4DDCF;">
        <tr><td align="center" style="background:#1E3250;padding:26px 24px 22px;border-bottom:3px solid #BFA673;">
            <a href="<?= e(absolute_url('/')) ?>" style="text-decoration:none;"><img src="<?= e(absolute_url('assets/img/email-logo.png')) ?>" width="70" alt="LIVAH" style="display:block;border:0;width:70px;height:auto;margin:0 auto;font:600 22px Georgia,serif;letter-spacing:4px;color:#BFA673;"></a>
        </td></tr>
        <tr><td style="padding:34px 34px 18px;">
            <?= $body ?>
        </td></tr>
        <tr><td style="padding:20px 34px 28px;border-top:1px solid #EFE9DC;">
            <p style="margin:0 0 4px;font:600 12px/1.6 Arial,Helvetica,sans-serif;letter-spacing:1px;text-transform:uppercase;color:#1E3250;"><?= e($site) ?></p>
            <p style="margin:0;<?= $footer ?>">
                <?php if ($address !== ''): ?><?= nl2br(e($address), false) ?><br><?php endif; ?>
                <?php if ($email !== ''): ?><a href="mailto:<?= e($email) ?>" style="color:#8A6A2E;text-decoration:none;"><?= e($email) ?></a><?php endif; ?>
                <?php if ($email !== '' && $phone !== ''): ?> &nbsp;·&nbsp; <?php endif; ?>
                <?php if ($phone !== ''): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>" style="color:#8A6A2E;text-decoration:none;"><?= e($phone) ?></a><?php endif; ?>
                <br><a href="<?= e(absolute_url('/')) ?>" style="color:#8A6A2E;text-decoration:none;"><?= e(preg_replace('#^https?://#', '', rtrim(absolute_url('/'), '/'))) ?></a>
            </p>
            <?php if ($unsubscribe): ?>
                <p style="margin:14px 0 0;<?= $footer ?>">You are receiving this because you contacted <?= e($site) ?>. <a href="<?= e($unsubscribe) ?>" style="color:#8B8F98;text-decoration:underline;">Unsubscribe</a></p>
            <?php endif; ?>
        </td></tr>
    </table>
</td></tr>
</table>
</body>
</html>
