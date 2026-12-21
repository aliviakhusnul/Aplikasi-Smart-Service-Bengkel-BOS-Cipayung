<?php
/**
 * DIAGRAM 5 - VALIDASI DATA TRANSAKSI  |  Halaman 3 Perancangan UI/UX (Sinkronisasi & validasi)
 * Boundary: ValidasiUI  (panel kanan "Tinjau transaksi" = Tandai valid / Tidak valid)
 */
require_once __DIR__ . '/../helpers/auth_guard.php';
require_once __DIR__ . '/../helpers/tampilan.php';
require_once __DIR__ . '/../controllers/ValidasiController.php';
wajibLogin();

$controller = new ValidasiController();
$tabValid   = ['belum', 'valid', 'tidak_valid'];

// ---- Pesan 4: klikValidasi() (Tandai valid) / Tidak valid, memakai pola Post-Redirect-Get ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int) ($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'valid') {
        $hasil = $controller->validasiTransaksi($id);                 // Pesan 5: validasiData()
        $_SESSION['flash'] = count($hasil['masalah']) === 0
            ? ['jenis' => 'ok',  'pesan' => 'Transaksi berhasil ditandai valid.', 'masalah' => []]   // hasilValid()
            : ['jenis' => 'bad', 'pesan' => 'Transaksi tidak lolos validasi:',
               'masalah' => $hasil['masalah'][0]['masalah']];                                         // daftarMasalah()
    } elseif ($aksi === 'tidak_valid') {
        $controller->tandaiTidakValid($id);
        $_SESSION['flash'] = ['jenis' => 'bad', 'pesan' => 'Transaksi ditandai tidak valid.', 'masalah' => []];
    }
    $tabAsal = in_array($_POST['tab'] ?? '', $tabValid, true) ? $_POST['tab'] : 'belum';
    header('Location: validasi.php?' . http_build_query(['tab' => $tabAsal, 'q' => $_POST['q'] ?? '']));
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ---- Pesan 1-3: pilihValidasi() -> getTransaksi() -> tampilkanDataTransaksi() ----
$tab     = in_array($_GET['tab'] ?? '', $tabValid, true) ? $_GET['tab'] : 'belum';
$cari    = trim($_GET['q'] ?? '');
$halaman = max(1, (int) ($_GET['hal'] ?? 1));
$hasil   = $controller->getTransaksi($tab, $cari, $halaman);
$data    = $hasil['data'];
$jumlah  = $hasil['jumlah'];

// Transaksi yang sedang ditinjau (default: baris pertama)
$terpilih = null;
foreach ($data as $baris) {
    if ((int) $baris['id_transaksi'] === (int) ($_GET['id'] ?? 0)) { $terpilih = $baris; }
}
$terpilih = $terpilih ?? ($data[0] ?? null);

$judulHalaman = 'Sinkronisasi & validasi';
$menuAktif    = 'validasi';
$namaTab      = ['belum' => 'Menunggu', 'valid' => 'Valid', 'tidak_valid' => 'Tidak valid'];
$paramUrl     = ['tab' => $tab, 'q' => $cari];
require __DIR__ . '/layout/header.php';
?>
<h1>Sinkronisasi &amp; validasi</h1>
<p class="sub">Tarik transaksi dari sistem utama, lalu periksa sebelum dipublikasikan.</p>

<div class="kartu">
    <div class="kepala">Database transaksi utama</div>
    <div class="isi" style="display:flex;justify-content:space-between;align-items:center">
        <span><strong style="color:var(--hijau)">&bull; Terhubung</strong></span>
        <!-- Diagram 3 (Sinkronisasi Data Transaksi) belum diimplementasikan -->
        <button class="btn utama" disabled>Sinkronkan sekarang</button>
    </div>
</div>

<div class="ringkas" style="margin-top:18px">
    <span><?= array_sum($jumlah) ?> transaksi terbaca</span>
    <span class="menunggu"><?= $jumlah['belum'] ?> menunggu validasi</span>
    <span class="valid"><?= $jumlah['valid'] ?> sudah valid</span>
    <span class="gagal"><?= $jumlah['tidak_valid'] ?> tidak valid</span>
</div>

