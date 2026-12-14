-- MariaDB dump 10.19  Distrib 10.4.28-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: money-changer
-- ------------------------------------------------------
-- Server version	10.4.28-MariaDB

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel_cache_api.rates.v1','s:4299:\"[{\"id\":1,\"MATA_UANG\":\"AMERIKA\",\"PECAHAN\":\"100\",\"BELI\":\"17650.00\",\"JUAL\":\"17960.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":2,\"MATA_UANG\":\"AMERIKA\",\"PECAHAN\":\"100 - 50\",\"BELI\":\"17550.00\",\"JUAL\":\"17930.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":3,\"MATA_UANG\":\"AMERIKA\",\"PECAHAN\":\"20 - 5\",\"BELI\":\"17400.00\",\"JUAL\":\"17910.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":4,\"MATA_UANG\":\"EURO\",\"PECAHAN\":\"500 - 50\",\"BELI\":\"20140.00\",\"JUAL\":\"20435.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":5,\"MATA_UANG\":\"INGGRIS\",\"PECAHAN\":\"50 - 20\",\"BELI\":\"23385.00\",\"JUAL\":\"23910.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":6,\"MATA_UANG\":\"SWISS\",\"PECAHAN\":\"100 - 50\",\"BELI\":\"21365.00\",\"JUAL\":\"21900.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":7,\"MATA_UANG\":\"AUSTRALIA\",\"PECAHAN\":\"100 - 50\",\"BELI\":\"12440.00\",\"JUAL\":\"12700.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":8,\"MATA_UANG\":\"KOREA SELATAN\",\"PECAHAN\":\"50000\",\"BELI\":\"13.00\",\"JUAL\":\"13.50\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":9,\"MATA_UANG\":\"JEPANG\",\"PECAHAN\":\"10000\",\"BELI\":\"112.70\",\"JUAL\":\"115.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":10,\"MATA_UANG\":\"THAILAND\",\"PECAHAN\":\"1000 - 500\",\"BELI\":\"535.00\",\"JUAL\":\"544.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":11,\"MATA_UANG\":\"SINGAPURA\",\"PECAHAN\":\"100 - 50\",\"BELI\":\"13900.00\",\"JUAL\":\"14050.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":12,\"MATA_UANG\":\"MALAYSIA\",\"PECAHAN\":\"100 - 50\",\"BELI\":\"4330.00\",\"JUAL\":\"4430.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":13,\"MATA_UANG\":\"CHINA\",\"PECAHAN\":\"100\",\"BELI\":\"2661.00\",\"JUAL\":\"2700.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":14,\"MATA_UANG\":\"HONGKONG\",\"PECAHAN\":\"1000 - 500\",\"BELI\":\"2260.00\",\"JUAL\":\"2299.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":15,\"MATA_UANG\":\"BRUNEI\",\"PECAHAN\":\"100 - 50\",\"BELI\":\"13740.00\",\"JUAL\":\"14005.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":16,\"MATA_UANG\":\"TAIWAN\",\"PECAHAN\":\"1000 - 500\",\"BELI\":\"546.00\",\"JUAL\":\"556.75\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":17,\"MATA_UANG\":\"FILIPINA\",\"PECAHAN\":\"1000 - 500\",\"BELI\":\"266.00\",\"JUAL\":\"302.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":18,\"MATA_UANG\":\"TURKI\",\"PECAHAN\":\"100 - 5\",\"BELI\":\"361.00\",\"JUAL\":\"406.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":19,\"MATA_UANG\":\"VIETNAM\",\"PECAHAN\":\"500.000\",\"BELI\":\"0.69\",\"JUAL\":\"0.73\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":20,\"MATA_UANG\":\"UNI EMIRAT\",\"PECAHAN\":\"1000 - 50\",\"BELI\":\"4710.00\",\"JUAL\":\"4860.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":21,\"MATA_UANG\":\"ARAB SAUDI\",\"PECAHAN\":\"500\",\"BELI\":\"4680.00\",\"JUAL\":\"4780.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":22,\"MATA_UANG\":\"ARAB SAUDI\",\"PECAHAN\":\"100\",\"BELI\":\"4750.00\",\"JUAL\":\"4870.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":23,\"MATA_UANG\":\"ARAB SAUDI\",\"PECAHAN\":\"50\",\"BELI\":\"4750.00\",\"JUAL\":\"4895.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":24,\"MATA_UANG\":\"ARAB SAUDI\",\"PECAHAN\":\"20 - 10\",\"BELI\":\"4790.00\",\"JUAL\":\"5045.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"},{\"id\":25,\"MATA_UANG\":\"ARAB SAUDI\",\"PECAHAN\":\"5\",\"BELI\":\"4790.00\",\"JUAL\":\"5045.00\",\"created_at\":\"2026-10-12T11:06:40.000000Z\",\"updated_at\":\"2026-10-12T11:06:40.000000Z\"}]\";',1792835299);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `currencies`
--

DROP TABLE IF EXISTS `currencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `currencies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `currencies_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `currencies`
--

LOCK TABLES `currencies` WRITE;
/*!40000 ALTER TABLE `currencies` DISABLE KEYS */;
INSERT INTO `currencies` VALUES (1,'USD','Pecahan USD','2026-09-22 05:14:54','2026-09-22 05:14:54'),(2,'USDC','Pecahan USDC','2026-09-22 05:14:54','2026-09-22 05:14:54'),(3,'USDK','Pecahan USDK','2026-09-22 05:14:54','2026-09-22 05:14:54'),(4,'USDst','Pecahan USDst','2026-09-22 05:14:54','2026-09-22 05:14:54'),(5,'EURO','Pecahan EURO','2026-09-22 05:14:54','2026-09-22 05:14:54'),(6,'GBP','Pecahan GBP','2026-09-22 05:14:54','2026-09-22 05:14:54'),(7,'CHF','Pecahan CHF','2026-09-22 05:14:54','2026-09-22 05:14:54'),(8,'AUD','Pecahan AUD','2026-09-22 05:14:54','2026-09-22 05:14:54'),(9,'KRW','Pecahan KRW','2026-09-22 05:14:54','2026-09-22 05:14:54'),(10,'JPY','Pecahan JPY','2026-09-22 05:14:54','2026-09-22 05:14:54'),(11,'THB','Pecahan THB','2026-09-22 05:14:54','2026-09-22 05:14:54'),(12,'THBk','Pecahan THBk','2026-09-22 05:14:54','2026-09-22 05:14:54'),(13,'SGD','Pecahan SGD','2026-09-22 05:14:54','2026-09-22 05:14:54'),(14,'SGDk','Pecahan SGDk','2026-09-22 05:14:54','2026-09-22 05:14:54'),(15,'MYR','Pecahan MYR','2026-09-22 05:14:54','2026-09-22 05:14:54'),(16,'MYRk','Pecahan MYRk','2026-09-22 05:14:54','2026-09-22 05:14:54'),(17,'CNY','Pecahan CNY','2026-09-22 05:14:54','2026-09-22 05:14:54'),(18,'CNYk','Pecahan CNYk','2026-09-22 05:14:55','2026-09-22 05:14:55'),(19,'HKD','Pecahan HKD','2026-09-22 05:14:55','2026-09-22 05:14:55'),(20,'HKDk','Pecahan HKDk','2026-09-22 05:14:55','2026-09-22 05:14:55'),(21,'BND','Pecahan BND','2026-09-22 05:14:55','2026-09-22 05:14:55'),(22,'BNDk','Pecahan BNDk','2026-09-22 05:14:55','2026-09-22 05:14:55'),(23,'TWD','Pecahan TWD','2026-09-22 05:14:55','2026-09-22 05:14:55'),(24,'TWDk','Pecahan TWDk','2026-09-22 05:14:55','2026-09-22 05:14:55'),(25,'PHP','Pecahan PHP','2026-09-22 05:14:55','2026-09-22 05:14:55'),(26,'PHPk','Pecahan PHPk','2026-09-22 05:14:55','2026-09-22 05:14:55'),(27,'TURKI','Pecahan TURKI','2026-09-22 05:14:55','2026-09-22 05:14:55'),(28,'VND','Pecahan VND','2026-09-22 05:14:55','2026-09-22 05:14:55'),(29,'AED','Pecahan AED','2026-09-22 05:14:55','2026-09-22 05:14:55'),(30,'AEDk','Pecahan AEDk','2026-09-22 05:14:55','2026-09-22 05:14:55'),(31,'SAR500','Pecahan SAR500','2026-09-22 05:14:55','2026-09-22 05:14:55'),(32,'SAR100','Pecahan SAR100','2026-09-22 05:14:55','2026-09-22 05:14:55'),(33,'SAR50','Pecahan SAR50','2026-09-22 05:14:55','2026-09-22 05:14:55'),(34,'SAR10','Pecahan SAR10','2026-09-22 05:14:55','2026-09-22 05:14:55'),(35,'SAR5','Pecahan SAR5','2026-09-22 05:14:55','2026-09-22 05:14:55'),(36,'SAR1','Pecahan SAR1','2026-09-22 05:14:55','2026-09-22 05:14:55'),(37,'TRY','Turki Lira','2026-10-12 11:20:53','2026-10-12 11:20:53');
/*!40000 ALTER TABLE `currencies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_07_10_023930_create_uploads_table',1),(5,'2026_08_22_192652_make_email_nullable_in_users_table',1),(6,'2026_08_23_141842_update_users_table_for_customer_data',1),(7,'2026_08_24_201346_create_orders_table',1),(8,'2026_08_28_202911_create_order_items_table',1),(9,'2026_08_28_203037_update_orders_table_for_pickup_and_multi_items',1),(10,'2026_09_01_160200_remove_delivery_fields_from_orders_table',1),(11,'2026_09_04_073622_create_rate_histories_table',1),(12,'2026_09_05_000001_add_role_to_users_table',2),(13,'2026_09_05_000002_create_currencies_table',2),(14,'2026_09_05_000003_create_stocks_table',2),(15,'2026_09_05_000004_create_transactions_table',2),(16,'2026_09_22_000001_fix_currency_column_length_in_orders_and_order_items',3),(17,'2026_10_25_110208_add_status_and_pickup_to_orders_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `transaction_type` varchar(10) NOT NULL,
  `currency` varchar(50) NOT NULL,
  `pecahan` varchar(50) DEFAULT NULL,
  `amount` decimal(18,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,'buy','AMERIKA',NULL,50.00,'2026-10-12 11:14:44','2026-10-12 11:14:44'),(2,2,'buy','HONGKONG',NULL,100.00,'2026-10-25 03:52:28','2026-10-25 03:52:28'),(3,2,'buy','MALAYSIA',NULL,100.00,'2026-10-25 03:52:28','2026-10-25 03:52:28');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `pickup_location` varchar(255) NOT NULL DEFAULT 'Kantor Tanjung Karang',
  `transaction_type` varchar(10) DEFAULT NULL,
  `currency` varchar(50) DEFAULT NULL,
  `amount` decimal(18,2) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `picked_up_at` timestamp NULL DEFAULT NULL,
  `confirmed_by` bigint(20) unsigned DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_confirmed_by_foreign` (`confirmed_by`),
  CONSTRAINT `orders_confirmed_by_foreign` FOREIGN KEY (`confirmed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,3,'Kantor Tanjung Karang','buy','AMERIKA',50.00,'pending',NULL,NULL,'Diambil oleh pemesan langsung','2026-10-12 11:14:44','2026-10-25 04:26:32'),(2,5,'Kantor Tanjung Karang','multi','MULTI',200.00,'pending',NULL,NULL,NULL,'2026-10-25 03:52:28','2026-10-25 03:52:28');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rate_histories`
--

DROP TABLE IF EXISTS `rate_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rate_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mata_uang` varchar(255) NOT NULL,
  `pecahan` varchar(255) NOT NULL,
  `beli` decimal(10,2) NOT NULL,
  `jual` decimal(10,2) NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_rate_history` (`mata_uang`,`pecahan`,`tanggal`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rate_histories`
--

LOCK TABLES `rate_histories` WRITE;
/*!40000 ALTER TABLE `rate_histories` DISABLE KEYS */;
INSERT INTO `rate_histories` VALUES (1,'AMERIKA','100',17650.00,17960.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(2,'AMERIKA','100 - 50',17550.00,17930.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(3,'AMERIKA','20 - 5',17400.00,17910.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(4,'EURO','500 - 50',20140.00,20435.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(5,'INGGRIS','50 - 20',23385.00,23910.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(6,'SWISS','100 - 50',21365.00,21900.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(7,'AUSTRALIA','100 - 50',12440.00,12700.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(8,'KOREA SELATAN','50000',13.00,13.50,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(9,'JEPANG','10000',112.70,115.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(10,'THAILAND','1000 - 500',535.00,544.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(11,'SINGAPURA','100 - 50',13900.00,14050.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(12,'MALAYSIA','100 - 50',4330.00,4430.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(13,'CHINA','100',2661.00,2700.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(14,'HONGKONG','1000 - 500',2260.00,2299.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(15,'BRUNEI','100 - 50',13740.00,14005.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(16,'TAIWAN','1000 - 500',546.00,556.75,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(17,'FILIPINA','1000 - 500',266.00,302.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(18,'TURKI','100 - 5',361.00,406.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(19,'VIETNAM','500.000',0.69,0.73,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(20,'UNI EMIRAT','1000 - 50',4710.00,4860.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(21,'ARAB SAUDI','500',4680.00,4780.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(22,'ARAB SAUDI','100',4750.00,4870.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(23,'ARAB SAUDI','50',4750.00,4895.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(24,'ARAB SAUDI','20 - 10',4790.00,5045.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40'),(25,'ARAB SAUDI','5',4790.00,5045.00,'2026-10-12','2026-10-12 11:06:40','2026-10-12 11:06:40');
/*!40000 ALTER TABLE `rate_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('5KLoKY7MgBHEp1s0YrujF0moW7yvpowWDUccjoUE',1,'127.0.0.1','Symfony','YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJ2ZDFkWmtJZ3B4VFNIamZXRnQwTUpSRDZFNjBUcG00djNkTWpVN3Q5IjtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozODoiaHR0cDovL2xvY2FsaG9zdC9hZG1pbi9wZW1lc2FuYW4tdmFsYXMiO3M6NToicm91dGUiO3M6MTg6ImFkbWluLm9yZGVycy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1792902882),('7awg87lBSsG5sZGX364vrGZ496Lz25zL2DQR1IUX',3,'127.0.0.1','Symfony','YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO3M6NjoiX3Rva2VuIjtzOjQwOiI5MXl2NUU3NGR1RnhXTTZFQzNIV3FKczZJVmNYRG41V09qZWZGWDdxIjtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMjoiaHR0cDovL2xvY2FsaG9zdC9hZG1pbiI7czo1OiJyb3V0ZSI7czoxMToiYWRtaW4uaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1792904081),('qYn8rtBYQcKqKUD5siLEyEu6wLSlFNg8da1Dh9RQ',1,'127.0.0.1','Symfony','YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJMS2pJQmI3bzhkQjZ4MFZLMVN1YWIxV2N5ZTZDbHpldTZQSlVId1dqIjtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo0NjoiaHR0cDovL2xvY2FsaG9zdC9hZG1pbi9wZW1lc2FuYW4tdmFsYXMvMS9wcmludCI7czo1OiJyb3V0ZSI7czoxODoiYWRtaW4ub3JkZXJzLnByaW50Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1792902921),('T10m3PcQDg26MJfOW6Pr0V70r0C1GGNGhDw1fewp',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiN0dOWVJubnk2cXFjSWhrVmZSN0VlQ2owTmN5a2NiY1pRZWhlWGZ4YiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==',1792906468),('vLHNi8WZgCrNIlRjFrSOu8F5xUPKhF9GYGbRYj8M',1,'127.0.0.1','Symfony','YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJBaFFyTW1JdjNSaG5XNFVVVXdZUnA1bG5kWW10YmdUdkE3S3cxcEJLIjtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozODoiaHR0cDovL2xvY2FsaG9zdC9hZG1pbi9wZW1lc2FuYW4tdmFsYXMiO3M6NToicm91dGUiO3M6MTg6ImFkbWluLm9yZGVycy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1792902921),('wFBr4gRngb041f4RgbOJpZ7xbYpjYYW9gT2BC3oN',5,'127.0.0.1','Symfony','YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo1O3M6NjoiX3Rva2VuIjtzOjQwOiJjYUxrRVhyYnJpN3ZKd1ZSd2o1bmRtczF2RWY0QkZ6OHJaWlgzNWFQIjtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo0MDoiaHR0cDovL2xvY2FsaG9zdC9wZW1lc2FuYW4tdmFsYXMvcGVzYW5hbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIub3JkZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1792902882);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stocks`
--

DROP TABLE IF EXISTS `stocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stocks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `currency_id` bigint(20) unsigned NOT NULL,
  `amount` bigint(20) NOT NULL DEFAULT 0,
  `avg_cost` decimal(20,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stocks_currency_id_foreign` (`currency_id`),
  CONSTRAINT `stocks_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stocks`
--

LOCK TABLES `stocks` WRITE;
/*!40000 ALTER TABLE `stocks` DISABLE KEYS */;
INSERT INTO `stocks` VALUES (1,1,0,0.00,'2026-09-22 05:14:54','2026-10-20 02:22:56'),(2,2,6000,16067.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(3,3,6000,16067.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(4,4,6000,16067.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(5,5,6000,17062.00,'2026-09-22 05:14:54','2026-10-12 11:22:12'),(6,6,6000,20567.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(7,7,6000,18067.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(8,8,6500,10831.00,'2026-09-22 05:14:54','2026-10-12 11:17:50'),(9,9,170000,12.00,'2026-09-22 05:14:54','2026-10-12 11:17:50'),(10,10,120000,101.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(11,11,6000,497.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(12,12,6000,497.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(13,13,6000,11867.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(14,14,6000,11867.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(15,15,6000,3467.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(16,16,6000,3467.00,'2026-09-22 05:14:54','2026-09-22 05:14:54'),(17,17,6000,2267.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(18,18,6000,2267.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(19,19,6000,2117.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(20,20,6000,2117.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(21,21,6000,11867.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(22,22,6000,11867.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(23,23,6000,557.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(24,24,6000,557.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(25,25,6000,337.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(26,26,6000,337.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(27,27,1000,590.00,'2026-09-22 05:14:55','2026-09-22 05:16:38'),(28,28,120000,2.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(29,29,6000,4417.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(30,30,6000,4417.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(31,31,6000,4317.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(32,32,6000,4317.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(33,33,6000,4317.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(34,34,6000,4317.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(35,35,6000,4317.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(36,36,6000,4317.00,'2026-09-22 05:14:55','2026-09-22 05:14:55'),(37,37,0,0.00,'2026-10-12 11:20:53','2026-10-12 11:20:53');
/*!40000 ALTER TABLE `stocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `receipt_no` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `currency_id` bigint(20) unsigned NOT NULL,
  `type` enum('buy','sell') NOT NULL,
  `amount` bigint(20) NOT NULL,
  `amount_remaining` bigint(20) NOT NULL DEFAULT 0,
  `is_adjustment` tinyint(1) NOT NULL DEFAULT 0,
  `rate` decimal(20,2) NOT NULL,
  `total_idr` bigint(20) NOT NULL,
  `profit` bigint(20) NOT NULL DEFAULT 0,
  `payment_method` varchar(255) NOT NULL DEFAULT 'cash',
  `payment_status` varchar(255) NOT NULL DEFAULT 'success',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transactions_user_id_foreign` (`user_id`),
  KEY `transactions_currency_id_foreign` (`currency_id`),
  KEY `transactions_receipt_no_index` (`receipt_no`),
  CONSTRAINT `transactions_currency_id_foreign` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`),
  CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=116 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES (1,'TRX-20260917-B-001',1,1,'buy',5000,0,0,16000.00,80000000,0,'cash','success','2026-09-17 05:14:54','2026-10-20 02:22:56'),(2,'TRX-20260918-S-001',2,1,'sell',3000,0,0,16200.00,48600000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(3,'TRX-20260920-B2-001',1,1,'buy',4000,0,0,16100.00,64400000,0,'cash','success','2026-09-20 05:14:54','2026-10-20 02:22:56'),(4,'TRX-20260917-B-002',1,2,'buy',5000,2000,0,16000.00,80000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(5,'TRX-20260918-S-002',2,2,'sell',3000,0,0,16200.00,48600000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(6,'TRX-20260920-B2-002',1,2,'buy',4000,4000,0,16100.00,64400000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(7,'TRX-20260917-B-003',1,3,'buy',5000,2000,0,16000.00,80000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(8,'TRX-20260918-S-003',2,3,'sell',3000,0,0,16200.00,48600000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(9,'TRX-20260920-B2-003',1,3,'buy',4000,4000,0,16100.00,64400000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(10,'TRX-20260917-B-004',1,4,'buy',5000,2000,0,16000.00,80000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(11,'TRX-20260918-S-004',2,4,'sell',3000,0,0,16200.00,48600000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(12,'TRX-20260920-B2-004',1,4,'buy',4000,4000,0,16100.00,64400000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(13,'TRX-20260917-B-005',1,5,'buy',5000,1970,0,17000.00,85000000,0,'cash','success','2026-09-17 05:14:54','2026-10-12 11:22:12'),(14,'TRX-20260918-S-005',2,5,'sell',3000,0,0,17200.00,51600000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(15,'TRX-20260920-B2-005',1,5,'buy',4000,4000,0,17100.00,68400000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(16,'TRX-20260917-B-006',1,6,'buy',5000,2000,0,20500.00,102500000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(17,'TRX-20260918-S-006',2,6,'sell',3000,0,0,20700.00,62100000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(18,'TRX-20260920-B2-006',1,6,'buy',4000,4000,0,20600.00,82400000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(19,'TRX-20260917-B-007',1,7,'buy',5000,2000,0,18000.00,90000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(20,'TRX-20260918-S-007',2,7,'sell',3000,0,0,18200.00,54600000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(21,'TRX-20260920-B2-007',1,7,'buy',4000,4000,0,18100.00,72400000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(22,'TRX-20260917-B-008',1,8,'buy',5000,2000,0,10500.00,52500000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(23,'TRX-20260918-S-008',2,8,'sell',3000,0,0,10700.00,32100000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(24,'TRX-20260920-B2-008',1,8,'buy',4000,4000,0,10600.00,42400000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(25,'TRX-20260917-B-009',1,9,'buy',100000,40000,0,11.00,1100000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(26,'TRX-20260918-S-009',2,9,'sell',60000,0,0,16.00,960000,300000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(27,'TRX-20260920-B2-009',1,9,'buy',80000,80000,0,13.00,1040000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(28,'TRX-20260917-B-010',1,10,'buy',100000,40000,0,100.00,10000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(29,'TRX-20260918-S-010',2,10,'sell',60000,0,0,105.00,6300000,300000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(30,'TRX-20260920-B2-010',1,10,'buy',80000,80000,0,102.00,8160000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(31,'TRX-20260917-B-011',1,11,'buy',5000,2000,0,430.00,2150000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(32,'TRX-20260918-S-011',2,11,'sell',3000,0,0,630.00,1890000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(33,'TRX-20260920-B2-011',1,11,'buy',4000,4000,0,530.00,2120000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(34,'TRX-20260917-B-012',1,12,'buy',5000,2000,0,430.00,2150000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(35,'TRX-20260918-S-012',2,12,'sell',3000,0,0,630.00,1890000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(36,'TRX-20260920-B2-012',1,12,'buy',4000,4000,0,530.00,2120000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(37,'TRX-20260917-B-013',1,13,'buy',5000,2000,0,11800.00,59000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(38,'TRX-20260918-S-013',2,13,'sell',3000,0,0,12000.00,36000000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(39,'TRX-20260920-B2-013',1,13,'buy',4000,4000,0,11900.00,47600000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(40,'TRX-20260917-B-014',1,14,'buy',5000,2000,0,11800.00,59000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(41,'TRX-20260918-S-014',2,14,'sell',3000,0,0,12000.00,36000000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(42,'TRX-20260920-B2-014',1,14,'buy',4000,4000,0,11900.00,47600000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(43,'TRX-20260917-B-015',1,15,'buy',5000,2000,0,3400.00,17000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(44,'TRX-20260918-S-015',2,15,'sell',3000,0,0,3600.00,10800000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(45,'TRX-20260920-B2-015',1,15,'buy',4000,4000,0,3500.00,14000000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(46,'TRX-20260917-B-016',1,16,'buy',5000,2000,0,3400.00,17000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(47,'TRX-20260918-S-016',2,16,'sell',3000,0,0,3600.00,10800000,600000,'cash','success','2026-09-18 05:14:54','2026-09-18 05:14:54'),(48,'TRX-20260920-B2-016',1,16,'buy',4000,4000,0,3500.00,14000000,0,'cash','success','2026-09-20 05:14:54','2026-09-20 05:14:54'),(49,'TRX-20260917-B-017',1,17,'buy',5000,2000,0,2200.00,11000000,0,'cash','success','2026-09-17 05:14:54','2026-09-17 05:14:54'),(50,'TRX-20260918-S-017',2,17,'sell',3000,0,0,2400.00,7200000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(51,'TRX-20260920-B2-017',1,17,'buy',4000,4000,0,2300.00,9200000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(52,'TRX-20260917-B-018',1,18,'buy',5000,2000,0,2200.00,11000000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(53,'TRX-20260918-S-018',2,18,'sell',3000,0,0,2400.00,7200000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(54,'TRX-20260920-B2-018',1,18,'buy',4000,4000,0,2300.00,9200000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(55,'TRX-20260917-B-019',1,19,'buy',5000,2000,0,2050.00,10250000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(56,'TRX-20260918-S-019',2,19,'sell',3000,0,0,2250.00,6750000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(57,'TRX-20260920-B2-019',1,19,'buy',4000,4000,0,2150.00,8600000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(58,'TRX-20260917-B-020',1,20,'buy',5000,2000,0,2050.00,10250000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(59,'TRX-20260918-S-020',2,20,'sell',3000,0,0,2250.00,6750000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(60,'TRX-20260920-B2-020',1,20,'buy',4000,4000,0,2150.00,8600000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(61,'TRX-20260917-B-021',1,21,'buy',5000,2000,0,11800.00,59000000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(62,'TRX-20260918-S-021',2,21,'sell',3000,0,0,12000.00,36000000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(63,'TRX-20260920-B2-021',1,21,'buy',4000,4000,0,11900.00,47600000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(64,'TRX-20260917-B-022',1,22,'buy',5000,2000,0,11800.00,59000000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(65,'TRX-20260918-S-022',2,22,'sell',3000,0,0,12000.00,36000000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(66,'TRX-20260920-B2-022',1,22,'buy',4000,4000,0,11900.00,47600000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(67,'TRX-20260917-B-023',1,23,'buy',5000,2000,0,490.00,2450000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(68,'TRX-20260918-S-023',2,23,'sell',3000,0,0,690.00,2070000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(69,'TRX-20260920-B2-023',1,23,'buy',4000,4000,0,590.00,2360000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(70,'TRX-20260917-B-024',1,24,'buy',5000,2000,0,490.00,2450000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(71,'TRX-20260918-S-024',2,24,'sell',3000,0,0,690.00,2070000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(72,'TRX-20260920-B2-024',1,24,'buy',4000,4000,0,590.00,2360000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(73,'TRX-20260917-B-025',1,25,'buy',5000,2000,0,270.00,1350000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(74,'TRX-20260918-S-025',2,25,'sell',3000,0,0,470.00,1410000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(75,'TRX-20260920-B2-025',1,25,'buy',4000,4000,0,370.00,1480000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(76,'TRX-20260917-B-026',1,26,'buy',5000,2000,0,270.00,1350000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(77,'TRX-20260918-S-026',2,26,'sell',3000,0,0,470.00,1410000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(78,'TRX-20260920-B2-026',1,26,'buy',4000,4000,0,370.00,1480000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(79,'TRX-20260917-B-027',1,27,'buy',5000,0,0,490.00,2450000,0,'cash','success','2026-09-17 05:14:55','2026-09-22 05:16:38'),(80,'TRX-20260918-S-027',2,27,'sell',3000,0,0,690.00,2070000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(81,'TRX-20260920-B2-027',1,27,'buy',4000,1000,0,590.00,2360000,0,'cash','success','2026-09-20 05:14:55','2026-09-22 05:16:38'),(82,'TRX-20260917-B-028',1,28,'buy',100000,40000,0,1.00,100000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(83,'TRX-20260918-S-028',2,28,'sell',60000,0,0,6.00,360000,300000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(84,'TRX-20260920-B2-028',1,28,'buy',80000,80000,0,3.00,240000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(85,'TRX-20260917-B-029',1,29,'buy',5000,2000,0,4350.00,21750000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(86,'TRX-20260918-S-029',2,29,'sell',3000,0,0,4550.00,13650000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(87,'TRX-20260920-B2-029',1,29,'buy',4000,4000,0,4450.00,17800000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(88,'TRX-20260917-B-030',1,30,'buy',5000,2000,0,4350.00,21750000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(89,'TRX-20260918-S-030',2,30,'sell',3000,0,0,4550.00,13650000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(90,'TRX-20260920-B2-030',1,30,'buy',4000,4000,0,4450.00,17800000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(91,'TRX-20260917-B-031',1,31,'buy',5000,2000,0,4250.00,21250000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(92,'TRX-20260918-S-031',2,31,'sell',3000,0,0,4450.00,13350000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(93,'TRX-20260920-B2-031',1,31,'buy',4000,4000,0,4350.00,17400000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(94,'TRX-20260917-B-032',1,32,'buy',5000,2000,0,4250.00,21250000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(95,'TRX-20260918-S-032',2,32,'sell',3000,0,0,4450.00,13350000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(96,'TRX-20260920-B2-032',1,32,'buy',4000,4000,0,4350.00,17400000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(97,'TRX-20260917-B-033',1,33,'buy',5000,2000,0,4250.00,21250000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(98,'TRX-20260918-S-033',2,33,'sell',3000,0,0,4450.00,13350000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(99,'TRX-20260920-B2-033',1,33,'buy',4000,4000,0,4350.00,17400000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(100,'TRX-20260917-B-034',1,34,'buy',5000,2000,0,4250.00,21250000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(101,'TRX-20260918-S-034',2,34,'sell',3000,0,0,4450.00,13350000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(102,'TRX-20260920-B2-034',1,34,'buy',4000,4000,0,4350.00,17400000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(103,'TRX-20260917-B-035',1,35,'buy',5000,2000,0,4250.00,21250000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(104,'TRX-20260918-S-035',2,35,'sell',3000,0,0,4450.00,13350000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(105,'TRX-20260920-B2-035',1,35,'buy',4000,4000,0,4350.00,17400000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(106,'TRX-20260917-B-036',1,36,'buy',5000,2000,0,4250.00,21250000,0,'cash','success','2026-09-17 05:14:55','2026-09-17 05:14:55'),(107,'TRX-20260918-S-036',2,36,'sell',3000,0,0,4450.00,13350000,600000,'cash','success','2026-09-18 05:14:55','2026-09-18 05:14:55'),(108,'TRX-20260920-B2-036',1,36,'buy',4000,4000,0,4350.00,17400000,0,'cash','success','2026-09-20 05:14:55','2026-09-20 05:14:55'),(109,'TRX-20260922121638-437',1,27,'sell',5000,0,0,1000.00,5000000,2250000,'transfer','success','2026-09-22 05:16:38','2026-09-22 05:16:42'),(110,'TRX-20261012181750-830',1,8,'buy',500,500,0,14000.00,7000000,0,'cash','success','2026-10-12 11:17:50','2026-10-12 11:17:50'),(111,'TRX-20261012181750-830',1,9,'buy',50000,50000,0,12.00,600000,0,'cash','success','2026-10-12 11:17:50','2026-10-12 11:17:50'),(112,'TRX-20261012181841-477',1,5,'buy',30,30,0,16000.00,480000,0,'transfer','success','2026-10-12 11:18:41','2026-10-12 11:18:41'),(114,'TRX-20261012182212-667',1,5,'sell',30,0,0,17000.00,510000,0,'cash','success','2026-10-12 11:22:12','2026-10-12 11:22:12'),(115,'TRX-20261020092256-306',1,1,'sell',6000,0,0,20000.00,120000000,23600000,'cash','success','2026-10-20 02:22:56','2026-10-20 02:22:56');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `uploads`
--

DROP TABLE IF EXISTS `uploads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `uploads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `MATA_UANG` varchar(255) NOT NULL,
  `PECAHAN` varchar(255) NOT NULL,
  `BELI` decimal(10,2) NOT NULL,
  `JUAL` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `uploads`
--

LOCK TABLES `uploads` WRITE;
/*!40000 ALTER TABLE `uploads` DISABLE KEYS */;
INSERT INTO `uploads` VALUES (1,'AMERIKA','100',17650.00,17960.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(2,'AMERIKA','100 - 50',17550.00,17930.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(3,'AMERIKA','20 - 5',17400.00,17910.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(4,'EURO','500 - 50',20140.00,20435.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(5,'INGGRIS','50 - 20',23385.00,23910.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(6,'SWISS','100 - 50',21365.00,21900.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(7,'AUSTRALIA','100 - 50',12440.00,12700.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(8,'KOREA SELATAN','50000',13.00,13.50,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(9,'JEPANG','10000',112.70,115.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(10,'THAILAND','1000 - 500',535.00,544.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(11,'SINGAPURA','100 - 50',13900.00,14050.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(12,'MALAYSIA','100 - 50',4330.00,4430.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(13,'CHINA','100',2661.00,2700.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(14,'HONGKONG','1000 - 500',2260.00,2299.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(15,'BRUNEI','100 - 50',13740.00,14005.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(16,'TAIWAN','1000 - 500',546.00,556.75,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(17,'FILIPINA','1000 - 500',266.00,302.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(18,'TURKI','100 - 5',361.00,406.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(19,'VIETNAM','500.000',0.69,0.73,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(20,'UNI EMIRAT','1000 - 50',4710.00,4860.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(21,'ARAB SAUDI','500',4680.00,4780.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(22,'ARAB SAUDI','100',4750.00,4870.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(23,'ARAB SAUDI','50',4750.00,4895.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(24,'ARAB SAUDI','20 - 10',4790.00,5045.00,'2026-10-12 11:06:40','2026-10-12 11:06:40'),(25,'ARAB SAUDI','5',4790.00,5045.00,'2026-10-12 11:06:40','2026-10-12 11:06:40');
/*!40000 ALTER TABLE `uploads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ktp_name` varchar(255) DEFAULT NULL,
  `nik` varchar(16) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `ktp_address` text DEFAULT NULL,
  `rt_rw` varchar(20) DEFAULT NULL,
  `kelurahan_desa` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_nik_unique` (`nik`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','admin@gmail.com',NULL,'$2y$12$H5XA0UDzU6IrXs8R7deYyODOleZWmhxWoymqtMIS9pcN7mtAqyqoW','admin',NULL,'2026-09-22 05:14:54','2026-09-22 05:14:54',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(2,'Kasir','kasir@gmail.com',NULL,'$2y$12$Nu449yl8LPzToBXqdDEWQul3rdvNO7kLojy1l5v2nsgZDx1uikpX2','kasir',NULL,'2026-09-22 05:14:54','2026-09-22 05:14:54',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(3,'Bima Satya','bimasatyanugraha@gmail.com',NULL,'$2y$12$iYZa5MCDpzIBeOvtD.Nys.Rek7An426wI4HR.exZBblWYdimmehgy','customer',NULL,'2026-10-12 11:10:53','2026-10-12 11:12:48','Bima Satya','1821220120210124','081921328453','Jl. Contoh 123','001/005','Sukabumi','Sukabumi','Wiraswasta'),(4,'Misnu',NULL,NULL,'$2y$12$NHszuMPMJhAzhLBNsJ9Jlec58IOVjBgjVOh5aEjPj8hCgACZWgv0e','kasir',NULL,'2026-10-12 11:23:37','2026-10-12 11:23:37',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(5,'rizki',NULL,NULL,'$2y$12$7ielFDDlUgR8IiuKRuawSuRkasQc20pPXePLVx2B7Z7eJGiLTe7ia','customer',NULL,'2026-10-25 03:50:13','2026-10-25 03:50:56','rizki niki','1234567890123456','123123123123','qweqweqwe','001/000','aqweqwe','qweqweqw','qweqweqwe');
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

-- Dump completed on 2026-10-26 11:19:52
