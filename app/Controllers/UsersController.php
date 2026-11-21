<?php
declare(strict_types=1);

/** Super admins manage who can sign in and what each admin may do. */
final class UsersController
{
    public function index(): void
    {
        View::render('admin/users', [
            'title'  => 'Users & permissions',
            'active' => 'users',
            'users'  => Admin::all(),
            'me'     => (int)Auth::user()['id'],
        ]);
    }

    public function store(): void
    {
        [$name, $email, $role, $perms] = $this->input();
        $pass = (string)($_POST['password'] ?? '');

        if ($error = $this->validate($name, $email)) {
            Auth::flash('error', $error);
            redirect('users');
        }
        if (mb_strlen($pass) < 10) {
            Auth::flash('error', 'The temporary password must be at least 10 characters.');
            redirect('users');
        }
        if ($role === 'admin' && !$perms) {
            Auth::flash('error', 'Choose at least one permission for this admin.');
            redirect('users');
        }

        Admin::create($name, $email, $pass, $role, $perms);
        Auth::flash('success', "{$name} can now sign in with {$email}. Share the temporary password with them privately and ask them to change it from Account.");
        redirect('users');
    }

    public function update(): void
    {
        $user = $this->findOrBack();
        $me = (int)Auth::user()['id'];
        [$name, $email, $role, $perms] = $this->input();
        $active = !empty($_POST['active']);

        if ($error = $this->validate($name, $email, (int)$user['id'])) {
            Auth::flash('error', $error);
            redirect('users');
        }
        if ($role === 'admin' && !$perms) {
            Auth::flash('error', 'Choose at least one permission for this admin.');
            redirect('users');
        }

        // Never lock everyone out: keep at least one active super admin, and don't demote or deactivate yourself.
        $losingSuper = Admin::isSuper($user) && $user['active'] && ($role !== 'super_admin' || !$active);
        if ((int)$user['id'] === $me && ($role !== 'super_admin' || !$active)) {
            Auth::flash('error', 'You can’t remove your own super admin access or deactivate yourself. Ask another super admin.');
            redirect('users');
        }
        if ($losingSuper && Admin::activeSuperCount() <= 1) {
            Auth::flash('error', 'There must always be at least one active super admin.');
            redirect('users');
        }

        Admin::updateAccess((int)$user['id'], $name, $email, $role, $perms, $active);
        Auth::flash('success', "{$name}’s access was updated.");
        redirect('users');
    }

    public function password(): void
    {
        $user = $this->findOrBack();
        $pass = (string)($_POST['password'] ?? '');
        if (mb_strlen($pass) < 10) {
            Auth::flash('error', 'The new password must be at least 10 characters.');
            redirect('users');
        }
        Admin::setPassword((int)$user['id'], $pass);
        Auth::flash('success', "{$user['name']}’s password was reset. Share it with them privately.");
        redirect('users');
    }

    public function delete(): void
    {
        $user = $this->findOrBack();
        if ((int)$user['id'] === (int)Auth::user()['id']) {
            Auth::flash('error', 'You can’t delete your own account.');
            redirect('users');
        }
        if (Admin::isSuper($user) && $user['active'] && Admin::activeSuperCount() <= 1) {
            Auth::flash('error', 'There must always be at least one active super admin.');
            redirect('users');
        }
        Admin::delete((int)$user['id']);
        Auth::flash('success', "{$user['name']} was removed and can no longer sign in. Their past replies and notes stay in the request history.");
        redirect('users');
    }

    /** @return array{0:string,1:string,2:string,3:string[]} */
    private function input(): array
    {
        $name  = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 100);
        $email = trim((string)($_POST['email'] ?? ''));
        $role  = ($_POST['role'] ?? '') === 'super_admin' ? 'super_admin' : 'admin';
        $perms = array_values(array_intersect((array)($_POST['permissions'] ?? []), array_keys(Admin::PERMISSIONS)));
        return [$name, $email, $role, $role === 'super_admin' ? [] : $perms];
    }

    private function validate(string $name, string $email, int $exceptId = 0): ?string
    {
        if ($name === '') return 'Please enter the person’s name.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return 'Please enter a valid email address.';
        if (Admin::emailTaken($email, $exceptId)) return 'Another account already uses that email address.';
        return null;
    }

    private function findOrBack(): array
    {
        $user = Admin::find((int)($_POST['id'] ?? 0));
        if (!$user) {
            Auth::flash('error', 'That account no longer exists.');
            redirect('users');
        }
        return $user;
    }
}
