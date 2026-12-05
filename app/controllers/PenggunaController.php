<?php
class PenggunaController
{
    public function index(): void
    {
        Auth::requireAdmin();
        view('pengguna/index', ['title' => 'Manajemen Pengguna', 'rows' => Database::all('SELECT id, name, username, role FROM users ORDER BY id')]);
    }

    public function form(): void
    {
        Auth::requireAdmin();
        $id = (int) input('id');
        $item = ['name' => '', 'username' => '', 'role' => 'user'];
        if ($id && !($item = Database::one('SELECT name, username, role FROM users WHERE id = ?', [$id]))) redirect('pengguna');
        $errors = [];
        if (is_post()) {
            csrf_check();
            $item = ['name' => input('name'), 'username' => input('username'), 'role' => input('role')];
            $pass = (string) ($_POST['password'] ?? '');
            if ($item['name'] === '' || mb_strlen($item['name']) > 100) $errors[] = 'Nama wajib diisi, maksimal 100 karakter.';
            if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $item['username'])) $errors[] = 'Username 3-50 karakter: huruf, angka, titik, atau garis bawah.';
            if (!in_array($item['role'], ['admin', 'user'], true)) $errors[] = 'Role tidak valid.';
            if ((!$id || $pass !== '') && strlen($pass) < 8) $errors[] = 'Password minimal 8 karakter.';
            if (Database::one('SELECT id FROM users WHERE username = ? AND id <> ?', [$item['username'], $id])) $errors[] = 'Username sudah dipakai.';
            if ($id === (int) Auth::user()['id'] && $item['role'] !== 'admin') $errors[] = 'Kamu tidak bisa menurunkan role akunmu sendiri.';
            if (!$errors) {
                if (!$id) Database::query('INSERT INTO users (name, username, role, password) VALUES (?,?,?,?)', [...array_values($item), password_hash($pass, PASSWORD_DEFAULT)]);
                else {
                    Database::query('UPDATE users SET name=?, username=?, role=? WHERE id=?', [...array_values($item), $id]);
                    if ($pass !== '') Database::query('UPDATE users SET password=? WHERE id=?', [password_hash($pass, PASSWORD_DEFAULT), $id]);
                }
                flash('Pengguna disimpan.');
                redirect('pengguna');
            }
        }
        view('pengguna/form', ['title' => $id ? 'Ubah Pengguna' : 'Tambah Pengguna', 'id' => $id, 'item' => $item, 'errors' => $errors]);
    }

    public function delete(): void
    {
        Auth::requireAdmin();
        if (is_post()) {
            csrf_check();
            $id = (int) input('id');
            if ($id === (int) Auth::user()['id']) flash('Akun yang sedang dipakai tidak bisa dihapus.', 'error');
            else { Database::query('DELETE FROM users WHERE id = ?', [$id]); flash('Pengguna dihapus.'); }
        }
        redirect('pengguna');
    }
}
