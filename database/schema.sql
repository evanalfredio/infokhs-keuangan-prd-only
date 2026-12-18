-- Skema Database INFOKHS UMM - Modul Keuangan
-- Mesin: MySQL 5.7+ / MariaDB 10.3+ (InnoDB, utf8mb4)
-- Catatan hosting gratis / phpMyAdmin:
--   Pilih database yang sudah tersedia di panel hosting, lalu impor berkas ini langsung.
--   Jika menjalankan secara lokal lewat CLI, buat database lebih dulu:
--   CREATE DATABASE IF NOT EXISTS infokhs_keuangan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--   USE infokhs_keuangan;

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `pembayaran`;
DROP TABLE IF EXISTS `kanal_pembayaran`;
DROP TABLE IF EXISTS `tagihan`;
DROP TABLE IF EXISTS `mahasiswa`;

CREATE TABLE `mahasiswa` (
  `id_mahasiswa` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nim` VARCHAR(20) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `program_studi` VARCHAR(100) NOT NULL,
  `semester` TINYINT UNSIGNED NOT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `status_krs` ENUM('belum_memenuhi', 'siap_krs', 'aktif') NOT NULL DEFAULT 'belum_memenuhi',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mahasiswa`),
  UNIQUE KEY `uq_mahasiswa_nim` (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tagihan` (
  `id_tagihan` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_mahasiswa` INT UNSIGNED NOT NULL,
  `kode_tagihan` VARCHAR(30) NOT NULL,
  `nama_tagihan` VARCHAR(120) NOT NULL,
  `keterangan_peruntukan` VARCHAR(255) NOT NULL,
  `periode_akademik` VARCHAR(20) NOT NULL,
  `nominal_total` DECIMAL(12, 0) NOT NULL,
  `tanggal_jatuh_tempo` DATE NOT NULL,
  `status_tagihan` ENUM('belum_lunas', 'lunas') NOT NULL DEFAULT 'belum_lunas',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tagihan`),
  UNIQUE KEY `uq_tagihan_kode` (`kode_tagihan`),
  KEY `idx_tagihan_mahasiswa` (`id_mahasiswa`),
  CONSTRAINT `fk_tagihan_mahasiswa`
    FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kanal_pembayaran` (
  `id_kanal` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_kanal` VARCHAR(30) NOT NULL,
  `nama_kanal` VARCHAR(100) NOT NULL,
  `tipe_kanal` ENUM('virtual_account', 'transfer_bank') NOT NULL,
  `nomor_tujuan_template` VARCHAR(50) NOT NULL,
  `petunjuk_singkat` TEXT DEFAULT NULL,
  `is_aktif` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_kanal`),
  UNIQUE KEY `uq_kanal_kode` (`kode_kanal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pembayaran` (
  `id_pembayaran` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_tagihan` INT UNSIGNED NOT NULL,
  `id_kanal` INT UNSIGNED NOT NULL,
  `kode_referensi` VARCHAR(40) NOT NULL,
  `nomor_bayar` VARCHAR(50) NOT NULL,
  `nominal_bayar` DECIMAL(12, 0) NOT NULL,
  `status_pembayaran` ENUM('diproses', 'tercatat') NOT NULL DEFAULT 'diproses',
  `waktu_dibuat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `waktu_tercatat` DATETIME DEFAULT NULL,
  `terakhir_dicek` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `uq_pembayaran_referensi` (`kode_referensi`),
  KEY `idx_pembayaran_tagihan` (`id_tagihan`),
  KEY `idx_pembayaran_kanal` (`id_kanal`),
  CONSTRAINT `fk_pembayaran_tagihan`
    FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_pembayaran_kanal`
    FOREIGN KEY (`id_kanal`) REFERENCES `kanal_pembayaran` (`id_kanal`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
