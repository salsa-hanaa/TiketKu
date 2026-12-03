-- TIKETIN - Online Ticket Booking & Management System
-- Skema (13 tabel + migrations) + data demo. Impor ke database kosong bernama 'tiketin'.
-- Alternatif yang disarankan: php spark migrate && php spark db:seed DatabaseSeeder
-- Semua akun demo: password = password123

/*M!999999\- enable the sandbox mode */ 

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
DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `activity` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES
(1,5,'booking.create','Booking TKT-261203-29QMQV dibuat (Rp505.000)','0.0.0.0','2026-12-03 08:13:37'),
(2,NULL,'payment.create','Pembayaran PAY-261203081337-B5A24C (va_bca) untuk booking TKT-261203-29QMQV','0.0.0.0','2026-12-03 08:13:37'),
(3,5,'payment.paid','Booking TKT-261203-29QMQV lunas, 2 e-ticket diterbitkan','0.0.0.0','2026-12-03 08:13:37'),
(4,6,'booking.create','Booking TKT-261203-UM2J5D dibuat (Rp80.000)','0.0.0.0','2026-12-03 08:13:37'),
(5,NULL,'payment.create','Pembayaran PAY-261203081337-47E443 (qris) untuk booking TKT-261203-UM2J5D','0.0.0.0','2026-12-03 08:13:37'),
(6,6,'payment.paid','Booking TKT-261203-UM2J5D lunas, 1 e-ticket diterbitkan','0.0.0.0','2026-12-03 08:13:37'),
(7,6,'booking.create','Booking TKT-261203-TTFTMD dibuat (Rp605.000)','0.0.0.0','2026-12-03 08:13:37'),
(8,NULL,'payment.create','Pembayaran PAY-261203081337-86B2D5 (ewallet) untuk booking TKT-261203-TTFTMD','0.0.0.0','2026-12-03 08:13:37'),
(9,6,'payment.paid','Booking TKT-261203-TTFTMD lunas, 3 e-ticket diterbitkan','0.0.0.0','2026-12-03 08:13:37'),
(10,5,'booking.create','Booking TKT-261203-DXSEEN dibuat (Rp55.000)','0.0.0.0','2026-12-03 08:13:37');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `booking_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(10) unsigned NOT NULL,
  `ticket_category_id` int(10) unsigned NOT NULL,
  `ticket_name` varchar(100) NOT NULL COMMENT 'snapshot nama kategori',
  `quantity` int(10) unsigned NOT NULL,
  `unit_price` decimal(12,2) NOT NULL COMMENT 'snapshot harga',
  `subtotal` decimal(12,2) NOT NULL,
  `attendees` text DEFAULT NULL COMMENT 'JSON data peserta',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_id` (`booking_id`),
  KEY `ticket_category_id` (`ticket_category_id`),
  CONSTRAINT `booking_items_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `booking_items_ticket_category_id_foreign` FOREIGN KEY (`ticket_category_id`) REFERENCES `ticket_categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `booking_items` WRITE;
