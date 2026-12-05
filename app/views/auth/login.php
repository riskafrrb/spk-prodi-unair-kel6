<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk · SPK Prodi UNAIR</title><link rel="stylesheet" href="assets/app.css"></head>
<body class="auth">
<form method="post" class="card login">
  <h2>SPK Pemilihan Prodi</h2><p class="note">S1 UNAIR Jalur SNBP · AHP + TOPSIS</p>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif ?>
  <?= csrf_field() ?>
  <label>Username<input name="username" value="<?= e(input('username')) ?>" required autofocus></label>
  <label>Password<input type="password" name="password" required></label>
  <button class="btn">Masuk</button>
</form>
</body></html>
