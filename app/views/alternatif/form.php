<?php require __DIR__ . '/../layouts/errors.php'; ?>
<form method="post" class="card form">
  <?= csrf_field() ?>
  <label>Kode<input name="code" value="<?= e($item['code']) ?>" maxlength="10" required></label>
  <label>Program Studi<input name="name" value="<?= e($item['name']) ?>" maxlength="150" required></label>
  <label>Fakultas<select name="faculty_id" required><option value="">Pilih fakultas</option><?php foreach ($faculties as $f): ?><option value="<?= $f['id'] ?>" <?= $item['faculty_id'] == $f['id'] ? 'selected' : '' ?>><?= e($f['name']) ?></option><?php endforeach ?></select></label>
  <?php foreach ($criteria as $c): ?>
  <label><?= e($c['code'] . ' · ' . $c['name']) ?><input type="number" step="any" min="<?= $c['min_value'] !== null ? (float) $c['min_value'] : 0 ?>" <?= $c['max_value'] !== null ? 'max="' . (float) $c['max_value'] . '"' : '' ?> name="score[<?= $c['id'] ?>]" value="<?= e($values[$c['id']] ?? '') ?>" required><small><?= e($c['description']) ?></small></label>
  <?php endforeach ?>
  <label>Sumber data dan tahun<input name="source" value="<?= e($item['source']) ?>" maxlength="255"></label>
  <div><button class="btn">Simpan</button> <a class="btn alt" href="<?= url('alternatif') ?>">Batal</a></div>
</form>
