-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Des 2024 pada 02.08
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
-- Database: `db_smartcafe`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_daftar_menu`
--

CREATE TABLE `tb_daftar_menu` (
  `id` int(11) NOT NULL,
  `nama_menu` varchar(255) NOT NULL,
  `gambar_menu` varchar(255) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `harga` decimal(10,2) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_daftar_menu`
--

INSERT INTO `tb_daftar_menu` (`id`, `nama_menu`, `gambar_menu`, `stock`, `harga`, `create_at`, `update_at`) VALUES
(10, 'kentang goreng', '1341393-resep-camilan-ala-kafe.jpg', 100, 30000.00, '2024-12-06 01:04:32', '2024-12-06 01:04:32'),
(11, 'es serut manis', 'unnamed.jpg', 100, 70000.00, '2024-12-06 01:05:00', '2024-12-06 01:05:00'),
(12, 'pisang goreng', 'pisang-goreng.jpg', 100, 20000.00, '2024-12-06 01:05:31', '2024-12-06 01:05:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_order`
--

CREATE TABLE `tb_order` (
  `id_order` int(11) NOT NULL,
  `kode_order` varchar(50) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_meja` varchar(20) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `waktu_order` datetime DEFAULT current_timestamp(),
  `status_order` enum('pending','selesai') DEFAULT 'pending',
  `metode_pembayaran` enum('ATM','Bayar di tempat') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_order`
--

INSERT INTO `tb_order` (`id_order`, `kode_order`, `nama_pelanggan`, `no_meja`, `total_harga`, `waktu_order`, `status_order`, `metode_pembayaran`) VALUES
(15, 'ORD-6751C191D5FED', 'aji', '1', 50000.00, '2024-12-05 22:06:57', 'pending', 'ATM'),
(17, 'ORD-6751C1DB35DBA', 'aji', '2', 50000.00, '2024-12-05 22:08:11', 'pending', 'ATM'),
(18, 'ORD-675248075F8BF', 'aji', '2', 25000.00, '2024-12-06 07:40:39', 'pending', 'ATM');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_order_detail`
--

CREATE TABLE `tb_order_detail` (
  `id_detail` int(11) NOT NULL,
  `id_order` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `sub_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `level` int(1) NOT NULL,
  `no` varchar(15) NOT NULL,
  `alamat` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id`, `nama`, `username`, `password`, `level`, `no`, `alamat`) VALUES
(1, 'owner', 'admin@admin.com', '$2y$10$GjwTGuWek1jZYJDROj1TsuaUBizwRej6YUMIkouFVZy9cOd1edWp2', 1, '000000000', NULL),
(2, 'abc2', 'abc2@abc.com', '$2y$10$cGoYBDakXlzhAcEu8CtT4u0SZv0gX32TkvXTPFQDGaxysnBQmv/OK', 2, '000000000', NULL),
(3, 'abc3', 'abc3@abc.com', '$2y$10$c05edkR//0VQdqUvcS7BXOg0H8Ki7qxPdJlDqDOCW3V9LMhJsufzG', 3, '000000000', NULL),
(4, 'abc4', 'abc4@abc.com', '$2y$10$hszJXx9JebhQo/Es1YCVzuj4TzEUlZtwujR4/dSJkhA2ftOO5.zVq', 4, '000000000', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_daftar_menu`
--
ALTER TABLE `tb_daftar_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_order`
--
ALTER TABLE `tb_order`
  ADD PRIMARY KEY (`id_order`);

--
-- Indeks untuk tabel `tb_order_detail`
--
ALTER TABLE `tb_order_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_order` (`id_order`),
  ADD KEY `tb_order_detail_ibfk_2` (`id_menu`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_daftar_menu`
--
ALTER TABLE `tb_daftar_menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tb_order`
--
ALTER TABLE `tb_order`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `tb_order_detail`
--
ALTER TABLE `tb_order_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tb_order_detail`
--
ALTER TABLE `tb_order_detail`
  ADD CONSTRAINT `tb_order_detail_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `tb_order` (`id_order`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_order_detail_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `tb_daftar_menu` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
