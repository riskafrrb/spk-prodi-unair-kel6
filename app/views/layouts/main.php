<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> · SPK Prodi UNAIR</title>
<link rel="stylesheet" href="assets/app.css">
</head>
<body class="app">
<aside>
  <h1>SPK Pemilihan Prodi S1 UNAIR</h1><p>Jalur SNBP · AHP + TOPSIS</p>
  <nav>
  <?php
  $current = explode('.', input('page', 'dashboard'))[0];
  $menu = ['' => ['dashboard' => 'Dashboard'],
      'Data' => ['alternatif' => 'Alternatif', 'kriteria' => 'Kriteria'] + (Auth::isAdmin() ? ['fakultas' => 'Fakultas'] : []),
      'Perhitungan' => ['ahp' => 'AHP', 'topsis' => 'TOPSIS', 'hasil' => 'Hasil Ranking', 'evaluasi' => 'Evaluasi']]
      + (Auth::isAdmin() ? ['Pengaturan' => ['pengguna' => 'Pengguna']] : []);
  foreach ($menu as $group => $items) {
      if ($group) echo "<h4>$group</h4>";
      foreach ($items as $p => $label) echo '<a class="' . ($p === $current ? 'on' : '') . '" href="' . url($p) . "\">$label</a>";
  }
  ?>
  </nav>
  <div class="who"><b><?= e(Auth::user()['name']) ?></b><small><?= e(Auth::user()['role']) ?></small>
    <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?><button class="btn alt">Keluar</button></form></div>
</aside>
<main>
  <h2><?= e($title) ?></h2>
  <?php if ($f = $_SESSION['flash'] ?? null): unset($_SESSION['flash']); ?><div class="alert <?= e($f[0]) ?>"><?= e($f[1]) ?></div><?php endif ?>
  <?= $content ?>
</main>
</body>
</html>