<?php if ($flash): ?>
    <div class="notif <?= e($flash['jenis']) ?>">
        <?= e($flash['pesan']) ?>
        <?php if ($flash['masalah']): ?>
            <ul><?php foreach ($flash['masalah'] as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="dua-kolom">
    <div>
        <h2 style="margin-top:0">Data transaksi</h2>
        <div class="tabs">
            <?php foreach ($namaTab as $kunci => $nama): ?>
                <a href="?tab=<?= e($kunci) ?>" class="<?= $kunci === $tab ? 'aktif' : '' ?>"><?= e($nama) ?> (<?= $jumlah[$kunci] ?>)</a>
            <?php endforeach; ?>
        </div>
        <form method="get" class="cari">
            <input type="hidden" name="tab" value="<?= e($tab) ?>">
            <input type="text" name="q" value="<?= e($cari) ?>" placeholder="Cari nomor polisi atau ID transaksi...">
        </form>

        <table class="data">
            <tr><th>ID / Kendaraan</th><th>Layanan</th><th>Aksi</th></tr>
            <?php foreach ($data as $t): ?>
                <tr class="<?= $terpilih && $t['id_transaksi'] === $terpilih['id_transaksi'] ? 'dipilih' : '' ?>">
                    <td><strong><?= e($t['kode_transaksi']) ?><br><?= e($t['no_polisi'] ?: '(kosong)') ?></strong></td>
                    <td><?= e($t['jenis_servis'] ?: '(kosong)') ?><br>
                        <?= e(formatTanggal($t['tanggal_servis'])) ?> &middot; <?= e(formatKm((int) $t['odometer'])) ?></td>
                    <td><a href="?<?= e(http_build_query($paramUrl + ['id' => $t['id_transaksi']])) ?>">Tinjau &rarr;</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$data): ?><tr><td colspan="3">Tidak ada transaksi.</td></tr><?php endif; ?>
        </table>
        <?= paginasi($hasil['total'], $halaman, Transaksi::PER_HALAMAN, $paramUrl) ?>
    </div>

    <!-- Panel kanan: Tinjau transaksi -->
    <div class="kartu">
        <div class="kepala">Tinjau transaksi</div>
        <div class="isi">
        <?php if ($terpilih): ?>
            <div class="status-<?= e($terpilih['status_validasi']) ?>">
                <?= ['belum' => 'Menunggu validasi', 'valid' => 'Sudah valid', 'tidak_valid' => 'Tidak valid'][$terpilih['status_validasi']] ?>
            </div>
            <div class="kecil"><?= e($terpilih['kode_transaksi']) ?></div>
            <div class="plat"><?= e($terpilih['no_polisi'] ?: '(kosong)') ?></div>
            <div><?= $terpilih['merk'] ? e($terpilih['merk'] . ' ' . $terpilih['tipe'] . ' · ' . $terpilih['tahun']) : 'Kendaraan belum terdaftar' ?></div>
            <br>
            <div class="baris-detail"><span>Layanan</span><span><?= e($terpilih['jenis_servis'] ?: '-') ?></span></div>
            <div class="baris-detail"><span>Tanggal</span><span><?= e(formatTanggal($terpilih['tanggal_servis'])) ?></span></div>
            <div class="baris-detail"><span>Odometer</span><span><?= e(formatKm((int) $terpilih['odometer'])) ?></span></div>
            <div class="baris-detail"><span>Total transaksi</span><span><?= e(formatRupiah((float) $terpilih['biaya'])) ?></span></div>
            <?php if ($terpilih['catatan_validasi']): ?>
                <div class="notif bad"><?= e($terpilih['catatan_validasi']) ?></div>
            <?php endif; ?>

            <?php if ($terpilih['status_validasi'] === 'belum'): ?>
                <p class="kecil">Data valid akan terlihat di riwayat pelanggan.<br>Pastikan kendaraan dan layanan sesuai.</p>
                <form method="post" action="validasi.php" style="display:flex;gap:10px">
                    <input type="hidden" name="id"  value="<?= (int) $terpilih['id_transaksi'] ?>">
                    <input type="hidden" name="tab" value="<?= e($tab) ?>">
                    <input type="hidden" name="q"   value="<?= e($cari) ?>">
                    <button class="btn utama" style="flex:1" name="aksi" value="valid">Tandai valid</button>
                    <button class="btn" style="flex:1" name="aksi" value="tidak_valid">Tidak valid</button>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <p>Pilih transaksi lalu klik "Tinjau".</p>
        <?php endif; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
