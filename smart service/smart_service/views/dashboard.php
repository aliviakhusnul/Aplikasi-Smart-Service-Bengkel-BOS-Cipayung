<?php
/**
 * DASHBOARD  |  Halaman 2 Perancangan UI/UX
 * Tujuan setelah Diagram 1 (tampilkanDashboard). Versi sederhana: ringkasan + langkah selanjutnya.
 */
require_once __DIR__ . '/../helpers/auth_guard.php';
require_once __DIR__ . '/../models/Statistik.php';
wajibLogin();

$ringkasan   = (new Statistik())->getRingkasan();
$judulHalaman = 'Dashboard';
$menuAktif    = 'dashboard';
require __DIR__ . '/layout/header.php';
?>
<h1>Dashboard</h1>
<p class="sub">Ringkasan aktivitas dan riwayat servis kendaraan hari ini.</p>

<div class="grid4">
    <div class="kartu"><div class="kepala">Kendaraan terdaftar</div><div class="isi">
        <div class="angka"><?= $ringkasan['kendaraan'] ?></div><div class="kecil">Seluruh kendaraan</div></div></div>
    <div class="kartu"><div class="kepala">Total transaksi</div><div class="isi">
        <div class="angka"><?= $ringkasan['transaksi'] ?></div><div class="kecil">Terbaca dari sistem utama</div></div></div>
    <div class="kartu"><div class="kepala">Menunggu validasi</div><div class="isi">
        <div class="angka"><?= $ringkasan['menunggu'] ?></div><div class="kecil">Perlu ditinjau admin</div></div></div>
    <div class="kartu"><div class="kepala">Barcode aktif</div><div class="isi">
        <div class="angka"><?= $ringkasan['barcodeAktif'] ?></div>
        <div class="kecil"><?= $ringkasan['kendaraan'] - $ringkasan['barcodeAktif'] ?> belum memiliki barcode</div></div></div>
</div>

<div class="banner">
    <div><strong><?= $ringkasan['menunggu'] ?> transaksi baru menunggu pemeriksaan</strong><br>
        <span class="kecil">Data belum terlihat oleh pelanggan sampai dinyatakan valid.</span></div>
    <a class="btn" href="validasi.php">Tinjau transaksi &rarr;</a>
</div>

<div class="kartu" style="max-width:420px">
    <div class="kepala">Langkah selanjutnya</div>
    <div class="isi">
        <p>01 &nbsp; <a href="validasi.php">Validasi transaksi baru</a></p>
        <p>02 &nbsp; <a href="barcode_kendaraan.php">Buat barcode kendaraan</a></p>
        <p>03 &nbsp; <a href="barcode_kendaraan.php">Cetak dan tempel stiker</a></p>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
