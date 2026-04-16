-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 23, 2025 at 07:55 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `umkm`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `general_settings`
--

CREATE TABLE `general_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `map` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_operasional` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `theme_color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `general_settings`
--

INSERT INTO `general_settings` (`id`, `logo`, `brand_name`, `map`, `alamat`, `jam_operasional`, `no_whatsapp`, `theme_color`, `created_at`, `updated_at`) VALUES
(1, 'logo/01JH6A8PSQ3RFMMNCFQ2RT1ZT1.png', 'Ruang Mager', 'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d496.67353235044214!2d105.76943697007309!3d-5.2015144959275075!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sid!4v1736466219369!5m2!1sen!2sid', 'Desa Braja Harjo Sari, Way Jepara, Lampung Timur, Lampung', 'Setiap Hari: 10:00 - 21:00 WIB', '6285758492957', 'green', '2024-12-13 06:31:09', '2025-01-22 12:42:28');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_sections`
--

CREATE TABLE `menu_sections` (
  `id` bigint UNSIGNED NOT NULL,
  `store_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_sections`
--

INSERT INTO `menu_sections` (`id`, `store_id`, `name`, `price`, `description`, `category`, `image`, `created_at`, `updated_at`) VALUES
(1, 2, 'Nasi Goreng Special', 35000, 'Nasi goreng dengan telur, ayam, udang, dan sayuran segar pilihan', 'Nasi', 'menu-items/01JGEYB5M3FC8ZZ06YKG8KN1QZ.jpg', '2024-12-12 23:31:09', '2025-01-09 23:37:34'),
(3, 1, 'Nasi Kuning', 28000, 'Nasi kuning dengan ayam goreng, telur, tempe, dan sambal', 'Nasi', 'menu-items/01JGEYBQG49PFN8SYC0QT0NWGK.jpg', '2024-12-12 23:31:09', '2024-12-31 11:06:31'),
(4, 3, 'Rendang Daging', 45000, 'Daging sapi pilihan dimasak dengan bumbu rendang khas resep turun-temurun', 'Daging', 'menu-items/01JGEYDCCNG7FJ2X6TS703R5NM.jpg', '2024-12-12 23:31:09', '2025-01-09 23:37:14'),
(5, 3, 'Sate Sapi', 40000, 'Sate daging sapi pilihan dengan bumbu kacang special', 'Daging', 'menu-items/01JGEYDTTSZXK6RREW1HNFN25Y.jpg', '2024-12-12 23:31:09', '2025-01-09 23:37:04'),
(6, 3, 'Gulai Sapi', 42000, 'Daging sapi dimasak dengan kuah santan dan rempah pilihan', 'Daging', 'menu-items/01JGEYA3FG17629KCH9FRQ6X6T.jpg', '2024-12-12 23:31:09', '2025-01-09 23:36:41'),
(7, 2, 'Ayam Bakar Kecap', 38000, 'Ayam bakar dengan bumbu kecap manis special dan sambal', 'Ayam', 'menu-items/01JGEY2P1VQRRK4VE0HTXD2JC9.jpg', '2024-12-12 23:31:09', '2025-01-08 00:03:04'),
(8, 1, 'Ayam Goreng Kremes', 36000, 'Ayam goreng dengan taburan kremes renyah dan sambal', 'Ayam', 'menu-items/01JGEY4FYQD8YBGZDSG0E0PKH5.jpg', '2024-12-12 23:31:09', '2024-12-31 11:02:34'),
(9, 2, 'Ayam Pop', 35000, 'Ayam rebus bumbu special yang digoreng dengan minyak panas', 'break', 'menu-items/01JGEY6BQNP2QTVE8XWF0H7HBB.jpg', '2024-12-12 23:31:09', '2025-01-20 18:33:32'),
(10, 1, 'Ikan Bakar Kecap', 50000, 'Ikan gurame segar dibakar dengan bumbu kecap special', 'Seafood', 'menu-items/01JGEYAJJYBKRXEVDDB2YWE742.jpg', '2024-12-12 23:31:09', '2024-12-31 11:05:53'),
(11, 1, 'Udang Goreng Tepung', 45000, 'Udang segar digoreng dengan tepung crispy special', 'Seafood', 'menu-items/01JGEYE9YY88RKZNJWFMXD5NTB.jpg', '2024-12-12 23:31:09', '2024-12-31 11:07:55'),
(12, 1, 'Cumi Asam Manis', 40000, 'Cumi segar dimasak dengan saus asam manis special', 'Seafood', 'menu-items/01JGEY7SZR6WJJQV1M5ACGZVDE.jpg', '2024-12-12 23:31:09', '2024-12-31 11:04:22'),
(13, 2, 'Plecing Kangkung', 20000, 'Kangkung rebus dengan sambal plecing khas', 'Sayuran', 'menu-items/01JGEYCA1TGGZ5TK6MHND7N6CQ.jpg', '2024-12-12 23:31:09', '2025-01-09 23:38:26'),
(14, 2, 'Gado-gado', 25000, 'Aneka sayuran rebus dengan bumbu kacang special', 'Sayuran', 'menu-items/01JGEY8W628AY4HR35Z7WTR2J6.jpg', '2024-12-12 23:31:09', '2025-01-09 23:37:52'),
(15, 1, 'Capcay', 28000, 'Aneka sayuran segar ditumis dengan bumbu special', 'vagita', 'menu-items/01JGEY6YGRXQ7HQ1NFHTNENHZ0.jpg', '2024-12-12 23:31:09', '2025-01-20 18:32:54');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_12_07_094321_create_general_settings_table', 1),
(5, '2024_12_07_094338_create_hero_sections_table', 1),
(6, '2024_12_07_094351_create_menu_sections_table', 1),
(7, '2024_12_07_094411_create_feature_sections_table', 1),
(8, '2024_12_07_094433_create_testimonials_table', 1),
(9, '2024_12_07_094450_create_galleries_table', 1),
(10, '2024_12_07_094535_create_c_t_a_s_table', 1),
(11, '2025_01_08_050127_create_stores_table', 2),
(12, '2025_12_07_094351_create_menu_sections_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_toko` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_toko` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_toko` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_alamat_gps` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_toko` varchar(225) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `nama_toko`, `deskripsi_toko`, `alamat_toko`, `link_alamat_gps`, `foto_toko`, `created_at`, `updated_at`) VALUES
(1, 'Warung Es Teh Solo', 'Menyediakan berbagai minuman dan cemilan', 'QQX9+JQ4, Braja Harjosari, Braja Slebah, East Lampung Regency, Lampung 34196', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d248.33697963390128!2d105.76942771284598!3d-5.200973473369612!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e408ab20c36bb45%3A0x8d15d1ddee52d4d3!2sBraja%20Harjosari%2C%20Braja%20Slebah%2C%20East%20Lampung%20Regency%2C%20Lampung!5e0!3m2!1sen!2sid!4v1736297232516!5m2!1sen!2sid\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade', 'stores/01JH1EZ7DT1CMPQ8WDM5V5H42J.jpg', '2025-01-07 22:33:08', '2025-01-09 23:47:53'),
(2, 'Rumah Makan Madang', 'Menyediakan berbagai makanan dan minuman dengan berbagai macam variant', 'QQX9+PWH, Braja Harjosari, Braja Slebah, East Lampung Regency, Lampung', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d248.33711030658307!2d105.76970843880895!3d-5.200642248700663!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40f50053e5d4c1%3A0x9428b647a44a018a!2sMadang!5e0!3m2!1sen!2sid!4v1736297492193!5m2!1sen!2sid\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade', 'stores/01JH1JAJMYANG82VM96AZT9R3D.jpg', '2025-01-07 23:41:44', '2025-01-09 23:47:18'),
(3, 'Angkringan Sate Aselole', 'menyediakan berbagai makanan, minuman, dan snack', 'QQX9+FVJ, Braja Harjosari, Braja Slebah, East Lampung Regency, Lampung 34196', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d496.67371313394534!2d105.76963939999999!3d-5.2012854!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40f5573451b15f%3A0xc7c4cd1ee8b84e1f!2sANGKRINGAN%20SATE%20ASOLOLEY!5e0!3m2!1sen!2sid!4v1736465633601!5m2!1sen!2sid', 'stores/01JH6PS19G8TYA3FPGCNMAJKNC.png', '2025-01-09 23:35:45', '2025-01-09 23:46:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2024-12-13 06:31:09', '$2y$12$MR6IXUinzzDR4O2wLgWVLukErmhk0CLv0.NA234mos0adG6MxcBWq', 'oeXpxZy1l7', '2024-12-13 06:31:09', '2024-12-13 06:31:09'),
(2, 'admin', 'admin@gmail.com', NULL, '$2y$12$cXa8yWcI6SNWjVndKumh3.qVq5M.bBeAAsqMTOTmU82keAGP6yyIi', NULL, '2024-12-13 06:31:09', '2024-12-13 06:39:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_sections`
--
ALTER TABLE `menu_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_sections_store_id_foreign` (`store_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `general_settings`
--
ALTER TABLE `general_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_sections`
--
ALTER TABLE `menu_sections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_sections`
--
ALTER TABLE `menu_sections`
  ADD CONSTRAINT `menu_sections_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
