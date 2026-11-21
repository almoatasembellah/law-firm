<?php
declare(strict_types=1);

final class StatsController
{
    public function index(): void
    {
        View::render('admin/stats', [
            'title'  => 'Numbers',
            'active' => 'stats',
            'stats'  => Stat::all(),
        ]);
    }

    public function save(): void
    {
        $ids     = (array)($_POST['id'] ?? []);
        $labels  = (array)($_POST['label'] ?? []);
        $values  = (array)($_POST['value'] ?? []);
        $suffix  = (array)($_POST['suffix'] ?? []);

        $rows = [];
        foreach ($labels as $i => $label) {
            $label = mb_substr(trim((string)$label), 0, 60);
            $raw = preg_replace('/[^\d]/', '', (string)($values[$i] ?? ''));
            if ($label === '' && $raw === '') {
                continue; // empty new row
            }
            if ($label === '' || $raw === '') {
                Auth::flash('error', 'Each number needs both a label and a value.');
                redirect('stats');
            }
            $rows[] = [
                'id'     => (int)($ids[$i] ?? 0),
                'label'  => $label,
                'value'  => min((int)$raw, 999999999),
                'suffix' => in_array($suffix[$i] ?? '', ['', '+', '%', 'K', 'M'], true) ? $suffix[$i] : '',
            ];
        }
        if (count($rows) > 6) {
            Auth::flash('error', 'Up to 6 numbers can be shown.');
            redirect('stats');
        }

        Stat::saveAll($rows);
        Auth::flash('success', 'The numbers were saved and are live on the site.');
        redirect('stats');
    }
}
