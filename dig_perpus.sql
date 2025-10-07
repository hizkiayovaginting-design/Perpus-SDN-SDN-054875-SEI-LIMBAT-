-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 26, 2025 at 04:52 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dig_perpus`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_anggota`
--

CREATE TABLE `tb_anggota` (
  `id_anggota` varchar(10) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `jenis_anggota` enum('siswa','guru') NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` char(10) NOT NULL DEFAULT 'Anggota',
  `kelas` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_anggota`
--

INSERT INTO `tb_anggota` (`id_anggota`, `nama`, `jenis_anggota`, `password`, `level`, `kelas`) VALUES
('A001', 'Sarmidi', 'siswa', '1234', 'Anggota', 'Kelas 5'),
('A002', 'maya', 'siswa', '3458', 'Anggota', 'Kelas 5'),
('A004', 'Agus', 'guru', '6176', 'Anggota', '0'),
('A005', 'fahri', 'siswa', '2471', 'Anggota', 'Kelas 4'),
('A006', 'Hardi', 'guru', '4101', 'Anggota', '0'),
('A007', 'Siswa', 'siswa', '$2y$10$fzLNe2iXpFmvnn9YWJ0S0ukTzy0SoFYR0Nsb5urJefumN4YMRybiG', 'Anggota', 'Kelas 5'),
('A008', 'hamzah', 'guru', '$2y$10$8btic25j83SOYgP15p6/jOtXnkKV8pon.AbMX50Skb103K1QFcwuC', 'Anggota', '0'),
('A009', 'Agus', 'siswa', '$2y$10$2MbcEyAMI3C4qlLpHGB3I.v2c7xG1Gzyf2OQp1gDV9aFB0ugBAH6q', 'Anggota', 'Kelas 4'),
('A010', 'Udin', 'siswa', '$2y$10$sLFRH1o96AfYLqrWcwKOv.NCHAPBv1n05JNwpftFKcyvjJUmrat/O', 'Anggota', 'Kelas 4');

-- --------------------------------------------------------

--
-- Table structure for table `tb_buku`
--

CREATE TABLE `tb_buku` (
  `id_buku` varchar(10) NOT NULL,
  `judul_buku` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `tgl` date NOT NULL,
  `file_buku` varchar(200) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `mapel` varchar(50) NOT NULL,
  `akses` enum('siswa','guru','semua') DEFAULT 'semua',
  `kelas` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_buku`
--

INSERT INTO `tb_buku` (`id_buku`, `judul_buku`, `penerbit`, `penulis`, `deskripsi`, `tgl`, `file_buku`, `isbn`, `tanggal_terbit`, `mapel`, `akses`, `kelas`) VALUES
('B001', 'Tes', 'AAA', '', '', '2020-09-17', '2980-7922-2-PB.pdf', '', '0000-00-00', '', 'semua', ''),
('B003', 'Bahasa Indonesia Bergerak Bersama Kelas V', 'kemendikbudristek', 'Evy Verawaty & Zulqarnain', 'Buku Bahasa Indonesia untuk siswa kelas V SD', '2025-07-25', 'Bahasa-Indonesia-BS-KLS-V.pdf', '978-602-244-308-7', '2021-10-01', 'Bahasa Indonesia', 'siswa', 'Kelas 5'),
('B006', 'Pendidikan Agama Hindu dan Budi Pekerti Kelas V', 'Kemendikbudristek', 'Made Mardika', 'Buku ini berisikan tentang pelajaran Agama Hindu', '2025-07-25', 'Hindu-BS-KLS-V.pdf', '978-602-244-421-3', '2021-10-01', 'Pendidikan Agama Hindu', 'siswa', 'Kelas 5'),
('B007', 'Buku Panduan Guru Bahasa Indonesia Bergerak Bersama Kelas V', 'Kemendikbudristek', 'Evy Verawaty & Zulqarnain', 'Buku Bahasa Indonesia untuk Guru Kelas V SD', '2025-07-23', 'Bahasa-Indonesia-BG-KLS-V.pdf', '978-602-244-371-1', '2021-10-01', 'Bahasa Indonesia', 'guru', ''),
('B008', 'Ilmu Pengetahuan Alam dan Sosial Kelas V', 'Kemendikbudristek', 'Amalia Fitri Ghaniem, Anggayudha A. Rasa, Ati H. Oktora, & Miranda Yasella', 'Buku ini untuk kelas V ', '2025-07-25', 'IPAS-BS-KLS-V.pdf', '978-602-244-373-5', '2021-10-01', 'Ilmu Pengetahuan Alam dan Sosial', 'siswa', 'Kelas 5'),
('B009', 'Buku Panduan  Guru Ilmu Pengetahuan Alam dan Sosial Kelas V', 'Kemendikbudristek', 'Amalia Fitri Ghaniem, Anggayudha A. Rasa, Ati H. Oktora, & Miranda Yasella', 'Buku panduan guru untuk pelajaran Ilmu Pengetahuan Alam dan Sosial', '2025-07-21', 'IPAS-BG-KLS-V.pdf', '978-602-244-375-9', '2021-10-01', 'Ilmu Pengetahuan Alam dan Sosial', 'guru', ''),
('B010', 'Buku Panduan Guru Pendidikan Pancasila Kelas V', 'Kemendikbudristek', 'Adi Darma Indra, Abdul Azis Luh Gede, & Maya Wirastuti Dewi', 'Buku Pendidikan Pancasila untuk Guru Kelas V', '2025-07-24', 'Pendidikan-Pancasila-BG-KLS-V.pdf', '978-623-194-642-3', '2023-07-01', 'Pendidikan Pancasila', 'guru', ''),
('B011', 'Pendidikan Pancasila Kelas V', 'Kemendikbudristek', 'Adi Darma Indra, Abdul Azis, & Luh Gede Maya Wirastuti Dewi', 'Buku Pendidikan Pancasila untuk Siswa Kelas V', '2025-07-25', 'Pendidikan-Pancasila-BS-KLS-V.pdf', '978-623-194-628-7', '2023-07-01', 'Pendidikan Pancasila', 'siswa', 'Kelas 5'),
('B012', 'BAHASA INDONESIA Lihat Sekitar Kelas IV', 'Kemendikbudristek', 'Eva Yulia Nukman & Cicilia Erni Setyowati', 'Buku Bahasa Indonesia untuk kelas IV SD', '2025-07-25', 'Bahasa_Indonesia_BS_KLS_IV_Rev.pdf', '978-623-118-361-3', '2023-12-01', 'Bahasa Indonesia', 'siswa', 'Kelas 4'),
('B013', 'ILMU PENGETAHUAN ALAM DAN SOSIAL Kelas IV', 'Kemendikbudristek', 'Amalia Fitri, Aldilla Kusumawardhani, Kristianti Fatimah, Nur Ilmi Setianingsih, Kinkin Karimah Nursya’bani, &  Anggayudha Ananda Rasa', 'Buku Ilmu Pengetahuan Alam dan Sosial Untuk Kelas IV', '2025-07-25', 'IPAS_BS_KLS_IV_Rev.pdf', '978-623-118-444-3', '2023-12-01', 'ILMU PENGETAHUAN ALAM DAN SOSIAL', 'siswa', 'Kelas 4');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pengguna`
--

CREATE TABLE `tb_pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_pengguna` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(15) NOT NULL DEFAULT 'Administrator'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_pengguna`
--

INSERT INTO `tb_pengguna` (`id_pengguna`, `nama_pengguna`, `username`, `password`, `level`) VALUES
(2, 'Hizkia Yova', 'HizkiaYovaGinting', '$2y$10$GtOflHIsmz7u9VFzXqMBAe9yBJ5bhAmq8ctr/oGeehlPjUtiSdIjy', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `tb_riwayat_buku`
--

CREATE TABLE `tb_riwayat_buku` (
  `id` int(11) NOT NULL,
  `id_buku` varchar(10) DEFAULT NULL,
  `id_anggota` varchar(10) DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_riwayat_buku`
--

INSERT INTO `tb_riwayat_buku` (`id`, `id_buku`, `id_anggota`, `tanggal`) VALUES
(1, 'B003', 'A001', '2025-07-14 05:40:07'),
(2, 'B006', 'A001', '2025-07-14 05:42:23'),
(3, 'B006', 'A001', '2025-07-14 05:44:10'),
(4, 'B005', 'A001', '2025-07-14 06:01:33'),
(5, 'B006', 'A001', '2025-07-15 03:20:03'),
(6, 'B001', '2', '2025-07-15 03:41:23'),
(7, 'B003', 'A001', '2025-07-15 03:42:47'),
(8, 'B007', 'A001', '2025-07-19 07:59:31'),
(9, 'B007', 'A001', '2025-07-19 08:10:57'),
(10, 'B001', '2', '2025-07-21 06:08:18'),
(11, 'B007', '2', '2025-07-21 06:08:27'),
(12, 'B007', '2', '2025-07-21 06:08:57'),
(13, 'B007', 'A001', '2025-07-21 06:16:02'),
(14, 'B001', 'A001', '2025-07-21 06:18:48'),
(15, 'B006', 'A008', '2025-07-22 04:42:08'),
(16, 'B006', 'A001', '2025-07-22 19:54:10'),
(17, 'B009', 'A008', '2025-07-23 23:08:48'),
(18, 'B001', '2', '2025-07-24 15:35:14'),
(19, 'B003', '2', '2025-07-24 15:35:19'),
(20, 'B001', 'A001', '2025-07-24 15:35:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_anggota`
--
ALTER TABLE `tb_anggota`
  ADD PRIMARY KEY (`id_anggota`);

--
-- Indexes for table `tb_buku`
--
ALTER TABLE `tb_buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tb_riwayat_buku`
--
ALTER TABLE `tb_riwayat_buku`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_riwayat_buku`
--
ALTER TABLE `tb_riwayat_buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
