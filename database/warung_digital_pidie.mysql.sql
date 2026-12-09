-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: warung_digital_pidie
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `addresses`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `addresses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `recipient` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` text NOT NULL,
  `district` varchar(255) NOT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `province` varchar(255) NOT NULL DEFAULT 'Aceh',
  `city` varchar(255) NOT NULL DEFAULT 'Pidie',
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES (1,9,'zaskia','08655168119','gong','Sakti',NULL,'2026-11-09 00:17:30','2026-11-09 00:17:30','Aceh','Pidie',0),(2,10,'wilda','085254152678','gong','Sigli',NULL,'2026-11-09 23:02:52','2026-11-09 23:02:52','Aceh','Pidie',1),(3,12,'Pembeli Pidie','081234567890','Jalan contoh, Sigli','Sigli','24112','2026-11-13 04:22:51','2026-11-13 04:22:51','Aceh','Pidie',1),(4,10,'wilda','085254152678','gong','Sigli',NULL,'2026-11-14 05:54:23','2026-11-14 05:54:23','Aceh','Pidie',0);
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cart_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_cart_id_product_id_unique` (`cart_id`,`product_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `carts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carts_user_id_unique` (`user_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
INSERT INTO `carts` VALUES (1,9,'2026-11-09 00:16:50','2026-11-09 00:16:50'),(2,10,'2026-11-14 05:49:55','2026-11-14 05:49:55');
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'bi-bag',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Makanan & Minuman','makanan-minuman','bi-cup-hot','2026-11-05 02:53:58','2026-11-05 02:53:58'),(2,'Kopi & Teh','kopi-teh','bi-cup','2026-11-05 02:53:58','2026-11-05 02:53:58'),(3,'Hasil Pertanian','hasil-pertanian','bi-flower1','2026-11-05 02:53:58','2026-11-05 02:53:58'),(4,'Kerajinan Tangan','kerajinan-tangan','bi-palette','2026-11-05 02:53:58','2026-11-05 02:53:58'),(5,'Fashion & Busana','fashion-busana','bi-handbag','2026-11-05 02:53:58','2026-11-05 02:53:58'),(6,'Produk Herbal','produk-herbal','bi-leaf','2026-11-05 02:53:58','2026-11-05 02:53:58'),(7,'Oleh-Oleh Khas Pidie','oleh-oleh-pidie','bi-gift','2026-11-05 02:53:58','2026-11-05 02:53:58');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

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
-- Table structure for table `migrations`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_reset_tokens_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2026_11_05_000001_create_marketplace_tables',1),(6,'2026_11_05_000002_add_order_item_status',1),(7,'2026_11_07_000001_add_store_profile_fields',1),(8,'2026_11_09_000001_add_checkout_token_to_orders',1),(9,'2026_11_09_000002_add_buyer_profile_fields_to_users',1),(10,'2026_11_10_000001_create_shipping_rates_table',1),(11,'2026_11_10_000002_add_manual_shipping_details_to_order_items',1),(12,'2026_11_11_000001_extend_buyer_account_data',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` bigint(20) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `courier_name` varchar(255) DEFAULT NULL,
  `tracking_number` varchar(255) DEFAULT NULL,
  `shipping_proof_path` varchar(255) DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,8,'Tas Rajut Motif Aceh',145000,1,'pending','2026-11-09 00:17:30','2026-11-09 00:17:30',NULL,NULL,NULL,NULL),(2,2,9,'kueh timphan',10000,1,'processing','2026-11-09 23:02:52','2026-11-09 23:13:47',NULL,NULL,NULL,NULL),(3,3,9,'kueh timphan',10000,1,'pending','2026-11-14 05:54:23','2026-11-14 05:54:23',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) NOT NULL,
  `checkout_token` char(36) DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `subtotal` bigint(20) unsigned NOT NULL,
  `shipping_cost` bigint(20) unsigned NOT NULL DEFAULT 0,
  `total` bigint(20) unsigned NOT NULL,
  `recipient` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `shipping_address` text NOT NULL,
  `district` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  UNIQUE KEY `orders_checkout_token_unique` (`checkout_token`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'WDP-261109-E76DWV',NULL,9,'pending',145000,15000,160000,'zaskia','08655168119','gong','Sakti','2026-11-09 00:17:30','2026-11-09 00:17:30',NULL,NULL),(2,'WDP-261110-DVHWS3','c697b683-4c7d-4633-8fd8-ccaf30ab9452',10,'processing',10000,15000,25000,'wilda','085254152678','gong','Sigli','2026-11-09 23:02:52','2026-11-09 23:13:47','Aceh','Pidie'),(3,'WDP-261114-AW3ACC','b90cf307-42df-4653-b89a-7f14cd64e124',10,'pending',10000,15000,25000,'wilda','085254152678','gong','Sigli','2026-11-14 05:54:23','2026-11-14 05:54:23','Aceh','Pidie');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `method` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `amount` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_order_id_unique` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'cash_on_delivery','pending',160000,'2026-11-09 00:17:30','2026-11-09 00:17:30'),(2,2,'cash_on_delivery','pending',25000,'2026-11-09 23:02:52','2026-11-09 23:02:52'),(3,3,'cash_on_delivery','pending',25000,'2026-11-14 05:54:23','2026-11-14 05:54:23');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` bigint(20) unsigned NOT NULL,
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `sold_count` int(10) unsigned NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_store_id_foreign` (`store_id`),
  KEY `products_category_id_created_at_index` (`category_id`,`created_at`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `products_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,1,'Emping Melinjo Renyah','emping-melinjo-renyah','Emping Melinjo Renyah dibuat dan dipilih dengan teliti oleh pelaku UMKM lokal Pidie. Produk berkualitas untuk dinikmati bersama keluarga.',38000,36,'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=800&q=85',0,1,'2026-11-05 02:53:59','2026-11-05 02:58:30'),(2,2,2,'Kopi Arabika Tangse','kopi-arabika-tangse','Kopi Arabika Tangse dibuat dan dipilih dengan teliti oleh pelaku UMKM lokal Pidie. Produk berkualitas untuk dinikmati bersama keluarga.',85000,24,'https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=800&q=85',0,1,'2026-11-05 02:53:59','2026-11-05 02:58:31'),(3,3,3,'Beras Padi Sigupai 5 kg','beras-padi-sigupai-5-kg','Beras Padi Sigupai 5 kg dibuat dan dipilih dengan teliti oleh pelaku UMKM lokal Pidie. Produk berkualitas untuk dinikmati bersama keluarga.',92000,30,'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=800&q=85',0,1,'2026-11-05 02:53:59','2026-11-05 02:58:31'),(4,4,4,'Anyaman Pandan Pidie','anyaman-pandan-pidie','Anyaman Pandan Pidie dibuat dan dipilih dengan teliti oleh pelaku UMKM lokal Pidie. Produk berkualitas untuk dinikmati bersama keluarga.',125000,12,'https://images.unsplash.com/photo-1590736969955-71cc94901144?auto=format&fit=crop&w=800&q=85',0,1,'2026-11-05 02:54:00','2026-11-05 02:58:32'),(5,5,7,'Pisang Sale Tradisional','pisang-sale-tradisional','Pisang Sale Tradisional dibuat dan dipilih dengan teliti oleh pelaku UMKM lokal Pidie. Produk berkualitas untuk dinikmati bersama keluarga.',45000,42,'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=800&q=85',0,0,'2026-11-05 02:54:00','2026-11-05 02:58:33'),(6,6,6,'Madu Hutan Pidie 500 ml','madu-hutan-pidie-500-ml','Madu Hutan Pidie 500 ml dibuat dan dipilih dengan teliti oleh pelaku UMKM lokal Pidie. Produk berkualitas untuk dinikmati bersama keluarga.',110000,18,'https://images.unsplash.com/photo-1587049352851-8d4e89133924?auto=format&fit=crop&w=800&q=85',0,0,'2026-11-05 02:54:00','2026-11-05 02:58:34'),(7,1,1,'Kue Adee Pidie','kue-adee-pidie','Kue Adee Pidie dibuat dan dipilih dengan teliti oleh pelaku UMKM lokal Pidie. Produk berkualitas untuk dinikmati bersama keluarga.',55000,25,'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=85',0,0,'2026-11-05 02:54:00','2026-11-05 02:58:34'),(8,7,4,'Tas Rajut Motif Aceh','tas-rajut-motif-aceh','Tas Rajut Motif Aceh dibuat dan dipilih dengan teliti oleh pelaku UMKM lokal Pidie. Produk berkualitas untuk dinikmati bersama keluarga.',145000,9,'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=800&q=85',0,0,'2026-11-05 02:54:01','2026-11-13 04:22:50'),(9,8,1,'kueh timphan','kueh-timphan','kueh enak dan khas aceh',10000,18,'products/gukbc6k0vnN4yFqwZZVWEcokPzukuvtVI3BPScHY.jpg',2,0,'2026-11-09 22:41:24','2026-11-14 05:54:23'),(10,9,7,'Kue Adee Meureudu','kue-adee-meureudu','Visualisasi kue lembut berbahan dasar tepung atau ubi ini dapat dilihat pada tautan berikut. Kue ini memiliki tekstur legit dengan warna khas kecokelatan atau kekuningan.',45000,10,'products/Bkh5fSqJrBBmhhTaYcfEaYhhOC7XmvvDcXrgOii6.jpg',0,0,'2026-11-14 05:59:55','2026-11-14 06:13:12'),(11,9,4,'Kopiah Riman','kopiah-riman','Kerajinan anyaman dari pohon riman ini memiliki ciri khas motif dan warna yang beragam, sering digunakan sebagai penutup kepala pria Aceh.',35000,20,'products/hcnBKWDXZpQ51UzZ0LD96w8OCdv7uXWPoXekT8ZG.jpg',0,0,'2026-11-14 06:12:46','2026-11-14 06:12:46');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reviews_user_id_product_id_unique` (`user_id`,`product_id`),
  KEY `reviews_product_id_foreign` (`product_id`),
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipping_rates`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shipping_rates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `district` varchar(255) NOT NULL,
  `cost` bigint(20) unsigned NOT NULL DEFAULT 15000,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shipping_rates_district_unique` (`district`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipping_rates`
