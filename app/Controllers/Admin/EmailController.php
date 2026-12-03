<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Mailer;
use App\Core\Response;
use App\Core\Session;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Services\EmailService;
use App\Support\EmailSchema;
use App\Support\EmailTemplate;
use App\Support\Secret;

/** Admin → Email: sending setup, automatic emails, templates, contacts, previews and tests. */
final class EmailController extends Controller
{
    private const SUBJECT_MAX = 250;
    private const BODY_MAX = 50000;

    public function __construct()
    {
        EmailSchema::ensure();
    }

    // ----- Sending setup ----------------------------------------------------------------------

    public function setup(): void
    {
        $this->view('admin/email/setup', [
            'title'     => 'Email',
            'tab'       => 'setup',
            'values'    => [
                'mail_from_name'   => Mailer::fromName(),
                'mail_from_email'  => Mailer::fromEmail(),
                'smtp_host'        => Setting::get('smtp_host', Mailer::SMTP_DEFAULTS['smtp_host']),
                'smtp_port'        => Setting::get('smtp_port', Mailer::SMTP_DEFAULTS['smtp_port']),
                'smtp_secure'      => Setting::get('smtp_secure', Mailer::SMTP_DEFAULTS['smtp_secure']),
                'mail_daily_limit' => (string) Mailer::dailyLimit(),
            ],
            'hasPassword' => Mailer::usesSmtp(),
            'smtpStatus'  => Setting::get('smtp_status'),
            'checkedAt'   => Setting::get('smtp_checked_at'),
            'sentToday'   => Mailer::sentToday(),
            'log'         => Database::all('SELECT * FROM email_log ORDER BY id DESC LIMIT 30'),
            'adminEmail'  => Auth::user()['email'] ?? '',
        ], 'admin');
    }

    public function saveSetup(): void
    {
        $errors = [];
        $in = fn (string $k, int $max = 190): string => mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $max);

        $values = [
            'mail_from_name'   => $in('mail_from_name', 120),
            'mail_from_email'  => $in('mail_from_email'),
            'smtp_host'        => $in('smtp_host', 120),
            'smtp_port'        => $in('smtp_port', 5),
            'smtp_secure'      => $in('smtp_secure', 4),
            'mail_daily_limit' => $in('mail_daily_limit', 6),
        ];
        if ($values['mail_from_name'] === '') {
            $errors['mail_from_name'] = 'Please enter the sender name.';
        }
        if (!filter_var($values['mail_from_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['mail_from_email'] = 'Please enter a valid email address.';
        }
        if ($values['smtp_host'] !== '' && !preg_match('/^[a-z0-9.-]+$/i', $values['smtp_host'])) {
            $errors['smtp_host'] = 'Please enter a server name such as smtp.hostinger.com.';
        }
        if (!ctype_digit($values['smtp_port']) || (int) $values['smtp_port'] < 1 || (int) $values['smtp_port'] > 65535) {
            $errors['smtp_port'] = 'Please enter a port number such as 465.';
        }
        if (!in_array($values['smtp_secure'], ['ssl', 'tls', 'none'], true)) {
            $errors['smtp_secure'] = 'Please choose the security type.';
        }
        if (!ctype_digit($values['mail_daily_limit']) || (int) $values['mail_daily_limit'] < 1) {
            $errors['mail_daily_limit'] = 'Please enter a number, for example 500.';
        }
        $password = (string) ($_POST['smtp_password'] ?? '');
        if (mb_strlen($password) > 200) {
            $errors['smtp_password'] = 'That password is too long.';
        }
        if ($errors) {
            Response::withErrors($errors, 'admin/email/setup');
        }

        foreach ($values as $key => $value) {
            Setting::set($key, $value);
        }
        if (!empty($_POST['smtp_forget'])) {
            Setting::set('smtp_pass_enc', '');
            Setting::set('smtp_status', '');
            Session::flash('success', 'Email settings saved and the password removed.');
            Response::redirect('admin/email/setup');
        }
        if ($password !== '') {
            Setting::set('smtp_pass_enc', Secret::encrypt($password)); // stored encrypted, never shown again
        }
        if (!Mailer::usesSmtp()) {
            Session::flash('success', 'Email settings saved. Add the mailbox password to connect.');
            Response::redirect('admin/email/setup');
        }

        // Check the login straight away so a wrong password is noticed now, not when an enquiry arrives.
        $error = Mailer::checkLogin();
        $error === null
            ? Session::flash('success', 'Saved, and the mailbox accepted the password. Emails will now be sent from ' . Mailer::fromEmail() . '.')
            : Session::flash('error', self::explainSmtp($error));
        Response::redirect('admin/email/setup');
    }

    /** Turn a mail server error into advice the owner can act on. */
    public static function explainSmtp(string $error): string
    {
        if (stripos($error, 'authenticate') !== false) {
            return 'The mailbox did not accept this password. Check it by logging in to webmail (mail.hostinger.com) with '
                . Mailer::fromEmail() . ', then type the same password here again. (Make sure your browser did not fill in a different saved password.)';
        }
        if (stripos($error, 'connect') !== false) {
            return 'Could not reach the mail server. Check the advanced server settings (smtp.hostinger.com, port 465, SSL). Details: ' . $error;
        }
        return 'The mail server refused: ' . $error;
    }

    public function testSetup(): void
    {
        $to = trim((string) ($_POST['test_to'] ?? ''));
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Please enter a valid email address for the test.');
            Response::redirect('admin/email/setup');
        }
        $body = "## It works!\n\nThis is a test email from your website. If you are reading it, emails from **{{site_name}}** are being delivered.\n\nSent on {{today}}.";
        $error = EmailService::sendTemplate($to, '', 'Test email from your website', $body, EmailService::commonVars(), [], ['kind' => 'test']);
        $error === null
            ? Session::flash('success', "Test email sent to $to. Check the inbox (and the spam folder).")
            : Session::flash('error', 'The test email could not be sent. ' . self::explainSmtp($error));
        Response::redirect('admin/email/setup');
    }

