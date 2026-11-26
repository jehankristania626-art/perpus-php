# Sistem Informasi Perpustakaan (CRUD - PHP Native)

Aplikasi CRUD Sistem Informasi Perpustakaan berbasis **PHP Native (PDO)**, **MySQL/MariaDB**, dan **Bootstrap 5** dengan pola **PRG (Post/Redirect/Get)**, *prepared statement*, dan penanganan error basis data.

## Fitur
- **Modul Buku**: menampilkan daftar buku, pencarian, tambah buku, ubah data buku, dan hapus buku (dengan penanganan error *foreign key* jika sudah dipakai transaksi).
- **Modul Peminjaman**: menampilkan data peminjaman, filter status (`dipinjam` / `kembali`), catat peminjaman, pengembalian buku, dan hapus transaksi.

## Cara Menjalankan
1. Import skrip basis data (`db_perpustakaan.sql`) ke MySQL/MariaDB.
2. Letakkan folder proyek di `D:\XAMPP baru\htdocs\perpus-php`.
3. Sesuaikan konfigurasi koneksi di `config/config.php`.
4. Jalankan Apache dan MySQL di XAMPP, lalu buka `http://localhost/perpus-php/`.
