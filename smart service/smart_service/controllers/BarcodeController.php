<?php
require_once __DIR__ . '/../models/Barcode.php';
require_once __DIR__ . '/../helpers/auth_guard.php';

/** Controller barcode (DIAGRAM 7 - Cetak Stiker Barcode) */
class BarcodeController
{
    /** Format label yang tersedia: kode => [lebar mm, tinggi mm, ukuran QR px] */
    public const FORMAT = [
        '60x60' => [60, 60, 110],
        '50x50' => [50, 50, 90],
        '40x40' => [40, 40, 70],
    ];
    public const MAKS_CETAK = 50;

    private Barcode $barcode;

    public function __construct()
    {
        $this->barcode = new Barcode();
    }

    /** Pendukung pilihBarcode: daftar kendaraan + status barcode (tabel di Halaman 4). */
    public function getDaftarKendaraan(string $filter, string $cari, int $halaman): array
    {
        return [
            'data'       => $this->barcode->getDaftarKendaraan($filter, $cari, $halaman),
            'total'      => $this->barcode->hitungKendaraan($filter, $cari),
            'totalSemua' => $this->barcode->hitungKendaraan('semua'),
            'totalBelum' => $this->barcode->hitungKendaraan('belum'),
        ];
    }

    /**
     * Pesan 3: getBarcode(id) -> pratinjauStiker
     * @return array|null ['data' => array, 'layout' => string]
     */
    public function getBarcode(int $idBarcode, string $format = '60x60'): ?array
    {
        // Pesan 4: getDataBarcode(id)
        $dataBarcode = $this->barcode->getDataBarcode($idBarcode);
        if ($dataBarcode === null) {
            return null;
        }

        // Pesan 5: susunLayoutStiker() (self-message)
        return ['data' => $dataBarcode, 'layout' => $this->susunLayoutStiker($dataBarcode, $format)];
    }

    /**
     * Pesan 7: cetakStiker()
     * @return array ['berhasil' => bool, 'pesan' => string, 'layout' => string]
     */
    public function cetakStiker(int $idBarcode, int $jumlah = 1, string $format = '60x60'): array
    {
        $jumlah    = min(self::MAKS_CETAK, max(1, $jumlah));
        $pratinjau = $this->getBarcode($idBarcode, $format);

        if ($pratinjau !== null) {
            // Satu layout diulang sebanyak jumlah cetak
            $layout = str_repeat($pratinjau['layout'], $jumlah);

            // Pesan 8: kirimKePrinter(layout) (self-message)
            if ($this->kirimKePrinter($layout)) {
                // [Cetak berhasil] -> cetakBerhasil()
                return ['berhasil' => true, 'pesan' => "$jumlah stiker siap dicetak.", 'layout' => $layout];
            }
        }

        // [Cetak gagal] -> cetakGagal()
        return ['berhasil' => false, 'pesan' => 'Stiker gagal dicetak. Data barcode tidak ditemukan.', 'layout' => ''];
    }

    /** Menyusun layout HTML stiker: judul, QR, nomor polisi, keterangan. */
    private function susunLayoutStiker(array $data, string $format): string
    {
        [$lebar, $tinggi, $ukuranQr] = self::FORMAT[$format] ?? self::FORMAT['60x60'];

        $teksQr = Database::konfigurasi('url_scan') . rawurlencode($data['kode_barcode']);
        $plat   = e($data['no_polisi']);

        return '<div class="stiker" style="width:' . $lebar . 'mm;height:' . $tinggi . 'mm">'
             . '<div class="s-judul">BOS / SMART SERVICE</div>'
             . '<div class="s-sub">Bengkel BOS Cipayung</div>'
             . '<div class="qr" data-teks="' . e($teksQr) . '" data-ukuran="' . $ukuranQr . '"></div>'
             . '<div class="s-plat">' . $plat . '</div>'
             . '<div class="s-ket">Pindai untuk melihat riwayat servis</div>'
             . '</div>';
    }

    /**
     * Mengirim layout ke printer.
     * Pada aplikasi web, pencetakan fisik dilakukan browser lewat window.print()
     * di sisi UI; method ini memastikan layout valid dan siap dikirim.
     */
    private function kirimKePrinter(string $layout): bool
    {
        return trim($layout) !== '';
    }
}
