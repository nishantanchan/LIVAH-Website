<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Mailer;
use App\Core\Response;
use App\Core\Session;
use App\Services\EmailService;
use App\Support\EmailSchema;

/** Admin → Email → Messages: write a message, choose who gets it, and send it in batches. */
final class CampaignController extends Controller
{
    public function __construct()
    {
        EmailSchema::ensure();
    }

    public function index(): void
    {
        $this->view('admin/email/campaigns', [
            'title'     => 'Email',
            'tab'       => 'campaigns',
            'campaigns' => Database::all(
                "SELECT c.*, (SELECT COUNT(*) FROM email_queue q WHERE q.campaign_id = c.id AND q.status = 'sent') AS sent_count
                 FROM email_campaigns c ORDER BY c.id DESC LIMIT 200"
            ),
            'contactCount' => count(EmailService::contacts()),
            'usesSmtp'     => Mailer::usesSmtp(),
        ], 'admin');
    }

    public function compose(): void
    {
        $template = null;
        if ($id = $this->queryInt('template')) {
            $template = Database::one('SELECT * FROM email_templates WHERE id = ?', [$id]);
        }
        $this->view('admin/email/compose', [
            'title'      => 'Email',
            'tab'        => 'campaigns',
            'template'   => $template,
            'templates'  => Database::all('SELECT id, name FROM email_templates ORDER BY name'),
            'adminEmail' => Auth::user()['email'] ?? '',
            'usesSmtp'   => Mailer::usesSmtp(),
        ], 'admin');
    }

    public function store(): void
    {
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $body = str_replace("\r\n", "\n", trim((string) ($_POST['body'] ?? '')));
        $emails = new EmailController();
        $errors = $emails->messageErrors($subject, $body);
        $audience = $emails->audience($_POST);
        if (!$errors && !EmailService::recipients($audience)) {
            $errors['audience'] = 'Nobody matches these choices. Change who should get the message.';
        }
        if ($errors) {
            Response::withErrors($errors, 'admin/email/compose');
        }

        $id = EmailService::createCampaign($subject, $body, $audience, (string) (Auth::user()['name'] ?? ''));
        Session::flash('success', 'Sending has started. Keep this page open until it finishes.');
        Response::redirect('admin/email/campaigns/' . $id);
    }

    public function show(int $id): void
    {
        $campaign = $this->orNotFound(Database::one('SELECT * FROM email_campaigns WHERE id = ?', [$id]));
        $this->view('admin/email/campaign', [
            'title'      => 'Email',
            'tab'        => 'campaigns',
            'campaign'   => $campaign,
            'progress'   => EmailService::progress($id),
            'recipients' => Database::all('SELECT email, vars, status, error, sent_at FROM email_queue WHERE campaign_id = ? ORDER BY id LIMIT 1000', [$id]),
            'limit'      => Mailer::dailyLimit(),
            'sentToday'  => Mailer::sentToday(),
        ], 'admin');
    }

    /** Called repeatedly by the campaign page while it is open: sends the next few emails. */
    public function batch(int $id): void
    {
        $this->orNotFound(Database::one('SELECT id FROM email_campaigns WHERE id = ?', [$id]));
        @set_time_limit(120);
        Response::json(EmailService::sendBatch($id));
    }

    public function status(int $id): void
    {
        $campaign = $this->orNotFound(Database::one('SELECT * FROM email_campaigns WHERE id = ?', [$id]));
        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'pause' && $campaign['status'] === 'sending') {
            Database::run("UPDATE email_campaigns SET status = 'paused' WHERE id = ?", [$id]);
            Session::flash('success', 'Paused. You can continue later.');
        } elseif ($action === 'resume' && $campaign['status'] === 'paused') {
            Database::run("UPDATE email_campaigns SET status = 'sending' WHERE id = ?", [$id]);
            Session::flash('success', 'Sending again.');
        } elseif ($action === 'cancel' && in_array($campaign['status'], ['sending', 'paused'], true)) {
            Database::run("UPDATE email_queue SET status = 'skipped', error = 'Cancelled' WHERE campaign_id = ? AND status = 'pending'", [$id]);
            Database::run("UPDATE email_campaigns SET status = 'cancelled', finished_at = NOW() WHERE id = ?", [$id]);
            Session::flash('success', 'Cancelled. Emails already sent cannot be recalled.');
        } elseif ($action === 'retry' && in_array($campaign['status'], ['sent', 'cancelled'], true)) {
            $n = Database::run("UPDATE email_queue SET status = 'pending', error = '' WHERE campaign_id = ? AND status = 'failed'", [$id])->rowCount();
            if ($n > 0) {
                Database::run("UPDATE email_campaigns SET status = 'sending', finished_at = NULL WHERE id = ?", [$id]);
            }
            Session::flash('success', $n > 0 ? "Trying the $n failed email(s) again." : 'There are no failed emails to retry.');
        }
        Response::redirect('admin/email/campaigns/' . $id);
    }

    public function destroy(int $id): void
    {
        $campaign = $this->orNotFound(Database::one('SELECT status FROM email_campaigns WHERE id = ?', [$id]));
        if ($campaign['status'] === 'sending') {
            Session::flash('error', 'Pause or cancel the sending before deleting it.');
            Response::redirect('admin/email/campaigns/' . $id);
        }
        Database::run('DELETE FROM email_campaigns WHERE id = ?', [$id]);
        Session::flash('success', 'Message removed from the list.');
        Response::redirect('admin/email/campaigns');
    }
}
