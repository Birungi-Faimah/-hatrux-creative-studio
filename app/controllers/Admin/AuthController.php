<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\AdminUser;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (AdminUser::check()) {
            redirect('/admin');
        }
        $this->view('admin/login', [
            'title'    => 'Admin Sign In',
            'authPage' => true,
        ], 'layouts/admin');
    }

    public function login(): void
    {
        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (!Csrf::verify($_POST['_token'] ?? null)) {
            Session::flash('error', 'Your session expired. Please try again.');
            redirect('/admin/login');
        }

        if ($email === '' || $password === '') {
            Session::flash('error', 'Please enter both your email and password.');
            redirect('/admin/login');
        }

        if (AdminUser::attempt($email, $password)) {
            Session::flash('success', 'Welcome back, ' . AdminUser::name() . '.');
            redirect('/admin');
        }

        Session::flash('error', 'Those credentials do not match our records.');
        redirect('/admin/login');
    }

    public function logout(): void
    {
        AdminUser::logout();
        Session::flash('success', 'You have been signed out.');
        redirect('/admin/login');
    }
}
