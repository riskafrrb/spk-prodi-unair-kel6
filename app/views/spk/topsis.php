<?php require __DIR__ . '/../layouts/warnings.php'; ?>
<?php if (!$ready): ?><div class="card">Data belum cukup untuk dihitung.</div><?php else:
$codes = array_map(fn($c) => e($c['code']), $criteria);
$matrixTable = function (array $m, callable $fmt) use ($alts, $codes) {
    $rows = [];
    foreach ($m as $i => $r) $rows[] = array_merge([e($alts[$i]['code']), e($alts[$i]['name'])], array_map($fmt, $r));
    return table(array_merge(['Kode', 'Program Studi'], $codes), $rows);
}; ?>
<div class="card"><h3>1. Matriks keputusan</h3><?= $matrixTable(array_column($alts, 'x'), 'nilai') ?></div>
<div class="card"><h3>2. Matriks ternormalisasi (r)</h3><?= $matrixTable($topsis['r'], fn($v) => num($v)) ?></div>
<div class="card"><h3>3. Matriks ternormalisasi terbobot (y)</h3><?= $matrixTable($topsis['y'], fn($v) => num($v)) ?></div>
<div class="card"><h3>4. Solusi ideal positif dan negatif</h3><?php
echo table(['Kriteria', 'Jenis', 'Bobot', 'A+', 'A−'], array_map(fn($j) => [e($criteria[$j]['name']), ucfirst($criteria[$j]['type']), num($ahp['w'][$j]), num($topsis['plus'][$j], 6), num($topsis['minus'][$j], 6)], array_keys($criteria))) ?></div>
<div class="card"><h3>5. Jarak solusi ideal dan nilai preferensi</h3><?php
echo table(['Kode', 'Program Studi', 'D+', 'D−', 'V', 'Peringkat'], array_map(fn($i) => [e($alts[$i]['code']), e($alts[$i]['name']), num($topsis['dp'][$i], 6), num($topsis['dm'][$i], 6), num($topsis['v'][$i], 6), $topsis['rank'][$i]], array_keys($alts))) ?></div>
<?php endif ?>
