-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Jun 2026 pada 10.49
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
-- Database: `coffeshop`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `kode_barang` varchar(20) DEFAULT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `harga_beli` int(11) DEFAULT 0,
  `harga_jual` int(11) DEFAULT 0,
  `tgl_kadaluarsa` date DEFAULT NULL,
  `foto` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `kode_barang`, `nama_barang`, `kategori`, `satuan`, `stok`, `harga_beli`, `harga_jual`, `tgl_kadaluarsa`, `foto`) VALUES
(1, 'C001', 'Latte', 'coffee', 'Cup', 100, 15000, 22000, NULL, 'americano.jpg'),
(2, 'C002', 'Americano', 'coffee', 'Cup', 100, 18000, 25000, NULL, 'americano.jpg'),
(3, 'C003', 'Butterscooth', 'coffee', 'Cup', 100, 15000, 22000, NULL, 'bts.jpg'),
(4, 'C004', 'Cream', 'coffee', 'Cup', 100, 15000, 22000, NULL, 'caramel.jpg'),
(5, 'NC01', 'Choco Cream', 'noncoffee', 'Cup', 100, 20000, 28000, NULL, 'chococream.jpg'),
(6, 'NC02', 'Choco Latte', 'noncoffee', 'Cup', 100, 18000, 25000, NULL, 'chocolatte.jpg'),
(7, 'NC03', 'Vanila Taro', 'noncoffee', 'Cup', 100, 12000, 18000, NULL, 'vanila.jpg'),
(8, 'NC04', 'Choco Matcha', 'noncoffee', 'Cup', 100, 15000, 22000, NULL, 'matchachoco.jpg'),
(9, 'T001', 'Lemon Tea', 'tea', 'Cup', 100, 10000, 15000, NULL, 'lemontea.jpg'),
(10, 'T002', 'Green Tea', 'tea', 'Cup', 100, 10000, 15000, NULL, 'greentea.jpg'),
(11, 'T003', 'Melati Tea', 'tea', 'Cup', 100, 10000, 15000, NULL, 'melati.jpg'),
(12, 'T004', 'Thai Tea', 'tea', 'Cup', 100, 12000, 18000, NULL, 'thaitea.jpg'),
(13, 'S001', 'Brownie', 'snack', 'Pcs', 50, 20000, 30000, NULL, 'brownie.jpg'),
(14, 'S002', 'Cheese Cake', 'snack', 'Pcs', 50, 20000, 30000, NULL, 'chesee.jpg'),
(15, 'S003', 'Caramel Puding', 'snack', 'Pcs', 50, 12000, 20000, NULL, 'puding.jpg'),
(16, 'S004', 'Blueberry Cheese', 'snack', 'Pcs', 50, 18000, 25000, NULL, 'blueberry.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `no_transaksi` varchar(50) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama_kasir` varchar(100) DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `subtotal` int(11) NOT NULL,
  `diskon` int(11) DEFAULT 0,
  `pajak` int(11) DEFAULT 0,
  `total_bayar` int(11) NOT NULL,
  `bayar` int(11) DEFAULT 0,
  `kembali` int(11) DEFAULT 0,
  `metode_pembayaran` varchar(20) DEFAULT NULL,
  `status_transaksi` enum('Lunas','Pending','Batal') DEFAULT 'Lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('manager','lead','kasir') DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `status`) VALUES
(1, 'Manager CoffeeShop', 'manager', '12345', 'manager', 'aktif'),
(2, 'Lead CoffeeShop', 'lead', '12345', 'lead', 'aktif'),
(3, 'Kasir CoffeeShop', 'kasir', '12345', 'kasir', 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `id_transaksi` (`id_transaksi`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
