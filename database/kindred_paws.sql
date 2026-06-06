-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 06, 2026 at 05:49 AM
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
-- Database: `kindred_paws`
--

-- --------------------------------------------------------

--
-- Table structure for table `adoption_applications`
--

CREATE TABLE `adoption_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `animal_id` bigint(20) UNSIGNED NOT NULL,
  `applicant_name` varchar(255) NOT NULL,
  `applicant_email` varchar(255) NOT NULL,
  `applicant_phone` varchar(20) NOT NULL,
  `applicant_address` text NOT NULL,
  `applicant_city` varchar(255) DEFAULT NULL,
  `applicant_province` varchar(255) DEFAULT NULL,
  `home_type` enum('house','apartment','boarding','other') NOT NULL,
  `has_yard` tinyint(1) NOT NULL DEFAULT 0,
  `has_other_pets` tinyint(1) NOT NULL DEFAULT 0,
  `other_pets_description` text DEFAULT NULL,
  `pet_friendly_environment` tinyint(1) NOT NULL DEFAULT 0,
  `environment_description` text DEFAULT NULL,
  `adoption_reason` text NOT NULL,
  `agreed_to_terms` tinyint(1) NOT NULL DEFAULT 0,
  `agreed_to_followup` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','reviewing','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `adoption_applications`
--

INSERT INTO `adoption_applications` (`id`, `user_id`, `animal_id`, `applicant_name`, `applicant_email`, `applicant_phone`, `applicant_address`, `applicant_city`, `applicant_province`, `home_type`, `has_yard`, `has_other_pets`, `other_pets_description`, `pet_friendly_environment`, `environment_description`, `adoption_reason`, `agreed_to_terms`, `agreed_to_followup`, `status`, `admin_notes`, `reviewed_at`, `reviewed_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 4, 'as', 'saa@kjsad.com', '3324142434', 'asxzx', 'sda', 'sad', 'house', 1, 1, NULL, 0, NULL, 'adsddasdkcusakbxashfabku cjszdvfuwegdbckjscf', 1, 1, 'rejected', NULL, '2026-06-05 20:37:50', 3, '2026-06-05 17:30:45', '2026-06-05 20:37:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `animals`
--

