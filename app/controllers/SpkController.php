<?php
class SpkController
{
    public function dashboard(): void { view('dashboard/index', ['title' => 'Dashboard'] + Spk::run()); }

    public function ahp(): void
    {
        if (is_post()) {
            Auth::requireAdmin();
            csrf_check();
            $allowed = array_merge(range(1, 9), array_map(fn($i) => 1 / $i, range(2, 9)));
            $ids = array_column(Spk::criteria(), 'id');
            $db = Database::pdo();
            $db->beginTransaction();
            foreach ($ids as $i => $a) {
                foreach (array_slice($ids, $i + 1) as $b) {
                    $k = (int) ($_POST['cmp'][$a][$b] ?? 0);   // positif = kiri lebih penting, negatif = kanan lebih penting
                    $value = $k > 0 ? $k : ($k < 0 ? 1 / -$k : 0);
                    if (!array_filter($allowed, fn($v) => abs($v - $value) < 1e-9)) continue;
                    Database::query('DELETE FROM comparisons WHERE (criterion_a=? AND criterion_b=?) OR (criterion_a=? AND criterion_b=?)', [$a, $b, $b, $a]);
                    Database::query('INSERT INTO comparisons (criterion_a, criterion_b, value) VALUES (?,?,?)', [$a, $b, $value]);
                }
            }
            $db->commit();
            flash('Perbandingan kriteria disimpan.');
            redirect('ahp');
        }
        view('spk/ahp', ['title' => 'Perhitungan AHP'] + Spk::run());
    }

    public function topsis(): void { view('spk/topsis', ['title' => 'Perhitungan TOPSIS'] + Spk::run()); }

    public function hasil(): void
    {
        $d = Spk::run();
        if (input('export') === 'csv' && $d['ready']) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="hasil-ranking-spk.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Peringkat', 'Kode', 'Program Studi', 'Fakultas', 'Nilai V'], ',', '"', '');
            $safe = fn($s) => preg_match('/^[=+\-@]/', (string) $s) ? "'$s" : $s;
            foreach ($d['topsis']['order'] as $pos => $i) {
                $a = $d['alts'][$i];
                fputcsv($out, [$pos + 1, $safe($a['code']), $safe($a['name']), $safe($a['faculty']), num($d['topsis']['v'][$i], 6)], ',', '"', '');
            }
            exit;
        }
        view('spk/hasil', ['title' => 'Hasil Ranking'] + $d);
    }

    public function evaluasi(): void
    {
        $d = Spk::run();
        $k = min(max(0, (int) input('k')), max(0, count($d['criteria']) - 1));
        $pct = max(-90, min(90, (float) input('pct', '20')));
        view('spk/evaluasi', ['title' => 'Evaluasi Hasil Keputusan', 'k' => $k, 'pct' => $pct] + $d);
    }
}
