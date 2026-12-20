-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Waktu pembuatan: 20 Des 2026 pada 07.09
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
-- Database: `db_portofolio_chelsea`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Desain & Media'),
(2, 'Data & Administrasi'),
(3, 'Web Development');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan_kontak`
--

CREATE TABLE `pesan_kontak` (
  `id_pesan` int(11) NOT NULL,
  `nama_pengirim` varchar(120) NOT NULL,
  `email_pengirim` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesan_kontak`
--

INSERT INTO `pesan_kontak` (`id_pesan`, `nama_pengirim`, `email_pengirim`, `pesan`, `tanggal_kirim`) VALUES
(1, 'Chelsea Kesya', 'chelseakesya304@gmail.com', 'Subjek: Mengerajakan Website Lomba Prototipe\n\nPesan: Halo, Chelsea. Saya tertarik mengajak kamu tuk berkolaborasi bersama saya dalam membangun prototipe Website DPMPTSP.', '2026-12-11 03:27:29'),
(2, 'Louisa', 'LouisaAnastasya@gmail.com', 'Subjek: Main Tiktok\n\nPesan: NSJNISNWDWIEINDNIWNNSIDIWINSI', '2026-12-11 05:56:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `prestasi`
--

CREATE TABLE `prestasi` (
  `id_prestasi` int(11) NOT NULL,
  `judul_prestasi` varchar(150) NOT NULL,
  `penyelenggara` varchar(150) NOT NULL,
  `tahun` varchar(20) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) DEFAULT 'img-ach/profile.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `prestasi`
--

INSERT INTO `prestasi` (`id_prestasi`, `judul_prestasi`, `penyelenggara`, `tahun`, `deskripsi`, `gambar`) VALUES
(1, 'KEMPO', 'Perkemi Kota Jayapura', '2023', 'Juara 1,2 & 3 dalam pertandingan Randori Putri kelas 55-50kg', 'img-ach/Kempo/kempo23_1.jpg,img-ach/Kempo/kempo23_2.jpg,img-ach/Kempo/kempo-medali.jpg'),
(2, 'Staf Magang (Prokopim) ', 'Sekretariat Daerah (Setda) Kota Jayapura', '2024-2025', 'Saya pernah magang dalam bidang Protokol dan Komunikasi Pimpinan, ini memberikan saya banyak penngalaman dalam dunia kerja di instansi pemerintahan.', 'img-ach/Magang/magang1.jpg,img-ach/Magang/magang2.jpg'),
(4, 'RAINAS', 'KWARTIR NASIONAL', '2023', 'Mengikuti Kegiatan RAIMUNA NASIONAL 2023', 'img-ach/Pramuka/rainas1.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `skill_project`
--

CREATE TABLE `skill_project` (
  `id_skill` int(11) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `ikon` varchar(20) NOT NULL DEFAULT '?',
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `skill_project`
--

INSERT INTO `skill_project` (`id_skill`, `id_kategori`, `judul`, `ikon`, `deskripsi`, `gambar`) VALUES
(1, 1, 'Canva', '💻', 'Mendesain Spanduk/Baliho Kegiatan/Acara, Membuat CV profesional, Mendesain postingan Feeds Instagram', 'img-skill/Chelsea_CV.jpg'),
(2, 1, 'Editing Short Video', '💻', 'Menggunakan Capcut untuk mengedit Vlof/ Short Movie', 'img-skill/capcut.png'),
(3, 1, 'FIGMA', '💻', 'Saya dapat menggunakan Figma untuk membuat sebuah prototipe Website', 'img-skill/figma_desain.png');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indeks untuk tabel `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id_prestasi`);

--
-- Indeks untuk tabel `skill_project`
--
ALTER TABLE `skill_project`
  ADD PRIMARY KEY (`id_skill`),
  ADD KEY `idx_id_kategori` (`id_kategori`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id_prestasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `skill_project`
--
ALTER TABLE `skill_project`
  MODIFY `id_skill` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `skill_project`
--
ALTER TABLE `skill_project`
  ADD CONSTRAINT `fk_skill_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
