-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: pbw_daily-journal
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) NOT NULL,
  `isi` text NOT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime NOT NULL,
  `username` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES
(1,'Morning Routine & Coffee','Starting the day with a warm cup of coffee and fresh thoughts written down in my cozy journal every single morning with great joy.','20261225150042-6b2e22aad36ef.jpg','2026-12-09 15:07:32','admin'),
(2,'Weekend Adventure','Exploring hidden paths around the old town during a quiet weekend getaway, capturing lovely moments and scenery in my travel book.','20261225150035-6b2e22a30d402.jpg','2026-12-09 15:07:59','admin'),
(3,'Reflection & Heart Notes','Writing down personal reflections and daily lessons using a trusty pen, finding inner peace and new goals with simple notes daily.','20261225150026-6b2e229a9c987.jpg','2026-12-09 15:08:28','admin'),
(4,'Modern Technology','Exploring software development trends and building modern web apps using clean code structures to tackle major technical problems.','20261225150012-6b2e228cc89e1.jpg','2026-12-09 15:08:57','admin'),
(5,'Healthy Nutrition','Discovering delicious recipes and fresh organic ingredients to prepare wholesome meals that support a balanced vibrant daily life.','20261225150001-6b2e2281a7927.jpg','2026-12-10 08:10:58','admin');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'admin','$2y$12$4F8/ZILALuQwtNBTK.pyRefiX5ececZy3n18fxIX0RMsWUNTRq.3y',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'pbw_daily-journal'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-25 15:06:02
-- Tambahan proyek akhir: galeri, tag, mood, dan catatan kegagalan AI
ALTER TABLE `articles`
  ADD `mood` enum('positif','netral','negatif') DEFAULT NULL,
  ADD `suasana` varchar(50) DEFAULT NULL,
  ADD `dianalisis_pada` datetime DEFAULT NULL;

DROP TABLE IF EXISTS `article_tags`;
DROP TABLE IF EXISTS `tags`;
DROP TABLE IF EXISTS `galleries`;
DROP TABLE IF EXISTS `ai_logs`;

CREATE TABLE `galleries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) NOT NULL,
  `gambar` text NOT NULL,
  `tanggal` datetime NOT NULL,
  `username` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `article_tags` (
  `article_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  PRIMARY KEY (`article_id`, `tag_id`),
  FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `ai_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `article_id` int(11) DEFAULT NULL,
  `pesan` text NOT NULL,
  `tanggal` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `galleries` (`judul`, `gambar`, `tanggal`, `username`) VALUES
('Morning Routine & Coffee', '1.jpg', '2026-12-09 15:07:32', 'admin'),
('Weekend Adventure', '2.jpg', '2026-12-09 15:07:59', 'admin'),
('Reflection & Heart Notes', '3.jpg', '2026-12-09 15:08:28', 'admin'),
('Modern Technology', '4.jpg', '2026-12-09 15:08:57', 'admin'),
('Healthy Nutrition', '5.jpg', '2026-12-10 08:10:58', 'admin');

-- Artikel contoh tambahan untuk mencoba tag dan mood
INSERT INTO `articles` (`judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
('Presentasi Pertama', 'Hari ini aku presentasi proyek kuliah bersama tim. Awalnya gugup, tetapi semuanya lancar dan dosen memberi pujian.', '', '2026-12-14 16:20:00', 'admin'),
('Tugas Menumpuk', 'Tiga tugas kuliah harus dikumpulkan besok dan laptopku tiba-tiba rusak. Aku lelah, kurang tidur, dan kecewa dengan diriku sendiri.', '', '2026-12-16 23:10:00', 'admin'),
('Belanja Mingguan', 'Sore tadi aku pergi ke pasar membeli sayur, telur, dan beras untuk satu minggu. Setelah itu aku pulang dan membereskan dapur.', '', '2026-12-19 17:05:00', 'admin'),
('Lari Pagi Bersama Ayah', 'Aku dan ayah lari pagi keliling kompleks. Badan terasa segar, dan kami tertawa sepanjang jalan sambil mencari bubur ayam.', '', '2026-12-20 07:45:00', 'admin');