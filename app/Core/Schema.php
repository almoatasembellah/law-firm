<?php
declare(strict_types=1);

/**
 * Creates the database tables the first time the site connects, and seeds the
 * current client logos and stats so the page looks the same as before.
 */
final class Schema
{
    private const VERSION = 2;

    public static function ensure(PDO $pdo): void
    {
        $pdo->exec('CREATE TABLE IF NOT EXISTS settings (
            name  VARCHAR(64) PRIMARY KEY,
            value TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $v = (int)$pdo->query("SELECT value FROM settings WHERE name = 'schema_version'")->fetchColumn();
        if ($v >= self::VERSION) {
            return;
        }
        if ($v === 0) {
            self::createV1($pdo);
        }
        if ($v < 2) {
            self::migrateV2($pdo);
        }

        $pdo->prepare("REPLACE INTO settings (name, value) VALUES ('schema_version', ?)")
            ->execute([(string)self::VERSION]);
    }

    /** v2: roles and per-user permissions. Existing accounts become super admins. */
    private static function migrateV2(PDO $pdo): void
    {
        $cols = $pdo->query('SHOW COLUMNS FROM admins')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('role', $cols, true)) {
            $pdo->exec("ALTER TABLE admins ADD COLUMN role ENUM('super_admin','admin') NOT NULL DEFAULT 'admin' AFTER password_hash");
            $pdo->exec("UPDATE admins SET role = 'super_admin'");
        }
        if (!in_array('permissions', $cols, true)) {
            $pdo->exec("ALTER TABLE admins ADD COLUMN permissions VARCHAR(255) NOT NULL DEFAULT '' AFTER role");
        }
        if (!in_array('active', $cols, true)) {
            $pdo->exec('ALTER TABLE admins ADD COLUMN active TINYINT(1) NOT NULL DEFAULT 1 AFTER permissions');
        }
    }

    private static function createV1(PDO $pdo): void
    {

        $pdo->exec('CREATE TABLE IF NOT EXISTS admins (
            id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name          VARCHAR(100) NOT NULL,
            email         VARCHAR(150) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            last_login_at DATETIME NULL,
            created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $pdo->exec('CREATE TABLE IF NOT EXISTS login_attempts (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            ip         VARCHAR(45) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX (ip, created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $pdo->exec('CREATE TABLE IF NOT EXISTS clients (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name       VARCHAR(150) NOT NULL,
            image      VARCHAR(255) NOT NULL,
            sort_order INT NOT NULL DEFAULT 0,
            visible    TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $pdo->exec('CREATE TABLE IF NOT EXISTS stats (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            label      VARCHAR(60) NOT NULL,
            value      INT UNSIGNED NOT NULL DEFAULT 0,
            suffix     VARCHAR(8) NOT NULL DEFAULT \'\',
            sort_order INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $pdo->exec("CREATE TABLE IF NOT EXISTS requests (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name       VARCHAR(100) NOT NULL,
            email      VARCHAR(150) NOT NULL,
            subject    VARCHAR(150) NOT NULL,
            message    TEXT NOT NULL,
            status     ENUM('pending','in_review','handled') NOT NULL DEFAULT 'pending',
            ip         VARCHAR(45) NULL,
            email_sent TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX (status, created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS request_activity (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            request_id INT UNSIGNED NOT NULL,
            admin_id   INT UNSIGNED NULL,
            type       ENUM('note','reply','status') NOT NULL,
            body       TEXT NOT NULL,
            email_sent TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX (request_id, created_at),
            FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        self::seed($pdo);
    }

    private static function seed(PDO $pdo): void
    {
        if ((int)$pdo->query('SELECT COUNT(*) FROM clients')->fetchColumn() === 0) {
            $logos = [
                ['Egyptian Equestrian Federation', 'assets/img/clients/elaosboa01268 (1).jpg'],
                ['Egyptian Handball Federation', 'assets/img/clients/egyptian-handball-federation.jpg'],
                ['Egyptian Football Association — Cairo Branch', 'assets/img/clients/efa-cairo-branch.jpg'],
                ['Aviation Club', 'assets/img/clients/aviation-club.jpg'],
                ['FedEx', 'assets/img/clients/fedex.png'],
                ['Nas', 'assets/img/clients/NIS.jpeg.jpg'],
            ];
            $st = $pdo->prepare('INSERT INTO clients (name, image, sort_order) VALUES (?, ?, ?)');
            foreach ($logos as $i => [$name, $img]) {
                $st->execute([$name, $img, $i + 1]);
            }
        }

        if ((int)$pdo->query('SELECT COUNT(*) FROM stats')->fetchColumn() === 0) {
            $stats = [
                ['Clients', 2257, '+'],
                ['Cases', 896, '+'],
                ['Hours of support', 39832, ''],
                ['Team members', 16, ''],
            ];
            $st = $pdo->prepare('INSERT INTO stats (label, value, suffix, sort_order) VALUES (?, ?, ?, ?)');
            foreach ($stats as $i => [$label, $value, $suffix]) {
                $st->execute([$label, $value, $suffix, $i + 1]);
            }
        }
    }
}
