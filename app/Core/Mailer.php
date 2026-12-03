<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\Setting;
use App\Support\EmailSchema;
use App\Support\Secret;
use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * Sends email with PHPMailer through the info@ mailbox (Hostinger SMTP), set up in
 * Admin → Email → Sending setup. Until a password is saved there, PHP mail() is used.
 * In local development without SMTP, emails are written to storage/logs/mail/ instead.
 * Every attempt is recorded in the email_log table.
 */
final class Mailer
{
    private static ?PHPMailer $smtp = null;

    /** Defaults for the Hostinger mailbox. */
    public const SMTP_DEFAULTS = ['smtp_host' => 'smtp.hostinger.com', 'smtp_port' => '465', 'smtp_secure' => 'ssl'];

    public static function fromEmail(): string
    {
        // Note: Setting::get('x', $default) prefers $default over the built-in defaults, so resolve step by step.
        foreach ([Setting::get('mail_from_email'), Setting::get('contact_email'), (string) config('mail.from_address')] as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $email;
            }
        }
        return '';
    }

    public static function fromName(): string
    {
        return Setting::get('mail_from_name', (string) config('app.name', 'LIVAH Hospitality Solutions'));
    }

    public static function smtpPassword(): ?string
    {
        $stored = Setting::get('smtp_pass_enc');
        return $stored === '' ? null : Secret::decrypt($stored);
    }

    /** True once an SMTP password has been saved, i.e. emails go out properly signed through the mailbox. */
    public static function usesSmtp(): bool
    {
        return Setting::get('smtp_pass_enc') !== '';
    }

    public static function sentToday(): int
    {
        EmailSchema::ensure();
        return (int) Database::value('SELECT COUNT(*) FROM email_log WHERE ok = 1 AND created_at > NOW() - INTERVAL 1 DAY');
    }

    public static function dailyLimit(): int
    {
        return max(1, (int) Setting::get('mail_daily_limit', '500'));
    }

    /**
     * Send one email. Returns null when it was sent, or a short error message.
     * $opts: reply_to, reply_name, kind (log label), headers [name => value], keep_alive (bool, for batches).
     */
    public static function send(string $to, string $toName, string $subject, string $html, string $text, array $opts = []): ?string
    {
        EmailSchema::ensure();
        $to = self::clean($to);
        $subject = self::clean($subject);
        $error = null;

        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email address';
        } elseif (!self::usesSmtp() && config('app.env') === 'development') {
            self::writeToDisk($to, $subject, $html);
        } else {
            $error = self::deliver($to, self::clean($toName), $subject, $html, $text, $opts);
        }

        Database::insert('email_log', [
            'kind'     => mb_substr((string) ($opts['kind'] ?? 'email'), 0, 20),
            'to_email' => mb_substr($to, 0, 190),
            'subject'  => mb_substr($subject, 0, 250),
            'ok'       => $error === null ? 1 : 0,
            'error'    => mb_substr((string) $error, 0, 255),
        ]);
        if ($error !== null) {
            error_log("Mail to $to failed: $error");
        }
        return $error;
    }

    /**
     * Log in to the mail server without sending anything, to check the saved password.
     * Returns null when the login works, or the server's error. The result is remembered for the admin page.
     */
    public static function checkLogin(): ?string
    {
        if (self::smtpPassword() === null) {
            return 'No password saved.';
        }
        try {
            $mail = self::make(false);
            $mail->smtpConnect();
            $mail->smtpClose();
            $error = null;
        } catch (MailException $e) {
            $error = mb_substr(trim(strip_tags($e->getMessage())), 0, 250) ?: 'Could not connect';
        }
        self::remember($error);
        return $error;
    }

    /** Store whether the last login to the mail server worked ("ok" or the error). */
    private static function remember(?string $error): void
    {
        Setting::set('smtp_status', $error === null ? 'ok' : $error);
        Setting::set('smtp_checked_at', date('Y-m-d H:i:s'));
    }

    /** Close a connection left open by keep_alive sends. */
    public static function close(): void
    {
        if (self::$smtp) {
            self::$smtp->smtpClose();
            self::$smtp = null;
        }
    }

    private static function deliver(string $to, string $toName, string $subject, string $html, string $text, array $opts): ?string
    {
        $keepAlive = !empty($opts['keep_alive']);
        try {
            $mail = $keepAlive && self::$smtp ? self::$smtp : self::make($keepAlive);
            $mail->clearAllRecipients();
            $mail->clearReplyTos();
            $mail->clearCustomHeaders();
            $mail->addAddress($to, $toName);
            $replyTo = self::clean((string) ($opts['reply_to'] ?? ''));
            if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                $mail->addReplyTo($replyTo, self::clean((string) ($opts['reply_name'] ?? '')));
            }
            foreach ($opts['headers'] ?? [] as $name => $value) {
                $mail->addCustomHeader($name, self::clean($value));
            }
            $mail->Subject = $subject;
            $mail->Body = $html;
            $mail->AltBody = $text;
            $mail->send();
            if ($keepAlive) {
                self::$smtp = $mail;
            }
            if (self::usesSmtp() && Setting::get('smtp_status') !== 'ok') {
                self::remember(null);
            }
            return null;
        } catch (MailException $e) {
            self::close();
            $error = mb_substr(trim(strip_tags($e->getMessage())), 0, 250) ?: 'Could not send';
            if (self::usesSmtp() && (stripos($error, 'authenticate') !== false || stripos($error, 'connect') !== false)) {
                self::remember($error); // the admin page then shows the problem in red
            }
            return $error;
        }
    }

    private static function make(bool $keepAlive): PHPMailer
    {
        $mail = new PHPMailer(true);
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->Encoding = PHPMailer::ENCODING_BASE64;
        $mail->XMailer = ' '; // don't advertise the mail library
        $mail->isHTML(true);
        $from = self::fromEmail();
        $mail->setFrom($from, self::fromName());
        $mail->Sender = $from;

        $password = self::smtpPassword();
        if ($password !== null) {
            $secure = Setting::get('smtp_secure', self::SMTP_DEFAULTS['smtp_secure']);
            $mail->isSMTP();
            $mail->Host = Setting::get('smtp_host', self::SMTP_DEFAULTS['smtp_host']);
            $mail->Port = (int) Setting::get('smtp_port', self::SMTP_DEFAULTS['smtp_port']);
            $mail->SMTPSecure = match ($secure) {
                'ssl'   => PHPMailer::ENCRYPTION_SMTPS,
                'tls'   => PHPMailer::ENCRYPTION_STARTTLS,
                default => '',
            };
            $mail->SMTPAutoTLS = $secure !== 'none';
            $mail->SMTPAuth = true;
            $mail->Username = $from; // Hostinger only sends from the mailbox you log in to, so they are always the same
            $mail->Password = $password;
            $mail->Timeout = 20;
            $mail->SMTPKeepAlive = $keepAlive;
        } else {
            $mail->isMail();
        }
        return $mail;
    }

    /** Local development: save the email so it can be opened in a browser. */
    private static function writeToDisk(string $to, string $subject, string $html): void
    {
        $dir = BASE_PATH . '/storage/logs/mail';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $name = date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.html';
        @file_put_contents("$dir/$name", "<!-- To: " . e($to) . " | Subject: " . e($subject) . " -->\n" . $html);
    }

    private static function clean(string $value): string
    {
        return trim(str_replace(["\r", "\n", "\0"], '', $value));
    }
}
