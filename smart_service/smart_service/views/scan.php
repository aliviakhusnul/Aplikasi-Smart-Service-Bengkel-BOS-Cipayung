<?php
/**
 * DIAGRAM 9 - PINDAI BARCODE  |  Halaman Pemindai Customer (Publik)
 * Boundary: ScannerUI
 *
 * Pemetaan pesan:
 *   1    bukaPemindai()
 *   2    arahkanKamera() (atau input kode manual / parameter ?kode=)
 *   3    prosesBarcode(kode) -> BarcodeController
 *   alt  [Barcode valid]       tampilkanRiwayatServis() -> redirect riwayat_kendaraan.php
 *        [Barcode tidak valid] tampilkanPesanTidakValid() (Diagram 11: pindaiUlang / kembali)
 */
require_once __DIR__ . '/../helpers/auth_guard.php';
require_once __DIR__ . '/../controllers/BarcodeController.php';

$kodeInput = trim($_REQUEST['kode'] ?? '');
$pesanTidakValid = '';

if ($kodeInput !== '') {
    $controller = new BarcodeController();
    // Pesan 3: prosesBarcode(kode)
    $hasil = $controller->prosesBarcode($kodeInput);

    if ($hasil['valid']) {
        // [Barcode valid] -> tampilkanRiwayatServis() (Diagram 10)
        $idKendaraan = (int) $hasil['kendaraan']['id_kendaraan'];
        $kodeBarcode = $hasil['barcode']['kode_barcode'];
        header('Location: riwayat_kendaraan.php?id=' . $idKendaraan . '&kode=' . rawurlencode($kodeBarcode));
        exit;
    }

    // [Barcode tidak valid] -> tampilkanPesanTidakValid()
    $pesanTidakValid = $hasil['pesan'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pindai Barcode - Smart Service BOS Cipayung</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">BOS &middot; Bengkel Hemat &amp; Baik <small>Smart Service Customer</small></div>
    <div class="info"><a href="login.php">Portal Admin</a></div>
</header>

<div class="login-wrap kartu" style="margin-top:40px">
    <div class="kepala">Pemindai Barcode Kendaraan &bull; Bengkel BOS Cipayung</div>
    <div class="isi-login">
        <h1>Pindai Barcode</h1>
        <p class="sub">Arahkan kamera ke stiker QR pada kendaraan Anda untuk melihat riwayat servis.</p>

        <?php if ($pesanTidakValid !== ''): ?>
            <!-- [Barcode tidak valid] -> tampilkanPesanTidakValid() (Diagram 11) -->
            <div class="notif bad">
                <strong>Barcode tidak valid.</strong><br>
                <?= e($pesanTidakValid) ?>
            </div>
            <div style="display:flex;gap:10px;margin:12px 0 18px">
                <a href="scan.php" class="btn utama">Pindai ulang</a>
                <a href="login.php" class="btn">Kembali ke halaman awal</a>
            </div>
        <?php endif; ?>

        <!-- Pesan 2: arahkanKamera() -->
        <div style="border:1px solid var(--garis);padding:12px;background:#f8fafc;margin-bottom:16px">
            <div id="reader" style="width:100%;max-width:360px;margin:0 auto"></div>
            <div style="text-align:center;margin-top:10px">
                <button type="button" id="btnMulaiKamera" class="btn utama">Aktifkan kamera pemindai</button>
                <button type="button" id="btnStopKamera" class="btn" style="display:none">Matikan kamera</button>
            </div>
            <p id="statusKamera" class="kecil" style="text-align:center;margin:8px 0 0">
                Pastikan izin kamera diaktifkan pada browser Anda.
            </p>
        </div>

        <hr>
        <p style="margin-top:0"><strong>Atau masukkan kode barcode secara manual:</strong></p>
        <form method="get" action="scan.php" style="display:flex;gap:8px">
            <input type="text" name="kode" value="<?= e($kodeInput) ?>" placeholder="Contoh: BOS-0248" required>
            <button type="submit" class="btn utama" style="white-space:nowrap">Cek barcode</button>
        </form>
        <p class="kecil" style="margin-top:12px">
            <a href="login.php">&larr; Kembali ke halaman awal</a>
        </p>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var btnMulai  = document.getElementById('btnMulaiKamera');
    var btnStop   = document.getElementById('btnStopKamera');
    var statusEl  = document.getElementById('statusKamera');
    var scanner   = null;
    var sedangJalan = false;

    function hentikanKamera() {
        if (scanner && sedangJalan) {
            scanner.stop().then(function () {
                sedangJalan = false;
                btnMulai.style.display = 'inline-block';
                btnStop.style.display  = 'none';
                statusEl.textContent   = 'Kamera dimatikan.';
            }).catch(function () {});
        }
    }

    btnMulai.addEventListener('click', function () {
        if (typeof Html5Qrcode === 'undefined') {
            statusEl.textContent = 'Library pemindai gagal dimuat. Gunakan input kode manual di bawah.';
            return;
        }
        scanner = new Html5Qrcode('reader');
        statusEl.textContent = 'Membuka kamera...';
        scanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 220, height: 220 } },
            function (teksTerbaca) {
                hentikanKamera();
                window.location.href = 'scan.php?kode=' + encodeURIComponent(teksTerbaca);
            },
            function () {}
        ).then(function () {
            sedangJalan = true;
            btnMulai.style.display = 'none';
            btnStop.style.display  = 'inline-block';
            statusEl.textContent   = 'Arahkan kamera ke kode QR pada stiker kendaraan.';
        }).catch(function () {
            statusEl.textContent = 'Kamera tidak tersedia atau izin ditolak. Gunakan input kode manual di bawah.';
        });
    });

    btnStop.addEventListener('click', hentikanKamera);
});
</script>
</body>
</html>
