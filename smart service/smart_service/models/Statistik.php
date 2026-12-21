<?php
require_once __DIR__ . '/../config/Database.php';

/** Ringkasan angka untuk Dashboard (Halaman 2 UI/UX). */
class Statistik
{
    public function getRingkasan(): array
    {
        $db = Database::getKoneksi();
        return [
            'kendaraan'     => (int) $db->query("SELECT COUNT(*) FROM kendaraan")->fetchColumn(),
            'barcodeAktif'  => (int) $db->query("SELECT COUNT(*) FROM barcode")->fetchColumn(),
            'transaksi'     => (int) $db->query("SELECT COUNT(*) FROM transaksi")->fetchColumn(),
            'menunggu'      => (int) $db->query("SELECT COUNT(*) FROM transaksi WHERE status_validasi = 'belum'")->fetchColumn(),
        ];
    }
}
