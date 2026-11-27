-- =========================================================
-- Showroom Mobilku - Database Schema
-- Import file ini di phpMyAdmin jika database belum ada
-- =========================================================

CREATE DATABASE IF NOT EXISTS `showroomobilku_db` DEFAULT CHARACTER SET utf8mb4;
USE `showroomobilku_db`;

-- ---------------------------------------------------------
-- Tabel Staff
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tb_staff` (
  `id_staff` INT(11) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `no_telp` VARCHAR(20) NOT NULL,
  `posisi` VARCHAR(50) NOT NULL,
  `alamat` VARCHAR(100) NOT NULL,
  `gaji` DECIMAL(15,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_staff`)
) ENGINE=InnoDB;

INSERT INTO `tb_staff` (`id_staff`, `nama`, `no_telp`, `posisi`, `alamat`, `gaji`) VALUES
(101, 'kaulasonika', '082211752194', 'admin2', 'london', 10000000.00),
(102, 'dilan', '082212902191', 'driver', 'australia', 7000000.00),
(103, 'athar', '081212902192', 'leasing', 'jepang', 10000000.00),
(104, 'ondy', '082212752190', 'sales_penjualan', 'eropa', 5000000.00),
(105, 'qinara', '081212752195', 'admin1', 'new_york', 5000000.00),
(106, 'fajar', '081233567854', 'sales_penjualan2', 'melbourne', 8000000.00);

