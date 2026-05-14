-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Jul 2025 pada 20.39
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_tokokesehatan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `carts`
--

CREATE TABLE `carts` (
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `carts`
--

INSERT INTO `carts` (`user_id`, `product_id`, `quantity`) VALUES
(13, 1, 1),
(13, 2, 3),
(13, 3, 1),
(13, 5, 1),
(13, 8, 1),
(13, 10, 1),
(14, 2, 1),
(14, 4, 1),
(16, 4, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Alat Medis Diagnostik'),
(2, 'Alat Terapi & Rehabilitasi'),
(3, 'Alat Pelindung Diri (APD)'),
(4, 'Alat Laboratorium Sederhana'),
(5, 'Peralatan Rumah Sakit / Klinik'),
(6, 'Perawatan Luka & P3K'),
(7, 'Alat Kesehatan Ibu & Anak'),
(8, 'Alat Sterilisasi & Disinfeksi'),
(9, 'Suplemen & Produk Kesehatan'),
(10, 'Alat Kesehatan Umum');

-- --------------------------------------------------------

--
-- Struktur dari tabel `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `feedback`
--

INSERT INTO `feedback` (`id`, `user_id`, `message`, `rating`, `created_at`, `order_id`) VALUES
(7, 13, 'good', 4, '2025-06-27 13:26:19', NULL),
(8, 15, 'Produk sangat berguna', 5, '2025-07-03 08:37:36', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `guest_book`
--

CREATE TABLE `guest_book` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `guest_book`
--

INSERT INTO `guest_book` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Yuliani Purwitasari', '22082010168@student.upnjatim.ac.id', 'I love the website', '2025-06-27 14:14:37'),
(2, 'Michael Fransiscus', 'michaelf@gmail.com', 'I hope this website will continue to be better', '2025-06-29 06:17:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `monthly_reports`
--

CREATE TABLE `monthly_reports` (
  `id` int(11) NOT NULL,
  `month` year(4) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `total_orders` int(11) DEFAULT NULL,
  `total_income` decimal(15,2) DEFAULT NULL,
  `report_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','cancelled','shipped','completed') DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `pdf_invoice` varchar(255) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `billing_type` enum('prepaid','postpaid') DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `status`, `total_amount`, `pdf_invoice`, `bank_name`, `billing_type`, `deleted_at`) VALUES
(1, 13, '2025-06-25 13:02:51', 'pending', 750000.00, '', 'BANK DEFAULT', '', '2025-06-26 13:40:15'),
(3, 13, '2025-06-25 13:31:15', 'pending', 555000.00, NULL, 'BCA', 'prepaid', '2025-06-26 13:40:11'),
(4, 13, '2025-06-26 01:03:18', 'cancelled', 532800.00, NULL, 'BCA', 'prepaid', '2025-06-27 01:23:45'),
(5, 13, '2025-06-26 07:01:28', 'pending', 0.00, '277500', NULL, '', '2025-06-27 01:23:33'),
(6, 13, '2025-06-26 07:01:40', 'pending', 0.00, '277500', NULL, '', '2025-06-27 01:23:30'),
(7, 13, '2025-06-26 07:02:17', 'pending', 0.00, '277500', NULL, '', '2025-06-27 01:23:27'),
(8, 13, '2025-06-26 07:23:36', 'pending', 0.00, 'invoice_8.pdf', NULL, '', '2025-06-27 01:23:23'),
(9, 13, '2025-06-26 10:32:15', 'pending', 277500.00, NULL, 'Mandiri', 'prepaid', '2025-06-27 01:23:39'),
(10, 13, '2025-06-26 10:32:24', 'completed', 277500.00, 'invoice_10.pdf', 'Mandiri', 'prepaid', NULL),
(11, 13, '2025-06-26 12:28:36', 'shipped', 277500.00, 'invoice_11.pdf', 'Mandiri', 'prepaid', NULL),
(12, 13, '2025-06-27 02:40:26', 'pending', 277500.00, 'invoice_12.pdf', 'BCA', 'prepaid', NULL),
(13, 13, '2025-06-27 10:00:48', 'completed', 687090.00, 'invoice_13.pdf', 'BNI', 'prepaid', NULL),
(14, 14, '2025-06-30 05:18:52', 'completed', 532800.00, 'invoice_14.pdf', 'Mandiri', 'postpaid', NULL),
(15, 13, '2025-07-02 06:48:26', 'completed', 713730.00, 'invoice_15.pdf', 'BCA', 'postpaid', NULL),
(16, 13, '2025-07-02 07:00:19', 'completed', 432900.00, 'invoice_16.pdf', 'BNI', 'prepaid', NULL),
(17, 13, '2025-07-02 07:28:12', 'approved', 960150.00, 'invoice_17.pdf', 'BNI', 'postpaid', NULL),
(18, 15, '2025-07-03 02:24:35', 'completed', 124320.00, 'invoice_18.pdf', 'Mandiri', 'postpaid', NULL),
(19, 15, '2025-07-03 02:26:49', 'pending', 1110000.00, 'invoice_19.pdf', 'BCA', 'prepaid', NULL),
(20, 15, '2025-07-03 13:30:50', 'pending', 109890.00, NULL, 'BCA', 'prepaid', '2025-07-04 01:37:50'),
(21, 15, '2025-07-03 13:31:41', 'pending', 109890.00, NULL, 'BCA', 'prepaid', '2025-07-04 01:37:48'),
(22, 15, '2025-07-03 13:35:33', 'approved', 49950.00, 'invoice_22.pdf', 'BCA', 'prepaid', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `subtotal`) VALUES
(2, 3, 2, 2, 500000.00),
(3, 4, 2, 1, 250000.00),
(4, 4, 4, 1, 230000.00),
(5, 5, 2, 1, 250000.00),
(6, 6, 2, 1, 250000.00),
(7, 7, 2, 1, 250000.00),
(8, 8, 2, 1, 250000.00),
(9, 9, 2, 1, 250000.00),
(10, 10, 2, 1, 250000.00),
(11, 11, 2, 1, 250000.00),
(12, 12, 2, 1, 250000.00),
(13, 13, 1, 1, 119000.00),
(14, 13, 2, 2, 500000.00),
(15, 14, 2, 1, 250000.00),
(16, 14, 4, 1, 230000.00),
(17, 15, 1, 2, 238000.00),
(18, 15, 2, 1, 250000.00),
(19, 15, 10, 2, 112000.00),
(20, 15, 5, 1, 43000.00),
(21, 16, 8, 1, 390000.00),
(22, 17, 3, 1, 475000.00),
(23, 17, 8, 1, 390000.00),
(24, 18, 10, 2, 112000.00),
(25, 19, 22, 1, 1000000.00),
(26, 20, 38, 1, 99000.00),
(27, 21, 38, 1, 99000.00),
(28, 22, 12, 1, 45000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `category_id`, `description`, `price`, `stock`, `image`, `created_at`, `deleted_at`) VALUES
(1, 'Termometer', 1, 'Alat untuk mengukur suhu tubuh secara akurat, tersedia dalam varian digital dan inframerah.', 119000.00, 10, 'prod_685aae228dcc21.48150149.jpeg', '2025-06-24 13:54:42', NULL),
(2, 'Tensi Meter Digital', 1, 'Digunakan untuk memeriksa tekanan darah. Cocok untuk pemantauan rutin di rumah atau klinik.\r\n\r\n', 250000.00, 8, 'prod_685ab162972eb1.52270013.jpeg', '2025-06-24 14:08:34', NULL),
(3, 'Stetoskop', 1, 'Alat bantu dengar suara jantung, paru-paru, dan organ lainnya. Cocok untuk dokter dan tenaga medis.', 475000.00, 5, 'prod_685ab1ca41f955.74644167.jpeg', '2025-06-24 14:10:18', NULL),
(4, 'Glukometer', 1, 'Alat portabel untuk mengukur kadar gula darah secara cepat dan akurat.', 230000.00, 9, 'prod_685ab22d400957.52173337.jpeg', '2025-06-24 14:11:57', NULL),
(5, 'Pulse oximeter', 1, 'Alat kecil untuk mengukur kadar oksigen (SpO2) dalam darah dan detak jantung.', 43000.00, 20, 'prod_685ace64f172e2.09035753.jpeg', '2025-06-24 16:12:20', NULL),
(6, 'Kursi roda', 2, 'Alat bantu mobilitas bagi pasien atau lansia, tersedia dalam berbagai tipe manual dan elektrik.', 1750000.00, 7, 'prod_685ad3d0ecb690.78705956.jpeg', '2025-06-24 16:35:28', NULL),
(7, 'Walker', 2, 'Membantu pengguna dengan gangguan mobilitas untuk berjalan lebih stabil dan aman.', 280000.00, 3, 'prod_685ad425b4a806.64761381.jpeg', '2025-06-24 16:36:53', NULL),
(8, 'Alat bantu dengar', 2, 'Membantu penderita gangguan pendengaran untuk menangkap suara lebih jelas.', 390000.00, 5, 'prod_685ad4f431ec82.51489986.jpg', '2025-06-24 16:40:20', NULL),
(9, 'TENS (Stimulasi Otot)', 2, 'Alat terapi elektrik untuk meredakan nyeri otot dan stimulasi saraf.', 1080000.00, 3, 'prod_685ad54fa0fb17.88822120.jpeg', '2025-06-24 16:41:51', NULL),
(10, 'Heating pad', 2, 'Bantal pemanas elektrik untuk terapi panas guna meredakan nyeri dan ketegangan otot.', 56000.00, 20, 'prod_685ad5a8498e94.03654208.jpeg', '2025-06-24 16:43:20', NULL),
(11, 'Masker medis / N95', 3, 'Pelindung pernapasan dari partikel, virus, dan bakteri. Cocok untuk keperluan medis.', 30000.00, 50, 'prod_685b645fe371e0.59489937.jpeg', '2025-06-25 02:52:15', NULL),
(12, 'Sarung tangan medis', 3, 'Menjaga kebersihan dan mencegah kontaminasi silang saat menangani pasien atau bahan medis.\r\n', 45000.00, 60, 'prod_685b64c0b068f6.92422873.jpeg', '2025-06-25 02:53:52', NULL),
(13, 'Face shield', 3, 'Pelindung wajah penuh untuk perlindungan tambahan dari droplet dan cipratan cairan.', 22000.00, 100, 'Discover the Face Shield with Glasses.jpeg', '2025-06-25 02:56:04', NULL),
(14, 'Hazmat suit', 3, 'Pakaian pelindung tubuh penuh untuk lingkungan berisiko tinggi seperti laboratorium atau pandemi.', 24000.00, 100, 'prod_685b65c944d746.57258617.jpeg', '2025-06-25 02:58:17', NULL),
(15, 'Kacamata pelindung', 3, 'Melindungi mata dari cipratan bahan kimia atau partikel infeksius.\r\n', 40000.00, 25, 'prod_685b660ccb7297.88184113.jpeg', '2025-06-25 02:59:24', NULL),
(16, 'Rapid test kit', 4, 'Alat diagnostik cepat untuk mendeteksi infeksi tertentu seperti COVID-19 atau HIV.', 59000.00, 10, 'prod_685b6694d666c8.71305654.jpeg', '2025-06-25 03:01:40', NULL),
(17, 'Alat tes urin', 4, 'Digunakan untuk mendiagnosis berbagai kondisi melalui sampel urin secara praktis.\r\n', 75000.00, 99, 'prod_685b670dbb9f49.20906108.jpeg', '2025-06-25 03:03:41', NULL),
(18, 'Mikroskop', 4, 'Alat untuk melihat mikroorganisme atau struktur kecil yang tidak terlihat oleh mata telanjang.', 1500000.00, 3, 'prod_685b67526b0091.82199833.jpeg', '2025-06-25 03:04:50', NULL),
(19, 'Tabung reaksi', 4, 'Peralatan standar laboratorium untuk eksperimen dan analisis kimia atau biologi.', 15000.00, 22, 'prod_685b679b3c3645.25761082.jpeg', '2025-06-25 03:06:03', NULL),
(20, 'Pipet', 4, 'Peralatan standar laboratorium untuk eksperimen dan analisis kimia atau biologi.', 2000.00, 91, 'prod_685b67d6bb4e72.40622027.jpeg', '2025-06-25 03:07:02', NULL),
(21, 'Infus set', 5, 'Perangkat medis untuk memberikan cairan, obat, atau nutrisi ke dalam tubuh pasien secara intravena.', 45000.00, 10, 'prod_6860e3891fd3d9.87430849.jpeg', '2025-06-29 06:56:09', NULL),
(22, 'Tempat tidur pasien', 5, 'Tempat tidur khusus untuk perawatan pasien dengan fitur pengaturan posisi.', 1000000.00, 5, 'prod_6860e3b4b004d2.06843695.jpeg', '2025-06-29 06:56:52', NULL),
(23, 'Nebulizer', 5, 'Alat untuk mengubah obat cair menjadi uap agar dapat dihirup pasien dengan gangguan pernapasan.', 350000.00, 8, 'prod_6860e3db626ae6.56627176.jpeg', '2025-06-29 06:57:31', NULL),
(24, 'Suction pump', 5, 'Alat penyedot cairan tubuh seperti lendir atau darah dari saluran pernapasan atau luka.\r\n', 1500000.00, 10, 'prod_6860e40ace7b20.02018746.jpeg', '2025-06-29 06:58:18', NULL),
(25, 'Plester dan perban', 6, 'Digunakan untuk menutup dan melindungi luka dari infeksi.', 20000.00, 100, 'prod_6860e4244e3449.25451079.jpeg', '2025-06-29 06:58:44', NULL),
(26, 'Alcohol swab', 6, 'Tisu basah dengan alkohol untuk membersihkan area kulit sebelum injeksi atau perawatan luka.', 13000.00, 100, 'prod_6860e44b0e4000.03743350.jpeg', '2025-06-29 06:59:23', NULL),
(27, 'Kasa steril', 6, 'Kasa bebas kuman untuk penanganan luka terbuka atau operasi.', 18000.00, 80, 'prod_6860e4713bd463.65909914.jpeg', '2025-06-29 07:00:01', NULL),
(28, 'Salep antiseptik', 6, 'Krim untuk mencegah infeksi dan mempercepat penyembuhan luka ringan.', 27000.00, 65, 'prod_6860e495c389a4.59967086.jpeg', '2025-06-29 07:00:37', NULL),
(29, 'Breast pump (pompa ASI)', 7, 'Alat untuk memompa air susu ibu secara manual atau elektrik.', 80000.00, 10, 'prod_6860e4d78e8af8.87408159.jpeg', '2025-06-29 07:01:43', NULL),
(30, 'Termometer bayi', 7, 'Termometer khusus bayi dengan pengukuran aman dan cepat, seperti model digital atau inframerah.', 56000.00, 15, 'prod_6860e51cc67422.00103168.jpeg', '2025-06-29 07:02:52', NULL),
(31, 'Timbangan bayi', 7, 'Alat untuk memantau pertumbuhan berat badan bayi secara berkala.', 309000.00, 6, 'prod_6860e54a436591.07985749.jpeg', '2025-06-29 07:03:38', NULL),
(32, 'UV Sterilizer', 8, 'Alat yang menggunakan sinar ultraviolet untuk membunuh bakteri, virus, dan mikroorganisme lainnya pada permukaan alat medis maupun barang pribadi.\r\n', 499000.00, 3, 'prod_6860e5de0b13b0.45042568.jpeg', '2025-06-29 07:06:06', NULL),
(33, 'Autoclave', 8, 'Perangkat sterilisasi menggunakan tekanan uap panas tinggi, efektif untuk mensterilkan alat-alat medis dari mikroorganisme dan spora.', 22000000.00, 5, 'prod_6860e605cc4c30.87392708.jpeg', '2025-06-29 07:06:45', NULL),
(34, 'Disinfektan Medis', 8, 'Cairan kimia yang diformulasikan khusus untuk membunuh patogen pada permukaan medis, peralatan, dan lingkungan rumah sakit.', 90000.00, 10, 'prod_6860e62955c514.44063082.jpeg', '2025-06-29 07:07:21', NULL),
(35, 'Multivitamin', 9, 'Suplemen yang mengandung berbagai jenis vitamin dan mineral untuk membantu memenuhi kebutuhan nutrisi harian tubuh.', 45000.00, 25, 'prod_6860e6463097e7.94460967.jpeg', '2025-06-29 07:07:50', NULL),
(36, ' Susu Kesehatan', 9, 'Minuman bernutrisi tinggi yang diformulasikan untuk mendukung daya tahan tubuh, kesehatan tulang, dan sistem pencernaan.\r\n', 60000.00, 9, 'prod_6860e6921ba425.78885238.jpeg', '2025-06-29 07:09:06', NULL),
(37, 'Suplemen Herbal', 9, 'Produk kesehatan berbahan dasar tanaman herbal yang digunakan untuk meningkatkan stamina, kekebalan tubuh, atau pengobatan alternatif.', 82000.00, 24, 'prod_6860e6b6eb0c15.11611091.jpeg', '2025-06-29 07:09:42', NULL),
(38, 'Timbangan Digital', 10, 'Alat pengukur berat badan dengan tampilan digital, sering dilengkapi fitur tambahan seperti pengukur BMI atau analisa komposisi tubuh.', 99000.00, 6, 'prod_6860e6cf38bb25.91215107.jpeg', '2025-06-29 07:10:07', NULL),
(39, 'Alat Terapi Inframerah', 10, 'Perangkat terapi yang memancarkan sinar inframerah untuk meredakan nyeri otot dan sendi, serta mempercepat pemulihan otot.', 650000.00, 2, 'prod_6860e6f1a345b2.00103300.jpeg', '2025-06-29 07:10:41', NULL),
(40, 'Alat Pijat Elektronik', 10, 'Alat bantu relaksasi otot dengan teknologi getar, tekanan, atau panas untuk meredakan ketegangan dan memperlancar peredaran darah.', 44999.00, 9, 'prod_6860e710b0de42.34121095.jpeg', '2025-06-29 07:11:12', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `products_vendor`
--

CREATE TABLE `products_vendor` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products_vendor`
--

INSERT INTO `products_vendor` (`id`, `vendor_id`, `name`, `description`, `price`, `stock`, `image`, `created_at`) VALUES
(6, 13, 'Termometer', 'sss', 112000.00, 23, 'uploads/68664097b2d69.jpeg', '2025-07-03 08:34:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `paypal_id` varchar(100) NOT NULL,
  `role` enum('customer','vendor','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  `vendor_requested` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `date_of_birth`, `gender`, `address`, `city`, `contact_no`, `paypal_id`, `role`, `created_at`, `deleted_at`, `vendor_requested`) VALUES
(1, 'fitrianiar', '$2y$10$V4dpdEdqZT0VykCe3kS4GuHa9bOCM8sXjcFKmEYcVqEOGQIRoKvEe', 'fitria@gmail.com', '2001-03-22', 'female', 'Jl. Bunga No.10', 'Surabaya', '081234567890', 'fitriarpay@paypal.co.id', 'customer', '2025-06-24 09:47:25', NULL, 0),
(2, 'natalie01', '32250170a0dca92d53ec9624f336ca24', 'natalie@gmail.com', '1995-03-21', 'female', 'Jl. Melati No. 8', 'Jakarta', '081234567890', 'natalie@gmail.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(3, 'andre22', '32250170a0dca92d53ec9624f336ca24', 'andre22@yahoo.com', '1990-07-12', 'male', 'Jl. Mawar No. 3', 'Bandung', '081298765432', 'andre22@paypal.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(4, 'dita_88', '32250170a0dca92d53ec9624f336ca24', 'dita_88@hotmail.com', '1988-11-05', 'female', 'Jl. Kenanga No. 10', 'Surabaya', '082111223344', 'dita88@paypal.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(5, 'reza.k', '32250170a0dca92d53ec9624f336ca24', 'rezakurnia@gmail.com', '1993-09-18', 'male', 'Jl. Cemara No. 15', 'Medan', '082233445566', 'reza.k@paypal.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(6, 'sari.lestari', '32250170a0dca92d53ec9624f336ca24', 'sari.lestari@ymail.com', '1992-02-14', 'female', 'Jl. Cendana No. 5', 'Yogyakarta', '081344556677', 'sari.lestari@paypal.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(7, 'admin_brillian', '$2y$10$TCI9oJfF62CoFYXymS08I.HvHLmw5crqe75A/AOtZxvwu40/RLg8W', 'admin@example.com', '1990-01-01', 'male', 'Jl. Admin Contoh No.1', 'Surabaya', '081234567890', 'admin@example.com', 'admin', '2025-06-24 05:53:15', NULL, 0),
(8, 'budi_prasetyo', '32250170a0dca92d53ec9624f336ca24', 'budi.p@gmail.com', '1985-05-30', 'male', 'Jl. Dahlia No. 17', 'Semarang', '082144556677', 'budi@paypal.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(9, 'linda.s', '32250170a0dca92d53ec9624f336ca24', 'lindas@yahoo.com', '1997-10-01', 'female', 'Jl. Anggrek No. 2', 'Denpasar', '081277889900', 'lindas@paypal.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(10, 'agus99', '32250170a0dca92d53ec9624f336ca24', 'agus99@mail.com', '1999-04-22', 'male', 'Jl. Kamboja No. 11', 'Makassar', '083144556677', 'agus99@paypal.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(11, 'vina_a', '32250170a0dca92d53ec9624f336ca24', 'vina_a@gmail.com', '2000-01-15', 'female', 'Jl. Srikaya No. 6', 'Palembang', '081233344455', 'vina_a@paypal.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(12, 'taufik_h', '32250170a0dca92d53ec9624f336ca24', 'taufik.h@mail.com', '1987-08-08', 'male', 'Jl. Teratai No. 4', 'Malang', '081299887766', 'taufik@paypal.com', 'customer', '2025-06-25 02:36:11', NULL, 0),
(13, 'ririsariii', '$2y$10$JxVWr3cnNST1z5Ong4q2EOByFxhLUOiM43YEpv85t2KND/kY5GLnu', 'yulianipurwitasari19@gmail.com', '2003-07-19', 'female', 'Jl. Rungkut Asri Timur XIII', 'Surabaya', '081234567890', 'ririsari@paypal.co.id', 'vendor', '2025-06-25 11:53:03', NULL, 1),
(14, 'Putri Intan', '$2y$10$kwR6pYW4drkxUo04jD8w2OeJmV2Bt1EUJXu9v5uTIxHnruzLojOua', 'putriintanss12@gmail.com', '2003-07-17', 'female', 'Jalan Medokan Asri Barat VI', 'Surabaya', '081319522067', 'putri@paypal.id', 'customer', '2025-06-30 10:17:43', NULL, 0),
(15, 'parkjimin', '$2y$10$wiDlbTxymDLvdx1wiHqKAebSfUN/tIV2Akx2Gt22GY5JCL8UONcTG', 'parkjimin1310@bts.com', '1995-10-13', 'male', 'Jl. Hybe Corporation', 'Seoul', '08131019957', 'jimin@paypal.co.id', 'customer', '2025-07-02 13:18:37', NULL, 0),
(16, 'jjk', '$2y$10$PTuauZvM.7dpiqIxJsgOUOyWmYbH3J4sMeWr250dKCeDiQ/HES/3u', 'jjk@gmail.com', '1997-09-09', 'male', 'Jl. Hybe Corporation', 'Seoul', '081316789', 'jjk@paypal.co.ic', 'customer', '2025-07-02 13:22:08', NULL, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `vendor_requests`
--

CREATE TABLE `vendor_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `store_name` varchar(100) NOT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `vendor_requests`
--

INSERT INTO `vendor_requests` (`id`, `user_id`, `store_name`, `owner_name`, `address`, `description`, `status`, `created_at`) VALUES
(1, 13, 'Health Store', 'Yuliani Purwitasari', 'Jl. Soekarno Hatta No. 10 Trenggalek, Jawa Timur', 'Toko peralatan kesehatan', 'approved', '2025-07-03 06:07:25');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`user_id`,`product_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_feedback_order` (`order_id`);

--
-- Indeks untuk tabel `guest_book`
--
ALTER TABLE `guest_book`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `monthly_reports`
--
ALTER TABLE `monthly_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeks untuk tabel `products_vendor`
--
ALTER TABLE `products_vendor`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `vendor_requests`
--
ALTER TABLE `vendor_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `guest_book`
--
ALTER TABLE `guest_book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `monthly_reports`
--
ALTER TABLE `monthly_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `products_vendor`
--
ALTER TABLE `products_vendor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `vendor_requests`
--
ALTER TABLE `vendor_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_feedback_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `vendor_requests`
--
ALTER TABLE `vendor_requests`
  ADD CONSTRAINT `vendor_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
