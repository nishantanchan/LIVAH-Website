<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\EmailService;

/** The "Unsubscribe" link at the bottom of marketing emails. */
final class UnsubscribeController extends Controller
{
    public function show(): void
    {
        $email = $this->queryString('e', 190);
        $valid = EmailService::validUnsubscribe($email, $this->queryString('t', 64));
        $this->view('pages/unsubscribe', [
            'title' => 'Unsubscribe',
            'email' => $email,
            'token' => $this->queryString('t', 64),
            'valid' => $valid,
            'done'  => $valid && EmailService::isUnsubscribed($email),
        ]);
    }

    /** A button press is required, so email scanners that open links can't unsubscribe people by accident. */
    public function confirm(): void
    {
        $email = mb_substr(trim((string) ($_POST['e'] ?? '')), 0, 190);
        $valid = EmailService::validUnsubscribe($email, (string) ($_POST['t'] ?? ''));
        if ($valid) {
            EmailService::unsubscribe($email);
        }
        $this->view('pages/unsubscribe', ['title' => 'Unsubscribe', 'email' => $email, 'token' => '', 'valid' => $valid, 'done' => $valid]);
    }
}
