-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 26, 2025 at 12:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sanrio_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `karakter`
--

CREATE TABLE `karakter` (
  `id_karakter` int(11) NOT NULL,
  `nama_karakter` varchar(30) NOT NULL,
  `ttl_karakter` date NOT NULL,
  `deskripsi_karakter` text NOT NULL,
  `warnaFav_karakter` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `karakter`
--

INSERT INTO `karakter` (`id_karakter`, `nama_karakter`, `ttl_karakter`, `deskripsi_karakter`, `warnaFav_karakter`) VALUES
(1, 'Hello Kitty', '1974-11-01', 'Kucing betina yang ramah dan ceria, suka membuat kue dan berteman dengan semua orang.', 'Merah'),
(2, 'My Melody', '1975-01-18', 'Kelinci manis dari Hutan Mariland yang selalu memakai tudung merah dan suka memanggang kue.', 'Merah Muda'),
(3, 'Kuromi', '2005-10-31', 'Teman sekaligus rival My Melody yang memiliki kepribadian nakal tapi berhati lembut.', 'Hitam'),
(4, 'Cinnamoroll', '2002-03-06', 'Anjing putih dengan telinga panjang yang bisa terbang, sangat ramah dan suka tidur di pangkuan orang.', 'Biru Muda'),
(5, 'Pompompurin', '1996-04-16', 'Anjing Golden Retriever berwarna kuning krem yang memakai baret coklat dan suka puding karamel.', 'Kuning'),
(6, 'Keroppi', '1988-07-10', 'Katak ceria yang suka petualangan dan tinggal di Donut Pond bersama keluarganya.', 'Hijau'),
(7, 'Badtz-Maru', '1993-04-01', 'Penguin lucu yang sedikit nakal dan suka bertingkah keren, tinggal di Oahu Island.', 'Hitam'),
(8, 'Chococat', '1996-05-10', 'Kucing hitam pintar dengan antena kumis sensitif yang selalu tahu kabar terbaru.', 'Coklat'),
(9, 'Little Twin Stars (Kiki)', '1975-12-24', 'Kiki adalah si kembar laki-laki yang suka menjelajahi bintang dan membantu orang lain.', 'Biru'),
(10, 'Little Twin Stars (Lala)', '1975-12-24', 'Lala adalah si kembar perempuan yang lembut dan suka menggambar serta menulis puisi.', 'Merah Muda');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id_member` int(3) NOT NULL,
  `nama_member` varchar(30) NOT NULL,
  `email_member` varchar(30) NOT NULL,
  `telp_member` varchar(12) NOT NULL,
  `gender_member` varchar(10) NOT NULL,
  `usia_member` varchar(15) NOT NULL,
  `knowFanclub` varchar(30) NOT NULL,
  `pesan_member` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `member_karakter`
--

CREATE TABLE `member_karakter` (
  `id` int(11) NOT NULL,
  `id_member` int(11) DEFAULT NULL,
  `id_karakter` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `karakter`
--
ALTER TABLE `karakter`
  ADD PRIMARY KEY (`id_karakter`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id_member`);

--
-- Indexes for table `member_karakter`
--
ALTER TABLE `member_karakter`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_member` (`id_member`) USING BTREE,
  ADD KEY `fk_karakter` (`id_karakter`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id_member` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `member_karakter`
--
ALTER TABLE `member_karakter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `member_karakter`
--
ALTER TABLE `member_karakter`
  ADD CONSTRAINT `fk_karakter_rel` FOREIGN KEY (`id_karakter`) REFERENCES `karakter` (`id_karakter`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_member` FOREIGN KEY (`id_member`) REFERENCES `members` (`id_member`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `id_karakter` FOREIGN KEY (`id_karakter`) REFERENCES `karakter` (`id_karakter`),
  ADD CONSTRAINT `id_member` FOREIGN KEY (`id_member`) REFERENCES `members` (`id_member`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
