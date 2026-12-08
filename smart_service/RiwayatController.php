<?php
require_once __DIR__ . '/../models/Kendaraan.php';
require_once __DIR__ . '/../models/RiwayatServis.php';

/** Controller riwayat kendaraan (DIAGRAM 10 - Lihat Riwayat Servis Kendaraan) */
class RiwayatController
{
    private Kendaraan $kendaraan;
    private RiwayatServis $riwayat;

    public function __construct()
    {
        $this->kendaraan = new Kendaraan();
        $this->riwayat   = new RiwayatServis();
    }

    /**
     * Pesan 2: getRiwayat(id) -> daftarRiwayat()
     * @return array ['ditemukan' => bool, 'kendaraan' => ?array, 'data' => array]
     */
    public function getRiwayat(int $idKendaraan): array
    {
        $dataKendaraan = $this->kendaraan->getKendaraan($idKendaraan);
        if ($dataKendaraan === null) {
            return [
                'ditemukan' => false,
                'kendaraan' => null,
                'data'      => [],
            ];
        }

        // Pesan 3: queryRiwayat(id) -> dataRiwayat
        $dataRiwayat = $this->riwayat->queryRiwayatKendaraan($idKendaraan);

        return [
            'ditemukan' => true,
            'kendaraan' => $dataKendaraan,
            'data'      => $dataRiwayat,
        ];
    }
}
