<?php
/** Perhitungan AHP (bobot kriteria) dan TOPSIS (perangkingan). */
class Spk
{
    const RI = [1 => 0, 2 => 0, 3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49, 11 => 1.51, 12 => 1.48, 13 => 1.56, 14 => 1.57, 15 => 1.59];

    public static function criteria(): array
    {
        return Database::all('SELECT * FROM criteria ORDER BY id');
    }

    /** Matriks perbandingan berpasangan sesuai urutan kriteria. */
    public static function matrix(array $criteria): array
    {
        $stored = [];
        foreach (Database::all('SELECT * FROM comparisons') as $r) {
            $stored[$r['criterion_a']][$r['criterion_b']] = (float) $r['value'];
        }
        $m = [];
        $missing = 0;
        foreach ($criteria as $i => $a) {
            foreach ($criteria as $j => $b) {
                if ($i === $j) $m[$i][$j] = 1.0;
                elseif (isset($stored[$a['id']][$b['id']])) $m[$i][$j] = $stored[$a['id']][$b['id']];
                elseif (isset($stored[$b['id']][$a['id']])) $m[$i][$j] = 1 / $stored[$b['id']][$a['id']];
                else { $m[$i][$j] = 1.0; if ($i < $j) $missing++; }
            }
        }
        return [$m, $missing];
    }

    public static function ahp(array $m): array
    {
        $n = count($m);
        $total = [];
        for ($j = 0; $j < $n; $j++) $total[$j] = array_sum(array_column($m, $j));
        $norm = $w = $ws = $cv = [];
        foreach ($m as $i => $row) {
            foreach ($row as $j => $v) $norm[$i][$j] = $v / $total[$j];
            $w[$i] = array_sum($norm[$i]) / $n;
        }
        foreach ($m as $i => $row) {
            $ws[$i] = 0;
            foreach ($row as $j => $v) $ws[$i] += $v * $w[$j];
            $cv[$i] = $ws[$i] / $w[$i];
        }
        $lambda = array_sum($cv) / $n;
        $ci = $n > 1 ? ($lambda - $n) / ($n - 1) : 0;
        $ri = self::RI[$n] ?? 1.59;
        $cr = $ri > 0 ? $ci / $ri : 0;
        return compact('n', 'total', 'norm', 'w', 'ws', 'cv', 'lambda', 'ci', 'ri', 'cr');
    }

    /** Alternatif beserta nilainya. Yang nilainya belum lengkap dipisahkan. */
    public static function alternatives(array $criteria): array
    {
        $scores = [];
        foreach (Database::all('SELECT * FROM scores') as $s) $scores[$s['alternative_id']][$s['criterion_id']] = (float) $s['value'];
        $complete = $incomplete = [];
        foreach (Database::all('SELECT a.*, f.name AS faculty FROM alternatives a LEFT JOIN faculties f ON f.id = a.faculty_id ORDER BY LENGTH(a.code), a.code') as $a) {
            $x = [];
            foreach ($criteria as $c) if (isset($scores[$a['id']][$c['id']])) $x[] = $scores[$a['id']][$c['id']];
            $a['x'] = $x;
            if (count($x) === count($criteria)) $complete[] = $a; else $incomplete[] = $a;
        }
        return [$complete, $incomplete];
    }

    public static function topsis(array $criteria, array $alts, array $w): array
    {
        $div = $r = $y = $plus = $minus = $dp = $dm = $v = [];
        if (!$alts) return ['div' => [], 'r' => [], 'y' => [], 'plus' => [], 'minus' => [], 'dp' => [], 'dm' => [], 'v' => [], 'order' => [], 'rank' => []];
        foreach ($criteria as $j => $c) {
            $div[$j] = sqrt(array_sum(array_map(fn($a) => $a['x'][$j] ** 2, $alts)));
        }
        foreach ($alts as $i => $a) {
            foreach ($criteria as $j => $c) {
                $r[$i][$j] = $div[$j] > 0 ? $a['x'][$j] / $div[$j] : 0;
                $y[$i][$j] = $r[$i][$j] * $w[$j];
            }
        }
        foreach ($criteria as $j => $c) {
            $col = array_column($y, $j);
            $benefit = $c['type'] === 'benefit';
            $plus[$j] = $benefit ? max($col) : min($col);
            $minus[$j] = $benefit ? min($col) : max($col);
        }
        foreach ($y as $i => $row) {
            $p = $m = 0;
            foreach ($row as $j => $val) { $p += ($plus[$j] - $val) ** 2; $m += ($val - $minus[$j]) ** 2; }
            $dp[$i] = sqrt($p);
            $dm[$i] = sqrt($m);
            $v[$i] = $dp[$i] + $dm[$i] > 0 ? $dm[$i] / ($dp[$i] + $dm[$i]) : 0;
        }
        $order = array_keys($v);
        usort($order, fn($a, $b) => ($v[$b] <=> $v[$a]) ?: ($a <=> $b));
        $rank = [];
        foreach ($order as $pos => $i) $rank[$i] = $pos + 1;
        return compact('div', 'r', 'y', 'plus', 'minus', 'dp', 'dm', 'v', 'order', 'rank');
    }

    /** Ubah bobot kriteria ke-$k sebesar $pct persen; bobot lain disesuaikan agar total tetap 1. */
    public static function shift(array $w, int $k, float $pct): array
    {
        $new = min(0.99, max(0, $w[$k] * (1 + $pct / 100)));
        $rest = 1 - $w[$k];
        foreach ($w as $j => $val) $w[$j] = $j === $k ? $new : ($rest > 0 ? $val * (1 - $new) / $rest : 0);
        return $w;
    }

    public static function run(): array
    {
        $criteria = self::criteria();
        [$matrix, $missing] = $criteria ? self::matrix($criteria) : [[], 0];
        $ahp = $criteria ? self::ahp($matrix) : null;
        [$alts, $incomplete] = self::alternatives($criteria);
        $ready = count($criteria) >= 2 && count($alts) >= 2;
        $topsis = $ready ? self::topsis($criteria, $alts, $ahp['w']) : null;
        return compact('criteria', 'matrix', 'missing', 'ahp', 'alts', 'incomplete', 'ready', 'topsis');
    }
}
