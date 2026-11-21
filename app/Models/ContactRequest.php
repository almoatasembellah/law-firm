<?php
declare(strict_types=1);

/** Messages sent through the website contact form, plus their activity log. */
final class ContactRequest
{
    public const STATUSES = [
        'pending'   => 'Pending',
        'in_review' => 'In review',
        'handled'   => 'Handled',
    ];

    public static function create(array $d): int
    {
        db()->prepare('INSERT INTO requests (name, email, subject, message, ip) VALUES (?, ?, ?, ?, ?)')
            ->execute([$d['name'], $d['email'], $d['subject'], $d['message'], $d['ip'] ?? null]);
        return (int)db()->lastInsertId();
    }

    public static function markEmailed(int $id): void
    {
        db()->prepare('UPDATE requests SET email_sent = 1 WHERE id = ?')->execute([$id]);
    }

    public static function find(int $id): ?array
    {
        $st = db()->prepare('SELECT * FROM requests WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function counts(): array
    {
        $out = array_fill_keys(array_keys(self::STATUSES), 0);
        foreach (db()->query('SELECT status, COUNT(*) n FROM requests GROUP BY status') as $r) {
            $out[$r['status']] = (int)$r['n'];
        }
        $out['all'] = array_sum($out);
        return $out;
    }

    /** @return array{rows: array, total: int} */
    public static function search(?string $status, string $q, int $page, int $perPage = 20): array
    {
        $where = [];
        $args = [];
        if ($status !== null && isset(self::STATUSES[$status])) {
            $where[] = 'status = ?';
            $args[] = $status;
        }
        if ($q !== '') {
            $where[] = '(name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)';
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $q) . '%';
            array_push($args, $like, $like, $like, $like);
        }
        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $st = db()->prepare("SELECT COUNT(*) FROM requests $sqlWhere");
        $st->execute($args);
        $total = (int)$st->fetchColumn();

        $offset = max(0, ($page - 1) * $perPage);
        $st = db()->prepare("SELECT id, name, email, subject, LEFT(message, 160) AS excerpt, status, created_at
                             FROM requests $sqlWhere ORDER BY created_at DESC, id DESC LIMIT $perPage OFFSET $offset");
        $st->execute($args);
        return ['rows' => $st->fetchAll(), 'total' => $total];
    }

    public static function latest(int $n = 5): array
    {
        return db()->query('SELECT id, name, subject, status, created_at FROM requests ORDER BY created_at DESC, id DESC LIMIT ' . (int)$n)->fetchAll();
    }

    public static function setStatus(int $id, string $status, int $adminId): void
    {
        $old = self::find($id);
        if (!$old || !isset(self::STATUSES[$status]) || $old['status'] === $status) {
            return;
        }
        db()->prepare('UPDATE requests SET status = ? WHERE id = ?')->execute([$status, $id]);
        self::log($id, $adminId, 'status', self::STATUSES[$old['status']] . ' → ' . self::STATUSES[$status]);
    }

    public static function log(int $requestId, ?int $adminId, string $type, string $body, bool $emailSent = false): void
    {
        db()->prepare('INSERT INTO request_activity (request_id, admin_id, type, body, email_sent) VALUES (?, ?, ?, ?, ?)')
            ->execute([$requestId, $adminId, $type, $body, (int)$emailSent]);
        db()->prepare('UPDATE requests SET updated_at = NOW() WHERE id = ?')->execute([$requestId]);
    }

    public static function activity(int $requestId): array
    {
        $st = db()->prepare('SELECT a.*, ad.name AS admin_name FROM request_activity a
                             LEFT JOIN admins ad ON ad.id = a.admin_id
                             WHERE a.request_id = ? ORDER BY a.created_at, a.id');
        $st->execute([$requestId]);
        return $st->fetchAll();
    }
}
