-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Des 2025 pada 14.25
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
-- Database: `rental_elektronik`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_customer`
--

CREATE TABLE `data_customer` (
  `nik` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `alamat_domisili` text NOT NULL,
  `nomor_telepon` varchar(20) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan','Lainnya') NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `nama_perusahaan` varchar(150) DEFAULT NULL,
  `no_telepon_perusahaan` varchar(20) DEFAULT NULL,
  `alamat_perusahaan` text DEFAULT NULL,
  `nama_kerabat` varchar(100) DEFAULT NULL,
  `nomor_telepon_kerabat` varchar(20) DEFAULT NULL,
  `hubungan_keluarga` varchar(50) DEFAULT NULL,
  `alamat_kerabat` text DEFAULT NULL,
  `foto_ktp` varchar(255) DEFAULT NULL,
  `foto_diri` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_customer`
--

INSERT INTO `data_customer` (`nik`, `user_id`, `nama_lengkap`, `alamat_domisili`, `nomor_telepon`, `tanggal_lahir`, `jenis_kelamin`, `pekerjaan`, `nama_perusahaan`, `no_telepon_perusahaan`, `alamat_perusahaan`, `nama_kerabat`, `nomor_telepon_kerabat`, `hubungan_keluarga`, `alamat_kerabat`, `foto_ktp`, `foto_diri`, `created_at`, `updated_at`) VALUES
('6408123871998822', 2, 'Arya Mahardika Simanjuntak', 'Jl. Tipalayo, Berbas Pantai', '081255268788', '2005-10-05', 'Laki-laki', 'Influencer', 'Duta Lelaki Paling Tulus Sedunia', '021556789', 'Jl. Ahmad Yani', 'Reyhan', '089978198801', 'Pacar', 'Jl. Beringin, Lengkol', 'assets/img/ktp.jpg', 'assets/img/customer.jpg', '2025-12-14 08:27:50', '2025-12-14 12:07:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `durasi_hari` int(11) NOT NULL,
  `approved_by` int(11) NOT NULL,
  `approved_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `total_harga`, `durasi_hari`, `approved_by`, `approved_at`) VALUES
(1, 1, 250000.00, 3, 1, '2025-12-04 11:14:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `nama_item` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_harian` decimal(10,2) NOT NULL,
  `harga_mingguan` decimal(10,2) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `status` enum('available','rented') DEFAULT 'available',
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `items`
--

INSERT INTO `items` (`id`, `nama_item`, `deskripsi`, `harga_harian`, `harga_mingguan`, `kategori_id`, `status`, `gambar`) VALUES
(1, 'Lenovo IdeaPad Slim 15.6 i3', 'Sewa Laptop Lenovo IdeaPad Slim 15.6 i3 – pilihan hemat namun tetap responsif untuk kuliah, kerja kantoran, proyek harian, meeting online, maupun tugas sekolah.\r\nDilengkapi prosesor Intel Core i3, RAM 8GB, dan SSD 256GB yang membuat multitasking lebih cepat dan tanpa lag.\r\nSpesifikasi Utama:\r\nIntel Core i3 (Generasi Baru)\r\nRAM 8GB\r\nSSD 256GB NVMe\r\nLayar 15.6” Full HD\r\nIntel UHD Graphics\r\nWi-Fi 6 + Bluetooth\r\nWarna Arctic Grey\r\nCocok untuk tugas kuliah, browsing, Microsoft Office, desain ringan, edit ringan, webinar, dan pekerjaan administrasi.\r\n', 80000.00, 350000.00, 1, 'available', 'assets/img/gambar2.jpg'),
(2, 'MacBook Air 13” (2024) M3', 'Sewa Apple MacBook Air 13-inch (2024) M3 – laptop premium ultra-ringan dengan performa super cepat, ideal untuk kerja profesional, kuliah, desain, produktivitas harian, hingga kebutuhan bisnis.\r\nDitenagai chip Apple M3 yang dibuat untuk Apple Intelligence, MacBook ini menawarkan efisiensi tinggi, baterai awet, dan pengalaman kerja yang sangat responsif.\r\n\r\nSpesifikasi Utama:\r\nChip Apple M3 (8-core CPU, 8-core/10-core GPU)\r\nRAM 8GB / 16GB Unified Memory\r\nSSD 256GB / 512GB / 1TB\r\nLayar 13.6-inch Liquid Retina\r\nTouch ID\r\nWi-Fi 6E\r\nBerat sangat ringan ±1.24 kg\r\nKamera FaceTime HD 1080p\r\nCocok untuk desain grafis, editing video ringan–menengah, kerja kantoran, coding, multitasking, dan penggunaan profesional.\r\n', 300000.00, 2000000.00, 1, 'available', 'assets/img/macbook_air.jpg'),
(3, 'Lenovo LOQ i7', 'Sewa Laptop Lenovo LOQ i7 – performa kencang untuk kerja berat, editing, gaming, kuliah, hingga kebutuhan proyek harian.\r\nLaptop ini dibekali prosesor Intel Core i7, RAM besar, dan kartu grafis kelas gaming yang siap menunjang aktivitas tanpa lag.\r\nSpesifikasi Utama:\r\nIntel Core i7 (Generasi Baru)\r\nRAM 16GB\r\nSSD 512GB / 1TB\r\nGPU NVIDIA RTX Series\r\nLayar 15.6” Full HD\r\nCocok untuk desain, video editing, software engineering, rendering, dan gaming.\r\n', 250000.00, 1500000.00, 1, 'available', 'assets/img/lenovoloq.png'),
(4, ' MacBook Pro 2024 M4 Pro', 'Sewa Apple MacBook Pro 2024 dengan chip M4 Pro (14-Core CPU & 20-Core GPU) – pilihan terbaik untuk kebutuhan profesional kelas berat.\r\nLaptop ini dirancang untuk pekerjaan intensif seperti editing 4K/8K, animasi, desain 3D, machine learning, software engineering, hingga workflow kreatif yang membutuhkan stabilitas dan kecepatan ekstrem.\r\n\r\nSpesifikasi Utama:\r\nChip Apple M4 Pro (14-Core CPU, 20-Core GPU)\r\nRAM 18GB / 36GB Unified Memory\r\nSSD 512GB / 1TB / 2TB\r\nLayar 14\" Liquid Retina XDR (120Hz ProMotion)\r\nKamera FaceTime 1080p\r\n3× Thunderbolt 4, HDMI, SDXC card slot\r\nWi-Fi 6E + Bluetooth 5.3\r\nBaterai sangat awet untuk kerja profesional\r\nCocok untuk editing video profesional, rendering, animasi 3D, AI/ML training, coding proyek besar, musik produksi, dan pekerjaan konten berat lainnya.', 450000.00, 3000000.00, 1, 'available', 'assets/img/gambar3.jpg'),
(5, 'IPhone 13 Pro', 'Sewa iPhone 13 Pro – smartphone flagship dengan performa kencang, kamera profesional, dan kualitas layar yang sangat tajam.\r\nDibekali chip A15 Bionic, triple camera Pro, dan layar ProMotion 120Hz, cocok untuk kebutuhan konten, pekerjaan, event, hingga penggunaan harian premium.\r\n\r\nSpesifikasi Utama:\r\nChip Apple A15 Bionic\r\nLayar 6.1-inch Super Retina XDR (120Hz ProMotion)\r\nRAM 6GB\r\nStorage 128GB / 256GB / 512GB / 1TB\r\nTriple Camera Pro 12MP: Wide, Ultrawide, Telephoto\r\nKamera Depan 12MP TrueDepth\r\nBaterai tahan seharian\r\n5G + Wi-Fi 6\r\nFace ID\r\nCocok untuk foto dan video profesional, konten TikTok/Reels, vlog, live event, bisnis online, pekerjaan, hingga penggunaan pribadi.\r\n', 250000.00, 1700000.00, 3, 'available', 'assets/img/gambar4.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(11, 'Aksesoris Komputer'),
(12, 'Audio & Multimedia'),
(7, 'Display'),
(4, 'Drone & Aerial'),
(10, 'Gaming & Entertainment'),
(2, 'Kamera'),
(6, 'Kamera & Fotografi'),
(1, 'Laptop & PC'),
(8, 'Lighting & Studio'),
(5, 'Printer'),
(3, 'Smartphone & Tablet'),
(9, 'Streaming');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `denda` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','paid') DEFAULT 'pending',
  `tanggal_pembayaran` date DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `transaksi_id`, `jumlah`, `denda`, `status`, `tanggal_pembayaran`, `metode_pembayaran`) VALUES
(1, 1, 250000.00, 0.00, 'paid', '2025-12-07', 'cash');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `user_id`, `item_id`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`) VALUES
(1, 2, 3, '2025-12-04', '2025-12-07', 'completed', '2025-12-14 11:11:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(1, 'admin', 'admin123', 'admin@example.com', 'admin', '2025-12-13 15:23:49'),
(2, 'customer1', 'customer123', 'customer1@example.com', 'customer', '2025-12-13 15:23:49'),
(3, 'admin123', 'admin123', 'admin@admin.com', 'admin', '2025-12-13 15:56:32');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `data_customer`
--
ALTER TABLE `data_customer`
  ADD PRIMARY KEY (`nik`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indeks untuk tabel `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`item_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `data_customer`
--
ALTER TABLE `data_customer`
  ADD CONSTRAINT `fk_user_customer` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
