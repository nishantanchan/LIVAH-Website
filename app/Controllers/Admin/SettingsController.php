<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Response;
use App\Core\Session;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\Admin;
use App\Models\Setting;

final class SettingsController extends Controller
{
    private const RULES = [
        'contact_email'   => 'email|max:190',
        'notify_email'    => 'email|max:190',
        'contact_phone'   => 'phone|max:25',
        'whatsapp_number' => 'digits|max:15',
        'contact_address' => 'max:300',
        'hero_title'      => 'max:120',
        'hero_subtitle'   => 'max:300',
        'instagram_url'   => 'url|max:300',
        'linkedin_url'    => 'url|max:300',
    ];

    public function edit(): void
    {
        $this->view('admin/settings/edit', [
            'title'    => 'Settings',
            'fields'   => Setting::FIELDS,
            'settings' => Setting::all(),
        ], 'admin');
    }

    public function update(): void
    {
        $v = Validator::make($_POST, self::RULES, Setting::FIELDS);
        if ($v->fails()) {
            Response::withErrors($v->errors(), 'admin/settings');
        }
        foreach ($v->validated() as $key => $value) {
            Setting::set($key, (string) $value);
        }

        $upload = Uploader::files('hero_image')[0] ?? null;
        if ($upload) {
            try {
                $old = Setting::get('hero_image');
                Setting::set('hero_image', Uploader::image($upload, 'site'));
                Uploader::delete($old);
            } catch (\RuntimeException $e) {
                Response::withErrors(['hero_image' => $e->getMessage()], 'admin/settings');
            }
        }

        Session::flash('success', 'Settings saved.');
        Response::redirect('admin/settings');
    }

    public function password(): void
    {
        $admin = Auth::user();
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['password'] ?? '');

        $errors = [];
        if (!$admin || !password_verify($current, $admin['password_hash'])) {
            $errors['current_password'] = 'Your current password is incorrect.';
        }
        if (mb_strlen($new) < 10 || mb_strlen($new) > 200) {
            $errors['password'] = 'The new password must be at least 10 characters.';
        } elseif ($new !== ($_POST['password_confirmation'] ?? null)) {
            $errors['password_confirmation'] = 'The passwords do not match.';
        }
        if ($errors) {
            Response::withErrors($errors, 'admin/settings');
        }

        Admin::updatePassword((int) $admin['id'], $new);
        Session::flash('success', 'Password changed.');
        Response::redirect('admin/settings');
    }
}
