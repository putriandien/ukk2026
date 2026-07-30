-- Migration: Buat tabel detail_peminjaman
-- Untuk mendukung peminjaman beberapa jenis alat berbeda dalam 1 peminjaman

CREATE TABLE IF NOT EXISTS `detail_peminjaman` (
  `id_detail` INT(11) NOT NULL AUTO_INCREMENT,
  `id_peminjaman` INT(11) NOT NULL,
  `id_alat` INT(11) NOT NULL,
  `jumlah` INT(11) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `idx_id_peminjaman` (`id_peminjaman`),
  KEY `idx_id_alat` (`id_alat`),
  CONSTRAINT `fk_detail_peminjaman` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_alat` FOREIGN KEY (`id_alat`) REFERENCES `alat` (`id_alat`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Migrasi data existing dari peminjaman ke detail_peminjaman
-- (untuk backward compatibility dengan data lama)
INSERT INTO `detail_peminjaman` (`id_peminjaman`, `id_alat`, `jumlah`, `created_at`, `updated_at`)
SELECT `id_peminjaman`, `id_alat`, COALESCE(`jumlah`, 1), `created_at`, `updated_at`
FROM `peminjaman`
WHERE NOT EXISTS (
    SELECT 1 FROM `detail_peminjaman` 
    WHERE `detail_peminjaman`.`id_peminjaman` = `peminjaman`.`id_peminjaman`
);

