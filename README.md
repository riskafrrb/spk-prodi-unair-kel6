# SPK Pemilihan Prodi S1 UNAIR (AHP + TOPSIS)

PHP 8.1+ dan MySQL/MariaDB, tanpa Composer atau library tambahan.

## Cara menjalankan (XAMPP)
1. Ekstrak folder `spk-prodi` ke `C:\xampp\htdocs\`.
2. Nyalakan Apache dan MySQL di XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin, pilih tab Import, lalu import `database/spk_prodi.sql`.
4. Buka http://localhost/spk-prodi/public/

Jika MySQL kamu memakai password atau port lain, ubah `config/config.php`.
Meng-import ulang file SQL akan menghapus perubahan dan mengembalikan data awal.

## Akun awal (ganti lewat menu Pengguna)
| Username | Password   | Hak akses |
|----------|------------|-----------|
| admin    | admin12345 | CRUD dan ubah perbandingan AHP |
| user     | user12345  | Hanya melihat |

## Struktur
    app/core/         koneksi database, autentikasi, helper
    app/controllers/  logika tiap menu
    app/services/     Spk.php (perhitungan AHP dan TOPSIS)
    app/views/        tampilan
    config/           pengaturan database
    database/         skema dan data awal
    public/           index.php (router) dan CSS

## Tabel
users, faculties, criteria, alternatives, scores (nilai tiap alternatif per kriteria),
comparisons (perbandingan berpasangan AHP).
