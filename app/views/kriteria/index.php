<div class="card">
<?php if (Auth::isAdmin()): ?><p class="toolbar"><a class="btn push" href="<?= url('kriteria.form') ?>">+ Tambah Kriteria</a></p><?php endif;
$body = [];
foreach ($rows as $c) {
    $r = [e($c['code']), e($c['name']), ucfirst($c['type']), e($c['description'])];
    if (Auth::isAdmin()) $r[] = '<a class="btn alt" href="' . url('kriteria.form', ['id' => $c['id']]) . '">Ubah</a> ' . delete_button('kriteria.delete', $c['id']);
    $body[] = $r;
}
echo table(array_merge(['Kode', 'Kriteria', 'Jenis', 'Definisi dan skala'], Auth::isAdmin() ? ['Aksi'] : []), $body);
?>
</div>
