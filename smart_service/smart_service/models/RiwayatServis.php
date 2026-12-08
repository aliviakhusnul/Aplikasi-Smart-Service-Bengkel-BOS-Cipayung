<?php
require_once __DIR__ . '/../config/Database.php';

/** Entity RiwayatServis (DIAGRAM 8 & DIAGRAM 10) */
class RiwayatServis
{
    public const PER_HALAMAN = 10;

    /**
     * Diagram 8 - Pesan 4: queryRiwayat(filter) -> dataRiwayat
     * Mengambil daftar riwayat servis untuk halaman Rekap Admin.
     */
    public function queryRiwayatRekap(array $filter, int $halaman = 1): array
    {
        [$where, $param] = $this->susunKondisiRekap($filter);
        $offset = max(0, ($halaman - 1) * self::PER_HALAMAN);

        $sql = "SELECT t.id_transaksi, t.kode_transaksi, t.no_polisi, t.tanggal_servis,
                       t.jenis_servis, t.odometer, t.biaya, t.status_validasi, t.catatan_validasi,
                       k.id_kendaraan, k.kode_kendaraan, k.merk, k.tipe, k.tahun
                FROM transaksi t
                LEFT JOIN kendaraan k ON k.no_polisi = t.no_polisi
                WHERE $where
                ORDER BY t.tanggal_servis DESC, t.id_transaksi DESC
                LIMIT " . self::PER_HALAMAN . " OFFSET " . (int) $offset;
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute($param);
        return $stmt->fetchAll();
    }

    /** Menghitung total baris hasil filter untuk paginasi Rekap. */
    public function hitungRekap(array $filter): int
    {
        [$where, $param] = $this->susunKondisiRekap($filter);
        $sql = "SELECT COUNT(*)
                FROM transaksi t
                LEFT JOIN kendaraan k ON k.no_polisi = t.no_polisi
                WHERE $where";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute($param);
        return (int) $stmt->fetchColumn();
    }

    /** Ringkasan total transaksi, total biaya, dan jumlah kendaraan unik sesuai filter. */
    public function ringkasanRekap(array $filter): array
    {
        [$where, $param] = $this->susunKondisiRekap($filter);
        $sql = "SELECT COUNT(*) AS total_servis,
                       COALESCE(SUM(t.biaya), 0) AS total_biaya,
                       COUNT(DISTINCT t.no_polisi) AS total_kendaraan
                FROM transaksi t
                LEFT JOIN kendaraan k ON k.no_polisi = t.no_polisi
                WHERE $where";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute($param);
        $hasil = $stmt->fetch();
        return [
            'total_servis'    => (int) ($hasil['total_servis'] ?? 0),
            'total_biaya'     => (float) ($hasil['total_biaya'] ?? 0),
            'total_kendaraan' => (int) ($hasil['total_kendaraan'] ?? 0),
        ];
    }

    /**
     * Diagram 10 - Pesan 3: queryRiwayat(id) -> dataRiwayat
     * Mengambil riwayat servis tervalidasi untuk satu kendaraan (halaman Customer).
     */
    public function queryRiwayatKendaraan(int $idKendaraan): array
    {
        $sql = "SELECT t.id_transaksi, t.kode_transaksi, t.tanggal_servis,
                       t.jenis_servis, t.odometer, t.biaya, t.status_validasi
                FROM transaksi t
                JOIN kendaraan k ON k.no_polisi = t.no_polisi
                WHERE k.id_kendaraan = :id
                  AND t.status_validasi = 'valid'
                ORDER BY t.tanggal_servis DESC, t.id_transaksi DESC";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute([':id' => $idKendaraan]);
        return $stmt->fetchAll();
    }

    private function susunKondisiRekap(array $filter): array
    {
        $where = '1=1';
        $param = [];

        if (!empty($filter['dari'])) {
            $where .= ' AND t.tanggal_servis >= :dari';
            $param[':dari'] = $filter['dari'];
        }
        if (!empty($filter['sampai'])) {
            $where .= ' AND t.tanggal_servis <= :sampai';
            $param[':sampai'] = $filter['sampai'];
        }
        if (!empty($filter['kendaraan'])) {
            $where .= ' AND (t.no_polisi LIKE :q1 OR k.kode_kendaraan LIKE :q2 OR t.jenis_servis LIKE :q3 OR t.kode_transaksi LIKE :q4)';
            $q = '%' . $filter['kendaraan'] . '%';
            $param[':q1'] = $q;
            $param[':q2'] = $q;
            $param[':q3'] = $q;
            $param[':q4'] = $q;
        }
        if (!empty($filter['status']) && in_array($filter['status'], ['belum', 'valid', 'tidak_valid'], true)) {
            $where .= ' AND t.status_validasi = :status';
            $param[':status'] = $filter['status'];
        }

        return [$where, $param];
    }
}
