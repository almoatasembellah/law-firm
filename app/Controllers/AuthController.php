<?php
declare(strict_types=1);

final class AuthController
{
    public function setupForm(): void
    {
        if (Admin::count() > 0) {
            redirect('login');
        }
        View::render('admin/setup', ['title' => 'Create admin account', 'old' => [], 'errors' => []], 'admin/auth_layout');
    }

    public function setup(): void
    {
        if (Admin::count() > 0) {
            redirect('login');
        }
        $name  = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $pass  = (string)($_POST['password'] ?? '');
        $pass2 = (string)($_POST['password_confirm'] ?? '');

        $errors = [];
        if ($name === '') $errors['name'] = 'Please enter your name.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
        if (mb_strlen($pass) < 10) $errors['password'] = 'Use at least 10 characters.';
        elseif ($pass !== $pass2) $errors['password_confirm'] = 'The two passwords do not match.';

        if ($errors) {
            View::render('admin/setup', ['title' => 'Create admin account', 'old' => compact('name', 'email'), 'errors' => $errors], 'admin/auth_layout');
            return;
        }

        $id = Admin::create($name, $email, $pass, 'super_admin');
        Auth::login(Admin::find($id));
        Auth::flash('success', 'Your admin account is ready. Welcome!');
        redirect('dashboard');
    }

    public function loginForm(): void
    {
        if (Auth::user()) {
            redirect('dashboard');
        }
        View::render('admin/login', ['title' => 'Sign in', 'email' => '', 'error' => null], 'admin/auth_layout');
    }

    public function login(): void
    {
        $email = trim((string)($_POST['email'] ?? ''));
        $pass  = (string)($_POST['password'] ?? '');

        if (Auth::tooManyAttempts()) {
            $error = 'Too many failed attempts. Please wait 15 minutes and try again.';
        } elseif (($admin = Admin::attempt($email, $pass)) && empty($admin['active'])) {
            $error = 'This account has been deactivated. Please contact the super admin.';
        } elseif ($admin) {
            Auth::clearAttempts();
            Auth::login($admin);
            redirect('dashboard');
        } else {
            Auth::recordFailedAttempt();
            usleep(400000);
            $error = 'The email or password is incorrect.';
        }
        View::render('admin/login', ['title' => 'Sign in', 'email' => $email, 'error' => $error], 'admin/auth_layout');
    }

    public function logout(): void
    {
        Auth::logout();
        Auth::start();
        Auth::flash('success', 'You have been signed out.');
        redirect('login');
    }
}
