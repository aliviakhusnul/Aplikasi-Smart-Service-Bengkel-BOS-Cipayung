# Smart Service - Bengkel BOS Cipayung

![PHP](https://img.shields.io/badge/PHP-8%2B-777bb4) ![MySQL](https://img.shields.io/badge/MySQL-PDO-4479a1) ![Status](https://img.shields.io/badge/status-tugas%20kuliah-blue)

Aplikasi web untuk menautkan riwayat servis kendaraan dengan barcode/QR. Proyek **Kelompok 6** mata kuliah Rekayasa Perangkat Lunak (Tugas 10 - Konstruksi & Implementasi PL), Universitas Indraprasta PGRI.

Dibangun dengan **PHP 8 (native, pola Boundary-Control-Entity)**, **MySQL (PDO)**, HTML/CSS, dan [qrcodejs](https://github.com/davidshimjs/qrcodejs).

## Fitur yang sudah diimplementasikan

| Sequence Diagram | Halaman Perancangan UI/UX | File Boundary (UI) | Controller | Entity |
|---|---|---|---|---|
| **1. Login Admin** | Halaman 1 - Akses admin (lalu Halaman 2 - Dashboard) | `views/login.php`, `views/dashboard.php` | `AuthController` | `Admin` |
| **5. Validasi Data Transaksi** | Halaman 3 - Sinkronisasi & validasi (panel *Tinjau transaksi*) | `views/validasi.php` | `ValidasiController` | `Transaksi` |
| **7. Cetak Stiker Barcode** | Halaman 4 - Barcode kendaraan (panel *Pratinjau stiker*) | `views/barcode_kendaraan.php` | `BarcodeController` | `Barcode` |

Diagram lain (2, 3, 4, 6, 8, 9, 10, 11) belum diimplementasikan; tombolnya sudah ada di UI tetapi dinonaktifkan dan diberi komentar `Diagram N`.

Setiap file UI memuat komentar pemetaan **nomor pesan pada sequence diagram -> baris kode**.

## Struktur

```
assets/      css & js (QR stiker)
config/      Database.php, config.example.php
controllers/ AuthController, ValidasiController, BarcodeController
models/      Admin, Transaksi, Barcode, Statistik
views/       login, dashboard, validasi, barcode_kendaraan, logout, layout/
helpers/     auth_guard.php (wajibLogin, e), tampilan.php (format & paginasi)
database/    smart_service.sql, buat_admin.php (CLI)
```

## Cara menjalankan (XAMPP)

1. Salin folder ini ke `htdocs/smart_service`, aktifkan Apache dan MySQL.
2. Import `database/smart_service.sql` lewat phpMyAdmin.
3. Salin `config/config.example.php` menjadi `config/config.php`, sesuaikan user/password MySQL.
4. Buat akun admin lewat terminal (password minimal 8 karakter):
   ```
   php database/buat_admin.php admin PasswordKamu "Admin Bengkel"
   ```
5. Buka `http://localhost/smart_service/` dan login.

## Catatan

- QR stiker saat ini berisi alamat contoh (`url_scan` di config). Ganti dengan alamat halaman pemindai yang sebenarnya.
- Pencetakan fisik dilakukan browser lewat `window.print()`; `kirimKePrinter()` memastikan layout siap dicetak.
- Logo BOS pada header diganti teks; ganti dengan gambar resmi di `views/layout/header.php` bila diperlukan.
- Data pada `smart_service.sql` hanyalah contoh.

## Anggota Kelompok 6

| Nama | NPM |
|---|---|
| [ISI NAMA] | [ISI NPM] |

## Lisensi

[MIT](LICENSE)
