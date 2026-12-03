<?php
declare(strict_types=1);

namespace App\Support;

use App\Core\View;

/**
 * Turns an email written in the admin (plain text with a few simple marks) into a
 * branded HTML email plus a plain-text copy.
 *
 * Writing rules (shown to the owner in the admin):
 *   {{first_name}}            placeholder, filled in per person
 *   {{first_name|there}}      placeholder with a fallback when it is empty
 *   **bold**   *italic*       emphasis
 *   [link text](https://…)    link
 *   [button: Shop now](https://…)   gold button (on its own line)
 *   ## Heading                heading (on its own line)
 *   - item                    bullet list (each line starting with "- ")
 *   A blank line starts a new paragraph.
 */
final class EmailTemplate
{
    /** Placeholders the owner can use, by email kind, with an explanation. */
    public const PLACEHOLDERS = [
        'common' => [
            'site_name'     => 'Your company name',
            'site_url'      => 'Website address',
            'contact_email' => 'Your email (Contact & settings)',
            'contact_phone' => 'Your phone (Contact & settings)',
            'today'         => 'Today’s date',
        ],
        'person' => [
            'name'       => 'Full name',
            'first_name' => 'First name',
            'email'      => 'Their email',
            'company'    => 'Company / property',
            'phone'      => 'Phone',
            'project_type' => 'Project type',
        ],
        'enquiry' => [
            'enquiry_id'      => 'Enquiry number',
            'enquiry_type'    => 'Product enquiry / Customisation / Contact',
            'enquiry_date'    => 'Date and time of the enquiry',
            'message'         => 'Their message',
            'products_list'   => 'List of products they asked about',
            'enquiry_details' => 'Table with all the details (best for your own alert)',
            'admin_link'      => 'Link to the enquiry in the admin',
        ],
        'campaign' => [
            'last_enquiry_date' => 'Date of their last enquiry',
            'enquiry_count'     => 'How many enquiries they have sent',
            'unsubscribe_link'  => 'Unsubscribe link (added automatically at the bottom if you leave it out)',
        ],
    ];

    private const P = 'margin:0 0 16px;font:15px/1.65 Arial,Helvetica,sans-serif;color:#1C2430;';
    private const A = 'color:#8A6A2E;text-decoration:underline;';

    /** All placeholder names for a kind ("enquiry" or "campaign"). */
    public static function keys(string $kind): array
    {
        return array_keys(self::PLACEHOLDERS['common'] + self::PLACEHOLDERS['person'] + (self::PLACEHOLDERS[$kind] ?? []));
    }

    /** Placeholder names in a template that are not available for this kind. */
    public static function unknown(string $template, string $kind): array
    {
        preg_match_all('/\{\{\s*([a-zA-Z_]+)\s*(?:\|[^{}]*)?\}\}/', $template, $m);
        return array_values(array_unique(array_diff($m[1], self::keys($kind))));
    }

    /** One-line subject with placeholders filled in. */
    public static function subject(string $template, array $vars): string
    {
        $text = self::fill($template, $vars, [], false);
        return trim((string) preg_replace('/\s+/', ' ', $text));
    }

    /**
     * Body HTML (without the outer layout).
     * $blocks: placeholders that expand to ready-made content, as key => [html, text].
     */
    public static function html(string $template, array $vars, array $blocks = []): string
    {
        $template = str_replace(["\r\n", "\r"], "\n", trim($template));
        $parts = [];
        foreach (preg_split('/\n\s*\n/', $template) as $chunk) {
            $chunk = trim($chunk, "\n");
            if ($chunk === '') {
                continue;
            }
            $lines = explode("\n", $chunk);

            // A block placeholder on its own (e.g. {{enquiry_details}}) is inserted as it is, not inside a paragraph.
            if (count($lines) === 1 && preg_match('/^\s*\{\{\s*([a-zA-Z_]+)\s*\}\}\s*$/', $lines[0], $m) && isset($blocks[$m[1]])) {
                $parts[] = '{{' . $m[1] . '}}';
                continue;
            }
            if (count($lines) === 1 && preg_match('/^\s*\[button:\s*([^\]]+)\]\(([^)\s]+)\)\s*$/i', $lines[0], $m)) {
                $parts[] = self::button(self::inline($m[1]), e($m[2]));
                continue;
            }
            if (preg_match('/^#{1,3}\s+(.+)$/', $lines[0], $m)) {
                $parts[] = '<h2 style="margin:0 0 14px;font:500 22px/1.3 Georgia,\'Times New Roman\',serif;color:#1E3250;">' . self::inline($m[1]) . '</h2>';
                array_shift($lines);
                if (!$lines) {
                    continue;
                }
            }
            if (array_filter($lines, fn ($l) => !preg_match('/^\s*[-•]\s+/', $l)) === []) {
                $items = array_map(fn ($l) => '<li style="margin:0 0 6px;">' . self::inline((string) preg_replace('/^\s*[-•]\s+/', '', $l)) . '</li>', $lines);
                $parts[] = '<ul style="margin:0 0 16px;padding-left:22px;font:15px/1.6 Arial,Helvetica,sans-serif;color:#1C2430;">' . implode('', $items) . '</ul>';
                continue;
            }
            $parts[] = '<p style="' . self::P . '">' . implode('<br>', array_map([self::class, 'inline'], $lines)) . '</p>';
        }

        $html = self::fill(implode("\n", $parts), $vars, $blocks, true);
        // Only web, email and phone links survive (a filled-in value can never become a script link).
        $html = (string) preg_replace_callback('/href="([^"]*)"/', static function (array $m): string {
            $url = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return preg_match('#^(https?://|mailto:|tel:)#i', trim($url)) ? 'href="' . e(trim($url)) . '"' : 'href="#"';
        }, $html);
        // Paragraphs or list items left empty because a placeholder had no value
        $html = (string) preg_replace('#<(p|li)[^>]*>(\s|<br>)*</\1>#', '', $html);
        return (string) preg_replace('#<ul[^>]*>\s*</ul>#', '', $html);
    }

