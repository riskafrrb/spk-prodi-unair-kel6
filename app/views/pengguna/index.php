<div class="card">
<p class="toolbar"><a class="btn push" href="<?= url('pengguna.form') ?>">+ Tambah Pengguna</a></p>
<?php echo table(['Nama', 'Username', 'Role', 'Aksi'], array_map(fn($u) => [e($u['name']), e($u['username']), e($u['role']),
    '<a class="btn alt" href="' . url('pengguna.form', ['id' => $u['id']]) . '">Ubah</a> ' . ($u['id'] == Auth::user()['id'] ? '' : delete_button('pengguna.delete', $u['id']))], $rows)); ?>
</div>