CREATE TABLE `animals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('dog','cat','other') NOT NULL,
  `breed` varchar(255) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `age_category` enum('puppy','young','adult','senior') NOT NULL,
  `age_years` decimal(4,1) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `weight_kg` decimal(5,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `personality` text DEFAULT NULL,
  `story` text DEFAULT NULL,
  `vaccinated` tinyint(1) NOT NULL DEFAULT 0,
  `sterilized` tinyint(1) NOT NULL DEFAULT 0,
  `microchipped` tinyint(1) NOT NULL DEFAULT 0,
  `child_friendly` tinyint(1) NOT NULL DEFAULT 0,
  `pet_friendly` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('available','pending','adopted') NOT NULL DEFAULT 'available',
  `badge` enum('new_arrival','urgent','none') NOT NULL DEFAULT 'none',
  `location` varchar(255) DEFAULT NULL,
  `shelter_name` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `animals`
--

INSERT INTO `animals` (`id`, `name`, `slug`, `type`, `breed`, `gender`, `age_category`, `age_years`, `color`, `weight_kg`, `description`, `personality`, `story`, `vaccinated`, `sterilized`, `microchipped`, `child_friendly`, `pet_friendly`, `status`, `badge`, `location`, `shelter_name`, `cover_image`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Kopi', 'kopi-ICcTP', 'dog', 'Golden Retriever', 'male', 'adult', 2.0, 'Golden', 28.50, 'Kopi adalah anjing Golden Retriever yang sangat ramah dan penuh semangat. Ia suka bermain bola dan berlari di taman. Kopi sangat cocok untuk keluarga yang aktif.', 'Kopi dikenal sebagai anjing yang sangat sosial, suka berinteraksi dengan siapa saja termasuk orang asing. Ia juga sangat cerdas dan mudah dilatih.', 'Kopi diselamatkan dari kondisi yang tidak memadai di usia 6 bulan. Setelah melalui rehabilitasi selama beberapa bulan, kini ia sudah sehat dan siap mendapatkan keluarga baru.', 1, 0, 1, 1, 1, 'available', 'new_arrival', 'Semarang, Jawa Tengah', 'Shelter Harapan', 'animals/1/RHaH4eZijTpYfi1rOY7MiTKdYPdMsS0yQBwGawj0.jpg', '2026-06-05 04:13:57', '2026-06-05 20:33:00', NULL),
(2, 'Luna', 'luna-oZFCm', 'dog', 'Golden Retriever', 'female', 'adult', 2.0, 'Golden', 24.00, 'Luna adalah sosok Golden Retriever yang anggun dan penuh kasih sayang. Dengan bulunya yang lembut berwarna emas, ia selalu berhasil mencuri perhatian semua orang yang bertemu dengannya.', 'Luna adalah anjing yang sangat tenang dan penuh kasih. Ia menyukai waktu bermain di taman namun juga suka bersantai di sofa bersama keluarganya.', 'Luna ditemukan berkeliaran sendirian di tepi jalan oleh tim rescue kami. Setelah pemeriksaan lengkap dan vaksinasi, ia kini siap untuk memulai babak baru dalam hidupnya.', 1, 1, 1, 1, 1, 'available', 'none', 'Yogyakarta', 'Shelter Bintang', 'animals/2/mG6IcWHJqzeer2N2XMQS4kUiueJ8ukPY3IEBalmg.webp', '2026-06-05 04:13:57', '2026-06-05 20:31:48', NULL),
(3, 'Mochi', 'mochi-nOfaA', 'cat', 'Calico', 'female', 'young', 1.0, 'Calico (putih, oranye, hitam)', 3.20, 'Mochi adalah kucing Calico yang cantik dengan mata hijau yang memukau. Ia adalah teman yang sempurna untuk mereka yang menginginkan kehadiran yang menenangkan di rumah.', 'Mochi sangat mandiri namun tetap penyayang. Ia suka duduk di pangkuan saat Anda sedang membaca buku atau menonton TV.', 'Mochi lahir dari induk yang tinggal di koloni kucing liar. Tim kami berhasil menyelamatkan dan mensosialisasikannya sejak usia 8 minggu.', 1, 1, 0, 1, 0, 'available', 'new_arrival', 'Jakarta Selatan', 'Shelter Kasih', 'animals/3/KTGFZ0PaCGWOkjbgl0t45RMhkZm4Wgbgb5AovTW1.jpg', '2026-06-05 04:13:57', '2026-06-05 20:33:59', NULL),
(4, 'Benji', 'benji-CtUOB', 'dog', 'Beagle', 'male', 'puppy', 0.5, 'Tricolor (hitam, coklat, putih)', 5.00, 'Benji adalah anak anjing Beagle yang menggemaskan dengan telinga panjang dan mata yang ekspresif. Energinya tiada habis dan selalu membuat semua orang tersenyum.', 'Benji sangat playful dan penuh rasa ingin tahu. Ia suka menjelajahi setiap sudut rumah dan bermain dengan mainan.', 'Benji diserahkan oleh pemilik sebelumnya yang tidak bisa lagi merawatnya. Ia sudah melewati semua vaksinasi awal dan siap diadopsi.', 1, 0, 0, 1, 1, 'available', 'urgent', 'Bandung, Jawa Barat', 'Shelter Harapan', 'animals/4/LKLVRThf9zYsqzJUxRhze0tWlhqJAVBaiHFspHW2.jpg', '2026-06-05 04:13:57', '2026-06-05 20:37:50', NULL),
(5, 'Putih', 'putih-IzFHZ', 'cat', 'Domestic Shorthair', 'male', 'adult', 3.0, 'Putih bersih', 4.50, 'Putih adalah kucing rumahan yang sangat bersih dan terawat. Ia sangat tenang dan tidak banyak tuntutan, cocok untuk apartemen maupun rumah.', 'Putih adalah kucing yang filosofis - suka berjemur di jendela dan mengamati dunia. Ia sangat setia pada pemiliknya.', 'Putih ditinggal oleh pemilik yang harus pindah ke luar negeri. Ia sudah terbiasa dengan lingkungan dalam ruangan dan sangat mudah dirawat.', 1, 1, 1, 1, 1, 'available', 'none', 'Surabaya, Jawa Timur', 'Shelter Kasih', 'animals/5/oiyrt6Kcu5KUWso7asH2bf2U6jaioNmdwJmUGNWE.jpg', '2026-06-05 04:13:57', '2026-06-05 20:34:42', NULL),
(6, 'Rocky', 'rocky-aQPgv', 'dog', 'Labrador Retriever', 'male', 'senior', 7.0, 'Coklat', 32.00, 'Rocky adalah anjing senior yang bijaksana dan penuh kasih. Meski sudah tua, ia masih aktif dan sangat menyayangi keluarga. Anjing senior membutuhkan lebih banyak kasih sayang.', 'Rocky adalah anjing yang sangat tenang dan dewasa. Ia tidak butuh banyak latihan intensif dan lebih suka berjalan santai di sore hari.', 'Rocky kehilangan pemiliknya yang meninggal dunia. Keluarga pemilik tidak bisa merawatnya, sehingga ia diserahkan ke shelter kami.', 1, 1, 1, 1, 1, 'available', 'urgent', 'Semarang, Jawa Tengah', 'Shelter Bintang', 'animals/6/S3u8moO9q0na8jxz3pl8krvCN02Pe3cqhndS6W87.jpg', '2026-06-05 04:13:57', '2026-06-05 20:35:57', NULL),
(7, 'sAS', 'sas-lTFWi', 'dog', 'asad', 'male', 'puppy', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 'available', 'new_arrival', NULL, NULL, NULL, '2026-06-05 20:36:48', '2026-06-05 20:37:28', '2026-06-05 20:37:28');

-- --------------------------------------------------------

--
-- Table structure for table `animal_images`
--

CREATE TABLE `animal_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `animal_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_cover` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `animal_images`
--

