<?php require __DIR__ . '/../layouts/warnings.php'; ?>
<?php if (!$ready): ?><div class="card">Minimal 2 kriteria dan 2 alternatif lengkap untuk menampilkan hasil.</div><?php else:
$best = $topsis['order'][0]; $hi = array_search(max($ahp['w']), $ahp['w']); ?>
<div class="grid">
  <div class="card stat"><b><?= e($alts[$best]['name']) ?></b><span>Peringkat 1 · V = <?= num($topsis['v'][$best]) ?></span></div>
  <div class="card stat"><b><?= count($alts) ?> prodi</b><span>Alternatif dihitung</span></div>
  <div class="card stat"><b><?= e($criteria[$hi]['name']) ?></b><span>Bobot terbesar · <?= num($ahp['w'][$hi] * 100, 2) ?>%</span></div>
  <div class="card stat"><b><?= num($ahp['cr']) ?></b><span>Consistency Ratio (batas 0,10)</span></div>
</div>
<div class="two">
  <div class="card"><h3>10 prodi teratas</h3><?php $top = []; foreach (array_slice($topsis['order'], 0, 10) as $i) $top[$alts[$i]['name']] = $topsis['v'][$i]; echo bars($top) ?></div>
  <div class="card"><h3>Bobot kriteria (AHP)</h3><?= bars(array_combine(array_column($criteria, 'name'), $ahp['w'])) ?></div>
</div>
<?php endif ?>
