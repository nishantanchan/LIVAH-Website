<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Mailer;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Support\EmailSchema;
use App\Support\EmailTemplate;
use App\Support\Secret;

/**
 * Everything the email features need: the automatic enquiry emails, the list of
 * people who have enquired, and sending a message to many of them in safe batches.
 */
final class EmailService
{
    /** Wording used until the owner changes it in Admin → Email → Automatic emails. */
    public const DEFAULTS = [
        'notify_subject' => 'New {{enquiry_type}} #{{enquiry_id}} from {{name}}',
        'notify_body' => "## New website enquiry\n\n**{{name}}** sent a {{enquiry_type}} on {{enquiry_date}}. Reply to this email to answer them directly.\n\n{{enquiry_details}}\n\n[button: Open in admin]({{admin_link}})",
        'autoreply_subject' => 'Thank you for your enquiry, {{first_name}}',
        'autoreply_body' => "Dear {{first_name|Sir / Madam}},\n\nThank you for contacting **{{site_name}}**. We have received your enquiry (reference #{{enquiry_id}}) and our team will get back to you within one business day.\n\n{{products_list}}\n\nIf you need anything in the meantime, simply reply to this email or call us on {{contact_phone|the number on our website}}.\n\nWarm regards,\nThe LIVAH team",
    ];

    public static function setting(string $key): string
    {
        return Setting::get($key, self::DEFAULTS[$key] ?? '');
    }

    // ----- Automatic enquiry emails --------------------------------------------------------

    /**
     * Called after every new enquiry. The emails are sent after the visitor has already been
     * taken to the thank-you page, so the form feels instant. Never throws.
     */
    public static function enquiryReceived(int $id, array $data, array $items): void
    {
        register_shutdown_function(static function () use ($id, $data, $items): void {
            // Save the session and hand the response to the browser first, then send the emails.
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }
            if (function_exists('litespeed_finish_request')) {
                litespeed_finish_request();
            } elseif (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            @set_time_limit(120);
            ignore_user_abort(true);
            self::sendEnquiryEmails($id, $data, $items);
        });
    }

    public static function sendEnquiryEmails(int $id, array $data, array $items): void
    {
        try {
            EmailSchema::ensure();
            [$vars, $blocks] = self::enquiryVars($id, $data, $items, date('Y-m-d H:i:s'));

            if (Setting::get('notify_enabled', '1') === '1') {
                foreach (self::addresses(Setting::get('notify_email', Setting::get('contact_email'))) as $to) {
                    self::sendTemplate($to, '', self::setting('notify_subject'), self::setting('notify_body'), $vars, $blocks, [
                        'kind' => 'alert', 'reply_to' => $data['email'], 'reply_name' => $data['name'],
                    ]);
                }
            }
            if (Setting::get('autoreply_enabled', '1') === '1' && !self::isUnsubscribed($data['email'])) {
                self::sendTemplate($data['email'], $data['name'], self::setting('autoreply_subject'), self::setting('autoreply_body'), $vars, $blocks, [
                    'kind' => 'autoreply', 'reply_to' => Setting::get('contact_email'),
                ]);
            }
        } catch (\Throwable $e) {
            error_log('Enquiry email failed: ' . $e->getMessage());
        }
    }