INSERT INTO `animal_images` (`id`, `animal_id`, `image_path`, `alt_text`, `order`, `is_cover`, `created_at`, `updated_at`) VALUES
(2, 2, 'animals/2/mG6IcWHJqzeer2N2XMQS4kUiueJ8ukPY3IEBalmg.webp', 'Luna', 0, 1, '2026-06-05 20:31:48', '2026-06-05 20:31:48'),
(3, 1, 'animals/1/RHaH4eZijTpYfi1rOY7MiTKdYPdMsS0yQBwGawj0.jpg', 'Kopi', 1, 1, '2026-06-05 20:32:51', '2026-06-05 20:33:00'),
(4, 3, 'animals/3/KTGFZ0PaCGWOkjbgl0t45RMhkZm4Wgbgb5AovTW1.jpg', 'Mochi', 0, 1, '2026-06-05 20:33:59', '2026-06-05 20:33:59'),
(5, 5, 'animals/5/oiyrt6Kcu5KUWso7asH2bf2U6jaioNmdwJmUGNWE.jpg', 'Putih', 0, 1, '2026-06-05 20:34:42', '2026-06-05 20:34:42'),
(6, 4, 'animals/4/LKLVRThf9zYsqzJUxRhze0tWlhqJAVBaiHFspHW2.jpg', 'Benji', 0, 1, '2026-06-05 20:35:18', '2026-06-05 20:35:18'),
(7, 6, 'animals/6/S3u8moO9q0na8jxz3pl8krvCN02Pe3cqhndS6W87.jpg', 'Rocky', 0, 1, '2026-06-05 20:35:57', '2026-06-05 20:35:57');

-- --------------------------------------------------------

--
-- Table structure for table `animal_trait`
--

