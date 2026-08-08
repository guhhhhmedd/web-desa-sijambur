-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Aug 08, 2026 at 05:09 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sijambur`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `title`, `description`, `filename`, `created_at`) VALUES
(1, 'Gotong Royong Bersih Desa', 'Warga Desa Sijambur bersama-sama melaksanakan kegiatan gotong royong membersihkan lingkungan desa.', '1785211071_bersih.jpg', '2026-07-20 14:35:55'),
(2, 'Musyawarah Rencana Pembangunan', 'Perangkat desa dan warga mengadakan musyawarah untuk membahas rencana pembangunan desa tahun ini.', '1785211001_Screenshot 2026-07-24 220108.png', '2026-07-20 14:35:55'),
(3, 'Pelatihan UMKM Warga', 'Desa Sijambur mengadakan pelatihan kewirausahaan untuk mendukung pelaku UMKM lokal.', '1785210968_Screenshot 2026-07-24 215505.png', '2026-07-20 14:35:55');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `filename`, `title`, `description`, `created_at`) VALUES
(1, '1785209390_belajar.jpg', 'kegiatan mengajar di desa sijambur', 'kegiatan belajar mengajar diadakan di desa sijambur dalam rangka mencerdaskan anak anak bangsa', '2026-07-28 03:29:50');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi_desa`
--

CREATE TABLE `lokasi_desa` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi_desa`
--

INSERT INTO `lokasi_desa` (`id`, `nama`, `keterangan`, `latitude`, `longitude`, `created_at`) VALUES
(1, 'Kantor Desa Sijambur', 'Pusat pemerintahan desa', 2.6236810, 98.7870390, '2026-07-14 06:17:52');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` date NOT NULL,
  `dibuat_oleh` varchar(100) DEFAULT 'Admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `tanggal`, `dibuat_oleh`, `created_at`) VALUES
(1, 'Pemberitahuan Musyawarah Desa', 'Musyawarah desa akan dilaksanakan di balai desa pada minggu depan. Diharapkan seluruh warga hadir tepat waktu.', '2026-07-14', 'Admin Desa', '2026-07-14 03:42:05');

-- --------------------------------------------------------

--
-- Table structure for table `perangkat_desa`
--