    /** Plain-text copy of the same email (shown by email apps that do not display HTML). */
    public static function text(string $template, array $vars, array $blocks = []): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", trim($template));
        $text = (string) preg_replace('/^\s*\[button:\s*([^\]]+)\]\(([^)\s]+)\)\s*$/mi', '$1: $2', $text);
        $text = (string) preg_replace('/\[([^\]]+)\]\(([^)\s]+)\)/', '$1 ($2)', $text);
        $text = (string) preg_replace('/^#{1,3}\s+/m', '', $text);
        $text = (string) preg_replace('/\*\*(.+?)\*\*/', '$1', $text);
        $text = (string) preg_replace('/(?<![*\w])\*(?!\s)(.+?)(?<!\s)\*(?!\*)/', '$1', $text);
        $text = self::fill($text, $vars, $blocks, false);
        return trim((string) preg_replace("/\n{3,}/", "\n\n", $text));
    }

    /** Wrap the body in the LIVAH email design. */
    public static function layout(string $bodyHtml, string $preheader = '', ?string $unsubscribeUrl = null): string
    {
        return View::capture('emails/layout', [
            'body'        => $bodyHtml,
            'preheader'   => $preheader,
            'unsubscribe' => $unsubscribeUrl,
        ]);
    }

    /** Escape a line and apply **bold**, *italic* and [links](url). */
    private static function inline(string $line): string
    {
        $s = e($line);
        $s = (string) preg_replace('/\[([^\]]+)\]\(([^)\s]+)\)/', '<a href="$2" style="' . self::A . '">$1</a>', $s);
        $s = (string) preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s);
        return (string) preg_replace('/(?<![*\w])\*(?!\s)(.+?)(?<!\s)\*(?!\*)/', '<em>$1</em>', $s);
    }

    private static function button(string $label, string $href): string
    {
        return '<table role="presentation" cellpadding="0" cellspacing="0" style="margin:6px 0 22px;"><tr><td style="background:#BFA673;">'
            . '<a href="' . $href . '" style="display:inline-block;padding:13px 26px;font:600 13px/1 Arial,Helvetica,sans-serif;letter-spacing:1.5px;text-transform:uppercase;color:#1E3250;text-decoration:none;">'
            . $label . '</a></td></tr></table>';
    }

    /** Replace {{key}} / {{key|fallback}}. Values are escaped in HTML mode; unknown keys are left visible. */
    private static function fill(string $template, array $vars, array $blocks, bool $html): string
    {
        return (string) preg_replace_callback('/\{\{\s*([a-zA-Z_]+)\s*(?:\|([^{}]*))?\}\}/', static function (array $m) use ($vars, $blocks, $html): string {
            $key = $m[1];
            if (isset($blocks[$key])) {
                return $blocks[$key][$html ? 0 : 1];
            }
            if (!array_key_exists($key, $vars)) {
                return $m[0];
            }
            $value = trim((string) $vars[$key]);
            if ($value === '') {
                $fallback = $m[2] ?? '';
                return $html ? $fallback : html_entity_decode($fallback, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
            return $html ? nl2br(e($value), false) : $value;
        }, $template);
    }
}
