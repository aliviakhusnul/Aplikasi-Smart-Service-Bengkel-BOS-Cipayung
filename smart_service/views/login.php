<?php
/**
 * DIAGRAM 1 - LOGIN ADMIN  |  Halaman 1 Perancangan UI/UX (Akses admin)
 * Boundary: LoginUI
 */
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../helpers/auth_guard.php';

$pesanError = '';

// Pesan 2 & 3: inputUsernamePassword() + klikLogin()
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $auth  = new AuthController();
    $hasil = $auth->validasiLogin($username, $password);   // Pesan 4

    if ($hasil['berhasil']) {
        header('Location: dashboard.php');                  // tampilkanDashboard()
        exit;
    }
    $pesanError = $hasil['pesan'];                          // tampilkanPesanError()
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Smart Service BOS Cipayung</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">BOS &middot; Bengkel Hemat &amp; Baik <small>Dealer Management System</small></div>
    <div class="info">Portal admin &bull; BOS Cipayung</div>
</header>

<!-- Pesan 1: bukaHalamanLogin() -> tampilkanFormLogin() -->
<div class="login-wrap kartu">
    <div class="kepala">Akses admin &bull; Bengkel BOS Cipayung</div>
    <div class="isi-login">
        <h1>Selamat datang kembali</h1>
        <p class="sub">Masuk untuk mengelola layanan bengkel hari ini.</p>

        <?php if ($pesanError !== ''): ?>
            <div class="notif bad"><?= e($pesanError) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username admin" required autofocus>

            <label for="password">Kata sandi</label>
            <div class="pw">
                <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                <button type="button" id="tampilkan">Tampilkan</button>
            </div>

            <p><button type="submit" class="btn utama penuh">Masuk ke dashboard &rarr;</button></p>
            <div class="kecil">Akses ini hanya untuk petugas yang berwenang.</div>
        </form>

        <hr>
        <h2 style="margin-top:0">Pelanggan bengkel?</h2>
        <p>Tidak perlu masuk. Pindai barcode pada stiker kendaraan Anda<br>untuk melihat riwayat servis.</p>
        <!-- Diagram 9 (Pindai Barcode) belum diimplementasikan -->
        <a class="btn penuh" href="#">Buka pemindai barcode</a>
    </div>
</div>
<div class="login-wrap alur" style="margin-top:0">Data terhubung &rarr; Riwayat tervalidasi &rarr; Akses lewat barcode</div>

<script>
    // Tombol "Tampilkan" pada kolom kata sandi
    document.getElementById('tampilkan').addEventListener('click', function () {
        var kolom = document.getElementById('password');
        var tampil = kolom.type === 'password';
        kolom.type = tampil ? 'text' : 'password';
        this.textContent = tampil ? 'Sembunyikan' : 'Tampilkan';
    });
</script>
</body>
</html>
