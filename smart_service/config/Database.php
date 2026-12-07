<?php
/**
 * Koneksi database (PDO) + pembaca konfigurasi.
 * Dipakai semua kelas Model agar koneksi tidak ditulis ulang (DRY).
 */
class Database
{
    private static ?PDO $koneksi = null;
    private static ?array $konfigurasi = null;

    /** Membaca config/config.php (atau config.example.php jika belum ada). */
    public static function konfigurasi(string $kunci): string
    {
        if (self::$konfigurasi === null) {
            $lokasi = __DIR__ . '/config.php';
            if (!file_exists($lokasi)) {
                $lokasi = __DIR__ . '/config.example.php';
            }
            self::$konfigurasi = require $lokasi;
        }
        return (string) self::$konfigurasi[$kunci];
    }

    public static function getKoneksi(): PDO
    {
        if (self::$koneksi === null) {
            $dsn = 'mysql:host=' . self::konfigurasi('db_host')
                 . ';dbname=' . self::konfigurasi('db_nama') . ';charset=utf8mb4';
            self::$koneksi = new PDO($dsn, self::konfigurasi('db_user'), self::konfigurasi('db_pass'), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$koneksi;
    }
}
