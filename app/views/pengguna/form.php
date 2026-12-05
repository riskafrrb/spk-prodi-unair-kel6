<?php require __DIR__ . '/../layouts/errors.php'; ?>
<form method="post" class="card form">
  <?= csrf_field() ?>
  <label>Nama<input name="name" value="<?= e($item['name']) ?>" required></label>
  <label>Username<input name="username" value="<?= e($item['username']) ?>" required></label>
  <label>Role<select name="role"><?php foreach (['admin', 'user'] as $r): ?><option <?= $item['role'] === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach ?></select></label>
  <label>Password<input type="password" name="password" minlength="8" <?= $id ? '' : 'required' ?>><small><?= $id ? 'Kosongkan jika tidak diganti.' : 'Minimal 8 karakter.' ?></small></label>
  <div><button class="btn">Simpan</button> <a class="btn alt" href="<?= url('pengguna') ?>">Batal</a></div>
</form>
