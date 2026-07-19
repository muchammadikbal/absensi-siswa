-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Feb 2026 pada 05.52
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_absensi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensis`
--

CREATE TABLE `absensis` (
  `id` int(11) NOT NULL,
  `guru_id` int(11) DEFAULT NULL,
  `siswa_id` int(11) DEFAULT NULL,
  `mapel` varchar(50) DEFAULT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpha') DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `waktu_absen` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `absensis`
--

INSERT INTO `absensis` (`id`, `guru_id`, `siswa_id`, `mapel`, `status`, `keterangan`, `waktu_absen`) VALUES
(2, 2, 4, 'Teknik Informatika', 'Hadir', NULL, '2026-02-01 04:15:12'),
(3, 2, 5, 'Teknik Informatika', 'Hadir', NULL, '2026-02-01 04:15:32'),
(11, 2, 13, 'Teknik Informatika', 'Hadir', NULL, '2026-02-01 04:28:05'),
(12, 2, 23, 'Teknik Informatika', 'Sakit', '', '2026-02-01 04:57:52'),
(13, 2, 24, 'Teknik Informatika', 'Sakit', 'as', '2026-02-01 04:58:11'),
(14, 2, 27, 'Teknik Informatika', 'Izin', '', '2026-02-01 05:01:32'),
(15, 2, 14, 'Teknik Informatika', 'Alpha', '', '2026-02-01 05:01:50'),
(16, 2, 7, 'Teknik Informatika', 'Hadir', '', '2026-02-01 05:11:40'),
(17, 2, 21, 'Teknik Informatika', 'Alpha', '', '2026-02-01 06:25:41'),
(18, 2, 6, 'Teknik Informatika', 'Izin', '', '2026-02-01 06:25:49'),
(19, 2, 25, 'Teknik Informatika', 'Alpha', '', '2026-02-01 06:25:57'),
(20, 2, 15, 'Teknik Informatika', 'Sakit', '', '2026-02-01 06:26:05'),
(21, 2, 26, 'Teknik Informatika', 'Alpha', '', '2026-02-01 06:26:13'),
(22, 2, 16, 'Teknik Informatika', 'Izin', '', '2026-02-01 06:26:21'),
(23, 2, 28, 'Teknik Informatika', 'Hadir', '', '2026-02-01 06:26:27'),
(24, 2, 17, 'Teknik Informatika', 'Hadir', '', '2026-02-01 06:26:34'),
(25, 2, 11, 'Teknik Informatika', 'Hadir', '', '2026-02-01 06:26:41'),
(26, 2, 18, 'Teknik Informatika', 'Hadir', '', '2026-02-01 06:26:48'),
(27, 2, 8, 'Teknik Informatika', 'Izin', '', '2026-02-01 06:26:56'),
(28, 2, 19, 'Teknik Informatika', 'Izin', '', '2026-02-01 06:27:03'),
(29, 2, 12, 'Teknik Informatika', 'Alpha', '', '2026-02-01 06:27:10'),
(30, 2, 20, 'Teknik Informatika', 'Hadir', '', '2026-02-01 06:27:16'),
(31, 2, 22, 'Teknik Informatika', 'Alpha', '', '2026-02-01 06:27:23'),
(32, 2, 9, 'Teknik Informatika', 'Hadir', '', '2026-02-01 06:27:29'),
(34, 2, 10, 'Teknik Informatika', 'Hadir', '', '2026-02-01 07:29:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', '12345', 'Administrator');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gurus`
--

