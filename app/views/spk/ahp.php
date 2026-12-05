<?php require __DIR__ . '/../layouts/warnings.php'; ?>
<?php if (!$ahp): ?><div class="card">Belum ada kriteria.</div><?php else: $names = array_map(fn($c) => e($c['name']), $criteria); ?>
<?php if (Auth::isAdmin()): ?>
<form method="post" class="card">
  <h3>Input perbandingan berpasangan</h3>
  <?= csrf_field() ?>
  <?php foreach ($criteria as $i => $a): foreach ($criteria as $j => $b): if ($j <= $i) continue; $v = $matrix[$i][$j]; $sel = $v >= 1 ? round($v) : -round(1 / $v); ?>
  <div class="pair"><span><?= e($a['name']) ?> <small>vs</small> <?= e($b['name']) ?></span>
    <select name="cmp[<?= $a['id'] ?>][<?= $b['id'] ?>]">
    <?php foreach (array_merge(range(9, 1), range(-2, -9)) as $k): ?><option value="<?= $k ?>" <?= $sel == $k ? 'selected' : '' ?>><?= $k == 1 ? '1 · sama penting' : abs($k) . ' · ' . e($k > 0 ? $a['name'] : $b['name']) . ' lebih penting' ?></option><?php endforeach ?>
    </select></div>
  <?php endforeach; endforeach ?>
  <p><button class="btn">Simpan perbandingan</button></p>
</form>
<?php endif ?>
<div class="card"><h3>1. Matriks perbandingan berpasangan</h3><?php
$rows = [];
foreach ($matrix as $i => $r) $rows[] = array_merge([$names[$i]], array_map('num', $r));
$rows[] = array_merge(['<b>Total</b>'], array_map('num', $ahp['total']));
echo table(array_merge(['Kriteria'], $names), $rows) ?></div>
<div class="card"><h3>2. Normalisasi dan bobot prioritas</h3><?php
$rows = [];
foreach ($ahp['norm'] as $i => $r) $rows[] = array_merge([$names[$i]], array_map('num', $r), ['<b>' . num($ahp['w'][$i]) . '</b>']);
echo table(array_merge(['Kriteria'], $names, ['Bobot']), $rows) ?></div>
<div class="card"><h3>3. Weighted sum dan consistency vector</h3><?php
echo table(['Kriteria', 'Weighted Sum', 'Bobot', 'Consistency Vector'], array_map(fn($i) => [$names[$i], num($ahp['ws'][$i]), num($ahp['w'][$i]), num($ahp['cv'][$i])], array_keys($names))) ?></div>
<div class="card"><h3>4. Uji konsistensi</h3>
<p>λmaks = <b><?= num($ahp['lambda']) ?></b> · CI = <b><?= num($ahp['ci']) ?></b> · RI (n=<?= $ahp['n'] ?>) = <b><?= num($ahp['ri'], 2) ?></b></p>
<p><span class="tag <?= $ahp['cr'] <= 0.1 ? '' : 'no' ?>">CR <?= num($ahp['cr']) ?> · <?= $ahp['cr'] <= 0.1 ? 'KONSISTEN' : 'TIDAK KONSISTEN' ?></span></p></div>
<?php endif ?>