CREATE TABLE `perangkat_desa` (
  `id` int(11) NOT NULL,
  `nama_perangkat` varchar(150) NOT NULL,
  `jabatan` varchar(150) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perangkat_desa`
--

INSERT INTO `perangkat_desa` (`id`, `nama_perangkat`, `jabatan`, `foto`, `created_at`) VALUES
(2, 'lamtua naibaho', 'Sekretaris Desa', NULL, '2026-07-14 03:42:05'),
(3, 'Judiman Naibaho', 'Kepala Desa', NULL, '2026-07-14 03:42:05'),
(4, 'Hotmaida Simbolon', 'Keuangan', NULL, '2026-07-28 05:04:52');

-- --------------------------------------------------------

--
-- Table structure for table `pesan_user`
--

CREATE TABLE `pesan_user` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profil_data`
--

CREATE TABLE `profil_data` (
  `id` int(11) NOT NULL,
  `nama_profil` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `isi_halaman` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_data`
--

INSERT INTO `profil_data` (`id`, `nama_profil`, `slug`, `isi_halaman`, `created_at`) VALUES
(1, 'Sejarah Desa', 'sejarah-desa', 'Desa Sijambur berdiri sejak lama dan memiliki sejarah panjang dalam perkembangan masyarakatnya.', '2026-07-14 03:42:05'),
(2, 'Visi & Misi', 'visi-misi', 'Visi: Mewujudkan desa yang mandiri, sejahtera, dan berbudaya.', '2026-07-14 03:42:05');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `ID` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`ID`, `email`, `username`, `alamat`, `password`, `role`) VALUES
(1, 'admin123@gmail.com', 'admin', 'medan', '$2y$10$2rb7EGCJXMrKy8amYKObde5Yn/hP6aI9emULclzMVdgpmCm28FBpu', 'admin'),
(2, 'teguharif5505@gmail.com', 'apalah', 'medan', '0a1d4156cf574caf8439d0ec921c8cf32abc0c228999dc8e0dccaf1c3e86', 'user'),
(3, 'hhahaha@gmail.com', 'apalah1', 'medan', '99fe3971e82387c4f2d1959fb6e5b132ee21f0c8f0e07871fc28bd4881e2', 'user'),
(4, 'hhffahaha@gmail.com', 'guh', 'medan', '8adc754deabcaf8e1f192abf0f06ac70dc0fcf1a2a652df9926f43fd20d5', 'user'),
(5, 'teguharif55055@gmail.com', 'guhu', 'medan', '$2y$10$HavOHHfxzb1xFl30o2EnFOZr2.5rfXWIGPewXMu9rxlKvIQZ281iC', 'user'),
(6, 'jalu@gmail.com', 'padel', 'tualang', '$2y$10$oi3b26OTNN1RHtRR7GNBUuRR8vi7wrrJeG51w2/Rbq6RMdIeaWLW.', 'user'),
(7, 'www.jjj@gmail.com', 'anon7', 'dddd', '0aad7da77d2ed59c396c99a74e49f3a4524dcdbcb5163251b1433d640247aeb4', 'user'),
(8, 'ddd@gmail.com', 'le', 'tembong', '61098a4bf2a5e216533e5f2994d8f290308b310f2efa046548a96302afe412ea', 'user'),
(9, 'joo@gmail.com', 'jojo', 'purbalingga', '$2y$10$YiKaR3N92mUJeuOQ0uQA3ej78b4xls6CoV9aHJxC974feneVcB.Ai', 'user'),
(10, 'panjol@gmail.com', 'panjol', 'sei nelayan', '$2y$10$BqRD8WGSoHFKFNzvrI65DeFFkp3QhUvO//2Z3dA.4Q3zGOgrgjQ0y', 'user'),
(11, 'teguhaja@gmail.com', 'Teguh1', 'Medan', '$2y$10$JedO.8bruIGBqeLX9t.pLuHFr5s8EedpPLECxXmdheD1484PmolBS', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `slideshow`
--

CREATE TABLE `slideshow` (
  `id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slideshow`
--

INSERT INTO `slideshow` (`id`, `file_path`, `created_at`) VALUES
(6, '1784599538_Sekolah.jpeg', '2026-07-21 02:05:38'),
(7, '1785206066_sidihoni.jpg', '2026-07-28 02:34:26');

-- --------------------------------------------------------

--
-- Table structure for table `statistik_penduduk`
--

CREATE TABLE `statistik_penduduk` (
  `id` int(11) NOT NULL,
  `jumlah_penduduk` int(11) NOT NULL DEFAULT 0,
  `jumlah_kk` int(11) NOT NULL DEFAULT 0,
  `laki_laki` int(11) NOT NULL DEFAULT 0,
  `perempuan` int(11) NOT NULL DEFAULT 0,
  `usia_0_14` int(11) NOT NULL DEFAULT 0,
  `usia_15_24` int(11) NOT NULL DEFAULT 0,
  `usia_25_54` int(11) NOT NULL DEFAULT 0,
  `usia_55_64` int(11) NOT NULL DEFAULT 0,
  `usia_65_plus` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `statistik_penduduk`
--

INSERT INTO `statistik_penduduk` (`id`, `jumlah_penduduk`, `jumlah_kk`, `laki_laki`, `perempuan`, `usia_0_14`, `usia_15_24`, `usia_25_54`, `usia_55_64`, `usia_65_plus`, `updated_at`) VALUES
(1, 290, 24, 90, 59, 10, 25, 12, 1, 1, '2026-07-28 02:57:13');

-- --------------------------------------------------------

--
-- Table structure for table `umkm_data`
--

CREATE TABLE `umkm_data` (
  `id` int(11) NOT NULL,
  `nama_usaha` varchar(150) NOT NULL,
  `kategori_usaha` varchar(100) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `umkm_data`
--

INSERT INTO `umkm_data` (`id`, `nama_usaha`, `kategori_usaha`, `gambar`, `deskripsi`, `created_at`) VALUES
(1, 'Usaha Kerajinan ', 'Kuliner', '1784002907_kerajinan1.jpg', 'Usaha yang dilakukan oleh warga setempat untuk memajukan desa dan meningkatkan nilai saing desa', '2026-07-14 04:21:47');

-- --------------------------------------------------------

--
-- Table structure for table `wisata_desa`
--

CREATE TABLE `wisata_desa` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `lokasi` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wisata_desa`
--

INSERT INTO `wisata_desa` (`id`, `nama`, `lokasi`, `deskripsi`, `gambar`, `created_at`) VALUES
(1, 'Sidihoni', 'Sidihoni', 'Desa Sijambur berada dekat dengan wisata geopark sidihoni atau dikenal sebagai danau di atas danau', '1785213104_tes.jpg', '2026-07-28 03:32:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokasi_desa`
--
ALTER TABLE `lokasi_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `perangkat_desa`
--
ALTER TABLE `perangkat_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesan_user`
--
ALTER TABLE `pesan_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profil_data`
--
ALTER TABLE `profil_data`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `slideshow`
--
ALTER TABLE `slideshow`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statistik_penduduk`
--
ALTER TABLE `statistik_penduduk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `umkm_data`
--
ALTER TABLE `umkm_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wisata_desa`
--
ALTER TABLE `wisata_desa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lokasi_desa`
--
ALTER TABLE `lokasi_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `perangkat_desa`
--
ALTER TABLE `perangkat_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pesan_user`
--
ALTER TABLE `pesan_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `profil_data`
--
ALTER TABLE `profil_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `slideshow`
--
ALTER TABLE `slideshow`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `statistik_penduduk`
--
ALTER TABLE `statistik_penduduk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `umkm_data`
--
ALTER TABLE `umkm_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wisata_desa`
--
ALTER TABLE `wisata_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