    // ----- Automatic enquiry emails --------------------------------------------------------------

    public function automatic(): void
    {
        $this->view('admin/email/automatic', [
            'title'  => 'Email',
            'tab'    => 'automatic',
            'values' => [
                'notify_enabled'    => Setting::get('notify_enabled', '1'),
                'notify_email'      => Setting::get('notify_email', Setting::get('contact_email')),
                'notify_subject'    => EmailService::setting('notify_subject'),
                'notify_body'       => EmailService::setting('notify_body'),
                'autoreply_enabled' => Setting::get('autoreply_enabled', '1'),
                'autoreply_subject' => EmailService::setting('autoreply_subject'),
                'autoreply_body'    => EmailService::setting('autoreply_body'),
            ],
            'adminEmail' => Auth::user()['email'] ?? '',
        ], 'admin');
    }

    public function saveAutomatic(): void
    {
        $errors = [];
        $notifyTo = trim((string) ($_POST['notify_email'] ?? ''));
        if ($notifyTo !== '' && !EmailService::addresses($notifyTo)) {
            $errors['notify_email'] = 'Please enter at least one valid email address.';
        }
        foreach (['notify', 'autoreply'] as $kind) {
            $subject = trim((string) ($_POST[$kind . '_subject'] ?? ''));
            $body = trim((string) ($_POST[$kind . '_body'] ?? ''));
            if (mb_strlen($subject) > self::SUBJECT_MAX) {
                $errors[$kind . '_subject'] = 'The subject is too long.';
            }
            if (mb_strlen($body) > self::BODY_MAX) {
                $errors[$kind . '_body'] = 'The message is too long.';
            }
            if ($unknown = EmailTemplate::unknown($subject . $body, 'enquiry')) {
                $errors[$kind . '_body'] = 'These placeholders don’t exist here: {{' . implode('}}, {{', $unknown) . '}}';
            }
        }
        if ($errors) {
            Response::withErrors($errors, 'admin/email/automatic');
        }

        Setting::set('notify_enabled', empty($_POST['notify_enabled']) ? '0' : '1');
        Setting::set('autoreply_enabled', empty($_POST['autoreply_enabled']) ? '0' : '1');
        Setting::set('notify_email', implode(', ', EmailService::addresses($notifyTo)));
        foreach (['notify_subject', 'notify_body', 'autoreply_subject', 'autoreply_body'] as $key) {
            $value = str_replace("\r\n", "\n", trim((string) ($_POST[$key] ?? '')));
            // Saving the original wording (or an empty box) keeps following the built-in default.
            Setting::set($key, $value === EmailService::DEFAULTS[$key] ? '' : $value);
        }

        Session::flash('success', 'Automatic emails saved.');
        Response::redirect('admin/email/automatic');
    }

