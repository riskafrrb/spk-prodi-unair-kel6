<?php require __DIR__ . '/../layouts/warnings.php'; ?>
<?php if (!$ready): ?><div class="card">Data belum cukup untuk dihitung.</div><?php else:
$t = $topsis; $best = $t['order'][0]; $worst = $t['order'][count($alts) - 1];
$cols = array_map(null, ...$t['y']);
$spread = array_map(function ($col) { $m = array_sum($col) / count($col); return array_sum(array_map(fn($v) => ($v - $m) ** 2, $col)); }, $cols);
$share = fn($i, $j) => $t['dp'][$i] > 0 ? num(($t['plus'][$j] - $t['y'][$i][$j]) ** 2 / $t['dp'][$i] ** 2 * 100, 1) . '%' : '0%';
?>
<div class="card"><h3>Peringkat tertinggi dan terendah</h3><?php
$rows = [];
foreach ($criteria as $j => $c) $rows[] = [e($c['name']), ucfirst($c['type']), nilai($alts[$best]['x'][$j]), nilai($alts[$worst]['x'][$j]), nilai(array_sum(array_map(fn($a) => $a['x'][$j], $alts)) / count($alts))];
echo table(['Kriteria', 'Jenis', e($alts[$best]['name']) . ' (tertinggi)', e($alts[$worst]['name']) . ' (terendah)', 'Rata-rata'], $rows) ?></div>
<div class="card"><h3>Kontribusi kriteria</h3><?php
$rows = [];
foreach ($criteria as $j => $c) $rows[] = [e($c['name']), num($ahp['w'][$j]), num(array_sum($spread) > 0 ? $spread[$j] / array_sum($spread) * 100 : 0, 1) . '%', $share($best, $j), $share($worst, $j)];
echo table(['Kriteria', 'Bobot', 'Kontribusi pembeda antar prodi', 'Porsi D+ tertinggi', 'Porsi D+ terendah'], $rows) ?>
<p class="note">Kontribusi pembeda = porsi variasi nilai terbobot tiap kriteria. Porsi D+ = seberapa besar kriteria itu membuat prodi jauh dari solusi ideal positif.</p></div>
<?php $w2 = Spk::shift($ahp['w'], $k, $pct); $t2 = Spk::topsis($criteria, $alts, $w2); ?>
<div class="card"><h3>Analisis sensitivitas</h3>
<form class="toolbar"><input type="hidden" name="page" value="evaluasi">
Kriteria <select name="k"><?php foreach ($criteria as $j => $c): ?><option value="<?= $j ?>" <?= $j === $k ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach ?></select>
diubah (%) <input type="number" name="pct" min="-90" max="90" value="<?= e($pct) ?>"><button class="btn">Uji</button></form>
<p class="note">Bobot baru: <?php foreach ($criteria as $j => $c) echo e($c['name']) . ' ' . num($w2[$j]) . ' · ' ?>total <?= num(array_sum($w2), 2) ?></p>
<?php $rows = [];
foreach ($t['order'] as $i) { $d = $t['rank'][$i] - $t2['rank'][$i]; $rows[] = [e($alts[$i]['name']), num($t['v'][$i]), $t['rank'][$i], num($t2['v'][$i]), $t2['rank'][$i], $d ? '<span class="' . ($d > 0 ? 'up">▲ ' : 'down">▼ ') . abs($d) . '</span>' : '–']; }
echo table(['Program Studi', 'V awal', 'Peringkat awal', 'V baru', 'Peringkat baru', 'Perubahan'], $rows) ?></div>
<?php $rows = []; $stay = 0;
foreach ($criteria as $j => $c) foreach ([-20, -10, 10, 20] as $d) {
    $w3 = Spk::shift($ahp['w'], $j, $d); $q = Spk::topsis($criteria, $alts, $w3);
    if ($q['order'][0] === $best) $stay++;
    $moved = count(array_filter(array_keys($alts), fn($i) => $q['rank'][$i] !== $t['rank'][$i]));
    $rows[] = [e($c['name']), ($d > 0 ? '+' : '') . $d . '%', num($w3[$j]), e($alts[$q['order'][0]]['name']), e(implode(', ', array_map(fn($i) => $alts[$i]['code'], array_slice($q['order'], 0, 5)))), $moved];
} ?>
<div class="card"><h3>Ringkasan sensitivitas semua kriteria</h3><?= table(['Kriteria', 'Perubahan', 'Bobot baru', 'Peringkat 1', '5 besar', 'Prodi berubah posisi'], $rows) ?></div>
<div class="card"><h3>Kesesuaian keputusan</h3>
<p><b><?= e($alts[$best]['name']) ?></b> direkomendasikan dengan V = <?= num($t['v'][$best]) ?> dan tetap peringkat 1 pada <?= $stay ?> dari <?= count($rows) ?> skenario perubahan bobot. Rekomendasi perlu dicocokkan dengan minat siswa dan hasil wawancara guru BK.</p></div>
<?php endif ?>
