<?php
declare(strict_types=0);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
header('X-Frame-Options: DENY');

$root = __DIR__ . '/../app';
require "$root/core/helpers.php";
require "$root/core/Database.php";
require "$root/core/Auth.php";
require "$root/services/Spk.php";
spl_autoload_register(function ($class) use ($root) {
    if (is_file("$root/controllers/$class.php")) require "$root/controllers/$class.php";
});

$routes = [
    'login' => ['AuthController', 'login'], 'logout' => ['AuthController', 'logout'],
    'dashboard' => ['SpkController', 'dashboard'], 'ahp' => ['SpkController', 'ahp'], 'topsis' => ['SpkController', 'topsis'],
    'hasil' => ['SpkController', 'hasil'], 'evaluasi' => ['SpkController', 'evaluasi'],
    'alternatif' => ['AlternatifController', 'index'], 'alternatif.form' => ['AlternatifController', 'form'], 'alternatif.delete' => ['AlternatifController', 'delete'],
    'kriteria' => ['KriteriaController', 'index'], 'kriteria.form' => ['KriteriaController', 'form'], 'kriteria.delete' => ['KriteriaController', 'delete'],
    'fakultas' => ['FakultasController', 'index'], 'fakultas.delete' => ['FakultasController', 'delete'],
    'pengguna' => ['PenggunaController', 'index'], 'pengguna.form' => ['PenggunaController', 'form'], 'pengguna.delete' => ['PenggunaController', 'delete'],
];
$page = input('page', 'dashboard');
if (!isset($routes[$page])) { http_response_code(404); exit('Halaman tidak ditemukan.'); }
if ($page !== 'login') Auth::requireLogin();
[$class, $method] = $routes[$page];
(new $class)->$method();
