<?php
/**
 * DIAGRAM 6 - BUAT BARCODE UNIK PER KENDARAAN  |  Halaman 4 Perancangan UI/UX (tombol "Buat +")
 * Boundary: BarcodeUI
 *
 * DIAGRAM 7 - CETAK STIKER BARCODE  |  Halaman 4 Perancangan UI/UX (Barcode kendaraan)
 * Boundary: CetakUI  (panel kanan "Pratinjau stiker" + tombol Cetak stiker)
 *
 * Pemetaan pesan Diagram 6:
 *   1-3  tombol "Buat +"        = pilihKendaraan() + klikBuatBarcode() -> buatBarcode(idKendaraan)
 *   alt  notifikasi barcode baru / barcode lama + tampilkan pratinjau barcode
 *
 * Pemetaan pesan Diagram 7:
 *   1-3  "Lihat ->" pada tabel  = pilihBarcode() + klikCetakStiker() -> getBarcode(id) -> tampilkanPratinjau()
 *   6-7  tombol "Cetak stiker"  = konfirmasiCetak() -> cetakStiker()
 *   alt  notifikasi berhasil (lalu dialog print) / pesan gagal
 */
require_once __DIR__ . '/../helpers/auth_guard.php';
require_once __DIR__ . '/../helpers/tampilan.php';
require_once __DIR__ . '/../controllers/BarcodeController.php';
wajibLogin();

$controller = new BarcodeController();

$filter  = ($_GET['filter'] ?? 'semua') === 'belum' ? 'belum' : 'semua';
$cari    = trim($_GET['q'] ?? '');
$halaman = max(1, (int) ($_GET['hal'] ?? 1));
$idBarcode = (int) ($_REQUEST['id'] ?? 0);
$format    = array_key_exists($_REQUEST['format'] ?? '', BarcodeController::FORMAT) ? $_REQUEST['format'] : '60x60';
$jumlah    = min(BarcodeController::MAKS_CETAK, max(1, (int) ($_POST['jumlah'] ?? 1)));

$pratinjau  = null;
$hasilBuat  = null;
$hasilCetak = null;
$areaCetak  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'buat_barcode') {
    // Diagram 6 - Pesan 2 & 3: klikBuatBarcode() -> buatBarcode(idKendaraan)
    $idKendaraan = (int) ($_POST['id_kendaraan'] ?? 0);
    $hasilBuat   = $controller->buatBarcode($idKendaraan);
    if ($hasilBuat['berhasil'] && $hasilBuat['id_barcode'] > 0) {
        $idBarcode = $hasilBuat['id_barcode'];
    }
}

if ($idBarcode > 0) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') !== 'buat_barcode') {
        // Diagram 7 - Pesan 6 & 7: konfirmasiCetak() -> cetakStiker()
        $hasilCetak = $controller->cetakStiker($idBarcode, $jumlah, $format);
        if ($hasilCetak['berhasil']) {
            $areaCetak = $hasilCetak['layout'];        // hanya tampil saat window.print()
        }
    }
    // Pesan 2 & 3: getBarcode(id) -> tampilkanPratinjau() / tampilkanBarcode()
    $pratinjau = $controller->getBarcode($idBarcode, $format);
}

$daftar = $controller->getDaftarKendaraan($filter, $cari, $halaman);

$judulHalaman = 'Barcode kendaraan';
$menuAktif    = 'barcode';
$paramUrl     = ['filter' => $filter, 'q' => $cari];
$atributBody  = ($hasilCetak && $hasilCetak['berhasil']) ? 'data-cetak="1"' : '';
$skrip        = ['https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js', '../assets/js/stiker.js'];
require __DIR__ . '/layout/header.php';
?>
<h1>Barcode kendaraan</h1>
<p class="sub">Satu kendaraan, satu barcode aktif untuk akses riwayat servis.</p>

<div class="banner" style="display:block">
    <strong>Satu identitas untuk seluruh perjalanan servis.</strong><br>
    Barcode aktif digunakan kembali. Sistem tidak membuat duplikat untuk kendaraan yang sama.
</div>

<?php if ($hasilBuat): ?>
    <!-- Diagram 6: barcodeBaru() -> tampilkanBarcodeBaru() / barcodeLama() -> tampilkanBarcode() -->
    <div class="notif <?= $hasilBuat['berhasil'] ? 'ok' : 'bad' ?>"><?= e($hasilBuat['pesan']) ?></div>
<?php endif; ?>