    /** Placeholder values for one enquiry: [vars, blocks]. */
    public static function enquiryVars(int $id, array $data, array $items, string $createdAt): array
    {
        $type = Enquiry::TYPES[$data['type']] ?? 'Enquiry';
        $vars = self::commonVars() + self::personVars($data) + [
            'enquiry_id'   => (string) $id,
            'enquiry_type' => ['order' => 'product enquiry', 'custom' => 'customisation request', 'contact' => 'contact enquiry'][$data['type']] ?? 'enquiry',
            'enquiry_date' => date('j M Y, g:i a', strtotime($createdAt) ?: time()),
            'message'      => (string) ($data['message'] ?? ''),
            'admin_link'   => absolute_url('admin/enquiries/' . $id),
        ];

        $td = 'padding:9px 12px;border-bottom:1px solid #EFE9DC;font:14px/1.5 Arial,Helvetica,sans-serif;color:#1C2430;vertical-align:top;';
        $rows = ['Enquiry' => $type . ' #' . $id, 'Name' => $data['name'], 'Company' => $data['company'] ?? '', 'Email' => $data['email'],
                 'Phone' => $data['phone'] ?? '', 'Project type' => $data['project_type'] ?? '', 'Date' => $vars['enquiry_date']];
        $html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:0 0 20px;border-top:1px solid #EFE9DC;">';
        $text = '';
        foreach ($rows as $label => $value) {
            if ((string) $value === '') {
                continue;
            }
            $html .= '<tr><td style="' . $td . 'width:120px;color:#6B7280;">' . e($label) . '</td><td style="' . $td . '">' . e($value) . '</td></tr>';
            $text .= "$label: $value\n";
        }
        $html .= '</table>';

        $productsHtml = $productsText = '';
        if ($items) {
            $html .= '<p style="margin:0 0 8px;font:600 14px Arial,Helvetica,sans-serif;color:#1E3250;">Products</p>'
                . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:0 0 20px;">'
                . '<tr><td style="' . $td . 'background:#F6F2EA;font-weight:600;">Product</td><td style="' . $td . 'background:#F6F2EA;font-weight:600;">Ref.</td><td align="right" style="' . $td . 'background:#F6F2EA;font-weight:600;">Qty</td></tr>';
            $text .= "\nProducts:\n";
            $list = '';
            foreach ($items as $item) {
                $html .= '<tr><td style="' . $td . '">' . e($item['product_name']) . '</td><td style="' . $td . '">' . e((string) ($item['sku'] ?? '')) . '</td><td align="right" style="' . $td . '">' . (int) $item['quantity'] . '</td></tr>';
                $line = $item['product_name'] . ' × ' . (int) $item['quantity'];
                $text .= "- $line\n";
                $list .= '<li style="margin:0 0 4px;">' . e($line) . '</li>';
                $productsText .= "- $line\n";
            }
            $html .= '</table>';
            $productsHtml = '<p style="margin:0 0 6px;font:15px/1.6 Arial,Helvetica,sans-serif;color:#1C2430;">You asked about:</p>'
                . '<ul style="margin:0 0 16px;padding-left:22px;font:15px/1.6 Arial,Helvetica,sans-serif;color:#1C2430;">' . $list . '</ul>';
            $productsText = "You asked about:\n" . $productsText;
        }
        if (trim((string) ($data['message'] ?? '')) !== '') {
            $html .= '<p style="margin:0 0 8px;font:600 14px Arial,Helvetica,sans-serif;color:#1E3250;">Message</p>'
                . '<div style="margin:0 0 20px;padding:14px 16px;background:#F8F5EE;font:14px/1.6 Arial,Helvetica,sans-serif;color:#1C2430;">' . nl2br(e($data['message']), false) . '</div>';
            $text .= "\nMessage:\n" . $data['message'] . "\n";
        }

        return [$vars, [
            'enquiry_details' => [$html, trim($text)],
            'products_list'   => [$productsHtml, trim($productsText)],
        ]];
    }

    // ----- People who have enquired ---------------------------------------------------------

    /**
     * One row per email address (latest details), filtered by an audience:
     * consent ('all'|'yes'), types[], statuses[], from/to (Y-m-d), q (search). Unsubscribed people are excluded unless $withUnsubscribed.
     */
    public static function contacts(array $audience = [], bool $withUnsubscribed = false, ?int $limit = null): array
    {
        EmailSchema::ensure();
        [$where, $params] = self::audienceWhere($audience);
        $sql = "SELECT e.email, e.name, e.company, e.phone, e.project_type, g.n AS enquiry_count, g.last_at, g.consent,
                       (u.email IS NOT NULL) AS unsubscribed
                FROM (SELECT MAX(id) AS id, COUNT(*) AS n, MAX(created_at) AS last_at, MAX(marketing_consent) AS consent
                      FROM enquiries $where GROUP BY email) g
                JOIN enquiries e ON e.id = g.id
                LEFT JOIN email_unsubscribes u ON u.email = e.email";
        $outer = [];
        if (!$withUnsubscribed) {
            $outer[] = 'u.email IS NULL';
        }
        if (($audience['consent'] ?? 'all') === 'yes') {
            $outer[] = 'g.consent = 1';
        }
        $q = trim((string) ($audience['q'] ?? ''));
        if ($q !== '') {
            $outer[] = '(e.email LIKE ? OR e.name LIKE ? OR e.company LIKE ?)';
            $like = '%' . addcslashes($q, '%_\\') . '%';
            array_push($params, $like, $like, $like);
        }
        if ($outer) {
            $sql .= ' WHERE ' . implode(' AND ', $outer);
        }
        $sql .= ' ORDER BY g.last_at DESC' . ($limit ? ' LIMIT ' . max(1, $limit) : '');
        return Database::all($sql, $params);
    }