-- ---------------------------------------------------------
-- Tabel Admin (akun login, terhubung ke staff)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tb_admin` (
  `id_staff` INT(11) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id_staff`),
  CONSTRAINT `fk_admin_staff` FOREIGN KEY (`id_staff`) REFERENCES `tb_staff`(`id_staff`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO `tb_admin` (`id_staff`, `username`, `password`) VALUES
(101, 'kaulasonika', 'admin2'),
(105, 'qinara', 'admin1');

-- ---------------------------------------------------------
-- Tabel Customer
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tb_customer` (
  `id_customer` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_customer` VARCHAR(100) NOT NULL,
  `no_telp` VARCHAR(20) NOT NULL,
  `alamat_customer` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_customer`)
) ENGINE=InnoDB;

INSERT INTO `tb_customer` (`id_customer`, `nama_customer`, `no_telp`, `alamat_customer`) VALUES
(1, 'dian_sastrowardoyo', '082156', 'jakarta'),
(2, 'raline_shah', '089977', 'bali'),
(3, 'nicholas_saputra', '089944', 'new_york');

-- ---------------------------------------------------------
-- Tabel Kategori Mobil
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tb_kategori_mobil` (
  `id_mobil` BIGINT(20) NOT NULL,
  `merek` VARCHAR(50) NOT NULL,
  `type` VARCHAR(50) NOT NULL,
  `tahun` INT(4) NOT NULL,
  `warna` VARCHAR(30) NOT NULL,
  `no_plat` VARCHAR(20) NOT NULL,
  `harga` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `foto` VARCHAR(150) DEFAULT NULL,
  `kilometer` INT(11) DEFAULT NULL,
  `transmisi` VARCHAR(20) DEFAULT NULL,
  `bahan_bakar` VARCHAR(30) DEFAULT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  PRIMARY KEY (`id_mobil`)
) ENGINE=InnoDB;

INSERT INTO `tb_kategori_mobil` (`id_mobil`, `merek`, `type`, `tahun`, `warna`, `no_plat`, `harga`, `foto`, `kilometer`, `transmisi`, `bahan_bakar`, `deskripsi`) VALUES
(34212022, 'innova', 'zenix_manual', 2022, 'abu abu', 'b_3421_ae', 357000000.00, 'zenix.webp', 25000, 'manual', 'bensin', 'Toyota Innova Zenix terawat, servis rutin di bengkel resmi, siap pakai.'),
(10302022, 'rush', 'g_manual', 2022, 'putih', 'bh_1030_fp', 205000000.00, 'rushgmanual.webp', 32000, 'manual', 'bensin', 'Toyota Rush G Manual, kondisi mesin prima, cocok untuk keluarga.'),
(20142024, 'pajero', 'dakar_4kali4_manual', 2024, 'putih', 'ba_2014_yn', 600000000.00, 'pajero.webp', 8000, 'manual', 'solar', 'Mitsubishi Pajero Sport Dakar 4x4, tangguh untuk segala medan.'),
(13242023, 'hyundai', 'palisade_suv_matic', 2023, 'putih', 'f_1324_aa', 700000000.00, 'hyundai.webp', 15000, 'matic', 'bensin', 'Hyundai Palisade, SUV premium 7 seater dengan fitur lengkap.'),
(27802015, 'fortuner', '2_7_g_solar', 2015, 'hitam', 'n_2780_ae', 210000000.00, 'fortun2015.webp', 95000, 'manual', 'solar', 'Toyota Fortuner G Solar, tangguh, siap pakai harian.'),
(10202024, 'camry', '2_5_v_solar', 2024, 'putih', 'b_1020_aac', 675000000.00, 'camry.jpg.webp', 5000, 'matic', 'bensin', 'Toyota Camry 2.5 V, sedan mewah dengan kenyamanan berkendara terbaik.'),
(24112023, 'brio', 'rs_matic', 2023, 'putih', 'f_2411_aa', 180000000.00, 'brio.webp', 18000, 'matic', 'bensin', 'Honda Brio RS Matic, irit dan lincah untuk perkotaan.'),
(10112025, 'bmw', 'm8', 2025, 'putih', 'b_1011_aac', 800000000.00, 'bmwm8.webp', 2000, 'matic', 'bensin', 'BMW M8, coupe performa tinggi dengan desain elegan dan agresif.');

-- ---------------------------------------------------------
-- MIGRASI: jalankan blok ini jika database SUDAH ADA sebelumnya
-- (tabel tb_kategori_mobil sudah dibuat tanpa kolom baru di atas)
-- ---------------------------------------------------------
-- ALTER TABLE `tb_kategori_mobil` ADD COLUMN `kilometer` INT(11) DEFAULT NULL AFTER `foto`;
-- ALTER TABLE `tb_kategori_mobil` ADD COLUMN `transmisi` VARCHAR(20) DEFAULT NULL AFTER `kilometer`;
-- ALTER TABLE `tb_kategori_mobil` ADD COLUMN `bahan_bakar` VARCHAR(30) DEFAULT NULL AFTER `transmisi`;
-- ALTER TABLE `tb_kategori_mobil` ADD COLUMN `deskripsi` TEXT DEFAULT NULL AFTER `bahan_bakar`;

-- ---------------------------------------------------------
-- Tabel Penjualan
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tb_penjualan` (
  `id_penjualan` INT(11) NOT NULL AUTO_INCREMENT,
  `id_mobil` BIGINT(20) NOT NULL,
  `id_customer` INT(11) NOT NULL,
  `id_staff` INT(11) NOT NULL,
  `tgl_pembelian` DATE NOT NULL,
  `metode_pembayaran` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id_penjualan`),
  CONSTRAINT `fk_penjualan_mobil` FOREIGN KEY (`id_mobil`) REFERENCES `tb_kategori_mobil`(`id_mobil`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_penjualan_customer` FOREIGN KEY (`id_customer`) REFERENCES `tb_customer`(`id_customer`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_penjualan_staff` FOREIGN KEY (`id_staff`) REFERENCES `tb_staff`(`id_staff`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO `tb_penjualan` (`id_penjualan`, `id_mobil`, `id_customer`, `id_staff`, `tgl_pembelian`, `metode_pembayaran`) VALUES
(1, 10112025, 1, 104, '2026-06-03', 'cash'),
(2, 13242023, 2, 104, '2026-06-03', 'cash'),
(3, 34212022, 3, 104, '2026-06-12', 'cash');
