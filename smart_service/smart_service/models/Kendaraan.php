<?php
require_once __DIR__ . '/../config/Database.php';

/** Entity Kendaraan (DIAGRAM 6, 9, 10) */
class Kendaraan
{
    /** Diagram 9 - Pesan 5: getKendaraan(idKendaraan) -> dataKendaraan */
    public function getKendaraan(int $idKendaraan): ?array
    {
        $sql = "SELECT k.id_kendaraan, k.kode_kendaraan, k.no_polisi, k.merk, k.tipe, k.tahun, b.kode_barcode
                FROM kendaraan k
                LEFT JOIN barcode b ON b.id_kendaraan = k.id_kendaraan
                WHERE k.id_kendaraan = :id LIMIT 1";
        $stmt = Database::getKoneksi()->prepare($sql);
        $stmt->execute([':id' => $idKendaraan]);
        return $stmt->fetch() ?: null;
    }
}
