<?php
declare(strict_types=1);

/** Numbers shown in the stats band (Clients, Cases, Hours...). */
final class Stat
{
    public static function all(): array
    {
        return db()->query('SELECT * FROM stats ORDER BY sort_order, id')->fetchAll();
    }

    /**
     * Replace all stats with the submitted rows (keeps ids where given).
     * @param array<int, array{id?:int,label:string,value:int,suffix:string}> $rows
     */
    public static function saveAll(array $rows): void
    {
        $pdo = db();
        $pdo->beginTransaction();
        $keep = [];
        $upd = $pdo->prepare('UPDATE stats SET label = ?, value = ?, suffix = ?, sort_order = ? WHERE id = ?');
        $ins = $pdo->prepare('INSERT INTO stats (label, value, suffix, sort_order) VALUES (?, ?, ?, ?)');
        foreach (array_values($rows) as $i => $r) {
            if (!empty($r['id'])) {
                $upd->execute([$r['label'], $r['value'], $r['suffix'], $i + 1, (int)$r['id']]);
                $keep[] = (int)$r['id'];
            } else {
                $ins->execute([$r['label'], $r['value'], $r['suffix'], $i + 1]);
                $keep[] = (int)$pdo->lastInsertId();
            }
        }
        if ($keep) {
            $in = implode(',', array_fill(0, count($keep), '?'));
            $pdo->prepare("DELETE FROM stats WHERE id NOT IN ($in)")->execute($keep);
        } else {
            $pdo->exec('DELETE FROM stats');
        }
        $pdo->commit();
    }
}
