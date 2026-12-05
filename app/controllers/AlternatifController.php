<?php
class AlternatifController
{
    public function index(): void
    {
        $q = input('q');
        $fak = (int) input('fakultas');
        $where = ' WHERE (a.name LIKE ? OR a.code LIKE ?)';
        $params = ["%$q%", "%$q%"];
        if ($fak) { $where .= ' AND a.faculty_id = ?'; $params[] = $fak; }
        $total = (int) Database::query("SELECT COUNT(*) FROM alternatives a$where", $params)->fetchColumn();
        $pages = max(1, (int) ceil($total / 10));
        $p = min($pages, max(1, (int) input('p', '1')));
        $rows = Database::all("SELECT a.*, f.name AS faculty FROM alternatives a LEFT JOIN faculties f ON f.id = a.faculty_id$where ORDER BY LENGTH(a.code), a.code LIMIT 10 OFFSET " . (($p - 1) * 10), $params);
        $scores = [];
        foreach (Database::all('SELECT * FROM scores') as $s) $scores[$s['alternative_id']][$s['criterion_id']] = $s['value'];
        view('alternatif/index', ['title' => 'Data Alternatif', 'rows' => $rows, 'scores' => $scores, 'criteria' => Spk::criteria(),
            'faculties' => Database::all('SELECT * FROM faculties ORDER BY name'), 'q' => $q, 'fak' => $fak, 'p' => $p, 'pages' => $pages, 'total' => $total]);
    }

    public function form(): void
    {
        Auth::requireAdmin();
        $id = (int) input('id');
        $criteria = Spk::criteria();
        $item = ['code' => '', 'name' => '', 'faculty_id' => '', 'source' => ''];
        $values = [];
        if ($id) {
            $item = Database::one('SELECT * FROM alternatives WHERE id = ?', [$id]);
            if (!$item) redirect('alternatif');
            foreach (Database::all('SELECT * FROM scores WHERE alternative_id = ?', [$id]) as $s) $values[$s['criterion_id']] = (float) $s['value'];
        }
        $errors = [];
        if (is_post()) {
            csrf_check();
            $item = ['code' => input('code'), 'name' => input('name'), 'faculty_id' => (int) input('faculty_id'), 'source' => input('source')];
            if ($item['code'] === '' || mb_strlen($item['code']) > 10) $errors[] = 'Kode wajib diisi, maksimal 10 karakter.';
            if ($item['name'] === '' || mb_strlen($item['name']) > 150) $errors[] = 'Nama program studi wajib diisi, maksimal 150 karakter.';
            if (!Database::one('SELECT id FROM faculties WHERE id = ?', [$item['faculty_id']])) $errors[] = 'Fakultas wajib dipilih.';
            if (Database::one('SELECT id FROM alternatives WHERE code = ? AND id <> ?', [$item['code'], $id])) $errors[] = 'Kode sudah dipakai.';
            foreach ($criteria as $c) {
                $v = $_POST['score'][$c['id']] ?? '';
                $values[$c['id']] = $v;
                if (!is_numeric($v) || $v < 0) $errors[] = "Nilai {$c['name']} wajib berupa angka positif.";
                elseif (($c['min_value'] !== null && $v < $c['min_value']) || ($c['max_value'] !== null && $v > $c['max_value']))
                    $errors[] = "Nilai {$c['name']} harus di antara " . (float) $c['min_value'] . ' dan ' . (float) $c['max_value'] . '.';
            }
            if (!$errors) {
                $db = Database::pdo();
                $db->beginTransaction();
                $data = [$item['code'], $item['name'], $item['faculty_id'], $item['source']];
                if ($id) Database::query('UPDATE alternatives SET code = ?, name = ?, faculty_id = ?, source = ? WHERE id = ?', [...$data, $id]);
                else { Database::query('INSERT INTO alternatives (code, name, faculty_id, source) VALUES (?, ?, ?, ?)', $data); $id = (int) $db->lastInsertId(); }
                foreach ($criteria as $c) {
                    Database::query('REPLACE INTO scores (alternative_id, criterion_id, value) VALUES (?, ?, ?)', [$id, $c['id'], $values[$c['id']]]);
                }
                $db->commit();
                flash('Data alternatif disimpan.');
                redirect('alternatif');
            }
        }
        view('alternatif/form', ['title' => $id ? 'Ubah Alternatif' : 'Tambah Alternatif', 'id' => $id, 'item' => $item, 'values' => $values,
            'criteria' => $criteria, 'errors' => $errors, 'faculties' => Database::all('SELECT * FROM faculties ORDER BY name')]);
    }

    public function delete(): void
    {
        Auth::requireAdmin();
        if (is_post()) { csrf_check(); Database::query('DELETE FROM alternatives WHERE id = ?', [(int) input('id')]); flash('Alternatif dihapus.'); }
        redirect('alternatif');
    }
}