CREATE TABLE `animal_trait` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `animal_id` bigint(20) UNSIGNED NOT NULL,
  `trait_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `animal_trait`
--

INSERT INTO `animal_trait` (`id`, `animal_id`, `trait_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 3, NULL, NULL),
(3, 1, 4, NULL, NULL),
(4, 1, 7, NULL, NULL),
(5, 2, 2, NULL, NULL),
(6, 2, 3, NULL, NULL),
(7, 2, 7, NULL, NULL),
(8, 2, 9, NULL, NULL),
(9, 3, 2, NULL, NULL),
(10, 3, 7, NULL, NULL),
(11, 3, 8, NULL, NULL),
(12, 3, 10, NULL, NULL),
(13, 4, 1, NULL, NULL),
(14, 4, 3, NULL, NULL),
(15, 4, 4, NULL, NULL),
(16, 4, 6, NULL, NULL),
(17, 5, 2, NULL, NULL),
(18, 5, 8, NULL, NULL),
(19, 5, 9, NULL, NULL),
(20, 5, 10, NULL, NULL),
(21, 6, 2, NULL, NULL),
(22, 6, 5, NULL, NULL),
(23, 6, 7, NULL, NULL),
(24, 6, 9, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-setting_adoption_terms', 's:318:\"Dengan mengajukan permohonan adopsi, saya menyatakan bahwa:\n1. Semua informasi yang saya berikan adalah benar dan akurat.\n2. Saya berkomitmen untuk memberikan perawatan yang baik.\n3. Saya bersedia untuk kunjungan follow-up dari tim Kindred Paws.\n4. Saya memahami bahwa proses adopsi dapat memakan waktu 3-7 hari kerja.\";', 1780720571),
('laravel-cache-setting_contact_address', 's:42:\"Jl. Pahlawan No. 10, Semarang, Jawa Tengah\";', 1780720571),
('laravel-cache-setting_contact_email', 's:20:\"hello@kindredpaws.id\";', 1780720571),
('laravel-cache-setting_contact_phone', 's:14:\"0812-3456-7890\";', 1780720571),
('laravel-cache-setting_hero_subtitle', 's:109:\"Beri mereka rumah yang penuh kasih. Ribuan anjing dan kucing menunggu untuk memulai cerita baru bersama Anda.\";', 1780720571),
('laravel-cache-setting_hero_title', 's:27:\"Temukan Sahabat Sejati Anda\";', 1780720571),
('laravel-cache-setting_site_name', 's:12:\"Kindred Paws\";', 1780720571),
('laravel-cache-setting_social_facebook', 's:32:\"https://facebook.com/kindredpaws\";', 1780720571),
('laravel-cache-setting_social_instagram', 's:33:\"https://instagram.com/kindredpaws\";', 1780720571);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_06_05_105521_create_users_table', 1),
(2, '2026_06_05_105521_create_animals_table', 2),
(3, '2026_06_05_105521_create_animal_images_table', 3),
(4, '2026_06_05_105521_create_traits_table', 4),
(5, '2026_06_05_105521_create_adoption_applications_table', 5),
(6, '2026_06_05_105522_create_settings_table', 6),
(7, '2026_06_05_124730_create_sessions_table', 7),
(8, '2026_06_06_031613_create_cache_table', 8),
(9, '2026_06_06_034434_add_avatar_to_users_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0t6Hm4KMEIxzZuxbgtl9J1kq2BadVFSSy5m6bIUr', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64; rv:151.0) Gecko/20100101 Firefox/151.0', 'eyJfdG9rZW4iOiI0WmE0b09ub3pJODd2YmsxWUNsTnpmQlFIOTVwSkFsa0pnMVM3RkV6IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3RlbnRhbmcta2FtaSIsInJvdXRlIjoiYWJvdXQifX0=', 1780717714);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'string',
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `label` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Kindred Paws', 'string', 'general', 'Nama Situs', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(2, 'site_description', 'Platform adopsi hewan terpercaya di Indonesia', 'string', 'general', 'Deskripsi Situs', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(3, 'contact_email', 'hello@kindredpaws.id', 'string', 'contact', 'Email Kontak', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(4, 'contact_phone', '0812-3456-7890', 'string', 'contact', 'Nomor Telepon', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(5, 'contact_address', 'Jl. Pahlawan No. 10, Semarang, Jawa Tengah', 'string', 'contact', 'Alamat', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(6, 'social_instagram', 'https://instagram.com/kindredpaws', 'string', 'social', 'Instagram', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(7, 'social_facebook', 'https://facebook.com/kindredpaws', 'string', 'social', 'Facebook', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(8, 'hero_title', 'Temukan Sahabat Sejati Anda', 'string', 'homepage', 'Judul Hero', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(9, 'hero_subtitle', 'Beri mereka rumah yang penuh kasih. Ribuan anjing dan kucing menunggu untuk memulai cerita baru bersama Anda.', 'string', 'homepage', 'Subjudul Hero', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(10, 'adoption_terms', 'Dengan mengajukan permohonan adopsi, saya menyatakan bahwa:\n1. Semua informasi yang saya berikan adalah benar dan akurat.\n2. Saya berkomitmen untuk memberikan perawatan yang baik.\n3. Saya bersedia untuk kunjungan follow-up dari tim Kindred Paws.\n4. Saya memahami bahwa proses adopsi dapat memakan waktu 3-7 hari kerja.', 'string', 'adoption', 'Syarat & Ketentuan Adopsi', '2026-06-05 04:13:57', '2026-06-05 04:13:57');

-- --------------------------------------------------------

--
-- Table structure for table `traits`
--

CREATE TABLE `traits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `traits`
--

INSERT INTO `traits` (`id`, `name`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Energik', 'bolt', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(2, 'Tenang', 'self_improvement', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(3, 'Ramah Anak', 'child_care', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(4, 'Ramah Hewan', 'pets', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(5, 'Penurut', 'check_circle', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(6, 'Playful', 'sports_esports', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(7, 'Penyayang', 'favorite', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(8, 'Mandiri', 'person', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(9, 'Terlatih', 'school', '2026-06-05 04:13:57', '2026-06-05 04:13:57'),
(10, 'Suka Dalam Rumah', 'home', '2026-06-05 04:13:57', '2026-06-05 04:13:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `address`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(3, 'Admin Kindred Paws', 'admin@kindredpaws.id', NULL, '$2y$12$6l2I64BYq5h5CgxAXw2vQu1uvbtmyr0iKupp.ov6SYsvMaGszITGy', 'admin', '081234567890', NULL, 'avatars/NFt6VRlY37BCuaF8BAv5RSTCGA5FC1AwX8xd5ABu.jpg', 'YLEgOXcQPSfhvUgvsnsi2NAzbT9LRoX7DBkj8PFqInBab5EECbbvqpRbmuLh', '2026-06-05 04:13:57', '2026-06-05 20:46:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adoption_applications`
--
ALTER TABLE `adoption_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `adoption_applications_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `adoption_applications_animal_id_status_index` (`animal_id`,`status`),
  ADD KEY `adoption_applications_user_id_status_index` (`user_id`,`status`);

--
-- Indexes for table `animals`
--
ALTER TABLE `animals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `animals_slug_unique` (`slug`),
  ADD KEY `animals_type_status_index` (`type`,`status`),
  ADD KEY `animals_age_category_status_index` (`age_category`,`status`);

--
-- Indexes for table `animal_images`
--
ALTER TABLE `animal_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `animal_images_animal_id_order_index` (`animal_id`,`order`);

--
-- Indexes for table `animal_trait`
--
ALTER TABLE `animal_trait`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `animal_trait_animal_id_trait_id_unique` (`animal_id`,`trait_id`),
  ADD KEY `animal_trait_trait_id_foreign` (`trait_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `traits`
--
ALTER TABLE `traits`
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
-- AUTO_INCREMENT for table `adoption_applications`
--
ALTER TABLE `adoption_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `animals`
--
ALTER TABLE `animals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `animal_images`
--
ALTER TABLE `animal_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `animal_trait`
--
ALTER TABLE `animal_trait`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `traits`
--
ALTER TABLE `traits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adoption_applications`
--
ALTER TABLE `adoption_applications`
  ADD CONSTRAINT `adoption_applications_animal_id_foreign` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `adoption_applications_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `adoption_applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `animal_images`
--
ALTER TABLE `animal_images`
  ADD CONSTRAINT `animal_images_animal_id_foreign` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `animal_trait`
--
ALTER TABLE `animal_trait`
  ADD CONSTRAINT `animal_trait_animal_id_foreign` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `animal_trait_trait_id_foreign` FOREIGN KEY (`trait_id`) REFERENCES `traits` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
