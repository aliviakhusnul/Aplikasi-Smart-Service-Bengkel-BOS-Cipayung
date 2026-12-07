<?php
require_once __DIR__ . '/../config/Database.php';

/** Entity Transaksi (DIAGRAM 5 - Validasi Data Transaksi) */
class Transaksi
{
    public const PER_HALAMAN = 10;

    /**
     * Pesan 3: getDataTransaksi() -> dataTransaksi
     * Dapat difilter berdasarkan status (tab), pencarian, dan halaman.
     */
    public function getDataTransaksi(string $status = 'belum', string $cari = '', int $halaman = 1): array
    {
        [$where, $param] = $this->susunKondisi($status, $cari);
        $offset = max(0, ($halaman - 1) * self::PER_HALAMAN);

        $sql = "SELECT t.*, k.merk, k.tipe, k.tahun
                FROM transaksi t
                LEFT JOIN kendaraan k ON k.no_polisi = t.no_polisi
                WHERE $where
                ORDER BY t.tanggal_servis DESC, t.id_transaksi DESC
                LIMIT " . self::PER_HALAMAN . " OFFSET " . (int) $offset;
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute($param);
        return $stmt->fetchAll();
    }

    /** Jumlah baris sesuai filter (untuk paginasi). */
    public function hitungData(string $status, string $cari = ''): int
    {
        [$where, $param] = $this->susunKondisi($status, $cari);
        $stmt = Database::getKoneksi()->prepare("SELECT COUNT(*) FROM transaksi t WHERE $where");
        $stmt->execute($param);
        return (int) $stmt->fetchColumn();
    }

    /** Jumlah transaksi per status: ['belum' => n, 'valid' => n, 'tidak_valid' => n] */
    public function hitungPerStatus(): array
    {
        $hasil = ['belum' => 0, 'valid' => 0, 'tidak_valid' => 0];
        $baris = Database::getKoneksi()
            ->query("SELECT status_validasi, COUNT(*) AS jumlah FROM transaksi GROUP BY status_validasi")
            ->fetchAll();
        foreach ($baris as $b) {
            $hasil[$b['status_validasi']] = (int) $b['jumlah'];
        }
        return $hasil;
    }

    public function getTransaksiById(int $idTransaksi): ?array
    {
        $sql = "SELECT t.*, k.merk, k.tipe, k.tahun
                FROM transaksi t
                LEFT JOIN kendaraan k ON k.no_polisi = t.no_polisi
                WHERE t.id_transaksi = :id LIMIT 1";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute([':id' => $idTransaksi]);
        return $stmt->fetch() ?: null;
    }

    /** Pesan 7 / 8: updateStatus(valid | tidakValid) -> statusTersimpan */
    public function updateStatus(int $idTransaksi, string $status, ?string $catatan = null): bool
    {
        $sql  = "UPDATE transaksi SET status_validasi = :status, catatan_validasi = :catatan
                 WHERE id_transaksi = :id";
        $stmt = Database::getKoneksi()->prepare($sql);
        return $stmt->execute([':status' => $status, ':catatan' => $catatan, ':id' => $idTransaksi]);
    }

    private function susunKondisi(string $status, string $cari): array
    {
        $where = "t.status_validasi = :status";
        $param = [':status' => $status];
        if ($cari !== '') {
            $where .= " AND (t.no_polisi LIKE :cari1 OR t.kode_transaksi LIKE :cari2)";
            $param[':cari1'] = '%' . $cari . '%';
            $param[':cari2'] = '%' . $cari . '%';
        }
        return [$where, $param];
    }
}
