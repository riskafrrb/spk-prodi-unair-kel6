<?php require __DIR__ . '/../layouts/warnings.php'; ?>
<?php if (!$ready): ?><div class="card">Data belum cukup untuk dihitung.</div><?php else: ?>
<div class="card">
<p class="toolbar no-print"><a class="btn" href="<?= url('hasil', ['export' => 'csv']) ?>">Unduh CSV</a><button class="btn alt" onclick="window.print()">Cetak / PDF</button></p>
<?php $rows = [];
foreach ($topsis['order'] as $pos => $i) $rows[] = [$pos + 1, e($alts[$i]['code']), e($alts[$i]['name']), e($alts[$i]['faculty']), num($topsis['v'][$i], 6)];
echo table(['Peringkat', 'Kode', 'Program Studi', 'Fakultas', 'Nilai V'], $rows) ?>
</div>
<?php endif ?>
