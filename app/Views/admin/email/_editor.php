<?php
/**
 * Email editor with placeholder buttons, formatting help, a live preview and "send test".
 * Expects: $ed = [context (notify|autoreply|campaign), kind (enquiry|campaign), subjectName, bodyName, subject, body, adminEmail]
 */
use App\Support\EmailTemplate;

$groups = ['person' => 'Their details', $ed['kind'] => $ed['kind'] === 'enquiry' ? 'This enquiry' : 'Their history', 'common' => 'Your company'];
$subjectId = 'f-' . $ed['subjectName'];
$bodyId = 'f-' . $ed['bodyName'];
$subjectError = field_error($ed['subjectName']);
$bodyError = field_error($ed['bodyName']);
?>
<div class="mail-editor" data-mail-editor data-context="<?= e($ed['context']) ?>">
    <div class="mail-editor__write">
        <div class="field<?= $subjectError ? ' has-error' : '' ?>">
            <label for="<?= e($subjectId) ?>">Subject</label>
            <input id="<?= e($subjectId) ?>" type="text" name="<?= e($ed['subjectName']) ?>" value="<?= e((string) old($ed['subjectName'], $ed['subject'])) ?>" maxlength="250" data-mail-subject>
            <?php if ($subjectError): ?><p class="field__error"><?= e($subjectError) ?></p><?php endif; ?>
        </div>

        <div class="field<?= $bodyError ? ' has-error' : '' ?>">
            <label for="<?= e($bodyId) ?>">Message</label>
            <div class="mail-toolbar" role="toolbar" aria-label="Formatting">
                <button type="button" data-wrap="**" title="Bold"><strong>B</strong></button>
                <button type="button" data-wrap="*" title="Italic"><em>I</em></button>
                <button type="button" data-format="heading" title="Heading">H</button>
                <button type="button" data-format="list" title="Bullet list">• List</button>
                <button type="button" data-format="link" title="Link">Link</button>
                <button type="button" data-format="button" title="Gold button">Button</button>
            </div>
            <textarea id="<?= e($bodyId) ?>" name="<?= e($ed['bodyName']) ?>" rows="14" maxlength="50000" data-mail-body><?= e((string) old($ed['bodyName'], $ed['body'])) ?></textarea>
            <?php if ($bodyError): ?><p class="field__error"><?= e($bodyError) ?></p><?php endif; ?>
            <p class="mail-editor__unknown" data-mail-unknown hidden></p>
        </div>

        <div class="mail-chips">
            <p class="mail-chips__intro">Click to insert a detail that is filled in for each person. Add a fallback after a bar: <code>{{first_name|there}}</code>.</p>
            <?php foreach ($groups as $group => $label): ?>
                <div class="mail-chips__group">
                    <span class="mail-chips__label"><?= e($label) ?></span>
                    <?php foreach (EmailTemplate::PLACEHOLDERS[$group] as $key => $help): ?>
                        <button type="button" class="mail-chip" data-insert="{{<?= e($key) ?>}}" title="<?= e($help) ?>"><?= e($key) ?></button>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <details class="mail-help">
            <summary>How to format the message</summary>
            <ul>
                <li>Leave an empty line to start a new paragraph.</li>
                <li><code>**bold**</code> and <code>*italic*</code></li>
                <li><code>## Heading</code> on its own line</li>
                <li>Lines starting with <code>- </code> become a bullet list</li>
                <li><code>[link text](https://livahhospitality.com)</code></li>
                <li><code>[button: View collections](https://livahhospitality.com/collections)</code> on its own line makes a gold button</li>
                <li>A line or paragraph whose placeholder is empty is left out automatically.</li>
            </ul>
        </details>
    </div>

    <div class="mail-editor__preview">
        <div class="mail-preview__bar">
            <span class="mail-preview__label">Preview</span>
            <span class="mail-preview__subject" data-preview-subject></span>
        </div>
        <iframe class="mail-preview__frame" title="Email preview" sandbox data-preview-frame></iframe>
        <p class="mail-preview__who muted" data-preview-who></p>
        <div class="mail-test">
            <label class="visually-hidden" for="<?= e($bodyId) ?>-test">Send a test to</label>
            <input id="<?= e($bodyId) ?>-test" type="email" value="<?= e($ed['adminEmail']) ?>" placeholder="your@email.com" data-test-to>
            <button class="btn btn--outline btn--sm" type="button" data-test-send>Send test</button>
        </div>
        <p class="mail-test__status" data-test-status role="status"></p>
    </div>
</div>
