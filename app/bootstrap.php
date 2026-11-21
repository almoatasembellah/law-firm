<?php
/**
 * Loads config, the database connection, models and shared helpers.
 * Included by the public page, the contact form and the admin front controller.
 */

declare(strict_types=1);

define('APP_DIR', __DIR__);
define('ROOT_DIR', dirname(__DIR__));

$GLOBALS['config'] = require APP_DIR . '/config.php';

if (config('debug')) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

date_default_timezone_set('Africa/Cairo');
mb_internal_encoding('UTF-8');

spl_autoload_register(function (string $class): void {
    foreach (['Models', 'Controllers', 'Core'] as $dir) {
        $file = APP_DIR . "/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

function config(string $key, $default = null)
{
    return $GLOBALS['config'][$key] ?? $default;
}

/** Shared PDO connection. Creates the tables on first use. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', config('db_host'), config('db_name'));
        $pdo = new PDO($dsn, config('db_user'), config('db_pass'), [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        Schema::ensure($pdo);
    }
    return $pdo;
}

/** HTML-escape for output. */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Format a stored datetime for display. */
function fmt_date(?string $dt, string $format = 'j M Y, g:i A'): string
{
    return $dt ? date($format, strtotime($dt)) : '';
}

/** Human "3 hours ago" style text. */
function time_ago(string $dt): string
{
    $diff = time() - strtotime($dt);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' h ago';
    if ($diff < 604800) return floor($diff / 86400) . ' d ago';
    return fmt_date($dt, 'j M Y');
}

/** Coloured pill for a request status. */
function status_badge(string $status): string
{
    $label = ContactRequest::STATUSES[$status] ?? $status;
    return '<span class="badge-status is-' . e($status) . '">' . e($label) . '</span>';
}
