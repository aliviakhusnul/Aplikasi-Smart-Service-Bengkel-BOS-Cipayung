<?php
require_once __DIR__ . '/../models/Barcode.php';
require_once __DIR__ . '/../models/Kendaraan.php';
require_once __DIR__ . '/../helpers/auth_guard.php';

/** Controller barcode (DIAGRAM 6, 7, 9) */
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
    private Kendaraan $kendaraan;

    public function __construct()
    {
        $this->barcode   = new Barcode();
        $this->kendaraan = new Kendaraan();
    }

    /**
     * Diagram 6 - Pesan 3: buatBarcode(idKendaraan)
     * @return array ['berhasil' => bool, 'baru' => bool, 'id_barcode' => int, 'kode_barcode' => string, 'pesan' => string]
     */
    public function buatBarcode(int $idKendaraan): array
    {
        $dataKendaraan = $this->kendaraan->getKendaraan($idKendaraan);
        if ($dataKendaraan === null) {
            return [
                'berhasil'     => false,
                'baru'         => false,
                'id_barcode'   => 0,
                'kode_barcode' => '',
                'pesan'        => 'Data kendaraan tidak ditemukan.',
            ];
        }

        // Pesan 4: cekBarcode(idKendaraan) -> hasilCek
        $hasilCek = $this->barcode->cekBarcode($idKendaraan);
        if ($hasilCek !== null) {
            // [Barcode sudah ada] -> barcodeLama()
            return [
                'berhasil'     => true,
                'baru'         => false,
                'id_barcode'   => (int) $hasilCek['id_barcode'],
                'kode_barcode' => $hasilCek['kode_barcode'],
                'pesan'        => 'Kendaraan ' . $dataKendaraan['no_polisi'] . ' sudah memiliki barcode (' . $hasilCek['kode_barcode'] . ').',
            ];
        }

        // [Barcode belum ada] -> Pesan 5: generateKodeUnik() (self-message)
        $kodeUnik = $this->generateKodeUnik($dataKendaraan['kode_kendaraan'] ?? null);

        // Pesan 6: simpanBarcode(kode) -> barcodeTersimpan
        $idBarcodeBaru = $this->barcode->simpanBarcode($idKendaraan, $kodeUnik);

        // barcodeBaru() -> tampilkanBarcodeBaru()
        return [
            'berhasil'     => true,
            'baru'         => true,
            'id_barcode'   => $idBarcodeBaru,
            'kode_barcode' => $kodeUnik,
            'pesan'        => 'Barcode unik berhasil dibuat untuk ' . $dataKendaraan['no_polisi'] . ' (' . $kodeUnik . ').',
        ];
    }

    /**
     * Diagram 9 - Pesan 3: prosesBarcode(kode)
     * Menerima kode barcode mentah (misal "BOS-0248") atau URL hasil scan QR ("...?kode=BOS-0248").
     * @return array ['valid' => bool, 'barcode' => ?array, 'kendaraan' => ?array, 'pesan' => string]
     */
    public function prosesBarcode(string $kode): array
    {
        $kodeBersih = $this->ekstrakKodeBarcode($kode);
        if ($kodeBersih === '') {
            return [
                'valid'     => false,
                'barcode'   => null,
                'kendaraan' => null,
                'pesan'     => 'Barcode tidak valid. Kode barcode tidak boleh kosong.',
            ];
        }

        // Pesan 4: cariBarcode(kode) -> dataBarcode
        $dataBarcode = $this->barcode->cariBarcode($kodeBersih);
        if ($dataBarcode === null) {
            // [Barcode tidak valid] -> barcodeTidakValid()
            return [
                'valid'     => false,
                'barcode'   => null,
                'kendaraan' => null,
                'pesan'     => 'Barcode tidak valid atau tidak terdaftar di sistem.',
            ];
        }

        // [Barcode valid] -> Pesan 5: getKendaraan(idKendaraan) -> dataKendaraan
        $dataKendaraan = $this->kendaraan->getKendaraan((int) $dataBarcode['id_kendaraan']);
        if ($dataKendaraan === null) {
            return [
                'valid'     => false,
                'barcode'   => $dataBarcode,
                'kendaraan' => null,
                'pesan'     => 'Barcode tidak valid. Data kendaraan tidak ditemukan.',
            ];
        }

        // barcodeValid(idKendaraan)
        return [
            'valid'     => true,
            'barcode'   => $dataBarcode,
            'kendaraan' => $dataKendaraan,
            'pesan'     => 'Barcode valid.',
        ];
    }

    /** Diagram 6 - Pesan 5: generateKodeUnik() */
    private function generateKodeUnik(?string $kodeKendaraan = null): string
    {
        if (!empty($kodeKendaraan) && !$this->barcode->kodeSudahDipakai($kodeKendaraan)) {
            return $kodeKendaraan;
        }

        do {
            $kandidat = 'BOS-' . strtoupper(bin2hex(random_bytes(3)));
        } while ($this->barcode->kodeSudahDipakai($kandidat));

        return $kandidat;
    }

    /** Mengambil nilai kode dari input langsung ataupun URL QR (?kode=...). */
    private function ekstrakKodeBarcode(string $input): string
    {
        $input = trim($input);
        if ($input === '') {
            return '';
        }

        if (preg_match('/^https?:\/\//i', $input)) {
            $query = parse_url($input, PHP_URL_QUERY);
            if ($query) {
                parse_str($query, $hasilQuery);
                if (!empty($hasilQuery['kode'])) {
                    return trim((string) $hasilQuery['kode']);
                }
            }
        }

        return $input;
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
