<?php
/**
 * Salin file ini menjadi config/config.php lalu sesuaikan nilainya.
 * config.php tidak ikut ke GitHub (lihat .gitignore).
 */
return [
    'db_host'  => 'localhost',
    'db_nama'  => 'smart_service',
    'db_user'  => 'root',
    'db_pass'  => '',
    // Alamat yang ditanam di QR stiker (contoh: example.com, sesuai UI/UX)
    'url_scan' => 'https://example.com/scan.php?kode=',
];
