<?php
declare(strict_types=1);

/** Session, login, CSRF and flash-message helpers for the admin area. */
final class Auth
{
    private const MAX_ATTEMPTS = 5;      // failed logins allowed...
    private const WINDOW_MIN = 15;       // ...per IP within this many minutes

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') === '443');
        session_name('mahfouz_admin');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function user(): ?array
    {
        if (empty($_SESSION['admin_id'])) {
            return null;
        }
        static $user = null;
        if ($user === null) {
            $user = Admin::find((int)$_SESSION['admin_id']) ?: null;
            // Deleted or deactivated accounts are signed out on their next click.
            if ($user === null || empty($user['active'])) {
                $user = null;
                unset($_SESSION['admin_id']);
            }
        }
        return $user;
    }

    /** Does the signed-in admin have this permission? */
    public static function can(string $permission): bool
    {
        $u = self::user();
        return $u !== null && Admin::has($u, $permission);
    }

    public static function login(array $admin): void
    {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        Admin::touchLogin((int)$admin['id']);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function ip(): string
    {
        return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
    }

    public static function tooManyAttempts(): bool
    {
        $st = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at > (NOW() - INTERVAL ' . self::WINDOW_MIN . ' MINUTE)');
        $st->execute([self::ip()]);
        return (int)$st->fetchColumn() >= self::MAX_ATTEMPTS;
    }

    public static function recordFailedAttempt(): void
    {
        db()->prepare('INSERT INTO login_attempts (ip) VALUES (?)')->execute([self::ip()]);
        db()->exec('DELETE FROM login_attempts WHERE created_at < (NOW() - INTERVAL 1 DAY)');
    }

    public static function clearAttempts(): void
    {
        db()->prepare('DELETE FROM login_attempts WHERE ip = ?')->execute([self::ip()]);
    }

    // ---- CSRF ---------------------------------------------------------------
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::csrfToken()) . '">';
    }

    public static function checkCsrf(): void
    {
        $sent = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!is_string($sent) || !hash_equals(self::csrfToken(), $sent)) {
            http_response_code(419);
            exit('Your session expired. Please go back, refresh the page and try again.');
        }
    }

    // ---- Flash messages -----------------------------------------------------
    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function takeFlash(): array
    {
        $f = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $f;
    }
}