CREATE TABLE `gurus` (
  `id` int(11) NOT NULL,
  `nip` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama_guru` varchar(100) DEFAULT NULL,
  `mapel` text DEFAULT NULL,
  `jenjang` enum('MA','MTS') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gurus`
--

INSERT INTO `gurus` (`id`, `nip`, `password`, `nama_guru`, `mapel`, `jenjang`) VALUES
(2, '12345', '12345', 'Muchammad Ikbal, S.T', 'Teknik Informatika', 'MA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswas`
--

CREATE TABLE `siswas` (
  `id` int(11) NOT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `nama_siswa` varchar(100) DEFAULT NULL,
  `ttl` varchar(100) DEFAULT NULL,
  `jenjang` enum('MA','MTS') DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siswas`
--

INSERT INTO `siswas` (`id`, `nisn`, `nama_siswa`, `ttl`, `jenjang`, `kelas`, `created_at`) VALUES
(4, '102792520', 'AVRILYAN HANIF FADILLAH', 'INDRAMAYU, 24 April 2010', 'MA', '10', '2026-01-31 21:06:25'),
(5, '97028106', 'KHANSA SAHLA DHABITAH', 'TANGERANG, 27 September 2009', 'MA', '10', '2026-01-31 21:06:25'),
(6, '3108772316', 'MUHAMAD IHSAN MAHMUD', 'SUBANG, 09 April 2010', 'MA', '10', '2026-01-31 21:06:25'),
(7, '103170607', 'NAZULAL HUDA', 'CIREBON, 31 Agustus 2010', 'MA', '10', '2026-01-31 21:06:25'),
(8, '104100185', 'ROFA AULIYAH', 'INDRAMAYU, 25 Januari 2010', 'MA', '10', '2026-01-31 21:06:25'),
(9, '102973093', 'VIVIAN ALFIYANTI', 'CIREBON, 17 Juli 2010', 'MA', '10', '2026-01-31 21:06:25'),
(10, '105728601', 'ZIDNI KHOIRI', 'CIREBON, 13 Oktober 2010', 'MA', '10', '2026-01-31 21:06:25'),
(11, '84567531', 'RIZKY BAHTIAR PUTRA', 'CIREBON, 02 Oktober 2008', 'MA', '10', '2026-01-31 21:06:25'),
(12, '97418273', 'SUCI MUNAWAROH', 'CIREBON, 14 Oktober 2009', 'MA', '10', '2026-01-31 21:06:25'),
(13, '102948069', 'NADILAH', 'CIREBON, 18 Maret 2010', 'MA', '10', '2026-01-31 21:06:25'),
(14, '82081788', 'HAIFA SALMA FADHILAH', 'INDRAMAYU, 25 November 2008', 'MA', '11', '2026-01-31 21:06:25'),
(15, '95344914', 'MUHAMMAD IKHSAN', 'CIREBON, 21 Desember 2008', 'MA', '11', '2026-01-31 21:06:25'),
(16, '91895268', 'MUHYI FAUZAN MUSTOFA', 'KOTA CIREBON, 30 April 2009', 'MA', '11', '2026-01-31 21:06:25'),
(17, '96229271', 'NAYLA TAJKIROH', 'SUBANG, 24 Februari 2009', 'MA', '11', '2026-01-31 21:06:25'),
(18, '96105456', 'RIZQI HIMMATUL AUFA', 'CIREBON, 17 Agustus 2009', 'MA', '11', '2026-01-31 21:06:25'),
(19, '82400413', 'SARI FATUL AULA', 'INDRAMAYU, 01 Desember 2008', 'MA', '11', '2026-01-31 21:06:25'),
(20, '96228329', 'SYIFA RAMADHANI', 'CIREBON, 17 September 2009', 'MA', '11', '2026-01-31 21:06:25'),
(21, '66578934', 'FAREL AKBAR ABI WAHYUDI', 'CIREBON, 22 Mei 2006', 'MA', '11', '2026-01-31 21:06:25'),
(22, '94247160', 'UZLI FATUL JANAH', 'INDRAMAYU, 15 Juli 2009', 'MA', '11', '2026-01-31 21:06:25'),
(23, '87973916', 'DANNY SETIAWAN', 'SUBANG, 17 Januari 2008', 'MA', '12', '2026-01-31 21:06:25'),
(24, '83561161', 'DYASS NURDIANSYAH', 'CIREBON, 19 November 008', 'MA', '12', '2026-01-31 21:06:25'),
(25, '76732240', 'MUHAMMAD FADHIL AL RASYID', 'KARAWANG, 23 Desember 2007', 'MA', '12', '2026-01-31 21:06:25'),
(26, '53638254', 'MUHAMMAD RAMADHANI', 'CIREBON, 16 Oktober 2005', 'MA', '12', '2026-01-31 21:06:25'),
(27, '72550233', 'ELSA MUTIARA SARI', 'CIREBON, 7 April 2007', 'MA', '12', '2026-01-31 21:06:25'),
(28, '97924955', 'NAENI', 'CIREBON, 14 Februari 2009', 'MA', '12', '2026-01-31 21:06:25'),
(29, '3143960219', 'MUHAMMAD ALBY QAIS', 'SUBANG, 07 Maret 2013', 'MTS', '7', '2026-01-31 21:06:25'),
(30, '0139452746', 'USWATUN MAR\'ATUSSHOLIKHAH', 'OKU TIMUR, 21 Mei 2013', 'MTS', '7', '2026-01-31 21:06:25'),
(31, '3134714806', 'ZHAVIER AL FATHAN', 'INDRAMAYU, 10 Mei 2013', 'MTS', '7', '2026-01-31 21:06:25'),
(32, '0124859910', 'KEYSA ANANDITA', 'CIREBON, 26 Januari 2012', 'MTS', '8', '2026-01-31 21:06:25'),
(33, '0123679039', 'ESAH JAHARA', 'CIREBON, 27 Januari 2012', 'MTS', '8', '2026-01-31 21:06:25'),
(34, '0119952720', 'FATKHIYYATUL MAULA', 'CIREBON, 07 Agustus 2011', 'MTS', '8', '2026-01-31 21:06:25'),
(35, '0122171434', 'ERINA NUR AZIZAH', 'CIREBON, 27 Desember 2012', 'MTS', '8', '2026-01-31 21:06:25'),
(36, '0114305860', 'MUHAMAD PRASETYO', 'CIREBON, 08 Mei 2011', 'MTS', '8', '2026-01-31 21:06:25'),
(37, '0112614010', 'M. NABIL ARKAAN', 'SIAK, 08 Februari 2011', 'MTS', '8', '2026-01-31 21:06:25'),
(38, '0117012610', 'APRILIA EL \'FRIDA', 'CIREBON, 04 April 2011', 'MTS', '9', '2026-01-31 21:06:25'),
(39, '0117233616', 'NOVITA DEWI', 'CIREBON, 23 Mei 2011', 'MTS', '9', '2026-01-31 21:06:25'),
(40, '0116708996', 'AISY SHOFWATUN NISA', 'CIREBON, 26 April 2011', 'MTS', '9', '2026-01-31 21:06:25'),
(41, '0109720692', 'TYASS NURDIANSYAH', 'CIREBON, 28 November 2010', 'MTS', '9', '2026-01-31 21:06:25'),
(42, '0119050375', 'NAZWA NINDYA', 'CIREBON, 28 Maret 2011', 'MTS', '9', '2026-01-31 21:06:25');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensis`
--
ALTER TABLE `absensis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `guru_id` (`guru_id`),
  ADD KEY `siswa_id` (`siswa_id`);

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `gurus`
--
ALTER TABLE `gurus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indeks untuk tabel `siswas`
--
ALTER TABLE `siswas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nisn` (`nisn`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensis`
--
ALTER TABLE `absensis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `gurus`
--
ALTER TABLE `gurus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `siswas`
--
ALTER TABLE `siswas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absensis`
--
ALTER TABLE `absensis`
  ADD CONSTRAINT `absensis_ibfk_1` FOREIGN KEY (`guru_id`) REFERENCES `gurus` (`id`),
  ADD CONSTRAINT `absensis_ibfk_2` FOREIGN KEY (`siswa_id`) REFERENCES `siswas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
