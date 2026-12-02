<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Mailer;
use App\Core\RateLimiter;
use App\Core\Response;
use App\Core\Validator;
use App\Core\View;
use App\Models\Enquiry;

/**
 * One place that handles every customer form (product enquiry, customisation, contact):
 * spam checks, validation, saving and the notification email to the LIVAH team.
 * The team replies from Outlook; the email's Reply-To is the customer.
 */
final class EnquiryService
{
    public const PROJECT_TYPES = ['Hotel', 'Resort', 'Restaurant', 'Commercial / Corporate', 'Other'];

    private const RULES = [
        'name'         => 'required|max:120',
        'company'      => 'max:150',
        'email'        => 'required|email|max:190',
        'phone'        => 'phone|max:25',
        'project_type' => 'max:60',
        'message'      => 'max:5000',
    ];

    private const RATE_BUCKET = 'enquiry';
    private const RATE_MAX = 5;          // submissions...
    private const RATE_WINDOW = 900;     // ...per 15 minutes per IP

    /**
     * Validate and save the submitted form, then notify the team.
     * On failure this redirects back with errors and never returns.
     */
    public static function submit(string $type, array $items = [], bool $messageRequired = false): int
    {
        // Honeypot: real visitors never fill the hidden "website" field.
        if (trim((string) ($_POST['website'] ?? '')) !== '') {
            Response::redirect('enquiry/thank-you');
        }

        if (RateLimiter::tooMany(self::RATE_BUCKET, self::RATE_MAX, self::RATE_WINDOW)) {
            Response::withErrors(['form' => 'Too many requests. Please wait a few minutes and try again.']);
        }

        $rules = self::RULES;
        $rules['project_type'] .= '|in:' . implode(',', self::PROJECT_TYPES);
        if ($messageRequired) {
            $rules['message'] = 'required|min:10|' . $rules['message'];
        }

        $v = Validator::make($_POST, $rules, ['project_type' => 'Project type']);
        if ($v->fails()) {
            Response::withErrors($v->errors());
        }

        RateLimiter::hit(self::RATE_BUCKET);
        $data = $v->validated() + ['type' => $type];
        $id = Enquiry::store($data, $items);

        self::notify($id, $data, $items);
        return $id;
    }

    private static function notify(int $id, array $data, array $items): void
    {
        $to = setting('notify_email', setting('contact_email', (string) config('mail.from_address')));
        $subject = sprintf('%s #%d from %s', Enquiry::TYPES[$data['type']], $id, $data['name']);
        $html = View::capture('emails/enquiry', ['id' => $id, 'enquiry' => $data, 'items' => $items]);
        Mailer::send($to, $subject, $html, $data['email'], $data['name']);
    }
}