    private static function audienceWhere(array $audience): array
    {
        $where = [];
        $params = [];
        $types = array_values(array_intersect((array) ($audience['types'] ?? []), array_keys(Enquiry::TYPES)));
        if ($types) {
            $where[] = 'type IN (' . implode(',', array_fill(0, count($types), '?')) . ')';
            array_push($params, ...$types);
        }
        $statuses = array_values(array_intersect((array) ($audience['statuses'] ?? []), array_keys(Enquiry::STATUSES)));
        if ($statuses) {
            $where[] = 'status IN (' . implode(',', array_fill(0, count($statuses), '?')) . ')';
            array_push($params, ...$statuses);
        }
        foreach (['from' => '>=', 'to' => '<'] as $key => $op) {
            $date = (string) ($audience[$key] ?? '');
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) && strtotime($date)) {
                $where[] = "created_at $op ?";
                $params[] = $key === 'to' ? date('Y-m-d', strtotime($date . ' +1 day')) : $date;
            }
        }
        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    /** Everyone a campaign will go to: matching contacts plus any extra addresses, without duplicates or unsubscribed people. */
    public static function recipients(array $audience): array
    {
        $list = [];
        if (($audience['contacts'] ?? '1') === '1') {
            foreach (self::contacts($audience) as $row) {
                $list[strtolower($row['email'])] = self::contactVars($row);
            }
        }
        foreach (self::parseExtra((string) ($audience['extra'] ?? '')) as $email => $name) {
            if (!isset($list[$email]) && !self::isUnsubscribed($email)) {
                $list[$email] = self::personVars(['name' => $name, 'email' => $email]) + ['last_enquiry_date' => '', 'enquiry_count' => '0'];
            }
        }
        return $list;
    }

    /** "Name <email>" or "email" per line (commas and semicolons also separate). Returns [email => name]. */
    public static function parseExtra(string $text): array
    {
        $out = [];
        foreach (preg_split('/[\n,;]+/', $text) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $name = '';
            if (preg_match('/^(.*)<([^>]+)>$/', $line, $m)) {
                $name = trim($m[1], " \"'");
                $line = trim($m[2]);
            }
            if (filter_var($line, FILTER_VALIDATE_EMAIL) && mb_strlen($line) <= 190) {
                $out[strtolower($line)] = mb_substr($name, 0, 120);
            }
        }
        return $out;
    }

    public static function contactVars(array $row): array
    {
        return self::personVars($row) + [
            'last_enquiry_date' => $row['last_at'] ? date('j M Y', strtotime($row['last_at'])) : '',
            'enquiry_count'     => (string) ($row['enquiry_count'] ?? '0'),
        ];
    }

    // ----- Unsubscribe ------------------------------------------------------------------------

    public static function unsubscribeUrl(string $email): string
    {
        $email = strtolower(trim($email));
        return absolute_url('unsubscribe') . '?' . http_build_query(['e' => $email, 't' => Secret::sign('unsubscribe|' . $email)]);
    }

    public static function validUnsubscribe(string $email, string $token): bool
    {
        return $email !== '' && $token !== '' && Secret::verify('unsubscribe|' . strtolower(trim($email)), $token);
    }

    public static function isUnsubscribed(string $email): bool
    {
        EmailSchema::ensure();
        return (bool) Database::value('SELECT 1 FROM email_unsubscribes WHERE email = ?', [strtolower(trim($email))]);
    }

    public static function unsubscribe(string $email): void
    {
        EmailSchema::ensure();
        Database::run('INSERT IGNORE INTO email_unsubscribes (email) VALUES (?)', [strtolower(trim($email))]);
    }

    public static function resubscribe(string $email): void
    {
        Database::run('DELETE FROM email_unsubscribes WHERE email = ?', [strtolower(trim($email))]);
    }

    // ----- Campaigns (a message to many people) ----------------------------------------------

    /** Save the campaign and put every recipient in the queue. Returns the campaign id. */
    public static function createCampaign(string $subject, string $body, array $audience, string $author): int
    {
        $recipients = self::recipients($audience);
        return Database::transaction(static function () use ($subject, $body, $audience, $author, $recipients): int {
            $id = Database::insert('email_campaigns', [
                'subject'    => $subject,
                'body'       => $body,
                'audience'   => json_encode($audience, JSON_UNESCAPED_UNICODE),
                'total'      => count($recipients),
                'created_by' => mb_substr($author, 0, 120),
            ]);
            foreach ($recipients as $email => $vars) {
                Database::insert('email_queue', ['campaign_id' => $id, 'email' => $email, 'vars' => json_encode($vars, JSON_UNESCAPED_UNICODE)]);
            }
            return $id;
        });
    }

    /** Send the next few emails of a campaign. Returns progress numbers for the admin page. */
    public static function sendBatch(int $campaignId, int $size = 8): array
    {
        $campaign = Database::one('SELECT * FROM email_campaigns WHERE id = ?', [$campaignId]);
        if (!$campaign || $campaign['status'] !== 'sending') {
            return self::progress($campaignId) + ['stopped' => true];
        }

        // Emails claimed by a request that died more than 10 minutes ago go back in the queue.
        Database::run("UPDATE email_queue SET status = 'pending', claim = NULL WHERE campaign_id = ? AND status = 'sending' AND claimed_at < NOW() - INTERVAL 10 MINUTE", [$campaignId]);

        $room = Mailer::dailyLimit() - Mailer::sentToday();
        if ($room <= 0) {
            return self::progress($campaignId) + ['limit' => true];
        }
        $size = max(1, min($size, $room));

        $claim = bin2hex(random_bytes(8));
        Database::run("UPDATE email_queue SET status = 'sending', claim = ?, claimed_at = NOW() WHERE campaign_id = ? AND status = 'pending' ORDER BY id LIMIT $size", [$claim, $campaignId]);
        $rows = Database::all('SELECT * FROM email_queue WHERE claim = ?', [$claim]);

        foreach ($rows as $row) {
            if (self::isUnsubscribed($row['email'])) {
                Database::run("UPDATE email_queue SET status = 'skipped', error = 'Unsubscribed', claim = NULL WHERE id = ?", [$row['id']]);
                continue;
            }
            $vars = (json_decode($row['vars'], true) ?: []) + self::commonVars();
            $unsubscribe = self::unsubscribeUrl($row['email']);
            $vars['unsubscribe_link'] = $unsubscribe;
            $error = self::sendTemplate($row['email'], (string) ($vars['name'] ?? ''), $campaign['subject'], $campaign['body'], $vars, [], [
                'kind'        => 'campaign',
                'reply_to'    => Setting::get('contact_email'),
                'keep_alive'  => true,
                'unsubscribe' => $unsubscribe,
                'headers'     => ['List-Unsubscribe' => '<' . $unsubscribe . '>'],
            ]);
            Database::run(
                'UPDATE email_queue SET status = ?, error = ?, sent_at = NOW(), claim = NULL WHERE id = ?',
                [$error === null ? 'sent' : 'failed', mb_substr((string) $error, 0, 255), $row['id']]
            );
        }
        Mailer::close();

        $left = (int) Database::value("SELECT COUNT(*) FROM email_queue WHERE campaign_id = ? AND status IN ('pending','sending')", [$campaignId]);
        if ($left === 0) {
            Database::run("UPDATE email_campaigns SET status = 'sent', finished_at = NOW() WHERE id = ? AND status = 'sending'", [$campaignId]);
        }
        return self::progress($campaignId);
    }

    public static function progress(int $campaignId): array
    {
        $counts = ['pending' => 0, 'sending' => 0, 'sent' => 0, 'failed' => 0, 'skipped' => 0];
        foreach (Database::all('SELECT status, COUNT(*) AS n FROM email_queue WHERE campaign_id = ? GROUP BY status', [$campaignId]) as $row) {
            $counts[$row['status']] = (int) $row['n'];
        }
        $status = (string) Database::value('SELECT status FROM email_campaigns WHERE id = ?', [$campaignId]);
        return $counts + ['total' => array_sum($counts), 'status' => $status, 'done' => $counts['pending'] + $counts['sending'] === 0];
    }

    // ----- Shared --------------------------------------------------------------------------------

    /** Render a template and send it. Returns null on success or the error message. */
    public static function sendTemplate(string $to, string $toName, string $subjectTpl, string $bodyTpl, array $vars, array $blocks, array $opts = []): ?string
    {
        $subject = EmailTemplate::subject($subjectTpl, $vars);
        $bodyHtml = EmailTemplate::html($bodyTpl, $vars, $blocks);
        $text = EmailTemplate::text($bodyTpl, $vars, $blocks);
        if (!empty($opts['unsubscribe'])) {
            $text .= "\n\n--\nUnsubscribe: " . $opts['unsubscribe'];
        }
        $html = EmailTemplate::layout($bodyHtml, mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($bodyHtml))), 0, 120), $opts['unsubscribe'] ?? null);
        return Mailer::send($to, $toName, $subject !== '' ? $subject : '(no subject)', $html, $text, $opts);
    }

    public static function commonVars(): array
    {
        return [
            'site_name'     => (string) config('app.name', 'LIVAH Hospitality Solutions'),
            'site_url'      => absolute_url('/'),
            'contact_email' => Setting::get('contact_email'),
            'contact_phone' => Setting::get('contact_phone'),
            'today'         => date('j M Y'),
        ];
    }

    public static function personVars(array $row): array
    {
        $name = trim((string) ($row['name'] ?? ''));
        return [
            'name'         => $name,
            'first_name'   => $name === '' ? '' : explode(' ', $name)[0],
            'email'        => (string) ($row['email'] ?? ''),
            'company'      => (string) ($row['company'] ?? ''),
            'phone'        => (string) ($row['phone'] ?? ''),
            'project_type' => (string) ($row['project_type'] ?? ''),
        ];
    }

    /** Valid addresses from a comma / semicolon / line separated list. */
    public static function addresses(string $list): array
    {
        return array_keys(self::parseExtra($list));
    }
}
