<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Sends HTML email with PHP mail(), which works out of the box on Hostinger.
 * Header values are stripped of line breaks to prevent header injection.
 */
final class Mailer
{
    public static function send(string $to, string $subject, string $html, ?string $replyTo = null, ?string $replyName = null): bool
    {
        $to = self::clean($to);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $from = self::clean((string) config('mail.from_address'));
        $fromName = self::clean((string) config('mail.from_name', 'Website'));

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . mb_encode_mimeheader($fromName, 'UTF-8') . " <$from>",
            'X-Mailer: PHP',
        ];
        if ($replyTo && filter_var(self::clean($replyTo), FILTER_VALIDATE_EMAIL)) {
            $name = $replyName ? mb_encode_mimeheader(self::clean($replyName), 'UTF-8') . ' ' : '';
            $headers[] = 'Reply-To: ' . $name . '<' . self::clean($replyTo) . '>';
        }

        $ok = @mail($to, mb_encode_mimeheader(self::clean($subject), 'UTF-8'), $html, implode("\r\n", $headers), '-f' . $from);
        if (!$ok) {
            error_log("Mail to $to failed: $subject");
        }
        return $ok;
    }

    private static function clean(string $value): string
    {
        return trim(str_replace(["\r", "\n", "%0a", "%0d"], '', $value));
    }
}
