<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\RateLimiter;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Admin;

final class AuthController extends Controller
{
    private const LOGIN_MAX = 5;
    private const LOGIN_WINDOW = 900;

    public function loginForm(): void
    {
        if (Auth::check()) {
            Response::redirect('admin');
        }
        if (Admin::count() === 0) {
            Response::redirect('admin/setup');
        }
        $this->view('admin/login', ['title' => 'Sign in'], 'auth');
    }

    public function login(): void
    {
        if (RateLimiter::tooMany('login', self::LOGIN_MAX, self::LOGIN_WINDOW)) {
            Response::withErrors(['form' => 'Too many sign-in attempts. Please wait 15 minutes.'], 'admin/login');
        }

        $email = is_string($_POST['email'] ?? null) ? $_POST['email'] : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        if (!Auth::attempt($email, $password)) {
            RateLimiter::hit('login');
            Response::withErrors(['form' => 'The email or password is incorrect.'], 'admin/login');
        }

        RateLimiter::clear('login');
        Response::redirect('admin');
    }

    public function logout(): void
    {
        Auth::logout();
        Response::redirect('admin/login');
    }

    /** First-run: create the first admin account. Disabled once any admin exists. */
    public function setupForm(): void
    {
        if (Admin::count() > 0) {
            Response::redirect('admin/login');
        }
        $this->view('admin/setup', ['title' => 'Create admin account'], 'auth');
    }

    public function setup(): void
    {
        if (Admin::count() > 0) {
            Response::redirect('admin/login');
        }

        $v = Validator::make($_POST, [
            'name'     => 'required|max:100',
            'email'    => 'required|email|max:190',
            'password' => 'required|min:10|max:200',
        ]);
        $errors = $v->errors();
        if (($_POST['password'] ?? '') !== ($_POST['password_confirmation'] ?? null)) {
            $errors['password_confirmation'] = 'The passwords do not match.';
        }
        if ($errors) {
            Response::withErrors($errors, 'admin/setup');
        }

        $data = $v->validated();
        $id = Admin::register($data['name'], $data['email'], $_POST['password']);
        Auth::login($id);
        Session::flash('success', 'Welcome! Your admin account is ready.');
        Response::redirect('admin');
    }
}
