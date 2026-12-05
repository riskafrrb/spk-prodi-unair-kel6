<?php
class KriteriaController
{
    public function index(): void
    {
        view('kriteria/index', ['title' => 'Data Kriteria', 'rows' => Spk::criteria()]);
    }

    public function form(): void
    {
        Auth::requireAdmin();
        $id = (int) input('id');
        $item = ['code' => '', 'name' => '', 'type' => 'benefit', 'description' => '', 'min_value' => '', 'max_value' => ''];
        if ($id && !($item = Database::one('SELECT * FROM criteria WHERE id = ?', [$id]))) redirect('kriteria');
        $errors = [];
        if (is_post()) {
            csrf_check();
            foreach (array_keys($item) as $k) if ($k !== 'id') $item[$k] = input($k);
            if ($item['code'] === '' || mb_strlen($item['code']) > 10) $errors[] = 'Kode wajib diisi, maksimal 10 karakter.';
            if ($item['name'] === '' || mb_strlen($item['name']) > 100) $errors[] = 'Nama wajib diisi, maksimal 100 karakter.';
            if (!in_array($item['type'], ['benefit', 'cost'], true)) $errors[] = 'Jenis tidak valid.';
            foreach (['min_value', 'max_value'] as $k) if ($item[$k] !== '' && $item[$k] !== null && !is_numeric($item[$k])) $errors[] = 'Batas nilai harus berupa angka.';
            if (is_numeric($item['min_value']) && is_numeric($item['max_value']) && $item['min_value'] > $item['max_value']) $errors[] = 'Nilai minimum melebihi maksimum.';
            if (Database::one('SELECT id FROM criteria WHERE code = ? AND id <> ?', [$item['code'], $id])) $errors[] = 'Kode sudah dipakai.';
            if (!$id && count(Spk::criteria()) >= 15) $errors[] = 'Maksimal 15 kriteria.';
            if (!$errors) {
                $data = [$item['code'], $item['name'], $item['type'], $item['description'],
                    is_numeric($item['min_value']) ? $item['min_value'] : null, is_numeric($item['max_value']) ? $item['max_value'] : null];
                if ($id) Database::query('UPDATE criteria SET code=?, name=?, type=?, description=?, min_value=?, max_value=? WHERE id=?', [...$data, $id]);
                else Database::query('INSERT INTO criteria (code, name, type, description, min_value, max_value) VALUES (?,?,?,?,?,?)', $data);
                flash($id ? 'Kriteria disimpan.' : 'Kriteria ditambahkan. Lengkapi nilainya di setiap alternatif dan isi perbandingannya di menu AHP.');
                redirect('kriteria');
            }
        }
        view('kriteria/form', ['title' => $id ? 'Ubah Kriteria' : 'Tambah Kriteria', 'id' => $id, 'item' => $item, 'errors' => $errors]);
    }

    public function delete(): void
    {
        Auth::requireAdmin();
        if (is_post()) { csrf_check(); Database::query('DELETE FROM criteria WHERE id = ?', [(int) input('id')]); flash('Kriteria dihapus.'); }
        redirect('kriteria');
    }
}
