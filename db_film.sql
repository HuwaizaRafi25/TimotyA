-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2025 at 12:11 PM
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
-- Database: `db_film`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `films`
--

CREATE TABLE `films` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_film` varchar(255) NOT NULL,
  `director` varchar(255) NOT NULL,
  `usia` enum('SU','13+','17+','21+') NOT NULL,
  `genre` enum('comedy','romance','action','thriller','horror','sci-fi') NOT NULL,
  `duration` enum('60+','90+','100+','120+','40-60','30-40') NOT NULL,
  `movie_or_series` enum('Movie','Series') NOT NULL,
  `sinopsis` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `films`
--

INSERT INTO `films` (`id`, `nama_film`, `director`, `usia`, `genre`, `duration`, `movie_or_series`, `sinopsis`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'The Notebook', 'Nick Cassavetes', '13+', 'romance', '90+', 'Movie', 'Seorang pria menceritakan kisah cinta sejatinya kepada seorang wanita di panti jompo, mengisahkan hubungan penuh rintangan yang bertahan seumur hidup.', 'films/SXLXvhHwK1uMZWdD3aRNS53NFqMgDrrLAVt8s0oG.jpg', NULL, '2025-08-09 01:35:04'),
(2, 'A Walk to Remember', 'Adam Shankman', '13+', 'romance', '120+', 'Movie', 'Seorang remaja pemberontak jatuh cinta pada gadis pendiam yang menyimpan rahasia besar, mengubah hidup mereka selamanya.', 'films/Xe1bRqydcGuU6gCGQYdu880A8OeVCwHUVjHZ2Kpi.jpg', NULL, '2025-08-09 00:02:04'),
(3, 'Me Before You', 'Thea Sharrock', '13+', 'romance', '120+', 'Movie', 'Seorang wanita muda menjadi pengasuh pria kaya yang lumpuh, dan hubungan mereka membawa kebahagiaan sekaligus dilema emosional.', 'films/zfVsEeUprSdFN4gY869pKO7VXDqeZJX0ygnMH8Ql.jpg', NULL, '2025-08-09 00:02:13'),
(4, 'La La Land', 'Damien Chazelle', '13+', 'romance', '120+', 'Movie', 'Kisah cinta antara pianis jazz dan aktris muda di Los Angeles yang harus memilih antara impian dan hubungan mereka.', 'films/ZtMJCWrmD0ONK2TdQmWAbCRBQRTWmSdgeM31f6G3.png', NULL, '2025-08-09 00:02:24'),
(5, 'Titanic', 'James Cameron', '13+', 'romance', '120+', 'Movie', 'Kisah cinta tragis antara dua penumpang kapal Titanic yang berbeda latar sosial, di tengah bencana tenggelamnya kapal legendaris itu.', 'films/a9z3Rpmbg4dfCYRkogSjmi6DMnx9upkqWKlUIXGa.png', NULL, '2025-08-09 00:02:31'),
(6, 'Pride and Prejudice', 'Joe Wright', '13+', 'romance', '120+', 'Movie', 'Elizabeth Bennet menghadapi cinta, kesalahpahaman, dan perbedaan kelas sosial ketika bertemu Mr. Darcy.', 'films/nYucd1xoyOXXyeJSzrwaMBHNg7dQpPxUgh3H6mU0.jpg', NULL, '2025-08-09 00:02:39'),
(7, 'The Fault in Our Stars', 'Josh Boone', '13+', 'romance', '120+', 'Movie', 'Dua remaja penderita kanker menemukan cinta dan harapan saat menjalani perjalanan penuh makna.', 'films/eqITTXNJbfmfUg4I4KQZmtBy7L1QhtNn3fq502dh.png', NULL, '2025-08-09 00:02:49'),
(8, 'About Time', 'Richard Curtis', '13+', 'romance', '120+', 'Movie', 'Seorang pria yang bisa melakukan perjalanan waktu mencoba memperbaiki masa lalunya untuk mendapatkan cinta sejatinya.', 'films/HAkZE71OCwL1UBYXXhwTrwQJvXhDgPXqZckBH6qx.jpg', NULL, '2025-08-09 00:02:59'),
(9, 'Call Me by Your Name', 'Luca Guadagnino', '17+', 'romance', '120+', 'Movie', 'Di musim panas tahun 1983 di Italia, seorang remaja menjalin hubungan intens dengan asisten ayahnya yang lebih tua.', 'films/B0X02ixqvZ17EPAh9UTsd7TbYd6pI287jHj8eJ8B.png', NULL, '2025-08-09 00:03:07'),
(10, '500 Days of Summer', 'Marc Webb', '13+', 'romance', '90+', 'Movie', 'Seorang pria merenungkan hubungan 500 harinya dengan seorang wanita yang tidak percaya pada cinta sejati.', 'films/Y6efUTt9BS0tzsky5sbAjxrJs9wsvAQV0QnFLwgz.jpg', NULL, '2025-08-09 00:03:17'),
(11, 'Bridgerton', 'Chris Van Dusen', '17+', 'romance', '40-60', 'Series', 'Keluarga bangsawan Bridgerton menjalani kehidupan cinta, intrik, dan skandal di masyarakat kelas atas London abad ke-19.', 'films/wYTun2xSTW2g7lrheyKuQV7CW3WTF4ewJhYKmHLS.png', NULL, '2025-08-09 00:03:30'),
(12, 'Crash Landing on You', 'Lee Jung-hyo', '13+', 'romance', '40-60', 'Series', 'Seorang wanita kaya Korea Selatan terdampar di Korea Utara dan jatuh cinta pada perwira militer yang menolongnya.', 'films/SRSCVKgsXVimHl48Vl54tehgT0w8kWysBIjMkGIJ.jpg', NULL, '2025-08-09 00:03:39'),
(13, 'It\'s Okay to Not Be Okay', 'Park Shin-woo', '17+', 'romance', '40-60', 'Series', 'Seorang penulis buku anak-anak dengan kepribadian antisosial bertemu perawat psikiatri yang memiliki masa lalu kelam.', 'films/WWpy4PKX0nPei011g9AyS8KJn6XcAjkj6iPlLH0z.jpg', NULL, '2025-08-09 00:03:48'),
(14, 'Emily in Paris', 'Darren Star', 'SU', 'romance', '40-60', 'Series', 'Seorang wanita Amerika pindah ke Paris untuk bekerja di perusahaan pemasaran, sambil menghadapi budaya baru dan romansa tak terduga.', 'films/JZLnTQa3aNNf3mHtU3bhiyYGRtAxiJd17Avl13b5.jpg', NULL, '2025-08-09 00:03:59'),
(15, 'Heartstopper', 'Euros Lyn', '13+', 'romance', '40-60', 'Series', 'Dua siswa SMA menjalin hubungan persahabatan yang berkembang menjadi cinta di tengah perjalanan mereka menemukan jati diri.', 'films/Vp1AahyOKP5JQGzKjFFrFBUSQhdygYzglGAkWdk1.jpg', NULL, '2025-08-09 00:05:09'),
(16, 'My Demon', 'Kim Jang-han', '13+', 'romance', '40-60', 'Series', 'Seorang wanita kaya dan seorang iblis terikat kontrak supranatural yang membawa mereka pada kisah cinta tak terduga.', 'films/Ztm1ApYnVHctTJfXYUkIMnDD9hrkkfiW21tnrZhJ.jpg', NULL, '2025-08-09 00:05:31'),
(17, 'Business Proposal', 'Park Seon-ho', '13+', 'romance', '40-60', 'Series', 'Seorang wanita menyamar dalam kencan buta untuk sahabatnya, namun ternyata pria yang ditemuinya adalah bosnya sendiri.', 'films/IsJ1eErzNwat9TZk7A94e0Y1nGfyzB7R2JOukZ05.jpg', NULL, '2025-08-09 00:05:40'),
(18, 'Our Beloved Summer', 'Kim Yoon-jin', '13+', 'romance', '40-60', 'Series', 'Mantan sepasang kekasih dipertemukan kembali saat dokumenter masa sekolah mereka mendadak viral.', 'films/LadaTWTUXRgNqaZxCQGe6hauvPGoABh4QMutNu07.jpg', NULL, '2025-08-09 00:05:50'),
(19, 'Love Alarm', 'Lee Na-jeong', '13+', 'romance', '40-60', 'Series', 'Sebuah aplikasi yang memberi tahu jika seseorang menyukaimu memicu kisah cinta segitiga di kalangan remaja.', 'films/0550gWORwNQVLUuDJyZQb8de7p4P4lieJW3pql5E.webp', NULL, '2025-08-09 00:06:02'),
(20, 'Nevertheless', 'Kim Ga-ram', '17+', 'romance', '40-60', 'Series', 'Seorang wanita yang tidak percaya cinta terlibat dalam hubungan rumit dengan pria menawan namun tidak jelas komitmennya.', 'films/o62rfooPMCQdpEI436OWWMfhq6c3R6rhnLOO80H6.jpg', NULL, '2025-08-09 00:06:12'),
(21, 'The Hangover', 'Todd Phillips', 'SU', 'comedy', '100+', 'Movie', 'Tiga sahabat mencoba mengingat kejadian malam sebelumnya di Las Vegas setelah salah satu dari mereka menghilang menjelang pernikahan.', 'films/Npvk3PhLX2jsGA6rx02LvrOf7R41XQuhmA1sYr9w.jpg', NULL, '2025-08-09 01:41:31'),
(22, 'Superbad', 'Greg Mottola', '17+', 'comedy', '100+', 'Movie', 'Dua sahabat SMA berusaha menikmati malam terakhir mereka sebelum kuliah dengan menghadiri pesta besar.', 'films/UJKEM4mtiMXct3whR2bS1v6tQK7iCeW9EArC22BI.jpg', NULL, '2025-08-09 01:41:45'),
(23, 'Step Brothers', 'Adam McKay', 'SU', 'comedy', '90+', 'Movie', 'Dua pria dewasa manja dipaksa tinggal bersama ketika orang tua mereka menikah, menimbulkan kekacauan dan kelucuan.', 'films/RN1qAGlJlaaWRHid8jtOaT4X2ScIAOOAz5Vns9hM.jpg', NULL, '2025-08-09 01:42:06'),
(24, 'Home Alone', 'Chris Columbus', '13+', 'comedy', '100+', 'Movie', 'Seorang anak kecil secara tak sengaja tertinggal di rumah dan harus mempertahankannya dari dua pencuri ceroboh.', 'films/QpKter3W6Rwq9TbKGUhSLZ8vNVQhR61pq6Dtc0TI.jpg', NULL, '2025-08-09 01:42:20'),
(25, 'Johnny English', 'Peter Howitt', '13+', 'comedy', '90+', 'Movie', 'Seorang mata-mata yang kikuk harus menghentikan penjahat internasional dalam misi penuh kesalahan kocak.', 'films/RfIG9nFXYtG8xgTlILiJcl31tnJAhWyBQezQifRk.jpg', NULL, '2025-08-09 01:42:45'),
(26, 'Dumb and Dumber', 'Peter Farrelly', '17+', 'comedy', '100+', 'Movie', 'Dua pria bodoh memulai perjalanan lintas negara untuk mengembalikan koper berisi uang tebusan.', 'films/fWKI740ZbKp9n3rz8l7CadPieQpr368njfopdrjx.jpg', NULL, '2025-08-09 01:42:59'),
(27, 'Click', 'Frank Coraci', '13+', 'comedy', '100+', 'Movie', 'Seorang arsitek menemukan remote ajaib yang dapat mengontrol waktu, tetapi konsekuensinya tak terduga.', 'films/bdkgPhdH9PtY2dkcNN2L8LsPd8SKlZBYo3Af5y4r.jpg', NULL, '2025-08-09 01:43:17'),
(28, 'Mr. Bean\'s Holiday', 'Steve Bendelack', '13+', 'comedy', '90+', 'Movie', 'Mr. Bean pergi berlibur ke Prancis dan terjebak dalam berbagai kejadian lucu tanpa disengaja.', 'films/VjUo6rhGQrt6f4T947KKYA3lGpOoxasuAUQdsqGs.jpg', NULL, '2025-08-09 01:43:29'),
(29, 'The Mask', 'Chuck Russell', '13+', 'comedy', '100+', 'Movie', 'Seorang pria biasa menemukan topeng misterius yang memberinya kekuatan super dan kepribadian liar.', 'films/ff8uyCdlldE9EwuyLasEbsB4GbjrVfyQcw5Uj0Oa.jpg', NULL, '2025-08-09 01:43:41'),
(30, 'Yes Man', 'Peyton Reed', '13+', 'comedy', '100+', 'Movie', 'Seorang pria yang selalu berkata \"tidak\" memutuskan untuk berkata \"ya\" pada semua kesempatan, mengubah hidupnya.', 'films/zNIBBde9bDBhY1htNitAmV3qiLmVYQxew0KmYCqg.jpg', NULL, '2025-08-09 01:43:55'),
(31, 'Brooklyn Nine-Nine', 'Dan Goor & Michael Schur', 'SU', 'comedy', '30-40', 'Series', 'Kisah kocak tim detektif NYPD yang memecahkan kasus sambil menghadapi drama kantor.', 'films/m3a9CUTCVxIMDfI5JHTEuQkcCbhmDV45v7yrygoo.jpg', NULL, '2025-08-09 01:45:35'),
(32, 'The Office', 'Greg Daniels', 'SU', 'comedy', '30-40', 'Series', 'Dokumenter palsu yang mengikuti kehidupan sehari-hari para karyawan kantor Dunder Mifflin.', 'films/0sqfAQKOkz3GFeYRpBQMuCNCMqDMGMbufmU3EAHc.jpg', NULL, '2025-08-09 01:45:50'),
(33, 'Friends', 'David Crane & Marta Kauffman', '13+', 'comedy', '30-40', 'Series', 'Enam sahabat menjalani lika-liku kehidupan dan cinta di New York City.', 'films/6TEJvWE8I1K7EO49sdQuKp8eRthr59saE8kMqQE6.jpg', NULL, '2025-08-09 01:46:03'),
(34, 'How I Met Your Mother', 'Carter Bays & Craig Thomas', 'SU', 'comedy', '30-40', 'Series', 'Seorang pria menceritakan kisah panjang bagaimana ia bertemu ibu dari anak-anaknya.', 'films/yNs1cCgTo748j3eRP2TEYQqVMRdQHehrdRn0vCjb.jpg', NULL, '2025-08-09 01:46:26'),
(35, 'Big Bang Theory', 'Chuck Lorre & Bill Prady', '13+', 'comedy', '30-40', 'Series', 'Sekelompok ilmuwan jenius bersosialisasi dan menghadapi kehidupan sehari-hari yang penuh humor.', 'films/p8xgpW2b1zXNAS77ivb1FV74GZdN6psJaSReb7Yl.jpg', NULL, '2025-08-09 01:46:46'),
(36, 'Modern Family', 'Christopher Lloyd & Steven Levitan', '13+', 'comedy', '30-40', 'Series', 'Kehidupan tiga keluarga yang berbeda terjalin dalam momen-momen lucu dan menyentuh.', 'films/SpU3JuxSxNEWLmxzjGQhrMMDQVMDHxs2gYxugC6C.jpg', NULL, '2025-08-09 01:47:00'),
(37, 'Parks and Recreation', 'Greg Daniels & Michael Schur', '13+', 'comedy', '30-40', 'Series', 'Pegawai taman kota Pawnee menghadapi proyek-proyek aneh dan politik lokal.', 'films/Ijx30C8HgFW9hnAPZ1KgjCFSljmEHHarYlMp08Ag.jpg', NULL, '2025-08-09 01:47:18'),
(38, 'Community', 'Dan Harmon', 'SU', 'comedy', '30-40', 'Series', 'Sekelompok mahasiswa komunitas terlibat dalam petualangan absurd dan unik.', 'films/i7mBFSi2lJBySJxH6K2sQVg1xnpo1EOQLhFJvg7P.jpg', NULL, '2025-08-09 01:47:31'),
(39, 'Young Sheldon', 'Chuck Lorre & Steven Molaro', '13+', 'comedy', '30-40', 'Series', 'Kehidupan masa kecil Sheldon Cooper yang jenius namun canggung.', 'films/RgLdOv9aDB7uiGxsdIptVgxn2uskjmKFkhaH4Nzi.jpg', NULL, '2025-08-09 01:47:51'),
(40, 'Unbreakable Kimmy Schmidt', 'Tina Fey & Robert Carlock', 'SU', 'comedy', '30-40', 'Series', 'Seorang wanita memulai hidup baru di New York setelah diselamatkan dari sekte bawah tanah.', 'films/iD8Ri3wAYrAW9RQ3zCoCLCQRGq7eQXg8Act1jWQf.jpg', NULL, '2025-08-09 01:48:06'),
(41, 'John Wick', 'Chad Stahelski', '21+', 'action', '90+', 'Movie', 'Seorang mantan pembunuh bayaran kembali ke dunia kriminal untuk membalas dendam atas kematian anjing kesayangannya.', 'films/AxssUGVsGNRmqQSn0GobdylFh3D6Wjysd564937B.jpg', NULL, '2025-08-09 02:14:54'),
(42, 'Mad Max: Fury Road', 'George Miller', '17+', 'action', '100+', 'Movie', 'Dalam dunia pasca-apokaliptik, Max bergabung dengan Furiosa untuk melarikan diri dari tirani yang brutal.', 'films/SYqQUGJuNDIf1BZsoO8HjqaQCSBx95qIxOTkE5di.jpg', NULL, '2025-08-09 02:15:12'),
(43, 'Extraction', 'Sam Hargrave', '21+', 'action', '100+', 'Movie', 'Seorang tentara bayaran ditugaskan menyelamatkan anak penculik internasional dalam misi berbahaya di Bangladesh.', 'films/8TDbt26OWtH557pwfQkC99lhZOXWnUnaUVRJRIRv.png', NULL, '2025-08-09 02:15:40'),
(44, 'The Raid', 'Gareth Evans', '21+', 'action', '90+', 'Movie', 'Tim polisi elit terjebak dalam gedung yang dikendalikan oleh mafia brutal dan harus bertahan hidup.', 'films/yp9GAaTs7CIYuc5Porvk0U8rQl0qzYfPbba2PiZr.jpg', NULL, '2025-08-09 02:16:00'),
(45, 'Gladiator', 'Ridley Scott', '17+', 'action', '120+', 'Movie', 'Seorang jenderal Romawi yang dikhianati menjadi gladiator untuk membalas kematian keluarganya.', 'films/E0uA9nqeNSTGH7gMRdyHT9zShnG2oG4KopFz33A5.jpg', NULL, '2025-08-09 02:16:44'),
(46, 'Skyfall', 'Sam Mendes', '17+', 'action', '120+', 'Movie', 'James Bond menghadapi masa lalunya saat MI6 diserang oleh musuh misterius.', 'films/Yi8WYBge5LmrpdSJlWICIPv0wZkcQYNHuBcRoF5C.jpg', NULL, '2025-08-09 02:17:03'),
(47, 'Tenet', 'Christopher Nolan', '21+', 'action', '120+', 'Movie', 'Seorang agen rahasia menggunakan teknologi pembalikan waktu untuk mencegah Perang Dunia III.', 'films/IHdBSPEGpi0LEtYiWfO2H8VBqnCkknSln1jaFZLS.jpg', NULL, '2025-08-09 02:18:21'),
(48, 'Top Gun: Maverick', 'Joseph Kosinski', '17+', 'action', '120+', 'Movie', 'Maverick kembali sebagai instruktur pilot menghadapi tantangan masa lalu dan masa depan.', 'films/uf3grvDh0KF5OH7KRdhtgn6BLV8dRfmRLlzLX7Y9.png', NULL, '2025-08-09 02:19:01'),
(49, 'Nobody', 'Ilya Naishuller', '21+', 'action', '90+', 'Movie', 'Seorang pria biasa terjebak dalam dunia kekerasan setelah rumahnya diserang perampok.', 'films/KHG7kOtcSTUU1saUQyhHo3CigM8PMQ5waLjG371f.jpg', NULL, '2025-08-09 02:19:38'),
(50, 'The Equalizer', 'Antoine Fuqua', '17+', 'action', '120+', 'Movie', 'Seorang mantan agen rahasia menggunakan kemampuannya untuk menolong orang yang teraniaya.', 'films/WDN1sph3G5lQELrdorlxDIBZKMlOaFWEb8gbVSNK.jpg', NULL, '2025-08-09 02:19:53'),
(51, 'The Punisher', 'Steve Lightfoot', '21+', 'action', '40-60', 'Series', 'Seorang mantan marinir menjadi vigilante untuk membalas kematian keluarganya dan melawan kejahatan.', 'films/4VshXoV380OqIw9eNU7otYZ8Fn1N83nJFCBCt7Os.jpg', NULL, '2025-08-09 02:21:30'),
(52, 'Jack Ryan', 'Carlton Cuse, Graham Roland', '17+', 'action', '40-60', 'Series', 'Analis CIA menemukan pola dalam data intelijen yang membawa pada konspirasi global berbahaya.', 'films/dwtIXTQVIuLgSbkogeK4Sg3uFYVgbtZtQTx03ucR.png', NULL, '2025-08-09 02:21:43'),
(53, 'The Witcher', 'Lauren Schmidt Hissrich', '21+', 'action', '40-60', 'Series', 'Seorang pemburu monster bernama Geralt menghadapi dunia penuh sihir dan konflik politik.', 'films/iyBH4Cn92c46acINFVnChf4E61BqBRBsedJjKflu.jpg', NULL, '2025-08-09 02:21:56'),
(54, 'Peacemaker', 'James Gunn', '21+', 'action', '30-40', 'Series', 'Seorang pahlawan super dengan moral ambigu berusaha mencegah perang dunia.', 'films/zzpcyQ46SmjPxD9hxE9RVve3sd00LlUn2mjLzt97.jpg', NULL, '2025-08-09 02:22:09'),
(55, 'Reacher', 'Nick Santora', '17+', 'action', '40-60', 'Series', 'Seorang mantan polisi militer menyelidiki konspirasi di kota kecil yang penuh bahaya.', 'films/XQpKnIdbmCVtaS2ejDMpDPltU8eEnELcBce5MkoJ.jpg', NULL, '2025-08-09 02:22:20'),
(56, 'The Boys', 'Eric Kripke', '21+', 'action', '40-60', 'Series', 'Sekelompok warga melawan superhero korup yang menyalahgunakan kekuatan mereka.', 'films/ofSajuBAWEmiSvZyF0nwDgfsLIqbjPWD8xbVRil0.jpg', NULL, '2025-08-09 02:22:30'),
(57, 'Daredevil', 'Drew Goddard', '21+', 'action', '40-60', 'Series', 'Pengacara buta menjadi pahlawan malam yang melawan kejahatan di Hell\'s Kitchen.', 'films/ovdgr4N2zeeVVA9lsN3Phvh82GllFxa2NsOR7nLq.jpg', NULL, '2025-08-09 02:22:42'),
(58, 'Loki', 'Michael Waldron', '17+', 'action', '30-40', 'Series', 'Petualangan Loki setelah peristiwa Avengers: Endgame dalam seri penuh intrik dan humor gelap.', 'films/n0QWCzYkU7IRsqrstF3DR3KFHR9GkEkp9Wi6wJ3W.jpg', NULL, '2025-08-09 02:25:31'),
(59, 'Arrow', 'Greg Berlanti, Marc Guggenheim', '17+', 'action', '30-40', 'Series', 'Seorang miliarder menjadi vigilante bertopeng untuk melindungi kota dari kejahatan.', 'films/OJhTgaLG5GGrrpl79rry22IJTQoaN1UXX7fJ1aXj.jpg', NULL, '2025-08-09 02:25:50'),
(60, 'Vikings', 'Michael Hirst', '21+', 'action', '40-60', 'Series', 'Kisah epik para pejuang Viking dan penaklukan mereka di Eropa abad pertengahan.', 'films/GJ82R7IKdOtvhiWoHLXTNf2QyPUKolIIsCAuCEwP.jpg', NULL, '2025-08-09 02:26:00'),
(61, 'Hereditary', 'Ari Aster', '21+', 'horror', '120+', 'Movie', 'Keluarga yang mulai terjebak dalam kutukan gelap setelah kematian nenek mereka.', 'films/XSQDxTFwXk0Nfp0uc7JdjrodlMzZgwU6j1Aba1fm.jpg', NULL, '2025-08-09 02:31:45'),
(62, 'The Conjuring', 'James Wan', '17+', 'horror', '100+', 'Movie', 'Pasangan penyelidik paranormal menghadapi teror mengerikan di rumah tua.', 'films/bWlJFWYtOWfXbK6xWYuxerIDhi74vBkzcF4kOAL3.jpg', NULL, '2025-08-09 02:31:59'),
(63, 'It', 'Andy Muschietti', '17+', 'horror', '120+', 'Movie', 'Sekelompok anak menghadapi badut jahat yang mengincar kota mereka.', 'films/EXtMKTkf6lpienQfngtz8I56U3MCqEh1pJF8k7Mk.jpg', NULL, '2025-08-09 02:32:09'),
(64, 'Insidious', 'James Wan', '17+', 'horror', '100+', 'Movie', 'Keluarga yang mencoba menyelamatkan anak mereka dari dunia roh jahat.', 'films/5mCUHWMjUn1gNF7CtOy55sOw6YOayqvaRUJig4LV.jpg', NULL, '2025-08-09 02:32:20'),
(65, 'The Babadook', 'Jennifer Kent', '17+', 'horror', '90+', 'Movie', 'Seorang ibu dan anaknya dihantui oleh makhluk gelap dari buku cerita.', 'films/8QtW3mVnoviBiar6Lg6c1JOXmHAFk3IE1WlMqP8Q.jpg', NULL, '2025-08-09 02:32:36'),
(66, 'A Quiet Place', 'John Krasinski', '13+', 'horror', '90+', 'Movie', 'Keluarga bertahan hidup di dunia yang penuh dengan makhluk peka suara.', 'films/T6rstWaKrTEnCbq9BFI5SD0lIwU2SQ0Z2998xHhb.jpg', NULL, '2025-08-09 02:32:47'),
(67, 'Midsommar', 'Ari Aster', '21+', 'horror', '120+', 'Movie', 'Sekelompok teman menghadiri festival pagan di Swedia yang berubah jadi mimpi buruk.', 'films/kZlyy7YCraZZVix6jgQEryFOBkKdmUxs66vzFiz4.jpg', NULL, '2025-08-09 02:32:59'),
(68, 'The Ring', 'Gore Verbinski', '17+', 'horror', '100+', 'Movie', 'Video misterius menyebabkan kematian siapa saja yang menontonnya.', 'films/GRjpPCBS1HRvTl0WpAzGa6paLNNbX2dgb229X1x0.jpg', NULL, '2025-08-09 02:33:13'),
(69, 'The Witch', 'Robert Eggers', '17+', 'horror', '90+', 'Movie', 'Keluarga Puritan menghadapi kekuatan gelap di hutan sekitar mereka.', 'films/sT7o0OdBLgd9yoGwVrAWjsEasyMnsiNguzcOh1SZ.jpg', NULL, '2025-08-09 02:33:24'),
(70, 'The Texas Chainsaw Massacre', 'Tobe Hooper', '21+', 'horror', '90+', 'Movie', 'Sekelompok remaja menghadapi pembunuh brutal dengan gergaji mesin.', 'films/kK4IqVDz61mrEfkVAphRWBYNOWYBw4jvORUdYVr5.jpg', NULL, '2025-08-09 02:33:39'),
(71, 'The Haunting of Hill House', 'Mike Flanagan', '17+', 'horror', '30-40', 'Series', 'Kisah keluarga yang diteror oleh masa lalu dan hantu rumah tua.', 'films/csW2ru6C0SVYqewn0gzNn6CdEMWhkG1g7L7xTrQJ.jpg', NULL, '2025-08-09 02:33:55'),
(72, 'American Horror Story', 'Ryan Murphy & Brad Falchuk', '21+', 'horror', '30-40', 'Series', 'Antologi cerita horor yang berbeda tiap musimnya.', 'films/1BjlgzA8uiky6OADYaFgd3sHDs00pEps6enc2Nnj.jpg', NULL, '2025-08-09 02:34:08'),
(73, 'The Walking Dead', 'Frank Darabont', '21+', 'horror', '40-60', 'Series', 'Sekelompok penyintas melawan zombie dan bahaya manusia lain.', 'films/UTAHQuaOCtdFtTUEBMvpeGVrbeG0NxpZBiFhv6tM.jpg', NULL, '2025-08-09 02:34:30'),
(74, 'Stranger Things', 'The Duffer Brothers', '13+', 'horror', '30-40', 'Series', 'Anak-anak melawan makhluk dari dimensi lain di kota kecil mereka.', 'films/I1tAb434IrEKknKrXsIIdWGWHoDLb2w0iAcy0cUT.jpg', NULL, '2025-08-09 02:34:40'),
(75, 'Bates Motel', 'Carlton Cuse', '21+', 'horror', '40-60', 'Series', 'Kisah gelap di balik hubungan ibu dan anak yang penuh misteri.', 'films/0J1Vds4m1FE2WD0DwlEnuDBqb6UdISe1598OSxz6.jpg', NULL, '2025-08-09 02:34:51'),
(76, 'Penny Dreadful', 'John Logan', '21+', 'horror', '30-40', 'Series', 'Karakter klasik horor bertemu dalam dunia gelap Victorian London.', 'films/tbSMnQuI4YxHPQ0b8fIlHB5LoySicNgGSfHBGoIZ.jpg', NULL, '2025-08-09 02:35:08'),
(77, 'Marianne', 'Samuel Bodin', '21+', 'horror', '30-40', 'Series', 'Seorang penulis horor menghadapi makhluk nyata dari cerita-ceritanya.', 'films/CcegJHRFo7RE5uRLPmjljXCOltULZR7xJgXdJewn.jpg', NULL, '2025-08-09 02:35:22'),
(78, 'Castle Rock', 'Sam Shaw & Dustin Thomason', '21+', 'horror', '30-40', 'Series', 'Cerita gelap dan misteri di kota kecil Maine.', 'films/8LcFxOs1o41whuOGDl4ZqvdSh8j3maWB1jk3qhdz.jpg', NULL, '2025-08-09 02:35:32'),
(79, 'The Exorcist', 'Jeremy Slater', '17+', 'horror', '30-40', 'Series', 'Dua pastor melawan kerasukan iblis di keluarga yang berbeda.', 'films/ibMQocJNWrkSV4wbN4DOeM7JqtGLNuTfPdhZqFtH.jpg', NULL, '2025-08-09 02:35:43'),
(80, 'Midnight Mass', 'Mike Flanagan', '17+', 'horror', '30-40', 'Series', 'Kedatangan pastor misterius membawa keajaiban dan kengerian di pulau terpencil.', 'films/CKpDpSDhGvKUniSa3djKyF30vDDnN6TMnTzbEl1E.jpg', NULL, '2025-08-09 02:35:54'),
(81, 'Se7en', 'David Fincher', '21+', 'thriller', '120+', 'Movie', 'Dua detektif memburu pembunuh berantai yang menggunakan tujuh dosa mematikan sebagai motif.', 'films/dhJ5EBlJLT9Ml2CMJz37yvwd7oPZDRAGC9aSQpZf.jpg', NULL, '2025-08-09 02:39:11'),
(82, 'Gone Girl', 'David Fincher', '21+', 'thriller', '120+', 'Movie', 'Seorang pria menjadi tersangka utama setelah istrinya menghilang secara misterius.', 'films/c1Ak98kNYAEWVwxROMsncEPsdaPOwzodgbFgQVlC.jpg', NULL, '2025-08-09 02:39:22'),
(83, 'Prisoners', 'Denis Villeneuve', '17+', 'thriller', '120+', 'Movie', 'Seorang ayah putus asa mencari putrinya yang diculik dengan risiko moral yang berat.', 'films/oy9d3J6o5pugZYOZRnncBwNTS7vbpAtdWJ72zHZg.jpg', NULL, '2025-08-09 02:39:34'),
(84, 'The Girl with the Dragon Tattoo', 'David Fincher', '21+', 'thriller', '120+', 'Movie', 'Seorang jurnalis dan hacker wanita menyelidiki hilangnya pewaris keluarga kaya.', 'films/AGy2INMa25PxKtFgqqmDNH66FAx4ARSXY2HfruIb.jpg', NULL, '2025-08-09 02:39:53'),
(85, 'Shutter Island', 'Martin Scorsese', '21+', 'thriller', '120+', 'Movie', 'Dua deputi US Marshal menyelidiki hilangnya pasien di rumah sakit jiwa terpencil.', 'films/27ySSfnxSfiZsuq1YRK3ffbWlr3fZfd7hZQGpNwM.jpg', NULL, '2025-08-09 02:40:36'),
(86, 'Nightcrawler', 'Dan Gilroy', '21+', 'thriller', '100+', 'Movie', 'Seorang jurnalis lepas tanpa etika memburu berita kriminal di Los Angeles.', 'films/B2UBYeUkcgO4XKE85upgQZeHAftfqLzKt7Dr0XTY.jpg', NULL, '2025-08-09 02:40:48'),
(87, 'Zodiac', 'David Fincher', '17+', 'thriller', '120+', 'Movie', 'Jurnalistik dan polisi bekerja sama mencari pembunuh berantai misterius Zodiac.', 'films/5p1CvB3J7ZR8wBWNfHKpRtDmYCWbJV6WHbehERAK.jpg', NULL, '2025-08-09 02:41:17'),
(88, 'Mystic River', 'Clint Eastwood', '21+', 'thriller', '120+', 'Movie', 'Tiga sahabat masa kecil terjebak dalam tragedi yang memicu konflik dan misteri.', 'films/0fAok4p9BG8QQUw411AtSzv0M9tjCzaG0Sc62IgP.jpg', NULL, '2025-08-09 02:41:30'),
(89, 'A Quiet Place', 'John Krasinski', '13+', 'thriller', '90+', 'Movie', 'Keluarga harus hidup dalam keheningan untuk menghindari makhluk berburu dengan suara.', 'films/W4phDjmsuLG48VUoiiQPWuJtJxRILilJmvnU1Vly.jpg', NULL, '2025-08-09 02:43:24'),
(90, 'The Silence of the Lambs', 'Jonathan Demme', '21+', 'thriller', '100+', 'Movie', 'Seorang agen FBI muda meminta bantuan pembunuh psikopat untuk menangkap pembunuh berantai.', 'films/H1KZopDu8u1dKrIOJ7crkTm7ulqIFRVQQFUofr6a.jpg', NULL, '2025-08-09 02:43:35'),
(91, 'Mindhunter', 'Joe Penhall', '21+', 'thriller', '40-60', 'Series', 'Dua agen FBI mengembangkan teknik profil pembunuh berantai di akhir 1970-an.', 'films/Eur0KjJKFahB8aJrdwKXZKhH9RqQuuSAsYWJtLSl.jpg', NULL, '2025-08-09 02:43:53'),
(92, 'True Detective', 'Nic Pizzolatto', '21+', 'thriller', '40-60', 'Series', 'Detektif menyelidiki kasus pembunuhan yang rumit dan penuh misteri di Louisiana.', 'films/e0t2rHhj9vCFBQQPvVIl4B8KhzboYyXIjVqZA39S.jpg', NULL, '2025-08-09 02:44:04'),
(93, 'Black Mirror', 'Charlie Brooker', '21+', 'thriller', '30-40', 'Series', 'Antologi cerita pendek dengan tema teknologi dan dampak sosial yang gelap.', 'films/Ekd28Ha1X77DPW1C8RRESLkbv53cPLpvpXF3Wjbl.jpg', NULL, '2025-08-09 02:44:15'),
(94, 'Ozark', 'Bill Dubuque & Mark Williams', '21+', 'thriller', '40-60', 'Series', 'Keluarga terjebak dalam dunia pencucian uang yang berbahaya di Ozarks.', 'films/07PSEFL6myXMwksEiZN63jyKwe6NK8cyAanK6nVt.jpg', NULL, '2025-08-09 02:44:25'),
(95, 'Breaking Bad', 'Vince Gilligan', '21+', 'thriller', '40-60', 'Series', 'Guru kimia menjadi produsen narkoba untuk keluarganya setelah didiagnosa kanker.', 'films/ZmlUKLKv1b94GzxuJq685r6DI31P6Yfka1gs0emF.jpg', NULL, '2025-08-09 02:44:38'),
(96, 'The Haunting of Hill House', 'Mike Flanagan', '21+', 'thriller', '30-40', 'Series', 'Keluarga menghadapi masa lalu traumatis dan kejadian supranatural di rumah tua.', 'films/A5ajXIzu2Jq4rkI5EZpX35gjxlQHDSG1g1wUAESg.jpg', NULL, '2025-08-09 02:46:41'),
(97, 'Luther', 'Neil Cross', '21+', 'thriller', '40-60', 'Series', 'Detektif berlatar gelap berjuang melawan kejahatan dan masalah pribadinya.', 'films/Yi7ObctuYkZzTojZ648CXHEdYIlUy58GAqnd0y0S.jpg', NULL, '2025-08-09 02:47:48'),
(98, 'Hannibal', 'Bryan Fuller', '21+', 'thriller', '40-60', 'Series', 'Hubungan rumit antara profiler FBI dan psikopat sekaligus kanibal.', 'films/fcyoUV03RCpqwOMl8ayw4iLCyKsb1ZHJrBYsGro2.jpg', NULL, '2025-08-09 02:50:13'),
(99, 'Fargo', 'Noah Hawley', '21+', 'thriller', '40-60', 'Series', 'Cerita kriminal gelap dengan unsur kejahatan dan keanehan di Dakota.', 'films/1Ury0x0K0U6U4D5FVbtHWVkkzPIjht06DL28OkUh.jpg', NULL, '2025-08-09 02:50:30'),
(100, 'The Night Of', 'Richard Price & Steven Zaillian', '21+', 'thriller', '30-40', 'Series', 'Kisah misteri pembunuhan dengan fokus pada proses hukum dan kehidupan tersangka.', 'films/04HrjcH9rwX6i31DLnUC1gfCcbxJdPyr24w1fL4k.jpg', NULL, '2025-08-09 02:51:19'),
(101, 'Interstellar', 'Christopher Nolan', '13+', 'sci-fi', '120+', 'Movie', 'Astronot melakukan perjalanan melintasi lubang cacing untuk menyelamatkan umat manusia dari kepunahan.', 'films/zFRsxPtitfZ25JWkHLkI6dQ6PfV9sO2lIov9T66s.jpg', NULL, '2025-08-09 03:00:00'),
(102, 'Inception', 'Christopher Nolan', '13+', 'sci-fi', '120+', 'Movie', 'Seorang pencuri yang mampu masuk ke dalam mimpi orang lain berusaha melakukan aksi pencurian besar.', 'films/rXD2aXWToPYNMrFXAg7bT0EhWVNneHAp3boMwKBR.jpg', NULL, '2025-08-09 03:01:19'),
(103, 'The Matrix', 'The Wachowskis', '17+', 'sci-fi', '120+', 'Movie', 'Seorang hacker menemukan bahwa dunia yang ia tinggali adalah simulasi buatan komputer.', 'films/KSxB5wvB1fwzbzW5nMF7gNXtIkxG6B2BLib1JwFn.jpg', NULL, '2025-08-09 03:01:31'),
(104, 'Blade Runner 2049', 'Denis Villeneuve', '17+', 'sci-fi', '120+', 'Movie', 'Seorang blade runner baru mengungkap rahasia yang bisa menghancurkan masyarakat.', 'films/Wtgij3G7lQudAPCoCA6CUpRiYUUSNl1hKwjpurtp.jpg', NULL, '2025-08-09 03:01:42'),
(105, 'Arrival', 'Denis Villeneuve', '13+', 'sci-fi', '90+', 'Movie', 'Ahli bahasa berusaha berkomunikasi dengan makhluk asing yang tiba di bumi.', 'films/xzhHFVR98ncvfnbd1jTbWJUz3SEV5iCKIJYlOwhx.jpg', NULL, '2025-08-09 03:01:56'),
(106, 'Tenet', 'Christopher Nolan', '13+', 'sci-fi', '120+', 'Movie', 'Seorang agen rahasia menggunakan teknologi pembalikan waktu untuk mencegah kehancuran dunia.', 'films/FBERKJpachFstvwd2wuphNuCuKGN8J9RhdoS87qq.jpg', NULL, '2025-08-09 03:02:53'),
(107, 'Edge of Tomorrow', 'Doug Liman', '13+', 'sci-fi', '90+', 'Movie', 'Seorang prajurit terjebak dalam loop waktu saat melawan invasi alien.', 'films/fYDky3VRXo7rUxKpD0SBmlCHAjgxraly95qIVfuS.jpg', NULL, '2025-08-09 03:03:03'),
(108, 'Dune', 'Denis Villeneuve', '13+', 'sci-fi', '120+', 'Movie', 'Pangeran muda harus melindungi planet gurun yang kaya sumber daya berharga.', 'films/2e0hl2v2KgLzrgNKlsh4yWEDLpwvbi17OXsgvmdo.jpg', NULL, '2025-08-09 03:03:15'),
(109, 'Minority Report', 'Steven Spielberg', '13+', 'sci-fi', '120+', 'Movie', 'Polisi menggunakan kemampuan melihat masa depan untuk mencegah kejahatan sebelum terjadi.', 'films/WOONYLJyFAcsHfLL0ASsBIkmFFzYdMdi576RtQ6F.jpg', NULL, '2025-08-09 03:03:39'),
(110, 'The Martian', 'Ridley Scott', '13+', 'sci-fi', '120+', 'Movie', 'Seorang astronot terdampar di Mars dan berusaha bertahan hidup hingga diselamatkan.', 'films/J6TmsGDARS079Ex2Elwzkly17Pnlg0casGA4XdHb.jpg', NULL, '2025-08-09 03:03:49'),
(111, 'Stranger Things', 'The Duffer Brothers', '13+', 'sci-fi', '40-60', 'Series', 'Sekelompok anak muda menghadapi kejadian supernatural di kota kecil mereka.', 'films/NTaaRRawJub3NAIP8ri6qLUv4QNTOKIhgDBzdhfi.jpg', NULL, '2025-08-09 03:04:18'),
(112, 'Black Mirror', 'Charlie Brooker', '17+', 'sci-fi', '30-40', 'Series', 'Antologi cerita pendek yang mengeksplorasi sisi gelap teknologi dan masyarakat.', 'films/kwFISdZJD4bcodtTmDS6P00TLFNV9qE8xriUMpeM.jpg', NULL, '2025-08-09 03:04:27'),
(113, 'Dark', 'Baran bo Odar & Jantje Friese', 'SU', 'sci-fi', '40-60', 'Series', 'Empat keluarga terjerat dalam misteri perjalanan waktu dan rahasia kelam.', 'films/HwcZRJLfpSCTtufsKhlZp2TjkSMJ93g817NaRlrm.jpg', NULL, '2025-08-09 03:04:44'),
(114, 'The 100', 'Jason Rothenberg', '13+', 'sci-fi', '40-60', 'Series', 'Sekelompok remaja dikirim kembali ke Bumi yang hancur untuk mencari tempat tinggal.', 'films/uLr4jdFjVaz28364zPSCcC3IibIqVkXT4uDiYqbZ.jpg', NULL, '2025-08-09 03:05:03'),
(115, 'Westworld', 'Jonathan Nolan & Lisa Joy', 'SU', 'sci-fi', '40-60', 'Series', 'Taman hiburan futuristik dengan robot humanoid yang mulai sadar akan eksistensinya.', 'films/W9stXn6F6e0MEptyIpEuHVX9GPAywmvnTU8lIW7O.jpg', NULL, '2025-08-09 03:05:14'),
(116, 'The Mandalorian', 'Jon Favreau', '13+', 'sci-fi', '30-40', 'Series', 'Seorang pemburu hadiah di galaksi jauh menjaga seorang anak misterius.', 'films/k5QabTYmhM0gNQBTsjX3vf5ig1aZCh40RBtFkHxI.jpg', NULL, '2025-08-09 03:05:23'),
(117, 'Severance', 'Dan Erickson', '17+', 'sci-fi', '30-40', 'Series', 'Karyawan perusahaan memiliki ingatan terpisah antara kerja dan kehidupan pribadi.', 'films/x4uEMpgD81jZzmO7n4bGBJGgnPc3UWwZItnoltIo.jpg', NULL, '2025-08-09 03:05:33'),
(118, 'Fringe', 'J.J. Abrams', 'SU', 'sci-fi', '40-60', 'Series', 'Tim khusus menyelidiki fenomena aneh yang berhubungan dengan ilmu eksperimental.', 'films/xjJrZR8dmMMRMx0b5Xns0mLUoFGOV4TBPzdZYJHn.jpg', NULL, '2025-08-09 03:05:43'),
(119, 'Foundation', 'David S. Goyer & Josh Friedman', '17+', 'sci-fi', '40-60', 'Series', 'Upaya untuk menyelamatkan peradaban galaksi dari kehancuran yang akan datang.', 'films/mYD35sqntU4hO1n37Pc6Jh2W5icuGFw8cvmjtG2P.jpg', NULL, '2025-08-09 03:05:54'),
(120, 'The Expanse', 'Mark Fergus & Hawk Ostby', '17+', 'sci-fi', '40-60', 'Series', 'Konflik politik dan misteri alien di tata surya masa depan.', 'films/eT2B5MlQ4MjLSscSjwEaz8lwF4aJD21M7WCV1VA8.jpg', NULL, '2025-08-09 03:06:05');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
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
(5, '0001_01_01_000000_create_users_table', 1),
(6, '0001_01_01_000001_create_cache_table', 1),
(7, '0001_01_01_000002_create_jobs_table', 1),
(8, '2025_08_06_143704_create_films_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('ZuoYXNObP9RyTwLqilcNWnOYgsQrnZTWhgELZTJ2', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidElleEVuS3NaZlJId2FFUENqYmh3YjNOeFpnNVRCWW9HbXFaUW9WbSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovL2xvY2FsaG9zdDo4MDAwIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9maWxtcy8xIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1754734242);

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', NULL, '$2y$12$fjak9koQN6bmSxW1zQNtNet0DIYuygYa29Xkm3SpQEOcShZsxDORG', NULL, '2025-08-08 23:51:30', '2025-08-08 23:51:30');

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
-- Indexes for table `films`
--
ALTER TABLE `films`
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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `films`
--
ALTER TABLE `films`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