    // ----- Templates --------------------------------------------------------------------------

    public function templates(): void
    {
        $this->view('admin/email/templates', [
            'title'     => 'Email',
            'tab'       => 'templates',
            'templates' => Database::all('SELECT * FROM email_templates ORDER BY updated_at DESC'),
        ], 'admin');
    }

    public function createTemplate(): void
    {
        $this->templateForm(null);
    }

    public function editTemplate(int $id): void
    {
        $this->templateForm($this->orNotFound(Database::one('SELECT * FROM email_templates WHERE id = ?', [$id])));
    }

    public function storeTemplate(): void
    {
        $this->saveTemplate(null);
    }

    public function updateTemplate(int $id): void
    {
        $this->orNotFound(Database::one('SELECT id FROM email_templates WHERE id = ?', [$id]));
        $this->saveTemplate($id);
    }

    public function deleteTemplate(int $id): void
    {
        Database::run('DELETE FROM email_templates WHERE id = ?', [$id]);
        Session::flash('success', 'Template deleted.');
        Response::redirect('admin/email/templates');
    }

    private function templateForm(?array $template): void
    {
        $this->view('admin/email/template-form', [
            'title'      => 'Email',
            'tab'        => 'templates',
            'template'   => $template,
            'adminEmail' => Auth::user()['email'] ?? '',
        ], 'admin');
    }

    private function saveTemplate(?int $id): void
    {
        $back = !empty($_POST['from_compose']) ? 'admin/email/compose' : ($id ? "admin/email/templates/$id/edit" : 'admin/email/templates/create');
        $row = [
            'name'    => mb_substr(trim((string) ($_POST['name'] ?? '')), 0, 120),
            'subject' => trim((string) ($_POST['subject'] ?? '')),
            'body'    => str_replace("\r\n", "\n", trim((string) ($_POST['body'] ?? ''))),
        ];
        $errors = $this->messageErrors($row['subject'], $row['body']);
        if ($row['name'] === '') {
            $errors['name'] = 'Please give the template a name.';
        }
        if ($errors) {
            Response::withErrors($errors, $back);
        }
        if ($id) {
            Database::update('email_templates', $id, $row);
        } else {
            $id = Database::insert('email_templates', $row);
        }
        Session::flash('success', 'Template saved.');
        Response::redirect(!empty($_POST['from_compose']) ? 'admin/email/compose' : 'admin/email/templates', !empty($_POST['from_compose']) ? ['template' => $id] : []);
    }

    /** Validation shared by templates and campaigns. */
    public function messageErrors(string $subject, string $body): array
    {
        $errors = [];
        if ($subject === '') {
            $errors['subject'] = 'Please write a subject.';
        } elseif (mb_strlen($subject) > self::SUBJECT_MAX) {
            $errors['subject'] = 'The subject is too long.';
        }
        if ($body === '') {
            $errors['body'] = 'Please write the message.';
        } elseif (mb_strlen($body) > self::BODY_MAX) {
            $errors['body'] = 'The message is too long.';
        } elseif ($unknown = EmailTemplate::unknown($subject . $body, 'campaign')) {
            $errors['body'] = 'These placeholders don’t exist: {{' . implode('}}, {{', $unknown) . '}}';
        }
        return $errors;
    }

