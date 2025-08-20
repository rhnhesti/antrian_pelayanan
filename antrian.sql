-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2024 at 04:18 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `antrian2`
--

-- --------------------------------------------------------

--
-- Table structure for table `antrian`
--

CREATE TABLE `antrian` (
  `id_antrian` int(11) NOT NULL,
  `id_bidang` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `no_antrian` int(11) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '0',
  `update_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bidang`
--

CREATE TABLE `bidang` (
  `id_bidang` int(11) NOT NULL,
  `id_profil` int(11) NOT NULL,
  `nama_bidang` varchar(100) NOT NULL,
  `video_pelayanan` varchar(100) NOT NULL DEFAULT 'video_profile.mp4',
  `bg` varchar(100) NOT NULL DEFAULT 'bg.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bidang`
--

INSERT INTO `bidang` (`id_bidang`, `id_profil`, `nama_bidang`, `video_pelayanan`, `bg`) VALUES
(1, 1, 'superadmin', '', 'bg.png'),
(2, 1, 'subbag_umum_kepegawaian', 'video_profile.mp4', 'bg.png'),
(3, 1, 'subbag_perencanaan_evaluasi', 'video_profile.mp4', 'bg.png'),
(4, 1, 'subbag_keuangan_aset', 'video_profile.mp4', 'bg.png'),
(5, 1, 'bidang_pembinaan_sd', 'video_profile.mp4', 'bg.png'),
(6, 1, 'bidang_pembinaan_sma', 'video_profile.mp4', 'bg.png'),
(7, 1, 'bidang_pembinaan_paud', 'video_profile.mp4', 'bg.png'),
(8, 1, 'bidang_tendik', 'video_profile.mp4', 'bg.png'),
(9, 1, 'bidang_kebudayaan', 'video_profile.mp4', 'bg.png');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id_login` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `pw` varchar(100) NOT NULL,
  `id_profil` int(11) NOT NULL,
  `id_bidang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id_login`, `username`, `pw`, `id_profil`, `id_bidang`) VALUES
(1, 'superadmin', 'superadmin', 1, 1),
(2, 'subbag_umum_kepegawaian', 'umum123', 1, 2),
(3, 'subbag_perencanaan_evaluasi', 'perencanaan123', 1, 3),
(4, 'subbag_keuangan_aset', 'keuangan123', 1, 4),
(5, 'bid_pembinaan_sd', 'sd123', 1, 5),
(6, 'bidang_pembinaan_sma', 'sma123', 1, 6),
(7, 'bidang_pembinaan_paud', 'paud123', 1, 7),
(8, 'bidang_tendik', 'tendik123', 1, 8),
(9, 'bidang_kebudayaan', 'budaya123', 1, 9);

-- --------------------------------------------------------

--
-- Table structure for table `pelayanan`
--

CREATE TABLE `pelayanan` (
  `id_pelayanan` int(11) NOT NULL,
  `nama_pelayanan` varchar(255) NOT NULL,
  `id_bidang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelayanan`
--

INSERT INTO `pelayanan` (`id_pelayanan`, `nama_pelayanan`, `id_bidang`) VALUES
(1, 'Pelayanan terkait finger print sekolah', 2),
(2, 'Pelayanan terkait surat menyurat', 2),
(3, 'Pelayanan terkait pegawai di bawah naungan dinas pendidikan dan kebudayaan', 2),
(4, 'Pelayanan terkait gaji asn dan TPG', 4),
(5, 'Pelayanan Data Pokok Pendidikan (Dapodik) baik terkait guru, Tenaga kependidikan dan siswa', 3),
(6, 'Pelayanan terkait dengan Guru, tenaga kependidikan, berupa gaji, kenaikan pangkat', 8),
(7, 'Pelayanan terkait pembinaan kepada guru dan tenaga kependidikan yang bermasalah', 8),
(8, 'Pelayanan kepada pelaku seni dan budaya', 9),
(9, 'Pelayanan terkait Bantuan Operasional Sekolah (BOS)', 5),
(10, 'Pelayanan terkait siswa baru, mutasi dan PIP', 5),
(11, 'Pelayanan terkait kurikulum yang akan dan telah dijalankan oleh satuan pendidikan', 5),
(12, 'Pelayanan terkait Bantuan Operasional Sekolah (BOS)', 6),
(13, 'Pelayanan terkait siswa baru, mutasi dan PIP', 6),
(14, 'Pelayanan terkait kurikulum yang akan dan telah dijalankan oleh satuan pendidikan', 6),
(15, 'Pelayanan terkait Bantuan Operasional Sekolah (BOS)', 7),
(16, 'Pelayanan terkait siswa baru, mutasi dan PIP', 7),
(17, 'Pelayanan terkait kurikulum yang akan dan telah dijalankan oleh satuan pendidikan', 7);

-- --------------------------------------------------------

--
-- Table structure for table `profil`
--

CREATE TABLE `profil` (
  `id_profil` int(11) NOT NULL,
  `nama_instansi` varchar(100) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `logo1` varchar(100) NOT NULL,
  `logo2` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil`
--

INSERT INTO `profil` (`id_profil`, `nama_instansi`, `alamat`, `logo1`, `logo2`) VALUES
(1, 'DINAS PENDIDIKAN DAN KEBUDAYAAN KAB. PAMEKASAN ', 'Jl. Dirgahayu, Tengah, Nyalabu Laok, Kec. Pamekasan, Kabupaten Pamekasan, Jawa Timur 69317', 'logo2.png', 'logo.png');

-- --------------------------------------------------------

--
-- Table structure for table `survei`
--

CREATE TABLE `survei` (
  `id_survei` int(12) NOT NULL,
  `id_bidang` int(12) NOT NULL,
  `tgl_survei` date NOT NULL,
  `survei_interaksi` enum('Sangat Puas','Puas','Netral','Tidak Puas','Sangat Tidak Puas') NOT NULL,
  `survei_cepat` enum('Sangat Puas','Puas','Netral','Tidak Puas','Sangat Tidak Puas') NOT NULL,
  `survei_tepat` enum('Sangat Puas','Puas','Netral','Tidak Puas','Sangat Tidak Puas') NOT NULL,
  `survei_masalah` enum('Sangat Puas','Puas','Netral','Tidak Puas','Sangat Tidak Puas') NOT NULL,
  `survei_kesalahan` enum('Sangat Puas','Puas','Netral','Tidak Puas','Sangat Tidak Puas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `id_antrian` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `nik` char(16) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `id_pelayanan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `antrian`
--
ALTER TABLE `antrian`
  ADD PRIMARY KEY (`id_antrian`),
  ADD UNIQUE KEY `id_bidang` (`id_bidang`),
  ADD KEY `id_pelayanan` (`id_bidang`);

--
-- Indexes for table `bidang`
--
ALTER TABLE `bidang`
  ADD PRIMARY KEY (`id_bidang`),
  ADD KEY `id_profil` (`id_profil`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id_login`),
  ADD UNIQUE KEY `id_bidang` (`id_bidang`),
  ADD KEY `id_profil` (`id_profil`),
  ADD KEY `id_pelayanan` (`id_bidang`);

--
-- Indexes for table `pelayanan`
--
ALTER TABLE `pelayanan`
  ADD PRIMARY KEY (`id_pelayanan`),
  ADD KEY `id_bidang` (`id_bidang`);

--
-- Indexes for table `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indexes for table `survei`
--
ALTER TABLE `survei`
  ADD PRIMARY KEY (`id_survei`),
  ADD UNIQUE KEY `id_bidang` (`id_bidang`),
  ADD KEY `id_pelayanan` (`id_bidang`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_antrian` (`id_antrian`),
  ADD KEY `id_pelayanan` (`id_pelayanan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `antrian`
--
ALTER TABLE `antrian`
  MODIFY `id_antrian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `bidang`
--
ALTER TABLE `bidang`
  MODIFY `id_bidang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id_login` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `pelayanan`
--
ALTER TABLE `pelayanan`
  MODIFY `id_pelayanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `profil`
--
ALTER TABLE `profil`
  MODIFY `id_profil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `survei`
--
ALTER TABLE `survei`
  MODIFY `id_survei` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `antrian`
--
ALTER TABLE `antrian`
  ADD CONSTRAINT `antrian_ibfk_1` FOREIGN KEY (`id_bidang`) REFERENCES `bidang` (`id_bidang`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `bidang`
--
ALTER TABLE `bidang`
  ADD CONSTRAINT `bidang_ibfk_1` FOREIGN KEY (`id_profil`) REFERENCES `profil` (`id_profil`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `login`
--
ALTER TABLE `login`
  ADD CONSTRAINT `login_ibfk_1` FOREIGN KEY (`id_bidang`) REFERENCES `bidang` (`id_bidang`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `login_ibfk_2` FOREIGN KEY (`id_profil`) REFERENCES `profil` (`id_profil`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `pelayanan`
--
ALTER TABLE `pelayanan`
  ADD CONSTRAINT `pelayanan_ibfk_1` FOREIGN KEY (`id_bidang`) REFERENCES `bidang` (`id_bidang`);

--
-- Constraints for table `survei`
--
ALTER TABLE `survei`
  ADD CONSTRAINT `survei_ibfk_1` FOREIGN KEY (`id_bidang`) REFERENCES `bidang` (`id_bidang`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_antrian`) REFERENCES `antrian` (`id_antrian`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `user_ibfk_2` FOREIGN KEY (`id_pelayanan`) REFERENCES `pelayanan` (`id_pelayanan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
