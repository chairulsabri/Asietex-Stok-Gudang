-- Dump database Stok Gudang ATK (data contoh), dibuat 2026-12-16.
-- Tabel teknis (sesi, cache, antrian, token reset) hanya strukturnya, tanpa isi.
-- Import: lihat README bagian 1 (Cara menyiapkan database).

-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: stok-gudang
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destinations`
--

DROP TABLE IF EXISTS `destinations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `destinations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `destinations_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destinations`
--

LOCK TABLES `destinations` WRITE;
/*!40000 ALTER TABLE `destinations` DISABLE KEYS */;
INSERT INTO `destinations` VALUES (1,'Pesanan SDN 3',NULL,1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(2,'Pesanan Kantor Kelurahan',NULL,1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(3,'Toko depan',NULL,1,'2026-12-15 16:42:14','2026-12-15 16:42:14');
/*!40000 ALTER TABLE `destinations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `unit` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_stock` int unsigned NOT NULL DEFAULT '0',
  `stock` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `items_code_unique` (`code`),
  KEY `items_category_id_foreign` (`category_id`),
  CONSTRAINT `items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `items`
--

LOCK TABLES `items` WRITE;
/*!40000 ALTER TABLE `items` DISABLE KEYS */;
INSERT INTO `items` VALUES (1,'KRT-A4-70','Kertas HVS A4 70gr',NULL,'rim',20,51,'2026-10-01 08:00:00','2026-12-14 10:51:00'),(2,'KRT-F4-70','Kertas HVS F4 70gr',NULL,'rim',15,79,'2026-10-01 08:00:00','2026-12-16 08:43:00'),(3,'PLP-HTM','Pulpen Standard Hitam',NULL,'pak',10,55,'2026-10-01 08:00:00','2026-12-16 09:07:00'),(4,'PLP-BRU','Pulpen Standard Biru',NULL,'pak',10,31,'2026-10-01 08:00:00','2026-12-15 14:35:00'),(5,'PNS-2B','Pensil 2B',NULL,'pak',8,39,'2026-10-01 08:00:00','2026-12-15 13:54:00'),(6,'PHP-KCL','Penghapus Kecil',NULL,'pak',5,15,'2026-10-01 08:00:00','2026-12-12 09:35:00'),(7,'BKT-38','Buku Tulis 38 Lembar',NULL,'pak',15,75,'2026-10-01 08:00:00','2026-12-15 14:03:00'),(8,'BKT-58','Buku Tulis 58 Lembar',NULL,'pak',10,40,'2026-10-01 08:00:00','2026-12-14 11:44:00'),(9,'SPD-KCL','Spidol Whiteboard Hitam',NULL,'pcs',24,72,'2026-10-01 08:00:00','2026-12-14 10:49:00'),(10,'LEM-KRT','Lem Kertas 35ml',NULL,'pcs',24,64,'2026-10-01 08:00:00','2026-12-11 10:48:00'),(11,'STP-10','Isi Staples No.10',NULL,'box',10,41,'2026-10-01 08:00:00','2026-12-15 12:41:00'),(12,'MAP-PLS','Map Plastik Kancing',NULL,'lusin',5,22,'2026-10-01 08:00:00','2026-12-16 08:27:46'),(13,'AMP-PTH','Amplop Putih Panjang',NULL,'box',5,15,'2026-10-01 08:00:00','2026-12-12 08:16:00'),(14,'TIP-X','Tip-Ex Cair',NULL,'pcs',12,62,'2026-10-01 08:00:00','2026-12-16 15:47:00'),(15,'LAK-BNG','Lakban Bening 2 inch',NULL,'roll',12,46,'2026-10-01 08:00:00','2026-12-15 11:36:00');
/*!40000 ALTER TABLE `items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_15_000001_add_role_to_users_table',1),(5,'2026_12_15_000002_create_items_table',1),(6,'2026_12_15_000003_create_stock_movements_table',1),(7,'2026_12_15_000004_create_master_data_tables',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_movements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `supplier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `destination` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `corrects_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `idempotency_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_movements_idempotency_key_unique` (`idempotency_key`),
  KEY `stock_movements_corrects_id_foreign` (`corrects_id`),
  KEY `stock_movements_user_id_foreign` (`user_id`),
  KEY `stock_movements_item_id_date_id_index` (`item_id`,`date`,`id`),
  KEY `stock_movements_date_type_index` (`date`,`type`),
  CONSTRAINT `stock_movements_corrects_id_foreign` FOREIGN KEY (`corrects_id`) REFERENCES `stock_movements` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_movements_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_movements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=303 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_movements`
--

LOCK TABLES `stock_movements` WRITE;
/*!40000 ALTER TABLE `stock_movements` DISABLE KEYS */;
INSERT INTO `stock_movements` VALUES (1,1,'2026-10-01','in',80,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'5546d47d-2825-4f89-a141-9e5baf3368b2','2026-10-01 08:00:00'),(2,2,'2026-10-01','in',40,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'a49081b4-8da4-4bdd-997b-26a3b00e31b7','2026-10-01 08:00:00'),(3,3,'2026-10-01','in',30,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'2ab9abc7-ffeb-45b2-8b19-69b7b1227411','2026-10-01 08:00:00'),(4,4,'2026-10-01','in',25,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'86e2a2c9-e464-4d8c-8699-b08e9116a1ba','2026-10-01 08:00:00'),(5,5,'2026-10-01','in',20,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'16271b85-3d9b-4dc8-890d-02009b4b3ba4','2026-10-01 08:00:00'),(6,6,'2026-10-01','in',15,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'a60fbaee-ef5a-45a3-99fa-f4b6c82a8810','2026-10-01 08:00:00'),(7,7,'2026-10-01','in',50,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'2dce3a5a-6514-4485-8b85-eab0cea07221','2026-10-01 08:00:00'),(8,8,'2026-10-01','in',30,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'241cb627-6696-4f81-82ea-7d3cce6d1326','2026-10-01 08:00:00'),(9,9,'2026-10-01','in',60,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'ac5756b3-192a-4b79-b017-8a263f9adc44','2026-10-01 08:00:00'),(10,10,'2026-10-01','in',48,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'c862a3ea-f942-4be9-ac69-70583b61a4b2','2026-10-01 08:00:00'),(11,11,'2026-10-01','in',30,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'a083470c-0ff9-4223-81d3-1fe5a2ea451f','2026-10-01 08:00:00'),(12,12,'2026-10-01','in',12,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'a2150034-59a9-4aef-ac20-afebd85cb0e1','2026-10-01 08:00:00'),(13,13,'2026-10-01','in',10,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'a67a3d2c-eada-4a63-89af-e891d95f70b8','2026-10-01 08:00:00'),(14,14,'2026-10-01','in',30,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'80b4ae78-f363-4496-b529-c0340bf3ee3a','2026-10-01 08:00:00'),(15,15,'2026-10-01','in',36,'Saldo awal dari Excel',NULL,'Pindahan saldo dari catatan Excel',NULL,1,'b37cb6b2-ac69-4d30-9447-7bbecba4cd34','2026-10-01 08:00:00'),(16,3,'2026-10-02','out',-4,NULL,'Pesanan SDN 3',NULL,NULL,2,'ec49ca53-6973-4aa2-a476-732a4a2c64ea','2026-10-02 09:54:00'),(17,6,'2026-10-02','out',-2,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'9dd7ddb0-c30f-4a66-979a-8fd86244bc77','2026-10-02 09:54:00'),(18,9,'2026-10-02','out',-10,NULL,'Toko depan',NULL,NULL,2,'500feb9e-58dd-4802-9dd1-a0bdab3f8eb4','2026-10-02 09:54:00'),(19,13,'2026-10-02','out',-1,NULL,'Toko depan',NULL,NULL,2,'50cf9c3b-aec2-4ee1-bf49-fffcf8eb0504','2026-10-02 09:54:00'),(20,3,'2026-10-03','out',-5,NULL,'Toko depan',NULL,NULL,3,'82109937-eb93-4d1b-9f55-25af16a96d89','2026-10-03 15:53:00'),(21,4,'2026-10-03','out',-3,NULL,'Toko depan',NULL,NULL,4,'e0002e4e-26f0-476a-9b7f-8df22933518c','2026-10-03 15:53:00'),(22,7,'2026-10-03','out',-7,NULL,'Toko depan',NULL,NULL,4,'11a89a23-5115-4d8f-9e53-fe1bffc5ff7c','2026-10-03 15:53:00'),(23,8,'2026-10-03','out',-4,NULL,'Toko depan',NULL,NULL,2,'6e895c71-f115-40cb-9d97-05638bd334fb','2026-10-03 15:53:00'),(24,2,'2026-10-05','out',-7,NULL,'Pesanan SDN 3',NULL,NULL,2,'93678421-bdc0-410b-9e35-43f3f99de111','2026-10-05 15:56:00'),(25,4,'2026-10-05','out',-1,NULL,'Toko depan',NULL,NULL,3,'3ff341c0-93d3-4992-87f1-1b6d43c0da43','2026-10-05 15:56:00'),(26,9,'2026-10-05','out',-1,NULL,'Toko depan',NULL,NULL,4,'2b82b577-9c8c-44b1-afd0-3ef7f8c1a912','2026-10-05 15:56:00'),(27,13,'2026-10-05','out',-2,NULL,'Toko depan',NULL,NULL,3,'275f0a82-7e75-46c9-b701-08d8e64e0833','2026-10-05 15:56:00'),(28,8,'2026-10-06','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'378cd714-4a09-4e9e-9c03-fad3c83c0e30','2026-10-06 11:04:00'),(29,10,'2026-10-06','out',-3,NULL,'Pesanan SDN 3',NULL,NULL,2,'9d7ba145-2793-4a3f-a464-e43bac68d57a','2026-10-06 11:04:00'),(30,11,'2026-10-06','out',-2,NULL,'Toko depan',NULL,NULL,3,'87461101-dbda-4f44-b8e6-3258f68d1137','2026-10-06 11:04:00'),(31,12,'2026-10-06','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,2,'2a9dcccc-fa98-4171-abae-008676d2b3e7','2026-10-06 11:04:00'),(32,1,'2026-10-07','out',-6,NULL,'Toko depan',NULL,NULL,2,'f34622e8-d083-4fa5-b13f-f7c540b25f27','2026-10-07 12:53:00'),(33,4,'2026-10-07','out',-4,NULL,'Toko depan',NULL,NULL,4,'8c98bba8-922d-4678-b4df-c350a07512e7','2026-10-07 12:53:00'),(34,7,'2026-10-07','out',-5,NULL,'Toko depan',NULL,NULL,3,'8854319c-4baf-4d0d-bc6a-9a0943944309','2026-10-07 12:53:00'),(35,13,'2026-10-07','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,2,'b31a2855-7b88-4b2c-9839-afe7c9e07de2','2026-10-07 12:53:00'),(36,6,'2026-10-08','out',-1,NULL,'Toko depan',NULL,NULL,4,'0d6d665d-85ca-4dc7-ab36-909cde86f288','2026-10-08 15:23:00'),(37,7,'2026-10-08','out',-4,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'d65fd76f-d65e-41ea-bded-afe0fc64c797','2026-10-08 15:23:00'),(38,8,'2026-10-08','out',-3,NULL,'Pesanan SDN 3',NULL,NULL,3,'bf3883fd-2d69-4011-9ad3-316c4fe78d50','2026-10-08 15:23:00'),(39,9,'2026-10-08','out',-4,NULL,'Toko depan',NULL,NULL,4,'fe436301-1dcd-4e43-ae21-09be4fb9d198','2026-10-08 15:23:00'),(40,4,'2026-10-09','out',-2,NULL,'Toko depan',NULL,NULL,4,'a2164173-1be3-4a3b-b755-05d07022ba01','2026-10-09 11:08:00'),(41,8,'2026-10-09','out',-5,NULL,'Pesanan SDN 3',NULL,NULL,2,'3d24ed24-1738-47bd-b7e0-8f794018d478','2026-10-09 11:08:00'),(42,12,'2026-10-09','out',-1,NULL,'Toko depan',NULL,NULL,4,'c303014b-4a9e-48eb-bdb5-41f5d32fd848','2026-10-09 11:08:00'),(43,15,'2026-10-09','out',-6,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'dfec7992-6aed-4f50-b231-eb2b10ffbe68','2026-10-09 11:08:00'),(44,2,'2026-10-10','out',-2,NULL,'Toko depan',NULL,NULL,3,'13445b89-af24-4750-a9c0-90b57e19fb71','2026-10-10 10:38:00'),(45,6,'2026-10-10','out',-2,NULL,'Toko depan',NULL,NULL,3,'00186519-d283-4a00-aa0a-4573031a48a8','2026-10-10 10:38:00'),(46,11,'2026-10-10','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'3a322f81-0ec8-42fe-a8b7-8a1472a794ef','2026-10-10 10:38:00'),(47,12,'2026-10-10','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,2,'3b17ea51-afc4-4e03-add0-86046056b693','2026-10-10 10:38:00'),(48,3,'2026-10-12','out',-5,NULL,'Toko depan',NULL,NULL,2,'8a422024-9e98-4ab0-ad00-6a02d165e320','2026-10-12 15:48:00'),(49,4,'2026-10-12','out',-5,NULL,'Toko depan',NULL,NULL,3,'cf802deb-79bc-4933-ba39-be98b5b3a390','2026-10-12 15:48:00'),(50,4,'2026-10-12','in',30,'PT Alat Tulis Jaya',NULL,'Faktur 3576',NULL,3,'75e156e3-bc0f-4562-aefa-8cdbafa79a35','2026-10-12 15:48:00'),(51,6,'2026-10-12','out',-1,NULL,'Pesanan SDN 3',NULL,NULL,2,'c03001bd-78d8-46e0-b5cd-5c926d0dee9c','2026-10-12 15:48:00'),(52,12,'2026-10-12','out',-1,NULL,'Toko depan',NULL,NULL,2,'8a73e013-aeb1-40ac-a183-aa0824330c37','2026-10-12 15:48:00'),(53,1,'2026-10-13','out',-6,NULL,'Toko depan',NULL,NULL,3,'183b7b09-0f45-4420-8dc7-dbb5b1be508a','2026-10-13 08:34:00'),(54,2,'2026-10-13','out',-6,NULL,'Toko depan',NULL,NULL,2,'e153b8ad-001c-4890-9196-91d597dd5703','2026-10-13 08:34:00'),(55,7,'2026-10-13','out',-4,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'55686561-5aec-4d18-9534-ca5641062cdb','2026-10-13 08:34:00'),(56,10,'2026-10-13','out',-8,NULL,'Toko depan',NULL,NULL,3,'5a999f04-5ed4-4fab-8052-5a2209147024','2026-10-13 08:34:00'),(57,4,'2026-10-14','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,2,'2b2a2e47-4887-400b-a75a-89f934bd97fe','2026-10-14 08:56:00'),(58,7,'2026-10-14','out',-2,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'0451c18f-53f6-497d-8deb-874dd87041e0','2026-10-14 08:56:00'),(59,11,'2026-10-14','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'cc760f2a-234a-4fad-b69d-78ef3b29eddd','2026-10-14 08:56:00'),(60,13,'2026-10-14','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,2,'3ca90072-838e-4556-a904-74d30194fd42','2026-10-14 08:56:00'),(61,1,'2026-10-15','out',-7,NULL,'Pesanan SDN 3',NULL,NULL,4,'733bc55d-7387-46dd-b9e9-8a87e51fa3e9','2026-10-15 14:15:00'),(62,8,'2026-10-15','out',-5,NULL,'Toko depan',NULL,NULL,3,'a9a7208c-5683-44ae-84db-7b3db3168f02','2026-10-15 14:15:00'),(63,10,'2026-10-15','out',-8,NULL,'Toko depan',NULL,NULL,3,'5ab4c493-00ba-4d41-87f4-8ade1fb95c01','2026-10-15 14:15:00'),(64,11,'2026-10-15','out',-5,NULL,'Pesanan SDN 3',NULL,NULL,2,'42163756-6759-4de8-86e5-83758b81232c','2026-10-15 14:15:00'),(65,1,'2026-10-16','out',-6,NULL,'Toko depan',NULL,NULL,2,'698b5579-9c56-4a62-b608-61f97e23fe57','2026-10-16 11:13:00'),(66,3,'2026-10-16','out',-5,NULL,'Toko depan',NULL,NULL,3,'6cb361fd-4b93-4d9f-aa23-6ca6a90f623c','2026-10-16 11:13:00'),(67,4,'2026-10-16','out',-3,NULL,'Toko depan',NULL,NULL,3,'7690f9a1-964e-41f0-bf1f-13876146fec5','2026-10-16 11:13:00'),(68,11,'2026-10-16','out',-5,NULL,'Toko depan',NULL,NULL,2,'569d5ecd-2932-47ba-9bd5-e4124375be93','2026-10-16 11:13:00'),(69,9,'2026-10-17','out',-6,NULL,'Toko depan',NULL,NULL,4,'aa1aa4a6-01c1-4a71-8982-419459d6b32c','2026-10-17 08:55:00'),(70,10,'2026-10-17','out',-12,NULL,'Toko depan',NULL,NULL,3,'528152e7-5f65-4cd3-b83a-a571a0bf892a','2026-10-17 08:55:00'),(71,10,'2026-10-17','in',72,'CV Sinar Kertas',NULL,'Faktur 7972',NULL,3,'7286e9b9-c71e-4ddb-bb93-aaa0648b3253','2026-10-17 08:55:00'),(72,11,'2026-10-17','out',-4,NULL,'Toko depan',NULL,NULL,4,'4345cbd1-8bd1-45b2-8c1c-39627fe9631f','2026-10-17 08:55:00'),(73,14,'2026-10-17','out',-1,NULL,'Pesanan SDN 3',NULL,NULL,2,'40b469b9-4720-4bee-a096-78e9c62cb579','2026-10-17 08:55:00'),(74,9,'2026-10-19','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'74cae32e-aff4-41d4-9e96-62da07da49e7','2026-10-19 14:26:00'),(75,13,'2026-10-19','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'ddd11bcc-61fe-4cfc-950f-d92e8ab102b7','2026-10-19 14:26:00'),(76,14,'2026-10-19','out',-1,NULL,'Toko depan',NULL,NULL,2,'ee7717ae-0b01-4e62-ad14-14bba18f216c','2026-10-19 14:26:00'),(77,15,'2026-10-19','out',-4,NULL,'Pesanan SDN 3',NULL,NULL,3,'e59fcb35-0ad2-4392-8fc4-1a686b9a1b58','2026-10-19 14:26:00'),(78,2,'2026-10-20','out',-5,NULL,'Toko depan',NULL,NULL,3,'e7784f9b-bcd7-43e0-b912-3c86fece5b99','2026-10-20 11:29:00'),(79,3,'2026-10-20','out',-1,NULL,'Pesanan SDN 3',NULL,NULL,3,'bfa322e0-b68b-4f17-ae63-829ce1c5a86d','2026-10-20 11:29:00'),(80,3,'2026-10-20','in',30,'CV Sinar Kertas',NULL,'Faktur 2277',NULL,3,'2fdfdb45-ec2e-404b-a91c-7af940b7fed2','2026-10-20 11:29:00'),(81,4,'2026-10-20','out',-5,NULL,'Toko depan',NULL,NULL,4,'401d46a6-9c1f-437f-93c1-c83ffdd4a99e','2026-10-20 11:29:00'),(82,9,'2026-10-20','out',-4,NULL,'Pesanan SDN 3',NULL,NULL,4,'eca3d8a7-b4ad-4767-9946-14190a12d6c2','2026-10-20 11:29:00'),(83,3,'2026-10-21','out',-2,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'5ade46b1-eadc-4f43-bd2b-6ee61e19e193','2026-10-21 12:22:00'),(84,10,'2026-10-21','out',-12,NULL,'Toko depan',NULL,NULL,4,'006e6a07-9a8e-41af-a798-0317dd276a0a','2026-10-21 12:22:00'),(85,11,'2026-10-21','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'0568782b-474b-401d-8dd8-a617996969bc','2026-10-21 12:22:00'),(86,12,'2026-10-21','out',-1,NULL,'Pesanan SDN 3',NULL,NULL,3,'dff5d8fc-c7fe-4577-9132-9bf1cdb002b3','2026-10-21 12:22:00'),(87,12,'2026-10-21','in',15,'CV Sinar Kertas',NULL,'Faktur 3992',NULL,3,'9af530ae-77e1-4829-9131-2f1b33ae1ca1','2026-10-21 12:22:00'),(88,4,'2026-10-22','out',-4,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'8b1fad1c-1452-4098-8450-4d5e2137f7b7','2026-10-22 08:10:00'),(89,5,'2026-10-22','out',-2,NULL,'Toko depan',NULL,NULL,2,'bf5809fe-ef3b-4ac5-a63b-66f2276b98e8','2026-10-22 08:10:00'),(90,10,'2026-10-22','out',-5,NULL,'Toko depan',NULL,NULL,4,'8e2d0347-ac6d-43d9-bf6b-64bd3a1103dd','2026-10-22 08:10:00'),(91,13,'2026-10-22','out',-1,NULL,'Toko depan',NULL,NULL,4,'f3233a12-4381-4cb0-a126-5231a40d5738','2026-10-22 08:10:00'),(92,4,'2026-10-23','out',-2,NULL,'Toko depan',NULL,NULL,4,'2e0294ad-01f4-485c-8ab8-528b59671130','2026-10-23 11:22:00'),(93,5,'2026-10-23','out',-1,NULL,'Toko depan',NULL,NULL,4,'cc06c62d-de11-410b-b396-ed24d703d2ad','2026-10-23 11:22:00'),(94,8,'2026-10-23','out',-4,NULL,'Toko depan',NULL,NULL,2,'69fdd514-8283-4fa4-9ea4-d8d8a5507b3e','2026-10-23 11:22:00'),(95,8,'2026-10-23','in',30,'PT Alat Tulis Jaya',NULL,'Faktur 3721',NULL,2,'ae8a2de6-0075-4d00-93ea-b40673b4d1d1','2026-10-23 11:22:00'),(96,10,'2026-10-23','out',-12,NULL,'Toko depan',NULL,NULL,2,'aa8c0192-f49a-4c23-8fbb-030b7f915052','2026-10-23 11:22:00'),(97,1,'2026-10-24','out',-5,NULL,'Toko depan',NULL,NULL,4,'30b7b93d-d6a3-4497-8358-04c60f166fb9','2026-10-24 09:21:00'),(98,2,'2026-10-24','out',-5,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'1f3810ed-8b30-4ac3-9717-2042bfdb9ea9','2026-10-24 09:21:00'),(99,2,'2026-10-24','in',45,'PT Alat Tulis Jaya',NULL,'Faktur 9621',NULL,2,'f29ed9bb-7a18-4abf-b9b5-40a928081a36','2026-10-24 09:21:00'),(100,5,'2026-10-24','out',-2,NULL,'Toko depan',NULL,NULL,4,'2b23647d-f7cb-42e0-9c44-d8bbd379d3f2','2026-10-24 09:21:00'),(101,14,'2026-10-24','out',-2,NULL,'Toko depan',NULL,NULL,2,'c49496b4-3cbc-4a77-b2c0-c44bd3d8a2f7','2026-10-24 09:21:00'),(102,2,'2026-10-26','out',-7,NULL,'Toko depan',NULL,NULL,2,'044d641d-9f16-4388-a661-48ac11f0b7de','2026-10-26 10:37:00'),(103,6,'2026-10-26','out',-2,NULL,'Toko depan',NULL,NULL,4,'88c8665b-55f5-4f27-8c33-d0fd11534e4d','2026-10-26 10:37:00'),(104,7,'2026-10-26','out',-7,NULL,'Toko depan',NULL,NULL,4,'26e2912a-f0f2-4565-b627-e1cea0f51800','2026-10-26 10:37:00'),(105,1,'2026-10-27','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'49f9d8c6-a178-4e9d-ac20-60d9e62c4805','2026-10-27 08:44:00'),(106,4,'2026-10-27','out',-4,NULL,'Toko depan',NULL,NULL,2,'2a0e6f1d-0ad9-4c84-990d-5f2a12568eda','2026-10-27 08:44:00'),(107,14,'2026-10-27','out',-1,NULL,'Toko depan',NULL,NULL,3,'a3842136-57b9-4047-8f06-3c0b7a36154f','2026-10-27 08:44:00'),(108,15,'2026-10-27','out',-6,NULL,'Pesanan SDN 3',NULL,NULL,2,'142aed19-972f-4a9f-ada9-4dacfaff2785','2026-10-27 08:44:00'),(109,2,'2026-10-28','out',-3,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'a8c12df8-3c51-48c7-a48e-7f624ecb49f0','2026-10-28 08:39:00'),(110,4,'2026-10-28','out',-2,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'b9910a3d-14ef-4e08-bce1-85b695357e95','2026-10-28 08:39:00'),(111,13,'2026-10-28','out',-1,NULL,'Toko depan',NULL,NULL,3,'f3130958-8fcb-4e7f-be4f-8d96bece11f2','2026-10-28 08:39:00'),(112,14,'2026-10-28','out',-3,NULL,'Pesanan SDN 3',NULL,NULL,3,'1484ae19-9b71-4ecd-8168-c10b4fada6d0','2026-10-28 08:39:00'),(113,2,'2026-10-29','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'0da38501-db36-4e9e-b1fc-5a3c8211fc62','2026-10-29 09:46:00'),(114,3,'2026-10-29','out',-5,NULL,'Toko depan',NULL,NULL,4,'4950a8f1-94d7-45ea-9c9f-7cfbd21219c5','2026-10-29 09:46:00'),(115,5,'2026-10-29','out',-1,NULL,'Toko depan',NULL,NULL,4,'b38b64e8-af0f-4743-904b-7f730f263da7','2026-10-29 09:46:00'),(116,9,'2026-10-29','out',-12,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'832d2220-aae2-4393-9223-36b3beb3a8b6','2026-10-29 09:46:00'),(117,5,'2026-10-30','out',-2,NULL,'Toko depan',NULL,NULL,3,'c37db3ed-abf6-4875-9214-25774c6115f2','2026-10-30 11:50:00'),(118,8,'2026-10-30','out',-1,NULL,'Toko depan',NULL,NULL,2,'d1309380-3580-4274-a30a-cf10be4f917f','2026-10-30 11:50:00'),(119,10,'2026-10-30','out',-7,NULL,'Toko depan',NULL,NULL,4,'93b0ac47-55f9-43a3-91e1-5226d08e4ca5','2026-10-30 11:50:00'),(120,12,'2026-10-30','out',-2,NULL,'Toko depan',NULL,NULL,2,'0b6d80ca-81ef-46f3-9d9d-69d88f6b9cfc','2026-10-30 11:50:00'),(121,2,'2026-10-31','out',-2,NULL,'Toko depan',NULL,NULL,4,'4aace661-ba0d-4e74-a86c-6d6599772053','2026-10-31 14:32:00'),(122,7,'2026-10-31','out',-2,NULL,'Toko depan',NULL,NULL,3,'d6b0547c-42a7-4216-a9c3-649436259a92','2026-10-31 14:32:00'),(123,10,'2026-10-31','out',-12,NULL,'Pesanan SDN 3',NULL,NULL,4,'d16327e9-f04d-4171-98ce-67f968e30f83','2026-10-31 14:32:00'),(124,12,'2026-10-31','out',-2,NULL,'Toko depan',NULL,NULL,3,'cdacc1d5-24e0-4e54-a0b8-d4e037c9ec1a','2026-10-31 14:32:00'),(125,3,'2026-11-02','out',-4,NULL,'Toko depan',NULL,NULL,3,'6e4c8967-a306-46d4-98cd-dc476631b46b','2026-11-02 13:08:00'),(126,5,'2026-11-02','out',-1,NULL,'Pesanan SDN 3',NULL,NULL,4,'18cfc33a-6588-420e-b1cb-d2095fbbb898','2026-11-02 13:08:00'),(127,12,'2026-11-02','out',-1,NULL,'Toko depan',NULL,NULL,3,'2a76bad0-624a-4c83-8fe4-b13290cebfde','2026-11-02 13:08:00'),(128,15,'2026-11-02','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,4,'11976315-4e1c-47d3-b5f2-5b87143206a2','2026-11-02 13:08:00'),(129,1,'2026-11-03','out',-6,NULL,'Toko depan',NULL,NULL,4,'31f62f3f-f89e-4683-bb0e-79ceba7dab51','2026-11-03 08:51:00'),(130,2,'2026-11-03','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,3,'0311bd70-6948-4163-bd19-dfcfec489d63','2026-11-03 08:51:00'),(131,8,'2026-11-03','out',-3,NULL,'Toko depan',NULL,NULL,2,'98b1ad84-7411-499a-ab9c-f23f32407755','2026-11-03 08:51:00'),(132,15,'2026-11-03','out',-4,NULL,'Pesanan SDN 3',NULL,NULL,3,'a33dd298-5354-4bd5-8d66-97efb1d68cce','2026-11-03 08:51:00'),(133,1,'2026-11-04','out',-3,NULL,'Pesanan SDN 3',NULL,NULL,4,'17a223e4-8778-4279-bb71-145c3184be30','2026-11-04 11:58:00'),(134,11,'2026-11-04','out',-3,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'bee3fe71-7224-43ec-8b59-e8e6f7fcb278','2026-11-04 11:58:00'),(135,11,'2026-11-04','in',30,'CV Sinar Kertas',NULL,'Faktur 7924',NULL,2,'fd67aa73-d23b-4f05-bb39-76f97e4d73a4','2026-11-04 11:58:00'),(136,12,'2026-11-04','out',-1,NULL,'Toko depan',NULL,NULL,4,'b50530fa-427c-4244-b769-04a7956277d4','2026-11-04 11:58:00'),(137,4,'2026-11-05','out',-3,NULL,'Toko depan',NULL,NULL,4,'2893b1a5-3e2a-4c31-a7d8-2be02ad3818f','2026-11-05 09:48:00'),(138,5,'2026-11-05','out',-1,NULL,'Toko depan',NULL,NULL,3,'f19aa289-8f9a-4972-ba01-d93b7eaf1e81','2026-11-05 09:48:00'),(139,9,'2026-11-05','out',-12,NULL,'Toko depan',NULL,NULL,2,'6bb85fa9-8225-45d9-94cf-dc9e5f92800d','2026-11-05 09:48:00'),(140,12,'2026-11-05','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,4,'07de386b-cbd8-44f8-a12c-91a7eac25a1b','2026-11-05 09:48:00'),(141,1,'2026-11-06','out',-8,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'2aead4ef-3845-46a8-84c6-748d9308d857','2026-11-06 11:57:00'),(142,7,'2026-11-06','out',-4,NULL,'Toko depan',NULL,NULL,2,'71e236b4-81e2-4d48-b017-de5174b63083','2026-11-06 11:57:00'),(143,7,'2026-11-06','in',45,'UD Maju Bersama',NULL,'Faktur 9185',NULL,2,'110dc276-9a1f-4231-acdd-26da41a3734c','2026-11-06 11:57:00'),(144,15,'2026-11-06','out',-3,NULL,'Toko depan',NULL,NULL,2,'29cce08d-15a3-418c-be9b-537d7a922048','2026-11-06 11:57:00'),(145,15,'2026-11-06','in',36,'UD Maju Bersama',NULL,'Faktur 3039',NULL,2,'0553eae7-37f3-436e-924a-78eef7e38dec','2026-11-06 11:57:00'),(146,2,'2026-11-07','out',-6,NULL,'Toko depan',NULL,NULL,4,'e7b1dbfd-66de-4fd5-91c7-de6129efdf3f','2026-11-07 11:29:00'),(147,3,'2026-11-07','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,4,'ddf2ad2f-e292-4387-877f-42690279a30b','2026-11-07 11:29:00'),(148,5,'2026-11-07','out',-3,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'341691de-4d6c-42b8-9375-e666a6ff7f41','2026-11-07 11:29:00'),(149,5,'2026-11-07','in',24,'UD Maju Bersama',NULL,'Faktur 7649',NULL,3,'5a2f17c5-b35a-4f64-b46b-58393325771f','2026-11-07 11:29:00'),(150,14,'2026-11-07','out',-5,NULL,'Toko depan',NULL,NULL,4,'00a521c9-a6d3-495f-aed0-5277e7591d53','2026-11-07 11:29:00'),(151,4,'2026-11-09','out',-4,NULL,'Toko depan',NULL,NULL,2,'0cb377da-8b1b-4946-8ee0-9041eb2c80db','2026-11-09 12:21:00'),(152,5,'2026-11-09','out',-4,NULL,'Toko depan',NULL,NULL,4,'4d03c1cc-56b4-4606-b6d9-8e45bdfa06ce','2026-11-09 12:21:00'),(153,8,'2026-11-09','out',-1,NULL,'Toko depan',NULL,NULL,3,'b6514ee8-f44f-4953-b74b-3799434ed179','2026-11-09 12:21:00'),(154,4,'2026-11-10','out',-2,NULL,'Toko depan',NULL,NULL,4,'fb9d2695-27e9-43cf-b971-f569a5f5bb6c','2026-11-10 10:39:00'),(155,4,'2026-11-10','in',30,'PT Alat Tulis Jaya',NULL,'Faktur 8641',NULL,4,'c173bb1a-d51e-4747-ac0e-0377caf0e83e','2026-11-10 10:39:00'),(156,5,'2026-11-10','out',-4,NULL,'Toko depan',NULL,NULL,4,'5af6401f-d4a2-4bf3-9027-bc19961981f5','2026-11-10 10:39:00'),(157,11,'2026-11-10','out',-3,NULL,'Toko depan',NULL,NULL,2,'3ef9fa62-a00d-449b-bb4a-41079b748bce','2026-11-10 10:39:00'),(158,3,'2026-11-11','out',-2,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'fe7dc43c-c999-4dc0-84c1-d8d38f234359','2026-11-11 13:33:00'),(159,4,'2026-11-11','out',-1,NULL,'Toko depan',NULL,NULL,3,'cf56622e-cd08-496f-80e6-f61ffbbcaf13','2026-11-11 13:33:00'),(160,14,'2026-11-11','out',-1,NULL,'Toko depan',NULL,NULL,3,'e472ef91-c666-42c8-ab7a-6ebe62aff4dd','2026-11-11 13:33:00'),(161,9,'2026-11-12','out',-4,NULL,'Toko depan',NULL,NULL,3,'1eff876b-5eb8-467b-a12d-20b3c57ba1ec','2026-11-12 14:32:00'),(162,12,'2026-11-12','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'b840f9b7-e3ed-459e-bdd6-86f42d460479','2026-11-12 14:32:00'),(163,14,'2026-11-12','out',-5,NULL,'Toko depan',NULL,NULL,3,'46afdf44-e146-4c1c-9397-6555ab21d4e0','2026-11-12 14:32:00'),(164,14,'2026-11-12','in',36,'CV Sinar Kertas',NULL,'Faktur 9764',NULL,3,'2fa679f2-9f27-4a29-809a-29b21d1e32f1','2026-11-12 14:32:00'),(165,3,'2026-11-13','out',-4,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'679e127a-6787-4b51-a76d-7b43c2051b13','2026-11-13 11:28:00'),(166,4,'2026-11-13','out',-5,NULL,'Toko depan',NULL,NULL,3,'ac74c64f-9878-489a-9f3c-9addc6dc07aa','2026-11-13 11:28:00'),(167,6,'2026-11-13','out',-1,NULL,'Pesanan SDN 3',NULL,NULL,3,'0a0c6a99-4768-4029-b03d-0b813ae28252','2026-11-13 11:28:00'),(168,2,'2026-11-14','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'058beb06-f772-4685-aa88-4510500ba577','2026-11-14 14:33:00'),(169,3,'2026-11-14','out',-5,NULL,'Toko depan',NULL,NULL,2,'ee60e00f-bfa0-4729-ad42-870afc59d84b','2026-11-14 14:33:00'),(170,5,'2026-11-14','out',-2,NULL,'Toko depan',NULL,NULL,2,'cc402cab-92a2-41e9-a0d6-d4a4abc2fe68','2026-11-14 14:33:00'),(171,10,'2026-11-14','out',-11,NULL,'Toko depan',NULL,NULL,2,'13a1ecb2-79b3-4a65-b6d1-48684ec0b501','2026-11-14 14:33:00'),(172,2,'2026-11-16','out',-7,NULL,'Pesanan SDN 3',NULL,NULL,3,'51c56920-efa4-4744-9ab3-9b0598ebbbbb','2026-11-16 09:13:00'),(173,6,'2026-11-16','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'2f05b857-578e-4e97-a703-08945b5da2ab','2026-11-16 09:13:00'),(174,10,'2026-11-16','out',-5,NULL,'Toko depan',NULL,NULL,2,'25b971ba-9e02-4d86-ae8c-981d7017b3db','2026-11-16 09:13:00'),(175,8,'2026-11-17','out',-3,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'c74539d2-fd03-44a6-a470-49c5e00a2b87','2026-11-17 10:45:00'),(176,11,'2026-11-17','out',-1,NULL,'Toko depan',NULL,NULL,4,'1ae9e394-d060-49e7-a2fc-c7186ddb77bd','2026-11-17 10:45:00'),(177,12,'2026-11-17','out',-2,NULL,'Toko depan',NULL,NULL,4,'95e69fe0-fa90-48a4-9b02-ff0152b2027e','2026-11-17 10:45:00'),(178,15,'2026-11-17','out',-5,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'25859e8c-2a3d-40b9-9663-fa6bb93d04e6','2026-11-17 10:45:00'),(179,4,'2026-11-18','out',-4,NULL,'Pesanan SDN 3',NULL,NULL,2,'19591c49-b073-47db-9727-2a96cfe5f3da','2026-11-18 10:25:00'),(180,8,'2026-11-18','out',-4,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'c2662b2b-5c4d-49ea-8f71-5d8aa3487188','2026-11-18 10:25:00'),(181,9,'2026-11-18','out',-3,NULL,'Toko depan',NULL,NULL,3,'2242f266-9399-41f9-a6aa-94818475cd34','2026-11-18 10:25:00'),(182,3,'2026-11-19','out',-5,NULL,'Toko depan',NULL,NULL,3,'5118c3ca-43f2-4e7e-9d3a-95a604a22a9b','2026-11-19 13:06:00'),(183,5,'2026-11-19','out',-4,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'2d9b55bf-2125-4d1c-b625-0b011a08fe41','2026-11-19 13:06:00'),(184,6,'2026-11-19','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'a2023d0e-4a5d-4c2c-adf7-4bb7d324cbe9','2026-11-19 13:06:00'),(185,1,'2026-11-20','out',-10,NULL,'Toko depan',NULL,NULL,4,'ea232eb4-eb14-4340-a7c7-9a14ed137f32','2026-11-20 08:44:00'),(186,2,'2026-11-20','out',-4,NULL,'Toko depan',NULL,NULL,4,'b0700425-42a8-43da-864d-8da174e3becf','2026-11-20 08:44:00'),(187,8,'2026-11-20','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,4,'43ba5a0c-8e3c-4a64-aac8-5522fb2478b1','2026-11-20 08:44:00'),(188,15,'2026-11-20','out',-4,NULL,'Pesanan SDN 3',NULL,NULL,3,'038f3f66-9418-46ff-966d-db9893541b75','2026-11-20 08:44:00'),(189,1,'2026-11-21','out',-9,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'e2ea49af-4c8a-4d5f-8c53-9150521014ff','2026-11-21 10:05:00'),(190,1,'2026-11-21','in',60,'UD Maju Bersama',NULL,'Faktur 3709',NULL,4,'daf5cb87-155a-4729-9ee8-c1419250f6fd','2026-11-21 10:05:00'),(191,5,'2026-11-21','out',-2,NULL,'Toko depan',NULL,NULL,3,'24218c05-ee03-4639-a28f-34ac0d163542','2026-11-21 10:05:00'),(192,10,'2026-11-21','out',-4,NULL,'Toko depan',NULL,NULL,4,'39adfe76-1a7e-415e-9c74-a787987962ef','2026-11-21 10:05:00'),(193,10,'2026-11-21','in',72,'PT Alat Tulis Jaya',NULL,'Faktur 6224',NULL,4,'e786b3bc-2d6f-44d8-ad37-7031b05d4063','2026-11-21 10:05:00'),(194,11,'2026-11-21','out',-4,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'82fd6224-1e76-4c99-9f64-cb735869ae04','2026-11-21 10:05:00'),(195,4,'2026-11-23','out',-2,NULL,'Toko depan',NULL,NULL,2,'99f09ad3-c3c6-4802-b987-44ea5357e523','2026-11-23 08:20:00'),(196,8,'2026-11-23','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,3,'08dbff11-c424-4618-b3f6-18c3d2f59735','2026-11-23 08:20:00'),(197,10,'2026-11-23','out',-7,NULL,'Toko depan',NULL,NULL,4,'557afa02-5ed1-4b2b-bab1-de826d0d257c','2026-11-23 08:20:00'),(198,11,'2026-11-23','out',-5,NULL,'Toko depan',NULL,NULL,3,'db550645-89ed-4aca-8490-9df3847588b7','2026-11-23 08:20:00'),(199,2,'2026-11-24','out',-7,NULL,'Toko depan',NULL,NULL,3,'83cde058-0224-4622-9697-1f237982c14e','2026-11-24 13:24:00'),(200,4,'2026-11-24','out',-5,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'3b6ec3bd-0c03-4efc-9024-2e31143d901e','2026-11-24 13:24:00'),(201,6,'2026-11-24','out',-2,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'dd29a9bd-b756-4e65-9b94-f87385ba397d','2026-11-24 13:24:00'),(202,8,'2026-11-24','out',-1,NULL,'Toko depan',NULL,NULL,4,'5be0584b-7bb8-4e48-9a7e-5d97fac3cf26','2026-11-24 13:24:00'),(203,5,'2026-11-25','out',-3,NULL,'Toko depan',NULL,NULL,4,'461b94dc-77e5-4657-9af6-2b11f791e5f0','2026-11-25 12:07:00'),(204,9,'2026-11-25','out',-3,NULL,'Toko depan',NULL,NULL,2,'3adada50-ddbe-408e-9b96-32a294c98b82','2026-11-25 12:07:00'),(205,14,'2026-11-25','out',-3,NULL,'Toko depan',NULL,NULL,3,'7514695b-bd9d-435b-a896-797ad36c044f','2026-11-25 12:07:00'),(206,15,'2026-11-25','out',-4,NULL,'Toko depan',NULL,NULL,2,'c6fd688e-2665-457a-9965-50b3c49676f0','2026-11-25 12:07:00'),(207,2,'2026-11-26','out',-3,NULL,'Toko depan',NULL,NULL,4,'d355498a-a775-4543-b102-b519369834c8','2026-11-26 08:55:00'),(208,5,'2026-11-26','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,3,'d1006411-1a61-4996-9b9d-b336b114c70b','2026-11-26 08:55:00'),(209,7,'2026-11-26','out',-4,NULL,'Toko depan',NULL,NULL,4,'63e960b9-fb14-4951-8e90-7bd35754884f','2026-11-26 08:55:00'),(210,14,'2026-11-26','out',-4,NULL,'Pesanan SDN 3',NULL,NULL,4,'03a8e2fe-f55a-4a30-b802-cf4090c6a854','2026-11-26 08:55:00'),(211,2,'2026-11-27','out',-7,NULL,'Pesanan SDN 3',NULL,NULL,3,'b7618615-9d77-45f1-b550-8336bbb09bcf','2026-11-27 10:33:00'),(212,2,'2026-11-27','in',45,'UD Maju Bersama',NULL,'Faktur 8476',NULL,3,'f0df3083-b97e-404e-96e9-ab797563bfc8','2026-11-27 10:33:00'),(213,12,'2026-11-27','out',-2,NULL,'Toko depan',NULL,NULL,4,'d233c1b1-2f68-4df6-be33-c400aaae0683','2026-11-27 10:33:00'),(214,15,'2026-11-27','out',-5,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'5bb5ac6f-c3af-4499-bc2b-b9d5fd1be669','2026-11-27 10:33:00'),(215,3,'2026-11-28','out',-1,NULL,'Toko depan',NULL,NULL,3,'5b932fca-669b-4160-a7bc-c925d54c544a','2026-11-28 15:52:00'),(216,3,'2026-11-28','in',30,'UD Maju Bersama',NULL,'Faktur 9423',NULL,3,'52dcfa03-2d4d-4f92-b92e-dbe61d8b4e4c','2026-11-28 15:52:00'),(217,11,'2026-11-28','out',-1,NULL,'Toko depan',NULL,NULL,3,'bd230b5c-0373-4ab2-9dd7-b4b0b3a36875','2026-11-28 15:52:00'),(218,15,'2026-11-28','out',-5,NULL,'Toko depan',NULL,NULL,3,'988d90db-0c0b-4d8b-9c46-e84f68220156','2026-11-28 15:52:00'),(219,4,'2026-11-30','out',-2,NULL,'Toko depan',NULL,NULL,4,'84262f0a-2f79-4007-8c78-dbd26415e2e5','2026-11-30 10:44:00'),(220,6,'2026-11-30','out',-1,NULL,'Pesanan SDN 3',NULL,NULL,4,'15d9f528-4d0c-4485-bc98-707b2ee3e1c8','2026-11-30 10:44:00'),(221,12,'2026-11-30','out',-2,NULL,'Toko depan',NULL,NULL,4,'1974fc35-9c71-4818-a82d-b97e4996b24e','2026-11-30 10:44:00'),(222,12,'2026-11-30','in',15,'UD Maju Bersama',NULL,'Faktur 9331',NULL,4,'f698db56-5a8d-4779-a119-8bb10792d3a0','2026-11-30 10:44:00'),(223,5,'2026-12-01','out',-3,NULL,'Toko depan',NULL,NULL,3,'120937d6-5eac-434e-be2a-f81e29535d8f','2026-12-01 08:55:00'),(224,5,'2026-12-01','in',24,'PT Alat Tulis Jaya',NULL,'Faktur 2683',NULL,3,'92530524-414c-4209-adfd-59824430209b','2026-12-01 08:55:00'),(225,7,'2026-12-01','out',-6,NULL,'Toko depan',NULL,NULL,2,'30276814-5b6a-47ce-b53f-72fdfc229b54','2026-12-01 08:55:00'),(226,12,'2026-12-01','out',-2,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'c744bd65-48f6-4f41-8f6e-30126aac6fd8','2026-12-01 08:55:00'),(227,15,'2026-12-01','out',-3,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'2b7bf0a0-a202-42eb-a0d1-a53adb3925df','2026-12-01 08:55:00'),(228,1,'2026-12-02','out',-4,NULL,'Toko depan',NULL,NULL,4,'b0c8b045-fd40-4e02-ac8b-7e2de1d43e50','2026-12-02 09:38:00'),(229,11,'2026-12-02','out',-5,NULL,'Toko depan',NULL,NULL,4,'30632ec7-8b1f-4c0a-aed0-ecf57aef4f0f','2026-12-02 09:38:00'),(230,14,'2026-12-02','out',-3,NULL,'Toko depan',NULL,NULL,3,'a5e50406-8164-4b5d-b60e-87b2a622a5b9','2026-12-02 09:38:00'),(231,4,'2026-12-03','out',-5,NULL,'Pesanan SDN 3',NULL,NULL,2,'b57c3f56-6c2f-45be-9d07-a4450fc43638','2026-12-03 14:06:00'),(232,7,'2026-12-03','out',-5,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'b2fa2fc9-217a-4f20-ab46-91c1107c7557','2026-12-03 14:06:00'),(233,11,'2026-12-03','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,3,'cf13b790-2ed8-47c3-a5df-8b94ac6ef9e1','2026-12-03 14:06:00'),(234,12,'2026-12-03','out',-1,NULL,'Toko depan',NULL,NULL,4,'0de95bb8-f9d4-4cc0-8016-c98cda163c9d','2026-12-03 14:06:00'),(235,1,'2026-12-04','out',-9,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'dce06f17-43bd-4295-9ab8-bf5d667a0259','2026-12-04 15:12:00'),(236,5,'2026-12-04','out',-2,NULL,'Toko depan',NULL,NULL,3,'2fccd1f2-2bd7-4479-8a1d-e33a760360dd','2026-12-04 15:12:00'),(237,6,'2026-12-04','out',-1,NULL,'Toko depan',NULL,NULL,4,'7faa8a09-d701-49cc-8e45-c243dad211fe','2026-12-04 15:12:00'),(238,2,'2026-12-05','out',-1,NULL,'Toko depan',NULL,NULL,3,'6a0aaa12-3dec-44d9-bed0-66c6f1528f70','2026-12-05 12:44:00'),(239,4,'2026-12-05','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'683e3027-26bb-434a-838e-18176c1fdc37','2026-12-05 12:44:00'),(240,5,'2026-12-05','out',-4,NULL,'Toko depan',NULL,NULL,4,'b92a9b92-0249-4d71-afa1-d0a1ad116999','2026-12-05 12:44:00'),(241,7,'2026-12-05','out',-7,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,3,'36d5b48e-69b2-4e48-b581-969c013a6ad0','2026-12-05 12:44:00'),(242,2,'2026-12-07','out',-7,NULL,'Toko depan',NULL,NULL,4,'195395da-ace7-4bce-ab43-aa460a7124e7','2026-12-07 10:26:00'),(243,5,'2026-12-07','out',-1,NULL,'Toko depan',NULL,NULL,4,'a55c6ae7-275d-48a6-8221-1222adfa06be','2026-12-07 10:26:00'),(244,7,'2026-12-08','out',-4,NULL,'Toko depan',NULL,NULL,4,'63233205-8bd2-42e0-8824-77d22b9ed1ee','2026-12-08 13:48:00'),(245,8,'2026-12-08','out',-4,NULL,'Toko depan',NULL,NULL,3,'07ea1c09-b0d6-4a70-ab78-daab133e9187','2026-12-08 13:48:00'),(246,10,'2026-12-08','out',-2,NULL,'Pesanan SDN 3',NULL,NULL,2,'6da3e8f5-8b2d-4d89-9468-71285ff2851d','2026-12-08 13:48:00'),(247,15,'2026-12-08','out',-6,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'a63991c1-42ad-449c-853b-7ca86ee9210a','2026-12-08 13:48:00'),(248,4,'2026-12-09','out',-3,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'af04d3be-d6f4-4930-897d-3d47c5bae26f','2026-12-09 13:13:00'),(249,7,'2026-12-09','out',-4,NULL,'Pesanan SDN 3',NULL,NULL,4,'1f72487c-4511-4b5c-9e12-e326dd0f9d68','2026-12-09 13:13:00'),(250,10,'2026-12-09','out',-3,NULL,'Toko depan',NULL,NULL,4,'74219f5d-6a0e-4630-aa3b-7100dae8ef5f','2026-12-09 13:13:00'),(251,2,'2026-12-10','out',-5,NULL,'Pesanan SDN 3',NULL,NULL,3,'c446cba5-3c96-4e96-aa85-e081c7cc1a8f','2026-12-10 08:21:00'),(252,4,'2026-12-10','out',-5,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'03ef1ce5-a662-4fb8-a5b6-91dadfea940c','2026-12-10 08:21:00'),(253,4,'2026-12-10','in',30,'CV Sinar Kertas',NULL,'Faktur 5395',NULL,4,'b30b66c3-a950-46dc-a4b0-f04d3e083e1e','2026-12-10 08:21:00'),(254,14,'2026-12-10','out',-4,NULL,'Toko depan',NULL,NULL,2,'4fe651e6-640e-4bac-ba9e-d59f4d5fc378','2026-12-10 08:21:00'),(255,3,'2026-12-11','out',-4,NULL,'Pesanan SDN 3',NULL,NULL,4,'3428a484-70de-4d19-a397-b86a1b092031','2026-12-11 11:53:00'),(256,10,'2026-12-11','out',-7,NULL,'Pesanan SDN 3',NULL,NULL,4,'f4105ef7-6ce9-4943-a249-5967ceabd335','2026-12-11 11:53:00'),(257,11,'2026-12-11','out',-2,NULL,'Toko depan',NULL,NULL,3,'868b0625-a23f-4651-8a86-2f313c343b39','2026-12-11 11:53:00'),(258,14,'2026-12-11','out',-2,NULL,'Toko depan',NULL,NULL,3,'35442d8a-b040-46d2-a4ec-d86c6db1d8d4','2026-12-11 11:53:00'),(259,1,'2026-12-12','out',-5,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,4,'9751e664-24be-425f-ab26-2acb03db9982','2026-12-12 13:00:00'),(260,8,'2026-12-12','out',-4,NULL,'Toko depan',NULL,NULL,2,'d26a1434-5c9c-482a-8ff2-73397a92d0e5','2026-12-12 13:00:00'),(261,11,'2026-12-12','out',-4,NULL,'Toko depan',NULL,NULL,4,'0f2903b5-c50e-45a1-9216-4dad61e3f697','2026-12-12 13:00:00'),(262,2,'2026-12-14','out',-7,NULL,'Toko depan',NULL,NULL,2,'3b8e787a-e614-4ceb-a820-37261bd8ef9e','2026-12-14 13:46:00'),(263,5,'2026-12-14','out',-2,NULL,'Toko depan',NULL,NULL,2,'d2a349ac-9e9f-4322-abad-47abb2a6795a','2026-12-14 13:46:00'),(264,8,'2026-12-14','out',-1,NULL,'Pesanan Kantor Kelurahan',NULL,NULL,2,'8886dcff-2410-4491-befa-838ed4f0f3cc','2026-12-14 13:46:00'),(265,10,'2026-12-14','out',-8,NULL,'Toko depan',NULL,NULL,3,'92cdcf52-7cae-4698-92b5-6176e42dc5b8','2026-12-14 13:46:00'),(266,3,'2026-12-15','out',-4,NULL,'Toko depan',NULL,NULL,4,'23160185-17c8-4ff2-81ef-12a6fc8944a7','2026-12-15 11:36:00'),(267,5,'2026-12-15','out',-2,NULL,'Toko depan',NULL,NULL,3,'7a4debb3-1b36-47d6-a420-f7d30c10552a','2026-12-15 11:36:00'),(268,15,'2026-12-15','out',-5,NULL,'Pesanan SDN 3',NULL,NULL,3,'90cc3652-f26b-497a-abbe-4cebe8222ce6','2026-12-15 11:36:00'),(269,15,'2026-12-15','in',36,'UD Maju Bersama',NULL,'Faktur 5148',NULL,3,'42c95bb1-9056-4323-b3a3-b0d8c127e547','2026-12-15 11:36:00'),(270,4,'2026-10-12','in',-2,'PT Alat Tulis Jaya',NULL,'Koreksi dari 30 menjadi 28 pak. Alasan: Salah hitung, faktur tertulis 28',50,2,'610f4ce5-5b14-4dff-9cf5-116811c411e2','2026-12-15 16:01:46'),(271,1,'2026-12-15','opname',-1,NULL,NULL,'Hitung fisik 54, tercatat di sistem 55. Opname mingguan',NULL,3,'3b78967f-f0f0-4b89-a8cd-512b5f87d362:1','2026-12-15 16:01:46'),(272,12,'2026-12-11','out',-2,NULL,'Pesanan Kantor Kelurahan','Nota 3009',NULL,2,'be2ce1fe-5eba-4dff-b615-2d0f31e118a1','2026-12-11 08:24:00'),(273,3,'2026-12-11','out',-2,NULL,'Pesanan Kantor Kelurahan','Nota 6977',NULL,3,'3b7470bd-48f1-4f2d-bcda-249ac9e9861a','2026-12-11 09:43:00'),(274,10,'2026-12-11','out',-2,NULL,'Pesanan Kantor Kelurahan','Nota 1025',NULL,4,'4dd03891-37c2-4a75-933e-9227a71d569d','2026-12-11 10:48:00'),(275,14,'2026-12-11','out',-2,NULL,'Pesanan Kantor Kelurahan','Nota 7616',NULL,2,'7eaa68fa-464f-4555-ba28-e6c5a5ce4fe7','2026-12-11 11:51:00'),(276,12,'2026-12-12','out',-1,NULL,'Toko depan','Nota 2535',NULL,3,'222341c6-4509-439f-9c62-a265cc9c214d','2026-12-12 12:00:00'),(277,12,'2026-12-12','out',-3,NULL,'Pesanan SDN 3','Nota 9166',NULL,4,'4e1f1520-9f30-4d80-9d28-33680953e0f9','2026-12-12 13:26:00'),(278,14,'2026-12-12','out',-1,NULL,'Pesanan Kantor Kelurahan','Nota 9278',NULL,2,'7f7e0fca-b298-4ec8-99a5-6216bb93b6a3','2026-12-12 14:17:00'),(279,12,'2026-12-12','out',-1,NULL,'Pesanan SDN 3','Nota 5251',NULL,3,'1ad0fec4-bcff-4e52-b5f9-063279b7707a','2026-12-12 15:25:00'),(280,8,'2026-12-14','out',-2,NULL,'Pesanan SDN 3','Nota 3981',NULL,4,'c0aa6dad-5e4b-46d5-abb6-5af8af3d1c3d','2026-12-14 16:57:00'),(281,12,'2026-12-14','out',-2,NULL,'Pesanan SDN 3','Nota 9098',NULL,2,'797945d3-bca7-4b47-a8bf-2b674ee980a2','2026-12-14 08:28:00'),(282,2,'2026-12-14','out',-1,NULL,'Pesanan Kantor Kelurahan','Nota 9924',NULL,3,'fad587b0-0818-4788-94b2-0b5db1fdbf03','2026-12-14 09:34:00'),(283,1,'2026-12-14','out',-3,NULL,'Pesanan SDN 3','Nota 3058',NULL,4,'899fb7f2-ee57-456a-9ef0-278acbe68250','2026-12-14 10:51:00'),(284,14,'2026-12-15','out',-1,NULL,'Pesanan Kantor Kelurahan','Nota 8490',NULL,2,'353ceb4c-9597-42d5-bcee-44a5744411e0','2026-12-15 11:11:00'),(285,14,'2026-12-15','out',-1,NULL,'Pesanan Kantor Kelurahan','Nota 2600',NULL,3,'f53036ad-4799-4bb4-a634-bee0d66a9c6a','2026-12-15 12:59:00'),(286,4,'2026-12-15','out',-1,NULL,'Pesanan Kantor Kelurahan','Nota 2195',NULL,4,'9ba2cb62-854b-4af4-9d30-e28ce85cf551','2026-12-15 13:54:00'),(287,4,'2026-12-15','out',-2,NULL,'Pesanan SDN 3','Nota 4241',NULL,2,'6898f5db-a9dd-4019-a5b0-e41e88a18619','2026-12-15 14:35:00'),(288,3,'2026-12-16','out',-3,NULL,'Pesanan Kantor Kelurahan','Nota 6942',NULL,3,'b5fefb5d-ab91-44ea-9e85-fa783bf42e07','2026-12-16 15:25:00'),(289,12,'2026-12-16','out',-1,NULL,'Pesanan Kantor Kelurahan','Nota 8228',NULL,4,'89c048f1-d18d-4b31-ad7b-1c5881815986','2026-12-16 16:53:00'),(290,5,'2026-12-16','out',-5,NULL,'Toko depan','Nota 4510',NULL,2,'d3f6a231-ca86-4414-8f95-57b24e1a3e24','2026-12-16 08:05:00'),(291,3,'2026-12-16','out',-2,NULL,'Pesanan Kantor Kelurahan','Nota 8680',NULL,3,'90d24082-ea39-4bda-b9d7-563f376f1839','2026-12-16 09:39:00'),(292,12,'2026-12-16','in',15,'UD Maju Bersama',NULL,'Faktur 2811',NULL,1,'1b4d1cb6-5111-4008-9263-5e9793477e66','2026-12-16 08:27:46'),(293,13,'2026-12-12','in',15,'CV Sinar Kertas',NULL,'Faktur 6046',NULL,2,'92597f16-f81c-4c7f-a87e-3d0764fe1f8a','2026-12-12 08:16:00'),(294,6,'2026-12-12','in',15,'PT Alat Tulis Jaya',NULL,'Faktur 1900',NULL,3,'e2fadc43-b34c-4686-9088-def2022163d5','2026-12-12 09:35:00'),(295,9,'2026-12-14','in',72,'UD Maju Bersama',NULL,'Faktur 7832',NULL,4,'f68c787b-e6a1-47df-ae6c-23ebe76cf406','2026-12-14 10:49:00'),(296,8,'2026-12-14','in',30,'CV Sinar Kertas',NULL,'Faktur 5588',NULL,2,'b80bdc98-e1ab-460c-9999-be6b09fd05e0','2026-12-14 11:44:00'),(297,11,'2026-12-15','in',30,'PT Alat Tulis Jaya',NULL,'Faktur 8149',NULL,3,'69717369-8ebf-4bd0-af2d-56e79541e684','2026-12-15 12:41:00'),(298,5,'2026-12-15','in',24,'UD Maju Bersama',NULL,'Faktur 1910',NULL,4,'a2614981-1de8-4439-95f1-d1b04f6800fc','2026-12-15 13:54:00'),(299,7,'2026-12-15','in',45,'CV Sinar Kertas',NULL,'Faktur 1220',NULL,2,'e98a19f9-83eb-465d-9cdd-8ada346b535b','2026-12-15 14:03:00'),(300,14,'2026-12-16','in',36,'PT Alat Tulis Jaya',NULL,'Faktur 2428',NULL,3,'eb783b05-0b30-46ab-812d-feb348bf68f0','2026-12-16 15:47:00'),(301,2,'2026-12-16','in',45,'UD Maju Bersama',NULL,'Faktur 2001',NULL,4,'44cd6f32-036c-406e-8bfd-f3c1250ec91e','2026-12-16 08:43:00'),(302,3,'2026-12-16','in',30,'CV Sinar Kertas',NULL,'Faktur 2875',NULL,2,'a33a437d-74c0-4695-83d0-adc79c57219d','2026-12-16 09:07:00');
/*!40000 ALTER TABLE `stock_movements` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 */ /*!50003 TRIGGER `stock_movements_no_update` BEFORE UPDATE ON `stock_movements` FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi stok tidak boleh diubah atau dihapus. Gunakan transaksi koreksi.' */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 */ /*!50003 TRIGGER `stock_movements_no_delete` BEFORE DELETE ON `stock_movements` FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi stok tidak boleh diubah atau dihapus. Gunakan transaksi koreksi.' */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `suppliers_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'Saldo awal dari Excel',NULL,NULL,1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(2,'PT Alat Tulis Jaya',NULL,NULL,1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(3,'CV Sinar Kertas',NULL,NULL,1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(4,'UD Maju Bersama',NULL,NULL,1,'2026-12-15 16:42:14','2026-12-15 16:42:14');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `units`
--

DROP TABLE IF EXISTS `units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `units` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `units_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `units`
--

LOCK TABLES `units` WRITE;
/*!40000 ALTER TABLE `units` DISABLE KEYS */;
INSERT INTO `units` VALUES (1,'rim',1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(2,'pak',1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(3,'pcs',1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(4,'box',1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(5,'lusin',1,'2026-12-15 16:42:14','2026-12-15 16:42:14'),(6,'roll',1,'2026-12-15 16:42:14','2026-12-15 16:42:14');
/*!40000 ALTER TABLE `units` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'petugas',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Pak Hendra','hendra@tokoatk.test',NULL,'$2y$12$6GQiqMZVLX1UH3.yA4dqKOksfKmehzIREWqYG1rYia.aARH1Jvsju','admin',1,NULL,'2026-12-15 16:01:40','2026-12-15 16:01:40'),(2,'Andi','andi@tokoatk.test',NULL,'$2y$12$scphr4gjj2PVsQAoSh8pGu7IrJ1XN.JVD96H/5OunnoAmyd9PcE5C','petugas',1,NULL,'2026-12-15 16:01:40','2026-12-15 16:01:40'),(3,'Budi','budi@tokoatk.test',NULL,'$2y$12$cGIIMa9mZqgPyGYHAiR8zOZqBCGq1iulL3Tn2.0OZAcIZAnTy2tu.','petugas',1,NULL,'2026-12-15 16:01:40','2026-12-15 16:01:40'),(4,'Citra','citra@tokoatk.test',NULL,'$2y$12$U0/.aCr/SOuuRxmkybxLJufgSNht11tI1HpmuIT0XHJOU3Sawwb9K','petugas',1,NULL,'2026-12-15 16:01:41','2026-12-15 16:01:41');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'stok-gudang'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: stok-gudang
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping routines for database 'stok-gudang'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
