-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Mar 2026 pada 04.45
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_peternakan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_ayam`
--

CREATE TABLE `tbl_ayam` (
  `id_ayam` varchar(64) NOT NULL,
  `jenis` varchar(100) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_ayam`
--

INSERT INTO `tbl_ayam` (`id_ayam`, `jenis`, `jumlah`, `foto`) VALUES
('5df8df7255776', 'Ayam Kalkun Super', 223, '5df8df72557761.png'),
('5df8dff094d0c', 'Ayam Petelur Majalengka', -40, '5df8dff094d0c1.png'),
('5df8ea41ef1af', 'Ayam Petelur Panjalu', 300, '5df8ea41ef1af1.png'),
('5e200eb26542f', 'Ayam Ayaman', 20, 'default.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_ayam_masuk`
--

CREATE TABLE `tbl_ayam_masuk` (
  `id_input` varchar(64) NOT NULL,
  `jenis` varchar(100) NOT NULL,
  `id_kandang` int(11) NOT NULL,
  `id_supplier` varchar(64) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `umur` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `total_harga` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_ayam_masuk`
--

INSERT INTO `tbl_ayam_masuk` (`id_input`, `jenis`, `id_kandang`, `id_supplier`, `tgl_masuk`, `umur`, `jumlah`, `harga`, `total_harga`) VALUES
('5dee5ce5c81c6', 'Ayam Kalkun Super', 42, '489289289', '2019-12-09', 14, 90, 14500, 1305000),
('5def44fe601de', 'Ayam Kalkun Super', 42, '5829583985938', '2019-12-10', 13, 30, 13000, 390000),
('5df8cd3cf0f6f', 'Ayam Kalkun Super', 42, '489289289', '2019-12-17', 10, 120, 3500, 420000),
('5df8e02b0473d', 'Ayam Kalkun Super', 42, '4902842828', '2019-12-17', 15, 10, 4500, 45000),
('5e2c6b6f83747', 'Ayam Kalkun Super', 0, '5829583985938', '2020-01-25', 20, 20, 14000, 280000),
('68fca21db904e', 'Ayam Kalkun Super', 44, '489289289', '2025-10-25', 1, 5, 1000000, 5000000),
('68fca23c365bb', 'Ayam Kalkun Super', 43, '489289289', '2025-10-23', 1, 1, 20000, 20000),
('68fce1a79529b', 'Ayam Kalkun Super', 45, '489289289', '2025-10-25', 1, 100, 5000, 500000),
('69bae941dce99', 'Ayam Kalkun Super', 46, '489289289', '2026-03-18', 1, 1, 15, 15);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_ayam_mati`
--

CREATE TABLE `tbl_ayam_mati` (
  `id_input` varchar(64) NOT NULL,
  `jenis` varchar(100) NOT NULL,
  `id_kandang` int(11) NOT NULL,
  `id_supplier` varchar(64) NOT NULL,
  `tgl_mati` date NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_ayam_mati`
--

INSERT INTO `tbl_ayam_mati` (`id_input`, `jenis`, `id_kandang`, `id_supplier`, `tgl_mati`, `jumlah`) VALUES
('5de9cf41445b7', 'Ayam Petelur Panjalu', 42, '489289289', '2019-12-06', 20),
('5def61e8bc216', 'Ayam Kalkun Super', 42, '489289289', '2019-12-10', 5),
('5def6273eb05f', 'Ayam Kalkun Super', 42, '489289289', '2019-12-10', 5),
('5def629d12f22', 'Ayam Kalkun Super', 42, '489289289', '2019-12-10', 5),
('5df8e25a260d2', 'Ayam Kalkun Super', 42, '489289289', '2019-12-17', 5),
('5e2c6fa67f70b', 'Ayam Kalkun Super', 42, '489289289', '2020-01-25', 2),
('68fca13dbb2ae', 'Ayam Kalkun Super', 42, '489289289', '2025-10-25', 2),
('68fce1221d814', 'Ayam Kalkun Super', 43, '489289289', '2025-10-25', 1),
('68fce1c1bee8c', 'Ayam Kalkun Super', 45, '489289289', '2025-10-25', 2),
('6906f6c9b622d', 'Ayam Kalkun Super', 42, '489289289', '2025-11-02', 2),
('695c9eaeadec6', 'Ayam Petelur Majalengka', 42, '489289289', '2026-01-06', 100);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_cabang`
--

CREATE TABLE `tbl_cabang` (
  `id_cabang` int(11) NOT NULL,
  `nama_cabang` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_cabang`
--

INSERT INTO `tbl_cabang` (`id_cabang`, `nama_cabang`, `alamat`) VALUES
(1, 'Cabang A', 'Padang Kota'),
(2, 'Cabang B', 'Padang Kampung');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_doc`
--

CREATE TABLE `tbl_doc` (
  `id_input` varchar(64) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `id_supplier` varchar(64) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `umur` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `total_harga` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_doc`
--

INSERT INTO `tbl_doc` (`id_input`, `jenis`, `id_supplier`, `tgl_masuk`, `umur`, `jumlah`, `harga`, `total_harga`) VALUES
('5de34263c92d4', 'DOC Broiler', '4902842828', '2019-12-01', 10, 30, 2500, 75000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_gaji_history`
--

CREATE TABLE `tbl_gaji_history` (
  `id_gaji` int(11) UNSIGNED NOT NULL,
  `id_pegawai` varchar(255) NOT NULL,
  `periode_tanggal` varchar(255) NOT NULL,
  `gaji_pokok` decimal(15,2) NOT NULL,
  `total_kasbon` decimal(15,2) NOT NULL,
  `gaji_bersih` decimal(15,2) NOT NULL,
  `tanggal_bayar` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `tbl_gaji_history`
--

INSERT INTO `tbl_gaji_history` (`id_gaji`, `id_pegawai`, `periode_tanggal`, `gaji_pokok`, `total_kasbon`, `gaji_bersih`, `tanggal_bayar`) VALUES
(1, '5de0c9ec52d76', '2025-12-23', 0.00, 0.00, 0.00, '2025-12-23 10:05:10'),
(2, '5de0c9ec52d76', '2025-12-23', 0.00, 0.00, 0.00, '2025-12-23 10:05:23'),
(3, '5de0c9ec52d76', '2025-12-23', 0.00, 0.00, 0.00, '2025-12-23 10:06:23'),
(4, '5de0c9ec52d76', '2025-12-23', 0.00, 5000.00, -5000.00, '2025-12-23 10:17:15'),
(5, '5ddff3e1092f2', '2025-12-23', 100000.00, 1000.00, 99000.00, '2025-12-23 14:51:11'),
(6, '5de0c9ec52d76', '2026-01-06', 30000000.00, 0.00, 30000000.00, '2026-01-06 09:22:45'),
(7, '5ddff5d06a50d', '2026-01-06', 20000000.00, 0.00, 20000000.00, '2026-01-06 09:22:48'),
(8, '5e093b6f2a7ab', '2026-01-06', 40000000.00, 1000000.00, 39000000.00, '2026-01-06 09:22:52'),
(9, '5ddff3e1092f2', '2026-01-06', 10000000.00, 0.00, 10000000.00, '2026-01-06 09:22:54'),
(10, '5ddff3e1092f2', '2026-01-25', 10000000.00, 100000.00, 9900000.00, '2026-01-25 09:12:15'),
(11, '5de0c9ec52d76', '2026-01-25', 30000000.00, 200000.00, 29800000.00, '2026-01-25 09:13:04'),
(12, '5e093b6f2a7ab', '2026-03-22', 40000000.00, 0.00, 40000000.00, '2026-03-22 20:46:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_harga_telur`
--

CREATE TABLE `tbl_harga_telur` (
  `Tanggal_Berlaku` date NOT NULL,
  `Jenis_Telur` varchar(50) NOT NULL,
  `Satuan_Jual` varchar(10) NOT NULL DEFAULT 'Butir',
  `Harga_Satuan_Butir` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_harga_telur`
--

INSERT INTO `tbl_harga_telur` (`Tanggal_Berlaku`, `Jenis_Telur`, `Satuan_Jual`, `Harga_Satuan_Butir`) VALUES
('2025-12-04', 'KS', 'Butir', 1300.00),
('2025-12-04', 'TB', 'Butir', 1500.00),
('2025-12-04', 'TE', 'Butir', 1600.00),
('2025-12-04', 'TM', 'Butir', 1400.00),
('2025-12-04', 'TR', 'Butir', 1200.00),
('2025-12-05', 'TB', 'Butir', 1300.00),
('2025-12-22', 'KS', 'Butir', 500.00),
('2025-12-22', 'TB', 'Butir', 1000.00),
('2025-12-22', 'TE', 'Butir', 2000.00),
('2025-12-22', 'TM', 'Butir', 1300.00),
('2025-12-27', 'KS', 'Butir', 1300.00),
('2025-12-27', 'TB', 'Butir', 2000.00),
('2025-12-27', 'TE', 'Butir', 1200.00),
('2025-12-27', 'TM', 'Butir', 1500.00),
('2025-12-27', 'TR', 'Butir', 1000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kandang`
--

CREATE TABLE `tbl_kandang` (
  `id_kandang` int(11) NOT NULL,
  `nama_kandang` varchar(100) NOT NULL,
  `kapasitas` int(11) NOT NULL DEFAULT 0,
  `jml_ayam` int(11) NOT NULL DEFAULT 0,
  `tgl_update` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_kandang`
--

INSERT INTO `tbl_kandang` (`id_kandang`, `nama_kandang`, `kapasitas`, `jml_ayam`, `tgl_update`) VALUES
(42, 'Kandang A', 1200, 144, '2026-01-06 12:32:06'),
(43, 'Kandang B', 1000, 4, '2025-10-25 21:39:18'),
(44, 'Kandang C', 50000, 2005, '2025-10-25 17:10:05'),
(45, 'Kandang D', 1000, 148, '2025-10-25 21:42:03'),
(46, 'Kandang E', 5000, 101, '2026-03-19 01:04:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kasbon`
--

CREATE TABLE `tbl_kasbon` (
  `id_kasbon` int(11) UNSIGNED NOT NULL,
  `id_pegawai` varchar(255) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `jumlah_kasbon` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status_potong` enum('belum','sudah') NOT NULL DEFAULT 'belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `tbl_kasbon`
--

INSERT INTO `tbl_kasbon` (`id_kasbon`, `id_pegawai`, `tanggal_pinjam`, `jumlah_kasbon`, `status_potong`) VALUES
(1, '5de0c9ec52d76', '2025-12-23', 5000.00, 'sudah'),
(2, '5ddff3e1092f2', '2025-12-23', 1000.00, 'sudah'),
(4, '5e093b6f2a7ab', '2026-01-06', 1000000.00, 'sudah'),
(5, '5ddff3e1092f2', '2026-01-25', 100000.00, 'sudah'),
(6, '5de0c9ec52d76', '2026-01-25', 200000.00, 'sudah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kelola`
--

CREATE TABLE `tbl_kelola` (
  `id_kelola` int(11) NOT NULL,
  `id_kandang` int(11) NOT NULL,
  `id_pegawai` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_log_stok_telur`
--

CREATE TABLE `tbl_log_stok_telur` (
  `id_stok` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_telur` varchar(50) NOT NULL,
  `stok_awal` int(11) NOT NULL DEFAULT 0,
  `produksi_harian` int(11) NOT NULL DEFAULT 0,
  `penjualan_harian` int(11) NOT NULL DEFAULT 0,
  `stok_akhir` int(11) NOT NULL DEFAULT 0,
  `satuan` varchar(20) NOT NULL DEFAULT 'Butir'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `tbl_log_stok_telur`
--

INSERT INTO `tbl_log_stok_telur` (`id_stok`, `tanggal`, `jenis_telur`, `stok_awal`, `produksi_harian`, `penjualan_harian`, `stok_akhir`, `satuan`) VALUES
(367, '2026-03-23', 'TB', -687, 5000, 100, 4213, 'Butir'),
(368, '2026-03-23', 'TM', -300, 2000, 0, 1700, 'Butir'),
(369, '2026-03-23', 'KS', 0, 1000, 0, 1000, 'Butir'),
(370, '2026-03-23', 'TR', -7, 3000, 0, 2993, 'Butir'),
(371, '2026-03-22', 'TB', 0, 0, 687, -687, 'Butir'),
(372, '2026-03-22', 'TM', 0, 0, 300, -300, 'Butir'),
(373, '2026-03-22', 'TR', 0, 0, 7, -7, 'Butir');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pakan`
--

CREATE TABLE `tbl_pakan` (
  `id_pakan` varchar(64) NOT NULL,
  `merk` varchar(100) NOT NULL,
  `id_supplier` varchar(64) NOT NULL,
  `stok` int(11) NOT NULL,
  `tgl_update` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_pakan`
--

INSERT INTO `tbl_pakan` (`id_pakan`, `merk`, `id_supplier`, `stok`, `tgl_update`) VALUES
('5de7310bd2bd3', 'ABX01', '4902842828', 105, '2025-10-25 17:12:48'),
('5de7d20d31551', 'ABX02', '5829583985938', 150, '2019-12-08 11:03:25'),
('5e200e3b07d0e', 'ABT01', '5e094dfd7a95f', 200, '2020-01-16 14:17:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pakan_harian`
--

CREATE TABLE `tbl_pakan_harian` (
  `id_input` varchar(64) NOT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `merk` varchar(100) NOT NULL,
  `tgl_input` date NOT NULL,
  `waktu_input` time NOT NULL,
  `id_user` varchar(64) NOT NULL,
  `id_kandang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_pakan_harian`
--

INSERT INTO `tbl_pakan_harian` (`id_input`, `id_cabang`, `merk`, `tgl_input`, `waktu_input`, `id_user`, `id_kandang`, `jumlah`) VALUES
('5de92de62a88e', NULL, 'ABX01', '2019-12-05', '11:16:05', '5de1b2c6d81cc', 42, 20),
('5de93011261d2', NULL, 'ABX02', '2019-12-05', '23:27:45', '5de1b2c6d81cc', 43, 20),
('5de9334029638', NULL, 'ABX01', '2019-12-05', '23:41:26', '5de1b2c6d81cc', 42, 30),
('5de9334d7979e', NULL, 'ABX02', '2019-12-05', '23:41:36', '5de1b2c6d81cc', 42, 20),
('5de9337726322', NULL, 'ABX01', '2019-12-05', '23:42:22', '5de1b2c6d81cc', 43, 30),
('5dec7c55ed9e0', NULL, 'ABX02', '2019-12-08', '11:30:01', '5de1b2c6d81cc', 42, 5),
('5dec7cb398a24', NULL, 'ABX01', '2019-12-08', '11:30:14', '5de1b2c6d81cc', 42, 5),
('5dec7cd6a3193', NULL, 'ABX01', '2019-12-08', '11:31:58', '5de1b2c6d81cc', 42, 5),
('5ded0ecb3806b', NULL, 'ABX01', '2019-12-08', '21:54:55', '5de1b2c6d81cc', 42, 10),
('5e2c6a88c5c44', NULL, 'ABX01', '2020-01-25', '23:19:10', '5de1b2c6d81cc', 42, 5),
('68fca2b2d8f15', NULL, 'ABX01', '2025-10-25', '17:12:48', '5de1b2c6d81cc', 42, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pakan_masuk`
--

CREATE TABLE `tbl_pakan_masuk` (
  `id_input` varchar(64) NOT NULL,
  `merk` varchar(100) NOT NULL,
  `id_supplier` varchar(64) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` bigint(20) NOT NULL,
  `total_harga` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_pakan_masuk`
--

INSERT INTO `tbl_pakan_masuk` (`id_input`, `merk`, `id_supplier`, `tgl_masuk`, `jumlah`, `harga`, `total_harga`) VALUES
('5de73138ead97', 'ABX02', '489289289', '2019-12-04', 30, 3000, 90000),
('5de84f97debac', 'ABX02', '4902842828', '2019-12-05', 10, 3000, 30000),
('5e2c69bf96491', 'ABX01', '5e094dfd7a95f', '2020-01-25', 15, 4000, 60000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pegawai`
--

CREATE TABLE `tbl_pegawai` (
  `id_pegawai` varchar(64) NOT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(250) DEFAULT NULL,
  `no_hp` varchar(15) NOT NULL,
  `jabatan` varchar(100) DEFAULT '',
  `gaji_pokok_mingguan` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_pegawai`
--

INSERT INTO `tbl_pegawai` (`id_pegawai`, `id_cabang`, `nama`, `alamat`, `no_hp`, `jabatan`, `gaji_pokok_mingguan`) VALUES
('5ddff3e1092f2', NULL, 'Admin A', 'Jln. Gunung Daning 44 Setiajaya Cibeureum', '0811211255', 'Admin', 10000000.00),
('5ddff5d06a50d', NULL, 'Lailil', 'St. Simpang Tiga, Sindangherang, Panumbangan.', '081312962137', 'Staff Gudang 1', 20000000.00),
('5de0c9ec52d76', NULL, 'Qasos', 'Jalan Simpang Tiga, Dusun Warudoyong, RT.01/RW.04, Desa Sindangherang.', '940594059', 'Staff Gudang', 30000000.00),
('5e093b6f2a7ab', NULL, 'Ocha', 'Sindangherang', '0894834', 'Staff Gudang 3', 40000000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengeluaran_operasional`
--

CREATE TABLE `tbl_pengeluaran_operasional` (
  `id_pengeluaran` int(11) NOT NULL,
  `tgl_pengeluaran` date NOT NULL,
  `kategori` enum('Gaji','Listrik','Obat','Vitamin','Pakan','Lainnya') NOT NULL,
  `nama_barang` varchar(255) DEFAULT NULL,
  `qty` int(11) DEFAULT 1,
  `harga_satuan` double DEFAULT 0,
  `deskripsi` text NOT NULL,
  `nominal` int(11) NOT NULL,
  `id_supplier` varchar(64) DEFAULT NULL,
  `id_cabang` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_pengeluaran_operasional`
--

INSERT INTO `tbl_pengeluaran_operasional` (`id_pengeluaran`, `tgl_pengeluaran`, `kategori`, `nama_barang`, `qty`, `harga_satuan`, `deskripsi`, `nominal`, `id_supplier`, `id_cabang`) VALUES
(1, '2025-12-23', 'Vitamin', 'Jagung', 1, 5000, '', 5000, '489289289', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_penjualan`
--

CREATE TABLE `tbl_penjualan` (
  `id_penjualan` int(11) NOT NULL,
  `tgl_penjualan` date NOT NULL,
  `jenis_penjualan` enum('Grosir','Eceran') NOT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `jumlah_kg` decimal(10,2) NOT NULL,
  `harga_per_kg` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `id_cabang` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_penjualan_eceran`
--

CREATE TABLE `tbl_penjualan_eceran` (
  `id_eceran` int(11) NOT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `tgl_penjualan` date NOT NULL,
  `total_rp` decimal(20,2) NOT NULL,
  `total_tm_rp` double DEFAULT 0,
  `total_ks_rp` double DEFAULT 0,
  `total_retak_rp` decimal(20,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_penjualan_eceran`
--

INSERT INTO `tbl_penjualan_eceran` (`id_eceran`, `id_cabang`, `tgl_penjualan`, `total_rp`, `total_tm_rp`, `total_ks_rp`, `total_retak_rp`) VALUES
(1, NULL, '2025-12-03', 50000.00, 0, 0, 50000.00),
(2, NULL, '2025-12-27', 200000.00, 0, 0, 150000.00),
(3, NULL, '2026-03-22', 50000.00, 0, 0, 10.00),
(4, NULL, '2026-03-23', 120000.00, 0, 0, 5.00),
(5, NULL, '2026-03-22', 5000.00, 0, 0, 2000.00),
(6, NULL, '2026-03-22', 50000.00, 0, 0, 5000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_penjualan_grosir`
--

CREATE TABLE `tbl_penjualan_grosir` (
  `id_grosir` int(11) NOT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `tgl_penjualan` date NOT NULL,
  `nama_pembeli` varchar(100) NOT NULL,
  `jenis_telur` varchar(50) NOT NULL,
  `jumlah_ikat` int(11) NOT NULL,
  `harga_per_butir` decimal(15,2) NOT NULL,
  `total_harga` decimal(20,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_penjualan_grosir`
--

INSERT INTO `tbl_penjualan_grosir` (`id_grosir`, `id_cabang`, `tgl_penjualan`, `nama_pembeli`, `jenis_telur`, `jumlah_ikat`, `harga_per_butir`, `total_harga`) VALUES
(1, NULL, '2025-12-03', 'ocha', 'TB', 3, 1500.00, 1350000.00),
(2, NULL, '2025-12-03', 'ds', 'TB', 11, 1500.00, 4950000.00),
(3, NULL, '2025-12-07', 'ica', 'TB', 1, 1500.00, 450000.00),
(4, NULL, '2025-12-26', 'ocha', 'TM', 1, 1000.00, 300000.00),
(5, NULL, '2025-12-26', 'salsa', 'TB', 1, 1500.00, 450000.00),
(6, NULL, '2025-12-27', 'tita', 'TM', 1, 1300.00, 390000.00),
(7, NULL, '2025-12-28', 'ica', 'TM', 1, 1400.00, 420000.00),
(8, NULL, '2025-12-27', 'ica', 'TM', 1, 1000.00, 300000.00),
(9, NULL, '2025-12-27', 'lailil', 'KS', 1, 200.00, 60000.00),
(10, NULL, '2025-12-27', 'qasos', 'KS', 1, 1300.00, 390000.00),
(11, NULL, '2026-03-22', 'ocha', 'TB', 1, 2000.00, 600000.00),
(12, NULL, '2026-03-22', 'ca', 'TB', 1, 2000.00, 600000.00),
(13, NULL, '2026-03-22', 'ca', 'TM', 1, 1500.00, 450000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_supplier`
--

CREATE TABLE `tbl_supplier` (
  `id_supplier` varchar(64) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  `jenis_supply` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`id_supplier`, `nama`, `alamat`, `no_telp`, `jenis_supply`) VALUES
('489289289', 'Sup A', 'Jln. Gunung Daning 44 Setiajaya Cibeureum', '0811211255', 'Pakan Ayam'),
('4902842828', 'Sup B', 'St. Simpang Tiga, Sindangherang, Panumbangan.', '081312962137', 'Pakan Ayam'),
('5829583985938', 'Sup C', 'Jln.Budi Dharma no. 69, Rt.05, Rw.01, Kecamatan Karimun', '085795769489', 'Vaksin/Vitamin'),
('5e094dfd7a95f', 'Sup D', 'Jln.Budi Dharma no. 69, Rt.05, Rw.01, Kecamatan Karimun', '08577454', 'Pakan Ayam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_telur`
--

CREATE TABLE `tbl_telur` (
  `berat` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_telur`
--

INSERT INTO `tbl_telur` (`berat`, `jumlah`) VALUES
(41134, -3809);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_telur_harian2`
--

CREATE TABLE `tbl_telur_harian2` (
  `id_input` varchar(64) NOT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `tgl_input` date NOT NULL,
  `id_user` varchar(64) NOT NULL,
  `id_kandang` int(11) NOT NULL,
  `telur_sehat` int(11) NOT NULL,
  `telur_tm` int(11) DEFAULT 0,
  `telur_ks` int(11) DEFAULT 0,
  `telur_cacat` int(11) NOT NULL,
  `kalkulasi_butir` int(11) NOT NULL,
  `berat_kg` decimal(10,2) NOT NULL DEFAULT 0.00,
  `telur_putih` int(11) NOT NULL,
  `tgl_ci` date DEFAULT NULL,
  `umur` int(11) NOT NULL,
  `mati` int(11) NOT NULL,
  `populasi` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `persentase` decimal(10,0) NOT NULL,
  `obat` varchar(100) NOT NULL,
  `pakan` float NOT NULL,
  `est_fi` float NOT NULL,
  `mandi` enum('YA','TIDAK') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_telur_harian2`
--

INSERT INTO `tbl_telur_harian2` (`id_input`, `id_cabang`, `tgl_input`, `id_user`, `id_kandang`, `telur_sehat`, `telur_tm`, `telur_ks`, `telur_cacat`, `kalkulasi_butir`, `berat_kg`, `telur_putih`, `tgl_ci`, `umur`, `mati`, `populasi`, `total`, `persentase`, `obat`, `pakan`, `est_fi`, `mandi`) VALUES
('694f82433844e', NULL, '2025-12-26', '5de1b2c6d81cc', 42, 500, 500, 400, 500, 2200, 10000.00, 300, '2019-12-17', 2216, 0, -1, 0, 0, '', 10, 11, 'YA'),
('694f82a125c0d', NULL, '2025-12-27', '5de1b2c6d81cc', 43, 100, 300, 500, 500, 1700, 150.00, 300, '2025-10-23', 66, 0, 0, 0, 0, 'ADS15', 11, 11, 'YA'),
('694f832b39b12', NULL, '2025-12-28', '5de1b2c6d81cc', 42, 400, 500, 300, 500, 1800, 10000.00, 100, '2019-12-17', 2218, 0, -1, 0, 0, 'ADS15', 11, 11, 'YA'),
('694f87cb2e7df', NULL, '2025-12-29', '5de1b2c6d81cc', 42, 300, 300, 300, 300, 1500, 10000.00, 300, '2019-12-17', 2219, 0, -1, 0, 0, 'ADS15', 10, 11, 'YA'),
('69c05282efbbd', NULL, '2026-03-23', '5de1b2c6d81cc', 43, 5000, 2000, 1000, 3000, 11500, 500.00, 500, '2025-10-23', 152, 0, 0, 0, 0, 'ADS15', 5, 5, 'YA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` varchar(64) NOT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `level` int(11) NOT NULL DEFAULT 0,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `id_cabang`, `nama`, `username`, `password`, `level`, `foto`) VALUES
('5de1b2c6d81cc', 1, 'Lailil Qasos', 'admin', '21232f297a57a5a743894a0e4a801fc3', 1, '5de1b2c6d81cc.png'),
('5e08509e7b3e4', NULL, 'ocha', 'indah', 'indah', 0, '5e08509e7b3e4.jpg'),
('6977244fd9cf0', 2, 'salsa', 'salsa', '0143c1e8e97da861c623ff508a441c54', 2, 'default.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_vitamin`
--

CREATE TABLE `tbl_vitamin` (
  `id_vitamin` varchar(64) NOT NULL,
  `merk` varchar(100) NOT NULL,
  `id_supplier` varchar(64) NOT NULL,
  `stok` int(11) NOT NULL,
  `tgl_update` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_vitamin`
--

INSERT INTO `tbl_vitamin` (`id_vitamin`, `merk`, `id_supplier`, `stok`, `tgl_update`) VALUES
('5deae9a56b3d8', 'ADS15', '4902842828', 120, '2020-01-25 23:13:42'),
('5e20104c2f21a', 'VIT-X01', '5829583985938', 50, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_vitamin_masuk`
--

CREATE TABLE `tbl_vitamin_masuk` (
  `id_input` varchar(64) NOT NULL,
  `merk` varchar(100) NOT NULL,
  `id_supplier` varchar(64) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `harga` bigint(20) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_vitamin_masuk`
--

INSERT INTO `tbl_vitamin_masuk` (`id_input`, `merk`, `id_supplier`, `tgl_masuk`, `harga`, `jumlah`, `total_harga`) VALUES
('5deaecb0b511e', 'Senorita12', '4902842828', '2019-12-07', 3000, 30, 90000),
('5defb3922f3e7', 'Senorita12', '4902842828', '2019-12-10', 3000, 10, 30000),
('5defb478b1dad', 'Senorita12', '489289289', '2019-12-10', 3000, 3, 9000),
('5e2c65fe3c0e3', 'ADS15', '489289289', '2020-01-25', 25000, 20, 500000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_vitamin_pakai`
--

CREATE TABLE `tbl_vitamin_pakai` (
  `id_input` varchar(64) NOT NULL,
  `merk` varchar(100) NOT NULL,
  `tgl_input` date NOT NULL,
  `waktu_input` time NOT NULL,
  `id_user` varchar(64) NOT NULL,
  `id_kandang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_vitamin_pakai`
--

INSERT INTO `tbl_vitamin_pakai` (`id_input`, `merk`, `tgl_input`, `waktu_input`, `id_user`, `id_kandang`, `jumlah`) VALUES
('5deaf83a46188', 'Senorita12', '2019-12-07', '07:54:08', '5de1b2c6d81cc', 42, 30),
('5defb65054b70', 'Senorita12', '2019-12-10', '22:14:14', '5de1b2c6d81cc', 42, 2),
('5e2c6780b1c59', 'ADS15', '2020-01-25', '23:05:22', '5de1b2c6d81cc', 42, 2);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_ayam`
--
ALTER TABLE `tbl_ayam`
  ADD PRIMARY KEY (`id_ayam`);

--
-- Indeks untuk tabel `tbl_ayam_masuk`
--
ALTER TABLE `tbl_ayam_masuk`
  ADD PRIMARY KEY (`id_input`),
  ADD KEY `idx_tgl_masuk` (`tgl_masuk`);

--
-- Indeks untuk tabel `tbl_ayam_mati`
--
ALTER TABLE `tbl_ayam_mati`
  ADD PRIMARY KEY (`id_input`),
  ADD KEY `idx_tgl_mati` (`tgl_mati`);

--
-- Indeks untuk tabel `tbl_cabang`
--
ALTER TABLE `tbl_cabang`
  ADD PRIMARY KEY (`id_cabang`);

--
-- Indeks untuk tabel `tbl_doc`
--
ALTER TABLE `tbl_doc`
  ADD PRIMARY KEY (`id_input`),
  ADD KEY `fk_idsup_doc` (`id_supplier`);

--
-- Indeks untuk tabel `tbl_gaji_history`
--
ALTER TABLE `tbl_gaji_history`
  ADD PRIMARY KEY (`id_gaji`);

--
-- Indeks untuk tabel `tbl_harga_telur`
--
ALTER TABLE `tbl_harga_telur`
  ADD PRIMARY KEY (`Tanggal_Berlaku`,`Jenis_Telur`),
  ADD KEY `idx_tanggal` (`Tanggal_Berlaku`),
  ADD KEY `idx_jenis_tanggal` (`Jenis_Telur`,`Tanggal_Berlaku`);

--
-- Indeks untuk tabel `tbl_kandang`
--
ALTER TABLE `tbl_kandang`
  ADD PRIMARY KEY (`id_kandang`),
  ADD KEY `idx_tgl_update` (`tgl_update`);

--
-- Indeks untuk tabel `tbl_kasbon`
--
ALTER TABLE `tbl_kasbon`
  ADD PRIMARY KEY (`id_kasbon`);

--
-- Indeks untuk tabel `tbl_kelola`
--
ALTER TABLE `tbl_kelola`
  ADD PRIMARY KEY (`id_kelola`),
  ADD KEY `fk_idkandang` (`id_kandang`),
  ADD KEY `id_pegawai` (`id_pegawai`);

--
-- Indeks untuk tabel `tbl_log_stok_telur`
--
ALTER TABLE `tbl_log_stok_telur`
  ADD PRIMARY KEY (`id_stok`),
  ADD UNIQUE KEY `unique_daily_stock` (`tanggal`,`jenis_telur`);

--
-- Indeks untuk tabel `tbl_pakan`
--
ALTER TABLE `tbl_pakan`
  ADD PRIMARY KEY (`id_pakan`),
  ADD KEY `fk_idsup_pakan` (`id_supplier`),
  ADD KEY `idx_tgl_update` (`tgl_update`);

--
-- Indeks untuk tabel `tbl_pakan_harian`
--
ALTER TABLE `tbl_pakan_harian`
  ADD PRIMARY KEY (`id_input`),
  ADD KEY `fk_kandang2` (`id_kandang`),
  ADD KEY `id_user` (`id_user`,`id_kandang`) USING BTREE,
  ADD KEY `idx_tgl_input` (`tgl_input`),
  ADD KEY `fk_pakan_harian_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `tbl_pakan_masuk`
--
ALTER TABLE `tbl_pakan_masuk`
  ADD PRIMARY KEY (`id_input`),
  ADD KEY `fk_idsup_pakan` (`id_supplier`),
  ADD KEY `idx_tgl_masuk` (`tgl_masuk`);

--
-- Indeks untuk tabel `tbl_pegawai`
--
ALTER TABLE `tbl_pegawai`
  ADD PRIMARY KEY (`id_pegawai`),
  ADD KEY `fk_pegawai_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `tbl_pengeluaran_operasional`
--
ALTER TABLE `tbl_pengeluaran_operasional`
  ADD PRIMARY KEY (`id_pengeluaran`),
  ADD KEY `idx_tgl_pengeluaran` (`tgl_pengeluaran`),
  ADD KEY `idx_kategori` (`kategori`),
  ADD KEY `idx_tgl_kategori` (`tgl_pengeluaran`,`kategori`),
  ADD KEY `fk_pengeluaran_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `tbl_penjualan`
--
ALTER TABLE `tbl_penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `fk_penjualan_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `tbl_penjualan_eceran`
--
ALTER TABLE `tbl_penjualan_eceran`
  ADD PRIMARY KEY (`id_eceran`),
  ADD KEY `idx_tgl_penjualan` (`tgl_penjualan`),
  ADD KEY `fk_penjualan_eceran_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `tbl_penjualan_grosir`
--
ALTER TABLE `tbl_penjualan_grosir`
  ADD PRIMARY KEY (`id_grosir`),
  ADD KEY `idx_tgl_penjualan` (`tgl_penjualan`),
  ADD KEY `idx_jenis_telur` (`jenis_telur`),
  ADD KEY `idx_tgl_jenis` (`tgl_penjualan`,`jenis_telur`),
  ADD KEY `fk_penjualan_grosir_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indeks untuk tabel `tbl_telur_harian2`
--
ALTER TABLE `tbl_telur_harian2`
  ADD PRIMARY KEY (`id_input`),
  ADD KEY `idx_tgl_input` (`tgl_input`),
  ADD KEY `idx_kandang_tgl` (`id_kandang`,`tgl_input`),
  ADD KEY `fk_telur_harian_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `fk_user_cabang` (`id_cabang`);

--
-- Indeks untuk tabel `tbl_vitamin`
--
ALTER TABLE `tbl_vitamin`
  ADD PRIMARY KEY (`id_vitamin`),
  ADD KEY `fk_idsup_pakan` (`id_supplier`),
  ADD KEY `idx_tgl_update` (`tgl_update`);

--
-- Indeks untuk tabel `tbl_vitamin_masuk`
--
ALTER TABLE `tbl_vitamin_masuk`
  ADD PRIMARY KEY (`id_input`),
  ADD KEY `fk_idsup_vitamin` (`id_supplier`);

--
-- Indeks untuk tabel `tbl_vitamin_pakai`
--
ALTER TABLE `tbl_vitamin_pakai`
  ADD PRIMARY KEY (`id_input`),
  ADD KEY `fk_kandang2` (`id_kandang`),
  ADD KEY `id_user` (`id_user`,`id_kandang`) USING BTREE;

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_cabang`
--
ALTER TABLE `tbl_cabang`
  MODIFY `id_cabang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tbl_gaji_history`
--
ALTER TABLE `tbl_gaji_history`
  MODIFY `id_gaji` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tbl_kandang`
--
ALTER TABLE `tbl_kandang`
  MODIFY `id_kandang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT untuk tabel `tbl_kasbon`
--
ALTER TABLE `tbl_kasbon`
  MODIFY `id_kasbon` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tbl_kelola`
--
ALTER TABLE `tbl_kelola`
  MODIFY `id_kelola` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_log_stok_telur`
--
ALTER TABLE `tbl_log_stok_telur`
  MODIFY `id_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=374;

--
-- AUTO_INCREMENT untuk tabel `tbl_pengeluaran_operasional`
--
ALTER TABLE `tbl_pengeluaran_operasional`
  MODIFY `id_pengeluaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tbl_penjualan`
--
ALTER TABLE `tbl_penjualan`
  MODIFY `id_penjualan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_penjualan_eceran`
--
ALTER TABLE `tbl_penjualan_eceran`
  MODIFY `id_eceran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tbl_penjualan_grosir`
--
ALTER TABLE `tbl_penjualan_grosir`
  MODIFY `id_grosir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tbl_doc`
--
ALTER TABLE `tbl_doc`
  ADD CONSTRAINT `fk_idsup_doc` FOREIGN KEY (`id_supplier`) REFERENCES `tbl_supplier` (`id_supplier`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_kelola`
--
ALTER TABLE `tbl_kelola`
  ADD CONSTRAINT `fk_idkandang` FOREIGN KEY (`id_kandang`) REFERENCES `tbl_kandang` (`id_kandang`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_kelola_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `tbl_pegawai` (`id_pegawai`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_pakan`
--
ALTER TABLE `tbl_pakan`
  ADD CONSTRAINT `fk_idsup_pakan` FOREIGN KEY (`id_supplier`) REFERENCES `tbl_supplier` (`id_supplier`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_pakan_harian`
--
ALTER TABLE `tbl_pakan_harian`
  ADD CONSTRAINT `fk_kandang2` FOREIGN KEY (`id_kandang`) REFERENCES `tbl_kandang` (`id_kandang`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pakan_harian_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `tbl_cabang` (`id_cabang`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user2` FOREIGN KEY (`id_user`) REFERENCES `tbl_user` (`id_user`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_pakan_masuk`
--
ALTER TABLE `tbl_pakan_masuk`
  ADD CONSTRAINT `fk_idsup_pakan2` FOREIGN KEY (`id_supplier`) REFERENCES `tbl_supplier` (`id_supplier`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_pegawai`
--
ALTER TABLE `tbl_pegawai`
  ADD CONSTRAINT `fk_pegawai_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `tbl_cabang` (`id_cabang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_pengeluaran_operasional`
--
ALTER TABLE `tbl_pengeluaran_operasional`
  ADD CONSTRAINT `fk_pengeluaran_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `tbl_cabang` (`id_cabang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_penjualan`
--
ALTER TABLE `tbl_penjualan`
  ADD CONSTRAINT `fk_penjualan_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `tbl_cabang` (`id_cabang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_penjualan_eceran`
--
ALTER TABLE `tbl_penjualan_eceran`
  ADD CONSTRAINT `fk_penjualan_eceran_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `tbl_cabang` (`id_cabang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_penjualan_grosir`
--
ALTER TABLE `tbl_penjualan_grosir`
  ADD CONSTRAINT `fk_penjualan_grosir_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `tbl_cabang` (`id_cabang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_telur_harian2`
--
ALTER TABLE `tbl_telur_harian2`
  ADD CONSTRAINT `fk_telur_harian_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `tbl_cabang` (`id_cabang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD CONSTRAINT `fk_user_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `tbl_cabang` (`id_cabang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_vitamin_masuk`
--
ALTER TABLE `tbl_vitamin_masuk`
  ADD CONSTRAINT `fk_idsup_vitamin` FOREIGN KEY (`id_supplier`) REFERENCES `tbl_supplier` (`id_supplier`) ON DELETE NO ACTION ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