<?php if ($hasilCetak): ?>
    <?php if ($hasilCetak['berhasil']): ?>
        <!-- cetakBerhasil() -> tampilkanNotifikasiBerhasil() -->
        <div class="notif ok"><?= e($hasilCetak['pesan']) ?></div>
    <?php else: ?>
        <!-- cetakGagal() -> tampilkanPesanGagal() -->
        <div class="notif bad"><?= e($hasilCetak['pesan']) ?></div>
    <?php endif; ?>
<?php endif; ?>

<div class="dua-kolom" style="grid-template-columns:1fr 440px">
    <div class="kartu">
        <div class="kepala">Kendaraan bengkel</div>
        <div class="isi">
            <form method="get" class="cari">
                <input type="hidden" name="filter" value="<?= e($filter) ?>">
                <input type="text" name="q" value="<?= e($cari) ?>" placeholder="Cari nomor polisi atau ID kendaraan...">
            </form>
            <div class="tabs">
                <a href="?filter=semua" class="<?= $filter === 'semua' ? 'aktif' : '' ?>">Semua (<?= $daftar['totalSemua'] ?>)</a>
                <a href="?filter=belum" class="<?= $filter === 'belum' ? 'aktif' : '' ?>">Belum ada barcode (<?= $daftar['totalBelum'] ?>)</a>
            </div>

            <table class="data">
                <tr><th>Kendaraan</th><th>Barcode</th><th>Aksi</th></tr>
                <?php foreach ($daftar['data'] as $k): ?>
                    <tr class="<?= $k['id_barcode'] && (int) $k['id_barcode'] === $idBarcode ? 'dipilih' : '' ?>">
                        <td><strong><?= e($k['no_polisi']) ?><br><?= e($k['merk'] . ' ' . $k['tipe']) ?> &middot; <?= e($k['kode_kendaraan']) ?></strong></td>
                        <td><?= $k['id_barcode'] ? 'Aktif' : 'Belum dibuat' ?></td>
                        <td>
                            <?php if ($k['id_barcode']): ?>
                                <a href="?<?= e(http_build_query($paramUrl + ['id' => $k['id_barcode']])) ?>">Lihat &rarr;</a>
                            <?php else: ?>
                                <!-- Diagram 6 - Pesan 1 & 2: pilihKendaraan() + klikBuatBarcode() -->
                                <form method="post" action="barcode_kendaraan.php?<?= e(http_build_query($paramUrl)) ?>" style="display:inline">
                                    <input type="hidden" name="aksi" value="buat_barcode">
                                    <input type="hidden" name="id_kendaraan" value="<?= (int) $k['id_kendaraan'] ?>">
                                    <button type="submit" class="btn">Buat +</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$daftar['data']): ?><tr><td colspan="3">Tidak ada kendaraan.</td></tr><?php endif; ?>
            </table>
            <?= paginasi($daftar['total'], $halaman, Barcode::PER_HALAMAN, $paramUrl) ?>
        </div>
    </div>

    <!-- Panel kanan: Pratinjau stiker -->
    <div class="kartu pratinjau">
        <div class="kepala">Pratinjau stiker</div>
        <div class="isi">
            <?php if ($pratinjau): ?>
                <?= $pratinjau['layout'] ?>
                <form method="post" action="barcode_kendaraan.php?<?= e(http_build_query($paramUrl)) ?>">
                    <input type="hidden" name="id" value="<?= (int) $idBarcode ?>">
                    <div class="kontrol-cetak">
                        <div>
                            <div class="kecil">Format label</div>
                            <select name="format" id="format">
                                <?php foreach (array_keys(BarcodeController::FORMAT) as $f): ?>
                                    <option value="<?= e($f) ?>" <?= $f === $format ? 'selected' : '' ?>>
                                        <?= e(str_replace('x', ' × ', $f)) ?> mm
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <div class="kecil">Jumlah cetak</div>
                            <div class="stepper">
                                <button type="button" data-langkah="-1">&minus;</button>
                                <input type="text" name="jumlah" id="jumlah" value="<?= (int) $jumlah ?>">
                                <button type="button" data-langkah="1">+</button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn utama penuh">Cetak stiker</button>
                </form>
                <p class="kecil">QR memakai alamat contoh dari config. Ukuran label usulan; uji hasil cetak sebelum dipasang.</p>
            <?php else: ?>
                <p>Pilih kendaraan lalu klik "Lihat" untuk melihat pratinjau stiker.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