/*!40000 ALTER TABLE `booking_items` DISABLE KEYS */;
INSERT INTO `booking_items` VALUES
(1,1,3,'VIP',2,250000.00,500000.00,'[{\"name\":\"Andi Pratama\"},{\"name\":\"Rina Lestari\",\"email\":\"rina@example.com\"}]','2026-12-03 08:13:37'),
(2,2,4,'Pelajar/Mahasiswa',1,75000.00,75000.00,'[]','2026-12-03 08:13:37'),
(3,3,2,'Regular',3,200000.00,600000.00,'[]','2026-12-03 08:13:37'),
(4,4,8,'Daily Pass',2,25000.00,50000.00,'[]','2026-12-03 08:13:37');
/*!40000 ALTER TABLE `booking_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(30) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `event_id` int(10) unsigned NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `booking_date` datetime NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `admin_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','paid','expired','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `expired_at` datetime NOT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_code` (`booking_code`),
  KEY `user_id` (`user_id`),
  KEY `event_id` (`event_id`),
  KEY `status_expired_at` (`status`,`expired_at`),
  CONSTRAINT `bookings_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES
(1,'TKT-261203-29QMQV',5,1,'Andi Pratama','customer@tiketin.test','081200000005','2026-12-03 08:13:37',500000.00,5000.00,0.00,505000.00,'paid','2026-12-03 08:28:37','2026-12-03 08:13:37','2026-12-03 08:13:37','2026-12-03 08:13:37'),
(2,'TKT-261203-UM2J5D',6,2,'Siti Rahma','siti@tiketin.test','081200000006','2026-12-03 08:13:37',75000.00,5000.00,0.00,80000.00,'paid','2026-12-03 08:28:37','2026-11-30 08:13:37','2026-11-30 08:13:37','2026-12-03 08:13:37'),
(3,'TKT-261203-TTFTMD',6,1,'Siti Rahma','siti@tiketin.test','081200000006','2026-12-03 08:13:37',600000.00,5000.00,0.00,605000.00,'paid','2026-12-03 08:28:37','2026-12-02 08:13:37','2026-12-02 08:13:37','2026-12-03 08:13:37'),
(4,'TKT-261203-DXSEEN',5,4,'Andi Pratama','customer@tiketin.test','081200000005','2026-12-03 08:13:37',50000.00,5000.00,0.00,55000.00,'pending','2026-12-03 08:28:37',NULL,'2026-12-03 08:13:37','2026-12-03 08:13:37');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `check_ins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `check_ins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `e_ticket_id` int(10) unsigned DEFAULT NULL,
  `event_id` int(10) unsigned NOT NULL,
  `officer_id` int(10) unsigned NOT NULL,
  `scanned_token` varchar(100) DEFAULT NULL,
  `checkin_time` datetime NOT NULL,
  `status` enum('success','rejected') NOT NULL DEFAULT 'success',
  `message` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `check_ins_officer_id_foreign` (`officer_id`),
  KEY `e_ticket_id` (`e_ticket_id`),
  KEY `event_id_status` (`event_id`,`status`),
  CONSTRAINT `check_ins_e_ticket_id_foreign` FOREIGN KEY (`e_ticket_id`) REFERENCES `e_tickets` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `check_ins_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `check_ins_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `check_ins` WRITE;
/*!40000 ALTER TABLE `check_ins` DISABLE KEYS */;
/*!40000 ALTER TABLE `check_ins` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `e_tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `e_tickets` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `booking_item_id` int(10) unsigned NOT NULL,
  `ticket_code` varchar(30) NOT NULL,
  `attendee_name` varchar(100) NOT NULL,
  `attendee_email` varchar(150) DEFAULT NULL,
  `qr_token` varchar(64) NOT NULL,
  `status` enum('valid','used','cancelled') NOT NULL DEFAULT 'valid',
  `issued_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_code` (`ticket_code`),
  UNIQUE KEY `qr_token` (`qr_token`),
  KEY `booking_item_id` (`booking_item_id`),
  CONSTRAINT `e_tickets_booking_item_id_foreign` FOREIGN KEY (`booking_item_id`) REFERENCES `booking_items` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `e_tickets` WRITE;
/*!40000 ALTER TABLE `e_tickets` DISABLE KEYS */;
INSERT INTO `e_tickets` VALUES
(1,1,'ET-A9721D92D7','Andi Pratama','customer@tiketin.test','0198f290cc570dcc84a4e88e03402bbc3c53aa29','valid','2026-12-03 08:13:37',NULL),
(2,1,'ET-710EC79F72','Rina Lestari','rina@example.com','3d22fcf6615dd07f971ffe7ed99f5415b52cc29a','valid','2026-12-03 08:13:37',NULL),
(3,2,'ET-0E323A41B2','Siti Rahma','siti@tiketin.test','200140ba767615e1574f24c4e3fa87b8008f1d84','valid','2026-12-03 08:13:37',NULL),
(4,3,'ET-141C837FA1','Siti Rahma','siti@tiketin.test','991815503fe249bf8139fd8c688e6faed09dda41','valid','2026-12-03 08:13:37',NULL),
(5,3,'ET-1DD3213F0B','Siti Rahma','siti@tiketin.test','4a90b89481ce694ac6a6bca41873e3d7352a1a38','valid','2026-12-03 08:13:37',NULL),
(6,3,'ET-DACAC25125','Siti Rahma','siti@tiketin.test','82dadeee380252afc331fff6365aa8d71ff209d0','valid','2026-12-03 08:13:37',NULL);
/*!40000 ALTER TABLE `e_tickets` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `event_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `event_categories` WRITE;
/*!40000 ALTER TABLE `event_categories` DISABLE KEYS */;
INSERT INTO `event_categories` VALUES
(1,'Seminar & Workshop','seminar-workshop','bi-easel','Seminar, workshop, dan pelatihan','2026-12-03 08:13:37',NULL,NULL),
(2,'Konser & Pertunjukan','konser-pertunjukan','bi-music-note-beamed','Konser musik, teater, dan pertunjukan','2026-12-03 08:13:37',NULL,NULL),
(3,'Pendidikan','pendidikan','bi-mortarboard','Kegiatan pendidikan dan akademik','2026-12-03 08:13:37',NULL,NULL),
(4,'Festival & Pameran','festival-pameran','bi-balloon','Festival, expo, dan pameran','2026-12-03 08:13:37',NULL,NULL),
(5,'Komunitas','komunitas','bi-people','Meetup dan kegiatan komunitas','2026-12-03 08:13:37',NULL,NULL);
/*!40000 ALTER TABLE `event_categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `event_officers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_officers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` int(10) unsigned NOT NULL,
  `officer_id` int(10) unsigned NOT NULL,
  `assigned_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_id_officer_id` (`event_id`,`officer_id`),
  KEY `event_officers_officer_id_foreign` (`officer_id`),
  CONSTRAINT `event_officers_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `event_officers_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `event_officers` WRITE;
/*!40000 ALTER TABLE `event_officers` DISABLE KEYS */;
INSERT INTO `event_officers` VALUES
(1,1,4,'2026-12-03 08:13:37'),
(2,2,4,'2026-12-03 08:13:37'),
(3,5,4,'2026-12-03 08:13:37');
/*!40000 ALTER TABLE `event_officers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `organizer_id` int(10) unsigned NOT NULL,
  `category_id` int(10) unsigned NOT NULL,
  `event_name` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `description` text DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time DEFAULT NULL,
  `venue` varchar(200) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `status` enum('draft','pending','published','archived','cancelled') NOT NULL DEFAULT 'draft',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `organizer_id` (`organizer_id`),
  KEY `category_id` (`category_id`),
  KEY `status_event_date` (`status`,`event_date`),
  CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `events_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES
(1,2,2,'Konser Harmoni Nusantara 2027','konser-harmoni-nusantara-2027','Malam penuh musik dari musisi lintas generasi Indonesia. Nikmati penampilan orkestra, band, dan penyanyi solo dengan tata cahaya spektakuler.',NULL,'2027-01-02','19:00:00','23:00:00','Istora Senayan','Jl. Pintu Satu Senayan, Gelora, Tanah Abang, Jakarta Pusat','Jakarta','published','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(2,2,1,'Workshop Laravel & CodeIgniter untuk Pemula','workshop-php-framework-pemula','Workshop praktik membangun aplikasi web dengan framework PHP modern. Peserta membawa laptop sendiri. Termasuk sertifikat, makan siang, dan materi.',NULL,'2026-12-17','09:00:00','16:00:00','Gedung Cyber Lt. 3','Jl. Kuningan Barat No. 8, Jakarta Selatan','Jakarta','published','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(3,3,3,'Seminar Nasional Pendidikan Digital','seminar-nasional-pendidikan-digital','Seminar nasional yang membahas transformasi pendidikan di era kecerdasan buatan bersama akademisi dan praktisi.',NULL,'2026-12-24','08:00:00','15:00:00','Auditorium Universitas Gadjah Mada','Bulaksumur, Sleman, D.I. Yogyakarta','Yogyakarta','published','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(4,2,4,'Festival Kuliner & Kriya Bandung','festival-kuliner-kriya-bandung','Festival tiga hari yang menghadirkan lebih dari 150 tenant kuliner dan kriya lokal, live music, dan workshop kerajinan.',NULL,'2027-01-17','10:00:00','22:00:00','Lapangan Gasibu','Jl. Diponegoro, Citarum, Bandung Wetan, Kota Bandung','Bandung','published','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(5,3,5,'Meetup Komunitas Developer Surabaya','meetup-developer-surabaya','Meetup bulanan komunitas developer: lightning talk, networking, dan sesi tanya jawab.',NULL,'2026-12-13','18:30:00','21:30:00','Coworking Space Koridor','Jl. Tunjungan No. 1-3, Genteng, Surabaya','Surabaya','published','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(6,2,1,'Seminar UI/UX Design Fundamental','seminar-ui-ux-design-fundamental','Belajar dasar riset pengguna, wireframing, dan prototyping bersama desainer produk berpengalaman.',NULL,'2027-02-01','13:00:00','17:00:00','Hotel Santika','Jl. Pandanaran No. 116, Semarang','Semarang','published','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(7,3,5,'Hackathon Kampus 2027','hackathon-kampus-2027','Kompetisi membangun produk digital selama 24 jam.',NULL,'2027-02-16','08:00:00','20:00:00','Gedung Serbaguna ITS','Kampus ITS Sukolilo, Surabaya','Surabaya','pending','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL);
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(14,'2026-12-03-000001','App\\Database\\Migrations\\CreateRoles','default','App',1796260417,1),
(15,'2026-12-03-000002','App\\Database\\Migrations\\CreateUsers','default','App',1796260417,1),
(16,'2026-12-03-000003','App\\Database\\Migrations\\CreateEventCategories','default','App',1796260417,1),
(17,'2026-12-03-000004','App\\Database\\Migrations\\CreateEvents','default','App',1796260417,1),
(18,'2026-12-03-000005','App\\Database\\Migrations\\CreateTicketCategories','default','App',1796260417,1),
(19,'2026-12-03-000006','App\\Database\\Migrations\\CreateBookings','default','App',1796260417,1),
(20,'2026-12-03-000007','App\\Database\\Migrations\\CreateBookingItems','default','App',1796260417,1),
(21,'2026-12-03-000008','App\\Database\\Migrations\\CreatePayments','default','App',1796260417,1),
(22,'2026-12-03-000009','App\\Database\\Migrations\\CreateETickets','default','App',1796260417,1),
(23,'2026-12-03-000010','App\\Database\\Migrations\\CreateCheckIns','default','App',1796260417,1),
(24,'2026-12-03-000011','App\\Database\\Migrations\\CreatePaymentLogs','default','App',1796260417,1),
(25,'2026-12-03-000012','App\\Database\\Migrations\\CreateActivityLogs','default','App',1796260417,1),
(26,'2026-12-03-000013','App\\Database\\Migrations\\CreateEventOfficers','default','App',1796260417,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payment_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `payment_id` int(10) unsigned DEFAULT NULL,
  `gateway_event_id` varchar(100) DEFAULT NULL,
  `payload` text DEFAULT NULL,
  `signature_valid` tinyint(1) NOT NULL DEFAULT 0,
  `result` varchar(255) DEFAULT NULL,
  `processed_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_id` (`payment_id`),
  KEY `gateway_event_id` (`gateway_event_id`),
  CONSTRAINT `payment_logs_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payment_logs` WRITE;
/*!40000 ALTER TABLE `payment_logs` DISABLE KEYS */;
INSERT INTO `payment_logs` VALUES
(1,1,'evt_e132012dc49e1bd7','{\"event_id\":\"evt_e132012dc49e1bd7\",\"reference\":\"PAY-261203081337-B5A24C\",\"status\":\"paid\",\"amount\":505000,\"method\":\"va_bca\",\"timestamp\":\"2026-12-03T08:13:37+07:00\"}',1,'processed: paid, 2 tickets issued','2026-12-03 08:13:37'),
(2,2,'evt_ec9cfa546f8a9cd0','{\"event_id\":\"evt_ec9cfa546f8a9cd0\",\"reference\":\"PAY-261203081337-47E443\",\"status\":\"paid\",\"amount\":80000,\"method\":\"qris\",\"timestamp\":\"2026-12-03T08:13:37+07:00\"}',1,'processed: paid, 1 tickets issued','2026-12-03 08:13:37'),
(3,3,'evt_37346182ff45c6fb','{\"event_id\":\"evt_37346182ff45c6fb\",\"reference\":\"PAY-261203081337-86B2D5\",\"status\":\"paid\",\"amount\":605000,\"method\":\"ewallet\",\"timestamp\":\"2026-12-03T08:13:37+07:00\"}',1,'processed: paid, 3 tickets issued','2026-12-03 08:13:37');
/*!40000 ALTER TABLE `payment_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(10) unsigned NOT NULL,
  `payment_reference` varchar(60) NOT NULL,
  `payment_method` varchar(30) NOT NULL,
  `payment_code` varchar(100) DEFAULT NULL COMMENT 'nomor VA / kode bayar',
  `amount` decimal(12,2) NOT NULL,
  `payment_status` enum('pending','paid','failed','expired','refunded') NOT NULL DEFAULT 'pending',
  `verified_by` int(10) unsigned DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `expired_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_reference` (`payment_reference`),
  KEY `booking_id` (`booking_id`),
  KEY `payment_status` (`payment_status`),
  CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(1,1,'PAY-261203081337-B5A24C','va_bca','393583375243766',505000.00,'paid',NULL,'2026-12-03 08:13:37','2026-12-03 08:28:37','2026-12-03 08:13:37','2026-12-03 08:13:37'),
(2,2,'PAY-261203081337-47E443','qris','QRIS|TIKETIN|PAY-261203081337-47E443|80000',80000.00,'paid',NULL,'2026-12-03 08:13:37','2026-12-03 08:28:37','2026-12-03 08:13:37','2026-12-03 08:13:37'),
(3,3,'PAY-261203081337-86B2D5','ewallet','EW-3786254447',605000.00,'paid',NULL,'2026-12-03 08:13:37','2026-12-03 08:28:37','2026-12-03 08:13:37','2026-12-03 08:13:37');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `role_name` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES
(1,'admin','Super Admin - akses penuh','2026-12-03 08:13:37',NULL),
(2,'organizer','Event Organizer - kelola acara miliknya','2026-12-03 08:13:37',NULL),
(3,'officer','Ticket Officer - validasi QR / check-in','2026-12-03 08:13:37',NULL),
(4,'customer','Customer - pesan & bayar tiket','2026-12-03 08:13:37',NULL);
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `ticket_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` int(10) unsigned NOT NULL,
  `ticket_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quota` int(10) unsigned NOT NULL DEFAULT 0,
  `reserved_qty` int(10) unsigned NOT NULL DEFAULT 0,
  `sold_qty` int(10) unsigned NOT NULL DEFAULT 0,
  `max_per_order` int(10) unsigned NOT NULL DEFAULT 5,
  `sale_start` datetime NOT NULL,
  `sale_end` datetime NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `event_id` (`event_id`),
  CONSTRAINT `ticket_categories_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ticket_categories` WRITE;
/*!40000 ALTER TABLE `ticket_categories` DISABLE KEYS */;
INSERT INTO `ticket_categories` VALUES
(1,1,'Early Bird',NULL,150000.00,100,0,0,4,'2026-11-26 08:13:37','2027-01-01 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(2,1,'Regular',NULL,200000.00,300,0,3,5,'2026-11-26 08:13:37','2027-01-01 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(3,1,'VIP',NULL,250000.00,50,0,2,2,'2026-11-26 08:13:37','2027-01-01 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(4,2,'Pelajar/Mahasiswa',NULL,75000.00,40,0,1,2,'2026-11-26 08:13:37','2026-12-16 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(5,2,'Umum',NULL,125000.00,40,0,0,3,'2026-11-26 08:13:37','2026-12-16 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(6,3,'Peserta',NULL,50000.00,200,0,0,5,'2026-11-26 08:13:37','2026-12-23 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(7,3,'Peserta + Sertifikat Cetak',NULL,85000.00,100,0,0,5,'2026-11-26 08:13:37','2026-12-23 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(8,4,'Daily Pass',NULL,25000.00,1000,2,0,10,'2026-11-26 08:13:37','2027-01-16 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(9,4,'3-Day Pass',NULL,60000.00,300,0,0,5,'2026-11-26 08:13:37','2027-01-16 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(10,5,'Free Pass',NULL,0.00,80,0,0,1,'2026-11-26 08:13:37','2026-12-12 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(11,5,'Supporter',NULL,50000.00,20,0,0,2,'2026-11-26 08:13:37','2026-12-12 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(12,6,'Regular',NULL,100000.00,120,0,0,4,'2026-11-26 08:13:37','2027-01-31 23:59:59','active','2026-12-03 08:13:37','2026-12-03 08:13:37',NULL);
/*!40000 ALTER TABLE `ticket_categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(10) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires_at` datetime DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  KEY `reset_token` (`reset_token`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,1,'Super Admin','admin@tiketin.test','$2y$10$UabXwDOx9Qpdcxt4n1vUkeWMdQRydPe1J5K5fOgprJakY7Eun.726','081200000001','active',NULL,NULL,NULL,'2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(2,2,'Nusantara Event Organizer','organizer@tiketin.test','$2y$10$UabXwDOx9Qpdcxt4n1vUkeWMdQRydPe1J5K5fOgprJakY7Eun.726','081200000002','active',NULL,NULL,NULL,'2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(3,2,'Kampus Kreatif EO','organizer2@tiketin.test','$2y$10$UabXwDOx9Qpdcxt4n1vUkeWMdQRydPe1J5K5fOgprJakY7Eun.726','081200000003','active',NULL,NULL,NULL,'2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(4,3,'Budi Petugas','officer@tiketin.test','$2y$10$UabXwDOx9Qpdcxt4n1vUkeWMdQRydPe1J5K5fOgprJakY7Eun.726','081200000004','active',NULL,NULL,NULL,'2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(5,4,'Andi Pratama','customer@tiketin.test','$2y$10$UabXwDOx9Qpdcxt4n1vUkeWMdQRydPe1J5K5fOgprJakY7Eun.726','081200000005','active',NULL,NULL,NULL,'2026-12-03 08:13:37','2026-12-03 08:13:37',NULL),
(6,4,'Siti Rahma','siti@tiketin.test','$2y$10$UabXwDOx9Qpdcxt4n1vUkeWMdQRydPe1J5K5fOgprJakY7Eun.726','081200000006','active',NULL,NULL,NULL,'2026-12-03 08:13:37','2026-12-03 08:13:37',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

