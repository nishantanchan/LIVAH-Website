<?php
/** Email → New message. Props: template, templates, adminEmail, usesSmtp. */
use App\Models\Enquiry;

$o = fn (string $k, $d = '') => old($k, $d);
$oldTypes = (array) old('types', []);
$oldStatuses = (array) old('statuses', []);
require __DIR__ . '/_nav.php';
?>
<?php if (!$usesSmtp): ?>
    <div class="notice notice--warn">Emails are not connected to your mailbox yet, so they may land in spam. Add the info@ password under <a href="<?= e(url('admin/email/setup')) ?>">Sending setup</a> first.</div>
<?php endif; ?>

<?php if ($templates): ?>
    <form class="toolbar" action="<?= e(url('admin/email/compose')) ?>" method="get" data-auto-submit>
        <label class="mail-template-pick">Start from a template
            <select name="template">
                <option value="">— Blank message —</option>
                <?php foreach ($templates as $t): ?>
                    <option value="<?= (int) $t['id'] ?>"<?= $template && (int) $template['id'] === (int) $t['id'] ? ' selected' : '' ?>><?= e($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <noscript><button class="btn btn--outline" type="submit">Load</button></noscript>
    </form>
<?php endif; ?>

<form class="form" action="<?= e(url('admin/email/campaigns')) ?>" method="post" data-compose>
    <?= csrf_field() ?>

    <section class="panel">
        <div class="panel__head"><h2>1. Who should get it?</h2><strong class="mail-count" data-recipient-count></strong></div>
        <?php if ($err = field_error('audience')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
        <div class="mail-audience" data-audience>
            <fieldset class="mail-audience__group">
                <legend>People who sent an enquiry</legend>
                <label class="checkbox"><input type="radio" name="consent" value="all"<?= $o('consent', 'all') !== 'yes' ? ' checked' : '' ?>> Everyone who has sent an enquiry</label>
                <label class="checkbox"><input type="radio" name="consent" value="yes"<?= $o('consent') === 'yes' ? ' checked' : '' ?>> Only people who ticked “send me news” <span class="muted">(best for offers and marketing)</span></label>
                <label class="checkbox"><input type="checkbox" name="only_extra" value="1"<?= $o('only_extra') ? ' checked' : '' ?>> Nobody from enquiries, only the addresses I add below</label>
            </fieldset>
            <fieldset class="mail-audience__group">
                <legend>Narrow it down <span class="muted">(optional; none ticked = all)</span></legend>
                <div class="mail-audience__row">
                    <?php foreach (Enquiry::TYPES as $key => $label): ?>
                        <label class="checkbox"><input type="checkbox" name="types[]" value="<?= e($key) ?>"<?= in_array($key, $oldTypes, true) ? ' checked' : '' ?>> <?= e($label) ?></label>
                    <?php endforeach; ?>
                </div>
                <div class="mail-audience__row">
                    <?php foreach (Enquiry::STATUSES as $key => $label): ?>
                        <label class="checkbox"><input type="checkbox" name="statuses[]" value="<?= e($key) ?>"<?= in_array($key, $oldStatuses, true) ? ' checked' : '' ?>> <?= e($label) ?></label>
                    <?php endforeach; ?>
                </div>
                <div class="mail-audience__row">
                    <label>Enquired from <input type="date" name="from" value="<?= e((string) $o('from')) ?>"></label>
                    <label>to <input type="date" name="to_date" value="<?= e((string) $o('to_date')) ?>"></label>
                </div>
            </fieldset>
            <div class="field mail-audience__extra">
                <label for="f-extra">Also send to these addresses <span class="muted">(optional)</span></label>
                <textarea id="f-extra" name="extra" rows="3" placeholder="one per line, e.g.&#10;Rahul Mehta &lt;rahul@hotel.com&gt;&#10;sales@resort.com"><?= e((string) $o('extra')) ?></textarea>
            </div>
        </div>
        <p class="muted mail-note">People who have unsubscribed are always left out, and nobody gets the message twice.</p>
    </section>

    <section class="panel">
        <div class="panel__head"><h2>2. Write the message</h2></div>
        <?php
        $ed = [
            'context' => 'campaign', 'kind' => 'campaign', 'subjectName' => 'subject', 'bodyName' => 'body',
            'subject' => $template['subject'] ?? '',
            'body'    => $template['body'] ?? "Dear {{first_name|Sir / Madam}},\n\n\n\nWarm regards,\nThe LIVAH team",
            'adminEmail' => $adminEmail,
        ];
        require __DIR__ . '/_editor.php';
        ?>
    </section>

    <div class="form__actions form__actions--sticky">
        <button class="btn btn--primary" type="submit" data-send-button data-confirm-click="Send this message now?">Send message</button>
        <span class="mail-save-template">
            <input type="text" name="name" maxlength="120" placeholder="Template name" aria-label="Template name">
            <input type="hidden" name="from_compose" value="1">
            <button class="btn btn--ghost" type="submit" formaction="<?= e(url('admin/email/templates')) ?>">Save as template</button>
            <?php if ($err = field_error('name')): ?><span class="field__error"><?= e($err) ?></span><?php endif; ?>
        </span>
    </div>
</form>
