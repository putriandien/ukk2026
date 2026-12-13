-- Migration: Tambah kolom jumlah di tabel peminjaman
-- Untuk mendukung peminjaman lebih dari 1 unit

ALTER TABLE `peminjaman` 
ADD COLUMN `jumlah` INT(11) NOT NULL DEFAULT 1 AFTER `id_alat`;

-- Update data existing (jika ada) dengan jumlah = 1
UPDATE `peminjaman` SET `jumlah` = 1 WHERE `jumlah` IS NULL OR `jumlah` = 0;

