<?php
/**
 * Admin front controller. Every admin page goes through here: /admin/?r=<route>
 */
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');

Auth::start();

try {
    db();
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Admin DB error: ' . $e->getMessage());
    View::render('admin/db_error', ['error' => config('debug') ? $e->getMessage() : null], null);
    exit;
}

$route  = trim((string)($_GET['r'] ?? 'dashboard'), '/');
$method = $_SERVER['REQUEST_METHOD'];

// [route, method] => [Controller, action, requires login, permission needed (null = any signed-in admin)]
$routes = [
    'setup GET'              => ['AuthController', 'setupForm', false, null],
    'setup POST'             => ['AuthController', 'setup', false, null],
    'login GET'              => ['AuthController', 'loginForm', false, null],
    'login POST'             => ['AuthController', 'login', false, null],
    'logout POST'            => ['AuthController', 'logout', true, null],

    'dashboard GET'          => ['DashboardController', 'index', true, null],

    'clients GET'            => ['ClientsController', 'index', true, 'clients.manage'],
    'clients/store POST'     => ['ClientsController', 'store', true, 'clients.manage'],
    'clients/update POST'    => ['ClientsController', 'update', true, 'clients.manage'],
    'clients/toggle POST'    => ['ClientsController', 'toggle', true, 'clients.manage'],
    'clients/delete POST'    => ['ClientsController', 'delete', true, 'clients.manage'],
    'clients/reorder POST'   => ['ClientsController', 'reorder', true, 'clients.manage'],

    'stats GET'              => ['StatsController', 'index', true, 'stats.manage'],
    'stats POST'             => ['StatsController', 'save', true, 'stats.manage'],

    'requests GET'           => ['RequestsController', 'index', true, 'requests.view'],
    'requests/show GET'      => ['RequestsController', 'show', true, 'requests.view'],
    'requests/status POST'   => ['RequestsController', 'status', true, 'requests.manage'],
    'requests/reply POST'    => ['RequestsController', 'reply', true, 'requests.reply'],
    'requests/note POST'     => ['RequestsController', 'note', true, 'requests.manage'],

    'users GET'              => ['UsersController', 'index', true, 'users.manage'],
    'users/store POST'       => ['UsersController', 'store', true, 'users.manage'],
    'users/update POST'      => ['UsersController', 'update', true, 'users.manage'],
    'users/password POST'    => ['UsersController', 'password', true, 'users.manage'],
    'users/delete POST'      => ['UsersController', 'delete', true, 'users.manage'],

    'settings GET'           => ['SettingsController', 'index', true, null],
    'settings/profile POST'  => ['SettingsController', 'profile', true, null],
    'settings/password POST' => ['SettingsController', 'password', true, null],
];

// First run: no admin account yet → go to setup.
if (Admin::count() === 0 && strpos($route, 'setup') !== 0) {
    redirect('setup');
}

$match = $routes["$route $method"] ?? null;
if ($match === null) {
    http_response_code(404);
    if (Auth::user()) {
        View::render('admin/not_found', ['title' => 'Not found', 'active' => '']);
    } else {
        redirect('login');
    }
    exit;
}

[$controller, $action, $needsAuth, $permission] = $match;

if ($needsAuth && !Auth::user()) {
    redirect('login');
}
if ($method === 'POST') {
    Auth::checkCsrf();
}
if ($permission !== null && !Auth::can($permission)) {
    http_response_code(403);
    if ($method === 'POST' && strpos($route, 'reorder') !== false) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'message' => 'Not allowed']);
        exit;
    }
    View::render('admin/forbidden', ['title' => 'No access', 'active' => '']);
    exit;
}

(new $controller())->$action();

/** Redirect to an admin route and stop. */
function redirect(string $route, array $query = []): void
{
    header('Location: ' . url($route, $query));
    exit;
}

/** URL of an admin route. */
function url(string $route, array $query = []): string
{
    static $base = null;
    if ($base === null) {
        $base = rtrim(str_replace('\\', '/',dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
    }
    return $base . '?' . http_build_query(['r' => $route] + $query);
}
