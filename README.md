
# Aplikasi Administrasi Perpustakaan Menggunakan Metode SAW Berbasis Web

Aplikasi Administrasi Perpustakaan merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan administrasi perpustakaan serta menerapkan metode Simple Additive Weighting (SAW) dalam proses penilaian dan perangkingan buku.

## Deskripsi Aplikasi

Aplikasi ini dibuat sebagai proyek mata kuliah Rekayasa Perangkat Lunak (RPL). Sistem menyediakan fitur pengelolaan data perpustakaan dan perhitungan metode SAW untuk menghasilkan perangkingan berdasarkan kriteria yang telah ditentukan.

## Fitur Aplikasi

1. Login Administrator
2. Dashboard
3. Manajemen Data Buku
4. Manajemen Data Anggota
5. Transaksi Peminjaman
6. Transaksi Pengembalian
7. Manajemen Data Kriteria
8. Penilaian Alternatif
9. Perhitungan Metode SAW
10. Hasil Perangkingan
11. Riwayat Hasil SAW
12. Laporan

## Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- Visual Studio Code

## Database

Nama database: `db_perpustakaan_saw`

File database tersedia pada:

`db_perpustakaan_saw.sql`

## Cara Instalasi

1. Install dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Salin folder proyek ke direktori `htdocs`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database dengan nama `db_perpustakaan_saw`.
6. Import file `db_perpustakaan_saw.sql`.
7. Periksa konfigurasi koneksi database pada `config/koneksi.php`.
8. Buka aplikasi melalui browser:

   `http://localhost/perpustakaan_saw`

## Metode yang Digunakan

Metode Simple Additive Weighting (SAW) digunakan untuk melakukan normalisasi nilai alternatif berdasarkan kriteria bertipe Benefit dan Cost, kemudian menghitung nilai preferensi untuk menghasilkan perangkingan.

## Pengembang

Proyek ini dikembangkan sebagai tugas mata kuliah Rekayasa Perangkat Lunak (RPL).

**Repository:** `perpustakaan-saw`
