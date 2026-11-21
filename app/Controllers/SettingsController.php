<?php
declare(strict_types=1);

final class SettingsController
{
    public function index(): void
    {
        View::render('admin/settings', [
            'title'  => 'Account',
            'active' => 'settings',
            'admin'  => Auth::user(),
        ]);
    }

    public function profile(): void
    {
        $name  = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 100);
        $email = trim((string)($_POST['email'] ?? ''));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Auth::flash('error', 'Please enter your name and a valid email address.');
            redirect('settings');
        }
        try {
            Admin::updateProfile((int)Auth::user()['id'], $name, $email);
            Auth::flash('success', 'Your profile was updated.');
        } catch (PDOException $e) {
            Auth::flash('error', 'That email address is already in use.');
        }
        redirect('settings');
    }

    public function password(): void
    {
        $id = (int)Auth::user()['id'];
        $current = (string)($_POST['current'] ?? '');
        $new     = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['password_confirm'] ?? '');

        if (!Admin::verifyPassword($id, $current)) {
            Auth::flash('error', 'Your current password is incorrect.');
        } elseif (mb_strlen($new) < 10) {
            Auth::flash('error', 'The new password must be at least 10 characters.');
        } elseif ($new !== $confirm) {
            Auth::flash('error', 'The new passwords do not match.');
        } else {
            Admin::setPassword($id, $new);
            session_regenerate_id(true);
            Auth::flash('success', 'Your password was changed.');
        }
        redirect('settings');
    }
}
