<?php
/**
 * DIAGRAM 8 - LIHAT REKAP RIWAYAT SERVIS  |  Halaman Rekap riwayat servis (Admin)
 * Boundary: RekapUI
 *
 * Pemetaan pesan:
 *   1    menu "Rekap riwayat servis" = pilihRekap()
 *   2-3  form filter periode/kendaraan = inputFilter(periode, kendaraan) -> getRekap(filter)
 *   alt  [Data ditemukan]     tampilkanRekap(data) -> tampilkanRekapServis()
 *        [Data tidak ditemukan] dataKosong() -> tampilkanDataTidakAda()
 */
require_once __DIR__ . '/../helpers/auth_guard.php';
require_once __DIR__ . '/../helpers/tampilan.php';
require_once __DIR__ . '/../controllers/LaporanController.php';
wajibLogin();

$controller = new LaporanController();

// Pesan 2: inputFilter(periode, kendaraan)
$dari      = trim($_GET['dari'] ?? '');
$sampai    = trim($_GET['sampai'] ?? '');
$kendaraan = trim($_GET['kendaraan'] ?? '');
$status    = $_GET['status'] ?? 'semua';
if (!in_array($status, ['semua', 'valid', 'belum', 'tidak_valid'], true)) {
    $status = 'semua';
}
$halaman = max(1, (int) ($_GET['hal'] ?? 1));

$filter = [
    'dari'      => $dari,
    'sampai'    => $sampai,
    'kendaraan' => $kendaraan,
    'status'    => $status === 'semua' ? '' : $status,
];

// Pesan 3: getRekap(filter)
$rekap = $controller->getRekap($filter, $halaman);

$labelStatus = [
    'valid'       => 'Valid',
    'belum'       => 'Menunggu',
    'tidak_valid' => 'Tidak valid',
];

$judulHalaman = 'Rekap riwayat servis';
$menuAktif    = 'rekap';
$paramUrl     = array_filter([
    'dari'      => $dari,
    'sampai'    => $sampai,
    'kendaraan' => $kendaraan,
    'status'    => $status !== 'semua' ? $status : '',
], static fn($v) => $v !== '');
require __DIR__ . '/layout/header.php';
?>
<h1>Rekap riwayat servis</h1>
<p class="sub">Laporan riwayat servis kendaraan berdasarkan periode dan nomor polisi.</p>

<div class="kartu" style="margin-bottom:16px">
    <div class="kepala">Filter rekap riwayat servis</div>
    <div class="isi">
        <form method="get" action="rekap_servis.php" style="display:grid;grid-template-columns:160px 160px 1fr 150px auto auto;gap:10px;align-items:end">
            <div>
                <div class="kecil" style="margin-bottom:4px">Dari tanggal</div>
                <input type="date" name="dari" value="<?= e($dari) ?>">
            </div>
            <div>
                <div class="kecil" style="margin-bottom:4px">Sampai tanggal</div>
                <input type="date" name="sampai" value="<?= e($sampai) ?>">
            </div>
            <div>
                <div class="kecil" style="margin-bottom:4px">Kendaraan / Servis</div>
                <input type="text" name="kendaraan" value="<?= e($kendaraan) ?>" placeholder="Nomor polisi, ID kendaraan, atau jenis servis...">
            </div>
            <div>
                <div class="kecil" style="margin-bottom:4px">Status validasi</div>
                <select name="status">
                    <option value="semua" <?= $status === 'semua' ? 'selected' : '' ?>>Semua status</option>
                    <option value="valid" <?= $status === 'valid' ? 'selected' : '' ?>>Valid saja</option>
                    <option value="belum" <?= $status === 'belum' ? 'selected' : '' ?>>Menunggu</option>
                    <option value="tidak_valid" <?= $status === 'tidak_valid' ? 'selected' : '' ?>>Tidak valid</option>
                </select>
            </div>
            <button type="submit" class="btn utama">Tampilkan</button>
            <a href="rekap_servis.php" class="btn">Reset</a>
        </form>
    </div>
</div>

<div class="ringkas">
    <span>Total riwayat: <strong><?= $rekap['ringkasan']['total_servis'] ?> servis</strong></span>
    <span>Kendaraan unik: <strong><?= $rekap['ringkasan']['total_kendaraan'] ?> unit</strong></span>
    <span>Total biaya: <strong><?= formatRupiah($rekap['ringkasan']['total_biaya']) ?></strong></span>
</div>

<?php if ($rekap['ada']): ?>
    <!-- [Data ditemukan] -> tampilkanRekap(data) -> tampilkanRekapServis() -->
    <div class="kartu">
        <div class="kepala">Daftar rekap riwayat servis</div>
        <div class="isi">
            <table class="data">
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Transaksi</th>
                    <th>Kendaraan</th>
                    <th>Jenis Servis</th>
                    <th>Odometer</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($rekap['data'] as $r): ?>
                    <tr>
                        <td><?= formatTanggal($r['tanggal_servis']) ?></td>
                        <td><strong><?= e($r['kode_transaksi']) ?></strong></td>
                        <td>
                            <strong><?= e($r['no_polisi'] ?: '-') ?></strong>
                            <?php if (!empty($r['merk'])): ?>
                                <br><span class="kecil"><?= e($r['merk'] . ' ' . $r['tipe']) ?> &middot; <?= e($r['kode_kendaraan']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($r['jenis_servis'] ?: '-') ?></td>
                        <td><?= formatKm((int) $r['odometer']) ?></td>
                        <td><?= formatRupiah((float) $r['biaya']) ?></td>
                        <td>
                            <span class="status-<?= e($r['status_validasi']) ?>">
                                <?= e($labelStatus[$r['status_validasi']] ?? $r['status_validasi']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <?= paginasi($rekap['total'], $halaman, RiwayatServis::PER_HALAMAN, $paramUrl) ?>
        </div>
    </div>
<?php else: ?>
    <!-- [Data tidak ditemukan] -> dataKosong() -> tampilkanDataTidakAda() -->
    <div class="notif bad">
        <strong>Data tidak ditemukan.</strong> Tidak ada riwayat servis yang sesuai dengan filter yang dipilih.
    </div>
<?php endif; ?>

<?php require __DIR__ . '/layout/footer.php'; ?>
