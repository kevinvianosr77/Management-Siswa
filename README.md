# Student Management

Aplikasi CRUD data mahasiswa (HTML, CSS, PHP Native, MySQL).
Referensi struktur dan fitur: tugas "Student Management"
https://github.com/putupradiptaananda/pemrograman-web-b-2026/tree/main/student-management

## Fitur
- Form mahasiswa (NIM, Nama Lengkap, Jurusan, Email): Simpan, Batal, Reset
- Daftar mahasiswa: No, NIM, Nama, Jurusan, Email, Edit, Hapus
- Pencarian (NIM, nama, jurusan, email)
- Pagination (4 data per halaman)
- Validasi server, prepared statement, escape output, token CSRF

## Menjalankan (XAMPP)
1. Salin folder `student-management` ke `htdocs`.
2. Nyalakan Apache dan MySQL.
3. Buka phpMyAdmin, menu Import, pilih `database/schema.sql`.
4. Buka http://localhost/student-management/

Jika user/password MySQL bukan `root` tanpa password, ubah `config/database.php`.

## Struktur
| File | Fungsi |
|---|---|
| `index.php` | Form, tabel, pencarian, pagination |
| `save.php` | Tambah dan ubah data |
| `delete.php` | Hapus data |
| `about.php` | Halaman About |
| `includes/` | Fungsi bantu dan header |
| `config/database.php` | Koneksi MySQL |
| `database/schema.sql` | Tabel dan data contoh |
| `css/style.css` | Tampilan |
