<?php require __DIR__ . '/../layouts/errors.php'; ?>
<form method="post" class="card form">
  <?= csrf_field() ?>
  <label>Kode<input name="code" value="<?= e($item['code']) ?>" maxlength="10" required></label>
  <label>Nama kriteria<input name="name" value="<?= e($item['name']) ?>" maxlength="100" required></label>
  <label>Jenis<select name="type"><?php foreach (['benefit', 'cost'] as $t): ?><option value="<?= $t ?>" <?= $item['type'] === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option><?php endforeach ?></select></label>
  <label>Definisi dan skala<input name="description" value="<?= e($item['description']) ?>" maxlength="255"></label>
  <label>Nilai minimum (opsional)<input type="number" step="any" name="min_value" value="<?= e($item['min_value']) ?>"></label>
  <label>Nilai maksimum (opsional)<input type="number" step="any" name="max_value" value="<?= e($item['max_value']) ?>"></label>
  <div><button class="btn">Simpan</button> <a class="btn alt" href="<?= url('kriteria') ?>">Batal</a></div>
</form>
