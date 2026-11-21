<?php
declare(strict_types=1);

/** Client logos shown in the "Trusted by" marquee. */
final class Client
{
    public static function all(): array
    {
        return db()->query('SELECT * FROM clients ORDER BY sort_order, id')->fetchAll();
    }

    public static function visible(): array
    {
        return db()->query('SELECT name, image FROM clients WHERE visible = 1 ORDER BY sort_order, id')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = db()->prepare('SELECT * FROM clients WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function create(string $name, string $image): void
    {
        $next = (int)db()->query('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM clients')->fetchColumn();
        db()->prepare('INSERT INTO clients (name, image, sort_order) VALUES (?, ?, ?)')
            ->execute([$name, $image, $next]);
    }

    public static function update(int $id, string $name, ?string $image, bool $visible): void
    {
        if ($image !== null) {
            db()->prepare('UPDATE clients SET name = ?, image = ?, visible = ? WHERE id = ?')
                ->execute([$name, $image, (int)$visible, $id]);
        } else {
            db()->prepare('UPDATE clients SET name = ?, visible = ? WHERE id = ?')
                ->execute([$name, (int)$visible, $id]);
        }
    }

    public static function setVisible(int $id, bool $visible): void
    {
        db()->prepare('UPDATE clients SET visible = ? WHERE id = ?')->execute([(int)$visible, $id]);
    }

    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM clients WHERE id = ?')->execute([$id]);
    }

    /** @param int[] $ids in the new display order */
    public static function reorder(array $ids): void
    {
        $pdo = db();
        $pdo->beginTransaction();
        $st = $pdo->prepare('UPDATE clients SET sort_order = ? WHERE id = ?');
        foreach (array_values($ids) as $i => $id) {
            $st->execute([$i + 1, (int)$id]);
        }
        $pdo->commit();
    }
}