    // ----- Contacts ---------------------------------------------------------------------------

    public function contacts(): void
    {
        $filter = ['q' => $this->queryString('q'), 'consent' => $this->queryString('consent') === 'yes' ? 'yes' : 'all'];
        $this->view('admin/email/contacts', [
            'title'    => 'Email',
            'tab'      => 'contacts',
            'filter'   => $filter,
            'contacts' => EmailService::contacts($filter, true),
        ], 'admin');
    }

    public function exportContacts(): void
    {
        $rows = EmailService::contacts([], true);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="livah-contacts-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // so Excel reads the accents correctly
        fputcsv($out, ['Name', 'Email', 'Company', 'Phone', 'Project type', 'Enquiries', 'Last enquiry', 'Agreed to news', 'Unsubscribed'], ',', '"', '\\');
        foreach ($rows as $r) {
            $cells = [$r['name'], $r['email'], $r['company'], $r['phone'], $r['project_type'], $r['enquiry_count'], $r['last_at'], $r['consent'] ? 'Yes' : 'No', $r['unsubscribed'] ? 'Yes' : 'No'];
            // A cell starting with = + - @ could run as a formula in Excel
            fputcsv($out, array_map(fn ($c) => preg_match('/^[=+\-@\t\r]/', (string) $c) ? "'" . $c : (string) $c, $cells), ',', '"', '\\');
        }
        fclose($out);
        exit;
    }