--

LOCK TABLES `shipping_rates` WRITE;
/*!40000 ALTER TABLE `shipping_rates` DISABLE KEYS */;
INSERT INTO `shipping_rates` VALUES (1,'Sigli',15000,'2026-11-09 23:00:05','2026-11-09 23:00:05'),(2,'Mutiara',15000,'2026-11-09 23:00:05','2026-11-09 23:00:05'),(3,'Mutiara Timur',15000,'2026-11-09 23:00:05','2026-11-09 23:00:05'),(4,'Sakti',15000,'2026-11-09 23:00:05','2026-11-09 23:00:05'),(5,'Padang Tiji',15000,'2026-11-09 23:00:05','2026-11-09 23:00:05'),(6,'Delima',15000,'2026-11-09 23:00:05','2026-11-09 23:00:05'),(7,'Tangse',15000,'2026-11-09 23:00:05','2026-11-09 23:00:05'),(8,'Glumpang Tiga',15000,'2026-11-09 23:00:05','2026-11-09 23:00:05'),(9,'Pidie lainnya',15000,'2026-11-09 23:00:05','2026-11-09 23:00:05');
/*!40000 ALTER TABLE `shipping_rates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stores`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stores` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `owner_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `district` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stores_user_id_unique` (`user_id`),
  UNIQUE KEY `stores_slug_unique` (`slug`),
  CONSTRAINT `stores_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stores`
--

LOCK TABLES `stores` WRITE;
/*!40000 ALTER TABLE `stores` DISABLE KEYS */;
INSERT INTO `stores` VALUES (1,1,'Pusaka Rasa Pidie','pusaka-rasa-pidie','Cut Mutia','Cita rasa dan hasil bumi pilihan dari tangan keluarga Pidie.','Sigli',NULL,NULL,NULL,NULL,'2026-11-05 02:53:59','2026-11-05 02:53:59'),(2,2,'UMKM Tangse','umkm-tangse','Pelaku UMKM Tangse','Produk pilihan dari pelaku usaha lokal Tangse.','Tangse',NULL,NULL,NULL,NULL,'2026-11-05 02:53:59','2026-11-05 02:53:59'),(3,3,'UMKM Mutiara','umkm-mutiara','Pelaku UMKM Mutiara','Produk pilihan dari pelaku usaha lokal Mutiara.','Mutiara',NULL,NULL,NULL,NULL,'2026-11-05 02:53:59','2026-11-05 02:53:59'),(4,4,'UMKM Mutiara Timur','umkm-mutiara-timur','Pelaku UMKM Mutiara Timur','Produk pilihan dari pelaku usaha lokal Mutiara Timur.','Mutiara Timur',NULL,NULL,NULL,NULL,'2026-11-05 02:54:00','2026-11-05 02:54:00'),(5,5,'UMKM Sakti','umkm-sakti','Pelaku UMKM Sakti','Produk pilihan dari pelaku usaha lokal Sakti.','Sakti',NULL,NULL,NULL,NULL,'2026-11-05 02:54:00','2026-11-05 02:54:00'),(6,6,'UMKM Padang Tiji','umkm-padang-tiji','Pelaku UMKM Padang Tiji','Produk pilihan dari pelaku usaha lokal Padang Tiji.','Padang Tiji',NULL,NULL,NULL,NULL,'2026-11-05 02:54:00','2026-11-05 02:54:00'),(7,7,'UMKM Delima','umkm-delima','Pelaku UMKM Delima','Produk pilihan dari pelaku usaha lokal Delima.','Delima',NULL,NULL,NULL,NULL,'2026-11-05 02:54:01','2026-11-05 02:54:01'),(8,11,'kide_kueh_mak_ni','kide-kueh-mak-ni','wilda rahma','menjual kueh basah dan kering','Sakti','stores/logos/rsdDwbXI9833KgkaF3sADTGwESB66DyoykhJvyUw.jpg','stores/banners/84xM6XIIz9u6UJUEeyX6MWVFSb4LwDif2kXyV3HA.jpg','083142536777','wildarahma213@gmail.com','2026-11-09 21:55:47','2026-11-09 21:55:47'),(9,13,'indah pusaka','indah-pusaka','Gotik','enak dan mantap','Sigli',NULL,'stores/banners/kPJ25B4EFe0MEHL7r0hAWuuzM29fO3j1AcwZlUBT.png','083142536777','daskiagotik2@gmail.com','2026-11-14 05:56:29','2026-11-14 05:56:29');
/*!40000 ALTER TABLE `stores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'buyer',
  `phone` varchar(30) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(24) DEFAULT NULL,
  `profile_photo_path` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Cut Mutia','umkm@warungpidie.test',NULL,'$2y$12$DToIuHwF5LcomWUoLwaJ8ex/fATxhW1zMkoNC855FWnqTRiB2eCiW','seller','081234567890',NULL,'2026-11-05 02:53:59','2026-11-13 04:22:48',NULL,NULL,NULL),(2,'Pelaku UMKM Tangse','toko.tangse@warungpidie.test',NULL,'$2y$12$B6Hye6CXz2t0iHMdK7PAcexvsxCMqZ0dWIlIBvQVlDj3N95eSFKJ6','seller',NULL,NULL,'2026-11-05 02:53:59','2026-11-13 04:22:48',NULL,NULL,NULL),(3,'Pelaku UMKM Mutiara','toko.mutiara@warungpidie.test',NULL,'$2y$12$HX.4owNeDYfSNkBgRioMVOvM2qbUwINpMaHe74R3MKeLU2D2.ykLO','seller',NULL,NULL,'2026-11-05 02:53:59','2026-11-13 04:22:48',NULL,NULL,NULL),(4,'Pelaku UMKM Mutiara Timur','toko.mutiara-timur@warungpidie.test',NULL,'$2y$12$QXNLwjZ9TA3RVSQODSUAFeZo406HKnl6yVZh.oAAuFgQ6vYfARwO.','seller',NULL,NULL,'2026-11-05 02:54:00','2026-11-13 04:22:49',NULL,NULL,NULL),(5,'Pelaku UMKM Sakti','toko.sakti@warungpidie.test',NULL,'$2y$12$fAMlIxZGQrFqpQ7PXdu5MuNr0ucieBNTZWEPVKS1jDVDcF1ipqdxG','seller',NULL,NULL,'2026-11-05 02:54:00','2026-11-13 04:22:49',NULL,NULL,NULL),(6,'Pelaku UMKM Padang Tiji','toko.padang-tiji@warungpidie.test',NULL,'$2y$12$wa92fQsnExgj5TpzSGBCnelO84pBbrj5gqRXTJPJZfxBJwpgdIp.6','seller',NULL,NULL,'2026-11-05 02:54:00','2026-11-13 04:22:50',NULL,NULL,NULL),(7,'Pelaku UMKM Delima','toko.delima@warungpidie.test',NULL,'$2y$12$AVwgz5XQpN8wlNRoQku6WeCiiLucn/hy1LJ3lQ4hcXz2Nc6Nr.QkC','seller',NULL,NULL,'2026-11-05 02:54:01','2026-11-13 04:22:50',NULL,NULL,NULL),(8,'Admin Warung Pidie','admin@warungpidie.test',NULL,'$2y$12$BztjXQr8qs9ZCWfxVTs08ei2WnG/Wq4eFhT98e0z3QY4YZJ0hJ6zC','admin',NULL,NULL,'2026-11-05 02:54:01','2026-11-13 04:22:50',NULL,NULL,NULL),(9,'zaskia','kiayaa93@gmail.com',NULL,'$2y$12$G8D6OpVRkAx0.TQtNxYqU.D31kAsW3mv4lWbWGEYJ4Aej6.sjHHl2','buyer','08655168119',NULL,'2026-11-05 03:09:46','2026-11-05 03:09:46',NULL,NULL,NULL),(10,'wilda','wildarahma52@gmail.com',NULL,'$2y$12$8U.EF77u6lxlHvizdUPWYuQm586eIx.ooxDXFmYSWa6pqWBvAVaB2','buyer','083254152678',NULL,'2026-11-09 01:54:28','2026-11-09 01:54:28',NULL,NULL,NULL),(11,'wilda rahma','wildarahma213@gmail.com',NULL,'$2y$12$KKSLr/HmnJ1BdzLpU5WYC.GeoVZROBlcLgkmkITfOjZRm96KOf2mK','seller','083142536777',NULL,'2026-11-09 21:38:56','2026-11-09 21:38:56',NULL,NULL,NULL),(12,'Pembeli Pidie','pembeli@warungpidie.test',NULL,'$2y$12$1rKTf4I28./epJZOk/yw5.sNWupp0Y7L.aJarCTGIQ9300GgaBNIK','buyer','081234567890',NULL,'2026-11-13 04:22:51','2026-11-13 04:22:51',NULL,NULL,NULL),(13,'toko Gotik','daskiagotik2@gmail.com',NULL,'$2y$12$wPjLAp5eUsLfSuq5Q8q10eLXtGKr049Acpq07Q0raq0RQicSsMhBi','seller','083142536777',NULL,'2026-11-14 05:55:17','2026-11-14 05:55:17',NULL,NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_product_id_unique` (`user_id`,`product_id`),
  KEY `wishlists_product_id_foreign` (`product_id`),
  CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-09 14:34:58
