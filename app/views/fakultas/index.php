<form method="post" action="<?= e(url('fakultas', $edit ? ['id' => $edit['id']] : [])) ?>" class="card toolbar">
  <?= csrf_field() ?>
  <input name="name" value="<?= e($edit['name'] ?? '') ?>" placeholder="Nama fakultas" maxlength="150" required>
  <button class="btn"><?= $edit ? 'Simpan perubahan' : '+ Tambah' ?></button>
  <?php if ($edit): ?><a class="btn alt" href="<?= url('fakultas') ?>">Batal</a><?php endif ?>
</form>
<div class="card"><?php
echo table(['Fakultas', 'Jumlah prodi', 'Aksi'], array_map(fn($f) => [e($f['name']), $f['total'],
    '<a class="btn alt" href="' . url('fakultas', ['id' => $f['id']]) . '">Ubah</a> ' . delete_button('fakultas.delete', $f['id'])], $rows));
?></div>
