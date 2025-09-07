-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Sep 2025 pada 01.09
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
-- Database: `syfix_photography`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `id` varchar(20) NOT NULL,
  `nama_klien` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `paket` varchar(100) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `tempat` varchar(150) DEFAULT NULL,
  `dp` decimal(12,2) DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `status` enum('pending','lunas') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`id`, `nama_klien`, `tanggal`, `jam_mulai`, `jam_selesai`, `paket`, `nomor_hp`, `tempat`, `dp`, `total`, `status`, `created_at`) VALUES
('B1725735841', 'Laini Nazila', '2025-09-30', '13:00:00', NULL, 'Family', '081338047753', NULL, 100000.00, 350000.00, 'pending', '2025-09-07 22:00:18'),
('B1725735842', 'Marlinda', '2025-09-30', '14:00:00', NULL, 'Family', 'Syfix', NULL, 150000.00, 350000.00, 'pending', '2025-09-07 22:00:18'),
('B1725735843', 'Aldi Yusri Jamal', '2025-09-30', NULL, NULL, 'Personal', '', '', 0.00, 250000.00, 'pending', '2025-09-07 22:00:18'),
('B1725735844', 'Maulidia Rahmah', '2025-09-29', '06:30:00', '16:00:00', 'Family', '082384620507', 'UIN dan museum aceh', 200000.00, 500000.00, 'pending', '2025-09-07 22:00:18'),
('B1725735845', 'Irna Dewi', '2025-09-28', '14:00:00', NULL, 'Family', '082268257779', 'Meuligoe', 0.00, 350000.00, 'pending', '2025-09-07 22:00:18'),
('B1725735846', 'Fajrol', '2025-09-27', '08:00:00', NULL, NULL, NULL, 'Meuligoe', 0.00, 0.00, 'pending', '2025-09-07 22:00:18'),
('B1725735847', 'Fajrol', '2025-09-26', NULL, NULL, 'Yudisium Group ( 4 Orang )', NULL, 'Std USK', 0.00, 0.00, 'pending', '2025-09-07 22:00:18'),
('B1725735848', 'Klien Yudisium', '2025-09-16', NULL, NULL, 'Yudisium Group', NULL, NULL, 0.00, 0.00, 'pending', '2025-09-07 22:00:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` varchar(20) NOT NULL,
  `deskripsi` varchar(200) NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `tipe` enum('pemasukan','pengeluaran') NOT NULL,
  `tanggal` date NOT NULL,
  `booking_id` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `deskripsi`, `jumlah`, `tipe`, `tanggal`, `booking_id`, `created_at`) VALUES
('T_68be0ef3e2699', 'Sewa Lensa', 100000.00, 'pengeluaran', '2025-09-30', NULL, '2025-09-07 23:02:11'),
('T1725735841', 'DP Booking - Laini Nazila', 100000.00, 'pemasukan', '2025-09-30', 'B1725735841', '2025-09-07 22:00:18'),
('T1725735842', 'DP Booking - Marlinda', 150000.00, 'pemasukan', '2025-09-30', 'B1725735842', '2025-09-07 22:00:18'),
('T1725735844', 'DP Booking - Maulidia Rahmah', 200000.00, 'pemasukan', '2025-09-29', 'B1725735844', '2025-09-07 22:00:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'syfix', '$2y$10$Pk20HuGV1hYwocg5mf.3C.4YcL5Mea5Wdz0fcrwbwAvbz8rt9zIk2', 'admin', '2025-09-07 21:59:27');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
