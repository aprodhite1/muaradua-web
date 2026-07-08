-- ================================================================
-- Migration: Tabel kuesioner lingkungan
-- Jalankan sekali di phpMyAdmin atau via import
-- ================================================================

CREATE TABLE IF NOT EXISTS `kuesioner_lingkungan` (
  `id`              INT AUTO_INCREMENT PRIMARY KEY,
  `kuesioner_id`    INT NOT NULL COMMENT 'FK ke tabel kuesioner (kuesioner utama desa)',
  `desa_id`         INT NOT NULL,
  `tahun`           INT NOT NULL,
  `no_lingkungan`   INT NOT NULL COMMENT 'Nomor urut lingkungan (1, 2, 3, ...)',
  `nama_lingkungan` VARCHAR(150) DEFAULT NULL COMMENT 'Nama dusun/lingkungan (opsional)',
  `status`          ENUM('draft','selesai') DEFAULT 'draft',
  `pengisi_nama`    VARCHAR(150) DEFAULT NULL,
  `pengisi_jabatan` VARCHAR(100) DEFAULT NULL,
  `tanggal_pengisian` DATE DEFAULT NULL,
  `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_ling` (`kuesioner_id`, `no_lingkungan`),
  KEY `idx_desa_tahun` (`desa_id`, `tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kuesioner_lingkungan_nilai` (
  `id`              INT AUTO_INCREMENT PRIMARY KEY,
  `lingkungan_id`   INT NOT NULL,
  `kode`            VARCHAR(80) NOT NULL,
  `nilai`           TEXT DEFAULT NULL,
  UNIQUE KEY `uk_lv` (`lingkungan_id`, `kode`),
  CONSTRAINT `fk_lv_lid` FOREIGN KEY (`lingkungan_id`)
    REFERENCES `kuesioner_lingkungan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
