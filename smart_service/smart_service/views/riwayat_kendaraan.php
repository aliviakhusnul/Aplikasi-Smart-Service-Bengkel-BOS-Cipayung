<?php
/**
 * DIAGRAM 10 - LIHAT RIWAYAT SERVIS KENDARAAN  |  Halaman Riwayat Customer (Publik)
 * Boundary: RiwayatUI
 *
 * Pemetaan pesan:
 *   1  pilihRiwayat(idKendaraan) (dari hasil pindai barcode yang valid)
 *   2  getRiwayat(id) -> RiwayatController
 *   4  daftarRiwayat() -> tampilkanDaftarRiwayat()
 */
require_once __DIR__ . '/../helpers/auth_guard.php';
require_once __DIR__ . '/../helpers/tampilan.php';
require_once __DIR__ . '/../controllers/RiwayatController.php';

$idKendaraan = (int) ($_GET['id'] ?? 0);
$kodeBarcode = trim($_GET['kode'] ?? '');

$controller = new RiwayatController();
// Pesan 2: getRiwayat(id)
$hasil = $controller->getRiwayat($idKendaraan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Servis Kendaraan - Smart Service BOS Cipayung</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">BOS &middot; Bengkel Hemat &amp; Baik <small>Smart Service Customer</small></div>
    <div class="info"><a href="scan.php">Pindai Barcode Lain</a></div>
</header>

<div style="max-width:860px;margin:28px auto;padding:0 12px">
    <div class="panel-utama">
        <?php if (!$hasil['ditemukan']): ?>
            <h1>Data Kendaraan Tidak Ditemukan</h1>
            <div class="notif bad">
                Kendaraan tidak terdaftar atau tautan riwayat servis tidak valid.
            </div>
            <p><a href="scan.php" class="btn utama">Pindai barcode kembali</a></p>
        <?php else: ?>
            <?php $k = $hasil['kendaraan']; ?>
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
                <div>
                    <h1>Riwayat Servis Kendaraan</h1>
                    <p class="sub">Catatan servis tervalidasi resmi Bengkel BOS Cipayung.</p>
                </div>
                <a href="scan.php" class="btn">Pindai barcode lain</a>
            </div>

            <div class="kartu" style="margin-bottom:18px">
                <div class="kepala">Informasi Kendaraan</div>
                <div class="isi" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px">
                    <div>
                        <div class="kecil">Nomor Polisi</div>
                        <div class="plat" style="margin:2px 0"><?= e($k['no_polisi']) ?></div>
                    </div>
                    <div>
                        <div class="kecil">Kendaraan</div>
                        <strong><?= e($k['merk'] . ' ' . $k['tipe']) ?> (<?= e((string) $k['tahun']) ?>)</strong>
                    </div>
                    <div>
                        <div class="kecil">ID Kendaraan</div>
                        <strong><?= e($k['kode_kendaraan']) ?></strong>
                    </div>
                    <div>
                        <div class="kecil">Kode Barcode</div>
                        <strong><?= e($k['kode_barcode'] ?: $kodeBarcode ?: '-') ?></strong>
                    </div>
                </div>
            </div>

            <!-- Pesan 4: daftarRiwayat() -> tampilkanDaftarRiwayat() -->
            <div class="kartu">
                <div class="kepala">Daftar Riwayat Servis (<?= count($hasil['data']) ?> catatan)</div>
                <div class="isi">
                    <?php if ($hasil['data']): ?>
                        <table class="data">
                            <tr>
                                <th>Tanggal Servis</th>
                                <th>Kode Transaksi</th>
                                <th>Jenis Servis</th>
                                <th>Odometer</th>
                                <th>Biaya</th>
                            </tr>
                            <?php foreach ($hasil['data'] as $r): ?>
                                <tr>
                                    <td><?= formatTanggal($r['tanggal_servis']) ?></td>
                                    <td><strong><?= e($r['kode_transaksi']) ?></strong></td>
                                    <td><?= e($r['jenis_servis'] ?: '-') ?></td>
                                    <td><?= formatKm((int) $r['odometer']) ?></td>
                                    <td><?= formatRupiah((float) $r['biaya']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    <?php else: ?>
                        <div class="notif" style="background:var(--kuning);border-color:#e0c36a;color:#5a3a00">
                            Belum ada riwayat servis yang tervalidasi untuk kendaraan ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
