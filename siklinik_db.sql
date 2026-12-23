-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Okt 2026 pada 00.16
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
-- Database: `siklinik_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `antrean`
--

CREATE TABLE `antrean` (
  `id_antrean` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `id_dokter` int(11) NOT NULL,
  `tanggal_antrean` date NOT NULL,
  `nomor_antrean` int(11) NOT NULL,
  `jam_daftar` time NOT NULL,
  `status` enum('Menunggu','Dilayani','Selesai','Batal') DEFAULT 'Menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `antrean`
--

INSERT INTO `antrean` (`id_antrean`, `id_pasien`, `id_dokter`, `tanggal_antrean`, `nomor_antrean`, `jam_daftar`, `status`, `created_at`) VALUES
(1, 1, 1, '2026-10-28', 1, '08:30:00', 'Menunggu', '2026-10-28 03:48:08'),
(2, 2, 1, '2026-10-28', 2, '08:45:00', 'Menunggu', '2026-10-28 03:48:08'),
(3, 1, 1, '2026-11-01', 1, '00:00:00', 'Menunggu', '2026-10-28 04:24:03'),
(4, 1, 1, '2026-11-15', 1, '00:00:00', 'Menunggu', '2026-10-28 04:35:06'),
(5, 1, 1, '2027-06-15', 1, '00:00:00', 'Menunggu', '2026-10-28 04:36:52'),
(6, 1, 1, '2026-10-28', 3, '00:00:00', 'Menunggu', '2026-10-28 04:43:38'),
(7, 1, 1, '2026-10-28', 4, '00:00:00', 'Menunggu', '2026-10-28 04:44:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int(11) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialisasi` varchar(50) NOT NULL,
  `nomor_hp` varchar(15) NOT NULL,
  `jadwal` varchar(100) NOT NULL,
  `kuota_harian` int(11) NOT NULL DEFAULT 15,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama_dokter`, `spesialisasi`, `nomor_hp`, `jadwal`, `kuota_harian`, `created_at`) VALUES
(1, 'dr. Andi Pratama, Sp.PD', 'Penyakit Dalam', '081234567890', 'Senin - Jumat (08:00 - 12:00)', 15, '2026-10-28 03:47:46'),
(2, 'dr. Siti Aminah, Sp.A', 'Anak', '082198765432', 'Senin - Sabtu (13:00 - 16:00)', 10, '2026-10-28 03:47:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` int(11) NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `nomor_hp` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `nama_pasien`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `nomor_hp`, `email`, `created_at`) VALUES
(1, 'Budi Santoso', '1995-05-15', 'L', 'Jl. Pemuda No. 12, Semarang', '085712345678', 'budi@gmail.com', '2026-10-28 03:47:57'),
(2, 'Siti Rahma', '2000-08-20', 'P', 'Jl. Gajah Mada No. 45, Semarang', '085887654321', 'siti@gmail.com', '2026-10-28 03:47:57');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `antrean`
--
ALTER TABLE `antrean`
  ADD PRIMARY KEY (`id_antrean`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_dokter` (`id_dokter`);

--
-- Indeks untuk tabel `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indeks untuk tabel `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `antrean`
--
ALTER TABLE `antrean`
  MODIFY `id_antrean` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id_pasien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `antrean`
--
ALTER TABLE `antrean`
  ADD CONSTRAINT `antrean_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE,
  ADD CONSTRAINT `antrean_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
