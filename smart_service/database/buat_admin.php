<?php
/**
 * Membuat akun admin lewat terminal (CLI), tanpa password tertulis di kode.
 * Pemakaian:  php database/buat_admin.php <username> <password> "<Nama Lengkap>"
 * Contoh:     php database/buat_admin.php admin RahasiaKu123 "Admin Bengkel"
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Script ini hanya boleh dijalankan lewat terminal.');
}
require_once __DIR__ . '/../config/Database.php';

[$skrip, $username, $password, $nama] = array_pad($argv, 4, null);
if (!$username || !$password) {
    exit("Pemakaian: php database/buat_admin.php <username> <password> \"<Nama Lengkap>\"\n");
}
if (strlen($password) < 8) {
    exit("Password minimal 8 karakter.\n");
}

$stmt = Database::getKoneksi()->prepare(
    "INSERT INTO admin (username, password_hash, nama_lengkap) VALUES (:u, :p, :n)"
);
$stmt->execute([
    ':u' => $username,
    ':p' => password_hash($password, PASSWORD_DEFAULT),
    ':n' => $nama ?: 'Admin Bengkel',
]);
echo "Admin '$username' berhasil dibuat.\n";
