<?php
class FakultasController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $id = (int) input('id');
        if (is_post()) {
            csrf_check();
            $name = input('name');
            if ($name === '' || mb_strlen($name) > 150) flash('Nama fakultas wajib diisi, maksimal 150 karakter.', 'error');
            elseif (Database::one('SELECT id FROM faculties WHERE name = ? AND id <> ?', [$name, $id])) flash('Nama fakultas sudah ada.', 'error');
            else {
                if ($id) Database::query('UPDATE faculties SET name = ? WHERE id = ?', [$name, $id]);
                else Database::query('INSERT INTO faculties (name) VALUES (?)', [$name]);
                flash('Fakultas disimpan.');
            }
            redirect('fakultas');
        }
        view('fakultas/index', ['title' => 'Data Fakultas', 'edit' => $id ? Database::one('SELECT * FROM faculties WHERE id = ?', [$id]) : null,
            'rows' => Database::all('SELECT f.*, COUNT(a.id) AS total FROM faculties f LEFT JOIN alternatives a ON a.faculty_id = f.id GROUP BY f.id, f.name ORDER BY f.name')]);
    }

    public function delete(): void
    {
        Auth::requireAdmin();
        if (is_post()) {
            csrf_check();
            $id = (int) input('id');
            if (Database::one('SELECT id FROM alternatives WHERE faculty_id = ? LIMIT 1', [$id])) flash('Fakultas masih dipakai program studi.', 'error');
            else { Database::query('DELETE FROM faculties WHERE id = ?', [$id]); flash('Fakultas dihapus.'); }
        }
        redirect('fakultas');
    }
}
