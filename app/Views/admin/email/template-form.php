<?php
/** Email → template editor. Props: template (or null), adminEmail. */
require __DIR__ . '/_nav.php';
$action = $template ? 'admin/email/templates/' . $template['id'] : 'admin/email/templates';
?>
<p><a class="link" href="<?= e(url('admin/email/templates')) ?>">← All templates</a></p>
<form class="form" action="<?= e(url($action)) ?>" method="post">
    <?= csrf_field() ?>
    <section class="panel">
        <div class="form-grid">
            <?php component('field', ['name' => 'name', 'label' => 'Template name (only you see this)', 'value' => $template['name'] ?? '', 'required' => true, 'attrs' => ['maxlength' => 120]]); ?>
        </div>
        <?php
        $ed = ['context' => 'campaign', 'kind' => 'campaign', 'subjectName' => 'subject', 'bodyName' => 'body',
               'subject' => $template['subject'] ?? '', 'body' => $template['body'] ?? '', 'adminEmail' => $adminEmail];
        require __DIR__ . '/_editor.php';
        ?>
    </section>
    <div class="form__actions form__actions--sticky">
        <button class="btn btn--primary" type="submit">Save template</button>
        <?php if ($template): ?><a class="btn btn--ghost" href="<?= e(url('admin/email/compose', ['template' => $template['id']])) ?>">Use it for a new message</a><?php endif; ?>
    </div>
</form>