    public function subscription(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if (($_POST['action'] ?? '') === 'resubscribe') {
                EmailService::resubscribe($email);
                Session::flash('success', "$email will receive messages again.");
            } else {
                EmailService::unsubscribe($email);
                Session::flash('success', "$email will no longer receive messages.");
            }
        }
        Response::back('admin/email/contacts');
    }

    // ----- Preview & test (used by every email editor) --------------------------------------------

    /** Render a draft for the preview window. Answers with the subject, the recipient count and any unknown placeholders. */
    public function preview(): void
    {
        $context = (string) ($_POST['context'] ?? 'campaign');
        $subject = mb_substr((string) ($_POST['subject'] ?? ''), 0, self::SUBJECT_MAX);
        $body = mb_substr((string) ($_POST['body'] ?? ''), 0, self::BODY_MAX);
        [$vars, $blocks, $kind, $who] = $this->sample($context, $_POST);

        $unsubscribe = $kind === 'campaign' ? EmailService::unsubscribeUrl($vars['email'] ?: 'someone@example.com') : null;
        if ($unsubscribe) {
            $vars['unsubscribe_link'] = $unsubscribe;
        }
        $html = EmailTemplate::layout(EmailTemplate::html($body, $vars, $blocks), '', $unsubscribe);

        $previews = Session::get('email_preview', []);
        $previews = is_array($previews) ? $previews : [];
        $key = preg_replace('/[^a-z]/', '', $context) ?: 'campaign';
        $previews[$key] = $html;
        Session::set('email_preview', $previews);

        $answer = [
            'subject' => EmailTemplate::subject($subject, $vars),
            'frame'   => url('admin/email/preview/frame', ['k' => $key, 'v' => bin2hex(random_bytes(4))]),
            'unknown' => EmailTemplate::unknown($subject . $body, $kind),
            'who'     => $who,
        ];
        if ($context === 'campaign') {
            $answer['count'] = count(EmailService::recipients($this->audience($_POST)));
        }
        Response::json($answer);
    }

    /** The rendered preview, shown inside a sandboxed frame. */
    public function previewFrame(): void
    {
        $previews = Session::get('email_preview', []);
        $html = is_array($previews) ? ($previews[$this->queryString('k', 20)] ?? '') : '';
        // Email HTML needs inline styles, so this one response gets its own, locked-down rules.
        header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; img-src 'self' https: data:; frame-ancestors 'self'; sandbox");
        header('X-Frame-Options: SAMEORIGIN');
        header('Content-Type: text/html; charset=utf-8');
        echo $html !== '' ? $html : '<p style="font:14px Arial;color:#888;padding:20px">Start typing to see a preview.</p>';
        exit;
    }

    /** Send the draft to one address with example details. */
    public function test(): void
    {
        $to = trim((string) ($_POST['to'] ?? ''));
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            Response::json(['ok' => false, 'message' => 'Please enter a valid email address.']);
        }
        $subject = mb_substr((string) ($_POST['subject'] ?? ''), 0, self::SUBJECT_MAX);
        $body = mb_substr((string) ($_POST['body'] ?? ''), 0, self::BODY_MAX);
        if (trim($body) === '') {
            Response::json(['ok' => false, 'message' => 'Write a message first.']);
        }
        [$vars, $blocks, $kind] = $this->sample((string) ($_POST['context'] ?? 'campaign'), $_POST);
        $opts = ['kind' => 'test'];
        if ($kind === 'campaign') {
            $opts['unsubscribe'] = $vars['unsubscribe_link'] = EmailService::unsubscribeUrl($to);
        }
        $error = EmailService::sendTemplate($to, '', '[Test] ' . $subject, $body, $vars, $blocks, $opts);
        Response::json($error === null
            ? ['ok' => true, 'message' => "Test sent to $to."]
            : ['ok' => false, 'message' => 'Could not send: ' . $error]);
    }

    /**
     * Example values for previews and tests: the latest real enquiry, or the first person
     * the campaign will go to, or made-up details when there is nobody yet.
     * Returns [vars, blocks, kind, description of whose details are shown].
     */
    private function sample(string $context, array $input): array
    {
        $example = ['name' => 'Priya Sharma', 'email' => 'priya@example.com', 'company' => 'Seaview Resort', 'phone' => '+91 98765 43210',
                    'project_type' => 'Resort', 'type' => 'order', 'message' => "We are refurbishing 40 rooms and need a quote.\nDelivery by March please."];

        if ($context === 'campaign') {
            $first = array_values(EmailService::recipients($this->audience($input)))[0] ?? null;
            if ($first) {
                return [$first + EmailService::commonVars(), [], 'campaign', 'Showing it as ' . ($first['name'] ?: $first['email']) . ' will see it.'];
            }
            $vars = EmailService::personVars($example) + ['last_enquiry_date' => date('j M Y'), 'enquiry_count' => '2'] + EmailService::commonVars();
            return [$vars, [], 'campaign', 'Showing example details (nobody matches yet).'];
        }

        $latest = Database::one('SELECT * FROM enquiries ORDER BY id DESC LIMIT 1');
        if ($latest) {
            [$vars, $blocks] = EmailService::enquiryVars((int) $latest['id'], $latest, Enquiry::items((int) $latest['id']), $latest['created_at']);
            return [$vars, $blocks, 'enquiry', 'Showing it with your latest enquiry, from ' . $latest['name'] . '.'];
        }
        $items = [['product_name' => 'Banquet Round Table', 'sku' => 'LV-BQ-100', 'quantity' => 12]];
        [$vars, $blocks] = EmailService::enquiryVars(1001, $example, $items, date('Y-m-d H:i:s'));
        return [$vars, $blocks, 'enquiry', 'Showing example details.'];
    }

    /** The "who gets it" choices from the compose form. */
    public function audience(array $input): array
    {
        $list = fn (string $k): array => array_values(array_filter((array) ($input[$k] ?? []), 'is_string'));
        return [
            'contacts' => empty($input['only_extra']) ? '1' : '0',
            'consent'  => ($input['consent'] ?? 'all') === 'yes' ? 'yes' : 'all',
            'types'    => $list('types'),
            'statuses' => $list('statuses'),
            'from'     => is_string($input['from'] ?? null) ? $input['from'] : '',
            'to'       => is_string($input['to_date'] ?? null) ? $input['to_date'] : '',
            'extra'    => mb_substr(is_string($input['extra'] ?? null) ? $input['extra'] : '', 0, 20000),
        ];
    }
}
