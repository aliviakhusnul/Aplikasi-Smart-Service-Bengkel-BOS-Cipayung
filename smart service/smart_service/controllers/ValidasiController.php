<?php
require_once __DIR__ . '/../models/Transaksi.php';

/** Controller validasi data transaksi (DIAGRAM 5) */
class ValidasiController
{
    private Transaksi $transaksi;

    public function __construct()
    {
        $this->transaksi = new Transaksi();
    }

    /**
     * Pesan 2: getTransaksi() -> memanggil getDataTransaksi() (Pesan 3)
     * @return array ['data' => array, 'total' => int, 'jumlah' => array per status]
     */
    public function getTransaksi(string $status = 'belum', string $cari = '', int $halaman = 1): array
    {
        return [
            'data'   => $this->transaksi->getDataTransaksi($status, $cari, $halaman),
            'total'  => $this->transaksi->hitungData($status, $cari),
            'jumlah' => $this->transaksi->hitungPerStatus(),
        ];
    }

    /**
     * Tombol "Tandai valid" pada panel Tinjau transaksi (Pesan 4 -> 5).
     * Transaksi dipilih berdasarkan id, lalu dikirim ke validasiData().
     */
    public function validasiTransaksi(int $idTransaksi): array
    {
        $baris = $this->transaksi->getTransaksiById($idTransaksi);
        if ($baris === null) {
            return ['valid' => 0, 'masalah' => [[
                'id_transaksi' => $idTransaksi, 'kode' => '-', 'masalah' => ['Transaksi tidak ditemukan'],
            ]]];
        }
        return $this->validasiData([$baris]);
    }

    /**
     * Pesan 5: validasiData(data)
     * @return array ['valid' => int, 'masalah' => array]
     */
    public function validasiData(array $dataTransaksi): array
    {
        $jumlahValid   = 0;
        $daftarMasalah = [];

        foreach ($dataTransaksi as $baris) {
            // Pesan 6: cekKelengkapanKesesuaian() (self-message)
            $masalah = $this->cekKelengkapanKesesuaian($baris);

            if (count($masalah) === 0) {
                // [Data valid] Pesan 7: updateStatus(valid)
                $this->transaksi->updateStatus((int) $baris['id_transaksi'], 'valid');
                $jumlahValid++;
            } else {
                // [Data tidak valid] Pesan 8: updateStatus(tidakValid)
                $this->transaksi->updateStatus((int) $baris['id_transaksi'], 'tidak_valid', implode('; ', $masalah));
                $daftarMasalah[] = [
                    'id_transaksi' => $baris['id_transaksi'],
                    'kode'         => $baris['kode_transaksi'],
                    'masalah'      => $masalah,
                ];
            }
        }
        return ['valid' => $jumlahValid, 'masalah' => $daftarMasalah];
    }

    /** Tombol "Tidak valid": admin menolak transaksi secara manual. */
    public function tandaiTidakValid(int $idTransaksi): bool
    {
        return $this->transaksi->updateStatus($idTransaksi, 'tidak_valid', 'Ditandai tidak valid oleh admin');
    }

    /**
     * Memeriksa kelengkapan & kesesuaian satu baris transaksi.
     * @return string[] daftar masalah (kosong = data valid)
     */
    private function cekKelengkapanKesesuaian(array $baris): array
    {
        $masalah = [];

        if (trim((string) $baris['no_polisi']) === '') {
            $masalah[] = 'Nomor polisi kosong';
        } elseif (!preg_match('/^[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{0,3}$/', $baris['no_polisi'])) {
            $masalah[] = 'Format nomor polisi tidak sesuai';
        }
        if (empty($baris['tanggal_servis'])) {
            $masalah[] = 'Tanggal servis kosong';
        }
        if (trim((string) $baris['jenis_servis']) === '') {
            $masalah[] = 'Jenis layanan kosong';
        }
        if ((int) $baris['odometer'] <= 0) {
            $masalah[] = 'Odometer tidak valid';
        }
        if ((float) $baris['biaya'] <= 0) {
            $masalah[] = 'Total transaksi harus lebih dari 0';
        }
        return $masalah;
    }
}
