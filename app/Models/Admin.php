<?php
declare(strict_types=1);

/** Admin panel accounts, their role and what they are allowed to do. */
final class Admin
{
    public const ROLES = [
        'super_admin' => 'Super admin',
        'admin'       => 'Admin',
    ];

    /** Permissions a super admin can hand out. Super admins always have all of them. */
    public const PERMISSIONS = [
        'requests.view'   => ['View requests', 'See the Requests inbox and open messages.'],
        'requests.reply'  => ['Reply to clients', 'Send email replies from the dashboard.'],
        'requests.manage' => ['Manage requests', 'Change status and add internal notes.'],
        'clients.manage'  => ['Manage client logos', 'Add, edit, hide, delete and reorder logos.'],
        'stats.manage'    => ['Edit numbers', 'Change the numbers shown on the website.'],
    ];

    private const COLUMNS = 'id, name, email, role, permissions, active, last_login_at, created_at';

    public static function count(): int
    {
        return (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    }

    public static function all(): array
    {
        return db()->query('SELECT ' . self::COLUMNS . " FROM admins ORDER BY role = 'super_admin' DESC, name")->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = db()->prepare('SELECT ' . self::COLUMNS . ' FROM admins WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function emailTaken(string $email, int $exceptId = 0): bool
    {
        $st = db()->prepare('SELECT COUNT(*) FROM admins WHERE email = ? AND id <> ?');
        $st->execute([mb_strtolower(trim($email)), $exceptId]);
        return (int)$st->fetchColumn() > 0;
    }

    /** Number of active super admins (there must always be at least one). */
    public static function activeSuperCount(): int
    {
        return (int)db()->query("SELECT COUNT(*) FROM admins WHERE role = 'super_admin' AND active = 1")->fetchColumn();
    }

    /** Returns the admin row when email + password match an active account, otherwise null. */
    public static function attempt(string $email, string $password): ?array
    {
        $st = db()->prepare('SELECT * FROM admins WHERE email = ?');
        $st->execute([mb_strtolower(trim($email))]);
        $row = $st->fetch();
        if (!$row || !password_verify($password, $row['password_hash'])) {
            return null;
        }
        if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
            self::setPassword((int)$row['id'], $password);
        }
        return $row;
    }

    public static function create(string $name, string $email, string $password, string $role = 'admin', array $permissions = []): int
    {
        db()->prepare('INSERT INTO admins (name, email, password_hash, role, permissions) VALUES (?, ?, ?, ?, ?)')
            ->execute([
                trim($name),
                mb_strtolower(trim($email)),
                password_hash($password, PASSWORD_DEFAULT),
                isset(self::ROLES[$role]) ? $role : 'admin',
                self::encodePermissions($permissions),
            ]);
        return (int)db()->lastInsertId();
    }

    public static function updateAccess(int $id, string $name, string $email, string $role, array $permissions, bool $active): void
    {
        db()->prepare('UPDATE admins SET name = ?, email = ?, role = ?, permissions = ?, active = ? WHERE id = ?')
            ->execute([trim($name), mb_strtolower(trim($email)), $role, self::encodePermissions($permissions), (int)$active, $id]);
    }

    public static function delete(int $id): void
    {
        db()->prepare('UPDATE request_activity SET admin_id = NULL WHERE admin_id = ?')->execute([$id]);
        db()->prepare('DELETE FROM admins WHERE id = ?')->execute([$id]);
    }

    public static function verifyPassword(int $id, string $password): bool
    {
        $st = db()->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $st->execute([$id]);
        $hash = $st->fetchColumn();
        return $hash && password_verify($password, $hash);
    }

    public static function setPassword(int $id, string $password): void
    {
        db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function updateProfile(int $id, string $name, string $email): void
    {
        db()->prepare('UPDATE admins SET name = ?, email = ? WHERE id = ?')
            ->execute([trim($name), mb_strtolower(trim($email)), $id]);
    }

    public static function touchLogin(int $id): void
    {
        db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?')->execute([$id]);
    }

    // ---- Permissions ---------------------------------------------------------

    public static function isSuper(array $admin): bool
    {
        return ($admin['role'] ?? '') === 'super_admin';
    }

    /** @return string[] permission keys this admin has */
    public static function permissionsOf(array $admin): array
    {
        if (self::isSuper($admin)) {
            return array_keys(self::PERMISSIONS);
        }
        return array_values(array_intersect(
            array_filter(explode(',', (string)($admin['permissions'] ?? ''))),
            array_keys(self::PERMISSIONS)
        ));
    }

    public static function has(array $admin, string $permission): bool
    {
        if ($permission === 'users.manage') {
            return self::isSuper($admin);
        }
        return in_array($permission, self::permissionsOf($admin), true);
    }

    private static function encodePermissions(array $permissions): string
    {
        $valid = array_intersect($permissions, array_keys(self::PERMISSIONS));
        // Replying or managing a request only makes sense if the admin can see requests.
        if (array_intersect($valid, ['requests.reply', 'requests.manage'])) {
            $valid[] = 'requests.view';
        }
        return implode(',', array_unique($valid));
    }
}
