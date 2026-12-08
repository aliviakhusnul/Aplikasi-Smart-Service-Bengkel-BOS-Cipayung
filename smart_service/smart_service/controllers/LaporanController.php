<?php
require_once __DIR__ . '/../models/RiwayatServis.php';

/** Controller laporan (DIAGRAM 8 - Lihat Rekap Riwayat Servis) */
class LaporanController
{
    private RiwayatServis $riwayat;

    public function __construct()
    {
        $this->riwayat = new RiwayatServis();
    }

    /**
     * Pesan 3: getRekap(filter)
     * @return array ['ada' => bool, 'data' => array, 'total' => int, 'ringkasan' => array]
     */
    public function getRekap(array $filter, int $halaman = 1): array
    {
        // Pesan 4: queryRiwayat(filter) -> dataRiwayat
        $data      = $this->riwayat->queryRiwayatRekap($filter, $halaman);
        $total     = $this->riwayat->hitungRekap($filter);
        $ringkasan = $this->riwayat->ringkasanRekap($filter);

        return [
            'ada'       => $total > 0,
            'data'      => $data,
            'total'     => $total,
            'ringkasan' => $ringkasan,
        ];
    }
}
