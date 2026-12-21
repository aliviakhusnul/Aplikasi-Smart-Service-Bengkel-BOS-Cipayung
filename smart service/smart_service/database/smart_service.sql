CREATE DATABASE IF NOT EXISTS smart_service CHARACTER SET utf8mb4;
USE smart_service;

CREATE TABLE admin (
    id_admin      INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nama_lengkap  VARCHAR(100) NOT NULL
);

CREATE TABLE kendaraan (
    id_kendaraan   INT AUTO_INCREMENT PRIMARY KEY,
    kode_kendaraan VARCHAR(20) NOT NULL UNIQUE,
    no_polisi      VARCHAR(15) NOT NULL UNIQUE,
    merk           VARCHAR(50) NOT NULL,
    tipe           VARCHAR(50) NOT NULL,
    tahun          YEAR        NOT NULL
);

CREATE TABLE barcode (
    id_barcode     INT AUTO_INCREMENT PRIMARY KEY,
    id_kendaraan   INT NOT NULL UNIQUE,          -- satu kendaraan, satu barcode aktif
    kode_barcode   VARCHAR(30) NOT NULL UNIQUE,
    tanggal_dibuat DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kendaraan) REFERENCES kendaraan(id_kendaraan)
);

CREATE TABLE transaksi (
    id_transaksi     INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi   VARCHAR(20) NOT NULL UNIQUE,
    no_polisi        VARCHAR(15),
    tanggal_servis   DATE,
    jenis_servis     VARCHAR(100),
    odometer         INT,
    biaya            DECIMAL(12,2),
    status_validasi  ENUM('belum','valid','tidak_valid') DEFAULT 'belum',
    catatan_validasi VARCHAR(255) NULL
);

-- ===== Data contoh (mengikuti contoh data pada Perancangan UI/UX) =====
INSERT INTO kendaraan (kode_kendaraan, no_polisi, merk, tipe, tahun) VALUES
 ('BOS-0248', 'B 2431 TKR', 'Toyota',   'Avanza',  2021),
 ('BOS-0247', 'B 1890 SJP', 'Honda',    'Brio',    2022),
 ('BOS-0246', 'B 3152 UYK', 'Suzuki',   'Ertiga',  2020),
 ('BOS-0245', 'B 2678 FDK', 'Daihatsu', 'Xenia',   2021),
 ('BOS-0244', 'B 4276 RFS', 'Honda',    'Mobilio', 2019);

-- B 3152 UYK sengaja belum punya barcode (tombol "Buat +")
INSERT INTO barcode (id_kendaraan, kode_barcode) VALUES
 (1, 'BOS-0248'), (2, 'BOS-0247'), (4, 'BOS-0245'), (5, 'BOS-0244');

INSERT INTO transaksi (kode_transaksi, no_polisi, tanggal_servis, jenis_servis, odometer, biaya) VALUES
 ('TRX-1611-018', 'B 4276 RFS', '2026-11-16', 'Servis berkala',   72800, 850000),
 ('TRX-1611-017', 'B 1890 SJP', '2026-11-16', 'Ganti oli mesin',  36200, 350000),
 ('TRX-1611-016', 'B 3152 UYK', '2026-11-16', 'Pemeriksaan rem',  51400, 275000),
 ('TRX-1611-015', 'B 2678 FDK', '2026-11-16', 'Servis berkala',   40000, 600000),
 ('TRX-1611-014', 'B 9999 ZZZ', '2026-11-15', '',                     0,      0);   -- data bermasalah (untuk uji)
