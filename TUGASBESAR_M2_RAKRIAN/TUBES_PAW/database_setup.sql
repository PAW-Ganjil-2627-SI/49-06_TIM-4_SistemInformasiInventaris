CREATE DATABASE IF NOT EXISTS db_tugasbesarpaw
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_tugasbesarpaw;


CREATE TABLE IF NOT EXISTS vehicle_asset (
    Nomor_Seri VARCHAR(50) NOT NULL PRIMARY KEY,
    Jenis_Kendaraan VARCHAR(100) NOT NULL,
    Kondisi VARCHAR(50) NOT NULL,
    Tanggal_Akhir_Perawatan DATE NOT NULL
);


-- INSERT INTO vehicle_asset
-- (Nomor_Seri, Jenis_Kendaraan, Kondisi, Tanggal_Akhir_Perawatan)
-- VALUES
-- ('KDRN001', 'Forklift', 'Baik', '2026-10-04'),
-- ('KDRN002', 'Troli', 'Baik', '2026-11-10'),
-- ('KDRN003', 'Pick-Up', 'Bagus', '2026-11-20');