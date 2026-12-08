<?php
require_once __DIR__ . '/../config/Database.php';

/** Entity Barcode (DIAGRAM 6, 7, 9) */
class Barcode
{
    public const PER_HALAMAN = 10;

    /** Diagram 6 - Pesan 4: cekBarcode(idKendaraan) -> hasilCek */
    public function cekBarcode(int $idKendaraan): ?array
    {
        $sql = "SELECT id_barcode, id_kendaraan, kode_barcode, tanggal_dibuat
                FROM barcode
                WHERE id_kendaraan = :id LIMIT 1";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute([':id' => $idKendaraan]);
        return $stmt->fetch() ?: null;
    }

    /** Diagram 6: mengecek apakah kode barcode sudah dipakai kendaraan lain */
    public function kodeSudahDipakai(string $kodeBarcode): bool
    {
        $sql = "SELECT 1 FROM barcode WHERE kode_barcode = :kode LIMIT 1";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute([':kode' => $kodeBarcode]);
        return (bool) $stmt->fetchColumn();
    }

    /** Diagram 6 - Pesan 6: simpanBarcode(kode) -> barcodeTersimpan */
    public function simpanBarcode(int $idKendaraan, string $kodeBarcode): int
    {
        $sql = "INSERT INTO barcode (id_kendaraan, kode_barcode) VALUES (:id_kendaraan, :kode_barcode)";
        $koneksi = Database::getKoneksi();
        $stmt = $koneksi->prepare($sql);
        $stmt->execute([
            ':id_kendaraan' => $idKendaraan,
            ':kode_barcode' => $kodeBarcode,
        ]);
        return (int) $koneksi->lastInsertId();
    }

    /** Diagram 9 - Pesan 4: cariBarcode(kode) -> dataBarcode */
    public function cariBarcode(string $kodeBarcode): ?array
    {
        $sql = "SELECT id_barcode, id_kendaraan, kode_barcode, tanggal_dibuat
                FROM barcode
                WHERE kode_barcode = :kode LIMIT 1";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute([':kode' => $kodeBarcode]);
        return $stmt->fetch() ?: null;
    }

    /** Diagram 7 - Pesan 4: getDataBarcode(id) -> dataBarcode */
    public function getDataBarcode(int $idBarcode): ?array
    {
        $sql = "SELECT b.id_barcode, b.kode_barcode, k.kode_kendaraan, k.no_polisi, k.merk, k.tipe, k.tahun
                FROM barcode b
                JOIN kendaraan k ON k.id_kendaraan = b.id_kendaraan
                WHERE b.id_barcode = :id LIMIT 1";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute([':id' => $idBarcode]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Pendukung pilihBarcode: daftar kendaraan beserta status barcode-nya.
     * @param string $filter 'semua' | 'belum' (belum ada barcode)
     */
    public function getDaftarKendaraan(string $filter = 'semua', string $cari = '', int $halaman = 1): array
    {
        [$where, $param] = $this->susunKondisi($filter, $cari);
        $offset = max(0, ($halaman - 1) * self::PER_HALAMAN);

        $sql = "SELECT k.id_kendaraan, k.kode_kendaraan, k.no_polisi, k.merk, k.tipe, b.id_barcode
                FROM kendaraan k
                LEFT JOIN barcode b ON b.id_kendaraan = k.id_kendaraan
                WHERE $where
                ORDER BY k.kode_kendaraan DESC
                LIMIT " . self::PER_HALAMAN . " OFFSET " . (int) $offset;
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute($param);
        return $stmt->fetchAll();
    }

    public function hitungKendaraan(string $filter = 'semua', string $cari = ''): int
    {
        [$where, $param] = $this->susunKondisi($filter, $cari);
        $sql = "SELECT COUNT(*) FROM kendaraan k
                LEFT JOIN barcode b ON b.id_kendaraan = k.id_kendaraan WHERE $where";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute($param);
        return (int) $stmt->fetchColumn();
    }

    private function susunKondisi(string $filter, string $cari): array
    {
        $where = '1=1';
        $param = [];
        if ($filter === 'belum') {
            $where .= ' AND b.id_barcode IS NULL';
        }
        if ($cari !== '') {
            $where .= ' AND (k.no_polisi LIKE :cari1 OR k.kode_kendaraan LIKE :cari2)';
            $param[':cari1'] = '%' . $cari . '%';
            $param[':cari2'] = '%' . $cari . '%';
        }
        return [$where, $param];
    }
}
