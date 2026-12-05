<div class="card">
<form class="toolbar">
  <input type="hidden" name="page" value="alternatif">
  <input name="q" value="<?= e($q) ?>" placeholder="Cari kode atau nama prodi">
  <select name="fakultas"><option value="">Semua fakultas</option><?php foreach ($faculties as $f): ?><option value="<?= $f['id'] ?>" <?= $fak == $f['id'] ? 'selected' : '' ?>><?= e($f['name']) ?></option><?php endforeach ?></select>
  <button class="btn alt">Cari</button>
  <?php if (Auth::isAdmin()): ?><a class="btn push" href="<?= url('alternatif.form') ?>">+ Tambah Alternatif</a><?php endif ?>
</form>
<?php
$head = ['Kode', 'Program Studi', 'Fakultas'];
foreach ($criteria as $c) $head[] = e($c['code'] . ' ' . $c['name']);
$head[] = 'Sumber';
if (Auth::isAdmin()) $head[] = 'Aksi';
$body = [];
foreach ($rows as $a) {
    $r = [e($a['code']), e($a['name']), e($a['faculty'])];
    foreach ($criteria as $c) $r[] = isset($scores[$a['id']][$c['id']]) ? nilai($scores[$a['id']][$c['id']]) : '–';
    $r[] = $a['source'] ? e($a['source']) : '<span class="muted">belum diisi</span>';
    if (Auth::isAdmin()) $r[] = '<a class="btn alt" href="' . url('alternatif.form', ['id' => $a['id']]) . '">Ubah</a> ' . delete_button('alternatif.delete', $a['id']);
    $body[] = $r;
}
echo table($head, $body);
?>
<p class="pager"><?= $total ?> data · halaman
<?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i === $p ? 'on' : '' ?>" href="<?= e(url('alternatif', ['q' => $q, 'fakultas' => $fak, 'p' => $i])) ?>"><?= $i ?></a><?php endfor ?></p>
</div>
