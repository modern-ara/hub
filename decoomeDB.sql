/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.13-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: moderna2_decoomefinal
-- ------------------------------------------------------
-- Server version	11.4.13-MariaDB-cll-lve-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `active_codes`
--

DROP TABLE IF EXISTS `active_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `active_codes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `code` int(11) NOT NULL,
  `expired_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `active_codes_user_id_code_unique` (`user_id`,`code`),
  CONSTRAINT `active_codes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `active_codes`
--

LOCK TABLES `active_codes` WRITE;
/*!40000 ALTER TABLE `active_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `active_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ad_pending_boosts`
--

DROP TABLE IF EXISTS `ad_pending_boosts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ad_pending_boosts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ad_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `boost_type` varchar(40) NOT NULL,
  `days` int(10) unsigned NOT NULL DEFAULT 1,
  `amount` bigint(20) unsigned NOT NULL DEFAULT 0,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `applied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ad_pending_boosts_ad_id_status_index` (`ad_id`,`status`),
  KEY `ad_pending_boosts_ad_id_index` (`ad_id`),
  KEY `ad_pending_boosts_user_id_index` (`user_id`),
  KEY `ad_pending_boosts_boost_type_index` (`boost_type`),
  KEY `ad_pending_boosts_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ad_pending_boosts`
--

LOCK TABLES `ad_pending_boosts` WRITE;
/*!40000 ALTER TABLE `ad_pending_boosts` DISABLE KEYS */;
/*!40000 ALTER TABLE `ad_pending_boosts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ad_renewal_reminder_logs`
--

DROP TABLE IF EXISTS `ad_renewal_reminder_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ad_renewal_reminder_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ad_id` bigint(20) unsigned NOT NULL,
  `expired_at` datetime NOT NULL,
  `sms_sent_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ad_renewal_reminder_unique` (`ad_id`,`expired_at`),
  KEY `ad_renewal_reminder_logs_created_at_index` (`created_at`),
  CONSTRAINT `ad_renewal_reminder_logs_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ad_renewal_reminder_logs`
--

LOCK TABLES `ad_renewal_reminder_logs` WRITE;
/*!40000 ALTER TABLE `ad_renewal_reminder_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `ad_renewal_reminder_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ads`
--

DROP TABLE IF EXISTS `ads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ads` (
  `title` text DEFAULT NULL,
  `slug` varchar(191) DEFAULT NULL,
  `price` varchar(191) DEFAULT NULL,
  `currency` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'awaiting',
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `city_id` bigint(20) unsigned DEFAULT NULL,
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `type` varchar(191) NOT NULL DEFAULT 'normal',
  `main_category_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `location` varchar(100) DEFAULT NULL,
  `location_lat` decimal(10,7) DEFAULT NULL,
  `location_lng` decimal(10,7) DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `expired_at` datetime DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `fields_cache` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`fields_cache`)),
  `thumb` varchar(191) NOT NULL DEFAULT '0',
  `city_name` varchar(80) DEFAULT NULL,
  `sub_category_id` bigint(20) unsigned DEFAULT NULL,
  `likes_count` int(11) NOT NULL DEFAULT 0,
  `aparat_video` varchar(100) DEFAULT NULL,
  `submit_price` int(11) DEFAULT NULL,
  `payment_status` enum('paid','awaiting','free','awaiting_payment','awaiting_receipt_confirmation') NOT NULL DEFAULT 'awaiting',
  `badges` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`badges`)),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `neighborhood_id` bigint(20) unsigned DEFAULT NULL,
  `link` varchar(191) DEFAULT NULL,
  `labels` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`labels`)),
  `purchased_count` int(10) unsigned NOT NULL DEFAULT 0,
  `discount_inventory` int(10) unsigned DEFAULT NULL,
  `schedule` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`schedule`)),
  `pricing` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`pricing`)),
  PRIMARY KEY (`id`),
  KEY `ads_user_id_foreign` (`user_id`),
  KEY `ads_slug_index` (`slug`),
  KEY `ads_home_status_published_idx` (`deleted_at`,`status`,`published_at`,`id`),
  KEY `ads_home_city_status_published_idx` (`city_id`,`deleted_at`,`status`,`published_at`,`id`),
  KEY `ads_home_main_cat_status_published_idx` (`main_category_id`,`deleted_at`,`status`,`published_at`,`id`),
  KEY `ads_home_category_status_published_idx` (`category_id`,`deleted_at`,`status`,`published_at`,`id`),
  KEY `ads_home_sub_cat_status_published_idx` (`sub_category_id`,`deleted_at`,`status`,`published_at`,`id`),
  KEY `ads_home_neighborhood_status_published_idx` (`neighborhood_id`,`deleted_at`,`status`,`published_at`,`id`),
  KEY `ads_home_published_idx` (`deleted_at`,`published_at`,`id`),
  KEY `ads_home_city_published_idx` (`city_id`,`deleted_at`,`published_at`,`id`),
  KEY `ads_home_main_cat_published_idx` (`main_category_id`,`deleted_at`,`published_at`,`id`),
  KEY `ads_home_category_published_idx` (`category_id`,`deleted_at`,`published_at`,`id`),
  KEY `ads_home_sub_cat_published_idx` (`sub_category_id`,`deleted_at`,`published_at`,`id`),
  KEY `ads_home_neighborhood_published_idx` (`neighborhood_id`,`deleted_at`,`published_at`,`id`),
  KEY `ads_map_location_idx` (`location_lat`,`location_lng`),
  KEY `ads_map_status_location_idx` (`status`,`location_lat`,`location_lng`),
  KEY `ads_map_main_cat_location_idx` (`main_category_id`,`location_lat`,`location_lng`),
  KEY `ads_map_cat_location_idx` (`category_id`,`location_lat`,`location_lng`),
  KEY `ads_map_sub_cat_location_idx` (`sub_category_id`,`location_lat`,`location_lng`),
  KEY `ads_status_expired_at_idx` (`status`,`expired_at`),
  CONSTRAINT `ads_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ads_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ads_main_category_id_foreign` FOREIGN KEY (`main_category_id`) REFERENCES `main_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ads_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ads_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ads`
--

LOCK TABLES `ads` WRITE;
/*!40000 ALTER TABLE `ads` DISABLE KEYS */;
INSERT INTO `ads` (`title`, `slug`, `price`, `currency`, `description`, `status`, `category_id`, `user_id`, `city_id`, `id`, `created_at`, `updated_at`, `type`, `main_category_id`, `location`, `location_lat`, `location_lng`, `published_at`, `expired_at`, `details`, `fields_cache`, `thumb`, `city_name`, `sub_category_id`, `likes_count`, `aparat_video`, `submit_price`, `payment_status`, `badges`, `deleted_at`, `neighborhood_id`, `link`, `labels`, `purchased_count`, `discount_inventory`, `schedule`, `pricing`) VALUES ('میز تلویزیون جلوه','duib-myz-tloyzyon-gloh','16780000',NULL,'تولید شده از ام دی اف درجه یک\n','published',74,1,73,1,'2026-08-15 21:23:13','2026-08-16 06:02:16','normal',11,'32.37560021213257,51.559031344534894',32.3756002,51.5590313,'2026-08-16 01:01:21','2026-09-15 01:01:21','{\"6932016d28737\":\"\\u0646\\u0648\",\"692372f0b4565\":\"160\",\"6932001492563\":\"\\u062a\\u062d\\u0648\\u06cc\\u0644 \\u062d\\u0636\\u0648\\u0631\\u06cc|\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0627 \\u0628\\u0627\\u0631\\u0628\\u0631\\u06cc \\/ \\u0627\\u062a\\u0648\\u0628\\u0648\\u0633|\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0647 \\u06a9\\u0644 \\u06a9\\u0634\\u0648\\u0631\",\"692373a62165f\":\"35\",\"692373b1815f5\":\"40\",\"692371a0d9bfd\":\"\\u0627\\u0645 \\u062f\\u06cc \\u0627\\u0641\",\"69237215bcb1a\":\"\\u0645\\u062f\\u0631\\u0646\",\"69237a6a47f81\":\"\\u0645\\u062a\\u062d\\u0631\\u06a9\",\"69237843525fd\":\"true\",\"6923783186567\":\"false\",\"6923784e4a452\":\"false\",\"6929d38dd5c49\":\"false\"}','[{\"key\":\"وضعیت محصول\",\"value\":\"نو\",\"type\":\"multipleSelect\",\"suffix\":null,\"icon\":\"\"},{\"key\":\"طول\",\"value\":\"160\",\"type\":\"number\",\"suffix\":\"سانتیمتر\",\"icon\":\"\"},{\"key\":\"وضعیت ارسال\",\"value\":\"تحویل حضوری|ارسال با باربری \\/ اتوبوس|ارسال به کل کشور\",\"type\":\"multipleSelect\",\"suffix\":null,\"icon\":\"\"},{\"key\":\"عرض\",\"value\":\"35\",\"type\":\"number\",\"suffix\":\"سانتیمتر\",\"icon\":\"\"},{\"key\":\"ارتفاع\",\"value\":\"40\",\"type\":\"number\",\"suffix\":\"سانتیمتر\",\"icon\":\"\"},{\"key\":\"جنس\",\"value\":\"ام دی اف\",\"type\":\"select\",\"suffix\":null,\"icon\":\"\"},{\"key\":\"سبک طراحی\",\"value\":\"مدرن\",\"type\":\"select\",\"suffix\":null,\"icon\":\"\"},{\"key\":\"قابلیت حرکت\",\"value\":\"متحرک\",\"type\":\"select\",\"suffix\":null,\"icon\":\"\"},{\"key\":\"کشو\",\"value\":\"true\",\"type\":\"feature\",\"suffix\":null,\"icon\":\"\"},{\"key\":\"قابلیت نصب روی دیوار\",\"value\":\"false\",\"type\":\"feature\",\"suffix\":null,\"icon\":\"\"},{\"key\":\"کمد\",\"value\":\"false\",\"type\":\"feature\",\"suffix\":null,\"icon\":\"\"},{\"key\":\"نور مخفی\",\"value\":\"false\",\"type\":\"feature\",\"suffix\":null,\"icon\":\"\"}]','3','زیباشهر',NULL,0,NULL,NULL,'free','[\"SecurePayment\"]',NULL,NULL,NULL,'{\"\\u0637\\u0648\\u0644\":\"160\",\"\\u062c\\u0646\\u0633\":\"\\u0627\\u0645 \\u062f\\u06cc \\u0627\\u0641\"}',0,NULL,'[{\"day\":\"saturday\",\"is_full_time\":false,\"ranges\":[{\"start\":\"09:00\",\"end\":\"22:00\"}]},{\"day\":\"sunday\",\"is_full_time\":false,\"ranges\":[{\"start\":\"09:00\",\"end\":\"22:00\"}]},{\"day\":\"monday\",\"is_full_time\":false,\"ranges\":[{\"start\":\"09:00\",\"end\":\"22:00\"}]},{\"day\":\"tuesday\",\"is_full_time\":false,\"ranges\":[{\"start\":\"09:00\",\"end\":\"22:00\"}]},{\"day\":\"wednesday\",\"is_full_time\":false,\"ranges\":[{\"start\":\"09:00\",\"end\":\"22:00\"}]},{\"day\":\"thursday\",\"is_full_time\":false,\"ranges\":[{\"start\":\"09:00\",\"end\":\"22:00\"}]},{\"day\":\"friday\",\"is_full_time\":false,\"ranges\":[{\"start\":\"09:00\",\"end\":\"22:00\"}]}]',NULL);
/*!40000 ALTER TABLE `ads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ads_data`
--

DROP TABLE IF EXISTS `ads_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ads_data` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ad_id` bigint(20) unsigned NOT NULL,
  `wallet` enum('gift','income','balance') NOT NULL DEFAULT 'gift',
  `reject_reason` varchar(191) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ads_data_ad_id_unique` (`ad_id`),
  CONSTRAINT `ads_data_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ads_data`
--

LOCK TABLES `ads_data` WRITE;
/*!40000 ALTER TABLE `ads_data` DISABLE KEYS */;
/*!40000 ALTER TABLE `ads_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ads_quota`
--

DROP TABLE IF EXISTS `ads_quota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ads_quota` (
  `published_at` timestamp NULL DEFAULT NULL,
  `ad_id` int(11) NOT NULL,
  `main_category_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `user_id` bigint(20) unsigned NOT NULL,
  KEY `ads_quota_main_category_id_foreign` (`main_category_id`),
  KEY `ads_quota_user_id_foreign` (`user_id`),
  CONSTRAINT `ads_quota_main_category_id_foreign` FOREIGN KEY (`main_category_id`) REFERENCES `main_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ads_quota_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ads_quota`
--

LOCK TABLES `ads_quota` WRITE;
/*!40000 ALTER TABLE `ads_quota` DISABLE KEYS */;
INSERT INTO `ads_quota` (`published_at`, `ad_id`, `main_category_id`, `user_id`) VALUES (NULL,1,11,1);
/*!40000 ALTER TABLE `ads_quota` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blocked_phrases`
--

DROP TABLE IF EXISTS `blocked_phrases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `blocked_phrases` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `phrase` varchar(191) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blocked_phrases_phrase_unique` (`phrase`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blocked_phrases`
--

LOCK TABLES `blocked_phrases` WRITE;
/*!40000 ALTER TABLE `blocked_phrases` DISABLE KEYS */;
/*!40000 ALTER TABLE `blocked_phrases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blocks`
--

DROP TABLE IF EXISTS `blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `blocks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `blocker_id` int(11) NOT NULL,
  `blockee_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blocks_blocker_id_blockee_id_unique` (`blocker_id`,`blockee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blocks`
--

LOCK TABLES `blocks` WRITE;
/*!40000 ALTER TABLE `blocks` DISABLE KEYS */;
/*!40000 ALTER TABLE `blocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blog_categories`
--

DROP TABLE IF EXISTS `blog_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `blog_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `seo_title` varchar(250) DEFAULT NULL,
  `seo_description` varchar(300) DEFAULT NULL,
  `seo_content` text DEFAULT NULL,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_categories_slug_unique` (`slug`),
  KEY `blog_categories_parent_id_foreign` (`parent_id`),
  CONSTRAINT `blog_categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `blog_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog_categories`
--

LOCK TABLES `blog_categories` WRITE;
/*!40000 ALTER TABLE `blog_categories` DISABLE KEYS */;
INSERT INTO `blog_categories` (`id`, `name`, `slug`, `seo_title`, `seo_description`, `seo_content`, `parent_id`, `created_at`, `updated_at`) VALUES (1,'آموزشی','آموزشی',NULL,NULL,NULL,NULL,'2026-11-24 15:33:05','2026-11-24 15:33:05');
/*!40000 ALTER TABLE `blog_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blog_comments`
--

DROP TABLE IF EXISTS `blog_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `blog_comments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `text` text NOT NULL,
  `published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `blog_comments_user_id_foreign` (`user_id`),
  KEY `blog_comments_post_id_published_created_at_index` (`post_id`,`published`,`created_at`),
  KEY `blog_comments_published_index` (`published`),
  CONSTRAINT `blog_comments_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `blog_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog_comments`
--

LOCK TABLES `blog_comments` WRITE;
/*!40000 ALTER TABLE `blog_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `blog_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `book_marks`
--

DROP TABLE IF EXISTS `book_marks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `book_marks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ad_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `book_marks_ad_id_user_id_unique` (`ad_id`,`user_id`),
  KEY `book_marks_user_id_foreign` (`user_id`),
  CONSTRAINT `book_marks_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `book_marks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `book_marks`
--

LOCK TABLES `book_marks` WRITE;
/*!40000 ALTER TABLE `book_marks` DISABLE KEYS */;
/*!40000 ALTER TABLE `book_marks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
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
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES ('6a80c9b5cbaa7_cache_356a192b7913b04c54574d18c28d46e6395428ab','i:1;',1786829322),
('6a80c9b5cbaa7_cache_356a192b7913b04c54574d18c28d46e6395428ab:timer','i:1786829322;',1786829322),
('6a80c9b5cbaa7_cache_97e6baeb0e2d6ca1fd20490e606388a7539a5536','i:1;',1786825262),
('6a80c9b5cbaa7_cache_97e6baeb0e2d6ca1fd20490e606388a7539a5536:timer','i:1786825262;',1786825262),
('6a80c9b5cbaa7_cache_listing:similar-ads:v1:1:category:25004dc84c62cedeb18964d9f36f95c7','a:0:{}',1795061919),
('6a80c9b5cbaa7_cache_otp-send|09d21205d3cf87877e1a03fa92e348c8416a66ba','i:1;',1793611851),
('6a80c9b5cbaa7_cache_otp-send|09d21205d3cf87877e1a03fa92e348c8416a66ba:timer','i:1793611851;',1793611851),
('6a80c9b5cbaa7_cache_otp-send|2476e9090e73086d996e4b71499bac937e3529b8','i:1;',1786829486),
('6a80c9b5cbaa7_cache_otp-send|2476e9090e73086d996e4b71499bac937e3529b8:timer','i:1786829486;',1786829486),
('6a80c9b5cbaa7_cache_otp-send|8346e393778b40fcffdd83cd0e671707e1d17524','i:1;',1788789399),
('6a80c9b5cbaa7_cache_otp-send|8346e393778b40fcffdd83cd0e671707e1d17524:timer','i:1788789399;',1788789399),
('6a80c9b5cbaa7_cache_otp-send|b6eedfc53389fed5b0195caf4fea636e95ef52e3','i:1;',1788771260),
('6a80c9b5cbaa7_cache_otp-send|b6eedfc53389fed5b0195caf4fea636e95ef52e3:timer','i:1788771260;',1788771260),
('6a80c9b5cbaa7_cache_otp-send|ce4683e98ba53b2a9be01e1a28abdfcea0ce65dd','i:1;',1792869696),
('6a80c9b5cbaa7_cache_otp-send|ce4683e98ba53b2a9be01e1a28abdfcea0ce65dd:timer','i:1792869696;',1792869696);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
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
-- Table structure for table `calllogs`
--

DROP TABLE IF EXISTS `calllogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `calllogs` (
  `number` text NOT NULL,
  `refferlink` text DEFAULT NULL,
  `ip` text DEFAULT NULL,
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `calllogs`
--

LOCK TABLES `calllogs` WRITE;
/*!40000 ALTER TABLE `calllogs` DISABLE KEYS */;
/*!40000 ALTER TABLE `calllogs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campaigns`
--

DROP TABLE IF EXISTS `campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaigns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `capacity_unit` enum('K','M') NOT NULL,
  `capacity_value` int(11) NOT NULL,
  `price_per_k` decimal(10,2) NOT NULL,
  `start_date` datetime NOT NULL,
  `campaign_type` varchar(191) NOT NULL,
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attachments`)),
  `status` enum('draft','active','paused','completed','cancelled') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campaigns`
--

LOCK TABLES `campaigns` WRITE;
/*!40000 ALTER TABLE `campaigns` DISABLE KEYS */;
/*!40000 ALTER TABLE `campaigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `slug` varchar(191) NOT NULL,
  `seo_title` text DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `name` text NOT NULL,
  `type` varchar(191) DEFAULT 'enabled',
  `main_category_id` bigint(20) unsigned NOT NULL,
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `NumberStatus` enum('withNumber','withoutNumber','follow_parents') NOT NULL DEFAULT 'follow_parents',
  `svg` text DEFAULT NULL,
  `price` varchar(191) DEFAULT 'follow_parents',
  `order` int(11) DEFAULT NULL,
  `hasPrice` enum('0','1','follow_parents') NOT NULL DEFAULT 'follow_parents',
  `configs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`configs`)),
  `top_content` text DEFAULT NULL,
  `allowed_users` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_users`)),
  `image_link` varchar(191) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_main_category_id_foreign` (`main_category_id`),
  CONSTRAINT `categories_main_category_id_foreign` FOREIGN KEY (`main_category_id`) REFERENCES `main_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=108 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`slug`, `seo_title`, `seo_description`, `content`, `name`, `type`, `main_category_id`, `id`, `NumberStatus`, `svg`, `price`, `order`, `hasPrice`, `configs`, `top_content`, `allowed_users`, `image_link`) VALUES ('میز-تلویزیون','میز تلویزیون | خرید و فروش تخصصی انواع میز TV مدرن و کلاسیک در دکومی','بازار تخصصی میز تلویزیون برای خرید و فروش انواع میز TV مدرن، مینیمال، دیواری و کلاسیک. آگهی‌های نو و دست‌دوم میز تلویزیون در دکومی','<h3 data-end=\"585\" data-start=\"541\">میز تلویزیون؛ ترکیب نظم، زیبایی و کاربری</h3>\n<p data-end=\"812\" data-start=\"587\">میز تلویزیون فقط یک پایه برای تلویزیون نیست؛ بخشی مهم از دکوراسیون فضای نشیمن است که می&zwnj;تواند هماهنگی کل فضا را شکل دهد. انتخاب درست میز تلویزیون باعث می&zwnj;شود هم چیدمان مرتب&zwnj;تری داشته باشید و هم ظاهر نشیمن حرفه&zwnj;ای&zwnj;تر دیده شود.</p>\n<p data-end=\"909\" data-start=\"814\">در دکومی، میز تلویزیون به&zwnj;صورت تخصصی و جداگانه دسته&zwnj;بندی شده تا انتخاب ساده&zwnj;تر و هدفمندتر باشد.</p>\n<hr data-end=\"914\" data-start=\"911\">\n<h3 data-end=\"969\" data-start=\"916\">چه مدل&zwnj;هایی از میز تلویزیون در دکومی پیدا می&zwnj;شود؟</h3>\n<p data-end=\"1052\" data-start=\"971\">در این دسته می&zwnj;توانید آگهی&zwnj;های متنوعی از مدل&zwnj;های مختلف میز TV را ببینید، از جمله:</p>\n<ul data-end=\"1213\" data-start=\"1053\">\n<li data-end=\"1084\" data-start=\"1053\">\n<p data-end=\"1084\" data-start=\"1055\">میز تلویزیون مدرن و مینیمال</p>\n</li>\n<li data-end=\"1108\" data-start=\"1085\">\n<p data-end=\"1108\" data-start=\"1087\">میز تلویزیون کلاسیک</p>\n</li>\n<li data-end=\"1132\" data-start=\"1109\">\n<p data-end=\"1132\" data-start=\"1111\">میز تلویزیون دیواری</p>\n</li>\n<li data-end=\"1158\" data-start=\"1133\">\n<p data-end=\"1158\" data-start=\"1135\">میز تلویزیون پایه&zwnj;دار</p>\n</li>\n<li data-end=\"1184\" data-start=\"1159\">\n<p data-end=\"1184\" data-start=\"1161\">میز TV کم&zwnj;جا و دیواری</p>\n</li>\n<li data-end=\"1213\" data-start=\"1185\">\n<p data-end=\"1213\" data-start=\"1187\">میز تلویزیون چوبی یا MDF</p>\n</li>\n</ul>\n<p data-end=\"1278\" data-start=\"1215\">تمام این مدل&zwnj;ها در یک بازار تخصصی و قابل مقایسه قرار گرفته&zwnj;اند.</p>\n<hr data-end=\"1283\" data-start=\"1280\">\n<h3 data-end=\"1339\" data-start=\"1285\">خرید و فروش میز تلویزیون بدون شلوغی بازارهای عمومی</h3>\n<p data-end=\"1595\" data-start=\"1341\">دکومی یک بازار تخصصی دکوراسیون است. این یعنی اگر دنبال میز تلویزیون هستید، لازم نیست میان کالاهای نامرتبط جستجو کنید.<br data-end=\"1461\" data-start=\"1458\">فروشندگان هم می&zwnj;توانند آگهی میز تلویزیون نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید بیشتری بگیرند.</p>\n<hr data-end=\"1600\" data-start=\"1597\">\n<h3 data-end=\"1664\" data-start=\"1602\">چرا دکومی برای خرید و فروش میز تلویزیون انتخاب مناسبی است؟</h3>\n<ul data-end=\"1820\" data-start=\"1666\">\n<li data-end=\"1700\" data-start=\"1666\">\n<p data-end=\"1700\" data-start=\"1668\">تمرکز کامل روی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1738\" data-start=\"1701\">\n<p data-end=\"1738\" data-start=\"1703\">دیده شدن آگهی&zwnj;ها توسط مخاطب واقعی</p>\n</li>\n<li data-end=\"1771\" data-start=\"1739\">\n<p data-end=\"1771\" data-start=\"1741\">امکان مقایسه مدل&zwnj;ها و سبک&zwnj;ها</p>\n</li>\n<li data-end=\"1820\" data-start=\"1772\">\n<p data-end=\"1820\" data-start=\"1774\">مناسب برای میزهای خاص، سفارشی یا تولید محدود</p>\n</li>\n</ul>\n<p data-end=\"1877\" data-start=\"1822\">این تمرکز باعث افزایش بازدید هدفمند و شانس فروش می&zwnj;شود.</p>\n<hr data-end=\"1882\" data-start=\"1879\">\n<h3 data-end=\"1919\" data-start=\"1884\">نکته مهم در انتخاب میز تلویزیون</h3>\n<p data-end=\"2115\" data-start=\"1921\">قبل از خرید، به ابعاد تلویزیون، فضای نشیمن، ارتفاع مناسب دید و فضای نگهداری مورد نیاز توجه کنید. هماهنگی رنگ و سبک میز تلویزیون با مبلمان و دکوراسیون اطراف، تاثیر زیادی در زیبایی نهایی فضا دارد.</p>','میز تلویزیون','enabled',11,74,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',6,'follow_parents','\"[\\\"link\\\",\\\"SecurePayment\\\"]\"','<p>میز تلویزیون مناسب، نظم و زیبایی نشیمن را کامل می&zwnj;کند</p>',NULL,NULL),
('میز-جلو-مبلی-و-عسلی','میز جلو مبلی و عسلی | خرید و فروش تخصصی انواع میز پذیرایی در دکومی','بازار تخصصی میز جلو مبلی و عسلی برای خرید و فروش انواع میز پذیرایی مدرن، کلاسیک، ست جلو مبلی و عسلی. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"591\" data-start=\"545\">میز جلو مبلی و عسلی؛ جزئی کوچک با نقش بزرگ</h3>\n<p data-end=\"792\" data-start=\"593\">میز جلو مبلی و عسلی از آن دسته المان&zwnj;هایی هستند که شاید در نگاه اول ساده به نظر برسند، اما نقش مهمی در کامل شدن دکوراسیون فضای نشیمن دارند. این میزها هم کاربردی هستند و هم به چیدمان فضا هویت می&zwnj;دهند.</p>\n<p data-end=\"879\" data-start=\"794\">در دکومی، این دسته به&zwnj;صورت تخصصی طراحی شده تا انتخاب سریع&zwnj;تر و هدفمندتری داشته باشید.</p>\n<hr data-end=\"884\" data-start=\"881\">\n<h3 data-end=\"940\" data-start=\"886\">چه مدل&zwnj;هایی در دسته میز جلو مبلی و عسلی وجود دارد؟</h3>\n<p data-end=\"1020\" data-start=\"942\">در این بخش می&zwnj;توانید آگهی&zwnj;های متنوعی از مدل&zwnj;های مختلف را مشاهده کنید، از جمله:</p>\n<ul data-end=\"1177\" data-start=\"1021\">\n<li data-end=\"1041\" data-start=\"1021\">\n<p data-end=\"1041\" data-start=\"1023\">میز جلو مبلی تکی</p>\n</li>\n<li data-end=\"1068\" data-start=\"1042\">\n<p data-end=\"1068\" data-start=\"1044\">ست میز جلو مبلی و عسلی</p>\n</li>\n<li data-end=\"1088\" data-start=\"1069\">\n<p data-end=\"1088\" data-start=\"1071\">میز عسلی تودرتو</p>\n</li>\n<li data-end=\"1120\" data-start=\"1089\">\n<p data-end=\"1120\" data-start=\"1091\">میز جلو مبلی مدرن و مینیمال</p>\n</li>\n<li data-end=\"1144\" data-start=\"1121\">\n<p data-end=\"1144\" data-start=\"1123\">میز جلو مبلی کلاسیک</p>\n</li>\n<li data-end=\"1177\" data-start=\"1145\">\n<p data-end=\"1177\" data-start=\"1147\">میز جلو مبلی کم&zwnj;جا و چندکاره</p>\n</li>\n</ul>\n<p data-end=\"1241\" data-start=\"1179\">همه این مدل&zwnj;ها در یک بازار تخصصی و قابل مقایسه قرار گرفته&zwnj;اند.</p>\n<hr data-end=\"1246\" data-start=\"1243\">\n<h3 data-end=\"1288\" data-start=\"1248\">خرید و فروش میز پذیرایی بدون سردرگمی</h3>\n<p data-end=\"1439\" data-start=\"1290\">در بازارهای عمومی، پیدا کردن میز جلو مبلی یا عسلی میان محصولات نامرتبط وقت&zwnj;گیر است. دکومی با تمرکز کامل روی دکوراسیون خانگی، این مشکل را حل کرده است.</p>\n<p data-end=\"1555\" data-start=\"1441\">فروشندگان می&zwnj;توانند آگهی محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و خریداران دقیقاً به همان چیزی برسند که نیاز دارند.</p>\n<hr data-end=\"1560\" data-start=\"1557\">\n<h3 data-end=\"1611\" data-start=\"1562\">چرا دکومی برای میز جلو مبلی و عسلی مناسب است؟</h3>\n<ul data-end=\"1746\" data-start=\"1613\">\n<li data-end=\"1644\" data-start=\"1613\">\n<p data-end=\"1644\" data-start=\"1615\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1672\" data-start=\"1645\">\n<p data-end=\"1672\" data-start=\"1647\">نمایش آگهی به مخاطب هدف</p>\n</li>\n<li data-end=\"1709\" data-start=\"1673\">\n<p data-end=\"1709\" data-start=\"1675\">امکان ثبت آگهی همزمان در چند شهر</p>\n</li>\n<li data-end=\"1746\" data-start=\"1710\">\n<p data-end=\"1746\" data-start=\"1712\">مناسب برای محصولات خاص یا سفارشی</p>\n</li>\n</ul>\n<p data-end=\"1820\" data-start=\"1748\">این ویژگی&zwnj;ها باعث می&zwnj;شود هم فروشنده و هم خریدار تجربه بهتری داشته باشند.</p>\n<hr data-end=\"1825\" data-start=\"1822\">\n<h3 data-end=\"1869\" data-start=\"1827\">نکته مهم در انتخاب میز جلو مبلی و عسلی</h3>\n<p data-end=\"2019\" data-start=\"1871\">به ارتفاع میز نسبت به مبل، فضای رفت&zwnj;وآمد، جنس صفحه و هماهنگی با سبک مبلمان توجه کنید. میزهای عسلی تودرتو برای فضاهای کوچک انتخاب هوشمندانه&zwnj;ای هستند.</p>','میز جلو مبلی و عسلی','enabled',11,75,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[\\\"link\\\",\\\"SecurePayment\\\"]\"','<p>جزئی کوچک که تأثیر بزرگی در نظم و زیبایی نشیمن دارد</p>',NULL,NULL),
('مبل-و-نشیمن','مبل و نشیمن | خرید و فروش تخصصی انواع مبل راحتی، کلاسیک و مدرن در دکومی','بازار تخصصی مبل و نشیمن برای خرید و فروش انواع مبل راحتی، مبل کلاسیک، مبل ال، کاناپه و نشیمن خانگی. آگهی‌های نو و دست‌دوم در دکومی.','<h3 data-end=\"593\" data-start=\"557\">مبل و نشیمن؛ قلب فضای زندگی خانه</h3>\n<p data-end=\"789\" data-start=\"595\">فضای نشیمن جایی است که بیشتر لحظات روز در آن سپری می&zwnj;شود؛ از دورهمی&zwnj;های خانوادگی گرفته تا استراحت روزانه. به همین دلیل، انتخاب درست مبل و نشیمن تأثیر مستقیمی بر راحتی، زیبایی و کاربری خانه دارد.</p>\n<p data-end=\"896\" data-start=\"791\">در دکومی، دسته مبل و نشیمن به&zwnj;صورت تخصصی طراحی شده تا بدون اتلاف وقت، دقیقاً به سراغ محصولات مرتبط بروید.</p>\n<hr data-end=\"901\" data-start=\"898\">\n<h3 data-end=\"953\" data-start=\"903\">چه محصولاتی در دسته مبل و نشیمن قرار می&zwnj;گیرند؟</h3>\n<p data-end=\"1022\" data-start=\"955\">در این بخش می&zwnj;توانید آگهی&zwnj;های متنوعی از محصولات زیر را مشاهده کنید:</p>\n<ul data-end=\"1160\" data-start=\"1023\">\n<li data-end=\"1036\" data-start=\"1023\">\n<p data-end=\"1036\" data-start=\"1025\">مبل راحتی</p>\n</li>\n<li data-end=\"1060\" data-start=\"1037\">\n<p data-end=\"1060\" data-start=\"1039\">مبل کلاسیک و سلطنتی</p>\n</li>\n<li data-end=\"1084\" data-start=\"1061\">\n<p data-end=\"1084\" data-start=\"1063\">مبل ال و مبل مدولار</p>\n</li>\n<li data-end=\"1115\" data-start=\"1085\">\n<p data-end=\"1115\" data-start=\"1087\">کاناپه و نشیمن&zwnj;های تک&zwnj;نفره</p>\n</li>\n<li data-end=\"1137\" data-start=\"1116\">\n<p data-end=\"1137\" data-start=\"1118\">پاف و نیمکت نشیمن</p>\n</li>\n<li data-end=\"1160\" data-start=\"1138\">\n<p data-end=\"1160\" data-start=\"1140\">ست&zwnj;های نشیمن خانگی</p>\n</li>\n</ul>\n<p data-end=\"1243\" data-start=\"1162\">تمرکز دکومی روی دکوراسیون باعث شده همه این محصولات در یک فضای هدفمند قرار بگیرند.</p>\n<hr data-end=\"1248\" data-start=\"1245\">\n<h3 data-end=\"1295\" data-start=\"1250\">خرید و فروش مبل بدون شلوغی بازارهای عمومی</h3>\n<p data-end=\"1500\" data-start=\"1297\">در بازارهای عمومی، مبل در کنار هزاران کالای نامرتبط نمایش داده می&zwnj;شود. اما دکومی یک بازار تخصصی دکوراسیون است؛ جایی که خریدار دقیقاً می&zwnj;داند دنبال چه چیزی است و فروشنده هم مخاطب واقعی خود را پیدا می&zwnj;کند.</p>\n<p data-end=\"1613\" data-start=\"1502\">امکان ثبت آگهی مبل نو یا دست&zwnj;دوم، حتی به&zwnj;صورت همزمان در چند شهر و استان، باعث افزایش بازدید و شانس فروش می&zwnj;شود.</p>\n<hr data-end=\"1618\" data-start=\"1615\">\n<h3 data-end=\"1668\" data-start=\"1620\">چرا دکومی برای مبل و نشیمن انتخاب بهتری است؟</h3>\n<ul data-end=\"1820\" data-start=\"1670\">\n<li data-end=\"1704\" data-start=\"1670\">\n<p data-end=\"1704\" data-start=\"1672\">تمرکز کامل روی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1740\" data-start=\"1705\">\n<p data-end=\"1740\" data-start=\"1707\">دیده شدن آگهی&zwnj;ها توسط مخاطب هدف</p>\n</li>\n<li data-end=\"1773\" data-start=\"1741\">\n<p data-end=\"1773\" data-start=\"1743\">امکان مقایسه سبک&zwnj;ها و مدل&zwnj;ها</p>\n</li>\n<li data-end=\"1820\" data-start=\"1774\">\n<p data-end=\"1820\" data-start=\"1776\">مناسب برای مبل&zwnj;های خاص، سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1891\" data-start=\"1822\">این ویژگی&zwnj;ها باعث می&zwnj;شود تجربه خرید و فروش حرفه&zwnj;ای&zwnj;تر و سریع&zwnj;تر باشد.</p>\n<hr data-end=\"1896\" data-start=\"1893\">\n<h3 data-end=\"1932\" data-start=\"1898\">نکته مهم در انتخاب مبل و نشیمن</h3>\n<p data-end=\"2095\" data-start=\"1934\">قبل از انتخاب مبل، به ابعاد فضا، سبک دکوراسیون، میزان استفاده روزانه و نوع نشیمن توجه کنید. رنگ و جنس پارچه هم نقش مهمی در ماندگاری و هماهنگی با فضای خانه دارند.</p>','مبل و نشیمن','enabled',11,76,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"','<p>مرکز فضای نشیمن خانه را هوشمندانه انتخاب کنید</p>',NULL,NULL),
('دکوریجات-منزل','دکوریجات منزل | خرید و فروش تخصصی لوازم دکوری و تزئینی در دکومی','بازار تخصصی دکوریجات منزل برای خرید و فروش انواع لوازم دکوری، مجسمه، گلدان، اکسسوری تزئینی و وسایل زیبا برای خانه. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"581\" data-start=\"543\">دکوریجات منزل؛ روح و شخصیت در خانه</h3>\n<p data-end=\"763\" data-start=\"583\">دکوریجات منزل نه تنها جنبه تزئینی دارند بلکه شخصیت و سبک خانه را شکل می&zwnj;دهند. از گلدان&zwnj;های زیبا گرفته تا مجسمه&zwnj;ها و لوازم هنری کوچک، هر قطعه می&zwnj;تواند حس و حال متفاوتی به فضا ببخشد.</p>\n<p data-end=\"862\" data-start=\"765\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش دکوریجات ساده، هدفمند و سریع انجام شود.</p>\n<hr data-end=\"867\" data-start=\"864\">\n<h3 data-end=\"917\" data-start=\"869\">چه مدل&zwnj;هایی در دسته دکوریجات منزل موجود است؟</h3>\n<p data-end=\"972\" data-start=\"919\">در این بخش می&zwnj;توانید انواع دکوریجات را مشاهده کنید:</p>\n<ul data-end=\"1091\" data-start=\"973\">\n<li data-end=\"990\" data-start=\"973\">\n<p data-end=\"990\" data-start=\"975\">مجسمه و تندیس</p>\n</li>\n<li data-end=\"1011\" data-start=\"991\">\n<p data-end=\"1011\" data-start=\"993\">گلدان و جاگلدانی</p>\n</li>\n<li data-end=\"1030\" data-start=\"1012\">\n<p data-end=\"1030\" data-start=\"1014\">اکسسوری تزئینی</p>\n</li>\n<li data-end=\"1047\" data-start=\"1031\">\n<p data-end=\"1047\" data-start=\"1033\">شمع و جاشمعی</p>\n</li>\n<li data-end=\"1063\" data-start=\"1048\">\n<p data-end=\"1063\" data-start=\"1050\">ساعت تزئینی</p>\n</li>\n<li data-end=\"1091\" data-start=\"1064\">\n<p data-end=\"1091\" data-start=\"1066\">وسایل هنری و دکوری کوچک</p>\n</li>\n</ul>\n<p data-end=\"1153\" data-start=\"1093\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1158\" data-start=\"1155\">\n<h3 data-end=\"1202\" data-start=\"1160\">خرید و فروش دکوریجات منزل بدون سردرگمی</h3>\n<p data-end=\"1353\" data-start=\"1204\">در بازارهای عمومی، پیدا کردن دکوری مناسب میان محصولات نامرتبط سخت است. دکومی با تمرکز کامل روی دکوراسیون خانگی، مسیر انتخاب و فروش را کوتاه کرده است.</p>\n<p data-end=\"1489\" data-start=\"1355\">فروشندگان می&zwnj;توانند آگهی محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری داشته باشند.</p>\n<hr data-end=\"1494\" data-start=\"1491\">\n<h3 data-end=\"1539\" data-start=\"1496\">چرا دکومی برای دکوریجات منزل مناسب است؟</h3>\n<ul data-end=\"1677\" data-start=\"1541\">\n<li data-end=\"1572\" data-start=\"1541\">\n<p data-end=\"1572\" data-start=\"1543\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1602\" data-start=\"1573\">\n<p data-end=\"1602\" data-start=\"1575\">نمایش آگهی به مخاطب واقعی</p>\n</li>\n<li data-end=\"1635\" data-start=\"1603\">\n<p data-end=\"1635\" data-start=\"1605\">امکان مقایسه مدل&zwnj;ها و سبک&zwnj;ها</p>\n</li>\n<li data-end=\"1677\" data-start=\"1636\">\n<p data-end=\"1677\" data-start=\"1638\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1744\" data-start=\"1679\">تمرکز تخصصی باعث می&zwnj;شود خریدار و فروشنده تجربه بهتری داشته باشند.</p>\n<hr data-end=\"1749\" data-start=\"1746\">\n<h3 data-end=\"1787\" data-start=\"1751\">نکته مهم در انتخاب دکوریجات منزل</h3>\n<p data-end=\"1921\" data-start=\"1789\">به سبک دکوراسیون، رنگ&zwnj;بندی فضا و ابعاد محیط توجه کنید. انتخاب صحیح دکوریجات می&zwnj;تواند فضای خانه را گرم&zwnj;تر، زیباتر و شخصی&zwnj;تر نشان دهد.</p>','دکوریجات منزل','enabled',11,77,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',16,'follow_parents','\"[]\"','<p>فضای خانه خود را با دکوریجات زیبا و منحصر به فرد تزئین کنید</p>',NULL,NULL),
('shelves','کتابخانه و قفسه | خرید و فروش تخصصی انواع قفسه و شلف در دکومی','بازار تخصصی کتابخانه و قفسه برای خرید و فروش انواع کتابخانه ایستاده، دیواری، شلف و قفسه مدرن و کلاسیک. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"574\" data-start=\"532\">کتابخانه و قفسه؛ فراتر از نگهداری ساده</h3>\n<p data-end=\"803\" data-start=\"576\">کتابخانه و قفسه فقط برای چیدن کتاب نیستند؛ آن&zwnj;ها بخشی از هویت بصری خانه محسوب می&zwnj;شوند. از فضای نشیمن گرفته تا اتاق خواب و اتاق کار خانگی، انتخاب درست کتابخانه و قفسه می&zwnj;تواند نظم، زیبایی و کاربری فضا را به&zwnj;طور همزمان ارتقا دهد.</p>\n<p data-end=\"879\" data-start=\"805\">دکومی این دسته را به&zwnj;صورت تخصصی طراحی کرده تا انتخاب دقیق&zwnj;تری داشته باشید.</p>\n<hr data-end=\"884\" data-start=\"881\">\n<h3 data-end=\"940\" data-start=\"886\">چه محصولاتی در دسته کتابخانه و قفسه قرار می&zwnj;گیرند؟</h3>\n<p data-end=\"1015\" data-start=\"942\">در این بخش می&zwnj;توانید آگهی&zwnj;های متنوعی از مدل&zwnj;های مختلف را ببینید، از جمله:</p>\n<ul data-end=\"1139\" data-start=\"1016\">\n<li data-end=\"1036\" data-start=\"1016\">\n<p data-end=\"1036\" data-start=\"1018\">کتابخانه ایستاده</p>\n</li>\n<li data-end=\"1056\" data-start=\"1037\">\n<p data-end=\"1056\" data-start=\"1039\">کتابخانه دیواری</p>\n</li>\n<li data-end=\"1077\" data-start=\"1057\">\n<p data-end=\"1077\" data-start=\"1059\">کتابخانه ماژولار</p>\n</li>\n<li data-end=\"1099\" data-start=\"1078\">\n<p data-end=\"1099\" data-start=\"1080\">قفسه و شلف دیواری</p>\n</li>\n<li data-end=\"1115\" data-start=\"1100\">\n<p data-end=\"1115\" data-start=\"1102\">شلف طبقه&zwnj;ای</p>\n</li>\n<li data-end=\"1139\" data-start=\"1116\">\n<p data-end=\"1139\" data-start=\"1118\">قفسه مدرن و مینیمال</p>\n</li>\n</ul>\n<p data-end=\"1200\" data-start=\"1141\">همه این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1205\" data-start=\"1202\">\n<h3 data-end=\"1253\" data-start=\"1207\">خرید و فروش کتابخانه و قفسه بدون اتلاف وقت</h3>\n<p data-end=\"1405\" data-start=\"1255\">در بازارهای عمومی، پیدا کردن قفسه یا کتابخانه مناسب میان محصولات نامرتبط سخت است. دکومی با تمرکز کامل روی دکوراسیون خانگی، این مسیر را کوتاه کرده است.</p>\n<p data-end=\"1542\" data-start=\"1407\">فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت آگهی کنند و آن را همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری بگیرند.</p>\n<hr data-end=\"1547\" data-start=\"1544\">\n<h3 data-end=\"1602\" data-start=\"1549\">چرا دکومی انتخاب مناسبی برای کتابخانه و قفسه است؟</h3>\n<ul data-end=\"1737\" data-start=\"1604\">\n<li data-end=\"1635\" data-start=\"1604\">\n<p data-end=\"1635\" data-start=\"1606\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1668\" data-start=\"1636\">\n<p data-end=\"1668\" data-start=\"1638\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1701\" data-start=\"1669\">\n<p data-end=\"1701\" data-start=\"1671\">امکان مقایسه مدل&zwnj;ها و سبک&zwnj;ها</p>\n</li>\n<li data-end=\"1737\" data-start=\"1702\">\n<p data-end=\"1737\" data-start=\"1704\">مناسب برای محصولات خاص و سفارشی</p>\n</li>\n</ul>\n<p data-end=\"1806\" data-start=\"1739\">این تمرکز باعث افزایش دیده&zwnj;شدن آگهی&zwnj;ها و تصمیم&zwnj;گیری راحت&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1811\" data-start=\"1808\">\n<h3 data-end=\"1851\" data-start=\"1813\">نکته مهم در انتخاب کتابخانه و قفسه</h3>\n<p data-end=\"2010\" data-start=\"1853\">قبل از انتخاب، به محل نصب، تحمل وزن، عمق طبقات و هماهنگی با سبک دکوراسیون توجه کنید. کتابخانه&zwnj;های ماژولار برای فضاهای قابل تغییر، گزینه&zwnj;ای انعطاف&zwnj;پذیر هستند.</p>','کتابخانه و قفسه','enabled',11,78,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',8,'follow_parents','\"[]\"','<p>نظم، نمایش و زیبایی را همزمان به فضای خانه اضافه کنید</p>',NULL,NULL),
('console-mirror','کنسول و آینه | خرید و فروش تخصصی کنسول، آینه و میز ورودی در دکومی','کنسول و آینه | خرید و فروش تخصصی کنسول، آینه و میز ورودی در دکومی','<h3 data-end=\"602\" data-start=\"559\">کنسول و آینه؛ ترکیبی از زیبایی و کاربرد</h3>\n<p data-end=\"797\" data-start=\"604\">کنسول و آینه نه تنها عملکردی هستند، بلکه جلوه&zwnj;ای خاص به ورودی و فضای نشیمن خانه می&zwnj;بخشند. یک کنسول مناسب، فضای نگهداری کاربردی ایجاد می&zwnj;کند و آینه باعث بازتاب نور و بزرگ&zwnj;تر دیده شدن فضا می&zwnj;شود.</p>\n<p data-end=\"901\" data-start=\"799\">در دکومی، این دسته به صورت تخصصی طراحی شده تا خریداران و فروشندگان دقیقاً به سراغ محصولات مرتبط بروند.</p>\n<hr data-end=\"906\" data-start=\"903\">\n<h3 data-end=\"955\" data-start=\"908\">چه محصولاتی در دسته کنسول و آینه موجود است؟</h3>\n<p data-end=\"1006\" data-start=\"957\">در این دسته می&zwnj;توانید انواع محصول را مشاهده کنید:</p>\n<ul data-end=\"1140\" data-start=\"1007\">\n<li data-end=\"1028\" data-start=\"1007\">\n<p data-end=\"1028\" data-start=\"1009\">کنسول و میز ورودی</p>\n</li>\n<li data-end=\"1052\" data-start=\"1029\">\n<p data-end=\"1052\" data-start=\"1031\">آینه قدی و دکوراتیو</p>\n</li>\n<li data-end=\"1083\" data-start=\"1053\">\n<p data-end=\"1083\" data-start=\"1055\">آینه با قاب کلاسیک یا مدرن</p>\n</li>\n<li data-end=\"1112\" data-start=\"1084\">\n<p data-end=\"1112\" data-start=\"1086\">کنسول با کشو یا فضای باز</p>\n</li>\n<li data-end=\"1140\" data-start=\"1113\">\n<p data-end=\"1140\" data-start=\"1115\">کنسول چندکاره و چندطبقه</p>\n</li>\n</ul>\n<p data-end=\"1202\" data-start=\"1142\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1207\" data-start=\"1204\">\n<h3 data-end=\"1243\" data-start=\"1209\">خرید و فروش تخصصی کنسول و آینه</h3>\n<p data-end=\"1450\" data-start=\"1245\">دکومی با تمرکز کامل روی دکوراسیون خانگی، خرید و فروش را ساده کرده است. فروشندگان می&zwnj;توانند آگهی محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1455\" data-start=\"1452\">\n<h3 data-end=\"1507\" data-start=\"1457\">چرا دکومی برای کنسول و آینه انتخاب مناسبی است؟</h3>\n<ul data-end=\"1645\" data-start=\"1509\">\n<li data-end=\"1540\" data-start=\"1509\">\n<p data-end=\"1540\" data-start=\"1511\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1570\" data-start=\"1541\">\n<p data-end=\"1570\" data-start=\"1543\">نمایش آگهی به مخاطب واقعی</p>\n</li>\n<li data-end=\"1603\" data-start=\"1571\">\n<p data-end=\"1603\" data-start=\"1573\">امکان مقایسه مدل&zwnj;ها و سبک&zwnj;ها</p>\n</li>\n<li data-end=\"1645\" data-start=\"1604\">\n<p data-end=\"1645\" data-start=\"1606\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1724\" data-start=\"1647\">تمرکز تخصصی باعث افزایش دیده شدن آگهی و تصمیم&zwnj;گیری بهتر برای خریداران می&zwnj;شود.</p>\n<hr data-end=\"1729\" data-start=\"1726\">\n<h3 data-end=\"1766\" data-start=\"1731\">نکته مهم در انتخاب کنسول و آینه</h3>\n<p data-end=\"1929\" data-start=\"1768\">ابعاد فضا، ارتفاع کنسول، سبک دکوراسیون و جنس آینه از نکات مهم انتخاب هستند. ترکیب درست کنسول و آینه می&zwnj;تواند ورودی یا نشیمن شما را هم زیباتر و هم کاربردی&zwnj;تر کند.</p>','کنسول و آینه','enabled',11,79,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',10,'follow_parents','\"[]\"','<p>جزئیات ورودی و نشیمن خانه را با کنسول و آینه زیبا و کاربردی کامل کنید</p>',NULL,NULL),
('dining-table','میز ناهارخوری | خرید و فروش تخصصی میز غذاخوری مدرن و کلاسیک در دکومی','بازار تخصصی میز ناهارخوری برای خرید و فروش انواع میز غذاخوری مدرن، کلاسیک، چوبی، شیشه‌ای و ست میز و صندلی. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"584\" data-start=\"553\">میز ناهارخوری؛ قلب گرم خانه</h3>\n<p data-end=\"771\" data-start=\"586\">میز ناهارخوری مرکز مهمی در خانه است که دورهمی&zwnj;ها، وعده&zwnj;های غذایی و خاطرات خانوادگی را شکل می&zwnj;دهد. انتخاب میز مناسب، هماهنگ با سبک دکوراسیون و فضای خانه، باعث راحتی و زیبایی محیط می&zwnj;شود.</p>\n<p data-end=\"871\" data-start=\"773\">در دکومی، این دسته به صورت تخصصی طراحی شده تا انتخاب و مقایسه مدل&zwnj;های مختلف ساده&zwnj;تر و هدفمند باشد.</p>\n<hr data-end=\"876\" data-start=\"873\">\n<h3 data-end=\"930\" data-start=\"878\">چه مدل&zwnj;هایی از میز ناهارخوری در دکومی موجود است؟</h3>\n<p data-end=\"989\" data-start=\"932\">در این دسته می&zwnj;توانید انواع میز ناهارخوری را مشاهده کنید:</p>\n<ul data-end=\"1126\" data-start=\"990\">\n<li data-end=\"1012\" data-start=\"990\">\n<p data-end=\"1012\" data-start=\"992\">میز ناهارخوری مدرن</p>\n</li>\n<li data-end=\"1037\" data-start=\"1013\">\n<p data-end=\"1037\" data-start=\"1015\">میز ناهارخوری کلاسیک</p>\n</li>\n<li data-end=\"1057\" data-start=\"1038\">\n<p data-end=\"1057\" data-start=\"1040\">میز چوبی یا MDF</p>\n</li>\n<li data-end=\"1080\" data-start=\"1058\">\n<p data-end=\"1080\" data-start=\"1060\">میز شیشه&zwnj;ای و فلزی</p>\n</li>\n<li data-end=\"1107\" data-start=\"1081\">\n<p data-end=\"1107\" data-start=\"1083\">میز گرد، مستطیل و مربع</p>\n</li>\n<li data-end=\"1126\" data-start=\"1108\">\n<p data-end=\"1126\" data-start=\"1110\">ست میز و صندلی</p>\n</li>\n</ul>\n<p data-end=\"1191\" data-start=\"1128\">تمام این مدل&zwnj;ها در یک بازار تخصصی و قابل مقایسه قرار گرفته&zwnj;اند.</p>\n<hr data-end=\"1196\" data-start=\"1193\">\n<h3 data-end=\"1240\" data-start=\"1198\">خرید و فروش میز ناهارخوری بدون سردرگمی</h3>\n<p data-end=\"1391\" data-start=\"1242\">در بازارهای عمومی، پیدا کردن میز مناسب میان محصولات نامرتبط دشوار است. دکومی با تمرکز کامل روی دکوراسیون خانگی، مسیر انتخاب و فروش را کوتاه کرده است.</p>\n<p data-end=\"1527\" data-start=\"1393\">فروشندگان می&zwnj;توانند آگهی محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1532\" data-start=\"1529\">\n<h3 data-end=\"1577\" data-start=\"1534\">چرا دکومی برای میز ناهارخوری مناسب است؟</h3>\n<ul data-end=\"1719\" data-start=\"1579\">\n<li data-end=\"1610\" data-start=\"1579\">\n<p data-end=\"1610\" data-start=\"1581\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1640\" data-start=\"1611\">\n<p data-end=\"1640\" data-start=\"1613\">نمایش آگهی به مخاطب واقعی</p>\n</li>\n<li data-end=\"1673\" data-start=\"1641\">\n<p data-end=\"1673\" data-start=\"1643\">امکان مقایسه مدل&zwnj;ها و سبک&zwnj;ها</p>\n</li>\n<li data-end=\"1719\" data-start=\"1674\">\n<p data-end=\"1719\" data-start=\"1676\">مناسب برای میزهای خاص، سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1786\" data-start=\"1721\">تمرکز تخصصی باعث می&zwnj;شود خریدار و فروشنده تجربه بهتری داشته باشند.</p>\n<hr data-end=\"1791\" data-start=\"1788\">\n<h3 data-end=\"1829\" data-start=\"1793\">نکته مهم در انتخاب میز ناهارخوری</h3>\n<p data-end=\"1979\" data-start=\"1831\">به تعداد نفرات، ابعاد فضا، جنس و سبک میز، ارتفاع مناسب و قابلیت تمیزکاری آسان توجه کنید. ست میز و صندلی هماهنگ باعث جلوه زیباتر فضای غذاخوری می&zwnj;شود.</p>','میز ناهارخوری','enabled',11,80,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',13,'follow_parents','\"[]\"','<p>میز ناهارخوری مناسب، فضایی گرم و صمیمی برای دورهمی&zwnj;های شما فراهم می&zwnj;کند</p>',NULL,NULL),
('chairs','صندلی | خرید و فروش تخصصی انواع صندلی مدرن و کلاسیک در دکومی','صندلی | خرید و فروش تخصصی انواع صندلی مدرن و کلاسیک در دکومی','<h3 data-end=\"542\" data-start=\"505\">صندلی؛ راحتی و استایل در یک محصول</h3>\n<p data-end=\"717\" data-start=\"544\">صندلی&zwnj;ها نقش مهمی در راحتی، زیبایی و کاربرد فضا دارند. چه برای میز ناهارخوری، صندلی اداری، نشیمن یا حتی بالکن، انتخاب صحیح صندلی می&zwnj;تواند تجربه روزمره شما را بسیار بهتر کند.</p>\n<p data-end=\"807\" data-start=\"719\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش صندلی سریع و هدفمند انجام شود.</p>\n<hr data-end=\"812\" data-start=\"809\">\n<h3 data-end=\"854\" data-start=\"814\">چه مدل&zwnj;هایی در دسته صندلی موجود است؟</h3>\n<p data-end=\"906\" data-start=\"856\">در این بخش می&zwnj;توانید انواع صندلی را مشاهده کنید:</p>\n<ul data-end=\"1045\" data-start=\"907\">\n<li data-end=\"926\" data-start=\"907\">\n<p data-end=\"926\" data-start=\"909\">صندلی ناهارخوری</p>\n</li>\n<li data-end=\"952\" data-start=\"927\">\n<p data-end=\"952\" data-start=\"929\">صندلی اداری و مدیریتی</p>\n</li>\n<li data-end=\"976\" data-start=\"953\">\n<p data-end=\"976\" data-start=\"955\">صندلی راحتی و لمیده</p>\n</li>\n<li data-end=\"1006\" data-start=\"977\">\n<p data-end=\"1006\" data-start=\"979\">صندلی بار و چهارپایه بلند</p>\n</li>\n<li data-end=\"1030\" data-start=\"1007\">\n<p data-end=\"1030\" data-start=\"1009\">صندلی مدرن و کلاسیک</p>\n</li>\n<li data-end=\"1045\" data-start=\"1031\">\n<p data-end=\"1045\" data-start=\"1033\">صندلی کودک</p>\n</li>\n</ul>\n<p data-end=\"1107\" data-start=\"1047\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1112\" data-start=\"1109\">\n<h3 data-end=\"1148\" data-start=\"1114\">خرید و فروش صندلی بدون سردرگمی</h3>\n<p data-end=\"1309\" data-start=\"1150\">در بازارهای عمومی، پیدا کردن صندلی مناسب میان محصولات نامرتبط دشوار است. دکومی با تمرکز کامل روی دکوراسیون خانگی و اداری، مسیر انتخاب و فروش را کوتاه کرده است.</p>\n<p data-end=\"1441\" data-start=\"1311\">فروشندگان می&zwnj;توانند آگهی&zwnj;های نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1446\" data-start=\"1443\">\n<h3 data-end=\"1483\" data-start=\"1448\">چرا دکومی برای صندلی مناسب است؟</h3>\n<ul data-end=\"1629\" data-start=\"1485\">\n<li data-end=\"1524\" data-start=\"1485\">\n<p data-end=\"1524\" data-start=\"1487\">بازار تخصصی دکوراسیون خانگی و اداری</p>\n</li>\n<li data-end=\"1554\" data-start=\"1525\">\n<p data-end=\"1554\" data-start=\"1527\">نمایش آگهی به مخاطب واقعی</p>\n</li>\n<li data-end=\"1587\" data-start=\"1555\">\n<p data-end=\"1587\" data-start=\"1557\">امکان مقایسه مدل&zwnj;ها و سبک&zwnj;ها</p>\n</li>\n<li data-end=\"1629\" data-start=\"1588\">\n<p data-end=\"1629\" data-start=\"1590\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1701\" data-start=\"1631\">تمرکز تخصصی باعث افزایش دیده&zwnj;شدن آگهی و تجربه خرید و فروش بهتر می&zwnj;شود.</p>\n<hr data-end=\"1706\" data-start=\"1703\">\n<h3 data-end=\"1736\" data-start=\"1708\">نکته مهم در انتخاب صندلی</h3>\n<p data-end=\"1924\" data-start=\"1738\">به کاربرد، ارتفاع، جنس، راحتی نشیمن، قابلیت چرخش یا تاشو بودن و هماهنگی با سبک دکوراسیون توجه کنید. انتخاب درست صندلی، تجربه&zwnj;ای راحت و دلنشین برای شما و خانواده یا کارمندان فراهم می&zwnj;کند.</p>','صندلی','enabled',11,81,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',15,'follow_parents','\"[]\"','<p>راحتی و سبک را با صندلی مناسب برای خانه و محل کار تجربه کنید</p>',NULL,NULL),
('rugs','فرش، موکت و کفپوش | خرید و فروش تخصصی فرش، موکت و انواع کفپوش در دکومی','بازار تخصصی فرش، موکت و کفپوش برای خرید و فروش انواع فرش ماشینی، دستباف، موکت، پارکت، لمینت و کفپوش PVC و وینیل. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"603\" data-start=\"556\">فرش، موکت و کفپوش؛ پایه زیبایی و راحتی خانه</h3>\n<p data-end=\"859\" data-start=\"605\">انتخاب فرش، موکت و کفپوش مناسب، یکی از مهم&zwnj;ترین عناصر دکوراسیون خانه است. علاوه بر زیبایی، راحتی و ایمنی فضای خانه نیز وابسته به کفپوش است. چه به دنبال فرش کلاسیک باشید، چه موکت مدرن یا پارکت، دکومی این امکان را فراهم کرده تا همه گزینه&zwnj;ها را یکجا ببینید.</p>\n<hr data-end=\"864\" data-start=\"861\">\n<h3 data-end=\"904\" data-start=\"866\">چه مدل&zwnj;هایی در این دسته موجود است؟</h3>\n<p data-end=\"963\" data-start=\"906\">در این دسته می&zwnj;توانید انواع فرش و کفپوش را مشاهده کنید:</p>\n<ul data-end=\"1194\" data-start=\"964\">\n<li data-end=\"978\" data-start=\"964\">\n<p data-end=\"978\" data-start=\"966\">گلیم و گبه</p>\n</li>\n<li data-end=\"997\" data-start=\"979\">\n<p data-end=\"997\" data-start=\"981\">قالیچه و پادری</p>\n</li>\n<li data-end=\"1019\" data-start=\"998\">\n<p data-end=\"1019\" data-start=\"1000\">موکت و کف&zwnj;پوش نرم</p>\n</li>\n<li data-end=\"1037\" data-start=\"1020\">\n<p data-end=\"1037\" data-start=\"1022\">پارکت و لمینت</p>\n</li>\n<li data-end=\"1059\" data-start=\"1038\">\n<p data-end=\"1059\" data-start=\"1040\">کفپوش PVC و وینیل</p>\n</li>\n<li data-end=\"1074\" data-start=\"1060\">\n<p data-end=\"1074\" data-start=\"1062\">چمن مصنوعی</p>\n</li>\n<li data-end=\"1095\" data-start=\"1075\">\n<p data-end=\"1095\" data-start=\"1077\">سرامیک و کاشی کف</p>\n</li>\n<li data-end=\"1133\" data-start=\"1096\">\n<p data-end=\"1133\" data-start=\"1098\">سنگ کفپوش (مرمر، گرانیت، تراورتن)</p>\n</li>\n<li data-end=\"1167\" data-start=\"1134\">\n<p data-end=\"1167\" data-start=\"1136\">کفپوش چوب طبیعی (پارکت واقعی)</p>\n</li>\n<li data-end=\"1194\" data-start=\"1168\">\n<p data-end=\"1194\" data-start=\"1170\">زیرانداز کودک و پلی&zwnj;مت</p>\n</li>\n</ul>\n<p data-end=\"1256\" data-start=\"1196\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1261\" data-start=\"1258\">\n<h3 data-end=\"1309\" data-start=\"1263\">خرید و فروش فرش، موکت و کفپوش بدون سردرگمی</h3>\n<p data-end=\"1552\" data-start=\"1311\">دکومی بازار تخصصی دکوراسیون خانگی است؛ پیدا کردن محصول مناسب در میان آگهی&zwnj;های هدفمند و مرتبط آسان و سریع است.<br data-end=\"1423\" data-start=\"1420\">فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری داشته باشند.</p>\n<hr data-end=\"1557\" data-start=\"1554\">\n<h3 data-end=\"1606\" data-start=\"1559\">چرا دکومی برای فرش، موکت و کفپوش مناسب است؟</h3>\n<ul data-end=\"1752\" data-start=\"1608\">\n<li data-end=\"1639\" data-start=\"1608\">\n<p data-end=\"1639\" data-start=\"1610\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1672\" data-start=\"1640\">\n<p data-end=\"1672\" data-start=\"1642\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1710\" data-start=\"1673\">\n<p data-end=\"1710\" data-start=\"1675\">امکان مقایسه مدل&zwnj;ها، جنس و رنگ&zwnj;ها</p>\n</li>\n<li data-end=\"1752\" data-start=\"1711\">\n<p data-end=\"1752\" data-start=\"1713\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1812\" data-start=\"1754\">تمرکز تخصصی باعث تجربه خرید و فروش بهتر و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1817\" data-start=\"1814\">\n<h3 data-end=\"1859\" data-start=\"1819\">نکته مهم در انتخاب فرش، موکت و کفپوش</h3>\n<p data-end=\"1983\" data-start=\"1861\">به ابعاد فضا، نوع استفاده، جنس و رنگ&zwnj;بندی کفپوش توجه کنید. انتخاب مناسب باعث افزایش راحتی، زیبایی و دوام کف خانه خواهد شد.</p>','فرش ، موکت و کفپوش','enabled',11,82,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',17,'follow_parents','\"[]\"','<p>فضای خانه خود را با فرش، موکت و کفپوش مناسب، زیبا و دلنشین کنید</p>',NULL,NULL),
('curtains','پرده و پوشش پنجره | خرید و فروش تخصصی انواع پرده و رومیزی در دکومی','پرده و پوشش پنجره | خرید و فروش تخصصی انواع پرده و رومیزی در دکومی','<h3 data-end=\"578\" data-start=\"534\">پرده و پوشش پنجره؛ ترکیب زیبایی و کاربرد</h3>\n<p data-end=\"809\" data-start=\"580\">پرده و پوشش پنجره نه تنها باعث کنترل نور و حفظ حریم خصوصی می&zwnj;شود، بلکه نقش مهمی در زیبایی و تکمیل دکوراسیون خانه دارد. انتخاب پرده مناسب می&zwnj;تواند سبک و حس خانه را تغییر دهد و جلوه&zwnj;ای خاص به فضای نشیمن، اتاق خواب یا آشپزخانه بدهد.</p>\n<p data-end=\"900\" data-start=\"811\">دکومی این دسته را به صورت تخصصی طراحی کرده تا انتخاب و خرید پرده ساده و هدفمند انجام شود.</p>\n<hr data-end=\"905\" data-start=\"902\">\n<h3 data-end=\"959\" data-start=\"907\">چه مدل&zwnj;هایی در دسته پرده و پوشش پنجره موجود است؟</h3>\n<p data-end=\"1023\" data-start=\"961\">در این بخش می&zwnj;توانید انواع پرده و پوشش پنجره را مشاهده کنید:</p>\n<ul data-end=\"1159\" data-start=\"1024\">\n<li data-end=\"1046\" data-start=\"1024\">\n<p data-end=\"1046\" data-start=\"1026\">پرده سنتی و کلاسیک</p>\n</li>\n<li data-end=\"1070\" data-start=\"1047\">\n<p data-end=\"1070\" data-start=\"1049\">پرده مدرن و مینیمال</p>\n</li>\n<li data-end=\"1094\" data-start=\"1071\">\n<p data-end=\"1094\" data-start=\"1073\">پرده زبرا و شید رول</p>\n</li>\n<li data-end=\"1115\" data-start=\"1095\">\n<p data-end=\"1115\" data-start=\"1097\">پرده پانچ و مخمل</p>\n</li>\n<li data-end=\"1138\" data-start=\"1116\">\n<p data-end=\"1138\" data-start=\"1118\">کرکره افقی و عمودی</p>\n</li>\n<li data-end=\"1159\" data-start=\"1139\">\n<p data-end=\"1159\" data-start=\"1141\">پرده توری و حریر</p>\n</li>\n</ul>\n<p data-end=\"1221\" data-start=\"1161\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1226\" data-start=\"1223\">\n<h3 data-end=\"1274\" data-start=\"1228\">خرید و فروش پرده و پوشش پنجره بدون سردرگمی</h3>\n<p data-end=\"1506\" data-start=\"1276\">دکومی بازار تخصصی دکوراسیون خانگی است؛ پیدا کردن پرده مناسب بدون اتلاف وقت و سردرگمی انجام می&zwnj;شود.<br data-end=\"1377\" data-start=\"1374\">فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1511\" data-start=\"1508\">\n<h3 data-end=\"1560\" data-start=\"1513\">چرا دکومی برای پرده و پوشش پنجره مناسب است؟</h3>\n<ul data-end=\"1706\" data-start=\"1562\">\n<li data-end=\"1593\" data-start=\"1562\">\n<p data-end=\"1593\" data-start=\"1564\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1626\" data-start=\"1594\">\n<p data-end=\"1626\" data-start=\"1596\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1664\" data-start=\"1627\">\n<p data-end=\"1664\" data-start=\"1629\">امکان مقایسه مدل&zwnj;ها، جنس و رنگ&zwnj;ها</p>\n</li>\n<li data-end=\"1706\" data-start=\"1665\">\n<p data-end=\"1706\" data-start=\"1667\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1766\" data-start=\"1708\">تمرکز تخصصی باعث تجربه خرید و فروش مطمئن و سریع&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1771\" data-start=\"1768\">\n<h3 data-end=\"1813\" data-start=\"1773\">نکته مهم در انتخاب پرده و پوشش پنجره</h3>\n<p data-end=\"1951\" data-start=\"1815\">به میزان نور طبیعی، سبک دکوراسیون، رنگ&zwnj;بندی و مکان نصب توجه کنید. پرده مناسب می&zwnj;تواند فضای خانه را گرم&zwnj;تر، زیباتر و کاربردی&zwnj;تر نشان دهد.</p>','پرده و پوشش پنجره','enabled',11,83,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',18,'follow_parents','\"[]\"','<p>فضای خانه خود را با پرده و پوشش پنجره مناسب، زیبا و دلنشین کنید</p>',NULL,NULL),
('home-lighting','روشنایی و چراغ‌ها | خرید و فروش تخصصی انواع چراغ و لوستر در دکومی','بازار تخصصی روشنایی و چراغ‌ها برای خرید و فروش لوستر، آباژور، چراغ سقفی، دیواری و تزئینی. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"589\" data-start=\"536\">روشنایی و چراغ&zwnj;ها؛ نور و زیبایی در خانه و محل کار</h3>\n<p data-end=\"824\" data-start=\"591\">روشنایی درست می&zwnj;تواند فضای خانه و محیط کار را دنج، کاربردی و جذاب کند. چراغ&zwnj;ها علاوه بر تامین نور، نقش مهمی در زیبایی و دکوراسیون فضا دارند. انتخاب مناسب چراغ سقفی، لوستر، آباژور یا چراغ تزئینی باعث هماهنگی سبک و حس بهتر محیط می&zwnj;شود.</p>\n<p data-end=\"922\" data-start=\"826\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش چراغ&zwnj;ها ساده، هدفمند و سریع انجام شود.</p>\n<hr data-end=\"927\" data-start=\"924\">\n<h3 data-end=\"981\" data-start=\"929\">چه مدل&zwnj;هایی در دسته روشنایی و چراغ&zwnj;ها موجود است؟</h3>\n<p data-end=\"1042\" data-start=\"983\">در این بخش می&zwnj;توانید انواع چراغ و روشنایی را مشاهده کنید:</p>\n<ul data-end=\"1175\" data-start=\"1043\">\n<li data-end=\"1057\" data-start=\"1043\">\n<p data-end=\"1057\" data-start=\"1045\">لوستر سقفی</p>\n</li>\n<li data-end=\"1073\" data-start=\"1058\">\n<p data-end=\"1073\" data-start=\"1060\">چراغ دیواری</p>\n</li>\n<li data-end=\"1101\" data-start=\"1074\">\n<p data-end=\"1101\" data-start=\"1076\">آباژور ایستاده و رومیزی</p>\n</li>\n<li data-end=\"1123\" data-start=\"1102\">\n<p data-end=\"1123\" data-start=\"1104\">چراغ سقفی و توکار</p>\n</li>\n<li data-end=\"1146\" data-start=\"1124\">\n<p data-end=\"1146\" data-start=\"1126\">چراغ تزئینی و مدرن</p>\n</li>\n<li data-end=\"1175\" data-start=\"1147\">\n<p data-end=\"1175\" data-start=\"1149\">چراغ&zwnj;های محیطی و کاربردی</p>\n</li>\n</ul>\n<p data-end=\"1237\" data-start=\"1177\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1242\" data-start=\"1239\">\n<h3 data-end=\"1290\" data-start=\"1244\">خرید و فروش روشنایی و چراغ&zwnj;ها بدون سردرگمی</h3>\n<p data-end=\"1436\" data-start=\"1292\">در بازارهای عمومی، پیدا کردن چراغ مناسب میان محصولات نامرتبط دشوار است. دکومی با تمرکز کامل روی دکوراسیون، مسیر انتخاب و فروش را کوتاه کرده است.</p>\n<p data-end=\"1572\" data-start=\"1438\">فروشندگان می&zwnj;توانند آگهی محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1577\" data-start=\"1574\">\n<h3 data-end=\"1626\" data-start=\"1579\">چرا دکومی برای روشنایی و چراغ&zwnj;ها مناسب است؟</h3>\n<ul data-end=\"1786\" data-start=\"1628\">\n<li data-end=\"1667\" data-start=\"1628\">\n<p data-end=\"1667\" data-start=\"1630\">بازار تخصصی دکوراسیون خانگی و اداری</p>\n</li>\n<li data-end=\"1700\" data-start=\"1668\">\n<p data-end=\"1700\" data-start=\"1670\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1744\" data-start=\"1701\">\n<p data-end=\"1744\" data-start=\"1703\">امکان مقایسه مدل&zwnj;ها، سبک&zwnj;ها و اندازه&zwnj;ها</p>\n</li>\n<li data-end=\"1786\" data-start=\"1745\">\n<p data-end=\"1786\" data-start=\"1747\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1846\" data-start=\"1788\">تمرکز تخصصی باعث تجربه خرید و فروش بهتر و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1851\" data-start=\"1848\">\n<h3 data-end=\"1893\" data-start=\"1853\">نکته مهم در انتخاب روشنایی و چراغ&zwnj;ها</h3>\n<p data-end=\"2029\" data-start=\"1895\">به ابعاد فضا، میزان نور مورد نیاز، سبک دکوراسیون و رنگ نور توجه کنید. چراغ مناسب می&zwnj;تواند هم کاربردی و هم جلوه بصری محیط را ارتقا دهد.</p>','روشنایی و چراغ‌ها','enabled',11,84,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',19,'follow_parents','\"[]\"','<p>فضای خانه و محل کار خود را با روشنایی مناسب و چراغ&zwnj;های زیبا دلنشین کنید</p>',NULL,NULL),
('wall-shelf','شلف و باکس دیواری | خرید و فروش تخصصی شلف و باکس دیواری در دکومی','بازار تخصصی شلف و باکس دیواری برای خرید و فروش انواع شلف دیواری، باکس مدرن و کلاسیک، طبقه دیواری و دکور دیواری. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"610\" data-start=\"559\">شلف و باکس دیواری؛ نظم و زیبایی در ارتفاع دیوار</h3>\n<p data-end=\"831\" data-start=\"612\">شلف و باکس دیواری تنها جنبه تزئینی ندارند؛ آن&zwnj;ها نقش مهمی در نظم&zwnj;دهی، نمایش اشیا و افزایش کارایی فضا دارند. از اتاق نشیمن تا آشپزخانه و اتاق کودک، استفاده درست از شلف و باکس دیواری می&zwnj;تواند ظاهر خانه را مدرن و مرتب کند.</p>\n<p data-end=\"921\" data-start=\"833\">در دکومی، این محصولات به&zwnj;صورت تخصصی دسته&zwnj;بندی شده&zwnj;اند تا انتخاب سریع و دقیق داشته باشید.</p>\n<hr data-end=\"926\" data-start=\"923\">\n<h3 data-end=\"980\" data-start=\"928\">چه مدل&zwnj;هایی در دسته شلف و باکس دیواری موجود است؟</h3>\n<p data-end=\"1045\" data-start=\"982\">در این بخش می&zwnj;توانید انواع مدل&zwnj;های شلف و باکس دیواری را ببینید:</p>\n<ul data-end=\"1171\" data-start=\"1046\">\n<li data-end=\"1065\" data-start=\"1046\">\n<p data-end=\"1065\" data-start=\"1048\">شلف دیواری ساده</p>\n</li>\n<li data-end=\"1081\" data-start=\"1066\">\n<p data-end=\"1081\" data-start=\"1068\">شلف طبقه&zwnj;ای</p>\n</li>\n<li data-end=\"1102\" data-start=\"1082\">\n<p data-end=\"1102\" data-start=\"1084\">باکس دیواری مدرن</p>\n</li>\n<li data-end=\"1125\" data-start=\"1103\">\n<p data-end=\"1125\" data-start=\"1105\">باکس دیواری کلاسیک</p>\n</li>\n<li data-end=\"1148\" data-start=\"1126\">\n<p data-end=\"1148\" data-start=\"1128\">شلف و باکس چندکاره</p>\n</li>\n<li data-end=\"1171\" data-start=\"1149\">\n<p data-end=\"1171\" data-start=\"1151\">شلف تزئینی و دکوری</p>\n</li>\n</ul>\n<p data-end=\"1237\" data-start=\"1173\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار گرفته&zwnj;اند.</p>\n<hr data-end=\"1242\" data-start=\"1239\">\n<h3 data-end=\"1290\" data-start=\"1244\">خرید و فروش شلف و باکس دیواری بدون سردرگمی</h3>\n<p data-end=\"1445\" data-start=\"1292\">در بازارهای عمومی، پیدا کردن شلف یا باکس مناسب میان هزاران محصول نامرتبط دشوار است. دکومی با تمرکز تخصصی روی دکوراسیون خانگی، این مسیر را کوتاه کرده است.</p>\n<p data-end=\"1577\" data-start=\"1447\">فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و آن را همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری بگیرند.</p>\n<hr data-end=\"1582\" data-start=\"1579\">\n<h3 data-end=\"1631\" data-start=\"1584\">چرا دکومی برای شلف و باکس دیواری مناسب است؟</h3>\n<ul data-end=\"1767\" data-start=\"1633\">\n<li data-end=\"1664\" data-start=\"1633\">\n<p data-end=\"1664\" data-start=\"1635\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1692\" data-start=\"1665\">\n<p data-end=\"1692\" data-start=\"1667\">نمایش آگهی به مخاطب هدف</p>\n</li>\n<li data-end=\"1725\" data-start=\"1693\">\n<p data-end=\"1725\" data-start=\"1695\">امکان مقایسه مدل&zwnj;ها و سبک&zwnj;ها</p>\n</li>\n<li data-end=\"1767\" data-start=\"1726\">\n<p data-end=\"1767\" data-start=\"1728\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1843\" data-start=\"1769\">تمرکز روی تخصصی بودن باعث می&zwnj;شود خریدار و فروشنده تجربه بهتری داشته باشند.</p>\n<hr data-end=\"1848\" data-start=\"1845\">\n<h3 data-end=\"1890\" data-start=\"1850\">نکته مهم در انتخاب شلف و باکس دیواری</h3>\n<p data-end=\"2050\" data-start=\"1892\">قبل از انتخاب، به وزن قابل تحمل، جنس، عمق طبقات و هماهنگی با دکور کلی خانه توجه کنید. استفاده هوشمندانه از دیوارها می&zwnj;تواند فضا را بزرگ&zwnj;تر و مرتب&zwnj;تر نشان دهد.</p>','شلف و باکس دیواری','enabled',11,87,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"','<p>فضای دیوارها را به زیبایی و نظم مجهز کنید</p>',NULL,NULL),
('wall-art','تابلو و آثار هنری | خرید و فروش تخصصی تابلو، نقاشی و دکور هنری در دکومی','بازار تخصصی تابلو و آثار هنری برای خرید و فروش انواع تابلو دیواری، نقاشی، چاپ و آثار هنری مدرن و کلاسیک. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"595\" data-start=\"543\">تابلو و آثار هنری؛ زیبایی، هنر و شخصیت در یک قاب</h3>\n<p data-end=\"850\" data-start=\"597\">تابلو و آثار هنری، روح فضا و شخصیت خانه را شکل می&zwnj;دهند. انتخاب درست تابلو می&zwnj;تواند دیوارهای خالی را زنده کند و سبک دکوراسیون شما را تکمیل نماید. چه به دنبال آثار مدرن باشید و چه کلاسیک، دکومی این امکان را فراهم کرده است تا تمامی گزینه&zwnj;ها را یکجا ببینید.</p>\n<hr data-end=\"855\" data-start=\"852\">\n<h3 data-end=\"909\" data-start=\"857\">چه محصولاتی در دسته تابلو و آثار هنری موجود است؟</h3>\n<p data-end=\"971\" data-start=\"911\">در این بخش می&zwnj;توانید انواع تابلو و آثار هنری را مشاهده کنید:</p>\n<ul data-end=\"1116\" data-start=\"972\">\n<li data-end=\"993\" data-start=\"972\">\n<p data-end=\"993\" data-start=\"974\">تابلو دیواری مدرن</p>\n</li>\n<li data-end=\"1017\" data-start=\"994\">\n<p data-end=\"1017\" data-start=\"996\">تابلو کلاسیک و سنتی</p>\n</li>\n<li data-end=\"1036\" data-start=\"1018\">\n<p data-end=\"1036\" data-start=\"1020\">نقاشی اورجینال</p>\n</li>\n<li data-end=\"1064\" data-start=\"1037\">\n<p data-end=\"1064\" data-start=\"1039\">چاپ هنری و پرینت دیواری</p>\n</li>\n<li data-end=\"1089\" data-start=\"1065\">\n<p data-end=\"1089\" data-start=\"1067\">تابلو چندتکه و هندسی</p>\n</li>\n<li data-end=\"1116\" data-start=\"1090\">\n<p data-end=\"1116\" data-start=\"1092\">آثار دکوراتیو و تزئینی</p>\n</li>\n</ul>\n<p data-end=\"1178\" data-start=\"1118\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1183\" data-start=\"1180\">\n<h3 data-end=\"1231\" data-start=\"1185\">خرید و فروش تابلو و آثار هنری بدون سردرگمی</h3>\n<p data-end=\"1505\" data-start=\"1233\">در بازارهای عمومی، پیدا کردن اثر هنری مناسب می&zwnj;تواند دشوار باشد. دکومی با تمرکز کامل روی دکوراسیون خانگی، این فرآیند را ساده کرده است. فروشندگان می&zwnj;توانند آگهی آثار نو یا دست&zwnj;دوم خود را ثبت کرده و آن را همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری داشته باشند.</p>\n<hr data-end=\"1510\" data-start=\"1507\">\n<h3 data-end=\"1559\" data-start=\"1512\">چرا دکومی برای تابلو و آثار هنری مناسب است؟</h3>\n<ul data-end=\"1721\" data-start=\"1561\">\n<li data-end=\"1604\" data-start=\"1561\">\n<p data-end=\"1604\" data-start=\"1563\">بازار تخصصی دکوراسیون خانگی و آثار هنری</p>\n</li>\n<li data-end=\"1646\" data-start=\"1605\">\n<p data-end=\"1646\" data-start=\"1607\">نمایش آگهی به مخاطب واقعی و علاقه&zwnj;مند</p>\n</li>\n<li data-end=\"1682\" data-start=\"1647\">\n<p data-end=\"1682\" data-start=\"1649\">امکان مقایسه سبک&zwnj;ها و اندازه&zwnj;ها</p>\n</li>\n<li data-end=\"1721\" data-start=\"1683\">\n<p data-end=\"1721\" data-start=\"1685\">مناسب برای آثار سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1788\" data-start=\"1723\">تمرکز تخصصی باعث می&zwnj;شود خریدار و فروشنده تجربه بهتری داشته باشند.</p>\n<hr data-end=\"1793\" data-start=\"1790\">\n<h3 data-end=\"1835\" data-start=\"1795\">نکته مهم در انتخاب تابلو و آثار هنری</h3>\n<p data-end=\"2000\" data-start=\"1837\">به اندازه دیوار، سبک دکوراسیون، رنگ&zwnj;بندی و مکان نصب توجه کنید. تابلو مناسب می&zwnj;تواند فضایی را که ساده و خالی به نظر می&zwnj;رسد، به یک نقطه کانونی جذاب و هنری تبدیل کند.</p>','تابلو و آثار هنری','enabled',11,88,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',12,'follow_parents','\"[]\"','<p>فضای خانه را با تابلو و آثار هنری منحصر به فرد، زنده کنید</p>',NULL,NULL),
('decor-mirror','آینه دکوراتیو | خرید و فروش تخصصی انواع آینه تزئینی در دکومی','آینه دکوراتیو | خرید و فروش تخصصی انواع آینه تزئینی در دکومی','<h3 data-end=\"559\" data-start=\"518\">آینه دکوراتیو؛ هنر و کاربرد در یک قاب</h3>\n<p data-end=\"784\" data-start=\"561\">آینه دکوراتیو تنها برای بازتاب تصویر نیست؛ بلکه یک المان تزئینی است که می&zwnj;تواند فضای خانه را بزرگ&zwnj;تر، روشن&zwnj;تر و زیباتر نشان دهد. استفاده درست از آینه&zwnj;های دکوراتیو، سبک و شخصیت فضای نشیمن، ورودی یا اتاق خواب را تکمیل می&zwnj;کند.</p>\n<p data-end=\"872\" data-start=\"786\">در دکومی، این دسته به صورت تخصصی طراحی شده تا انتخاب آینه دکوراتیو ساده و هدفمند باشد.</p>\n<hr data-end=\"877\" data-start=\"874\">\n<h3 data-end=\"927\" data-start=\"879\">چه مدل&zwnj;هایی در دسته آینه دکوراتیو موجود است؟</h3>\n<p data-end=\"984\" data-start=\"929\">در این بخش می&zwnj;توانید انواع مدل&zwnj;های آینه را مشاهده کنید:</p>\n<ul data-end=\"1124\" data-start=\"985\">\n<li data-end=\"1007\" data-start=\"985\">\n<p data-end=\"1007\" data-start=\"987\">آینه دیواری کلاسیک</p>\n</li>\n<li data-end=\"1031\" data-start=\"1008\">\n<p data-end=\"1031\" data-start=\"1010\">آینه مدرن و مینیمال</p>\n</li>\n<li data-end=\"1044\" data-start=\"1032\">\n<p data-end=\"1044\" data-start=\"1034\">آینه قدی</p>\n</li>\n<li data-end=\"1071\" data-start=\"1045\">\n<p data-end=\"1071\" data-start=\"1047\">آینه فانتزی و دکوراتیو</p>\n</li>\n<li data-end=\"1100\" data-start=\"1072\">\n<p data-end=\"1100\" data-start=\"1074\">آینه با قاب چوبی یا فلزی</p>\n</li>\n<li data-end=\"1124\" data-start=\"1101\">\n<p data-end=\"1124\" data-start=\"1103\">آینه چندتکه و هندسی</p>\n</li>\n</ul>\n<p data-end=\"1186\" data-start=\"1126\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1191\" data-start=\"1188\">\n<h3 data-end=\"1248\" data-start=\"1193\">خرید و فروش آینه دکوراتیو بدون شلوغی بازارهای عمومی</h3>\n<p data-end=\"1498\" data-start=\"1250\">دکومی بازار تخصصی دکوراسیون است؛ این یعنی پیدا کردن آینه دکوراتیو مناسب، بدون اتلاف وقت و سردرگمی انجام می&zwnj;شود.<br data-end=\"1364\" data-start=\"1361\">فروشندگان می&zwnj;توانند آگهی محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1503\" data-start=\"1500\">\n<h3 data-end=\"1548\" data-start=\"1505\">چرا دکومی برای آینه دکوراتیو مناسب است؟</h3>\n<ul data-end=\"1686\" data-start=\"1550\">\n<li data-end=\"1581\" data-start=\"1550\">\n<p data-end=\"1581\" data-start=\"1552\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1611\" data-start=\"1582\">\n<p data-end=\"1611\" data-start=\"1584\">نمایش آگهی به مخاطب واقعی</p>\n</li>\n<li data-end=\"1644\" data-start=\"1612\">\n<p data-end=\"1644\" data-start=\"1614\">امکان مقایسه مدل&zwnj;ها و سبک&zwnj;ها</p>\n</li>\n<li data-end=\"1686\" data-start=\"1645\">\n<p data-end=\"1686\" data-start=\"1647\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1756\" data-start=\"1688\">این تمرکز باعث افزایش دیده&zwnj;شدن آگهی و تجربه خرید و فروش بهتر می&zwnj;شود.</p>\n<hr data-end=\"1761\" data-start=\"1758\">\n<h3 data-end=\"1799\" data-start=\"1763\">نکته مهم در انتخاب آینه دکوراتیو</h3>\n<p data-end=\"1957\" data-start=\"1801\">قبل از خرید، به اندازه فضا، سبک دکوراسیون، نوع قاب و محل نصب توجه کنید. انتخاب آینه مناسب می&zwnj;تواند نور، عمق و جذابیت فضای خانه را به طور چشمگیری افزایش دهد.</p>','آینه دکوراتیو','enabled',11,89,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',11,'follow_parents','\"[]\"','<p>زیبایی و انعکاس نور را با آینه دکوراتیو حرفه&zwnj;ای کامل کنید</p>',NULL,NULL),
('kitchen-decor','دکوراسیون آشپزخانه | خرید و فروش تجهیزات تخصصی و لوازم آشپزخانه در دکومی','بازار تخصصی دکوراسیون آشپزخانه برای خرید و فروش کابینت، صفحه کابینت، سینک، شیرآلات، نورپردازی و تجهیزات آشپزخانه. آگهی‌های نو و دست‌دوم دکوراسیون آشپزخانه در دکومی','<h3 data-end=\"723\" data-start=\"663\"><span dir=\"auto\">دکوراسیون آشپزخانه مکانی که طراحی و کاربرد به هم می&zwnj;رسند</span></h3>\n<p data-end=\"943\" data-start=\"725\"><span dir=\"auto\">آشپزخانه فقط محل پخت&zwnj;پز نیست؛ قلب تپنده خانه است. انتخاب درست در دکوراسیون آشپزخانه، هم روی زیبایی خانه که می&zwnj;گذارد و هم روی راحتی استفاده روزمره. به همین دلیل، دسترسی سریع و دقیق به محصولات مرتبط مهم دارد.</span></p>\n<p data-end=\"1130\" data-start=\"945\"><span dir=\"auto\">دکومی با تخصص تخصصی روی دکوراسیون، این امکان را فراهم می کند که تمام آگهی های مرتبط با آشپزخانه را یکجا و دسته بندی کنید. بدون عرضه با محصولاتی که هیچ ارتباطی به نیاز شما ندارید.</span></p>\n<hr data-end=\"1135\" data-start=\"1132\">\n<h3 data-end=\"1193\" data-start=\"1137\"><span dir=\"auto\">در دکوراسیون آشپزخانه دکومی چه چیزهایی پیدا می کنید؟</span></h3>\n<p data-end=\"1279\" data-start=\"1195\"><span dir=\"auto\">در این دسته، آگهی&zwnj;های متنوعی از بخش&zwnj;های مختلف دکوراسیون آشپزخانه قرار دارد، از جمله:</span></p>\n<ul data-end=\"1537\" data-start=\"1280\">\n<li data-end=\"1313\" data-start=\"1280\">\n<p data-end=\"1313\" data-start=\"1282\"><span dir=\"auto\">کابینت آشپزخانه و اجزای مرتبط</span></p>\n</li>\n<li data-end=\"1356\" data-start=\"1314\">\n<p data-end=\"1356\" data-start=\"1316\"><span dir=\"auto\">صفحه کابینت (تاپ کابینت) و بین کابینتی</span></p>\n</li>\n<li data-end=\"1383\" data-start=\"1357\">\n<p data-end=\"1383\" data-start=\"1359\"><span dir=\"auto\">جزیره و کانتر آشپزخانه</span></p>\n</li>\n<li data-end=\"1411\" data-start=\"1384\">\n<p data-end=\"1411\" data-start=\"1386\"><span dir=\"auto\">سینک و شیرآلات آشپزخانه</span></p>\n</li>\n<li data-end=\"1437\" data-start=\"1412\">\n<p data-end=\"1437\" data-start=\"1414\"><span dir=\"auto\">هود و سیستم های تهویه</span></p>\n</li>\n<li data-end=\"1474\" data-start=\"1438\">\n<p data-end=\"1474\" data-start=\"1440\"><span dir=\"auto\">قفسه، شلف و اکسسوری&zwnj;های آشپزخانه</span></p>\n</li>\n<li data-end=\"1507\" data-start=\"1475\">\n<p data-end=\"1507\" data-start=\"1477\"><span dir=\"auto\">نورپردازی و روشنایی آشپزخانه</span></p>\n</li>\n<li data-end=\"1537\" data-start=\"1508\">\n<p data-end=\"1537\" data-start=\"1510\"><span dir=\"auto\">صندلی و چهارپایه آشپزخانه</span></p>\n</li>\n</ul>\n<p data-end=\"1620\" data-start=\"1539\"><span dir=\"auto\">این تنوع، در کنار تفکیک دقیق دسته&zwnj;ها، باعث می&zwnj;شود آگاهانه&zwnj;تری داشته باشید.</span></p>\n<hr data-end=\"1625\" data-start=\"1622\">\n<h3 data-end=\"1676\" data-start=\"1627\"><span dir=\"auto\">خرید و فروش دکوراسیون آشپزخانه، ساده و هدفمند</span></h3>\n<p data-end=\"1883\" data-start=\"1678\"><span dir=\"auto\">در دکومی، فروشندگان می&zwnj;توانند آگهی محصولات نو یا دست&zwnj;دوم دکوراسیون آشپزخانه را ثبت کنند و همزمان آن را در چند شهر یا استان نمایش دهند. این ویژگی کمک می&zwnj;کند محصولات سریع&zwnj;تر دیده شوند و به مخاطب واقعی برسند.</span></p>\n<p data-end=\"2009\" data-start=\"1885\"><span dir=\"auto\">همه می&zwnj;توانند آگهی&zwnj;ها را بر اساس موقعیت&zwnj;ها، نوع محصول و نیاز به بررسی و بدون اتلاف وقت، گزینه مناسب را پیدا کنند.</span></p>\n<hr data-end=\"2014\" data-start=\"2011\">\n<h3 data-end=\"2065\" data-start=\"2016\"><span dir=\"auto\">چرا دکومی برای دکوراسیون آشپزخانه متفاوت است؟</span></h3>\n<p data-end=\"2144\" data-start=\"2067\"><span dir=\"auto\">دکومی یک بازار عمومی نیست؛ یک بازار تخصصی دکوراسیون است. همین عامل باعث شد:</span></p>\n<ul data-end=\"2282\" data-start=\"2145\">\n<li data-end=\"2184\" data-start=\"2145\">\n<p data-end=\"2184\" data-start=\"2147\"><span dir=\"auto\">آگهی&zwnj;های آشپزخانه دقیق&zwnj;تر دیده می&zwnj;شوند</span></p>\n</li>\n<li data-end=\"2219\" data-start=\"2185\">\n<p data-end=\"2219\" data-start=\"2187\"><span dir=\"auto\">انتخاب برای خریدار ساده تر شود</span></p>\n</li>\n<li data-end=\"2282\" data-start=\"2220\">\n<p data-end=\"2282\" data-start=\"2222\"><span dir=\"auto\">فروشنده با کاربری روبه&zwnj;رو می&zwnj;شود که واقعاً به محصول نیاز دارد</span></p>\n</li>\n</ul>\n<p data-end=\"2379\" data-start=\"2284\"><span dir=\"auto\">اگر به&zwnj;دنبال فضایی هستید که آشپزخانه را جدی بگیرید، این دسته&zwnj;بندی دقیقاً برای شما ساخته شده است.</span></p>\n<hr data-end=\"2384\" data-start=\"2381\">\n<h3 data-end=\"2406\" data-start=\"2386\"><span dir=\"auto\">یک توصیه کاربردی</span></h3>\n<p data-end=\"2609\" data-start=\"2408\"><span dir=\"auto\">در انتخاب دکوراسیون آشپزخانه، هماهنگی بین کابینت، کابینت، نورپردازی و تجهیزات مهم زیادی دارد. اگر عرضه شود، توضیحات شفاف و تصاویر واقعی می&zwnj;تواند تاثیر زیادی در جلب اعتماد خریدار داشته باشد.</span></p>','دکوراسیون آشپزخانه','enabled',11,90,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[]\"','<p>دکوراسیون آشپزخانه را در یک بازار تخصصی ببینید</p>',NULL,NULL),
('bedroom-decoration','دکوراسیون اتاق خواب | خرید و فروش سرویس تخصصی خواب و اکسسوری در دکومی','دکوراسیون اتاق خواب | خرید و فروش سرویس تخصصی خواب و اکسسوری در دکومی','<h3 data-end=\"641\" data-start=\"594\">دکوراسیون اتاق خواب؛ فضایی برای آرامش واقعی</h3>\n<p data-end=\"882\" data-start=\"643\">اتاق خواب جایی است که آرامش، راحتی و سلیقه شخصی بیشترین اهمیت را دارد. انتخاب درست در دکوراسیون اتاق خواب می&zwnj;تواند کیفیت خواب و حس کلی فضای خانه را به&zwnj;طور جدی تغییر دهد. به همین دلیل، دسترسی به محصولات مرتبط و قابل مقایسه اهمیت زیادی دارد.</p>\n<p data-end=\"999\" data-start=\"884\">در دکومی، دکوراسیون اتاق خواب به&zwnj;صورت تخصصی دسته&zwnj;بندی شده تا بدون سردرگمی، دقیقاً به همان چیزی برسید که نیاز دارید.</p>\n<hr data-end=\"1004\" data-start=\"1001\">\n<h3 data-end=\"1061\" data-start=\"1006\">چه محصولاتی در دکوراسیون اتاق خواب دکومی وجود دارد؟</h3>\n<p data-end=\"1147\" data-start=\"1063\">در این دسته می&zwnj;توانید آگهی&zwnj;های متنوعی از بخش&zwnj;های مختلف اتاق خواب را ببینید، از جمله:</p>\n<ul data-end=\"1328\" data-start=\"1148\">\n<li data-end=\"1173\" data-start=\"1148\">\n<p data-end=\"1173\" data-start=\"1150\">تخت خواب و سرویس خواب</p>\n</li>\n<li data-end=\"1207\" data-start=\"1174\">\n<p data-end=\"1207\" data-start=\"1176\">کمد لباس، رگال و فضای نگهداری</p>\n</li>\n<li data-end=\"1237\" data-start=\"1208\">\n<p data-end=\"1237\" data-start=\"1210\">میز آرایش و آینه دکوراتیو</p>\n</li>\n<li data-end=\"1263\" data-start=\"1238\">\n<p data-end=\"1263\" data-start=\"1240\">پاتختی و میزهای جانبی</p>\n</li>\n<li data-end=\"1296\" data-start=\"1264\">\n<p data-end=\"1296\" data-start=\"1266\">روشنایی و چراغ&zwnj;های اتاق خواب</p>\n</li>\n<li data-end=\"1328\" data-start=\"1297\">\n<p data-end=\"1328\" data-start=\"1299\">دکوری&zwnj;ها و اکسسوری&zwnj;های مکمل</p>\n</li>\n</ul>\n<p data-end=\"1408\" data-start=\"1330\">تمام این موارد در یک فضای تخصصی قرار گرفته&zwnj;اند تا مقایسه و انتخاب ساده&zwnj;تر شود.</p>\n<hr data-end=\"1413\" data-start=\"1410\">\n<h3 data-end=\"1465\" data-start=\"1415\">خرید و فروش دکوراسیون اتاق خواب بدون اتلاف وقت</h3>\n<p data-end=\"1671\" data-start=\"1467\">در دکومی، فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم دکوراسیون اتاق خواب را ثبت آگهی کنند و همزمان آن را در چند شهر یا استان نمایش دهند. این موضوع باعث می&zwnj;شود آگهی دقیقاً به مخاطبی برسد که به آن نیاز دارد.</p>\n<p data-end=\"1804\" data-start=\"1673\">برای خریداران هم امکان بررسی گزینه&zwnj;ها بر اساس موقعیت، نوع محصول و شرایط کالا فراهم شده تا انتخاب نهایی با اطمینان بیشتری انجام شود.</p>\n<hr data-end=\"1809\" data-start=\"1806\">\n<h3 data-end=\"1868\" data-start=\"1811\">چرا دکومی انتخاب مناسبی برای دکوراسیون اتاق خواب است؟</h3>\n<p data-end=\"1946\" data-start=\"1870\">دکومی یک بازار عمومی نیست؛ یک بازار تخصصی دکوراسیون است. این تفاوت باعث شده:</p>\n<ul data-end=\"2061\" data-start=\"1947\">\n<li data-end=\"1988\" data-start=\"1947\">\n<p data-end=\"1988\" data-start=\"1949\">آگهی&zwnj;های اتاق خواب هدفمندتر دیده شوند</p>\n</li>\n<li data-end=\"2017\" data-start=\"1989\">\n<p data-end=\"2017\" data-start=\"1991\">زمان جستجو به حداقل برسد</p>\n</li>\n<li data-end=\"2061\" data-start=\"2018\">\n<p data-end=\"2061\" data-start=\"2020\">خریدار و فروشنده سریع&zwnj;تر به نتیجه برسند</p>\n</li>\n</ul>\n<p data-end=\"2137\" data-start=\"2063\">وقتی همه&zwnj;چیز حول دکوراسیون می&zwnj;چرخد، انتخاب هم ساده&zwnj;تر و حرفه&zwnj;ای&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"2142\" data-start=\"2139\">\n<h3 data-end=\"2189\" data-start=\"2144\">یک نکته مهم در انتخاب دکوراسیون اتاق خواب</h3>\n<p data-end=\"2366\" data-start=\"2191\">هماهنگی بین تخت خواب، کمد، نورپردازی و رنگ&zwnj;بندی فضا نقش مهمی در حس آرامش دارد. اگر فروشنده هستید، تصاویر واقعی و توضیحات دقیق می&zwnj;تواند تأثیر زیادی در اعتماد خریدار داشته باشد.</p>','دکوراسیون اتاق خواب','enabled',11,91,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"','<p>همه اجزای دکوراسیون اتاق خواب، یکجا و تخصصی</p>',NULL,NULL),
('entryway-decoration','دکوراسیون ورودی منزل | خرید و فروش تخصصی جاکفشی، کنسول و آینه در دکومی','بازار تخصصی دکوراسیون ورودی منزل برای خرید و فروش جاکفشی، کمد ورودی، کنسول، آینه و اکسسوری های ورودی خانه. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"632\" data-start=\"579\"><span dir=\"auto\">دکوراسیون ورودی منزل؛ اولین تاثیر، ماندگارترین حس</span></h3>\n<p data-end=\"869\" data-start=\"634\"><span dir=\"auto\">ورودی منزل اولین فضایی است که هم صاحبخانه و هم مهمان با آن روبه&zwnj;رو می&zwnj;شوند. یک ورودی مرتبه و خوشچیدمان، حس نظم، سلیقه و آرامش را از همان ابتدا منتقل می&zwnj;کند. دکوراسیون ورودی منزل فقط زیبایی نیست; ترکیبی از کاربرد و طراحی هوشمندانه است.</span></p>\n<p data-end=\"955\" data-start=\"871\"><span dir=\"auto\">در دکومی، تمام اجزای مرتبط با دکوراسیون منزل در یک بخش تخصصی جمع آوری شده اند.</span></p>\n<hr data-end=\"960\" data-start=\"957\">\n<h3 data-end=\"1016\" data-start=\"962\"><span dir=\"auto\">چه محصولاتی در دکوراسیون منزل در میگیرند؟</span></h3>\n<p data-end=\"1086\" data-start=\"1018\"><span dir=\"auto\">در این دسته می&zwnj;توانید آگهی&zwnj;های متنوعی از محصولات زیر را مشاهده کنید:</span></p>\n<ul data-end=\"1247\" data-start=\"1087\">\n<li data-end=\"1109\" data-start=\"1087\">\n<p data-end=\"1109\" data-start=\"1089\"><span dir=\"auto\">جاکفشی و کمد ورودی</span></p>\n</li>\n<li data-end=\"1131\" data-start=\"1110\">\n<p data-end=\"1131\" data-start=\"1112\"><span dir=\"auto\">کنسول و میز ورودی</span></p>\n</li>\n<li data-end=\"1159\" data-start=\"1132\">\n<p data-end=\"1159\" data-start=\"1134\"><span dir=\"auto\">آینه های قدی و دکوراتیو</span></p>\n</li>\n<li data-end=\"1180\" data-start=\"1160\">\n<p data-end=\"1180\" data-start=\"1162\"><span dir=\"auto\">رگال و آویز لباس</span></p>\n</li>\n<li data-end=\"1204\" data-start=\"1181\">\n<p data-end=\"1204\" data-start=\"1183\"><span dir=\"auto\">ورودی نیمکت و نشیمن</span></p>\n</li>\n<li data-end=\"1247\" data-start=\"1205\">\n<p data-end=\"1247\" data-start=\"1207\"><span dir=\"auto\">فضای اکسسوری&zwnj;ها و دکوری&zwnj;های تکمیل&zwnj;کننده</span></p>\n</li>\n</ul>\n<p data-end=\"1314\" data-start=\"1249\"><span dir=\"auto\">تمام این محصولات به صورت صورت در یک بازار تخصصی در دسترس هستند.</span></p>\n<hr data-end=\"1319\" data-start=\"1316\">\n<h3 data-end=\"1355\" data-start=\"1321\"><span dir=\"auto\">خرید و فروش تخصصی بدون سردرگمی</span></h3>\n<p data-end=\"1626\" data-start=\"1357\"><span dir=\"auto\">در بازارهای عمومی، خرید محصولات مرتبط با ورودی منزل زمان&zwnj;بر است. دکومی این مسیر را ساده کرده؛ چون فقط روی دکوراسیون دارد. </span><br data-end=\"1492\" data-start=\"1489\"><span dir=\"auto\">فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و خریداران بدون حواس&zwnj;پرتی بین دسته&zwnj;های نامرتبط، انتخاب دقیق&zwnj;تری داشته باشند.</span></p>\n<hr data-end=\"1631\" data-start=\"1628\">\n<h3 data-end=\"1683\" data-start=\"1633\"><span dir=\"auto\">چرا دکومی برای دکوراسیون ورودی منزل مناسب است؟</span></h3>\n<ul data-end=\"1854\" data-start=\"1685\">\n<li data-end=\"1720\" data-start=\"1685\">\n<p data-end=\"1720\" data-start=\"1687\"><span dir=\"auto\">بازار تخصصی دکوراسیون، نه عمومی</span></p>\n</li>\n<li data-end=\"1765\" data-start=\"1721\">\n<p data-end=\"1765\" data-start=\"1723\"><span dir=\"auto\">امکان ثبت آگهی همزمان در چند شهر و استان</span></p>\n</li>\n<li data-end=\"1812\" data-start=\"1766\">\n<p data-end=\"1812\" data-start=\"1768\"><span dir=\"auto\">مناسب برای محصولات خاص، سفارشی یا کم&zwnj;تیراژ</span></p>\n</li>\n<li data-end=\"1854\" data-start=\"1813\">\n<p data-end=\"1854\" data-start=\"1815\"><span dir=\"auto\">دسترسی سریع به محصولات مرتبط</span></p>\n</li>\n</ul>\n<p data-end=\"1932\" data-start=\"1856\"><span dir=\"auto\">این مزایا باعث می&zwnj;شود آگهی&zwnj;ها بهتر دیده شوند و تصمیم&zwnj;گیری سریع&zwnj;تر انجام شود.</span></p>\n<hr data-end=\"1937\" data-start=\"1934\">\n<h3 data-end=\"1970\" data-start=\"1939\"><span dir=\"auto\">یک نکته مهم برای ورودی خانه</span></h3>\n<p data-end=\"2190\" data-start=\"1972\"><span dir=\"auto\">ورودی منزل معمولاً فضای محدودی دارد. انتخاب محصولات با مناسب، چندکاره و هماهنگ با سبک کلی خانه، اهمیت زیادی در زیبایی و کارایی این فضا خواهد داشت. نورپردازی و آینه هم می&zwnj;تواند فضا را بزرگ&zwnj;تر و روشن&zwnj;تر نشان دهد.</span></p>','دکوراسیون ورودی منزل','enabled',11,92,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"','<p>اولین تصویر از خانه از همین&zwnj;جا شروع می&zwnj;شود</p>',NULL,NULL),
('kids-room-decoration','دکوراسیون اتاق کودک | خرید و فروش تخصصی تخت، کمد و لوازم کودک در دکومی','بازار تخصصی دکوراسیون اتاق کودک برای خرید و فروش تخت کودک، سرویس خواب، کمد، قفسه، میز تحریر و اکسسوری‌های کودک. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"618\" data-start=\"566\">دکوراسیون اتاق کودک؛ ترکیب امنیت، خلاقیت و آرامش</h3>\n<p data-end=\"851\" data-start=\"620\">اتاق کودک فقط یک فضای خواب نیست؛ جایی برای بازی، یادگیری و رشد است. دکوراسیون اتاق کودک باید هم&zwnj;زمان ایمن، کاربردی و متناسب با روحیه کودک طراحی شود. انتخاب درست در این فضا می&zwnj;تواند تأثیر مستقیمی بر آرامش کودک و نظم خانه داشته باشد.</p>\n<p data-end=\"930\" data-start=\"853\">دکومی با تمرکز تخصصی روی دکوراسیون، این مسیر را برای والدین ساده&zwnj;تر کرده است.</p>\n<hr data-end=\"935\" data-start=\"932\">\n<h3 data-end=\"990\" data-start=\"937\">چه محصولاتی در دکوراسیون اتاق کودک قرار می&zwnj;گیرند؟</h3>\n<p data-end=\"1060\" data-start=\"992\">در این دسته می&zwnj;توانید آگهی&zwnj;های متنوعی از محصولات زیر را مشاهده کنید:</p>\n<ul data-end=\"1266\" data-start=\"1061\">\n<li data-end=\"1082\" data-start=\"1061\">\n<p data-end=\"1082\" data-start=\"1063\">تخت کودک و نوجوان</p>\n</li>\n<li data-end=\"1102\" data-start=\"1083\">\n<p data-end=\"1102\" data-start=\"1085\">سرویس خواب کودک</p>\n</li>\n<li data-end=\"1128\" data-start=\"1103\">\n<p data-end=\"1128\" data-start=\"1105\">کمد لباس و دراور کودک</p>\n</li>\n<li data-end=\"1155\" data-start=\"1129\">\n<p data-end=\"1155\" data-start=\"1131\">میز تحریر و میز مطالعه</p>\n</li>\n<li data-end=\"1195\" data-start=\"1156\">\n<p data-end=\"1195\" data-start=\"1158\">قفسه، شلف و فضای نگهداری اسباب&zwnj;بازی</p>\n</li>\n<li data-end=\"1229\" data-start=\"1196\">\n<p data-end=\"1229\" data-start=\"1198\">روشنایی و چراغ&zwnj;های مخصوص کودک</p>\n</li>\n<li data-end=\"1266\" data-start=\"1230\">\n<p data-end=\"1266\" data-start=\"1232\">دکوری&zwnj;ها و اکسسوری&zwnj;های ایمن کودک</p>\n</li>\n</ul>\n<p data-end=\"1327\" data-start=\"1268\">تمام این محصولات در یک بازار هدفمند و تخصصی قرار گرفته&zwnj;اند.</p>\n<hr data-end=\"1332\" data-start=\"1329\">\n<h3 data-end=\"1371\" data-start=\"1334\">خرید و فروش تخصصی با خیال راحت&zwnj;تر</h3>\n<p data-end=\"1595\" data-start=\"1373\">در دکومی، فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم اتاق کودک را ثبت آگهی کنند و آن&zwnj;ها را به خانواده&zwnj;هایی نمایش دهند که دقیقاً دنبال همین محصولات هستند.<br data-end=\"1528\" data-start=\"1525\">این تمرکز باعث شده انتخاب&zwnj;ها سریع&zwnj;تر، دقیق&zwnj;تر و قابل اعتمادتر باشد.</p>\n<hr data-end=\"1600\" data-start=\"1597\">\n<h3 data-end=\"1651\" data-start=\"1602\">چرا دکومی برای دکوراسیون اتاق کودک مناسب است؟</h3>\n<ul data-end=\"1813\" data-start=\"1653\">\n<li data-end=\"1688\" data-start=\"1653\">\n<p data-end=\"1688\" data-start=\"1655\">بازار تخصصی دکوراسیون، نه عمومی</p>\n</li>\n<li data-end=\"1728\" data-start=\"1689\">\n<p data-end=\"1728\" data-start=\"1691\">دیده شدن آگهی&zwnj;ها توسط والدین هدفمند</p>\n</li>\n<li data-end=\"1766\" data-start=\"1729\">\n<p data-end=\"1766\" data-start=\"1731\">امکان ثبت آگهی در چند شهر و استان</p>\n</li>\n<li data-end=\"1813\" data-start=\"1767\">\n<p data-end=\"1813\" data-start=\"1769\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ کودک</p>\n</li>\n</ul>\n<p data-end=\"1867\" data-start=\"1815\">در دکومی، تمرکز روی نیاز واقعی خریدار و فروشنده است.</p>\n<hr data-end=\"1872\" data-start=\"1869\">\n<h3 data-end=\"1909\" data-start=\"1874\">نکته مهم در دکوراسیون اتاق کودک</h3>\n<p data-end=\"2119\" data-start=\"1911\">ایمنی همیشه اولویت دارد. لبه&zwnj;های گرد، متریال استاندارد، رنگ&zwnj;های ملایم و فضای کافی برای بازی، از مهم&zwnj;ترین نکات در انتخاب دکوراسیون اتاق کودک هستند. بهتر است محصولات قابل تغییر و متناسب با رشد کودک انتخاب شوند.</p>','دکوراسیون اتاق کودک','enabled',11,93,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"','<p>اتاق کودک را امن، شاد و کاربردی بچینید</p>',NULL,NULL),
('doors-windows','درب و پنجره | خرید و فروش تخصصی انواع درب و پنجره مدرن و کلاسیک در دکومی','بازار تخصصی درب و پنجره برای خرید و فروش انواع درب داخلی و خارجی، پنجره UPVC، آلومینیومی و چوبی. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"577\" data-start=\"536\">درب و پنجره؛ امنیت و زیبایی در یک قاب</h3>\n<p data-end=\"769\" data-start=\"579\">درب و پنجره نه تنها جنبه کاربردی و امنیتی دارند، بلکه نقش مهمی در زیبایی و دکوراسیون خانه و محل کار ایفا می&zwnj;کنند. انتخاب نوع درست پنجره و درب، نورگیری، تهویه و ظاهر ساختمان را بهبود می&zwnj;بخشد.</p>\n<p data-end=\"866\" data-start=\"771\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش درب و پنجره سریع، هدفمند و ساده باشد.</p>\n<hr data-end=\"871\" data-start=\"868\">\n<h3 data-end=\"919\" data-start=\"873\">چه مدل&zwnj;هایی در دسته درب و پنجره موجود است؟</h3>\n<p data-end=\"977\" data-start=\"921\">در این بخش می&zwnj;توانید انواع درب و پنجره را مشاهده کنید:</p>\n<ul data-end=\"1105\" data-start=\"978\">\n<li data-end=\"999\" data-start=\"978\">\n<p data-end=\"999\" data-start=\"980\">درب داخلی و اتاقی</p>\n</li>\n<li data-end=\"1022\" data-start=\"1000\">\n<p data-end=\"1022\" data-start=\"1002\">درب ورودی و ضدسرقت</p>\n</li>\n<li data-end=\"1041\" data-start=\"1023\">\n<p data-end=\"1041\" data-start=\"1025\">درب چوبی و MDF</p>\n</li>\n<li data-end=\"1056\" data-start=\"1042\">\n<p data-end=\"1056\" data-start=\"1044\">پنجره UPVC</p>\n</li>\n<li data-end=\"1077\" data-start=\"1057\">\n<p data-end=\"1077\" data-start=\"1059\">پنجره آلومینیومی</p>\n</li>\n<li data-end=\"1105\" data-start=\"1078\">\n<p data-end=\"1105\" data-start=\"1080\">پنجره دو جداره و سکوریت</p>\n</li>\n</ul>\n<p data-end=\"1167\" data-start=\"1107\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1172\" data-start=\"1169\">\n<h3 data-end=\"1214\" data-start=\"1174\">خرید و فروش درب و پنجره بدون سردرگمی</h3>\n<p data-end=\"1441\" data-start=\"1216\">دکومی بازار تخصصی دکوراسیون است؛ پیدا کردن محصول مناسب بدون اتلاف وقت و سردرگمی انجام می&zwnj;شود.<br data-end=\"1312\" data-start=\"1309\">فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری داشته باشند.</p>\n<hr data-end=\"1446\" data-start=\"1443\">\n<h3 data-end=\"1489\" data-start=\"1448\">چرا دکومی برای درب و پنجره مناسب است؟</h3>\n<ul data-end=\"1646\" data-start=\"1491\">\n<li data-end=\"1530\" data-start=\"1491\">\n<p data-end=\"1530\" data-start=\"1493\">بازار تخصصی دکوراسیون خانگی و اداری</p>\n</li>\n<li data-end=\"1563\" data-start=\"1531\">\n<p data-end=\"1563\" data-start=\"1533\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1604\" data-start=\"1564\">\n<p data-end=\"1604\" data-start=\"1566\">امکان مقایسه مدل&zwnj;ها، جنس و اندازه&zwnj;ها</p>\n</li>\n<li data-end=\"1646\" data-start=\"1605\">\n<p data-end=\"1646\" data-start=\"1607\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1706\" data-start=\"1648\">تمرکز تخصصی باعث تجربه خرید و فروش بهتر و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1711\" data-start=\"1708\">\n<h3 data-end=\"1747\" data-start=\"1713\">نکته مهم در انتخاب درب و پنجره</h3>\n<p data-end=\"1903\" data-start=\"1749\">به جنس، امنیت، میزان نورگیری، عایق بودن و سبک دکوراسیون توجه کنید. انتخاب درست درب و پنجره باعث افزایش زیبایی، آرامش و کارایی فضای خانه یا محل کار می&zwnj;شود.</p>','درب و پنجره','enabled',11,94,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',20,'follow_parents','\"[]\"','<p>امنیت، زیبایی و نور مناسب را با درب و پنجره&zwnj;های مدرن تجربه کنید</p>',NULL,NULL),
('Breakfast-Table','میز صبحانه خوری | خرید و فروش تخصصی میز کوچک و مدرن صبحانه در دکومی','میز صبحانه خوری | خرید و فروش تخصصی میز کوچک و مدرن صبحانه در دکومی','<h3 data-end=\"603\" data-start=\"556\">میز صبحانه خوری؛ لحظه&zwnj;های کوچک، خاطرات بزرگ</h3>\n<p data-end=\"791\" data-start=\"605\">میز صبحانه خوری به شما فضایی دنج و کاربردی برای صرف وعده&zwnj;های کوچک صبحگاهی، قهوه یا میان&zwnj;وعده&zwnj;های سبک می&zwnj;دهد. انتخاب میز مناسب می&zwnj;تواند فضای آشپزخانه یا بالکن شما را گرم، مرتب و مدرن کند.</p>\n<p data-end=\"888\" data-start=\"793\">دکومی این دسته را به صورت تخصصی طراحی کرده تا بتوانید سریع و هدفمند بهترین مدل&zwnj;ها را پیدا کنید.</p>\n<hr data-end=\"893\" data-start=\"890\">\n<h3 data-end=\"945\" data-start=\"895\">چه مدل&zwnj;هایی در دسته میز صبحانه خوری موجود است؟</h3>\n<p data-end=\"1005\" data-start=\"947\">در این بخش می&zwnj;توانید انواع میز صبحانه خوری را مشاهده کنید:</p>\n<ul data-end=\"1141\" data-start=\"1006\">\n<li data-end=\"1026\" data-start=\"1006\">\n<p data-end=\"1026\" data-start=\"1008\">میز کوچک و کم&zwnj;جا</p>\n</li>\n<li data-end=\"1055\" data-start=\"1027\">\n<p data-end=\"1055\" data-start=\"1029\">میز دو نفره یا چهار نفره</p>\n</li>\n<li data-end=\"1075\" data-start=\"1056\">\n<p data-end=\"1075\" data-start=\"1058\">میز چوبی یا MDF</p>\n</li>\n<li data-end=\"1098\" data-start=\"1076\">\n<p data-end=\"1098\" data-start=\"1078\">میز شیشه&zwnj;ای و فلزی</p>\n</li>\n<li data-end=\"1118\" data-start=\"1099\">\n<p data-end=\"1118\" data-start=\"1101\">میز گرد یا مربع</p>\n</li>\n<li data-end=\"1141\" data-start=\"1119\">\n<p data-end=\"1141\" data-start=\"1121\">میز چندکاره و تاشو</p>\n</li>\n</ul>\n<p data-end=\"1206\" data-start=\"1143\">تمام این مدل&zwnj;ها در یک بازار تخصصی و قابل مقایسه قرار گرفته&zwnj;اند.</p>\n<hr data-end=\"1211\" data-start=\"1208\">\n<h3 data-end=\"1257\" data-start=\"1213\">خرید و فروش میز صبحانه خوری بدون سردرگمی</h3>\n<p data-end=\"1404\" data-start=\"1259\">در بازارهای عمومی، پیدا کردن میز صبحانه مناسب میان محصولات نامرتبط سخت است. دکومی با تمرکز تخصصی روی دکوراسیون خانگی، این مسیر را کوتاه کرده است.</p>\n<p data-end=\"1535\" data-start=\"1406\">فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری داشته باشند.</p>\n<hr data-end=\"1540\" data-start=\"1537\">\n<h3 data-end=\"1587\" data-start=\"1542\">چرا دکومی برای میز صبحانه خوری مناسب است؟</h3>\n<ul data-end=\"1725\" data-start=\"1589\">\n<li data-end=\"1620\" data-start=\"1589\">\n<p data-end=\"1620\" data-start=\"1591\">بازار تخصصی دکوراسیون خانگی</p>\n</li>\n<li data-end=\"1653\" data-start=\"1621\">\n<p data-end=\"1653\" data-start=\"1623\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1689\" data-start=\"1654\">\n<p data-end=\"1689\" data-start=\"1656\">امکان مقایسه سبک&zwnj;ها و اندازه&zwnj;ها</p>\n</li>\n<li data-end=\"1725\" data-start=\"1690\">\n<p data-end=\"1725\" data-start=\"1692\">مناسب برای میزهای خاص یا سفارشی</p>\n</li>\n</ul>\n<p data-end=\"1792\" data-start=\"1727\">تمرکز تخصصی باعث می&zwnj;شود خریدار و فروشنده تجربه بهتری داشته باشند.</p>\n<hr data-end=\"1797\" data-start=\"1794\">\n<h3 data-end=\"1837\" data-start=\"1799\">نکته مهم در انتخاب میز صبحانه خوری</h3>\n<p data-end=\"2013\" data-start=\"1839\">به فضای موجود، تعداد نفرات، ارتفاع و قابلیت تاشدن یا جمع&zwnj;شدن توجه کنید. میز کوچک و چندکاره می&zwnj;تواند بهینه&zwnj;ترین انتخاب برای فضاهای محدود باشد و راحتی روزمره شما را افزایش دهد.</p>','میز صبحانه خوری','enabled',11,95,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',14,'follow_parents','\"[]\"','<p>شروع روزتان را با میز صبحانه خوری زیبا و کاربردی، دلنشین&zwnj;تر کنید</p>',NULL,NULL),
('مبلمان-اداری',NULL,NULL,NULL,'مبلمان اداری','enabled',12,96,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('دکوراسیون-دفتر-کار',NULL,NULL,NULL,'دکوراسیون دفتر کار','enabled',12,97,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL),
('پارتیشن-و-جداکننده-فضا',NULL,NULL,NULL,'پارتیشن و جداکننده فضا','enabled',12,98,'follow_parents',NULL,'follow_parents',5,'follow_parents',NULL,NULL,NULL,NULL),
('روشنایی-و-نورپردازی-اداری',NULL,NULL,NULL,'روشنایی و نورپردازی اداری','enabled',12,99,'follow_parents',NULL,'follow_parents',6,'follow_parents',NULL,NULL,NULL,NULL),
('کمد،-فایل-و-بایگانی',NULL,NULL,NULL,'کمد، فایل و بایگانی','enabled',12,100,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('پوشش-کف-و-دیوار-اداری',NULL,NULL,NULL,'پوشش کف و دیوار اداری','enabled',12,101,'follow_parents',NULL,'follow_parents',7,'follow_parents',NULL,NULL,NULL,NULL),
('دکوراسیون-پذیرش-و-لابی',NULL,NULL,NULL,'دکوراسیون پذیرش و لابی','enabled',12,102,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('تجهیزات-تکمیلی-اداری',NULL,NULL,NULL,'تجهیزات تکمیلی اداری','enabled',12,103,'follow_parents',NULL,'follow_parents',8,'follow_parents',NULL,NULL,NULL,NULL),
('قفسه-و-ویترین-فروشگاهی',NULL,NULL,NULL,'قفسه و ویترین فروشگاهی','enabled',13,104,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('میز-و-کانتر-فروشگاهی',NULL,NULL,NULL,'میز و کانتر فروشگاهی','enabled',13,105,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('استند-و-شوروم-محصول',NULL,NULL,NULL,'استند و شوروم محصول','enabled',13,106,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('تابلو-تبلیغاتی',NULL,NULL,NULL,'تابلو تبلیغاتی','enabled',13,107,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_notification_states`
--

DROP TABLE IF EXISTS `chat_notification_states`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_notification_states` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `conversation_id` bigint(20) unsigned NOT NULL,
  `trigger_chat_id` bigint(20) unsigned NOT NULL,
  `notification_key` char(36) NOT NULL,
  `last_notified_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_notification_states_notification_key_unique` (`notification_key`),
  KEY `chat_notification_states_conversation_id_foreign` (`conversation_id`),
  KEY `chat_notification_states_trigger_chat_id_foreign` (`trigger_chat_id`),
  KEY `chat_notif_user_conv_resolved_idx` (`user_id`,`conversation_id`,`resolved_at`),
  KEY `chat_notif_status_resolved_idx` (`status`,`resolved_at`),
  KEY `chat_notif_reminder_lookup_idx` (`user_id`,`conversation_id`,`resolved_at`,`last_notified_at`),
  CONSTRAINT `chat_notification_states_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chat_notification_states_trigger_chat_id_foreign` FOREIGN KEY (`trigger_chat_id`) REFERENCES `chats` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chat_notification_states_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_notification_states`
--

LOCK TABLES `chat_notification_states` WRITE;
/*!40000 ALTER TABLE `chat_notification_states` DISABLE KEYS */;
/*!40000 ALTER TABLE `chat_notification_states` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_presence`
--

DROP TABLE IF EXISTS `chat_presence`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_presence` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `conversation_id` bigint(20) unsigned DEFAULT NULL,
  `last_seen_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_presence_user_id_unique` (`user_id`),
  KEY `chat_presence_conversation_id_last_seen_at_index` (`conversation_id`,`last_seen_at`),
  CONSTRAINT `chat_presence_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chat_presence_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_presence`
--

LOCK TABLES `chat_presence` WRITE;
/*!40000 ALTER TABLE `chat_presence` DISABLE KEYS */;
/*!40000 ALTER TABLE `chat_presence` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_push_deliveries`
--

DROP TABLE IF EXISTS `chat_push_deliveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_push_deliveries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `notification_state_id` bigint(20) unsigned NOT NULL,
  `subscription_id` bigint(20) unsigned NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `claimed_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `attempts` smallint(5) unsigned NOT NULL DEFAULT 0,
  `last_error` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_push_delivery_state_subscription_unique` (`notification_state_id`,`subscription_id`),
  KEY `chat_push_deliveries_subscription_id_foreign` (`subscription_id`),
  KEY `chat_push_deliveries_status_claimed_at_index` (`status`,`claimed_at`),
  CONSTRAINT `chat_push_deliveries_notification_state_id_foreign` FOREIGN KEY (`notification_state_id`) REFERENCES `chat_notification_states` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chat_push_deliveries_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `web_push_subscriptions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_push_deliveries`
--

LOCK TABLES `chat_push_deliveries` WRITE;
/*!40000 ALTER TABLE `chat_push_deliveries` DISABLE KEYS */;
/*!40000 ALTER TABLE `chat_push_deliveries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chats`
--

DROP TABLE IF EXISTS `chats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `chats` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('text','img','location','video','voice','link','admin_text','admin_image','admin_voice') NOT NULL DEFAULT 'text',
  `status` enum('read','unread') NOT NULL DEFAULT 'unread',
  `read_at` timestamp NULL DEFAULT NULL,
  `send_at` datetime NOT NULL,
  `body` text DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `conversation_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `chats_user_id_foreign` (`user_id`),
  KEY `chats_conversation_status_id_index` (`conversation_id`,`status`,`id`),
  KEY `chats_conversation_user_read_index` (`conversation_id`,`user_id`,`read_at`),
  CONSTRAINT `chats_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chats_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chats`
--

LOCK TABLES `chats` WRITE;
/*!40000 ALTER TABLE `chats` DISABLE KEYS */;
/*!40000 ALTER TABLE `chats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `longitude_and_latitude` varchar(100) DEFAULT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `province_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cities_slug_unique` (`slug`),
  UNIQUE KEY `cities_province_id_name_unique` (`province_id`,`name`),
  CONSTRAINT `cities_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1156 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` (`name`, `slug`, `id`, `longitude_and_latitude`, `featured`, `province_id`) VALUES ('اردبیل','ardbyl',1,'38.24974442,48.29428482',0,3),
('اصلاندوز','aslandoz',2,'39.44260406,47.41002274',0,3),
('آبی بیگلو','aby-byglo',3,'38.28489685,48.55250549',0,3),
('بیله سوار','bylh-soar',4,'39.37607956,48.34270859',0,3),
('پارس آباد','pars-abad',5,'39.64579391,47.90995026',0,3),
('تازه کند','tazh-knd',6,'39.57558823,48.0163765',0,3),
('تازه کندانگوت','tazh-kndangot',7,'39.04096603,47.74365234',0,3),
('جعفرآباد','gaafrabad',8,'39.43317795,48.09788132',0,3),
('خلخال','khlkhal',9,'37.62075043,48.52736664',0,3),
('رضی','rdy',10,'38.62902069,48.09450912',0,3),
('سرعین','sraayn',11,'38.13766861,48.07623291',0,3),
('عنبران','aanbran',12,'38.48768997,48.43514252',0,3),
('فخرآباد','fkhrabad',13,'38.52298737,47.86167145',0,3),
('کلور','klor',14,'37.38945389,48.72290421',0,3),
('کوراییم','korayym',15,'37.95056915,48.23551559',0,3),
('گرمی','grmy',16,'39.01218796,48.08360291',0,3),
('گیوی','gyoy',17,'37.68416214,48.33966827',0,3),
('لاهرود','lahrod',18,'38.50733566,47.83047867',0,3),
('مرادلو','mradlo',19,'38.74676132,47.74628448',0,3),
('مشگین شهر','mshgyn-shhr',20,'38.39718628,47.67258072',0,3),
('نمین','nmyn',21,'38.42364883,48.4808197',0,3),
('نیر','nyr',22,'38.03521729,48.00739288',0,NULL),
('هشتجین','hshtgyn',23,'37.36382675,48.32458496',0,3),
('هیر','hyr',24,'38.07535553,48.4979744',0,3),
('ابریشم','abryshm',25,'32.5561142,51.57363129',0,4),
('ابوزیدآباد','abozydabad',26,'33.90413284,51.76800156',0,4),
('اردستان','ardstan',27,'33.35657883,52.37818527',0,4),
('اژیه','azhyh',28,'32.44017029,52.3795166',0,4),
('اصفهان','asfhan',29,'32.57763672,51.6590538',0,4),
('افوس','afos',30,'33.0241394,50.09297943',0,4),
('انارک','anark',31,'33.30680084,53.69702911',0,4),
('ایمانشهر','aymanshhr',32,'32.47034836,51.46138382',0,4),
('آران وبیدگل','aran-obydgl',33,'34.05819702,51.48248672',0,4),
('بادرود','badrod',34,'33.68975067,52.0112648',0,4),
('باغ بهادران','bagh-bhadran',35,'32.37582016,51.19124222',0,4),
('بافران','bafran',36,'32.83668137,53.14214325',0,4),
('برزک','brzk',37,'33.7783165,51.23015213',0,4),
('برف انبار','brf-anbar',38,'32.9958725,50.19388199',0,4),
('بوئین ومیاندشت','boyyn-omyandsht',39,'33.08044434,50.15873337',0,4),
('بهاران شهر','bharan-shhr',40,'32.51564407,51.54144287',0,4),
('بهارستان','bharstan',41,'32.48651123,51.77891159',0,4),
('پیربکران','pyrbkran',42,'32.46557617,51.55596161',0,4),
('تودشک','todshk',43,'32.72826767,52.6791153',0,4),
('تیران','tyran',44,'32.70440292,51.15317917',0,4),
('جندق','gndk',45,'34.04131317,54.41446686',0,4),
('جوزدان','gozdan',46,'32.55489731,51.3718605',0,4),
('جوشقان وکامو','goshkan-okamo',47,'33.59946823,51.22826385',0,4),
('چادگان','chadgan',48,'32.77155685,50.62685776',0,4),
('چرمهین','chrmhyn',49,'32.33835983,51.19548798',0,4),
('چمگردان','chmgrdan',50,'32.3935051,51.33535004',0,4),
('حبیب آباد','hbyb-abad',51,'32.82188797,51.77587128',0,4),
('حسن آباد','hsn-abad',52,'32.13663483,52.62354279',0,4),
('حنا','hna',53,'31.19758415,51.7256813',0,4),
('خالدآباد','khaldabad',54,'33.70183563,51.98164368',0,4),
('خمینی شهر','khmyny-shhr',55,'32.68333054,51.53359604',0,4),
('خوانسار','khoansar',56,'33.21422958,50.31887054',0,4),
('خور','khor',57,'33.77181625,55.08384323',0,4),
('خوراسگان','khorasgan',58,'32.65510178,51.75954819',0,4),
('خورزوق','khorzok',59,'32.77672195,51.64983749',0,4),
('داران','daran',60,'32.9862175,50.40913773',0,4),
('دامنه','damnh',61,'33.01579285,50.48777008',0,4),
('درچه پیاز','drchh-pyaz',62,'32.60448074,51.5477066',0,4),
('دستگرد','dstgrd',63,'32.80204773,51.66571426',0,4),
('دولت آباد','dolt-abad',64,'32.80472946,51.69356155',0,NULL),
('دهاقان','dhakan',65,'31.93313026,51.65417862',0,4),
('دهق','dhk',66,'33.10338593,50.95917511',0,4),
('دیزیچه','dyzychh',67,'32.37792969,51.50416183',0,4),
('رزوه','rzoh',68,'32.83512878,50.56934357',0,4),
('رضوانشهر','rdoanshhr',69,'32.69974136,51.10388184',0,NULL),
('زاینده رود','zayndh-rod',70,'32.37821579,51.27326202',0,4),
('زرین شهر','zryn-shhr',71,'32.39413071,51.38589478',0,4),
('زواره','zoarh',72,'33.44786072,52.48666382',0,4),
('زیباشهر','zybashhr',73,'32.37941742,51.56482315',0,4),
('سده لنجان','sdh-lngan',74,'32.37739182,51.31890488',0,4),
('سفیدشهر','sfydshhr',75,'34.12306213,51.35150146',0,4),
('سگزی','sgzy',76,'32.66856384,52.13046646',0,4),
('سمیرم','smyrm',77,'31.41455269,51.5718689',0,4),
('شاپورآباد','shaporabad',78,'32.84542084,51.74332047',0,4),
('شاهین شهر','shahyn-shhr',79,'32.86431885,51.55467606',0,4),
('شهرضا','shhrda',80,'31.97665977,51.84942627',0,4),
('طالخونچه','talkhonchh',81,'32.26208496,51.56427765',0,4),
('عسگران','aasgran',82,'32.86352539,50.85219955',0,4),
('علویچه','aaloychh',83,'33.05480194,51.08145905',0,4),
('فرخی','frkhy',84,'33.8445816,54.94688034',0,4),
('فریدونشهر','frydonshhr',85,'32.93998718,50.13938522',0,4),
('فلاورجان','flaorgan',86,'32.55626678,51.50629044',0,4),
('فولادشهر','foladshhr',87,'32.48953247,51.40736771',0,4),
('قمصر','kmsr',88,'33.75201035,51.4306488',0,4),
('قهجاورستان','khgaorstan',89,'32.70313644,51.83500671',0,4),
('قهدریجان','khdrygan',90,'32.57383728,51.45584869',0,4),
('کاشان','kashan',91,'33.98339462,51.43208313',0,4),
('کرکوند','krkond',92,'32.3462944,51.43723679',0,4),
('کلیشادوسودرجان','klyshadosodrgan',93,'32.54153824,51.5358963',0,4),
('کمشچه','kmshchh',94,'32.90576935,51.80904007',0,4),
('کمه','kmh',95,'31.06146622,51.59358215',0,4),
('کوشک','koshk',96,'32.6400795,51.50010681',0,4),
('کوهپایه','kohpayh',97,'32.71511078,52.43251801',0,4),
('کهریزسنگ','khryzsng',98,'32.62624741,51.47711563',0,4),
('گرگاب','grgab',99,'32.86576843,51.59765244',0,4),
('گزبرخوار','gzbrkhoar',100,'32.80460739,51.61882782',0,4),
('گلپایگان','glpaygan',101,'33.45095062,50.28336334',0,4),
('گلدشت','gldsht',102,'32.6299057,51.44271851',0,4),
('گلشن','glshn',103,'31.9292202,51.75250626',0,4),
('گلشهر','glshhr',104,'33.50588226,50.46561432',0,4),
('گوگد','gogd',105,'33.47344589,50.34531403',0,4),
('لای بید','lay-byd',106,'33.4586525,50.69414902',0,4),
('مبارکه','mbarkh',107,'32.34177399,51.50068283',0,4),
('محمدآباد','mhmdabad',108,'32.31945419,52.10391235',0,4),
('مشکات','mshkat',109,'34.17534637,51.26825714',0,4),
('منظریه','mnthryh',110,'31.94329071,51.87212753',0,4),
('مهاباد','mhabad',111,'33.52765656,52.21732712',0,NULL),
('میمه','mymh',112,'33.44674301,51.17034531',0,NULL),
('نائین','nayyn',113,'32.86044693,53.09561539',0,4),
('نجف آباد','ngf-abad',114,'32.63153458,51.35058975',0,4),
('نصرآباد','nsrabad',115,'32.27835464,52.06196976',0,4),
('نطنز','ntnz',116,'33.50468063,51.9190712',0,4),
('نوش آباد','nosh-abad',117,'34.08082581,51.43794632',0,4),
('نیاسر','nyasr',118,'33.97245026,51.14891052',0,4),
('نیک آباد','nyk-abad',119,'32.30278397,52.20520782',0,4),
('ورزنه','orznh',120,'32.4203186,52.65061188',0,4),
('ورنامخواست','ornamkhoast',121,'32.35495758,51.38011932',0,4),
('وزوان','ozoan',122,'33.41989136,51.18333817',0,4),
('ونک','onk',123,'31.52824211,51.32647324',0,4),
('هرند','hrnd',124,'32.56386185,52.43729019',0,4),
('اشتهارد','ashthard',125,'35.7245903,50.3614769',0,5),
('آسارا','asara',126,'36.03144836,51.1738739',0,5),
('تنکمان','tnkman',127,'35.88940811,50.61488342',0,5),
('چهارباغ','chharbagh',128,'35.83815384,50.8479805',0,5),
('سیف آباد','syf-abad',129,'35.91147995,50.77053833',0,17),
('شهرجدیدهشتگرد','shhrgdydhshtgrd',130,'35.98429489,50.74120331',0,5),
('طالقان','talkan',131,'36.17299652,50.76848984',0,5),
('کرج','krg',132,'35.72472,50.95276642',0,5),
('کمال شهر','kmal-shhr',133,'35.84603882,50.88404846',0,5),
('کوهسار','kohsar',134,'35.9556694,50.79353333',0,5),
('گرمدره','grmdrh',135,'35.74454117,51.06885529',0,5),
('ماهدشت','mahdsht',136,'35.72756195,50.80612946',0,5),
('محمدشهر','mhmdshhr',137,'35.73664474,50.89955139',0,5),
('مشکین دشت','mshkyn-dsht',138,'35.74838638,50.94078064',0,5),
('نظرآباد','nthrabad',139,'35.95195007,50.60453415',0,5),
('هشتگرد','hshtgrd',140,'35.95068359,50.68386078',0,5),
('ارکواز','arkoaz',141,'33.38710785,46.59772491',0,6),
('ایلام','aylam',142,'33.57505417,46.41641617',0,6),
('ایوان','ayoan',143,'33.82935333,46.30612946',0,6),
('آبدانان','abdanan',144,'32.98835373,47.42409515',0,6),
('آسمان آباد','asman-abad',145,'33.84938431,46.46562576',0,6),
('بدره','bdrh',146,'33.30717087,47.03833008',0,6),
('پهله','phlh',147,'33.01145554,46.88355637',0,6),
('توحید','tohyd',148,'33.7268219,47.06829453',0,6),
('چوار','choar',149,'33.69190979,46.29715347',0,6),
('دره شهر','drh-shhr',150,'33.14948654,47.38166046',0,6),
('دلگشا','dlgsha',151,'33.40571213,46.59428787',0,6),
('دهلران','dhlran',152,'32.69020081,47.27085495',0,6),
('زرنه','zrnh',153,'33.92621231,46.1867218',0,6),
('سراب باغ','srab-bagh',154,'32.8966713,47.57263184',0,6),
('سرابله','srablh',155,'33.76822662,46.56136703',0,6),
('صالح آباد','salh-abad',156,'33.46877289,46.19106674',0,NULL),
('لومار','lomar',157,'33.56718445,46.81135559',0,6),
('مورموری','mormory',158,'32.72631836,47.67509842',0,6),
('موسیان','mosyan',159,'32.52018356,47.37707138',0,6),
('مهران','mhran',160,'33.12202835,46.17288971',0,6),
('میمه ','6a80c9b43d90d',162,'33.22662354,46.91864777',0,NULL),
('اسکو','asko',163,'37.91778183,46.12446976',0,1),
('اهر','ahr',164,'38.47453308,47.07098389',0,1),
('ایلخچی','aylkhchy',165,'37.93674088,45.981987',0,1),
('آبش احمد','absh-ahmd',166,'39.04013824,47.31736374',0,1),
('آذرشهر','athrshhr',167,'37.76617813,45.97644806',0,1),
('آقکند','akknd',168,'37.25337219,48.06547165',0,1),
('باسمنج','basmng',169,'37.99435425,46.4747467',0,1),
('بخشایش','bkhshaysh',170,'38.1318512,46.9474678',0,1),
('بستان آباد','bstan-abad',171,'37.83699417,46.83096313',0,1),
('بناب','bnab',172,'37.34558868,46.06620026',0,1),
('بناب جدید','bnab-gdyd',173,'38.42330551,45.90700912',0,1),
('تبریز','tbryz',174,'38.0792923,46.28915024',0,1),
('ترک','trk',175,'37.60768509,47.76818848',0,1),
('ترکمانچای','trkmanchay',176,'37.58044052,47.39145279',0,1),
('تسوج','tsog',177,'38.31055069,45.37041473',0,1),
('تیکمه داش','tykmh-dash',178,'37.72838974,46.9458046',0,1),
('جلفا','glfa',179,'38.93476486,45.63887024',0,1),
('خاروانا','kharoana',180,'38.68300247,46.16864014',0,1),
('خامنه','khamnh',181,'38.19393921,45.63295746',0,1),
('خراجو','khrago',182,'37.31164932,46.53153229',0,1),
('خسروشهر','khsroshhr',183,'37.95437241,46.05068588',0,1),
('خمارلو','khmarlo',184,'39.14801025,47.03475571',0,1),
('خواجه','khoagh',185,'38.1546936,46.58691025',0,1),
('دوزدوزان','dozdozan',186,'37.94933319,47.1199646',0,1),
('زرنق','zrnk',187,'38.09184265,47.08170319',0,1),
('زنوز','znoz',188,'38.58799362,45.83438873',0,1),
('سراب','srab',189,'37.94099808,47.53533173',0,1),
('سردرود','srdrod',190,'38.03178024,46.14791489',0,1),
('سیس','sys',191,'38.19407654,45.81408691',0,1),
('سیه رود','syh-rod',192,'38.86951828,46.00170517',0,1),
('شبستر','shbstr',193,'38.18050003,45.70139313',0,1),
('شربیان','shrbyan',194,'37.88155365,47.09996033',0,1),
('شرفخانه','shrfkhanh',195,'38.17783737,45.49025726',0,1),
('شندآباد','shndabad',196,'38.14213562,45.62252045',0,1),
('شهرجدیدسهند','shhrgdydshnd',197,'37.94509125,46.12100983',0,1),
('صوفیان','sofyan',198,'38.27862167,45.98161697',0,1),
('عجب شیر','aagb-shyr',199,'37.47710037,45.89483261',0,1),
('قره آغاج','krh-aghag',200,'37.1291008,46.97224045',0,1),
('کشکسرای','kshksray',201,'38.46005249,45.56893539',0,1),
('کلوانق','kloank',202,'38.10124969,46.99319077',0,1),
('کلیبر','klybr',203,'38.86484909,47.04078293',0,1),
('کوزه کنان','kozh-knan',204,'38.18380356,45.57749176',0,1),
('گوگان','gogan',205,'37.76913452,45.90457153',0,1),
('لیلان','lylan',206,'37.00645065,46.20556641',0,1),
('مراغه','mraghh',207,'37.38603592,46.23360443',0,1),
('مرند','mrnd',208,'38.43193817,45.77204514',0,1),
('ملکان','mlkan',209,'37.14253235,46.10037613',0,1),
('ممقان','mmkan',210,'37.83863449,45.97155762',0,1),
('مهربان','mhrban',211,'38.08159256,47.13167191',0,1),
('میانه','myanh',212,'37.4207077,47.71635056',0,1),
('نظرکهریزی','nthrkhryzy',213,'37.34731293,46.76208496',0,1),
('وایقان','oaykan',214,'38.1308403,45.71278381',0,1),
('ورزقان','orzkan',215,'38.50870514,46.65034485',0,1),
('هادیشهر','hadyshhr',216,'38.8384285,45.66290665',0,1),
('هریس','hrys',217,'38.24962234,47.11711884',0,1),
('هشترود','hshtrod',218,'37.4707756,47.05966949',0,1),
('هوراند','horand',219,'38.85718918,47.36512756',0,1),
('یامچی','yamchy',220,'38.52165985,45.64025879',0,1),
('ارومیه','aromyh',221,'37.53953934,45.05765152',0,2),
('اشنویه','ashnoyh',222,'37.04021072,45.10004425',0,2),
('ایواوغلی','ayoaoghly',223,'38.71865463,45.21141052',0,2),
('آواجیق','aoagyk',224,'39.33173752,44.1531105',0,2),
('باروق','barok',225,'36.9509697,46.31997681',0,2),
('بازرگان','bazrgan',226,'39.39423752,44.38668823',0,2),
('بوکان','bokan',227,'36.50798798,46.20666122',0,2),
('پلدشت','pldsht',228,'39.3478508,45.06837082',0,2),
('پیرانشهر','pyranshhr',229,'36.69393921,45.14119339',0,2),
('تازه شهر','tazh-shhr',230,'38.17576599,44.69081116',0,2),
('تکاب','tkab',231,'36.40422058,47.11016083',0,2),
('چهاربرج','chharbrg',232,'37.12577057,45.97556305',0,2),
('خلیفان','khlyfan',233,'36.50708771,45.79647446',0,2),
('خوی','khoy',234,'38.52029419,44.95465469',0,2),
('دیزج دیز','dyzg-dyz',235,'38.46089554,45.02344513',0,2),
('ربط','rbt',236,'36.21127319,45.55174255',0,2),
('سردشت','srdsht',237,'36.15399551,45.47911453',0,NULL),
('سرو','sro',238,'37.72273254,44.65042877',0,2),
('سلماس','slmas',239,'38.1987381,44.76602936',0,2),
('سیلوانه','syloanh',240,'37.42242813,44.85132217',0,2),
('سیمینه','symynh',241,'36.72569656,46.15306854',0,2),
('سیه چشمه','syh-chshmh',242,'39.06917953,44.3874588',0,2),
('شاهین دژ','shahyn-dzh',243,'36.67921448,46.56646347',0,2),
('شوط','shot',244,'39.21812439,44.77112198',0,2),
('فیرورق','fyrork',245,'38.57778168,44.8367157',0,2),
('قره ضیاءالدین','krh-dyaaaaldyn',246,'38.88854218,45.02517319',0,2),
('قطور','ktor',247,'38.47347641,44.40570068',0,2),
('قوشچی','koshchy',248,'37.99120712,45.03787613',0,2),
('کشاورز','kshaorz',249,'36.83474731,46.35843277',0,2),
('گردکشانه','grdkshanh',250,'36.81188965,45.27393723',0,2),
('ماکو','mako',251,'39.2921524,44.49243546',0,2),
('محمدیار','mhmdyar',252,'36.98139954,45.5221405',0,2),
('محمودآباد','mhmodabad',253,'36.71187592,46.51900864',0,2),
('مهاباد','6a80c9b442490',255,'36.77022171,45.72841263',0,NULL),
('میاندوآب','myandoab',256,'36.96496201,46.1059494',0,2),
('میرآباد','myrabad',257,'36.4030838,45.37486649',0,2),
('نالوس','nalos',258,'36.98450851,45.1431427',0,2),
('نقده','nkdh',259,'36.9533844,45.38890457',0,2),
('نوشین','noshyn',260,'37.73433685,45.05229187',0,2),
('امام حسن','amam-hsn',261,'29.83965492,50.2638855',0,7),
('انارستان','anarstan',262,'28.0325489,52.06646729',0,7),
('اهرم','ahrm',263,'28.88422394,51.27869415',0,7),
('آبپخش','abpkhsh',264,'29.35378647,51.06462097',0,7),
('آبدان','abdan',265,'28.07392883,51.77064514',0,7),
('برازجان','brazgan',266,'29.2707119,51.21670914',0,7),
('بردخون','brdkhon',267,'28.06385231,51.47783661',0,7),
('بردستان','brdstan',268,'27.87148285,51.95964432',0,7),
('بندردیر','bndrdyr',269,'27.83905983,51.93501282',0,7),
('بندردیلم','bndrdylm',270,'30.05228233,50.16318893',0,7),
('بندرریگ','bndrryg',271,'29.4879055,50.62647629',0,7),
('بندرکنگان','bndrkngan',272,'27.83776283,52.06179428',0,7),
('بندرگناوه','bndrgnaoh',273,'29.57365417,50.51854324',0,7),
('بنک','bnk',274,'27.87168884,52.02739716',0,7),
('بوشهر','boshhr',275,'28.92142677,50.83766937',0,7),
('تنگ ارم','tng-arm',276,'29.15369034,51.52742004',0,7),
('جم','gm',277,'27.82435226,52.34095001',0,7),
('چغادک','chghadk',278,'28.98757172,51.02501678',0,7),
('خارک','khark',279,'29.23805237,50.31930542',0,7),
('خورموج','khormog',280,'28.62718201,51.38252258',0,7),
('دالکی','dalky',281,'29.42924118,51.29114914',0,7),
('دلوار','dloar',282,'28.74599457,51.0701828',0,7),
('ریز','ryz',283,'28.05557632,52.07707977',0,7),
('سعدآباد','saadabad',284,'29.38419533,51.116642',0,7),
('سیراف','syraf',285,'27.66817284,52.33884811',0,7),
('شبانکاره','shbankarh',286,'29.47254372,50.99406433',0,7),
('شنبه','shnbh',287,'28.39498138,51.76403046',0,7),
('عسلویه','aasloyh',288,'27.47576141,52.60810852',0,7),
('کاکی','kaky',289,'28.34020996,51.52267838',0,7),
('کلمه','klmh',290,'28.94351768,51.45933151',0,7),
('نخل تقی','nkhl-tky',291,'27.497015,52.58398819',0,7),
('وحدتیه','ohdtyh',292,'29.48295784,51.23637772',0,7),
('ارجمند','argmnd',293,'35.81401825,52.51382446',0,8),
('اسلامشهر','aslamshhr',294,'35.50104523,51.22554779',0,8),
('اندیشه','andyshh',295,'35.68739319,51.02239227',0,8),
('آبسرد','absrd',296,'35.62170792,52.15012741',0,8),
('آبعلی','abaaly',297,'35.75962448,51.96295929',0,8),
('باغستان','baghstan',298,'35.634552,51.13315201',0,8),
('باقرشهر','bakrshhr',299,'35.52624512,51.40306091',0,8),
('بومهن','bomhn',300,'35.72784805,51.86883163',0,8),
('پاکدشت','pakdsht',301,'35.47431183,51.67570114',0,8),
('پردیس','prdys',302,'35.74234772,51.82140732',0,8),
('پیشوا','pyshoa',303,'35.30555344,51.72243881',0,8),
('تجریش','tgrysh',304,'35.81037903,51.46475983',0,8),
('تهران','thran',305,'35.70290756,51.34975815',0,8),
('جوادآباد','goadabad',306,'35.21086121,51.67318344',0,8),
('چهاردانگه','chhardangh',307,'35.59637451,51.30456543',0,8),
('حسن آباد','6a80c9b4458df',309,'35.36765671,51.24298859',0,NULL),
('دماوند','dmaond',310,'35.69395447,52.04721832',0,8),
('رباط کریم','rbat-krym',311,'35.48320007,51.07991409',0,8),
('رودهن','rodhn',312,'35.73760986,51.91042328',0,8),
('ری','ry',313,'35.60319138,51.43870926',0,8),
('شاهدشهر','shahdshhr',314,'35.57186127,51.08738327',0,8),
('شریف آباد','shryf-abad',315,'35.42234039,51.78591919',0,8),
('شهریار','shhryar',316,'35.63301468,51.05970383',0,8),
('صالح آباد','6a80c9b44638f',318,'35.50494003,51.18913651',0,NULL),
('صباشهر','sbashhr',319,'35.57875824,51.11426544',0,8),
('صفادشت','sfadsht',320,'35.69135284,50.84069443',0,8),
('فردوسیه','frdosyh',321,'35.60192871,51.06320953',0,8),
('فرون آباد','fron-abad',322,'35.50527191,51.62708282',0,8),
('فشم','fshm',323,'35.9017334,51.51983643',0,8),
('فیروزکوه','fyrozkoh',324,'35.75455856,52.77387238',0,8),
('قدس','kds',325,'35.71248245,51.11289215',0,8),
('قرچک','krchk',326,'35.41579437,51.58667374',0,8),
('کهریزک','khryzk',327,'35.52381516,51.35510254',0,8),
('کیلان','kylan',328,'35.55614853,52.16287231',0,8),
('گلستان','glstan',329,'35.51601028,51.16218948',0,8),
('لواسان','loasan',330,'35.81940079,51.63729095',0,8),
('ملارد','mlard',331,'35.65470123,50.97917557',0,8),
('نسیم شهر','nsym-shhr',332,'35.55868912,51.16949081',0,8),
('نصیرآباد','nsyrabad',333,'35.4901886,51.14104462',0,8),
('وحیدیه','ohydyh',334,'35.60522079,51.02610397',0,8),
('ورامین','oramyn',335,'35.32939529,51.63468552',0,8),
('اردل','ardl',336,'31.99786568,50.66145325',0,9),
('آلونی','alony',337,'31.55220413,51.05701447',0,9),
('باباحیدر','babahydr',338,'32.32894516,50.46887589',0,9),
('بروجن','brogn',339,'31.96679497,51.2894249',0,9),
('بلداجی','bldagy',340,'31.93704224,51.0526123',0,9),
('بن','bn',341,'32.54278183,50.74620819',0,9),
('جونقان','gonkan',342,'32.14295578,50.68659973',0,9),
('چلگرد','chlgrd',343,'32.46727753,50.13004303',0,9),
('سامان','saman',344,'32.45157623,50.91045761',0,9),
('سفیددشت','sfyddsht',345,'32.12977219,51.18287659',0,9),
('سودجان','sodgan',346,'32.52112579,50.40035629',0,9),
('سورشجان','sorshgan',347,'32.31581497,50.67885208',0,9),
('شلمزار','shlmzar',348,'32.04661942,50.81704712',0,9),
('شهرکرد','shhrkrd',349,'32.31618118,50.85820389',0,9),
('طاقانک','takank',350,'32.22312546,50.83694077',0,9),
('فارسان','farsan',351,'32.25729752,50.56567764',0,9),
('فرادنبه','fradnbh',352,'32.00857162,51.21474838',0,9),
('فرخ شهر','frkh-shhr',353,'32.273983,50.97294617',0,9),
('کیان','kyan',354,'32.28331375,50.88917542',0,9),
('گندمان','gndman',355,'31.86305046,51.15338516',0,9),
('گهرو','ghro',356,'32.00152588,50.88628769',0,9),
('لردگان','lrdgan',357,'31.51081848,50.83008957',0,9),
('مال خلیفه','mal-khlyfh',358,'31.28985977,51.26540756',0,9),
('ناغان','naghan',359,'31.93432236,50.73060226',0,9),
('نافچ','nafch',360,'32.42409515,50.78843689',0,9),
('نقنه','nknh',361,'31.93233681,51.32884216',0,9),
('هفشجان','hfshgan',362,'32.22559357,50.79463196',0,9),
('ارسک','arsk',363,'33.70366669,57.37181854',0,10),
('اسدیه','asdyh',364,'32.91592789,60.02449036',0,10),
('اسفدن','asfdn',365,'33.64526749,59.77878571',0,10),
('اسلامیه','aslamyh',366,'34.04231262,58.22000885',0,10),
('آرین شهر','aryn-shhr',367,'33.33110046,59.23299789',0,10),
('آیسک','aysk',368,'33.88665009,58.38159561',0,10),
('بشرویه','bshroyh',369,'33.85281372,57.42244339',0,10),
('بیرجند','byrgnd',370,'32.85693359,59.21954727',0,10),
('حاجی آباد','hagy-abad',371,'33.60467529,59.99753571',0,NULL),
('خضری دشت بیاض','khdry-dsht-byad',372,'34.02294922,58.80654144',0,10),
('خوسف','khosf',373,'32.77917099,58.88586426',0,10),
('زهان','zhan',374,'33.41973877,59.8108902',0,10),
('سرایان','srayan',375,'33.86037445,58.52231979',0,10),
('سربیشه','srbyshh',376,'32.5763588,59.79834747',0,10),
('سه قلعه','sh-klaah',377,'33.66646957,58.39940262',0,10),
('شوسف','shosf',378,'31.8033371,60.00886917',0,10),
('طبس مسینا','tbs-msyna',379,'32.80108261,60.22293854',0,10),
('فردوس','frdos',380,'34.01807785,58.17238617',0,10),
('قائن','kayn',381,'33.72944641,59.18090439',0,10),
('قهستان','khstan',382,'33.14633179,59.71578979',0,10),
('گزیک','gzyk',383,'33.00030136,60.22256088',0,10),
('محمد شهر','mhmd-shhr',384,'32.87498474,59.01773453',0,10),
('مود','mod',385,'32.7053299,59.52415085',0,10),
('نهبندان','nhbndan',386,'31.54078674,60.03780746',0,10),
('نیمبلوک','nymblok',387,'33.90110016,58.92943192',0,10),
('احمدآبادصولت','ahmdabadsolt',388,'35.11553955,60.68938065',0,11),
('انابد','anabd',389,'35.25112152,57.80986023',0,11),
('باجگیران','baggyran',390,'37.62411499,58.41529083',0,11),
('باخرز','bakhrz',391,'34.98329163,60.3187561',0,11),
('بار','bar',392,'36.48887634,58.71915436',0,11),
('بایگ','bayg',393,'35.37513733,59.03970718',0,11),
('بجستان','bgstan',394,'34.51548767,58.18186188',0,11),
('بردسکن','brdskn',395,'35.26028061,57.97204971',0,11),
('بیدخت','bydkht',396,'34.34629059,58.75733566',0,11),
('تایباد','taybad',397,'34.73983765,60.77713776',0,11),
('تربت جام','trbt-gam',398,'35.24164581,60.62161636',0,11),
('تربت حیدریه','trbt-hydryh',399,'35.27845764,59.21302032',0,11),
('جغتای','gghtay',400,'36.63965225,57.07720566',0,11),
('جنگل','gngl',401,'34.70163727,59.22346878',0,11),
('چاپشلو','chapshlo',402,'37.34742355,59.07718277',0,11),
('چکنه','chknh',403,'36.81797028,58.50419617',0,11),
('چناران','chnaran',404,'36.64228058,59.12083817',0,11),
('خرو','khro',405,'36.13648987,59.02706909',0,11),
('خلیل آباد','khlyl-abad',406,'35.24498749,58.28516388',0,11),
('خواف','khoaf',407,'34.56286621,60.14429474',0,11),
('داورزن','daorzn',408,'36.35125732,56.87804031',0,11),
('درگز','drgz',409,'37.44475174,59.10571289',0,11),
('درود','drod',410,'36.13573837,59.11236954',0,11),
('دولت آباد','6a80c9b44c8cf',412,'35.2820816,59.52212143',0,NULL),
('رباط سنگ','rbat-sng',413,'35.54469681,59.19417953',0,11),
('رشتخوار','rshtkhoar',414,'34.97506714,59.62304688',0,11),
('رضویه','rdoyh',415,'36.20550156,59.76985168',0,11),
('روداب','rodab',416,'36.02081299,57.31240463',0,11),
('ریوش','ryosh',417,'35.47652435,58.46169281',0,11),
('سبزوار','sbzoar',418,'36.20921326,57.68231964',0,11),
('سرخس','srkhs',419,'36.54865646,61.14860153',0,11),
('سفیدسنگ','sfydsng',420,'35.66009521,60.09333038',0,11),
('سلامی','slamy',421,'34.74436951,59.97647095',0,11),
('سلطان آباد','sltan-abad',422,'36.4027977,58.03989029',0,11),
('سنگان','sngan',423,'34.39777374,60.25547791',0,11),
('شادمهر','shadmhr',424,'35.17341995,59.03796387',0,11),
('شاندیز','shandyz',425,'36.39521408,59.29819489',0,11),
('ششتمد','shshtmd',426,'35.95957947,57.77022552',0,11),
('شهرآباد','shhrabad',427,'35.14691162,57.93487167',0,11),
('شهرزو','shhrzo',428,'36.74603653,59.92428207',0,11),
('صالح آباد','6a80c9b44de86',430,'35.6879921,61.0904541',0,NULL),
('طرقبه','trkbh',431,'36.3042984,59.37632751',0,11),
('عشق آباد','aashk-abad',432,'36.03941727,58.68320847',0,NULL),
('فرهادگرد','frhadgrd',433,'35.75182724,59.7298851',0,11),
('فریمان','fryman',434,'35.7040329,59.84827805',0,11),
('فیروزه','fyrozh',435,'36.28560638,58.58901978',0,11),
('فیض آباد','fyd-abad',436,'35.01462173,58.7751236',0,11),
('قاسم آباد','kasm-abad',437,'34.35560226,59.86196899',0,11),
('قدمگاه','kdmgah',438,'36.10589218,59.06046677',0,11),
('قلندرآباد','klndrabad',439,'35.59896851,59.95104218',0,11),
('قوچان','kochan',440,'37.1023674,58.51087189',0,11),
('کاخک','kakhk',441,'34.14867401,58.64451218',0,11),
('کاریز','karyz',442,'34.81363678,60.82538223',0,11),
('کاشمر','kashmr',443,'35.2427597,58.45988083',0,11),
('کدکن','kdkn',444,'35.5858345,58.8789711',0,11),
('کلات','klat',445,'36.99456024,59.74988174',0,11),
('کندر','kndr',446,'35.21245956,58.15077972',0,11),
('گلمکان','glmkan',447,'36.48210526,59.15949249',0,11),
('گناباد','gnabad',448,'34.35174942,58.68571091',0,11),
('لطف آباد','ltf-abad',449,'37.51523209,59.33473206',0,11),
('مزدآوند','mzdaond',450,'36.15465164,60.52762985',0,11),
('مشهد','mshhd',451,'36.31043243,59.57567215',0,11),
('مشهدریزه','mshhdryzh',452,'34.7951889,60.50761795',0,11),
('ملک آباد','mlk-abad',453,'35.99659729,59.59358597',0,11),
('نشتیفان','nshtyfan',454,'34.4343605,60.17642212',0,11),
('نصر آباد','nsr-abad',455,'35.41807556,60.31539917',0,NULL),
('نقاب','nkab',456,'36.70854568,57.40815735',0,11),
('نوخندان','nokhndan',457,'37.51934814,58.98891449',0,11),
('نیشابور','nyshabor',458,'36.2079277,58.79402924',0,11),
('نیل شهر','nyl-shhr',459,'35.12285614,60.77313232',0,11),
('همت آباد','hmt-abad',460,'36.2977829,58.4641571',0,11),
('یونسی','yonsy',461,'34.80538177,58.4372139',0,11),
('اسفراین','asfrayn',462,'37.07266617,57.50966263',0,12),
('ایور','ayor',463,'36.96881104,56.26078415',0,12),
('آشخانه','ashkhanh',464,'37.55817795,56.92396164',0,12),
('بجنورد','bgnord',465,'37.44678879,57.32745743',0,12),
('پیش قلعه','pysh-klaah',466,'37.64860153,57.00147629',0,12),
('تیتکانلو','tytkanlo',467,'37.28055573,58.28951263',0,12),
('جاجرم','gagrm',468,'36.9556427,56.35777664',0,12),
('حصارگرمخان','hsargrmkhan',469,'37.51585388,57.48488617',0,12),
('درق','drk',470,'36.97206879,56.21450043',0,12),
('راز','raz',471,'37.93445587,57.10754776',0,12),
('سنخواست','snkhoast',472,'37.09990311,56.85155869',0,12),
('شوقان','shokan',473,'37.34163666,56.88708115',0,12),
('شیروان','shyroan',474,'37.40151596,57.92416763',0,12),
('صفی آباد','sfy-abad',475,'36.69550323,57.92702484',0,NULL),
('فاروج','farog',476,'37.22369385,58.2189064',0,12),
('قاضی','kady',477,'37.49500656,56.74865723',0,12),
('گرمه','grmh',478,'36.97851944,56.30154037',0,12),
('لوجلی','logly',479,'37.60704041,57.8576355',0,12),
('اروندکنار','arondknar',480,'29.97808266,48.51682663',0,13),
('الوان','aloan',481,'31.87410164,48.34111404',0,13),
('امیدیه','amydyh',482,'30.7556076,49.71224976',0,13),
('اندیمشک','andymshk',483,'32.42464447,48.37310028',0,13),
('اهواز','ahoaz',484,'31.24201393,48.67127228',0,13),
('ایذه','aythh',485,'31.83068466,49.86493683',0,13),
('آبادان','abadan',486,'30.35600853,48.28005219',0,13),
('آغاجاری','aghagary',487,'30.69972038,49.82976913',0,13),
('باغ ملک','bagh-mlk',488,'31.51330566,49.8904953',0,13),
('بستان','bstan',489,'31.72163963,47.98114777',0,13),
('بندرامام خمینی','bndramam-khmyny',490,'30.43869972,49.07567215',0,13),
('بندرماهشهر','bndrmahshhr',491,'30.46946907,49.18000793',0,13),
('بهبهان','bhbhan',492,'30.59626389,50.24160767',0,13),
('ترکالکی','trkalky',493,'32.24267578,48.84632111',0,13),
('جایزان','gayzan',494,'30.87495041,49.85443497',0,13),
('جنت مکان','gnt-mkan',495,'32.1843071,48.81614685',0,13),
('چغامیش','chghamysh',496,'32.20948029,48.54555511',0,13),
('چمران','chmran',497,'30.71356392,49.17686844',0,13),
('چوئبده','choybdh',498,'30.20004654,48.55318832',0,13),
('حر','hr',499,'32.14421844,48.39052582',0,13),
('حسینیه','hsynyh',500,'32.66335297,48.24562073',0,13),
('حمزه','hmzh',501,'32.39622498,48.5785408',0,13),
('حمیدیه','hmydyh',502,'31.48162079,48.43239975',0,13),
('خرمشهر','khrmshhr',503,'30.4448185,48.17879105',0,13),
('دارخوین','darkhoyn',504,'30.74493217,48.42924881',0,13),
('دزآب','dzab',505,'32.28790665,48.42823792',0,13),
('دزفول','dzfol',506,'32.37889481,48.41930008',0,13),
('دهدز','dhdz',507,'31.70995522,50.28852844',0,13),
('رامشیر','ramshyr',508,'30.89275551,49.40882874',0,13),
('رامهرمز','ramhrmz',509,'31.25921631,49.60531235',0,13),
('رفیع','rfyaa',510,'31.597435,47.89417267',0,13),
('زهره','zhrh',511,'30.46815491,49.6830101',0,13),
('سالند','salnd',512,'32.49406815,48.83433533',0,13),
('سردشت ','6a80c9b453bbd',514,'30.32780647,50.21788025',0,NULL),
('سماله','smalh',515,'32.19401169,48.85775375',0,13),
('سوسنگرد','sosngrd',516,'31.55861473,48.18958664',0,13),
('شادگان','shadgan',517,'30.64126205,48.66353607',0,13),
('شاوور','shaoor',518,'32.0586853,48.3008728',0,13),
('شرافت','shraft',519,'32.08808136,48.76771927',0,13),
('شوش','shosh',520,'32.20674515,48.25742722',0,13),
('شوشتر','shoshtr',521,'32.05464172,48.8347168',0,13),
('شیبان','shyban',522,'31.38457489,48.78711319',0,13),
('صالح شهر','salh-shhr',523,'32.21367264,48.67218399',0,13),
('صالح مشطط','salh-mshtt',524,'32.31357956,48.14806747',0,13),
('صفی آباد','6a80c9b454a85',526,'32.2478447,48.42150879',0,NULL),
('صیدون','sydon',527,'31.36574364,50.0813942',0,13),
('قلعه تل','klaah-tl',528,'31.63149834,49.89017868',0,13),
('قلعه خواجه','klaah-khoagh',529,'32.20529938,49.44870377',0,13),
('گتوند','gtond',530,'32.24721527,48.81782532',0,13),
('گوریه','goryh',531,'31.85664177,48.75579071',0,13),
('لالی','laly',532,'32.32981873,49.09298325',0,13),
('مسجدسلیمان','msgdslyman',533,'31.96466255,49.28633881',0,13),
('مشراگه','mshragh',534,'31.01070213,49.43793869',0,13),
('مقاومت','mkaomt',535,'30.40689087,48.19532776',0,13),
('ملاثانی','mlathany',536,'31.58534813,48.88701248',0,13),
('میانرود','myanrod',537,'32.22786713,48.42446136',0,13),
('میداود','mydaod',538,'31.37246704,49.81366348',0,13),
('مینوشهر','mynoshhr',539,'30.36065483,48.21039581',0,13),
('ویس','oys',540,'31.48414421,48.8745079',0,13),
('هفتگل','hftgl',541,'31.44567871,49.53313828',0,13),
('هندیجان','hndygan',542,'30.22368622,49.71139908',0,13),
('هویزه','hoyzh',543,'31.46068192,48.07748795',0,13),
('ابهر','abhr',544,'36.13613129,49.22454453',0,14),
('ارمغانخانه','armghankhanh',545,'36.97814941,48.37194061',0,14),
('آب بر','ab-br',546,'36.92785263,48.95616531',0,14),
('چورزق','chorzk',547,'36.99287796,48.77852631',0,14),
('حلب','hlb',548,'36.29621124,48.06386185',0,14),
('خرمدره','khrmdrh',549,'36.2114563,49.19538879',0,14),
('دندی','dndy',550,'36.55109406,47.62024307',0,14),
('زرین آباد','zryn-abad',551,'36.42923355,48.27695084',0,14),
('زرین رود','zryn-rod',552,'35.75621796,48.48109055',0,14),
('زنجان','zngan',553,'36.67955399,48.49299622',0,14),
('سجاس','sgas',554,'36.24058914,48.55308533',0,14),
('سلطانیه','sltanyh',555,'36.4336319,48.79550552',0,14),
('سهرورد','shrord',556,'36.07280731,48.43910217',0,14),
('صائین قلعه','sayyn-klaah',557,'36.30476761,49.07235336',0,14),
('قیدار','kydar',558,'36.10856628,48.58998871',0,14),
('گرماب','grmab',559,'35.84553909,48.20112228',0,14),
('ماه نشان','mah-nshan',560,'36.74358368,47.67064667',0,14),
('هیدج','hydg',561,'36.25403976,49.12958527',0,14),
('امیریه','amyryh',562,'36.02804947,54.14220428',0,15),
('ایوانکی','ayoanky',563,'35.34497452,52.06897736',0,15),
('آرادان','aradan',564,'35.25164795,52.49753952',0,15),
('بسطام','bstam',565,'36.48446274,55.00090027',0,15),
('بیارجمند','byargmnd',566,'36.07866669,55.80743027',0,15),
('دامغان','damghan',567,'36.16519928,54.344841',0,15),
('درجزین','drgzyn',568,'35.64560699,53.33364105',0,15),
('دیباج','dybag',569,'36.43052292,54.22891235',0,14),
('سرخه','srkhh',570,'35.46372604,53.21035767',0,14),
('سمنان','smnan',571,'35.57711411,53.38192749',0,15),
('شاهرود','shahrod',572,'36.41208649,54.9724617',0,14),
('شهمیرزاد','shhmyrzad',573,'35.77023315,53.33358383',0,15),
('کلاته خیج','klath-khyg',574,'36.67056274,55.30048752',0,15),
('گرمسار','grmsar',575,'35.21782303,52.33362579',0,15),
('مجن','mgn',576,'36.48022079,54.64797974',0,15),
('مهدی شهر','mhdy-shhr',577,'35.69964981,53.34587097',0,15),
('میامی','myamy',578,'36.40932465,55.65165329',0,15),
('ادیمی','adymy',579,'31.11745262,61.40764236',0,16),
('اسپکه','aspkh',580,'26.83735847,60.17232513',0,16),
('ایرانشهر','ayranshhr',581,'27.20416451,60.67512894',0,16),
('بزمان','bzman',582,'27.85034561,60.1754837',0,16),
('بمپور','bmpor',583,'27.19374084,60.45621872',0,16),
('بنت','bnt',584,'26.28682327,59.52267075',0,16),
('بنجار','bngar',585,'31.04289436,61.56745148',0,16),
('پیشین','pyshyn',586,'26.07985497,61.74840164',0,16),
('جالق','galk',587,'27.58278656,62.70072556',0,16),
('چاه بهار','chah-bhar',588,'25.29451942,60.64770126',0,NULL),
('خاش','khash',589,'28.20943642,61.20286179',0,16),
('دوست محمد','dost-mhmd',590,'31.14273262,61.79280853',0,16),
('راسک','rask',591,'26.23325157,61.40544128',0,16),
('زابل','zabl',592,'31.00886726,61.49380875',0,16),
('زابلی','zably',593,'27.11458778,61.67259979',0,16),
('زاهدان','zahdan',594,'29.48213577,60.85205078',0,16),
('زرآباد','zrabad',595,'25.5872364,59.39628983',0,16),
('زهک','zhk',596,'30.89316177,61.68292618',0,16),
('سراوان','sraoan',597,'27.36134338,62.33307266',0,16),
('سرباز','srbaz',598,'26.63323593,61.25806046',0,16),
('سوران','soran',599,'27.28602982,61.99488068',0,16),
('سیرکان','syrkan',600,'26.82987213,62.63848114',0,16),
('علی اکبر','aaly-akbr',601,'30.93907928,61.32796478',0,16),
('فنوج','fnog',602,'26.57572746,59.6449852',0,16),
('قصرقند','ksrknd',603,'26.2130394,60.74167633',0,16),
('کنارک','knark',604,'25.35951996,60.39698029',0,16),
('گشت','gsht',605,'27.78860664,61.95108795',0,16),
('گلمورتی','glmorty',606,'27.48122978,59.44732285',0,16),
('محمدان','mhmdan',607,'27.19989777,60.56081772',0,16),
('محمد آباد','mhmd-abad',608,'30.87292671,61.46186447',0,NULL),
('محمدی','mhmdy',609,'27.32683372,62.39016724',0,16),
('میرجاوه','myrgaoh',610,'29.01564407,61.44954681',0,16),
('نصرت آباد','nsrt-abad',611,'29.85798264,59.97365952',0,16),
('نگور','ngor',612,'25.38880539,61.13994217',0,16),
('نوک آباد','nok-abad',613,'28.53910828,60.75888062',0,16),
('نیک شهر','nyk-shhr',614,'26.23455238,60.22686005',0,16),
('هیدوج','hydog',615,'27.00206184,62.11936951',0,16),
('اردکان','ardkan',616,'30.2320652,51.99205017',0,NULL),
('ارسنجان','arsngan',617,'29.90981102,53.30069733',0,17),
('استهبان','asthban',618,'29.12606621,54.04462814',0,17),
('اسیر','asyr',619,'27.72283173,52.66568756',0,17),
('اشکنان','ashknan',620,'27.22553635,53.60817337',0,17),
('افزر','afzr',621,'28.3462944,52.96562576',0,17),
('اقلید','aklyd',622,'30.90192032,52.70526123',0,17),
('امام شهر','amam-shhr',623,'28.44523621,53.15060425',0,17),
('اوز','aoz',624,'27.75788116,54.01237869',0,17),
('اهل','ahl',625,'27.21099472,53.65979385',0,17),
('ایج','ayg',626,'29.02017212,54.24538422',0,17),
('ایزدخواست','ayzdkhoast',627,'31.51700974,52.12493515',0,17),
('آباده','abadh',628,'31.14298248,52.65011597',0,17),
('آباده طشک','abadh-tshk',629,'29.80986214,53.73068619',0,17),
('باب انار','bab-anar',630,'28.96844482,53.20914459',0,17),
('بالاده','baladh',631,'29.28499222,51.9389267',0,17),
('بنارویه','bnaroyh',632,'28.08661079,54.04563141',0,17),
('بوانات','boanat',633,'30.46093559,53.63896561',0,17),
('بهمن','bhmn',634,'31.19485855,52.4853096',0,17),
('بیرم','byrm',635,'27.43091202,53.51512146',0,17),
('بیضا','byda',636,'29.97089386,52.39775848',0,17),
('جنت شهر','gnt-shhr',637,'28.65347481,54.68517685',0,17),
('جویم','goym',638,'28.26154518,53.97995377',0,17),
('جهرم','ghrm',639,'28.49491882,53.5668869',0,17),
('حاجی آباد','6a80c9b45c4fe',641,'28.35749626,54.42031479',0,NULL),
('حسامی','hsamy',642,'29.96754265,53.87240601',0,17),
('حسن آباد','6a80c9b45c912',644,'30.51979637,52.45603943',0,NULL),
('خانه زنیان','khanh-znyan',645,'29.67118645,52.14970398',0,17),
('خاوران','khaoran',646,'28.93893814,53.31309509',0,17),
('خرامه','khramh',647,'29.49304962,53.31003189',0,17),
('خشت','khsht',648,'29.55426025,51.33544159',0,17),
('خنج','khng',649,'27.89233208,53.42961502',0,17),
('خور','6a80c9b45d0f1',651,'27.64462852,54.34395218',0,NULL),
('خومه زار','khomh-zar',652,'30.00632477,51.57812119',0,17),
('داراب','darab',653,'28.75426102,54.54712296',0,17),
('داریان','daryan',654,'29.56033134,52.92008972',0,17),
('دبیران','dbyran',655,'28.39616203,54.18682861',0,17),
('دژکرد','dzhkrd',656,'30.71361351,51.95794296',0,17),
('دوبرجی','dobrgy',657,'28.30734062,55.19250488',0,17),
('دوزه','dozh',658,'28.70108604,52.95849228',0,17),
('دهرم','dhrm',659,'28.49329376,52.30422211',0,17),
('رامجرد','ramgrd',660,'30.0748806,52.59263611',0,17),
('رونیز','ronyz',661,'29.19205666,53.76940155',0,17),
('زاهدشهر','zahdshhr',662,'28.74662971,53.80464935',0,17),
('زرقان','zrkan',663,'29.77383232,52.72177887',0,17),
('سده','sdh',664,'30.71057892,52.17611694',0,17),
('سروستان','srostan',665,'29.26302719,53.22387314',0,17),
('سعادت شهر','saaadt-shhr',666,'30.07427406,53.13613129',0,17),
('سورمق','sormk',667,'31.03448868,52.83955765',0,17),
('سیدان','sydan',668,'30.0044632,53.00567627',0,17),
('ششده','shshdh',669,'28.94964218,53.99575806',0,17),
('شهر جدید صدرا','shhr-gdyd-sdra',670,'29.80101395,52.50849533',0,17),
('شهرپیر','shhrpyr',671,'28.3116951,54.33503342',0,17),
('شیراز','shyraz',672,'29.55689049,52.5291214',0,17),
('صغاد','sghad',673,'31.19107056,52.51543427',0,17),
('صفاشهر','sfashhr',674,'30.61366653,53.19872284',0,17),
('علامرودشت','aalamrodsht',675,'27.62446213,53.00065994',0,17),
('عمادده','aamaddh',676,'27.44464493,53.86183548',0,NULL),
('فدامی','fdamy',677,'28.21680832,55.13514328',0,17),
('فراشبند','frashbnd',678,'28.85889053,52.09375',0,17),
('فسا','fsa',679,'28.91972542,53.6376915',0,17),
('فیروزآباد','fyrozabad',680,'28.84885597,52.56980133',0,17),
('قادرآباد','kadrabad',681,'30.28066635,53.25508881',0,17),
('قائمیه','kaymyh',682,'29.84431648,51.59110641',0,17),
('قطب آباد','ktb-abad',683,'28.64067459,53.63947296',0,17),
('قطرویه','ktroyh',684,'29.14603615,54.70355225',0,17),
('قیر','kyr',685,'28.474617,53.04390335',0,17),
('کارزین','karzyn',686,'28.4087162,53.10852432',0,17),
('کازرون','kazron',687,'29.60374641,51.65179825',0,17),
('کامفیروز','kamfyroz',688,'30.32198334,52.19429398',0,17),
('کره ای','krh-ay',689,'30.02972603,53.71575546',0,17),
('کنارتخته','knartkhth',690,'29.53391266,51.39491653',0,17),
('کوار','koar',691,'29.19608498,52.68671799',0,17),
('کوهنجان','kohngan',692,'29.2311306,52.95619202',0,17),
('گراش','grash',693,'27.66714287,54.14503479',0,17),
('گله دار','glh-dar',694,'27.64880753,52.66020584',0,17),
('لار','lar',695,'27.6426487,54.32035828',0,17),
('لامرد','lamrd',696,'27.3299675,53.18791962',0,17),
('لپوئی','lpoyy',697,'29.79907227,52.65207291',0,17),
('لطیفی','ltyfy',698,'27.68995857,54.38670349',0,17),
('مبارک آباد','mbark-abad',699,'28.36018181,53.32870102',0,17),
('مرودشت','mrodsht',700,'29.85951042,52.81027222',0,17),
('مشکان','mshkan',701,'29.47281647,54.34591293',0,17),
('مصیری','msyry',702,'30.24431038,51.52890396',0,17),
('مهر','mhr',703,'27.55045891,52.8838501',0,17),
('میمند','mymnd',704,'28.86828804,52.75091553',0,17),
('نوبندگان','nobndgan',705,'28.85382271,53.8259201',0,17),
('نوجین','nogyn',706,'29.12537384,52.01348877',0,17),
('نودان','nodan',707,'29.80166054,51.69422913',0,17),
('نورآباد','norabad',708,'30.11481667,51.52225113',0,17),
('نی ریز','ny-ryz',709,'29.19792175,54.32265472',0,17),
('وراوی','oraoy',710,'27.46503258,53.05218506',0,17),
('هماشهر','hmashhr',711,'30.1154232,52.087677',0,NULL),
('ارداق','ardak',712,'36.05335617,49.82441711',0,18),
('اسفرورین','asfroryn',713,'35.93508148,49.7502861',0,18),
('اقبالیه','akbalyh',714,'36.23208618,49.92666245',0,18),
('الوند','alond',715,'36.17034149,50.0741539',0,18),
('آبگرم','abgrm',716,'35.75740051,49.2872963',0,18),
('آبیک','abyk',717,'36.03989029,50.52969742',0,18),
('آوج','aog',718,'35.57978058,49.2218399',0,18),
('بوئین زهرا','boyyn-zhra',719,'35.75715256,50.06196976',0,18),
('بیدستان','bydstan',720,'36.23126602,50.12140274',0,18),
('تاکستان','takstan',721,'36.07141876,49.69615936',0,18),
('خاکعلی','khakaaly',722,'36.12889099,50.17577744',0,18),
('خرمدشت','khrmdsht',723,'35.9298439,49.51174545',0,18),
('دانسفهان','dansfhan',724,'35.81162643,49.74360275',0,18),
('رازمیان','razmyan',725,'36.53649139,50.21233749',0,18),
('سگزآباد','sgzabad',726,'35.76412964,49.9394722',0,18),
('سیردان','syrdan',727,'36.65159225,49.18821335',0,18),
('شال','shal',728,'35.89759827,49.76836777',0,18),
('شریفیه','shryfyh',729,'36.2034111,50.1513443',0,18),
('ضیاءآباد','dyaaaabad',730,'35.99550629,49.44933701',0,18),
('قزوین','kzoyn',731,'36.28174591,50.00196838',0,18),
('کوهین','kohyn',732,'36.37286758,49.65810776',0,18),
('محمدیه','mhmdyh',733,'36.2240181,50.18258667',0,18),
('محمودآبادنمونه','mhmodabadnmonh',734,'36.29042053,49.9026413',0,18),
('معلم کلایه','maalm-klayh',735,'36.44727707,50.47819519',0,18),
('نرجه','nrgh',736,'35.99202347,49.62033081',0,18),
('جعفریه','gaafryh',737,'34.77463913,50.51660538',0,19),
('دستجرد','6a80c9b462d8b',739,'34.55284882,50.24821854',0,NULL),
('سلفچگان','slfchgan',740,'34.47826385,50.45762634',0,19),
('قم','km',741,'34.59394836,50.87429047',0,19),
('قنوات','knoat',742,'34.61101151,51.02547073',0,19),
('کهک','khk',743,'34.39292526,50.86410904',0,19),
('آرمرده','armrdh',744,'35.92939377,45.79673004',0,20),
('بابارشانی','babarshany',745,'35.67422485,47.79747391',0,20),
('بانه','banh',746,'35.99573135,45.88861465',0,20),
('بلبان آباد','blban-abad',747,'35.13714218,47.32099152',0,20),
('بوئین سفلی','boyyn-sfly',748,'35.9389801,45.93625259',0,20),
('بیجار','bygar',749,'35.88286209,47.61825943',0,20),
('چناره','chnarh',750,'35.63011932,46.3091011',0,20),
('دزج','dzg',751,'35.06471634,47.96392441',0,20),
('دلبران','dlbran',752,'35.23840332,47.98857117',0,20),
('دهگلان','dhglan',753,'35.27833557,47.41890335',0,20),
('دیواندره','dyoandrh',754,'35.91249084,47.02490616',0,20),
('زرینه','zrynh',755,'36.06072617,46.91876602',0,20),
('سروآباد','sroabad',756,'35.3117981,46.36698914',0,20),
('سریش آباد','srysh-abad',757,'35.24881363,47.77849197',0,20),
('سقز','skz',758,'36.24411774,46.27292252',0,20),
('سنندج','snndg',759,'35.24031448,47.00640869',0,20),
('شویشه','shoyshh',760,'35.3529129,46.67845535',0,20),
('صاحب','sahb',761,'36.20309448,46.46185684',0,20),
('قروه','kroh',762,'35.16360092,47.81004333',0,20),
('کامیاران','kamyaran',763,'34.79716873,46.93946457',0,20),
('کانی دینار','kany-dynar',764,'35.46753311,46.20333862',0,20),
('کانی سور','kany-sor',765,'36.05905914,45.74882126',0,20),
('مریوان','mryoan',766,'35.51787186,46.18096924',0,20),
('موچش','mochsh',767,'35.05914307,47.15448761',0,20),
('یاسوکند','yasoknd',768,'36.28339386,47.74681473',0,20),
('اختیارآباد','akhtyarabad',769,'30.31972313,56.91827774',0,21),
('ارزوئیه','arzoyyh',770,'28.45792961,56.36352539',0,21),
('امین شهر','amyn-shhr',771,'30.8438282,55.33936691',0,21),
('انار','anar',772,'30.87254906,55.27162933',0,21),
('اندوهجرد','andohgrd',773,'30.23103142,57.75406265',0,21),
('باغین','baghyn',774,'30.18938255,56.81322479',0,21),
('بافت','baft',775,'29.23217583,56.59699249',0,21),
('بردسیر','brdsyr',776,'29.92410088,56.57876968',0,21),
('بروات','broat',777,'29.04700661,58.40858841',0,21),
('بزنجان','bzngan',778,'29.25483513,56.69428253',0,21),
('بم','bm',779,'29.06779861,58.34861755',0,21),
('بهرمان','bhrman',780,'30.90431786,55.72738647',0,21),
('پاریز','paryz',781,'29.87262154,55.75054169',0,21),
('جبالبارز','gbalbarz',782,'28.90602112,57.88274765',0,21),
('جوپار','gopar',783,'30.05652428,57.11240387',0,21),
('جوزم','gozm',784,'30.51511955,55.03173447',0,21),
('جیرفت','gyrft',785,'28.68039322,57.74197388',0,21),
('چترود','chtrod',786,'30.60101891,56.90916824',0,21),
('خاتون آباد','khaton-abad',787,'29.9971447,55.41994476',0,21),
('خانوک','khanok',788,'30.71772003,56.77554321',0,21),
('خورسند','khorsnd',789,'30.15340042,55.08758163',0,21),
('درب بهشت','drb-bhsht',790,'29.23355484,57.33667374',0,21),
('دوساری','dosary',791,'28.42318916,57.9446907',0,21),
('دهج','dhg',792,'30.68716621,54.87817764',0,21),
('رابر','rabr',793,'29.28990936,56.91295624',0,21),
('راور','raor',794,'31.24226189,56.79842377',0,21),
('راین','rayn',795,'29.59888077,57.43511581',0,21),
('رفسنجان','rfsngan',796,'30.37527657,55.98764801',0,21),
('رودبار','rodbar',797,'28.0208168,57.99457932',0,NULL),
('ریحان شهر','ryhan-shhr',798,'30.75133705,56.73608017',0,21),
('زرند','zrnd',799,'30.81172752,56.55187225',0,21),
('زنگی آباد','zngy-abad',800,'30.41259766,56.91473389',0,21),
('زیدآباد','zydabad',801,'29.59856987,55.53490829',0,21),
('سرچشمه','srchshmh',802,'29.99733734,55.79472351',0,21),
('سیرجان','syrgan',803,'29.43761635,55.67490768',0,21),
('شهداد','shhdad',804,'30.41668129,57.70170975',0,21),
('شهربابک','shhrbabk',805,'30.11832619,55.12078857',0,21),
('صفائیه','sfayyh',806,'30.82782364,55.81137848',0,21),
('عنبرآباد','aanbrabad',807,'28.47891808,57.84252548',0,21),
('فاریاب','faryab',808,'28.09708405,57.22827911',0,21),
('فهرج','fhrg',809,'28.94784355,58.88511276',0,21),
('قلعه گنج','klaah-gng',810,'27.51635361,57.8829689',0,21),
('کاظم آباد','kathm-abad',811,'30.56055641,56.84365845',0,21),
('کرمان','krman',812,'30.28140259,57.06418228',0,21),
('کشکوئیه','kshkoyyh',813,'30.5305233,55.64461899',0,21),
('کوهبنان','kohbnan',814,'31.41319847,56.27933502',0,21),
('کهنوج','khnog',815,'27.92245483,57.69707489',0,21),
('کیانشهر','kyanshhr',816,'31.15600395,56.38111115',0,21),
('گلباف','glbaf',817,'29.88442039,57.73108673',0,21),
('گلزار','glzar',818,'29.7112484,57.04011154',0,21),
('لاله زار','lalh-zar',819,'29.52295113,56.81635284',0,21),
('ماهان','mahan',820,'30.05790901,57.28974533',0,21),
('محمد آباد','6a80c9b469cea',822,'28.64166832,59.0174675',0,NULL),
('محی آباد','mhy-abad',823,'30.07167435,57.23011017',0,21),
('مردهک','mrdhk',824,'28.34990883,58.15991974',0,21),
('منوجان','mnogan',825,'27.40366745,57.49675751',0,21),
('نجف شهر','ngf-shhr',826,'29.39123344,55.72056961',0,21),
('نرماشیر','nrmashyr',827,'28.95152855,58.69940567',0,21),
('نظام شهر','ntham-shhr',828,'28.91307068,58.55143356',0,21),
('نگار','ngar',829,'29.85721779,56.80291748',0,21),
('نودژ','nodzh',830,'27.52715683,57.44942474',0,21),
('هجدک','hgdk',831,'30.75760651,56.99620438',0,21),
('هماشهر','6a80c9b46acd6',833,'29.6626358,55.80966568',0,NULL),
('یزدان شهر','yzdan-shhr',834,'30.8664341,56.37589264',0,21),
('ازگله','azglh',835,'34.83340073,45.84191895',0,22),
('اسلام آبادغرب','aslam-abadghrb',836,'34.10961533,46.52056885',0,22),
('باینگان','bayngan',837,'34.98140717,46.27041245',0,22),
('بیستون','byston',838,'34.39458466,47.44768524',0,22),
('پاوه','paoh',839,'35.02669144,46.36696625',0,22),
('تازه آباد','tazh-abad',840,'34.73862076,46.15161514',0,22),
('جوانرود','goanrod',841,'34.80616379,46.49219131',0,22),
('حمیل','hmyl',842,'33.93801117,46.7728653',0,22),
('رباط','rbat',843,'34.26859283,46.80641174',0,22),
('روانسر','roansr',844,'34.71617889,46.65607071',0,22),
('سرپل ذهاب','srpl-thhab',845,'34.44868088,45.86302567',0,22),
('سرمست','srmst',846,'34.02695465,46.33175278',0,22),
('سطر','str',847,'34.81338882,47.46087646',0,22),
('سنقر','snkr',848,'34.76270676,47.59963226',0,22),
('سومار','somar',849,'33.86553574,45.64097214',0,22),
('شاهو','shaho',850,'34.93078995,46.46110916',0,22),
('صحنه','shnh',851,'34.47551727,47.68521881',0,22),
('قصرشیرین','ksrshyryn',852,'34.50753021,45.58929062',0,22),
('کرمانشاه','krmanshah',853,'34.31409454,47.09714127',0,22),
('کرندغرب','krndghrb',854,'34.2787056,46.23203659',0,22),
('کنگاور','kngaor',855,'34.50166702,47.96202087',0,22),
('کوزران','kozran',856,'34.49576187,46.60207367',0,22),
('گهواره','ghoarh',857,'34.34408188,46.41585922',0,22),
('گیلانغرب','gylanghrb',858,'34.14031982,45.92476654',0,22),
('میان راهان','myan-rahan',859,'34.58388138,47.44466782',0,22),
('نودشه','nodshh',860,'35.18050385,46.25340652',0,22),
('نوسود','nosod',861,'35.15751266,46.20653915',0,22),
('هرسین','hrsyn',862,'34.27000427,47.58037567',0,22),
('هلشی','hlshy',863,'34.1101532,47.09043121',0,22),
('باشت','basht',864,'30.3621273,51.15632629',0,23),
('پاتاوه','pataoh',865,'30.95257187,51.27075195',0,23),
('چرام','chram',866,'30.75547218,50.74684143',0,23),
('چیتاب','chytab',867,'30.79491806,51.32473755',0,23),
('دوگنبدان','dognbdan',868,'30.36346245,50.78301239',0,23),
('دهدشت','dhdsht',869,'30.79521179,50.56335068',0,23),
('دیشموک','dyshmok',870,'31.29852295,50.40176773',0,23),
('سوق','sok',871,'30.85565186,50.45983887',0,23),
('سی سخت','sy-skht',872,'30.85756493,51.45872879',0,23),
('قلعه رئیسی','klaah-ryysy',873,'31.19034767,50.44401169',0,23),
('گراب سفلی','grab-sfly',874,'30.94458199,50.89936829',0,23),
('لنده','lndh',875,'30.98266792,50.41968918',0,23),
('لیکک','lykk',876,'30.89718437,50.09283447',0,23),
('مادوان','madoan',877,'30.71214867,51.55456543',0,23),
('مارگون','margon',878,'30.99334145,51.07814026',0,23),
('یاسوج','yasog',879,'30.65676308,51.58242416',0,23),
('انبارآلوم','anbaralom',880,'37.13272476,54.61863327',0,24),
('اینچه برون','aynchh-bron',881,'37.45383453,54.71900177',0,24),
('آزادشهر','azadshhr',882,'37.08663177,55.16947937',0,24),
('آق قلا','ak-kla',883,'37.00954056,54.45674515',0,24),
('بندرگز','bndrgz',884,'36.75405884,53.95071411',0,24),
('ترکمن','trkmn',885,'36.90301132,54.07501984',0,24),
('جلین','glyn',886,'36.85464478,54.53674316',0,24),
('خان ببین','khan-bbyn',887,'37.01268005,54.98781586',0,24),
('دلند','dlnd',888,'37.0352478,55.04225922',0,24),
('رامیان','ramyan',889,'37.01845169,55.1420784',0,24),
('سرخنکلاته','srkhnklath',890,'36.88298035,54.56939316',0,24),
('سیمین شهر','symyn-shhr',891,'37.01129913,54.23209',0,24),
('علی آباد','aaly-abad',892,'36.91240311,54.85770035',0,24),
('فاضل آباد','fadl-abad',893,'36.89946747,54.75127029',0,24),
('کردکوی','krdkoy',894,'36.79452515,54.10991669',0,24),
('کلاله','klalh',895,'37.38112259,55.4916153',0,24),
('گالیکش','galyksh',896,'37.27040482,55.43107224',0,24),
('گرگان','grgan',897,'36.84519958,54.42879868',0,24),
('گمیش تپه','gmysh-tph',898,'37.07165909,54.07542038',0,24),
('گنبد کاووس','gnbd-kaoos',899,'37.24781418,55.17573929',0,24),
('مراوه تپه','mraoh-tph',900,'37.90470886,55.96172714',0,24),
('مینودشت','mynodsht',901,'37.22966003,55.37508774',0,24),
('نگین شهر','ngyn-shhr',902,'37.13905716,55.16414642',0,24),
('نوده خاندوز','nodh-khandoz',903,'37.07626724,55.26222229',0,24),
('نوکنده','nokndh',904,'36.73976517,53.91312027',0,24),
('احمدسرگوراب','ahmdsrgorab',905,'37.13359833,49.36792755',0,25),
('اسالم','asalm',906,'37.73570251,48.94587326',0,25),
('اطاقور','atakor',907,'37.11016846,50.11386871',0,25),
('املش','amlsh',908,'37.08721161,50.19102859',0,25),
('آستارا','astara',909,'38.38718033,48.86924744',0,25),
('آستانه اشرفیه','astanh-ashrfyh',910,'37.26359177,49.94490814',0,25),
('بازارجمعه','bazargmaah',911,'37.40681839,49.11826706',0,25),
('بره سر','brh-sr',912,'36.77672577,49.75241089',0,25),
('بندرانزلی','bndranzly',913,'37.46670532,49.46269989',0,25),
('پره سر','prh-sr',914,'37.6034317,49.06938171',0,25),
('توتکابن','totkabn',915,'36.89390945,49.5256691',0,25),
('جیرنده','gyrndh',916,'36.70132828,49.79056168',0,25),
('چابکسر','chabksr',917,'36.97463989,50.55472183',0,25),
('چاف وچمخاله','chaf-ochmkhalh',918,'37.216465,50.22565842',0,25),
('چوبر','chobr',919,'37.08962631,49.42182541',0,25),
('حویق','hoyk',920,'38.15422058,48.89034653',0,25),
('خشکبیجار','khshkbygar',921,'37.37414551,49.75869751',0,25),
('خمام','khmam',922,'37.38215256,49.65184402',0,25),
('دیلمان','dylman',923,'36.88354111,49.90714264',0,25),
('رانکوه','rankoh',924,'37.04977417,50.23648453',0,25),
('رحیم آباد','rhym-abad',925,'37.03316498,50.33705139',0,25),
('رستم آباد','rstm-abad',926,'36.88407135,49.49157333',0,25),
('رشت','rsht',927,'37.28414536,49.59040833',0,25),
('رضوانشهر','6a80c9b472c37',929,'37.55055618,49.13970184',0,NULL),
('رودبار','6a80c9b472e84',931,'36.8066597,49.41897583',0,NULL),
('رودبنه','rodbnh',932,'37.2565918,50.00820541',0,25),
('رودسر','rodsr',933,'37.13264847,50.30025482',0,25),
('سنگر','sngr',934,'37.179142,49.69771576',0,25),
('سیاهکل','syahkl',935,'37.15109253,49.87237167',0,25),
('شفت','shft',936,'37.16381454,49.40309143',0,25),
('شلمان','shlman',937,'37.15990067,50.21665192',0,25),
('صومعه سرا','somaah-sra',938,'37.30283356,49.32012177',0,25),
('فومن','fomn',939,'37.22570038,49.31100082',0,25),
('کلاچای','klachay',940,'37.07468033,50.39940262',0,25),
('کوچصفهان','kochsfhan',941,'37.27716446,49.76813889',0,25),
('کومله','komlh',942,'37.15062714,50.17618179',0,25),
('کیاشهر','kyashhr',943,'37.42233658,49.93053436',0,25),
('گوراب زرمیخ','gorab-zrmykh',944,'37.30015945,49.21863174',0,25),
('لاهیجان','lahygan',945,'37.20239258,50.01081848',0,25),
('لشت نشاء','lsht-nshaaa',946,'37.36238861,49.86184311',0,25),
('لنگرود','lngrod',947,'37.1956749,50.14742661',0,25),
('لوشان','loshan',948,'36.6312561,49.51477051',0,25),
('لولمان','lolman',949,'37.25234985,49.82508469',0,25),
('لوندویل','londoyl',950,'38.30926895,48.86349106',0,25),
('لیسار','lysar',951,'37.93748856,48.91623688',0,25),
('ماسال','masal',952,'37.3655014,49.13176727',0,25),
('ماسوله','masolh',953,'37.15603638,48.98937988',0,25),
('مرجقل','mrgkl',954,'37.28359985,49.37948608',0,25),
('منجیل','mngyl',955,'36.74129868,49.41854095',0,25),
('واجارگاه','oagargah',956,'37.04175186,50.41373825',0,25),
('هشتپر','hshtpr',957,'37.79555893,48.9043808',0,25),
('ازنا','azna',958,'33.4573288,49.45421219',0,26),
('اشترینان','ashtrynan',959,'34.01740646,48.64218521',0,26),
('الشتر','alshtr',960,'33.86140823,48.25976563',0,26),
('الیگودرز','alygodrz',961,'33.40154648,49.69316864',0,26),
('بروجرد','brogrd',962,'33.89829254,48.75468063',0,26),
('پلدختر','pldkhtr',963,'33.1529274,47.71431732',0,26),
('چالانچولان','chalancholan',964,'33.66461563,48.90665817',0,26),
('چغلوندی','chghlondy',965,'33.64917374,48.55954361',0,26),
('چقابل','chkabl',966,'33.28184891,47.50801849',0,26),
('خرم آباد','khrm-abad',967,'33.45696259,48.34891129',0,NULL),
('درب گنبد','drb-gnbd',968,'33.69076157,47.14829636',0,26),
('دورود','dorod',969,'33.49420166,49.05680847',0,26),
('زاغه','zaghh',970,'33.49572754,48.70754623',0,26),
('سپیددشت','spyddsht',971,'33.21977615,48.88391113',0,26),
('سراب دوره','srab-dorh',972,'33.56311035,48.02005386',0,26),
('شول آباد','shol-abad',973,'33.18558884,49.19091034',0,26),
('فیروز آباد','fyroz-abad',974,'33.89903259,48.10310745',0,26),
('کونانی','konany',975,'33.40246964,47.32543945',0,26),
('کوهدشت','kohdsht',976,'33.53415298,47.60846329',0,26),
('گراب','grab',977,'33.47413635,47.23699951',0,26),
('معمولان','maamolan',978,'33.37940979,47.96188354',0,26),
('مؤمن آباد','momn-abad',979,'33.58478546,49.51848221',0,26),
('نور آباد','nor-abad',980,'34.07039642,47.97319412',0,26),
('ویسیان','oysyan',981,'33.48619843,48.03033829',0,26),
('هفت چشمه','hft-chshmh',982,'34.20405579,47.75966263',0,26),
('امیرکلا','amyrkla',983,'36.59878159,52.6627388',0,27),
('ایزدشهر','ayzdshhr',984,'36.60129166,52.13937759',0,27),
('آلاشت','alasht',985,'36.06636047,52.83791351',0,27),
('آمل','aml',986,'36.47745514,52.35583496',0,27),
('بابل','babl',987,'36.52119446,52.67593002',0,27),
('بابلسر','bablsr',988,'36.69893646,52.64933777',0,27),
('بلده','bldh',989,'36.20122147,51.80610275',0,27),
('بهشهر','bhshhr',990,'36.69554138,53.53464127',0,27),
('بهنمیر','bhnmyr',991,'36.67020416,52.7622757',0,27),
('پل سفید','pl-sfyd',992,'36.11366653,53.0577507',0,27),
('پول','pol',993,'36.39558029,51.58979416',0,27),
('تنکابن','tnkabn',994,'36.81513977,50.87436295',0,27),
('جویبار','goybar',995,'36.64100647,52.89982605',0,27),
('چالوس','chalos',996,'36.65398788,51.42446899',0,27),
('چمستان','chmstan',997,'36.48239899,52.1211319',0,27),
('خرم آباد','6a80c9b4777dd',999,'36.7863121,50.86737442',0,NULL),
('خلیل شهر','khlyl-shhr',1000,'36.70176315,53.63957214',0,27),
('خوش رودپی','khosh-rodpy',1001,'36.37145996,52.5656929',0,27),
('دابودشت','dabodsht',1002,'36.4806633,52.45203781',0,27),
('رامسر','ramsr',1003,'36.91598892,50.66233444',0,27),
('رستمکلا','rstmkla',1004,'36.67808151,53.42604446',0,27),
('رویان','royan',1005,'36.57036591,51.96886063',0,27),
('رینه','rynh',1006,'35.88198853,52.16975021',0,27),
('زرگر محله','zrgr-mhlh',1007,'36.51618576,52.5744133',0,27),
('زیرآب','zyrab',1008,'36.17964172,52.97468567',0,27),
('ساری','sary',1009,'36.56688309,53.06001663',0,27),
('سرخرود','srkhrod',1010,'36.67657471,52.45679092',0,27),
('سلمان شهر','slman-shhr',1011,'36.6990242,51.19995499',0,27),
('سورک','sork',1012,'36.59392166,53.21167374',0,27),
('شیرگاه','shyrgah',1013,'36.28995132,52.88095093',0,27),
('شیرود','shyrod',1014,'36.84794998,50.79053116',0,27),
('عباس آباد','aabas-abad',1015,'36.72123337,51.11597061',0,27),
('فریدونکنار','frydonknar',1016,'36.68280411,52.51668549',0,27),
('فریم','frym',1017,'36.17418671,53.266922',0,27),
('قائم شهر','kaym-shhr',1018,'36.46435165,52.86508179',0,27),
('کتالم وسادات شهر','ktalm-osadat-shhr',1019,'36.8780632,50.71697235',0,27),
('کلارآباد','klarabad',1020,'36.69142914,51.26262665',0,27),
('کلاردشت','klardsht',1021,'36.49369431,51.14495468',0,27),
('کله بست','klh-bst',1022,'36.63523483,52.62673569',0,27),
('کوهی خیل','kohy-khyl',1023,'36.68581009,52.90699005',0,27),
('کیاسر','kyasr',1024,'36.23791504,53.53940582',0,27),
('کیاکلا','kyakla',1025,'36.58187485,52.81481934',0,27),
('گتاب','gtab',1026,'36.41659546,52.65651321',0,27),
('گزنک','gznk',1027,'35.90294266,52.21924973',0,27),
('گلوگاه','glogah',1028,'36.7251358,53.81105042',0,27),
('محمود آباد','mhmod-abad',1029,'36.63143921,52.25236893',0,27),
('مرزن آباد','mrzn-abad',1030,'36.44631577,51.29559326',0,27),
('مرزیکلا','mrzykla',1031,'36.364048,52.73585129',0,27),
('نشتارود','nshtarod',1032,'36.74822998,51.03511047',0,27),
('نکا','nka',1033,'36.65187454,53.29364777',0,27),
('نور','nor',1034,'36.57307434,52.01588058',0,27),
('نوشهر','noshhr',1035,'36.64708328,51.4998436',0,27),
('اراک','arak',1036,'34.09344864,49.7220993',0,28),
('آستانه','astanh',1037,'33.88845825,49.35202026',0,28),
('آشتیان','ashtyan',1038,'34.52359009,50.00579453',0,28),
('پرندک','prndk',1039,'35.35950851,50.68057632',0,28),
('تفرش','tfrsh',1040,'34.68502045,50.02262878',0,28),
('توره','torh',1041,'34.0461235,49.28879929',0,28),
('جاورسیان','gaorsyan',1042,'34.25661087,49.32698822',0,28),
('خشکرود','khshkrod',1043,'35.39956665,50.33560562',0,28),
('خمین','khmyn',1044,'33.64107513,50.08030701',0,28),
('خنداب','khndab',1045,'34.38344955,49.18894196',0,28),
('داودآباد','daodabad',1046,'34.29349136,49.85509872',0,28),
('دلیجان','dlygan',1047,'33.99035645,50.68165588',0,28),
('رازقان','razkan',1048,'35.33108902,49.95592499',0,28),
('زاویه','zaoyh',1049,'35.37210464,50.57035446',0,28),
('ساروق','sarok',1050,'34.40793228,49.50768661',0,28),
('ساوه','saoh',1051,'35.0253334,50.36492157',0,28),
('سنجان','6a80c9b47ad72',1053,'34.05099869,49.62426376',0,NULL),
('شازند','shaznd',1054,'33.93370056,49.41087723',0,28),
('شهرجدیدمهاجران','shhrgdydmhagran',1055,'34.05187988,49.4342804',0,28),
('غرق آباد','ghrk-abad',1056,'35.10105896,49.83054352',0,28),
('فرمهین','frmhyn',1057,'34.4960289,49.68437195',0,28),
('قورچی باشی','korchy-bashy',1058,'33.67477798,49.87743378',0,28),
('کرهرود','krhrod',1059,'34.06370163,49.65003586',0,28),
('کمیجان','kmygan',1060,'34.71912384,49.32233429',0,28),
('مأمونیه','mamonyh',1061,'35.31093979,50.4972496',0,28),
('محلات','mhlat',1062,'33.90838242,50.45414352',0,28),
('میلاجرد','mylagrd',1063,'34.62127304,49.20958328',0,28),
('نراق','nrak',1064,'34.01171112,50.83797073',0,28),
('نوبران','nobran',1065,'35.12994385,49.70922852',0,28),
('نیمور','nymor',1066,'33.88691711,50.57363129',0,28),
('هندودر','hndodr',1067,'33.77946091,49.23086548',0,28),
('ابوموسی','abomosy',1068,'25.88346291,55.02985382',0,29),
('بستک','bstk',1069,'27.19461441,54.36679459',0,29),
('بندرجاسک','bndrgask',1070,'25.65699577,57.80063248',0,29),
('بندرچارک','bndrchark',1071,'26.73349762,54.27341461',0,29),
('بندرعباس','bndraabas',1072,'27.19265175,56.29146576',0,29),
('بندرلنگه','bndrlngh',1073,'26.54753304,54.88892365',0,29),
('بیکاه','bykah',1074,'27.3489151,57.1773262',0,29),
('پارسیان','parsyan',1075,'27.20393944,53.04272461',0,29),
('تخت','tkht',1076,'27.50037193,56.63467789',0,29),
('جناح','gnah',1077,'27.01815414,54.28599548',0,29),
('حاجی آباد','6a80c9b47c574',1079,'28.30921173,55.90161896',0,NULL),
('خمیر','khmyr',1080,'26.95120621,55.58790207',0,29),
('درگهان','drghan',1081,'26.96417618,56.06622314',0,29),
('دهبارز','dhbarz',1082,'27.44199562,57.19750214',0,29),
('رویدر','roydr',1083,'27.46556854,55.41753769',0,29),
('زیارتعلی','zyartaaly',1084,'27.73999596,57.22634125',0,4),
('سردشت بشاگرد','srdsht-bshagrd',1085,'26.45518494,57.90121841',0,29),
('سرگز','srgz',1086,'27.9431839,56.65697861',0,29),
('سندرک','sndrk',1087,'26.83678436,57.42654037',0,29),
('سوزا','soza',1088,'26.7803154,56.06500244',0,29),
('سیریک','syryk',1089,'26.52111053,57.10928726',0,29),
('فارغان','farghan',1090,'28.00914574,56.25219727',0,29),
('فین','fyn',1091,'27.6335907,55.88210678',0,29),
('قشم','kshm',1092,'26.94894218,56.27288055',0,29),
('قلعه قاضی','klaah-kady',1093,'27.44466782,56.54461288',0,29),
('کنگ','kng',1094,'26.59617996,54.93657303',0,29),
('کوشکنار','koshknar',1095,'27.2517395,52.86735916',0,29),
('کیش','kysh',1096,'26.53342438,53.97384644',0,29),
('گوهران','gohran',1097,'26.59462738,57.89758682',0,29),
('میناب','mynab',1098,'27.09758759,57.07415009',0,29),
('هرمز','hrmz',1099,'27.09114075,56.45739746',0,29),
('هشتبندی','hshtbndy',1100,'27.16456795,57.45123672',0,29),
('ازندریان','azndryan',1101,'34.50163269,48.69296265',0,30),
('اسدآباد','asdabad',1102,'34.78535843,48.12166214',0,30),
('برزول','brzol',1103,'34.2135582,48.26097107',0,30),
('بهار','bhar',1104,'34.89070511,48.44088364',0,30),
('تویسرکان','toysrkan',1105,'34.54904175,48.4481163',0,30),
('جورقان','gorkan',1106,'34.88180542,48.55279922',0,30),
('جوکار','gokar',1107,'34.43160629,48.68609619',0,30),
('دمق','dmk',1108,'35.43703461,48.82205582',0,30),
('رزن','rzn',1109,'35.39064789,49.03511429',0,30),
('زنگنه','zngnh',1110,'34.15483856,49.00841141',0,30),
('سامن','samn',1111,'34.20925522,48.70354462',0,30),
('سرکان','srkan',1112,'34.59448242,48.44788742',0,30),
('شیرین سو','shyryn-so',1113,'35.49272537,48.45061111',0,30),
('صالح آباد','6a80c9b47e82d',1115,'34.92208862,48.3430748',0,NULL),
('فامنین','famnyn',1116,'35.11537552,48.97226715',0,30),
('فرسفج','frsfg',1117,'34.4860611,48.28831863',0,30),
('فیروزان','fyrozan',1118,'34.36055756,48.11615753',0,30),
('قروه در جزین','kroh-dr-gzyn',1119,'35.31196594,49.10005188',0,30),
('قهاوند','khaond',1120,'34.85839462,49.00336075',0,30),
('کبودرآهنگ','kbodrahng',1121,'35.20924377,48.72486877',0,30),
('گل تپه','gl-tph',1122,'35.22013855,48.20539474',0,30),
('گیان','gyan',1123,'34.17702484,48.24406815',0,30),
('لالجین','lalgyn',1124,'34.97359467,48.47839737',0,30),
('مریانج','mryang',1125,'34.83189392,48.46326828',0,30),
('ملایر','mlayr',1126,'34.2973175,48.81654739',0,30),
('نهاوند','nhaond',1127,'34.16820908,48.37550735',0,30),
('همدان','hmdan',1128,'34.7918129,48.52614594',0,30),
('ابرکوه','abrkoh',1129,'31.13022423,53.27944946',0,31),
('احمدآباد','ahmdabad',1130,'32.35710526,53.99137115',0,31),
('اردکان','6a80c9b47f824',1132,'32.30692291,54.01856232',0,NULL),
('اشکذر','ashkthr',1133,'32.00024414,54.20687866',0,31),
('بافق','bafk',1134,'31.60409164,55.39638138',0,31),
('بفروئیه','bfroyyh',1135,'32.27230835,53.99681091',0,31),
('بهاباد','bhabad',1136,'31.86797905,56.02648926',0,31),
('تفت','tft',1137,'31.74265671,54.20771408',0,31),
('حمیدیا','hmydya',1138,'31.81936646,54.39827728',0,31),
('خضرآباد','khdrabad',1139,'31.86546516,53.95237732',0,31),
('دیهوک','dyhok',1140,'33.28034973,57.51596832',0,31),
('زارچ','zarch',1141,'31.98426628,54.24261475',0,31),
('شاهدیه','shahdyh',1142,'31.94301033,54.28015518',0,31),
('طبس','tbs',1143,'33.57518768,56.93533325',0,31),
('عشق آباد','6a80c9b480369',1145,'34.3663559,56.92831802',0,NULL),
('عقدا','aakda',1146,'32.4395256,53.63165665',0,31),
('مروست','mrost',1147,'30.46538544,54.21076965',0,31),
('مهردشت','mhrdsht',1148,'31.02316475,53.35573578',0,31),
('مهریز','mhryz',1149,'31.55741882,54.43781662',0,31),
('میبد','mybd',1150,'32.24225235,54.0181427',0,31),
('ندوشن','ndoshn',1151,'32.02905273,53.54851532',0,31),
('نیر','6a80c9b480acd',1153,'31.48485947,54.12881851',0,NULL),
('هرات','hrat',1154,'30.05081558,54.36970139',0,31),
('یزد','yzd',1155,'31.88352203,54.34774017',0,31);
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `text` text NOT NULL,
  `rating` tinyint(3) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `ad_id` bigint(20) unsigned NOT NULL,
  `answer` text DEFAULT NULL,
  `published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_user_id_foreign` (`user_id`),
  KEY `comments_ad_id_foreign` (`ad_id`),
  CONSTRAINT `comments_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

LOCK TABLES `comments` WRITE;
/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configs`
--

DROP TABLE IF EXISTS `configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `configs` (
  `key` varchar(191) NOT NULL,
  `value` text DEFAULT NULL,
  `type` enum('active','passive') NOT NULL DEFAULT 'active',
  UNIQUE KEY `configs_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configs`
--

LOCK TABLES `configs` WRITE;
/*!40000 ALTER TABLE `configs` DISABLE KEYS */;
INSERT INTO `configs` (`key`, `value`, `type`) VALUES ('about_us','','passive'),
('active_ads_per_person_simultaneously','0','active'),
('AD_Gallery_type','slide','active'),
('ad_images_max_count','8','active'),
('ad_inventory','0','active'),
('ad_page_sidebar','1','active'),
('ad_review_ai_model','gpt-3.5-turbo','active'),
('ad_submit_required_verification_level','free','active'),
('AdComment_module','1','active'),
('add_noindex_to_empty_archive_pages','0','active'),
('admin_email','Rasatarh.ir@gmail.com','active'),
('AdRenew_price','20000','passive'),
('ads_expire_time','30','passive'),
('AdsSlugType','exact_title','active'),
('advance_editor','0','active'),
('advance_editor_for_admin','0','active'),
('agency_call_methods','0','active'),
('Agency_mode','0','passive'),
('ai_custom_ad_review_prompt','','active'),
('ai_service_provider','openai','active'),
('alert_admin_for_report','0','passive'),
('allow_boost_ads','1','active'),
('allow_discount_on_ad','0','active'),
('allow_global_notification','1','passive'),
('allow_invite','0','active'),
('allow_like','1','active'),
('allow_link_for_all_ads','1','active'),
('allow_login_by_google','0','active'),
('allow_multiple_link','0','active'),
('allow_online_update','1','passive'),
('allow_permanent_advertisement','1','passive'),
('allow_register_new_user','1','passive'),
('allow_secure_payment','0','active'),
('allow_secure_payment_wallet','0','active'),
('allow_special_ads','1','active'),
('allow_specifying_exclusive_users','0','passive'),
('allow_to_charge_using_receipt','0','active'),
('allow_use_gift_card','1','passive'),
('allow_user_to_city_filter','1','active'),
('allow_user_to_submit_location','1','passive'),
('allow_verified_badge_boost','0','active'),
('allowSubscriptions','1','active'),
('android_app_link','#','active'),
('api_token','VtCr4v1Z1ffMCDU02W8Vom3p1hcriv8km8TC8gX20iuI50Nh3M','active'),
('apify_api_token','','active'),
('APP_ENV','production','active'),
('app_locale','fa','active'),
('APP_THEME','smart_3','active'),
('AQAYEPARDAKHT_API_KEY','','active'),
('ASSETS_VERSION','6aa90da3a4f5b','active'),
('Auction_module','0','active'),
('auto_liker','0','passive'),
('auto_share_ad_in_social_networls','0','active'),
('auto_update_permanent_advertisement','','active'),
('autoReviewAdUsingAI','0','active'),
('bale_api_access_key','#','active'),
('bale_bot_api_key','#','active'),
('bale_bot_id','#','active'),
('bale_channel_id','#','active'),
('bale_otp_send_mode','public_bot_otp','active'),
('bale_url','#','active'),
('BEHPARDAKHT_API_KEY','','active'),
('BEHPARDAKHT_PASSWORD','','active'),
('BEHPARDAKHT_TERMINAL_ID','','active'),
('BEHPARDAKHT_USERNAME','','active'),
('Beta_features','0','active'),
('BetaFeatures','0','active'),
('BITPAY_API_KEY','','active'),
('Blog_module','1','active'),
('blog_posts_N8N_webhook_url','','active'),
('Brands_module','','active'),
('brightdata_api_token','','active'),
('brightdata_instagram_dataset_id','gd_lk5ns7kz21pck8jpis','active'),
('Business_module','0','active'),
('calendar_type','gregorian','active'),
('CarAgency_module','0','active'),
('Categories_changed','0','active'),
('categories_in_side_bar','0','active'),
('Chat_feature','1','active'),
('ChildCategory_module','0','active'),
('City_feature','1','active'),
('Commerce_module','0','active'),
('contact_us','','passive'),
('contactMethod_whatsapp','0','active'),
('conversation_rules','','active'),
('conversations_expiry_days','180','passive'),
('convertShortLinesToH2','0','active'),
('copyright_text','کلیه حقوق این سایت برای دکومی محفوظ است.','active'),
('countries_count','1','active'),
('cover_images_width','600','passive'),
('cpt','1','active'),
('create_deleted_ads_redirect','1','passive'),
('cronjob_executed_at','2026-11-24 19:03:14','active'),
('currency','تومان','active'),
('custom_closed_label','بسته','active'),
('custom_css','','active'),
('custom_footer_content','','active'),
('custom_head_content','','active'),
('custom_open_label','باز','active'),
('custom_opening_hours_module_label','1','active'),
('CustomModuleJonobGardi_module','0','active'),
('danger_text','','active'),
('darkMode','dark','active'),
('default_ads_h1_extension','','active'),
('default_ads_h1_prefix','','active'),
('default_ads_title_extension','| دکومی','active'),
('default_ads_title_prefix','','active'),
('DigitalFile_module','0','active'),
('eita_url','#','active'),
('eitaa_bot_api_key','#','active'),
('eitaa_channel_id','#','active'),
('email_authentication','0','active'),
('emergency_login','sYkIOYi1agorMZGjQhhU7b9vpWXoTfRdamRoF2i7QIz4RE59OhB204bu880nRlt1Os2AFrYODQcfYLRwbkQiZAOPmzuCGAsppar9CZr2yTMyw8svzoIhvlU3','passive'),
('enable_story_boost','1','active'),
('enable_upload_video_from_aparat','0','active'),
('enable_video','1','active'),
('enabled_social_networks','[\"instagram\",\"whatsapp\",\"bale\",\"eitaa\",\"rubika\",\"splus\",\"rubino\"]','active'),
('enamad_html','','active'),
('features_title','','active'),
('first_subscriptions_month_discount','2','passive'),
('first_subscriptions_monthly_free_ads','8','passive'),
('first_subscriptions_monthly_free_pins','6','passive'),
('first_subscriptions_monthly_free_republishes','8','passive'),
('first_subscriptions_monthly_free_specials','1','active'),
('first_subscriptions_monthly_free_stories','3','passive'),
('first_subscriptions_monthly_price','500000','passive'),
('first_subscriptions_months','1','passive'),
('first_subscriptions_name','پلن ویترین','passive'),
('free_auto_republish_ads','0','passive'),
('Freelance_module','0','active'),
('FTP_BASE_URL','','active'),
('FTP_HOST','','active'),
('FTP_PASSIVE','','active'),
('FTP_PASSWORD','','active'),
('FTP_PORT','','active'),
('FTP_ROOT','','active'),
('FTP_SSL','','active'),
('FTP_TIMEOUT','','active'),
('FTP_USERNAME','','active'),
('gap_gpt_api_key','0000000000000000000000000','active'),
('gapgpt_model','chatgpt-4o-latest','active'),
('GHASEDAK_AD_CONFIRM_PATTERN','','active'),
('GHASEDAK_AD_RENEWAL_PATTERN','','active'),
('GHASEDAK_ADMIN_NOTICE_NEW_AD_PATTERN','','active'),
('GHASEDAK_API_KEY','','active'),
('GHASEDAK_COM_AD_CONFIRM_PATTERN','','active'),
('GHASEDAK_COM_AD_RENEWAL_PATTERN','','active'),
('GHASEDAK_COM_ADMIN_NOTICE_NEW_AD_PATTERN','','active'),
('GHASEDAK_COM_API_KEY','','active'),
('GHASEDAK_COM_REJECT_CONFIRM_PATTERN','','active'),
('GHASEDAK_COM_TEMPLATE_NAME','','active'),
('GHASEDAK_REJECT_CONFIRM_PATTERN','','active'),
('GHASEDAK_SECURE_PAYMENT_ACCEPT_PATTERN','','active'),
('GHASEDAK_SECURE_PAYMENT_NEW_PATTERN','','active'),
('GHASEDAK_SECURE_PAYMENT_REJECT_PATTERN','','active'),
('GHASEDAK_SELLER_COMPLAINT_PATTERN','','active'),
('GHASEDAK_TEMPLATE_NAME','','active'),
('global_multiple_secure_payment','0','active'),
('global_secure_payment','0','active'),
('GOOGLE_CLIENT_ID','','active'),
('GOOGLE_CLIENT_SECRET','','active'),
('GOOGLE_REDIRECT_URI','','active'),
('google_verify_meta_tag','','active'),
('guide','','passive'),
('has_custom_logo','1','passive'),
('has_dark_logo','1','active'),
('home_faq','0','passive'),
('home_slides_count','0','active'),
('home_title','دکومی | بازار تخصصی خرید و فروش دکوراسیون خانگی و اداری','active'),
('homepage_feature_box','[]','active'),
('homepage_items_order','[\"hero\",\"stories\",\"categories\",\"sliders\",\"special_ads\",\"auctions\",\"listings\",\"home_content\",\"latest_posts\",\"faq\"]','active'),
('HomePageContent','','passive'),
('homeScreen_Categories_style','horizontal','active'),
('include_phone_number_in_social_media_text','0','active'),
('instagram_url','#','active'),
('install_beta_updates','0','active'),
('invite_income_amount','5000','active'),
('invite_income_amount_on_first_ad','0','active'),
('IPPANNEL_AD_CONFIRM_PATTERN','','active'),
('IPPANNEL_AD_RENEWAL_PATTERN','','active'),
('IPPANNEL_ADMIN_NOTICE_NEW_AD_PATTERN','','active'),
('IPPANNEL_API','OWY1YzE0YTEtZjhhOS00MmQ3LWE1ZjgtOWMxODdmOTFkMGMzMDk5Y2FmY2I2YzI0OWZkYThlZjFkYTBjNGExMDNhYTQ=','active'),
('IPPANNEL_API_URL','https://api2.ippanel.com/api/v1/sms/pattern/normal/send','active'),
('IPPANNEL_NUMBER','983000505','active'),
('IPPANNEL_PATTERN','gsqvsu2p88qaax1','active'),
('IPPANNEL_REJECT_CONFIRM_PATTERN','','active'),
('IPPANNEL_SECURE_PAYMENT_ACCEPT_PATTERN','','active'),
('IPPANNEL_SECURE_PAYMENT_NEW_PATTERN','','active'),
('IPPANNEL_SECURE_PAYMENT_REJECT_PATTERN','','active'),
('IPPANNEL_SELLER_COMPLAINT_PATTERN','','active'),
('IRANPAYAMAK_AD_CONFIRM_PATTERN','','active'),
('IRANPAYAMAK_AD_RENEWAL_PATTERN','','active'),
('IRANPAYAMAK_ADMIN_NOTICE_NEW_AD_PATTERN','','active'),
('IRANPAYAMAK_API_KEY','','active'),
('IRANPAYAMAK_LINE_NUMBER','','active'),
('IRANPAYAMAK_OTP_PATTERN','','active'),
('IRANPAYAMAK_REJECT_CONFIRM_PATTERN','','active'),
('IRANPAYAMAK_SECURE_PAYMENT_ACCEPT_PATTERN','','active'),
('IRANPAYAMAK_SECURE_PAYMENT_NEW_PATTERN','','active'),
('IRANPAYAMAK_SECURE_PAYMENT_REJECT_PATTERN','','active'),
('IRANPAYAMAK_SELLER_COMPLAINT_PATTERN','','active'),
('JIBIT_PAYMENT_API_KEY','','active'),
('JIBIT_PAYMENT_SECRET_KEY','','active'),
('KAVENEGAR_AD_RENEWAL_PATTERN','','active'),
('KAVENEGAR_ADMIN_NOTICE_NEW_AD_PATTERN','','active'),
('KAVENEGAR_API_KEY','','active'),
('KAVENEGAR_CONFIRM_TEMPLATE','','active'),
('KAVENEGAR_OTP_TEMPLATE','','active'),
('KAVENEGAR_REJECT_CONFIRM_PATTERN','','active'),
('KAVENEGAR_SECURE_PAYMENT_ACCEPT_PATTERN','','active'),
('KAVENEGAR_SECURE_PAYMENT_NEW_PATTERN','','active'),
('KAVENEGAR_SECURE_PAYMENT_REJECT_PATTERN','','active'),
('KAVENEGAR_SELLER_COMPLAINT_PATTERN','','active'),
('last_converted_image','1','active'),
('last_optimization','3.15.17','active'),
('licence_key','d3406ad8-9363-4cc3-a0fa-a34f9c2692ee','active'),
('listing_images_webp_quality','82','active'),
('Listing_module','1','active'),
('login_using_bale','','active'),
('MAIL_ENCRYPTION','','active'),
('MAIL_FROM_ADDRESS','','active'),
('MAIL_FROM_NAME','','active'),
('MAIL_HOST','','active'),
('MAIL_MAILER','','active'),
('MAIL_PASSWORD','','active'),
('MAIL_PORT','','active'),
('MAIL_USERNAME','','active'),
('MainPageCategoriesStyle','svg','active'),
('maintain_mode','0','passive'),
('map_api_key','','active'),
('map_feature','1','active'),
('map_init_geographic_coordinates','35.6892, 51.3890','passive'),
('map_init_zoom_level','7','passive'),
('map_provider','OpenStreetMap','active'),
('max_ad_text_validation','30000','active'),
('max_ad_title_validation','70','passive'),
('MAX_SLUG_LENGTH','70','active'),
('max_user_balance','50000000','active'),
('MELI_PAYAMAK_API_KEY','','active'),
('MELI_PAYAMAK_USERNAME','','active'),
('MELIPAYAMAK_AD_RENEWAL_PATTERN','','active'),
('MELIPAYAMAK_ADMIN_NOTICE_NEW_AD_PATTERN','','active'),
('MELIPAYAMAK_CONFIRM_TEMPLATE','','active'),
('MELIPAYAMAK_OTP_TEMPLATE','','active'),
('MELIPAYAMAK_REJECT_PATTERN','','active'),
('MELIPAYAMAK_SECURE_PAYMENT_ACCEPT_PATTERN','','active'),
('MELIPAYAMAK_SECURE_PAYMENT_NEW_PATTERN','','active'),
('MELIPAYAMAK_SECURE_PAYMENT_REJECT_PATTERN','','active'),
('MELIPAYAMAK_SELLER_COMPLAINT_PATTERN','','active'),
('meta_description','دکومی، بازار تخصصی دکوراسیون برای خرید و فروش انواع مبلمان، میز، صندلی، کابینت، روشنایی و اکسسوری‌های خانگی و اداری. ثبت آگهی آسان، نمایش در چند شهر و امکان انتخاب محصول نو یا دست‌دوم','active'),
('min_ad_text_validation','10','active'),
('min_ad_title_validation','10','passive'),
('min_wallet_charge','500000','passive'),
('minimum_user_history','6','passive'),
('mobile_authentication','1','active'),
('mobile_home_slides_count','0','active'),
('multi_currency','0','active'),
('Multilingual_module','0','active'),
('N8N_webhook_url','','active'),
('neshan_api_key','','active'),
('neshan_web_api_key','','active'),
('new_ad_guide','','passive'),
('new_ad_notice_sms_number','09130108100','passive'),
('new_ad_sms_to_admin','0','passive'),
('new_ad_upload_image_guide','','passive'),
('new_user_deny_text','امکان ثبت‌نام کاربر جدید وجود ندارد','passive'),
('new_user_wallet_gift','5000','passive'),
('openai_api_key','0000000000000000000000000','active'),
('OpeningHours_label','1','active'),
('OpeningHours_module','1','active'),
('optimize_images_width','1200','passive'),
('PANELCHI_AD_CONFIRM_PATTERN','','active'),
('PANELCHI_AD_RENEWAL_PATTERN','','active'),
('PANELCHI_ADMIN_NOTICE_NEW_AD_PATTERN','','active'),
('PANELCHI_API','','active'),
('PANELCHI_NUMBER','','active'),
('PANELCHI_PATTERN','','active'),
('PANELCHI_REJECT_CONFIRM_PATTERN','','active'),
('PANELCHI_SECURE_PAYMENT_ACCEPT_PATTERN','','active'),
('PANELCHI_SECURE_PAYMENT_NEW_PATTERN','','active'),
('PANELCHI_SECURE_PAYMENT_REJECT_PATTERN','','active'),
('PANELCHI_SELLER_COMPLAINT_PATTERN','','active'),
('PAYAMRESAN_AD_RENEWAL_PATTERN','','active'),
('PAYAMRESAN_ADMIN_NOTICE_NEW_AD_PATTERN','','active'),
('PAYAMRESAN_API_KEY','','active'),
('PAYAMRESAN_CONFIRM_TEMPLATE','','active'),
('PAYAMRESAN_OTP_TEMPLATE','','active'),
('PAYAMRESAN_REJECT_PATTERN','','active'),
('PAYAMRESAN_SECURE_PAYMENT_ACCEPT_PATTERN','','active'),
('PAYAMRESAN_SECURE_PAYMENT_NEW_PATTERN','','active'),
('PAYAMRESAN_SECURE_PAYMENT_REJECT_PATTERN','','active'),
('PAYAMRESAN_SELLER_COMPLAINT_PATTERN','','active'),
('PAYMENT_CALLBACK_URL','https://decoome.com/wallet-verify_payment','active'),
('PAYMENT_GATEWAY','','active'),
('Pin_price','30000','passive'),
('prevent_duplicate_ad_registration','0','active'),
('pricing_bg_color_button','#ff00f7','active'),
('pricing_bg_color_discount','#ff006f','active'),
('pricing_bg_color_discount_light','#ededed','active'),
('pricing_bg_color_light','#fed7aa','active'),
('pricing_bg_color_primary','#00cc18','active'),
('Pricing_module','1','active'),
('publish_ads_without_approval','0','active'),
('pwa_full_name','دکومی','passive'),
('pwa_short_name','دکومی','passive'),
('redirectAllNotFoundsToHome','1','active'),
('reduce_sending_additional_sms','0','passive'),
('remove_categories_svg_color','0','active'),
('remove_expired_ads','0','active'),
('remove_links_from_ad_description','1','active'),
('remove_permanent_ads_prices','1','passive'),
('remove_phone_from_ad_description','1','active'),
('remove_social_id_from_ad_description','1','active'),
('Republish_price','20000','passive'),
('require_active_subscription_for_submitting_ad','0','active'),
('require_ad_description','1','active'),
('require_ad_image','0','active'),
('require_ad_price','0','active'),
('require_phone_for_activity','1','active'),
('Rewards_module','0','active'),
('rubika_bot_api_key','#','active'),
('rubika_channel_id','#','active'),
('rubika_url','#','active'),
('Scraper_module','0','active'),
('search_in_ad_description','1','active'),
('second_subscriptions_month_discount','10','passive'),
('second_subscriptions_monthly_free_ads','18','passive'),
('second_subscriptions_monthly_free_pins','15','passive'),
('second_subscriptions_monthly_free_republishes','18','passive'),
('second_subscriptions_monthly_free_specials','3','active'),
('second_subscriptions_monthly_free_stories','8','passive'),
('second_subscriptions_monthly_price','1000000','passive'),
('second_subscriptions_months','3','passive'),
('second_subscriptions_name','پلن برجسته','passive'),
('second_theme_color','#ff80b7','active'),
('second_theme_color_dark','#ff00a2','active'),
('secure_payment_buyer_commission','1','active'),
('secure_payment_buyer_description_enabled','before_payment','active'),
('secure_payment_max_commission','200000','active'),
('secure_payment_maximum_amount','20000000','active'),
('secure_payment_minimum_amount','0','active'),
('secure_payment_payment_mode','site_gateway','active'),
('secure_payment_seller_commission','1','active'),
('secure_payment_service_or_goods_due','7','active'),
('secure_payment_tax','0','active'),
('secure_payment_tax_type','just_fee','active'),
('secure_transaction_parties_authentication','none','active'),
('secure_transaction_parties_commission','50','active'),
('securePaymentTerms','','active'),
('send_ad_confirmation_sms_to_user','0','passive'),
('send_ad_rejection_sms_to_user','0','passive'),
('send_ad_renewal_sms_to_user','0','passive'),
('send_purchase_request_confirmation_sms_to_user','0','active'),
('send_sms_messages_using_cronjob','0','passive'),
('SESSION_CONNECTION','cookie','active'),
('Shahkar_module','0','active'),
('share_ad_in_social_networls','0','active'),
('share_in_bale','0','active'),
('share_in_eitaa','0','active'),
('share_in_rubika','0','active'),
('share_in_splus','0','active'),
('share_in_telegram','0','active'),
('show_about_us_in_sidebar','1','active'),
('show_ad_insights','1','active'),
('show_ad_numbers_only_for_vip_users','0','active'),
('show_boosts_in_ad_submit','1','active'),
('show_categories_in_mobile_sidebar','0','active'),
('show_contact_us_in_sidebar','1','active'),
('show_empty_ad_fields','1','active'),
('show_guide_is_sidebar','0','active'),
('show_latest_posts_in_home','0','active'),
('show_map_link_in_sidebar','1','active'),
('show_marketer_panel','0','active'),
('show_number','1','active'),
('show_number_to_guests','1','active'),
('show_search_filters','1','active'),
('show_social_links_in','sidebar','active'),
('show_special_ads_widget','1','active'),
('show_stats_in_footer','0','active'),
('show_stats_in_sidebar','0','active'),
('show_terms_in_sidebar','1','active'),
('show_users_profile','0','active'),
('showMobileBar_label','1','active'),
('ShowModules','1','active'),
('sidebar_links','0','active'),
('similar_ads_display_mode','category','active'),
('single_country_name','ایران','active'),
('single_country_slug','iran','active'),
('site_licenses','0','passive'),
('site_name','دکومی','active'),
('site_slogan','مرجع تخصصی خرید و فروش محصولات دکوراسیون خانگی، اداری، فروشگاهی','active'),
('skip_register','0','active'),
('SMS_PANEL','ippanel','active'),
('SMSIR_AD_CONFIRM_PATTERN','','active'),
('SMSIR_AD_REJECT_PATTERN','','active'),
('SMSIR_AD_RENEWAL_PATTERN','','active'),
('SMSIR_ADMIN_NOTICE_NEW_AD_PATTERN','','active'),
('SMSIR_API_KEY','','active'),
('SMSIR_OTP_TEMPLATE_ID','','active'),
('SMSIR_SECURE_PAYMENT_ACCEPT_PATTERN','','active'),
('SMSIR_SECURE_PAYMENT_NEW_PATTERN','','active'),
('SMSIR_SECURE_PAYMENT_REJECT_PATTERN','','active'),
('SMSIR_SELLER_COMPLAINT_PATTERN','','active'),
('social_share_signature','','active'),
('SocialShare_price','30000','passive'),
('special_ads_count','0','active'),
('special_label','ویژه','active'),
('special_period','3','passive'),
('special_price','100000','active'),
('splus_bot_api_key','#','active'),
('splus_channel_id','#','active'),
('stories_count','0','active'),
('stories_title','','active'),
('story_price','70000','passive'),
('STRIPE_CURRENCY','','active'),
('STRIPE_NAME','','active'),
('STRIPE_SECRET','','active'),
('subscriptions_pricing_mode','1','active'),
('Tags_module','0','active'),
('telegram_bot_api_key','#','active'),
('telegram_channel_id','#','active'),
('telegram_cloudflare_worker_enabled','0','active'),
('telegram_cloudflare_worker_secret','','active'),
('telegram_cloudflare_worker_url','','active'),
('telegram_proxy_url','','active'),
('telegram_url','#','active'),
('terms','','passive'),
('textReplace_ad','آگهی','passive'),
('textReplace_agreed_price','توافقی','active'),
('textReplace_exchange','معاوضه','active'),
('textReplace_province','استان','active'),
('textReplace_shop','فروشگاه','active'),
('theme_color','#ff0000','active'),
('theme_color_dark','#0F172A','active'),
('theme_color_dark_light','#FFFFFF','active'),
('third_subscriptions_month_discount','20','passive'),
('third_subscriptions_monthly_free_ads','35','passive'),
('third_subscriptions_monthly_free_pins','25','passive'),
('third_subscriptions_monthly_free_republishes','35','passive'),
('third_subscriptions_monthly_free_specials','6','active'),
('third_subscriptions_monthly_free_stories','15','passive'),
('third_subscriptions_monthly_price','2000000','passive'),
('third_subscriptions_months','6','passive'),
('third_subscriptions_name','پلن صدر','passive'),
('Tickets_module','1','active'),
('trial_mode','','active'),
('TWILIO_AUTH_TOKEN','','active'),
('TWILIO_PHONE_NUMBER','','active'),
('TWILIO_SECURE_PAYMENT_ACCEPT_MESSAGE','خریدار گرامی، پرداخت امن برای آگهی {ad_title} پذیرفته شد','active'),
('TWILIO_SECURE_PAYMENT_NEW_MESSAGE','فروشنده گرامی، درخواست پرداخت امن جدیدی برای آگهی {ad_title} دریافت شد','active'),
('TWILIO_SECURE_PAYMENT_REJECT_MESSAGE','خریدار گرامی، پرداخت امن برای آگهی {ad_title} رد شد','active'),
('TWILIO_SELLER_COMPLAINT_MESSAGE','فروشنده گرامی، شکایتی در مورد آگهی {ad_title} ثبت شده است','active'),
('TWILIO_SID','','active'),
('twitter_url','#','active'),
('ui_font','yekanbakh','passive'),
('update_server','asanyab','active'),
('updating_to_version','3.15.17','active'),
('use_ai','0','active'),
('use_cdn_for_assets','0','active'),
('use_ftp','0','active'),
('use_vertical_card','0','active'),
('USER_CREATED_EVENT_ENDPOINT_URL','','active'),
('verified_badge_label','احراز هویت شده','active'),
('VerifiedBadge_price','50000','active'),
('video_method','local','active'),
('views','','active'),
('vip_users_ad_images_max_count','8','active'),
('VIPADS_module','0','active'),
('wallet_charge_bonus_percentage','0','passive'),
('watermark','/tmp/phpmH0mj7','active'),
('watermark_ads_images','1','passive'),
('watermark_opacity','48','passive'),
('watermark_x_padding','50','passive'),
('websiteLifetime','30.54202391478','active'),
('whatsapp_message','سلام برای آگهی که گذاشتید پیام میدم','active'),
('whatsapp_url','#','active'),
('Wholesale_module','0','active'),
('youtube_url','#','active'),
('ZARINPAL_API_KEY','','passive'),
('ZIBAL_PAYMENT_API_KEY','','active');
/*!40000 ALTER TABLE `configs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `conversations`
--

DROP TABLE IF EXISTS `conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `conversations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sender_id` bigint(20) unsigned NOT NULL,
  `receiver_id` bigint(20) unsigned NOT NULL,
  `status` enum('blocked_by_sender','blocked_by_receiver','started','reported','closed','archived') NOT NULL DEFAULT 'started',
  `ad_id` bigint(20) unsigned NOT NULL,
  `preview_text` text DEFAULT NULL,
  `slug` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sender_unread_messages_count` int(11) NOT NULL DEFAULT 0,
  `receiver_unread_messages_count` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `conversations_sender_id_receiver_id_ad_id_unique` (`sender_id`,`receiver_id`,`ad_id`),
  UNIQUE KEY `conversations_slug_unique` (`slug`),
  KEY `conversations_receiver_id_foreign` (`receiver_id`),
  KEY `conversations_ad_id_foreign` (`ad_id`),
  CONSTRAINT `conversations_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `conversations_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conversations`
--

LOCK TABLES `conversations` WRITE;
/*!40000 ALTER TABLE `conversations` DISABLE KEYS */;
/*!40000 ALTER TABLE `conversations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `countries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `localName` varchar(191) DEFAULT NULL,
  `slug` varchar(191) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `countries`
--

LOCK TABLES `countries` WRITE;
/*!40000 ALTER TABLE `countries` DISABLE KEYS */;
INSERT INTO `countries` (`id`, `name`, `localName`, `slug`) VALUES (1,'Iran','ایران','iran');
/*!40000 ALTER TABLE `countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discount_codes`
--

DROP TABLE IF EXISTS `discount_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `discount_codes` (
  `code` varchar(191) NOT NULL,
  `title` varchar(191) NOT NULL,
  `type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `amount` decimal(20,2) DEFAULT 0.00,
  `minimum_amount` decimal(20,2) DEFAULT 0.00,
  `maximum_discount_amount` decimal(20,2) DEFAULT 0.00,
  `percentage` int(11) DEFAULT NULL,
  `expiry_date` datetime DEFAULT NULL,
  `limit` int(10) unsigned DEFAULT NULL,
  `used_count` int(10) unsigned NOT NULL DEFAULT 0,
  `used_for` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`used_for`)),
  `used_at` timestamp NULL DEFAULT NULL,
  UNIQUE KEY `discount_codes_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discount_codes`
--

LOCK TABLES `discount_codes` WRITE;
/*!40000 ALTER TABLE `discount_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `discount_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `draft_ads`
--

DROP TABLE IF EXISTS `draft_ads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `draft_ads` (
  `ad_id` bigint(20) unsigned NOT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'new',
  KEY `draft_ads_ad_id_foreign` (`ad_id`),
  CONSTRAINT `draft_ads_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `draft_ads`
--

LOCK TABLES `draft_ads` WRITE;
/*!40000 ALTER TABLE `draft_ads` DISABLE KEYS */;
/*!40000 ALTER TABLE `draft_ads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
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
-- Table structure for table `fields`
--

DROP TABLE IF EXISTS `fields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `fields` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `help_text` text DEFAULT NULL,
  `validations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`validations`)),
  `answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`answers`)),
  `fieldable_type` varchar(191) NOT NULL,
  `fieldable_id` bigint(20) unsigned NOT NULL,
  `type` varchar(15) NOT NULL,
  `searchable` tinyint(1) NOT NULL DEFAULT 1,
  `admin_only` tinyint(1) NOT NULL DEFAULT 0,
  `conditional_logic` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`conditional_logic`)),
  `unique_id` varchar(191) NOT NULL,
  `suffix` varchar(160) DEFAULT NULL,
  `icon` text DEFAULT NULL,
  `order` int(11) DEFAULT NULL,
  `place_holder` varchar(191) DEFAULT NULL,
  `labeled` tinyint(1) DEFAULT 0,
  `list_id` varchar(160) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fields_unique_id_unique` (`unique_id`),
  KEY `fields_fieldable_type_fieldable_id_index` (`fieldable_type`,`fieldable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=412 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fields`
--

LOCK TABLES `fields` WRITE;
/*!40000 ALTER TABLE `fields` DISABLE KEYS */;
INSERT INTO `fields` (`id`, `name`, `help_text`, `validations`, `answers`, `fieldable_type`, `fieldable_id`, `type`, `searchable`, `admin_only`, `conditional_logic`, `unique_id`, `suffix`, `icon`, `order`, `place_holder`, `labeled`, `list_id`) VALUES (4,'جنس',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u0645 \\u062f\\u06cc \\u0627\\u0641\",\"\\u0645\\u0644\\u0627\\u0645\\u06cc\\u0646\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0641\\u0644\\u0632\",\"\\u0634\\u06cc\\u0634\\u0647\"]','Modules\\Listing\\App\\Models\\Category',74,'select',1,0,NULL,'692371a0d9bfd',NULL,'',4,NULL,1,NULL),
(5,'سبک طراحی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u062f\\u0631\\u0646\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0646\\u0626\\u0648\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\"]','Modules\\Listing\\App\\Models\\Category',74,'select',1,0,NULL,'69237215bcb1a',NULL,'',5,NULL,0,NULL),
(10,'سایر متعلقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable|max:256\"','[]','Modules\\Listing\\App\\Models\\Category',74,'textarea',0,0,NULL,'692372c98517e',NULL,'',11,NULL,0,NULL),
(11,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[]','Modules\\Listing\\App\\Models\\Category',74,'number',1,0,NULL,'692372f0b4565','سانتیمتر','',1,NULL,1,NULL),
(12,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[]','Modules\\Listing\\App\\Models\\Category',74,'number',0,0,NULL,'692373a62165f','سانتیمتر','',2,NULL,0,NULL),
(13,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[]','Modules\\Listing\\App\\Models\\Category',74,'number',0,0,NULL,'692373b1815f5','سانتیمتر','',3,NULL,0,NULL),
(14,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\"]','Modules\\Listing\\App\\Models\\Category',75,'number',0,0,NULL,'692373ede3da2','سانتیمتر','',1,NULL,1,NULL),
(15,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\"]','Modules\\Listing\\App\\Models\\Category',75,'number',0,0,NULL,'6923740b4c2c1','سانتیمتر','',2,NULL,0,NULL),
(16,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\"]','Modules\\Listing\\App\\Models\\Category',75,'number',0,0,NULL,'69237413138bb','سانتیمتر','',3,NULL,0,NULL),
(17,'جنس',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0627\\u0645 \\u062f\\u06cc \\u0627\\u0641\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0645\\u0644\\u0627\\u0645\\u06cc\\u0646\",\"\\u0641\\u0644\\u0632\",\"\\u0634\\u06cc\\u0634\\u0647\"]','Modules\\Listing\\App\\Models\\Category',75,'select',1,0,NULL,'6923741f131ca',NULL,'',4,NULL,1,NULL),
(18,'سبک طراحی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u062f\\u0631\\u0646\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0646\\u0626\\u0648\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\"]','Modules\\Listing\\App\\Models\\Category',75,'select',1,0,NULL,'69237447b0cfa',NULL,'',5,NULL,0,NULL),
(21,'قابلیت تاشو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',75,'feature',1,0,NULL,'692374ae3e28f',NULL,'',6,NULL,0,NULL),
(23,'کشو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[]','Modules\\Listing\\App\\Models\\Category',75,'feature',0,0,NULL,'692374e9092d4',NULL,'',7,NULL,0,NULL),
(24,'کمد',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[]','Modules\\Listing\\App\\Models\\Category',75,'feature',0,0,NULL,'69237534e624d',NULL,'',8,NULL,0,NULL),
(25,'تعداد تکه‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0641\\u0642\\u0637 \\u062c\\u0644\\u0648 \\u0645\\u0628\\u0644\\u06cc\",\"\\u062c\\u0644\\u0648 \\u0645\\u0628\\u0644\\u06cc + 1 \\u0639\\u0633\\u0644\\u06cc\",\"\\u062c\\u0644\\u0648 \\u0645\\u0628\\u0644\\u06cc + 2 \\u0639\\u0633\\u0644\\u06cc\",\"\\u062c\\u0644\\u0648 \\u0645\\u0628\\u0644\\u06cc + 3 \\u0639\\u0633\\u0644\\u06cc\",\"\\u062c\\u0644\\u0648 \\u0645\\u0628\\u0644\\u06cc + 4 \\u0639\\u0633\\u0644\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',75,'select',1,0,NULL,'6923753c57f07',NULL,'',9,NULL,0,NULL),
(26,'شکل صفحه میز',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\",\"\\u0645\\u0631\\u0628\\u0639\",\"\\u06af\\u0631\\u062f\",\"\\u0628\\u06cc\\u0636\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',75,'select',1,0,NULL,'6923757f244a4',NULL,'',10,NULL,0,NULL),
(27,'جنس پایه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0648\\u0628\\u06cc\",\"\\u0641\\u0644\\u0632\\u06cc\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',75,'select',0,0,NULL,'692375b42f004',NULL,'',11,NULL,0,NULL),
(28,'مقاومت و پوشش سطح',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u0627\\u062a\",\"\\u0628\\u0631\\u0627\\u0642\",\"\\u0647\\u0627\\u06cc\\u06af\\u0644\\u0627\\u0633\",\"\\u067e\\u0644\\u06cc\\u200c\\u0627\\u0633\\u062a\\u0631\"]','Modules\\Listing\\App\\Models\\Category',75,'select',0,0,NULL,'692375d511ca0',NULL,'',12,NULL,0,NULL),
(29,'جنس صفحه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628\",\"\\u0641\\u0644\\u0632\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u0631\\u0632\\u06cc\\u0646\"]','Modules\\Listing\\App\\Models\\Category',75,'select',0,0,NULL,'692375f015053',NULL,'',13,NULL,0,NULL),
(30,'قابلیت نصب روی دیوار',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',74,'feature',1,0,NULL,'6923783186567',NULL,'',7,NULL,0,NULL),
(31,'کشو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',74,'feature',1,0,NULL,'69237843525fd',NULL,'',8,NULL,0,NULL),
(32,'کمد',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',74,'feature',1,0,NULL,'6923784e4a452',NULL,'',9,NULL,0,NULL),
(34,'قابلیت حرکت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062b\\u0627\\u0628\\u062a\",\"\\u0628\\u0627\\u0632\\u0634\\u0648\",\"\\u0645\\u062a\\u062d\\u0631\\u06a9\",\"\"]','Modules\\Listing\\App\\Models\\Category',74,'select',1,0,NULL,'69237a6a47f81',NULL,'',6,NULL,0,NULL),
(35,'نور مخفی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',74,'feature',0,0,NULL,'6929d38dd5c49',NULL,'',10,NULL,0,NULL),
(36,'تعداد نفرات',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\"]','Modules\\Listing\\App\\Models\\Category',76,'number',1,0,NULL,'6929d437c0ff1','نفره','',1,NULL,0,NULL),
(37,'جنس استراکچر یا اسکلت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0648\\u0628 \\u0631\\u0627\\u0634\",\"\\u0686\\u0648\\u0628 \\u0631\\u0648\\u0633\",\"MDF\",\"\\u0641\\u0644\\u0632\\u06cc\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',76,'select',1,0,NULL,'6929d493e66a0',NULL,'',2,NULL,0,NULL),
(38,'نوع پارچه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u062e\\u0645\\u0644\",\"\\u0646\\u0627\\u0646\\u0648\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0647\\u200c\\u0627\\u06cc\",\"\\u067e\\u0648\\u0631\\u0634\\u0647\",\"\\u0645\\u0627\\u0632\\u0631\\u0627\\u062a\\u06cc\",\"\\u0686\\u0631\\u0645 \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc\",\"\\u0644\\u06cc\\u0646\\u0646\",\"\\u067e\\u0627\\u0631\\u0686\\u0647 \\u0636\\u062f\\u0644\\u06a9\"]','Modules\\Listing\\App\\Models\\Category',76,'select',0,0,NULL,'6929d4ed4d3e1',NULL,'',3,NULL,0,NULL),
(39,'جنس فوم نشیمن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0641\\u0648\\u0645 \\u0633\\u0631\\u062f\",\"\\u0641\\u0648\\u0645 HR\",\"\\u0627\\u0633\\u0641\\u0646\\u062c \\u06f3\\u06f0 \\u06a9\\u06cc\\u0644\\u0648\\u06cc\\u06cc\",\"\\u0627\\u0633\\u0641\\u0646\\u062c 25 \\u06a9\\u06cc\\u0644\\u0648\\u06cc\\u06cc\",\"\\u0627\\u0644\\u06cc\\u0627\\u0641\"]','Modules\\Listing\\App\\Models\\Category',76,'select',1,0,NULL,'6929d5209bb2f',NULL,'',4,NULL,0,NULL),
(40,'قابلیت شستشو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',76,'feature',0,0,NULL,'6929d548c4f8c',NULL,'',5,NULL,0,NULL),
(41,'کاور قابل جدا شدن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',76,'feature',1,0,NULL,'6929d55f7988a',NULL,'',6,NULL,0,NULL),
(42,'تخت‌خواب‌شو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',76,'feature',1,0,NULL,'6929d56c09d32',NULL,'',7,NULL,0,NULL),
(43,'قابلیت تغییر چیدمان',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',76,'feature',1,0,NULL,'6929d577e777a',NULL,'',8,NULL,0,NULL),
(44,'سبک طراحی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u062f\\u0631\\u0646\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\\u0646\\u0626\\u0648\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0627\\u0633\\u06a9\\u0627\\u0646\\u062f\\u06cc\\u0646\\u0627\\u0648\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',76,'select',1,0,NULL,'6929d587f00eb',NULL,'',9,NULL,0,NULL),
(45,'تعداد کوسن‌',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',76,'number',0,0,NULL,'6929d5a9cffce','عدد','',10,NULL,0,NULL),
(46,'وضعیت محصول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',76,'twoSteps',1,0,NULL,'6929d665b7546',NULL,'',11,NULL,0,'6929d65b38e98'),
(50,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',78,'number',1,0,NULL,'6929ddeef1d95','سانتیمتر','',1,NULL,0,NULL),
(51,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',78,'number',1,0,NULL,'6929de0cc88e8','سانتیمتر','',2,NULL,0,NULL),
(52,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',78,'number',1,0,NULL,'6929de1a3b2f6','سانتیمتر','',3,NULL,0,NULL),
(53,'جنس و متریال',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0641\\u0644\\u0632\\u06cc\",\"\\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9\\u06cc\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',78,'select',1,0,NULL,'6929de23659c6',NULL,'',4,NULL,0,NULL),
(54,'سبک طراحی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u062f\\u0631\\u0646\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0627\\u0633\\u06a9\\u0627\\u0646\\u062f\\u06cc\\u0646\\u0627\\u0648\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',78,'select',1,0,NULL,'6929de42cb509',NULL,'',5,NULL,0,NULL),
(55,'نوع نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc\",\"\",\"\\u0627\\u06cc\\u0633\\u062a\\u0627\\u062f\\u0647\",\"\",\"\\u0631\\u0648\\u0645\\u06cc\\u0632\\u06cc\",\"\",\"\\u062a\\u0648\\u06a9\\u0627\\u0631 (Built-in)\"]','Modules\\Listing\\App\\Models\\Category',78,'select',1,0,NULL,'6929de6d13dc4',NULL,'',6,NULL,0,NULL),
(56,'نوع درب / بازشو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u062f\\u0648\\u0646 \\u062f\\u0631\",\"\\u062f\\u0631\\u0628 \\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\",\"\\u062f\\u0631\\u0628 \\u0644\\u0648\\u0644\\u0627\\u06cc\\u06cc\",\"\\u062f\\u0631\\u0628 \\u0631\\u06cc\\u0644\\u06cc\",\"\\u062f\\u0631\\u0628 \\u0641\\u0634\\u0627\\u0631\\u06cc (Push-open)\"]','Modules\\Listing\\App\\Models\\Category',78,'select',1,0,NULL,'6929de89843d5',NULL,'',7,NULL,0,NULL),
(57,'نور مخفی / LED',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',78,'feature',1,0,NULL,'6929deab3a652',NULL,'',8,NULL,0,NULL),
(58,'قابلیت تغییر ارتفاع طبقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',78,'feature',1,0,NULL,'6929dec45be02',NULL,'',9,NULL,0,NULL),
(59,'قابلیت اتصال به دیوار',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',78,'feature',1,0,NULL,'6929ded30c1d5',NULL,'',10,NULL,0,NULL),
(60,'ضد رطوبت / ضد خش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',78,'feature',0,0,NULL,'6929dedfbf597',NULL,'',11,NULL,0,NULL),
(61,'مناسب برای',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u062a\\u0627\\u0642 \\u0646\\u0634\\u06cc\\u0645\\u0646\",\"\\u0627\\u062a\\u0627\\u0642 \\u062e\\u0648\\u0627\\u0628\",\"\\u06a9\\u062a\\u0627\\u0628\\u062e\\u0627\\u0646\\u0647 \\u0634\\u062e\\u0635\\u06cc\",\"\\u0641\\u0631\\u0648\\u0634\\u06af\\u0627\\u0647\",\"\\u062f\\u0641\\u062a\\u0631 \\u06a9\\u0627\\u0631\"]','Modules\\Listing\\App\\Models\\Category',78,'multipleSelect',0,0,NULL,'6929deee82b21',NULL,'',12,NULL,0,NULL),
(62,'تعداد طبقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',78,'number',0,0,NULL,'6929df085bec2','عدد','',13,NULL,0,NULL),
(63,'تحمل وزن هر طبقه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',78,'number',0,0,NULL,'6929df27b9ee6','کیلوگرم','',14,NULL,0,NULL),
(64,'ویژگی‌های اضافه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062f\\u0627\\u0631\\u0627\\u06cc \\u06a9\\u0634\\u0648\",\"\\u062f\\u0627\\u0631\\u0627\\u06cc \\u06a9\\u0645\\u062f \\u067e\\u0627\\u06cc\\u06cc\\u0646\",\"\\u062f\\u0627\\u0631\\u0627\\u06cc \\u0648\\u06cc\\u062a\\u0631\\u06cc\\u0646 \\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',78,'multipleSelect',1,0,NULL,'6929df3b6ed88',NULL,'',15,NULL,0,NULL),
(65,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'number',1,0,NULL,'6929e990c0b63','سانتیمتر','',1,NULL,0,NULL),
(66,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'number',1,0,NULL,'6929e9a122869','سانتیمتر','',2,NULL,0,NULL),
(67,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'number',1,0,NULL,'6929e9a9e6afe','سانتیمتر','',3,NULL,0,NULL),
(72,'جنس و متریال',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0648\\u0631\\u0642 \\u0627\\u0645\\u200c\\u062f\\u06cc\\u200c\\u0627\\u0641 \\u0628\\u0627 \\u0631\\u0648\\u06a9\\u0634 \\u0686\\u0648\\u0628\",\"\\u0641\\u0644\\u0632\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',79,'select',1,0,NULL,'6929ea9a07728',NULL,'',4,NULL,0,NULL),
(73,'سبک طراحی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u062f\\u0631\\u0646\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0646\\u0626\\u0648\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0644\\u0648\\u06a9\\u0633\",\"\\u0627\\u0633\\u06a9\\u0627\\u0646\\u062f\\u06cc\\u0646\\u0627\\u0648\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',79,'select',0,0,NULL,'6929eac4589ea',NULL,'',5,NULL,0,NULL),
(74,'آینه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'checkBox',1,0,NULL,'6929eae70ae6e',NULL,'',6,NULL,0,NULL),
(75,'شکل آینه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06af\\u0631\\u062f\",\"\\u0628\\u06cc\\u0636\\u06cc\",\"\\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\",\"\\u0646\\u0627\\u0645\\u062a\\u0642\\u0627\\u0631\\u0646 \\/ \\u0645\\u062f\\u0631\\u0646\"]','Modules\\Listing\\App\\Models\\Category',79,'select',1,0,NULL,'6929eaf9a28d7',NULL,'',7,NULL,0,NULL),
(76,'نوع آینه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0622\\u06cc\\u0646\\u0647 \\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc\",\"\\u0622\\u06cc\\u0646\\u0647 \\u0627\\u06cc\\u0633\\u062a\\u0627\\u062f\\u0647\",\"\\u0622\\u06cc\\u0646\\u0647 \\u0647\\u0645\\u0631\\u0627\\u0647 \\u0628\\u0627 \\u0646\\u0648\\u0631 LED\",\"\\u0622\\u06cc\\u0646\\u0647 \\u0641\\u0631\\u06cc\\u0645\\u200c\\u062f\\u0627\\u0631\",\"\\u0622\\u06cc\\u0646\\u0647 \\u0628\\u062f\\u0648\\u0646 \\u0641\\u0631\\u06cc\\u0645\"]','Modules\\Listing\\App\\Models\\Category',79,'select',0,0,NULL,'6929eb102ff7f',NULL,'',8,NULL,0,NULL),
(77,'نوع پایه کنسول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u062f\\u0648\\u0646 \\u067e\\u0627\\u06cc\\u0647 (\\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc)\",\"\\u067e\\u0627\\u06cc\\u0647 \\u0641\\u0644\\u0632\\u06cc\",\"\\u067e\\u0627\\u06cc\\u0647 \\u0686\\u0648\\u0628\\u06cc\",\"\\u067e\\u0627\\u06cc\\u0647 \\u0645\\u062e\\u0641\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',79,'select',1,0,NULL,'6929eb279f9c5',NULL,'',9,NULL,0,NULL),
(78,'دارای کشو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'feature',1,0,NULL,'6929eb47dcadf',NULL,'',10,NULL,0,NULL),
(79,'دارای کمد',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'feature',1,0,NULL,'6929eb62b49bd',NULL,'',11,NULL,0,NULL),
(80,'دارای شلف',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'feature',1,0,NULL,'6929eb6cc105a',NULL,'',12,NULL,0,NULL),
(81,'نورپردازی LED',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'feature',1,0,NULL,'6929eb77d06f1',NULL,'',13,NULL,0,NULL),
(82,'سطح ضدخش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'feature',1,0,NULL,'6929eb8422e14',NULL,'',14,NULL,0,NULL),
(83,'سطح ضدلک',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',79,'feature',1,0,NULL,'6929eb9065180',NULL,'',15,NULL,0,NULL),
(84,'مناسب برای فضاهای',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0648\\u0631\\u0648\\u062f\\u06cc \\u0645\\u0646\\u0632\\u0644\",\"\\u0627\\u062a\\u0627\\u0642 \\u062e\\u0648\\u0627\\u0628\",\"\\u0627\\u062a\\u0627\\u0642 \\u0646\\u0634\\u06cc\\u0645\\u0646\",\"\\u0641\\u0636\\u0627\\u06cc \\u067e\\u0630\\u06cc\\u0631\\u0627\\u06cc\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',79,'multipleSelect',0,0,NULL,'6929eb9a8696b',NULL,'',16,NULL,0,NULL),
(85,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|max:200|numeric|required\"','null','Modules\\Listing\\App\\Models\\Category',93,'number',1,0,NULL,'6931f23539344','سانتیمتر','',1,NULL,0,NULL),
(86,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|max:200|numeric|required\"','null','Modules\\Listing\\App\\Models\\Category',93,'number',1,0,NULL,'6931f2a715fef','سانتیمتر','',2,NULL,0,NULL),
(87,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',93,'number',0,0,NULL,'6931f2c024c67','سانتیمتر','',3,NULL,0,NULL),
(90,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0646\\u0626\\u0648\\u067e\\u0627\\u0646 - \\u0645\\u0644\\u0627\\u0645\\u06cc\\u0646\\u0647\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0641\\u0644\\u0632\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',93,'select',1,0,NULL,'6931f3cda8f52',NULL,'',4,NULL,0,NULL),
(91,'سایز',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0648\\u062f\\u06a9\",\"\\u0646\\u0648\\u062c\\u0648\\u0627\\u0646\",\"\\u06cc\\u06a9 \\u0646\\u0641\\u0631\\u0647\",\"\\u062f\\u0648\\u0646\\u0641\\u0631\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',98,'select',1,0,NULL,'6931f48815c50',NULL,'',1,NULL,1,NULL),
(92,'نوع تخت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u0627\\u06a9\\u0633\\u200c\\u062f\\u0627\\u0631\",\"\\u062c\\u06a9\\u200c\\u062f\\u0627\\u0631\",\"\\u062f\\u0648\\u0637\\u0628\\u0642\\u0647\",\"\\u06a9\\u0634\\u0648\\u062f\\u0627\\u0631\",\"\\u06a9\\u0627\\u0646\\u0627\\u067e\\u0647\\u200c \\u062a\\u062e\\u062a\\u200c\\u062e\\u0648\\u0627\\u0628\\u200c\\u0634\\u0648\",\"\\u0637\\u0628\\u06cc \\/ \\u0645\\u062f\\u06cc\\u06a9\\u0627\\u0644\"]','Modules\\Listing\\App\\Models\\SubCategory',98,'multipleSelect',1,0,NULL,'6931f4a94e3a4',NULL,'',2,NULL,0,NULL),
(93,'وضعیت ارسال',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0631\\u0627\\u06cc\\u06af\\u0627\\u0646\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0627 \\u0647\\u0632\\u06cc\\u0646\\u0647 \\u062b\\u0627\\u0628\\u062a\",\"\\u0647\\u0632\\u06cc\\u0646\\u0647 \\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0627 \\u062e\\u0631\\u06cc\\u062f\\u0627\\u0631\",\"\\u062a\\u062d\\u0648\\u06cc\\u0644 \\u062d\\u0636\\u0648\\u0631\\u06cc\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0627 \\u067e\\u06cc\\u06a9\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0627 \\u0628\\u0627\\u0631\\u0628\\u0631\\u06cc \\/ \\u0627\\u062a\\u0648\\u0628\\u0648\\u0633\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0647 \\u06a9\\u0644 \\u06a9\\u0634\\u0648\\u0631\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0641\\u0642\\u0637 \\u062f\\u0627\\u062e\\u0644 \\u0634\\u0647\\u0631\"]','Modules\\Listing\\App\\Models\\MainCategory',11,'multipleSelect',1,0,NULL,'6932001492563',NULL,'',2,NULL,0,NULL),
(94,'وضعیت محصول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0646\\u0648\",\"\\u062f\\u0631 \\u062d\\u062f \\u0646\\u0648\",\"\\u06a9\\u0627\\u0631\\u06a9\\u0631\\u062f\\u0647 \\u0633\\u0627\\u0644\\u0645\",\"\\u0646\\u06cc\\u0627\\u0632 \\u0628\\u0647 \\u062a\\u0639\\u0645\\u06cc\\u0631 \\u062c\\u0632\\u0626\\u06cc\"]','Modules\\Listing\\App\\Models\\MainCategory',11,'multipleSelect',1,0,NULL,'6932016d28737',NULL,'',1,NULL,0,NULL),
(95,'نوع میز',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u06f4 \\u0646\\u0641\\u0631\\u0647\",\"\\u06f6 \\u0646\\u0641\\u0631\\u0647\",\"\\u06f8 \\u0646\\u0641\\u0631\\u0647\",\"\\u06f1\\u06f0 \\u0646\\u0641\\u0631\\u0647\"]','Modules\\Listing\\App\\Models\\Category',80,'select',1,0,NULL,'69328b5bbe26c',NULL,'',3,NULL,0,NULL),
(96,'شکل میز',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u06af\\u0631\\u062f\",\"\\u0645\\u0631\\u0628\\u0639\",\"\\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\",\"\\u0628\\u06cc\\u0636\\u06cc\",\"\\u0646\\u0627\\u0645\\u062a\\u0642\\u0627\\u0631\\u0646 \\/ \\u0645\\u062f\\u0631\\u0646\"]','Modules\\Listing\\App\\Models\\Category',80,'select',1,0,NULL,'69328b83055b4',NULL,'',4,NULL,0,NULL),
(97,'جنس صفحه میز',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"MDF\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0645\\u0644\\u0627\\u0645\\u06cc\\u0646\\u0647\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u0633\\u0646\\u06af (\\u0645\\u0631\\u0645\\u0631\\u060c \\u06af\\u0631\\u0627\\u0646\\u06cc\\u062a\\u060c \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc)\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',80,'select',1,0,NULL,'69328bad5a16f',NULL,'',5,NULL,0,NULL),
(98,'جنس پایه‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0648\\u0628\",\"\\u0641\\u0644\\u0632\",\"\\u067e\\u0631\\u0648\\u0641\\u06cc\\u0644\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',80,'select',0,0,NULL,'69328bd79656a',NULL,'',6,NULL,0,NULL),
(99,'سبک طراحی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u062f\\u0631\\u0646\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0631\\u0648\\u0633\\u062a\\u06cc\\u06a9\",\"\\u0646\\u0626\\u0648 \\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0635\\u0646\\u0639\\u062a\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',80,'select',0,0,NULL,'69328bee09c2c',NULL,'',7,NULL,0,NULL),
(100,'تعداد صندلی‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u062f\\u0648\\u0646 \\u0635\\u0646\\u062f\\u0644\\u06cc\",\"\\u06f4 \\u0639\\u062f\\u062f\",\"\\u06f6 \\u0639\\u062f\\u062f\",\"\\u06f8 \\u0639\\u062f\\u062f\"]','Modules\\Listing\\App\\Models\\Category',80,'select',0,0,NULL,'69328c0c68585',NULL,'',8,NULL,0,NULL),
(101,'نوع صندلی‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0648\\u0628\\u06cc\",\"\\u067e\\u0627\\u0631\\u0686\\u0647\\u200c\\u0627\\u06cc\",\"\\u0686\\u0631\\u0645\\u06cc\",\"\\u0641\\u0644\\u0632\\u06cc\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',80,'select',0,0,NULL,'69328c37711ea',NULL,'',9,NULL,0,NULL),
(102,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\Category',80,'number',1,0,NULL,'69328c4d77ee9','سانتیمتر','',1,NULL,0,NULL),
(103,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\Category',80,'number',1,0,NULL,'69328c787b64d','سانتیمتر','',2,NULL,0,NULL),
(104,'قابلیت‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062a\\u0627\\u0634\\u0648\",\"\\u0627\\u0641\\u0632\\u0627\\u06cc\\u0634 \\u0633\\u0627\\u06cc\\u0632 (\\u0627\\u0641\\u0632\\u0648\\u062f\\u0646\\u06cc \\/ \\u06a9\\u0634\\u0648\\u06cc\\u06cc)\",\"\\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 \\u0631\\u0637\\u0648\\u0628\\u062a\",\"\\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 \\u062e\\u0637 \\u0648 \\u062e\\u0634\"]','Modules\\Listing\\App\\Models\\Category',80,'multipleSelect',0,0,NULL,'69328c87e3be0',NULL,'',10,NULL,0,NULL),
(105,'نوع کابینت',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a MDF\",\"\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0645\\u0645\\u0628\\u0631\\u0627\\u0646\",\"\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0647\\u0627\\u06cc\\u200c\\u06af\\u0644\\u0627\\u0633\",\"\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0686\\u0648\\u0628\\u06cc\",\"\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0641\\u0644\\u0632\\u06cc\",\"\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0631\\u0648\\u06a9\\u0634 \\u0686\\u0648\\u0628\",\"\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u067e\\u0644\\u06cc\\u200c\\u0627\\u0648\\u0631\\u062a\\u0627\\u0646\",\"\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0627\\u0642\\u062a\\u0635\\u0627\\u062f\\u06cc \\u0645\\u0644\\u0627\\u0645\\u06cc\\u0646\\u0647\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',72,'select',1,0,NULL,'69328e7e34224',NULL,'',4,NULL,0,NULL),
(106,'سبک طراحی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u062f\\u0631\\u0646\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0646\\u0626\\u0648\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\\u0635\\u0646\\u0639\\u062a\\u06cc\",\"\\u0631\\u0648\\u0633\\u062a\\u06cc\\u06a9 \\/ \\u0686\\u0648\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',72,'select',1,0,NULL,'69328ea63c4a6',NULL,'',6,NULL,0,NULL),
(107,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0646\\u0626\\u0648\\u067e\\u0627\\u0646\",\"\\u0686\\u0648\\u0628\",\"\\u0641\\u0644\\u0632\",\"PVC\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',72,'select',1,0,NULL,'69328ec6b99b6',NULL,'',7,NULL,0,NULL),
(108,'جنس درب‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0647\\u0627\\u06cc\\u200c\\u06af\\u0644\\u0627\\u0633\",\"\\u0645\\u0645\\u0628\\u0631\\u0627\\u0646\",\"\\u0631\\u0648\\u06a9\\u0634 \\u0686\\u0648\\u0628\",\"\\u067e\\u0644\\u06cc\\u200c\\u0627\\u0648\\u0631\\u062a\\u0627\\u0646\",\"PVC\",\"\\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\",\"\\u0641\\u0644\\u0632\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',72,'select',1,0,NULL,'69328ef2bac02',NULL,'',8,NULL,0,NULL),
(109,'رنگ / تم رنگی کابینت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0641\\u06cc\\u062f\",\"\\u0637\\u0648\\u0633\\u06cc\",\"\\u06a9\\u0631\\u0645\\u06cc\",\"\\u0642\\u0647\\u0648\\u0647\\u200c\\u0627\\u06cc \\u0686\\u0648\\u0628\\u06cc\",\"\\u0645\\u0634\\u06a9\\u06cc\",\"\\u062f\\u0648 \\u0631\\u0646\\u06af\",\"\\u0633\\u0641\\u0627\\u0631\\u0634\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',72,'select',1,0,NULL,'69328f0a3527b',NULL,'',5,NULL,0,NULL),
(110,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',72,'number',1,0,NULL,'6932913c5aeb6','سانتیمتر','',1,NULL,0,NULL),
(111,'عرض / عمق',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',72,'number',1,0,NULL,'69329170340a1','سانتیمتر','',2,NULL,0,NULL),
(112,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',72,'number',0,0,NULL,'693291869af05','سانتیمتر','',3,NULL,0,NULL),
(113,'اکسسوری‌ها و امکانات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062c\\u06a9 \\u0622\\u0631\\u0627\\u0645\\u200c\\u0628\\u0646\\u062f\",\"\\u0644\\u0648\\u0644\\u0627 \\u0622\\u0631\\u0627\\u0645\\u200c\\u0628\\u0646\\u062f\",\"\\u0633\\u0648\\u067e\\u0631\\u0645\\u0627\\u0631\\u06a9\\u062a\",\"\\u0633\\u0628\\u062f \\u0631\\u06cc\\u0644\\u06cc\",\"\\u06a9\\u0634\\u0648\\u06cc \\u0636\\u062f\\u0636\\u0631\\u0628\\u0647\",\"\\u0622\\u0628\\u0686\\u06a9\\u0627\\u0646 \\u0641\\u0644\\u0632\\u06cc \\/ PVC\",\"\\u0646\\u0648\\u0631 \\u0645\\u062e\\u0641\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',72,'multipleSelect',0,0,NULL,'69329197efc22',NULL,'',11,NULL,0,NULL),
(114,'نوع دستگیره',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u062f\\u0648\\u0646 \\u062f\\u0633\\u062a\\u06af\\u06cc\\u0631\\u0647 (\\u0647\\u0646\\u062f\\u0644\\u0633)\",\"\\u062e\\u0637\\u06cc\",\"\\u0645\\u062e\\u0641\\u06cc\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0645\\u062f\\u0631\\u0646\"]','Modules\\Listing\\App\\Models\\SubCategory',72,'select',1,0,NULL,'693291ca48345',NULL,'',9,NULL,0,NULL),
(115,'شرایط نصب یا تحویل',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0646\\u0635\\u0628 \\u062f\\u0631 \\u0645\\u062d\\u0644\",\"\\u062a\\u062d\\u0648\\u06cc\\u0644 \\u0622\\u0645\\u0627\\u062f\\u0647\",\"\\u0646\\u06cc\\u0627\\u0632\\u0645\\u0646\\u062f \\u0628\\u0627\\u0632 \\u0648 \\u0628\\u0633\\u062a\\u0647 \\u06a9\\u0631\\u062f\\u0646\",\"\\u062a\\u062d\\u0648\\u06cc\\u0644 \\u0628\\u0627 \\u062d\\u0645\\u0644 \\u0631\\u0627\\u06cc\\u06af\\u0627\\u0646\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0647 \\u0633\\u0631\\u0627\\u0633\\u0631 \\u06a9\\u0634\\u0648\\u0631\",\"\\u062a\\u062d\\u0648\\u06cc\\u0644 \\u062d\\u0636\\u0648\\u0631\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',72,'select',1,0,NULL,'693291f02940b',NULL,'',10,NULL,0,NULL),
(117,'شکل جزیره / کانتر',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\\u06cc\",\"L \\u0634\\u06a9\\u0644\",\"U \\u0634\\u06a9\\u0644\",\"\\u06af\\u0631\\u062f\",\"\\u0628\\u06cc\\u0636\\u06cc\",\"\\u0633\\u0641\\u0627\\u0631\\u0634\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',73,'select',1,0,NULL,'693292bf2b67a',NULL,'',4,NULL,0,NULL),
(118,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628\",\"\\u0645\\u0644\\u0627\\u0645\\u06cc\\u0646\\u0647\",\"\\u0641\\u0644\\u0632\\u06cc\",\"\\u0628\\u062a\\u0646 \\u0627\\u06a9\\u0633\\u067e\\u0648\\u0632\",\"PVC\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',73,'select',1,0,NULL,'6932933a65ee7',NULL,'',5,NULL,0,NULL),
(119,'جنس صفحه (تاپ)',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0646\\u06af \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0633\\u0646\\u06af \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc\",\"\\u06a9\\u0648\\u0627\\u0631\\u062a\\u0632\",\"\\u0633\\u0631\\u0627\\u0645\\u06cc\\u06a9\",\"\\u0686\\u0648\\u0628\",\"PVC\",\"\\u0647\\u0627\\u06cc\\u200c\\u06af\\u0644\\u0627\\u0633\",\"\\u0627\\u0633\\u062a\\u06cc\\u0644\"]','Modules\\Listing\\App\\Models\\SubCategory',73,'select',1,0,NULL,'693293553e7d7',NULL,'',6,NULL,0,NULL),
(120,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',73,'number',1,0,NULL,'69329371439c7','سانتیمتر','',1,NULL,0,NULL),
(121,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',73,'number',1,0,NULL,'6932938ac67f2','سانتیمتر','',2,NULL,0,NULL),
(122,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',73,'number',1,0,NULL,'6932939daa63e','سانتیمتر','',3,NULL,0,NULL),
(123,'رنگ / تم رنگی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062a\\u06a9\\u200c\\u0631\\u0646\\u06af\",\"\\u062f\\u0648 \\u0631\\u0646\\u06af\",\"\\u0637\\u0631\\u062d \\u0686\\u0648\\u0628\",\"\\u0631\\u0646\\u06af \\u0633\\u0641\\u0627\\u0631\\u0634\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',73,'select',0,0,NULL,'693293b45eed0',NULL,'',7,NULL,0,NULL),
(124,'امکانات و ویژگی‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0634\\u0648\",\"\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a\",\"\\u0642\\u0641\\u0633\\u0647 \\u0628\\u0627\\u0632\",\"\\u062c\\u0627\\u06cc \\u0645\\u0627\\u06cc\\u06a9\\u0631\\u0648\\u0641\\u0631\",\"\\u062c\\u0627\\u06cc \\u0641\\u0631 \\u062a\\u0648\\u06a9\\u0627\\u0631\",\"\\u0633\\u06cc\\u0646\\u06a9 \\u0631\\u0648\\u06cc \\u062c\\u0632\\u06cc\\u0631\\u0647\",\"\\u06af\\u0627\\u0632 \\u0631\\u0648\\u0645\\u06cc\\u0632\\u06cc \\u0631\\u0648\\u06cc \\u062c\\u0632\\u06cc\\u0631\\u0647\",\"\\u067e\\u0631\\u06cc\\u0632 \\u062a\\u0648\\u06a9\\u0627\\u0631\",\"\\u0646\\u0648\\u0631 \\u0645\\u062e\\u0641\\u06cc\",\"\\u0645\\u06cc\\u0632 \\u0635\\u0628\\u062d\\u0627\\u0646\\u0647\\u200c\\u062e\\u0648\\u0631\\u06cc \\u0645\\u062a\\u0635\\u0644\",\"\\u067e\\u0627\\u06cc\\u0647 \\u0641\\u0644\\u0632\\u06cc \\/ \\u067e\\u0627\\u06cc\\u0647 \\u0686\\u0648\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',73,'multipleSelect',0,0,NULL,'693293e586710',NULL,'',9,NULL,0,NULL),
(125,'شرایط نصب / جابه‌جایی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0646\\u0635\\u0628 \\u0646\\u06cc\\u0627\\u0632 \\u062f\\u0627\\u0631\\u062f\",\"\\u0628\\u062f\\u0648\\u0646 \\u0646\\u06cc\\u0627\\u0632 \\u0628\\u0647 \\u0646\\u0635\\u0628\",\"\\u062c\\u0627\\u0628\\u0647\\u200c\\u062c\\u0627\\u06cc\\u06cc \\u0622\\u0633\\u0627\\u0646\",\"\\u0646\\u06cc\\u0627\\u0632\\u0645\\u0646\\u062f \\u0628\\u0627\\u0632 \\u0648 \\u0628\\u0633\\u062a\"]','Modules\\Listing\\App\\Models\\SubCategory',73,'select',1,0,NULL,'6932940cb1288',NULL,'',8,NULL,0,NULL),
(126,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0686\\u0648\\u0628\",\"\\u0641\\u0644\\u0632\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9 \\u0641\\u0634\\u0631\\u062f\\u0647\",\"MDF\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',75,'select',1,0,NULL,'693294b19614a',NULL,'',1,NULL,0,NULL),
(127,'جنس نشیمن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0641\\u0648\\u0645 \\u0633\\u0631\\u062f\",\"\\u0641\\u0648\\u0645 \\u06af\\u0631\\u0645\",\"\\u0686\\u0648\\u0628\\u06cc\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9\\u06cc\",\"\\u067e\\u0627\\u0631\\u0686\\u0647\\u200c\\u0627\\u06cc\",\"\\u0686\\u0631\\u0645\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',75,'select',0,0,NULL,'693294cee69b7',NULL,'',4,NULL,0,NULL),
(128,'روکش نشیمن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0627\\u0631\\u0686\\u0647\",\"\\u0686\\u0631\\u0645\",\"\\u0628\\u062f\\u0648\\u0646 \\u0631\\u0648\\u06a9\\u0634\"]','Modules\\Listing\\App\\Models\\SubCategory',75,'select',0,0,NULL,'693294e8ca252',NULL,'',5,NULL,0,NULL),
(129,'ارتفاع کلی صندلی',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',75,'number',1,0,NULL,'69329509382df','سانتیمتر','',2,NULL,0,NULL),
(130,'ارتفاع نشیمن صندلی',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',75,'number',1,0,NULL,'6932953d977ae','سانتیمتر','',3,NULL,0,NULL),
(131,'نوع پایه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0627\\u06cc\\u0647 \\u0641\\u0644\\u0632\\u06cc\",\"\\u067e\\u0627\\u06cc\\u0647 \\u0686\\u0648\\u0628\\u06cc\",\"\\u06cc\\u06a9\\u200c\\u062a\\u06a9\\u0647\",\"\\u0635\\u0644\\u06cc\\u0628\\u06cc\",\"\\u0647\\u0631\\u0645\\u06cc\",\"U \\u0634\\u06a9\\u0644\"]','Modules\\Listing\\App\\Models\\SubCategory',75,'select',1,0,NULL,'69329555979de',NULL,'',6,NULL,0,NULL),
(134,'کاربرد',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0635\\u0646\\u062f\\u0644\\u06cc \\u0627\\u067e\\u0646\",\"\\u0635\\u0646\\u062f\\u0644\\u06cc \\u062c\\u0632\\u06cc\\u0631\\u0647\",\"\\u0686\\u0647\\u0627\\u0631\\u067e\\u0627\\u06cc\\u0647 \\u06a9\\u0648\\u062a\\u0627\\u0647\",\"\\u0686\\u0647\\u0627\\u0631\\u067e\\u0627\\u06cc\\u0647 \\u0628\\u0644\\u0646\\u062f \\u06a9\\u0627\\u0646\\u062a\\u0631\",\"\\u0635\\u0646\\u062f\\u0644\\u06cc \\u0646\\u0647\\u0627\\u0631\\u062e\\u0648\\u0631\\u06cc \\u0622\\u0634\\u067e\\u0632\\u062e\\u0627\\u0646\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',75,'multipleSelect',1,0,NULL,'693295fa66693',NULL,'',7,NULL,0,NULL),
(135,'ویژگی‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0642\\u0627\\u0628\\u0644\\u06cc\\u062a \\u062a\\u0646\\u0638\\u06cc\\u0645 \\u0627\\u0631\\u062a\\u0641\\u0627\\u0639\",\"\\u0642\\u0627\\u0628\\u0644\\u06cc\\u062a \\u0686\\u0631\\u062e\\u0634\",\"\\u062f\\u0633\\u062a\\u0647\\u200c\\u062f\\u0627\\u0631\",\"\\u062a\\u06a9\\u06cc\\u0647\\u200c\\u06af\\u0627\\u0647\",\"\\u0631\\u06af\\u0644\\u0627\\u0698 \\u067e\\u0627\\u06cc\\u0647\",\"\\u0642\\u0627\\u0628\\u0644 \\u0634\\u0633\\u062a\\u0634\\u0648\",\"\\u0636\\u062f\\u0644\\u063a\\u0632\\u0634\",\"\\u067e\\u0627\\u06cc\\u0647\\u200c\\u0647\\u0627\\u06cc \\u0636\\u062f\\u062e\\u0634\"]','Modules\\Listing\\App\\Models\\SubCategory',75,'multipleSelect',1,0,NULL,'6932962468b8b',NULL,'',8,NULL,0,NULL),
(137,'نوع هود',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0634\\u0648\\u0645\\u06cc\\u0646\\u0647\\u200c\\u0627\\u06cc\",\"\\u0645\\u0648\\u0631\\u0628\",\"\\u0645\\u062e\\u0641\\u06cc\",\"\\u0632\\u06cc\\u0631\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a\\u06cc\",\"\\u062c\\u0632\\u06cc\\u0631\\u0647\\u200c\\u0627\\u06cc\",\"\\u0622\\u0633\\u0627\\u0646\\u0633\\u0648\\u0631\\u06cc (\\u0628\\u0627\\u0644\\u0627\\u0628\\u0631)\"]','Modules\\Listing\\App\\Models\\SubCategory',76,'select',1,0,NULL,'693297850af3d',NULL,'',1,NULL,0,NULL),
(138,'عرض هود',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',76,'number',1,0,NULL,'6932979ca317e','سانتیمتر','',2,NULL,0,NULL),
(139,'ارتفاع هود',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[]','Modules\\Listing\\App\\Models\\SubCategory',76,'number',1,0,NULL,'693297c6bc917','سانتیمتر','',3,NULL,0,NULL),
(140,'عمق هود',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',76,'number',1,0,NULL,'693297da26254','سانتیمتر','',4,NULL,0,NULL),
(141,'قدرت مکش (CFM)',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',76,'number',0,0,NULL,'693297f5ce9af','متر مکعب بر ساعت','',7,NULL,0,NULL),
(142,'نوع موتور',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062a\\u0648\\u0631\\u0628\\u06cc\\u0646\\u06cc\",\"\\u062d\\u0644\\u0632\\u0648\\u0646\\u06cc\",\"\\u0686\\u0646\\u062f\\u0633\\u0631\\u0639\\u062a\\u0647\",\"\\u062a\\u06a9\\u0646\\u0648\\u0644\\u0648\\u0698\\u06cc BLDC (\\u06a9\\u0645\\u200c\\u0645\\u0635\\u0631\\u0641 \\u0648 \\u06a9\\u0645\\u200c\\u0635\\u062f\\u0627)\"]','Modules\\Listing\\App\\Models\\SubCategory',76,'select',1,0,NULL,'693298160f62f',NULL,'',8,NULL,0,NULL),
(143,'تعداد دور موتور',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"3 \\u062f\\u0648\\u0631\",\"4 \\u062f\\u0648\\u0631\",\"\\u0644\\u0645\\u0633\\u06cc \\u0686\\u0646\\u062f\\u062d\\u0627\\u0644\\u062a\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',76,'select',1,0,NULL,'6932983a27a5f',NULL,'',9,NULL,0,NULL),
(144,'صدای دستگاه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',76,'number',0,0,NULL,'69329852c721f','دسی‌بل','',14,NULL,0,NULL),
(145,'نوع فیلتر',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0622\\u0644\\u0648\\u0645\\u06cc\\u0646\\u06cc\\u0648\\u0645\\u06cc \\u0686\\u0646\\u062f\\u0644\\u0627\\u06cc\\u0647\",\"\\u0630\\u063a\\u0627\\u0644\\u06cc (\\u06a9\\u0631\\u0628\\u0646\\u06cc)\",\"\\u0642\\u0627\\u0628\\u0644 \\u0634\\u0633\\u062a\\u0634\\u0648 \\/ \\u063a\\u06cc\\u0631\\u0642\\u0627\\u0628\\u0644\\u200c\\u0634\\u0633\\u062a\\u0634\\u0648\"]','Modules\\Listing\\App\\Models\\SubCategory',76,'select',0,0,NULL,'693298f8d0220',NULL,'',10,NULL,0,NULL),
(146,'نوع روشنایی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"LED\",\"SMD\",\"\\u0647\\u0627\\u0644\\u0648\\u0698\\u0646\"]','Modules\\Listing\\App\\Models\\SubCategory',76,'select',0,0,NULL,'6932991f056b0',NULL,'',11,NULL,0,NULL),
(147,'سنسورها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0646\\u0633\\u0648\\u0631 \\u062f\\u0648\\u062f\",\"\\u0633\\u0646\\u0633\\u0648\\u0631 \\u062d\\u0631\\u0627\\u0631\\u062a\",\"\\u0633\\u0646\\u0633\\u0648\\u0631 \\u06af\\u0627\\u0632\",\"\\u062e\\u0627\\u0645\\u0648\\u0634\\u06cc \\u062e\\u0648\\u062f\\u06a9\\u0627\\u0631\"]','Modules\\Listing\\App\\Models\\SubCategory',76,'select',1,0,NULL,'69329932ef286',NULL,'',12,NULL,0,NULL),
(148,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0634\\u06cc\\u0634\\u0647 \\u0633\\u06a9\\u0648\\u0631\\u06cc\\u062a\",\"\\u0627\\u0633\\u062a\\u06cc\\u0644\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc \\u0627\\u0633\\u062a\\u06cc\\u0644 \\u0648 \\u0634\\u06cc\\u0634\\u0647\",\"\\u0648\\u0631\\u0642 \\u0631\\u0646\\u06af\\u06cc \\u0627\\u0644\\u06a9\\u062a\\u0631\\u0648\\u0627\\u0633\\u062a\\u0627\\u062a\\u06cc\\u06a9\"]','Modules\\Listing\\App\\Models\\SubCategory',76,'select',1,0,NULL,'6932997f635de',NULL,'',13,NULL,0,NULL),
(149,'قابلیت‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062a\\u0627\\u06cc\\u0645\\u0631\",\"\\u0631\\u06cc\\u0645\\u0648\\u062a\\u200c\\u062f\\u0627\\u0631\",\"\\u0646\\u0645\\u0627\\u06cc\\u0634\\u06af\\u0631 \\u062f\\u06cc\\u062c\\u06cc\\u062a\\u0627\\u0644\",\"\\u0645\\u06a9\\u0634 \\u0633\\u0647\\u200c\\u062c\\u0647\\u062a\\u0647\",\"\\u062d\\u0627\\u0644\\u062a \\u062a\\u0648\\u0631\\u0628\\u0648\",\"\\u0641\\u06cc\\u0644\\u062a\\u0631 \\u0622\\u0646\\u062a\\u06cc\\u200c\\u06af\\u0631\\u06cc\\u0633\",\"\\u0642\\u0627\\u0628\\u0644\\u06cc\\u062a \\u062a\\u0646\\u0638\\u06cc\\u0645 \\u0627\\u0631\\u062a\\u0641\\u0627\\u0639 \\u062f\\u0648\\u062f\\u06a9\\u0634\"]','Modules\\Listing\\App\\Models\\SubCategory',76,'multipleSelect',1,0,NULL,'693299a77d60c',NULL,'',15,NULL,0,NULL),
(150,'قطر خروجی دودکش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"10 \\u0633\\u0627\\u0646\\u062a\\u06cc \\u0645\\u062a\\u0631\",\"12.5 \\u0633\\u0627\\u0646\\u062a\\u06cc \\u0645\\u062a\\u0631\",\"15 \\u0633\\u0627\\u0646\\u062a\\u06cc \\u0645\\u062a\\u0631\"]','Modules\\Listing\\App\\Models\\SubCategory',76,'select',1,0,NULL,'693299f62acc3',NULL,'',16,NULL,0,NULL),
(151,'گارانتی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',76,'checkBox',1,0,NULL,'69329a1e1b6f7',NULL,'',6,NULL,0,NULL),
(152,'برند',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable|max:256\"','null','Modules\\Listing\\App\\Models\\SubCategory',76,'text',1,0,NULL,'69329a48652d2',NULL,'',5,NULL,0,NULL),
(153,'نوع سینک',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0631\\u0648\\u06a9\\u0627\\u0631\",\"\\u062a\\u0648\\u06a9\\u0627\\u0631\",\"\\u0632\\u06cc\\u0631\\u06a9\\u0627\\u0631\",\"\\u0646\\u06cc\\u0645\\u0647\\u200c\\u062a\\u0648\\u06a9\\u0627\\u0631\"]','Modules\\Listing\\App\\Models\\SubCategory',77,'select',1,0,NULL,'69329b7f4362a',NULL,'',3,NULL,0,NULL),
(154,'جنس سینک',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0627\\u0633\\u062a\\u06cc\\u0644\",\"\\u06af\\u0631\\u0627\\u0646\\u06cc\\u062a\\u06cc\",\"\\u06a9\\u0627\\u0645\\u067e\\u0648\\u0632\\u06cc\\u062a\",\"\\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\",\"\\u0686\\u062f\\u0646 \\u0644\\u0639\\u0627\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',77,'select',1,0,NULL,'69329b9a6defa',NULL,'',6,NULL,0,NULL),
(155,'تعداد لگن',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u062a\\u06a9 \\u0644\\u06af\\u0646\",\"\\u062f\\u0648 \\u0644\\u06af\\u0646\",\"\\u0644\\u06af\\u0646 + \\u0633\\u06cc\\u0646\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',77,'select',1,0,NULL,'69329bae5648c',NULL,'',4,NULL,0,NULL),
(156,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',77,'number',1,0,NULL,'69329bc6397a0','سانتیمتر','',1,NULL,0,NULL),
(157,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',77,'number',1,0,NULL,'69329bda2f825','سانتیمتر','',2,NULL,0,NULL),
(158,'عمق لگن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',77,'number',1,0,NULL,'69329be9e8228','سانتیمتر','',5,NULL,0,NULL),
(159,'ضخامت ورق',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',77,'number',0,0,NULL,'69329c1ccd237','میلیمتر','',7,NULL,0,NULL),
(160,'جهت سینی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u06cc\\u0646\\u06cc \\u0633\\u0645\\u062a \\u0686\\u067e\",\"\\u0633\\u06cc\\u0646\\u06cc \\u0633\\u0645\\u062a \\u0631\\u0627\\u0633\\u062a\",\"\\u0628\\u062f\\u0648\\u0646 \\u0633\\u06cc\\u0646\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',77,'select',0,0,NULL,'69329c3eb41cc',NULL,'',8,NULL,0,NULL),
(161,'نوع فینیش استیل',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u0631\\u0627\\u0642\",\"\\u0645\\u0627\\u062a\",\"\\u0634\\u0627\\u06cc\\u0646\",\"\\u0636\\u062f\\u062e\\u0634\"]','Modules\\Listing\\App\\Models\\SubCategory',77,'select',0,0,NULL,'69329c6c65d42',NULL,'',9,NULL,0,NULL),
(162,'لوازم همراه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u06cc\\u0641\\u0648\\u0646\",\"\\u062a\\u062e\\u062a\\u0647 \\u062e\\u0631\\u062f\\u06a9\\u0646\",\"\\u0633\\u0628\\u062f\",\"\\u0622\\u0628\\u06a9\\u0634\",\"\\u0646\\u0648\\u0627\\u0631 \\u0622\\u0628\\u200c\\u0628\\u0646\\u062f\\u06cc\",\"\\u0634\\u06cc\\u0631\",\"\\u062c\\u0627\\u0645\\u0627\\u06cc\\u0639\"]','Modules\\Listing\\App\\Models\\SubCategory',77,'multipleSelect',0,0,NULL,'69329c869fb09',NULL,'',10,NULL,0,NULL),
(163,'نوع شیر',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0634\\u06cc\\u0631 \\u0634\\u0627\\u0648\\u0631\\u06cc\",\"\\u0634\\u06cc\\u0631 \\u062b\\u0627\\u0628\\u062a\",\"\\u0634\\u06cc\\u0631 \\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc\",\"\\u0634\\u06cc\\u0631 \\u0634\\u06cc\\u0644\\u0646\\u06af\\u200c\\u062f\\u0627\\u0631 \\u062d\\u0631\\u0641\\u0647\\u200c\\u0627\\u06cc (\\u0641\\u0646\\u0631\\u06cc)\"]','Modules\\Listing\\App\\Models\\SubCategory',109,'select',1,0,NULL,'69329d2bf1acb',NULL,'',1,NULL,0,NULL),
(164,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u0631\\u0646\\u062c\",\"\\u0627\\u0633\\u062a\\u06cc\\u0644\",\"\\u0622\\u0644\\u06cc\\u0627\\u0698 \\u0632\\u0627\\u0645\\u0627\\u06a9\"]','Modules\\Listing\\App\\Models\\SubCategory',109,'select',1,0,NULL,'69329eb340ae9',NULL,'',3,NULL,0,NULL),
(165,'جنس پوشش/آبکاری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0631\\u0648\\u0645\",\"\\u0646\\u06cc\\u06a9\\u0644\",\"\\u0637\\u0644\\u0627\\u06cc\\u06cc\",\"\\u0645\\u0634\\u06a9\\u06cc \\u0645\\u0627\\u062a\",\"\\u0631\\u0632\\u06af\\u0644\\u062f\",\"\\u0633\\u0641\\u06cc\\u062f\"]','Modules\\Listing\\App\\Models\\SubCategory',109,'select',1,0,NULL,'69329ec491fb4',NULL,'',4,NULL,0,NULL),
(166,'امکانات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0631\\u062f \\u0648 \\u06af\\u0631\\u0645\",\"\\u062e\\u0631\\u0648\\u062c\\u06cc \\u0622\\u0628 \\u062f\\u0648\\u062d\\u0627\\u0644\\u062a\\u0647\",\"\\u0646\\u0627\\u0632\\u0644 \\u0636\\u062f \\u0631\\u0633\\u0648\\u0628\",\"\\u0633\\u0631\\u0634\\u06cc\\u0631 \\u067e\\u0631\\u0644\\u0627\\u062a\\u0648\\u0631\",\"\\u0686\\u0631\\u062e\\u0634 \\u06f3\\u06f6\\u06f0 \\u062f\\u0631\\u062c\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',109,'multipleSelect',1,0,NULL,'69329edb1ee1d',NULL,'',5,NULL,0,NULL),
(167,'گارانتی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',109,'checkBox',1,0,NULL,'69329f1767874',NULL,'',2,NULL,0,NULL),
(168,'جنس (متریال)',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"MDF\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0641\\u0644\\u0632\",\"PVC\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',78,'select',1,0,NULL,'69329f9d86222',NULL,'',4,NULL,0,NULL),
(169,'نوع شلف / قفسه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc\",\"\\u0627\\u06cc\\u0633\\u062a\\u0627\\u062f\\u0647\",\"\\u0622\\u0648\\u06cc\\u0632\",\"\\u062f\\u0627\\u062e\\u0644 \\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a\",\"\\u0631\\u0648\\u06cc \\u0645\\u06cc\\u0632 \\/ \\u06a9\\u0627\\u0646\\u062a\\u0631\"]','Modules\\Listing\\App\\Models\\SubCategory',78,'select',0,0,NULL,'69329faeab117',NULL,'',5,NULL,0,NULL),
(170,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',78,'number',1,0,NULL,'69329fc7096d7','سانتیمتر','',1,NULL,0,NULL),
(171,'عرض / عمق',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',78,'number',1,0,NULL,'69329fdd154d2','سانتیمتر','',2,NULL,0,NULL),
(172,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',78,'number',1,0,NULL,'69329ff417802','سانتیمتر','',3,NULL,0,NULL),
(173,'تعداد طبقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',78,'number',1,0,NULL,'6932a0001f65f','طبقه','',6,NULL,0,NULL),
(174,'نوع نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u06cc\\u0686 \\u0648 \\u0631\\u0648\\u0644\\u200c\\u067e\\u0644\\u0627\\u06a9\",\"\\u0628\\u062f\\u0648\\u0646 \\u0646\\u06cc\\u0627\\u0632 \\u0628\\u0647 \\u0646\\u0635\\u0628\",\"\\u0686\\u0633\\u0628\\u06cc\",\"\\u0622\\u0648\\u06cc\\u0632\"]','Modules\\Listing\\App\\Models\\SubCategory',78,'select',0,0,NULL,'6932a023497ed',NULL,'',7,NULL,0,NULL),
(175,'تحمل وزن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0645 (\\u062a\\u0627 \\u06f5 \\u06a9\\u06cc\\u0644\\u0648)\",\"\\u0645\\u062a\\u0648\\u0633\\u0637 (\\u06f5 \\u062a\\u0627 \\u06f1\\u06f5 \\u06a9\\u06cc\\u0644\\u0648)\",\"\\u0632\\u06cc\\u0627\\u062f (\\u06f1\\u06f5 \\u06a9\\u06cc\\u0644\\u0648 \\u0628\\u0647 \\u0628\\u0627\\u0644\\u0627)\"]','Modules\\Listing\\App\\Models\\SubCategory',78,'select',0,0,NULL,'6932a03a4bffa',NULL,'',8,NULL,0,NULL),
(176,'کاربرد',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0646\\u06af\\u0647\\u062f\\u0627\\u0631\\u06cc \\u0627\\u062f\\u0648\\u06cc\\u0647\",\"\\u0646\\u06af\\u0647\\u062f\\u0627\\u0631\\u06cc \\u0638\\u0631\\u0648\\u0641\",\"\\u062f\\u06a9\\u0648\\u0631\\u06cc\",\"\\u0642\\u0641\\u0633\\u0647 \\u0686\\u0646\\u062f\\u0645\\u0646\\u0638\\u0648\\u0631\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',78,'multipleSelect',0,0,NULL,'6932a05012951',NULL,'',9,NULL,0,NULL),
(177,'قابلیت‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 \\u0631\\u0637\\u0648\\u0628\\u062a\",\"\\u0636\\u062f\\u062e\\u0634\",\"\\u0642\\u0627\\u0628\\u0644\\u06cc\\u062a \\u062c\\u0627\\u0628\\u0647\\u200c\\u062c\\u0627\\u06cc\\u06cc \\u0622\\u0633\\u0627\\u0646\",\"\\u0627\\u0645\\u06a9\\u0627\\u0646 \\u062a\\u0646\\u0638\\u06cc\\u0645 \\u0627\\u0631\\u062a\\u0641\\u0627\\u0639 \\u0637\\u0628\\u0642\\u0627\\u062a\"]','Modules\\Listing\\App\\Models\\SubCategory',78,'multipleSelect',0,0,NULL,'6932a0712ebf8',NULL,'',10,NULL,0,NULL),
(178,'نوع نورپردازی',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0686\\u0631\\u0627\\u063a \\u0633\\u0642\\u0641\\u06cc (\\u0644\\u0648\\u0633\\u062a\\u0631 \\/ \\u0633\\u0642\\u0641\\u06cc \\u062a\\u0648\\u06a9\\u0627\\u0631)\",\"\\u0686\\u0631\\u0627\\u063a \\u0622\\u0648\\u06cc\\u0632 \\/ Pendant\",\"\\u0686\\u0631\\u0627\\u063a \\u062e\\u0637\\u06cc (Linear)\",\"\\u0646\\u0648\\u0631 \\u0645\\u062e\\u0641\\u06cc (LED \\u0632\\u06cc\\u0631\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a)\",\"\\u0647\\u0627\\u0644\\u0648\\u0698\\u0646 \\/ Spotlight\",\"\\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc \\/ Wall Light\"]','Modules\\Listing\\App\\Models\\SubCategory',79,'select',1,0,NULL,'6932a0c09854e',NULL,'',1,NULL,0,NULL),
(179,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0641\\u0644\\u0632\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\",\"\\u0686\\u0648\\u0628\"]','Modules\\Listing\\App\\Models\\SubCategory',79,'select',1,0,NULL,'6932a0d9d05af',NULL,'',2,NULL,0,NULL),
(180,'رنگ نور / دمای رنگ',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0641\\u06cc\\u062f \\u0633\\u0631\\u062f\",\"\\u0633\\u0641\\u06cc\\u062f \\u06af\\u0631\\u0645\",\"\\u0632\\u0631\\u062f\",\"RGB \\/ \\u0642\\u0627\\u0628\\u0644 \\u062a\\u063a\\u06cc\\u06cc\\u0631\"]','Modules\\Listing\\App\\Models\\SubCategory',79,'select',1,0,NULL,'6932a0f04e235',NULL,'',3,NULL,0,NULL),
(181,'میزان روشنایی (لومن)',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0645 (\\u062a\\u0627 500 \\u0644\\u0648\\u0645\\u0646)\",\"\\u0645\\u062a\\u0648\\u0633\\u0637 (500\\u20131000 \\u0644\\u0648\\u0645\\u0646)\",\"\\u0632\\u06cc\\u0627\\u062f (1000 \\u0644\\u0648\\u0645\\u0646 \\u0628\\u0647 \\u0628\\u0627\\u0644\\u0627)\"]','Modules\\Listing\\App\\Models\\SubCategory',79,'select',1,0,NULL,'6932a106043cf',NULL,'',4,NULL,0,NULL),
(182,'نوع منبع نور',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"LED\",\"\\u0647\\u0627\\u0644\\u0648\\u0698\\u0646\",\"\\u0641\\u0644\\u0648\\u0631\\u0633\\u0646\\u062a\",\"\\u0631\\u0634\\u062a\\u0647\\u200c\\u0627\\u06cc \\/ E27\",\"SMD\"]','Modules\\Listing\\App\\Models\\SubCategory',79,'select',1,0,NULL,'6932a11e5b291',NULL,'',5,NULL,0,NULL),
(183,'شکل و طراحی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06af\\u0631\\u062f\",\"\\u0645\\u0631\\u0628\\u0639 \\/ \\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\\u06cc\",\"\\u062e\\u0637\\u06cc \\/ \\u062e\\u0637\\u06cc-\\u0622\\u0648\\u06cc\\u0632\",\"\\u0645\\u062f\\u0631\\u0646\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\"]','Modules\\Listing\\App\\Models\\SubCategory',79,'select',1,0,NULL,'6932a1333066f',NULL,'',6,NULL,0,NULL),
(184,'قابلیت نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0642\\u0641\",\"\\u062f\\u06cc\\u0648\\u0627\\u0631\",\"\\u0632\\u06cc\\u0631 \\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a\",\"\\u0622\\u0648\\u06cc\\u0632 \\u0627\\u0632 \\u0633\\u0642\\u0641\",\"\\u0642\\u0627\\u0628\\u0644 \\u062c\\u0627\\u0628\\u0647\\u200c\\u062c\\u0627\\u06cc\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',79,'select',1,0,NULL,'6932a14c6a2fb',NULL,'',7,NULL,0,NULL),
(185,'امکانات ویژه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0646\\u062a\\u0631\\u0644 \\u0627\\u0632 \\u0631\\u0627\\u0647 \\u062f\\u0648\\u0631\",\"\\u0633\\u0646\\u0633\\u0648\\u0631 \\u062d\\u0631\\u06a9\\u062a\\u06cc\",\"\\u062a\\u0627\\u06cc\\u0645\\u0631\",\"\\u0636\\u062f \\u0622\\u0628 \\/ \\u0636\\u062f \\u0631\\u0637\\u0648\\u0628\\u062a\",\"\\u062a\\u0646\\u0638\\u06cc\\u0645 \\u0646\\u0648\\u0631\"]','Modules\\Listing\\App\\Models\\SubCategory',79,'multipleSelect',1,0,NULL,'6932a16ee3a30',NULL,'',8,NULL,0,NULL),
(186,'نوع محصول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u06a9\\u0627\\u0634\\u06cc \\u0628\\u06cc\\u0646\\u200c\\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a\\u06cc\",\"\\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\",\"\\u0627\\u0633\\u062a\\u06cc\\u0644\",\"\\u067e\\u06cc\\u200c\\u0648\\u06cc\\u200c\\u0633\\u06cc \\/ \\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9\\u06cc\",\"\\u0633\\u0646\\u06af \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u06a9\\u0627\\u0645\\u067e\\u0648\\u0632\\u06cc\\u062a\"]','Modules\\Listing\\App\\Models\\SubCategory',81,'select',1,0,NULL,'6932a30b1ad1d',NULL,'',1,NULL,0,NULL),
(187,'طول تایل / صفحه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0634\\u06cc\\u0634\\u0647\",\"\",\"\\u0633\\u0631\\u0627\\u0645\\u06cc\\u06a9\",\"\",\"\\u0627\\u0633\\u062a\\u06cc\\u0644\",\"\",\"PVC\",\"\",\"\\u0633\\u0646\\u06af \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',81,'number',0,0,NULL,'6932a3224f58c','سانتیمتر','',2,NULL,0,NULL),
(188,'عرض تایل / صفحه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',81,'number',0,0,NULL,'6932a35a883f6','سانتیمتر','',3,NULL,0,NULL),
(189,'ضخامت تایل / صفحه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',81,'number',0,0,NULL,'6932a37316185','سانتیمتر','',4,NULL,0,NULL),
(190,'طرح / شکل',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0627\\u062f\\u0647\",\"\\u0634\\u0637\\u0631\\u0646\\u062c\\u06cc \\/ \\u0645\\u0631\\u0628\\u0639\\u06cc\",\"\\u062e\\u0637\\u06cc \\/ \\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\\u06cc\",\"\\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc \\u06cc\\u06a9\\u200c\\u062a\\u06a9\\u0647\",\"\\u0637\\u0631\\u062d \\u0633\\u0646\\u06af \\/ \\u0645\\u0631\\u0645\\u0631\",\"\\u0637\\u0631\\u062d \\u0633\\u0641\\u0627\\u0631\\u0634\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',81,'select',1,0,NULL,'6932a3856db10',NULL,'',6,NULL,0,NULL),
(191,'قابلیت نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0633\\u0628\\u06cc\",\"\\u067e\\u06cc\\u0686 \\u0648 \\u0631\\u0648\\u0644\\u200c\\u067e\\u0644\\u0627\\u06a9\",\"\\u06a9\\u0634\\u0648\\u06cc\\u06cc \\/ \\u0641\\u06cc\\u06a9\\u0633\",\"\\u0622\\u0645\\u0627\\u062f\\u0647 \\u0646\\u0635\\u0628\"]','Modules\\Listing\\App\\Models\\SubCategory',81,'select',1,0,NULL,'6932a3a039fea',NULL,'',7,NULL,0,NULL),
(192,'کاربرد',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u06cc\\u0646 \\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0622\\u0634\\u067e\\u0632\\u062e\\u0627\\u0646\\u0647\",\"\\u062f\\u06cc\\u0648\\u0627\\u0631 \\u067e\\u0634\\u062a \\u0633\\u06cc\\u0646\\u06a9\",\"\\u062f\\u06a9\\u0648\\u0631\\u0627\\u062a\\u06cc\\u0648\"]','Modules\\Listing\\App\\Models\\SubCategory',81,'multipleSelect',1,0,NULL,'6932a3bc97ec4',NULL,'',5,NULL,0,NULL),
(193,'مقاومت و استحکام',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0636\\u062f \\u0622\\u0628 \\/ \\u0631\\u0637\\u0648\\u0628\\u062a\",\"\\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 \\u062d\\u0631\\u0627\\u0631\\u062a\",\"\\u0636\\u062f \\u062e\\u0634\"]','Modules\\Listing\\App\\Models\\SubCategory',81,'multipleSelect',1,0,NULL,'6932a3da62113',NULL,'',8,NULL,0,NULL),
(194,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',108,'number',1,0,NULL,'6932a4b1ecb7a','سانتیمتر','',2,NULL,0,NULL),
(195,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',108,'number',1,0,NULL,'6932a4c3836ce','سانتیمتر','',3,NULL,0,NULL),
(196,'ضخامت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable|max:256\"','null','Modules\\Listing\\App\\Models\\SubCategory',108,'text',1,0,NULL,'6932a4d50f3a1',NULL,'',4,NULL,0,NULL),
(197,'نوع محصول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0635\\u0641\\u062d\\u0647 \\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a MDF\",\"\\u0635\\u0641\\u062d\\u0647 \\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0686\\u0648\\u0628\\u06cc\",\"\\u0635\\u0641\\u062d\\u0647 \\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0633\\u0646\\u06af \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0635\\u0641\\u062d\\u0647 \\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0633\\u0646\\u06af \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc\",\"\\u0635\\u0641\\u062d\\u0647 \\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u06a9\\u0648\\u0627\\u0631\\u062a\\u0632\",\"\\u0635\\u0641\\u062d\\u0647 \\u06a9\\u0627\\u0628\\u06cc\\u0646\\u062a \\u0633\\u0631\\u0627\\u0645\\u06cc\\u06a9\\u06cc\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc \\/ \\u0633\\u0641\\u0627\\u0631\\u0634\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',108,'select',1,0,NULL,'6932a4e24b8f1',NULL,'',1,NULL,0,NULL),
(198,'لبه‌ها / نوع برش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0644\\u0628\\u0647 \\u0635\\u0627\\u0641\",\"\\u0644\\u0628\\u0647 \\u0647\\u0644\\u0627\\u0644\\u06cc\",\"\\u0644\\u0628\\u0647 \\u0645\\u0646\\u062d\\u0646\\u06cc \\/ \\u0633\\u0641\\u0627\\u0631\\u0634\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',108,'select',1,0,NULL,'6932a4fa8a1ca',NULL,'',5,NULL,0,NULL),
(199,'رنگ / طرح سطح',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0641\\u06cc\\u062f\",\"\\u0645\\u0634\\u06a9\\u06cc\",\"\\u062e\\u0627\\u06a9\\u0633\\u062a\\u0631\\u06cc\",\"\\u0637\\u0631\\u062d \\u0686\\u0648\\u0628\",\"\\u0637\\u0631\\u062d \\u0633\\u0646\\u06af\",\"\\u0631\\u0646\\u06af \\u0633\\u0641\\u0627\\u0631\\u0634\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',108,'select',1,0,NULL,'6932a515d7789',NULL,'',6,NULL,0,NULL),
(200,'مقاومت و استحکام',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 \\u062d\\u0631\\u0627\\u0631\\u062a\",\"\\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 \\u0631\\u0637\\u0648\\u0628\\u062a\",\"\\u0636\\u062f \\u062e\\u0637 \\u0648 \\u062e\\u0634\"]','Modules\\Listing\\App\\Models\\SubCategory',108,'multipleSelect',1,0,NULL,'6932a52f25f14',NULL,'',7,NULL,0,NULL),
(201,'نوع محصول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u062a\\u062e\\u062a \\u062e\\u0648\\u0627\\u0628 \\u06cc\\u06a9 \\u0646\\u0641\\u0631\\u0647\",\"\\u062a\\u062e\\u062a \\u062e\\u0648\\u0627\\u0628 \\u062f\\u0648 \\u0646\\u0641\\u0631\\u0647\",\"\\u0633\\u0631\\u0648\\u06cc\\u0633 \\u062e\\u0648\\u0627\\u0628 \\u06a9\\u0627\\u0645\\u0644 (\\u062a\\u062e\\u062a + \\u06a9\\u0645\\u062f + \\u062f\\u0631\\u0627\\u0648\\u0631)\",\"\\u062a\\u062e\\u062a \\u062e\\u0648\\u0627\\u0628 \\u0646\\u0648\\u0632\\u0627\\u062f \\/ \\u06a9\\u0648\\u062f\\u06a9\",\"\\u062a\\u062e\\u062a \\u062e\\u0648\\u0627\\u0628 \\u0646\\u0648\\u062c\\u0648\\u0627\\u0646\",\"\\u062a\\u062e\\u062a \\u062a\\u0627\\u0634\\u0648 \\/ \\u06a9\\u0645\\u062c\\u0627\"]','Modules\\Listing\\App\\Models\\SubCategory',82,'select',1,0,NULL,'6932a5d36a94b',NULL,'',4,NULL,0,NULL),
(202,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"MDF\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0641\\u0644\\u0632\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',82,'select',1,0,NULL,'6932a5e341471',NULL,'',5,NULL,0,NULL),
(203,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',82,'number',1,0,NULL,'6932a5fe39833','سانتیمتر','',1,NULL,0,NULL),
(204,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',82,'number',1,0,NULL,'6932a63c2cd1b','سانتیمتر','',2,NULL,0,NULL),
(205,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',82,'number',1,0,NULL,'6932a64800a41','سانتیمتر','',3,NULL,0,NULL),
(206,'ویژگی‌های خاص',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062a\\u062e\\u062a \\u0628\\u0627 \\u0642\\u0627\\u0628\\u0644\\u06cc\\u062a \\u062a\\u0646\\u0638\\u06cc\\u0645 \\u0627\\u0631\\u062a\\u0641\\u0627\\u0639\",\"\\u062a\\u062e\\u062a \\u0628\\u0627 \\u0646\\u0648\\u0631 \\u0645\\u062e\\u0641\\u06cc\",\"\\u062a\\u062e\\u062a \\u0628\\u0627 \\u062c\\u0627\\u06cc \\u0630\\u062e\\u06cc\\u0631\\u0647\\u200c\\u0633\\u0627\\u0632\\u06cc\",\"\\u062a\\u062e\\u062a \\u0628\\u0627 \\u062a\\u0627\\u062c \\u0648 \\u0633\\u0631 \\u062a\\u062e\\u062a\",\"\\u062a\\u062e\\u062a \\u06a9\\u0645\\u062c\\u0627 (\\u062a\\u062e\\u062a \\u062a\\u0627\\u0634\\u0648)\"]','Modules\\Listing\\App\\Models\\SubCategory',82,'multipleSelect',1,0,NULL,'6932a65383234',NULL,'',6,NULL,0,NULL),
(207,'متعلقات محصول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u0627 \\u062a\\u0634\\u06a9\",\"\\u0628\\u062f\\u0648\\u0646 \\u062a\\u0634\\u06a9\",\"\\u06a9\\u0641\\u06cc \\u0641\\u0644\\u0632\\u06cc\",\"\\u06a9\\u0641\\u06cc MDF\",\"\\u06a9\\u0634\\u0648 \\u062f\\u0627\\u0631\"]','Modules\\Listing\\App\\Models\\SubCategory',82,'multipleSelect',1,0,NULL,'6932a686581ae',NULL,'',7,NULL,0,NULL),
(208,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0646\\u0626\\u0648\\u067e\\u0627\\u0646\",\"\\u0641\\u0644\\u0632\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',87,'select',1,0,NULL,'693498f399a40',NULL,'',4,NULL,0,NULL),
(209,'جنس طبقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u0641\\u0644\\u0632\"]','Modules\\Listing\\App\\Models\\Category',87,'select',1,0,NULL,'69349908c103e',NULL,'',5,NULL,0,NULL),
(210,'تعداد طبقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',87,'number',1,0,NULL,'6934991d71668','عدد','',6,NULL,0,NULL),
(211,'نوع نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u06cc\\u0633\\u062a\\u0627\\u062f\\u0647\",\"\\u0646\\u0635\\u0628 \\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc\",\"\\u062a\\u06a9\\u06cc\\u0647\\u200c\\u06af\\u0627\\u0647\\u06cc\",\"\\u0645\\u0627\\u0698\\u0648\\u0644\\u0627\\u0631 \\u0642\\u0627\\u0628\\u0644 \\u062c\\u0627\\u0628\\u0647\\u200c\\u062c\\u0627\\u06cc\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',87,'select',1,0,NULL,'6934993575392',NULL,'',7,NULL,0,NULL),
(212,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\Category',87,'number',1,0,NULL,'6934994f46cab','سانتیمتر','',1,NULL,0,NULL),
(213,'عرض / عمق',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',87,'number',1,0,NULL,'693499656b2cd','سانتیمتر','',2,NULL,0,NULL),
(214,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\Category',87,'number',1,0,NULL,'6934997ce2b05','سانتیمتر','',3,NULL,0,NULL),
(215,'ویژگی‌های خاص',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0642\\u0627\\u0628\\u0644\\u06cc\\u062a \\u062a\\u0646\\u0638\\u06cc\\u0645 \\u0627\\u0631\\u062a\\u0641\\u0627\\u0639 \\u0637\\u0628\\u0642\\u0627\\u062a\",\"\\u0636\\u062f\\u062e\\u0634\",\"\\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 \\u0631\\u0637\\u0648\\u0628\\u062a\",\"\\u0628\\u0627 \\u062f\\u0631\\u0628 \\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\",\"\\u0628\\u0627 \\u062f\\u0631\\u0628 \\u06a9\\u0634\\u0648\\u06cc\\u06cc\",\"\\u0647\\u0645\\u0631\\u0627\\u0647 \\u0628\\u0627 \\u06a9\\u0634\\u0648\"]','Modules\\Listing\\App\\Models\\Category',87,'multipleSelect',1,0,NULL,'69349988de689',NULL,'',8,NULL,0,NULL),
(216,'شکل آینه',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u06af\\u0631\\u062f\",\"\\u0628\\u06cc\\u0636\\u06cc\",\"\\u0645\\u0631\\u0628\\u0639\",\"\\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\",\"\\u0646\\u0627 \\u0645\\u062a\\u0642\\u0627\\u0631\\u0646\",\"\\u0686\\u0646\\u062f\\u0636\\u0644\\u0639\\u06cc\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc \\/ \\u0622\\u0631\\u062a\\u06cc\\u0633\\u062a\\u06cc\\u06a9\"]','Modules\\Listing\\App\\Models\\Category',89,'select',1,0,NULL,'69349add9758d',NULL,'',4,NULL,0,NULL),
(217,'جنس فریم',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"MDF\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0641\\u0644\\u0632\",\"\\u0627\\u0633\\u062a\\u06cc\\u0644\",\"\\u067e\\u0644\\u06cc\\u200c\\u0627\\u0633\\u062a\\u0631\",\"\\u0628\\u062f\\u0648\\u0646 \\u0641\\u0631\\u06cc\\u0645 (\\u0641\\u0631\\u06cc\\u0645\\u200c\\u0644\\u0633)\"]','Modules\\Listing\\App\\Models\\Category',89,'select',1,0,NULL,'69349b110efb7',NULL,'',6,NULL,0,NULL),
(218,'رنگ فریم',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0637\\u0644\\u0627\\u06cc\\u06cc\",\"\\u0645\\u0634\\u06a9\\u06cc\",\"\\u0646\\u0642\\u0631\\u0647\\u200c\\u0627\\u06cc\",\"\\u0633\\u0641\\u06cc\\u062f\",\"\\u0642\\u0647\\u0648\\u0647\\u200c\\u0627\\u06cc\",\"\\u0631\\u0646\\u06af \\u0633\\u0641\\u0627\\u0631\\u0634\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',89,'select',1,0,NULL,'69349b2eaf426',NULL,'',7,NULL,0,NULL),
(219,'قابلیت نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc (\\u067e\\u06cc\\u0686\\u060c \\u0686\\u0633\\u0628\\u060c \\u0642\\u0644\\u0627\\u0628)\",\"\\u0627\\u06cc\\u0633\\u062a\\u0627\\u062f\\u0647\",\"\\u0628\\u062f\\u0648\\u0646 \\u0646\\u06cc\\u0627\\u0632 \\u0628\\u0647 \\u0646\\u0635\\u0628\"]','Modules\\Listing\\App\\Models\\Category',89,'select',1,0,NULL,'69349b4cbc8c6',NULL,'',8,NULL,0,NULL),
(220,'بک‌لایت LED',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',89,'feature',1,0,NULL,'69349b6047685',NULL,'',9,NULL,0,NULL),
(221,'قابلیت ضد‌بخار',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',89,'feature',1,0,NULL,'69349b8b91359',NULL,'',10,NULL,0,NULL),
(222,'ضد خش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',89,'feature',1,0,NULL,'69349b9437b0a',NULL,'',11,NULL,0,NULL),
(223,'ضد رطوبت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',89,'feature',1,0,NULL,'69349b9d52c39',NULL,'',12,NULL,0,NULL),
(224,'لبه CNC',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',89,'feature',1,0,NULL,'69349ba56cfd2',NULL,'',13,NULL,0,NULL),
(225,'ضخامت آینه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"4 \\u0645\\u06cc\\u0644\\u06cc\\u0645\\u062a\\u0631\",\"6 \\u0645\\u06cc\\u0644\\u06cc\\u0645\\u062a\\u0631\"]','Modules\\Listing\\App\\Models\\Category',89,'select',1,0,NULL,'69349bb0eff4b',NULL,'',3,NULL,0,NULL),
(226,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\Category',89,'number',1,0,NULL,'69349bcf4cfbf','سانتیمتر','',1,NULL,0,NULL),
(227,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',89,'number',1,0,NULL,'69349bef4da0b','سانتیمتر','',2,NULL,0,NULL),
(228,'کاربری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u062a\\u0627\\u0642 \\u062e\\u0648\\u0627\\u0628\",\"\\u0633\\u0627\\u0644\\u0646 \\u067e\\u0630\\u06cc\\u0631\\u0627\\u06cc\\u06cc\",\"\\u0633\\u0631\\u0648\\u06cc\\u0633 \\u0628\\u0647\\u062f\\u0627\\u0634\\u062a\\u06cc\",\"\\u0631\\u0627\\u0647\\u0631\\u0648 \\u0648 \\u0648\\u0631\\u0648\\u062f\\u06cc\",\"\\u0622\\u0631\\u0627\\u06cc\\u0634\\u06af\\u0627\\u0647\\u06cc \\u0648 \\u062a\\u062c\\u0627\\u0631\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',89,'multipleSelect',1,0,NULL,'69349bfa97251',NULL,'',5,NULL,0,NULL),
(229,'تکنیک / متریال اثر',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0631\\u0646\\u06af \\u0631\\u0648\\u063a\\u0646\",\"\\u0622\\u0628\\u0631\\u0646\\u06af\",\"\\u0627\\u06a9\\u0631\\u06cc\\u0644\\u06cc\\u06a9\",\"\\u0686\\u0627\\u067e \\u062f\\u06cc\\u062c\\u06cc\\u062a\\u0627\\u0644\",\"\\u0686\\u0627\\u067e UV\",\"\\u0686\\u0648\\u0628\",\"\\u0641\\u0644\\u0632\",\"\\u0631\\u0632\\u06cc\\u0646\",\"\\u06a9\\u0644\\u0627\\u0698\",\"\\u0645\\u06cc\\u06a9\\u0633\\u200c\\u0645\\u062f\\u06cc\\u0627\",\"\\u062c\\u0648\\u0647\\u0631\",\"\\u067e\\u0627\\u0633\\u062a\\u0644\",\"\\u0645\\u062f\\u0627\\u062f \\u0631\\u0646\\u06af\\u06cc\",\"\\u0645\\u0631\\u06a9\\u0628\",\"\\u0628\\u0648\\u0645 (Canvas)\"]','Modules\\Listing\\App\\Models\\Category',88,'select',1,0,NULL,'69349d2b08b12',NULL,'',4,NULL,0,NULL),
(230,'سبک هنری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0622\\u0628\\u0633\\u062a\\u0631\\u0647\",\"\\u0645\\u062f\\u0631\\u0646\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\\u0646\\u0626\\u0648\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0631\\u0626\\u0627\\u0644\\u06cc\\u0633\\u0645\",\"\\u0633\\u0648\\u0631\\u0631\\u0626\\u0627\\u0644\",\"\\u0645\\u0639\\u0627\\u0635\\u0631\",\"\\u0641\\u0627\\u0646\\u062a\\u0632\\u06cc\",\"\\u0645\\u0630\\u0647\\u0628\\u06cc\",\"\\u0633\\u0646\\u062a\\u06cc \\u0627\\u06cc\\u0631\\u0627\\u0646\\u06cc\",\"\\u062a\\u0627\\u06cc\\u067e\\u0648\\u06af\\u0631\\u0627\\u0641\\u06cc\",\"\\u062e\\u0637\\u0627\\u0637\\u06cc\",\"\\u0647\\u0646\\u062f\\u0633\\u06cc\",\"\\u0637\\u0628\\u06cc\\u0639\\u062a \\u0648 \\u0645\\u0646\\u0638\\u0631\\u0647\"]','Modules\\Listing\\App\\Models\\Category',88,'select',1,0,NULL,'69349d612281d',NULL,'',5,NULL,0,NULL),
(231,'تعداد تکه‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062a\\u06a9\\u200c\\u062a\\u06a9\\u0647\",\"\\u062f\\u0648 \\u062a\\u06a9\\u0647\",\"\\u0633\\u0647 \\u062a\\u06a9\\u0647\",\"\\u0686\\u0646\\u062f \\u062a\\u06a9\\u0647 \\/ \\u0633\\u062a \\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',88,'select',1,0,NULL,'69349d81b1031',NULL,'',6,NULL,0,NULL),
(232,'نحوه نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc\",\"\",\"\\u0627\\u06cc\\u0633\\u062a\\u0627\\u062f\\u0647 (\\u0628\\u0631\\u0627\\u06cc \\u0628\\u0631\\u062e\\u06cc \\u0622\\u062b\\u0627\\u0631)\",\"\",\"\\u0647\\u0645\\u0631\\u0627\\u0647 \\u0628\\u0627 \\u0628\\u0631\\u0627\\u06a9\\u062a\",\"\",\"\\u0646\\u06cc\\u0627\\u0632\\u0645\\u0646\\u062f \\u0646\\u0635\\u0628 \\u062a\\u062e\\u0635\\u0635\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',88,'select',1,0,NULL,'69349d99a30c0',NULL,'',7,NULL,0,NULL),
(233,'قاب و فرم',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0642\\u0627\\u0628\\u200c\\u062f\\u0627\\u0631\",\"\",\"\\u0628\\u062f\\u0648\\u0646 \\u0642\\u0627\\u0628\",\"\",\"\\u0641\\u0631\\u06cc\\u0645 \\u0645\\u062e\\u0641\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',88,'select',1,0,NULL,'69349daf0eb3d',NULL,'',8,NULL,0,NULL),
(234,'فرم / شکل',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\",\"\",\"\\u0645\\u0631\\u0628\\u0639\",\"\",\"\\u06af\\u0631\\u062f\",\"\",\"\\u0628\\u06cc\\u0636\\u06cc\",\"\",\"\\u0686\\u0646\\u062f\\u0636\\u0644\\u0639\\u06cc\",\"\",\"\\u0641\\u0631\\u0645 \\u062e\\u0627\\u0635\"]','Modules\\Listing\\App\\Models\\Category',88,'select',1,0,NULL,'69349dc603fe4',NULL,'',1,NULL,0,NULL),
(235,'موضوع اثر',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0647\\u0631\\u0647\",\"\",\"\\u0645\\u0646\\u0638\\u0631\\u0647\",\"\",\"\\u0637\\u0628\\u06cc\\u0639\\u062a\",\"\",\"\\u062d\\u06cc\\u0648\\u0627\\u0646\\u0627\\u062a\",\"\",\"\\u0634\\u0647\\u0631\\u06cc\",\"\",\"\\u0645\\u0630\\u0647\\u0628\\u06cc\",\"\",\"\\u0647\\u0646\\u0631\\u06cc\",\"\",\"\\u062a\\u0627\\u06cc\\u067e\\u0648\\u06af\\u0631\\u0627\\u0641\\u06cc\",\"\",\"\\u06af\\u0644 \\u0648 \\u06af\\u06cc\\u0627\\u0647\",\"\",\"\\u0646\\u0642\\u0627\\u0634\\u06cc \\u0627\\u06cc\\u0631\\u0627\\u0646\\u06cc\",\"\",\"\\u0641\\u0636\\u0627\\u0647\\u0627\\u06cc \\u0645\\u062f\\u0631\\u0646 \\u062f\\u0627\\u062e\\u0644\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',88,'select',1,0,NULL,'69349ddfe365a',NULL,'',2,NULL,0,NULL),
(236,'ویژگی‌های خاص',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0627\\u067e \\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 UV\",\"\",\"\\u0642\\u0627\\u0628\\u0644 \\u0634\\u0633\\u062a\\u0634\\u0648\",\"\",\"\\u0636\\u062f \\u0631\\u0637\\u0648\\u0628\\u062a\",\"\",\"\\u0636\\u062f \\u0627\\u0646\\u0639\\u06a9\\u0627\\u0633\",\"\",\"\\u0633\\u0647\\u200c\\u0628\\u0639\\u062f\\u06cc\",\"\",\"\\u062f\\u0633\\u062a\\u200c\\u0633\\u0627\\u0632\"]','Modules\\Listing\\App\\Models\\Category',88,'multipleSelect',1,0,NULL,'69349df67a9f7',NULL,'',9,NULL,0,NULL),
(237,'نسخه محدود (Limited Edition)',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',88,'feature',1,0,NULL,'69349e382bad9',NULL,'',10,NULL,0,NULL),
(238,'امضا شده',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',88,'feature',1,0,NULL,'69349e433fea3',NULL,'',11,NULL,0,NULL),
(239,'محل مناسب استفاده',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0627\\u0644\\u0646 \\u067e\\u0630\\u06cc\\u0631\\u0627\\u06cc\\u06cc\",\"\",\"\\u0627\\u062a\\u0627\\u0642 \\u062e\\u0648\\u0627\\u0628\",\"\",\"\\u0646\\u0634\\u06cc\\u0645\\u0646\",\"\",\"\\u0644\\u0627\\u0628\\u06cc\",\"\",\"\\u062f\\u0641\\u062a\\u0631 \\u06a9\\u0627\\u0631\",\"\",\"\\u0631\\u0633\\u062a\\u0648\\u0631\\u0627\\u0646 \\/ \\u06a9\\u0627\\u0641\\u06cc\\u200c\\u0634\\u0627\\u067e\",\"\",\"\\u0647\\u062a\\u0644\",\"\",\"\\u0641\\u0636\\u0627\\u06cc \\u062a\\u062c\\u0627\\u0631\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',88,'multipleSelect',1,0,NULL,'69349e4b1e494',NULL,'',3,NULL,0,NULL),
(240,'شکل میز',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06af\\u0631\\u062f\",\"\",\"\\u0645\\u0631\\u0628\\u0639\",\"\",\"\\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\",\"\",\"\\u0628\\u06cc\\u0636\\u06cc\",\"\",\"\\u0686\\u0646\\u062f\\u0636\\u0644\\u0639\\u06cc\",\"\",\"\\u0641\\u0631\\u0645 \\u062e\\u0627\\u0635\"]','Modules\\Listing\\App\\Models\\Category',95,'select',1,0,NULL,'69349e97d3fd3',NULL,'',6,NULL,0,NULL),
(241,'ظرفیت',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u06f2 \\u0646\\u0641\\u0631\\u0647\",\"\",\"\\u06f3 \\u0646\\u0641\\u0631\\u0647\",\"\",\"\\u06f4 \\u0646\\u0641\\u0631\\u0647\",\"\",\"\\u06f6 \\u0646\\u0641\\u0631\\u0647\",\"\",\"\\u062a\\u06a9\\u200c\\u0646\\u0641\\u0631\\u0647 (\\u0645\\u062f\\u0644 \\u06a9\\u0627\\u0641\\u06cc\\u200c\\u0634\\u0627\\u067e\\u06cc)\"]','Modules\\Listing\\App\\Models\\Category',95,'select',1,0,NULL,'69349ec285789',NULL,'',4,NULL,0,NULL),
(242,'متریال صفحه',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0627\\u0645\\u200c\\u062f\\u06cc\\u200c\\u0627\\u0641\",\"\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\",\"\\u0633\\u0646\\u06af \\/ \\u0633\\u0646\\u06af \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc\",\"\",\"\\u0627\\u0645\\u200c\\u062f\\u06cc\\u200c\\u0627\\u0641 \\u0645\\u0644\\u0627\\u0645\\u06cc\\u0646\\u0647\",\"\",\"\\u0641\\u0644\\u0632 + \\u0686\\u0648\\u0628\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',95,'select',1,0,NULL,'69349ee197411',NULL,'',7,NULL,0,NULL),
(243,'متریال پایه',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0686\\u0648\\u0628\",\"\",\"\\u0641\\u0644\\u0632\",\"\",\"\\u0627\\u0645\\u200c\\u062f\\u06cc\\u200c\\u0627\\u0641\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc \\u0641\\u0644\\u0632 \\u0648 \\u0686\\u0648\\u0628\"]','Modules\\Listing\\App\\Models\\Category',95,'select',1,0,NULL,'69349ef6d82eb',NULL,'',9,NULL,0,NULL),
(244,'قابلیت‌ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062c\\u0645\\u0639\\u200c\\u0634\\u0648\\u0646\\u062f\\u0647 (Foldable)\",\"\",\"\\u062a\\u0627\\u0634\\u0648\",\"\",\"\\u0642\\u0627\\u0628\\u0644 \\u062a\\u0646\\u0638\\u06cc\\u0645 \\u0627\\u0631\\u062a\\u0641\\u0627\\u0639\",\"\",\"\\u06a9\\u0645\\u200c\\u062c\\u0627\",\"\",\"\\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 \\u0631\\u0637\\u0648\\u0628\\u062a\",\"\",\"\\u0645\\u0642\\u0627\\u0648\\u0645 \\u062f\\u0631 \\u0628\\u0631\\u0627\\u0628\\u0631 \\u062e\\u0637 \\u0648 \\u062e\\u0634\"]','Modules\\Listing\\App\\Models\\Category',95,'multipleSelect',1,0,NULL,'69349f096bbcb',NULL,'',11,NULL,0,NULL),
(245,'مناسب برای فضا',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0622\\u0634\\u067e\\u0632\\u062e\\u0627\\u0646\\u0647\",\"\",\"\\u0628\\u0627\\u0644\\u06a9\\u0646 \\/ \\u062a\\u0631\\u0627\\u0633\",\"\",\"\\u06a9\\u0627\\u0641\\u0647 \\u062e\\u0627\\u0646\\u06af\\u06cc\",\"\",\"\\u0641\\u0636\\u0627\\u06cc \\u06a9\\u0648\\u0686\\u06a9\",\"\",\"\\u0627\\u0633\\u062a\\u0648\\u062f\\u06cc\\u0648 \\u0622\\u067e\\u0627\\u0631\\u062a\\u0645\\u0627\\u0646\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',95,'multipleSelect',1,0,NULL,'69349f479b211',NULL,'',5,NULL,0,NULL),
(246,'نوع پوشش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0631\\u0646\\u06af \\u067e\\u0644\\u06cc\\u200c\\u0627\\u0648\\u0631\\u062a\\u0627\\u0646\",\"\",\"\\u0631\\u0646\\u06af \\u0645\\u0644\\u0627\\u0645\\u06cc\\u0646\\u0647\",\"\",\"\\u0648\\u06a9\\u06cc\\u0648\\u0645\",\"\",\"\\u0631\\u0648\\u06a9\\u0634 \\u0637\\u0628\\u06cc\\u0639\\u06cc \\u0686\\u0648\\u0628\",\"\",\"\\u0644\\u0645\\u06cc\\u0646\\u062a \\u0645\\u0642\\u0627\\u0648\\u0645\"]','Modules\\Listing\\App\\Models\\Category',95,'select',1,0,NULL,'69349f55b7167',NULL,'',8,NULL,0,NULL),
(247,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\Category',95,'number',1,0,NULL,'69349f6641d0e','سانتیمتر','',1,NULL,0,NULL),
(248,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\Category',95,'number',1,0,NULL,'69349f7c557f1','سانتیمتر','',2,NULL,0,NULL),
(249,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',95,'number',1,0,NULL,'69349f86b68c1','سانتیمتر','',3,NULL,0,NULL),
(250,'شکل و فرم لبه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0644\\u0628\\u0647 \\u06af\\u0631\\u062f\",\"\",\"\\u0644\\u0628\\u0647 \\u0635\\u0627\\u0641\",\"\",\"\\u0644\\u0628\\u0647 \\u0645\\u0648\\u0631\\u0628\",\"\",\"\\u0644\\u0628\\u0647 \\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\",\"\\u06cc\\u06a9\\u067e\\u0627\\u0631\\u0686\\u0647\"]','Modules\\Listing\\App\\Models\\Category',95,'select',1,0,NULL,'69349f9040bce',NULL,'',10,NULL,0,NULL),
(251,'نیاز به مونتاژ',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',95,'checkBox',1,0,NULL,'69349fa45210e',NULL,'',12,NULL,0,NULL),
(252,'متریال بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0686\\u0648\\u0628\",\"\",\"\\u0641\\u0644\\u0632\",\"\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9 \\u0641\\u0634\\u0631\\u062f\\u0647\",\"\",\"\\u0627\\u0645\\u200c\\u062f\\u06cc\\u200c\\u0627\\u0641\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc (\\u0686\\u0648\\u0628 + \\u0641\\u0644\\u0632 \\/ \\u0641\\u0644\\u0632 + \\u067e\\u0627\\u0631\\u0686\\u0647)\"]','Modules\\Listing\\App\\Models\\Category',81,'select',1,0,NULL,'6934a0011c706',NULL,'',2,NULL,0,NULL),
(253,'متریال نشیمن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0627\\u0631\\u0686\\u0647\",\"\",\"\\u0686\\u0631\\u0645 \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc\",\"\",\"\\u0641\\u0648\\u0645 \\u0633\\u0631\\u062f\",\"\",\"\\u0641\\u0648\\u0645 \\u06af\\u0631\\u0645\",\"\",\"\\u0686\\u0648\\u0628\",\"\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9\",\"\",\"\\u06a9\\u0646\\u0641 \\/ \\u062d\\u0635\\u06cc\\u0631\\u06cc\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',81,'select',1,0,NULL,'6934a011d7b1a',NULL,'',1,NULL,0,NULL),
(254,'متریال پشتی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0648\\u0628\",\"\",\"\\u067e\\u0627\\u0631\\u0686\\u0647\",\"\",\"\\u0686\\u0631\\u0645\",\"\",\"\\u0641\\u0644\\u0632\",\"\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9\",\"\",\"\\u062d\\u0635\\u06cc\\u0631\\u06cc\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',81,'select',1,0,NULL,'6934a0283566c',NULL,'',3,NULL,0,NULL),
(255,'دسته‌دار',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',81,'feature',1,0,NULL,'6934a03f480e2',NULL,'',13,NULL,0,NULL),
(256,'قابل تنظیم ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',81,'feature',1,0,NULL,'6934a0511caab',NULL,'',9,NULL,0,NULL),
(257,'چرخ‌دار',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',81,'feature',1,0,NULL,'6934a05dbb6b2',NULL,'',10,NULL,0,NULL),
(258,'تاشو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',81,'feature',1,0,NULL,'6934a0676fc81',NULL,'',11,NULL,0,NULL),
(259,'ارگونومیک',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',81,'feature',1,0,NULL,'6934a06f100aa',NULL,'',12,NULL,0,NULL),
(260,'ویژگی ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0642\\u0627\\u0628\\u0644 \\u0634\\u0633\\u062a\\u0634\\u0648\",\"\",\"\\u0636\\u062f \\u0644\\u06a9\\u0647\",\"\",\"\",\"\\u0633\\u0628\\u06a9 \\u0648 \\u06a9\\u0645\\u200c\\u062c\\u0627\"]','Modules\\Listing\\App\\Models\\Category',81,'multipleSelect',1,0,NULL,'6934a07e2db82',NULL,'',7,NULL,0,NULL),
(261,'نوع پایه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0647\\u0627\\u0631\\u067e\\u0627\\u06cc\\u0647\",\"\",\"\\u067e\\u0627\\u06cc\\u0647 \\u0641\\u0644\\u0632\\u06cc \\u0645\\u0641\\u062a\\u0648\\u0644\\u06cc\",\"\",\"\\u067e\\u0627\\u06cc\\u0647 \\u0647\\u0644\\u0627\\u0644\\u06cc\",\"\",\"\\u067e\\u0627\\u06cc\\u0647 \\u0686\\u0648\\u0628\\u06cc \\u0645\\u062e\\u0631\\u0648\\u0637\\u06cc\",\"\",\"\\u067e\\u0627\\u06cc\\u0647 \\u0635\\u0644\\u06cc\\u0628\\u06cc\",\"\",\"\\u067e\\u0627\\u06cc\\u0647 \\u062f\\u06cc\\u0633\\u06a9\\u06cc (\\u0628\\u0631\\u0627\\u06cc \\u0645\\u062f\\u0644\\u200c\\u0647\\u0627\\u06cc \\u0647\\u06cc\\u062f\\u0631\\u0648\\u0644\\u06cc\\u06a9)\"]','Modules\\Listing\\App\\Models\\Category',81,'select',1,0,NULL,'6934a096a50aa',NULL,'',4,NULL,0,NULL),
(262,'تحمل وزن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062a\\u0627 \\u06f8\\u06f0 \\u06a9\\u06cc\\u0644\\u0648\",\"\",\"\\u062a\\u0627 \\u06f1\\u06f0\\u06f0 \\u06a9\\u06cc\\u0644\\u0648\",\"\",\"\\u062a\\u0627 \\u06f1\\u06f5\\u06f0 \\u06a9\\u06cc\\u0644\\u0648\",\"\",\"\\u062a\\u062d\\u0645\\u0644 \\u0648\\u0632\\u0646 \\u0628\\u0627\\u0644\\u0627\"]','Modules\\Listing\\App\\Models\\Category',81,'select',1,0,NULL,'6934a0bf277cd',NULL,'',8,NULL,0,NULL),
(263,'مناسب برای',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0622\\u0634\\u067e\\u0632\\u062e\\u0627\\u0646\\u0647\",\"\",\"\\u0645\\u06cc\\u0632 \\u0646\\u0627\\u0647\\u0627\\u0631\\u062e\\u0648\\u0631\\u06cc\",\"\",\"\\u0645\\u06cc\\u0632 \\u0635\\u0628\\u062d\\u0627\\u0646\\u0647\",\"\",\"\\u0627\\u067e\\u0646 \\u0622\\u0634\\u067e\\u0632\\u062e\\u0627\\u0646\\u0647\",\"\",\"\\u062a\\u0631\\u0627\\u0633 \\/ \\u0628\\u0627\\u0644\\u06a9\\u0646\",\"\",\"\\u06a9\\u0627\\u0641\\u0647 \\u062e\\u0627\\u0646\\u06af\\u06cc\",\"\",\"\\u0627\\u062a\\u0627\\u0642 \\u06a9\\u0627\\u0631\"]','Modules\\Listing\\App\\Models\\Category',81,'multipleSelect',1,0,NULL,'6934a0cfcb682',NULL,'',5,NULL,0,NULL),
(264,'گارانتی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',81,'checkBox',1,0,NULL,'6934a10796559',NULL,'',6,NULL,0,NULL),
(265,'جنس / متریال',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0648\\u0628\",\"\",\"\\u0641\\u0644\\u0632\",\"\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\",\"\\u0633\\u0631\\u0627\\u0645\\u06cc\\u06a9\",\"\",\"\\u0631\\u0632\\u06cc\\u0646\",\"\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9\",\"\",\"\\u0633\\u0646\\u06af \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\",\"\\u067e\\u0627\\u0631\\u0686\\u0647 \\/ \\u06a9\\u0646\\u0641\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',77,'select',1,0,NULL,'6934a19bee3a4',NULL,'',4,NULL,0,NULL),
(266,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',77,'number',1,0,NULL,'6934a1a9a382f','سانتیمتر','',1,NULL,0,NULL),
(267,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',77,'number',1,0,NULL,'6934a1c4b53d4','سانتیمتر','',2,NULL,0,NULL),
(268,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',77,'number',1,0,NULL,'6934a1ce67a17','سانتیمتر','',3,NULL,0,NULL),
(269,'دست‌ساز / هنری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',77,'feature',1,0,NULL,'6934a1d666ee6',NULL,'',7,NULL,0,NULL),
(270,'مقاوم در برابر رطوبت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',77,'feature',1,0,NULL,'6934a1f28f078',NULL,'',8,NULL,0,NULL),
(271,'ویژگی ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0636\\u062f \\u062e\\u0634\",\"\",\"\\u0642\\u0627\\u0628\\u0644 \\u0634\\u0633\\u062a\\u0634\\u0648\",\"\",\"\\u0646\\u0648\\u0631\\u067e\\u0631\\u062f\\u0627\\u0632\\u06cc (LED \\u06cc\\u0627 \\u0646\\u0648\\u0631 \\u0645\\u062e\\u0641\\u06cc)\",\"\",\"\\u0686\\u0646\\u062f\\u06a9\\u0627\\u0631\\u0647 \\/ \\u06a9\\u0627\\u0631\\u0628\\u0631\\u062f\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',77,'multipleSelect',1,0,NULL,'6934a21fc8e33',NULL,'',6,NULL,0,NULL),
(272,'مناسب برای فضا',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0627\\u0644\\u0646 \\u067e\\u0630\\u06cc\\u0631\\u0627\\u06cc\\u06cc\",\"\",\"\\u0627\\u062a\\u0627\\u0642 \\u062e\\u0648\\u0627\\u0628\",\"\",\"\\u0645\\u06cc\\u0632 \\u062a\\u0644\\u0648\\u06cc\\u0632\\u06cc\\u0648\\u0646\",\"\",\"\\u0648\\u0631\\u0648\\u062f\\u06cc \\/ \\u0647\\u0627\\u0644\",\"\",\"\\u062a\\u0631\\u0627\\u0633 \\/ \\u0628\\u0627\\u0644\\u06a9\\u0646\",\"\",\"\\u0622\\u0634\\u067e\\u0632\\u062e\\u0627\\u0646\\u0647\",\"\",\"\\u062f\\u0641\\u062a\\u0631 \\u062e\\u0627\\u0646\\u06af\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',77,'multipleSelect',1,0,NULL,'6934a22f55992',NULL,'',5,NULL,0,NULL),
(273,'نوع فرش',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0641\\u0631\\u0634 \\u0645\\u0627\\u0634\\u06cc\\u0646\\u06cc\",\"\",\"\\u0641\\u0631\\u0634 \\u062f\\u0633\\u062a\\u0628\\u0627\\u0641\\u062a\",\"\",\"\\u0641\\u0631\\u0634 \\u0641\\u0627\\u0646\\u062a\\u0632\\u06cc \\/ \\u0645\\u062f\\u0631\\u0646\",\"\",\"\\u0641\\u0631\\u0634 \\u0633\\u0646\\u062a\\u06cc \\/ \\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\",\"\\u0641\\u0631\\u0634 \\u06a9\\u0648\\u062f\\u06a9\",\"\",\"\\u06af\\u0644\\u06cc\\u0645\",\"\",\"\\u0645\\u0648\\u06a9\\u062a \\u062a\\u06a9\\u0647\\u200c\\u0627\\u06cc\",\"\",\"\\u0641\\u0631\\u0634 \\u067e\\u0634\\u0645\\u06cc\",\"\",\"\\u0641\\u0631\\u0634 \\u0627\\u0628\\u0631\\u06cc\\u0634\\u0645 \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc \\/ \\u0637\\u0628\\u06cc\\u0639\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',26,'select',1,0,NULL,'6934a27080396',NULL,'',1,NULL,0,NULL),
(274,'جنس الیاف',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u067e\\u0634\\u0645\",\"\",\"\\u0627\\u0628\\u0631\\u06cc\\u0634\\u0645\",\"\",\"\\u0627\\u06a9\\u0631\\u06cc\\u0644\\u06cc\\u06a9\",\"\",\"\\u067e\\u0644\\u06cc\\u200c\\u0627\\u0633\\u062a\\u0631\",\"\",\"\\u067e\\u0644\\u06cc\\u200c\\u067e\\u0631\\u0648\\u067e\\u06cc\\u0644\\u0646\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',26,'select',1,0,NULL,'6934a28cd9b10',NULL,'',4,NULL,0,NULL),
(275,'سبک',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0646\\u062a\\u06cc\",\"\",\"\\u0645\\u062f\\u0631\\u0646\",\"\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\",\"\\u0641\\u0627\\u0646\\u062a\\u0632\\u06cc\",\"\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\",\"\\u0627\\u0633\\u06a9\\u0627\\u0646\\u062f\\u06cc\\u0646\\u0627\\u0648\\u06cc\",\"\",\"\\u0647\\u0646\\u062f\\u0633\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',26,'select',1,0,NULL,'6934a29f010fd',NULL,'',8,NULL,0,NULL),
(276,'رنگ اصلی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0642\\u0631\\u0645\\u0632\",\"\",\"\\u0622\\u0628\\u06cc\",\"\",\"\\u062e\\u0627\\u06a9\\u0633\\u062a\\u0631\\u06cc\",\"\",\"\\u0633\\u0641\\u06cc\\u062f\",\"\",\"\\u06a9\\u0631\\u0645 \\/ \\u0628\\u0698\",\"\",\"\\u0633\\u0628\\u0632\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc \\/ \\u0686\\u0646\\u062f \\u0631\\u0646\\u06af\",\"\",\"\\u0631\\u0646\\u06af \\u0633\\u0641\\u0627\\u0631\\u0634\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',26,'select',1,0,NULL,'6934a2aef0605',NULL,'',9,NULL,0,NULL),
(277,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',26,'number',1,0,NULL,'6934a2be408b6','سانتیمتر','',2,NULL,0,NULL),
(278,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',26,'number',1,0,NULL,'6934a2ce36a6b','سانتیمتر','',3,NULL,0,NULL),
(279,'طرح و نقشه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06af\\u0644 \\u0648 \\u0628\\u0648\\u062a\\u0647\",\"\",\"\\u0647\\u0646\\u062f\\u0633\\u06cc\",\"\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9 \\/ \\u0633\\u0646\\u062a\\u06cc\",\"\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\",\"\\u0645\\u062f\\u0631\\u0646\",\"\",\"\\u0641\\u0627\\u0646\\u062a\\u0632\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',26,'select',1,0,NULL,'6934a2f001054',NULL,'',7,NULL,0,NULL),
(280,'مقاوم در برابر لکه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',26,'feature',1,0,NULL,'6934a3041a744',NULL,'',10,NULL,0,NULL),
(281,'مقاوم در برابر شستشو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',26,'feature',1,0,NULL,'6934a314c2377',NULL,'',11,NULL,0,NULL),
(282,'ضد حساسیت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',26,'feature',1,0,NULL,'6934a31f948ff',NULL,'',12,NULL,0,NULL),
(283,'ضد سایش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',26,'feature',1,0,NULL,'6934a3274d93f',NULL,'',13,NULL,0,NULL),
(284,'تراکم فرش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0645 (\\u06a9\\u0645\\u062a\\u0631 \\u0627\\u0632 \\u06f1\\u06f0\\u06f0\\u06f0) \\u06af\\u0631\\u0647 \\u062f\\u0631 \\u0647\\u0631 \\u0645\\u062a\\u0631\",\"\",\"\\u0645\\u062a\\u0648\\u0633\\u0637 (\\u06f1\\u06f0\\u06f0\\u06f0\\u2013\\u06f2\\u06f0\\u06f0\\u06f0) \\u06af\\u0631\\u0647 \\u062f\\u0631 \\u0647\\u0631 \\u0645\\u062a\\u0631\",\"\",\"\\u0632\\u06cc\\u0627\\u062f (\\u06f2\\u06f0\\u06f0\\u06f0\\u2013\\u06f3\\u06f0\\u06f0\\u06f0) \\u06af\\u0631\\u0647 \\u062f\\u0631 \\u0647\\u0631 \\u0645\\u062a\\u0631\",\"\",\"\\u0628\\u0633\\u06cc\\u0627\\u0631 \\u0632\\u06cc\\u0627\\u062f (\\u0628\\u06cc\\u0634 \\u0627\\u0632 \\u06f3\\u06f0\\u06f0\\u06f0) \\u06af\\u0631\\u0647 \\u062f\\u0631 \\u0647\\u0631 \\u0645\\u062a\\u0631\"]','Modules\\Listing\\App\\Models\\SubCategory',26,'select',1,0,NULL,'6934a32ea76b4',NULL,'',5,NULL,0,NULL),
(285,'شانه فرش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06f3\\u06f0\\u06f0 \\u0634\\u0627\\u0646\\u0647\",\"\",\"\\u06f4\\u06f0\\u06f0 \\u0634\\u0627\\u0646\\u0647\",\"\",\"\\u06f5\\u06f0\\u06f0 \\u0634\\u0627\\u0646\\u0647\",\"\",\"\\u06f6\\u06f0\\u06f0 \\u0634\\u0627\\u0646\\u0647\",\"\",\"\\u06f7\\u06f0\\u06f0 \\u0634\\u0627\\u0646\\u0647\",\"\",\"\\u06f1\\u06f0\\u06f0\\u06f0 \\u0634\\u0627\\u0646\\u0647\",\"1200 \\u0634\\u0627\\u0646\\u0647\",\"1500 \\u0634\\u0627\\u0646\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',26,'select',1,0,NULL,'6934a37ea4324',NULL,'',6,NULL,0,NULL),
(286,'نوع',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u06af\\u0644\\u06cc\\u0645 : \\u062f\\u0633\\u062a\\u0628\\u0627\\u0641\\u062a\",\"\\u0645\\u0627\\u0634\\u06cc\\u0646\\u06cc : \\u06af\\u0628\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',27,'select',1,0,NULL,'6934a4546a1e5',NULL,'',1,NULL,0,NULL),
(287,'جنس',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0634\\u0645\",\"\\u0627\\u0628\\u0631\\u06cc\\u0634\\u0645\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',27,'select',1,0,NULL,'6934a47e5532d',NULL,'',2,NULL,0,NULL),
(288,'نوع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0631\\u0632 \\u06a9\\u0648\\u062a\\u0627\\u0647\",\"\\u067e\\u0631\\u0632 \\u0645\\u062a\\u0648\\u0633\\u0637\",\"\\u067e\\u0631\\u0632 \\u0628\\u0644\\u0646\\u062f\",\"\\u0641\\u0634\\u0631\\u062f\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',29,'select',1,0,NULL,'6934a5111a316',NULL,'',NULL,NULL,0,NULL),
(289,'جنس',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0644\\u06cc\\u200c\\u0627\\u0633\\u062a\\u0631\",\"\\u067e\\u0644\\u06cc\\u200c\\u067e\\u0631\\u0648\\u067e\\u06cc\\u0644\\u0646\",\"\\u0646\\u0627\\u06cc\\u0644\\u0648\\u0646\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',29,'select',1,0,NULL,'6934a531cf97e',NULL,'',NULL,NULL,0,NULL),
(290,'ضد لک',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',29,'feature',1,0,NULL,'6934a54c6f7df',NULL,'',NULL,NULL,0,NULL),
(291,'ضد حساسیت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',29,'feature',1,0,NULL,'6934a5629271a',NULL,'',NULL,NULL,0,NULL),
(292,'نوع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0627\\u0631\\u06a9\\u062a \\u0644\\u0645\\u06cc\\u0646\\u062a\",\"\\u067e\\u0627\\u0631\\u06a9\\u062a \\u0686\\u0648\\u0628 \\u0648\\u0627\\u0642\\u0639\\u06cc\",\"\\u0644\\u0645\\u06cc\\u0646\\u062a \\u0645\\u0642\\u0627\\u0648\\u0645\"]','Modules\\Listing\\App\\Models\\SubCategory',30,'select',1,0,NULL,'6934a58c19ff9',NULL,'',NULL,NULL,0,NULL),
(293,'جنس',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"MDF\",\"\\u067e\\u0648\\u0634\\u0634 \\u0644\\u0645\\u06cc\\u0646\\u062a\",\"HDF\"]','Modules\\Listing\\App\\Models\\SubCategory',30,'select',1,0,NULL,'6934a5a2d553b',NULL,'',NULL,NULL,0,NULL),
(294,'کلاس سایش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"AC3\",\"AC4\",\"AC5\"]','Modules\\Listing\\App\\Models\\SubCategory',30,'select',1,0,NULL,'6934a5bbb3dfc',NULL,'',NULL,NULL,0,NULL),
(295,'نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0642\\u0641\\u0644\\u200c\\u062f\\u0627\\u0631\",\"\\u0686\\u0633\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',30,'select',1,0,NULL,'6934a5ea4c5e9',NULL,'',NULL,NULL,0,NULL),
(296,'جنس پارچه / متریال',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062d\\u0631\\u06cc\\u0631\",\"\",\"\\u06a9\\u062a\\u0627\\u0646\",\"\",\"\\u0645\\u062e\\u0645\\u0644\",\"\",\"\\u067e\\u0644\\u06cc\\u200c\\u0627\\u0633\\u062a\\u0631\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\",\"\",\"\\u062c\\u0648\\u062a \\/ \\u06a9\\u0646\\u0641\",\"\",\"\\u0644\\u06cc\\u0646\\u0646\",\"\",\"\\u0633\\u0627\\u062a\\u0646\",\"\",\"\\u062a\\u0631\\u0645\\u0647\"]','Modules\\Listing\\App\\Models\\Category',83,'select',1,0,NULL,'6934a63f06c07',NULL,'',1,NULL,0,NULL),
(297,'ضد نور (Blackout)',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',83,'feature',1,0,NULL,'6934a67238cf3',NULL,'',4,NULL,0,NULL),
(298,'شستشو آسان',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',83,'feature',1,0,NULL,'6934a6889ac1b',NULL,'',5,NULL,0,NULL),
(299,'ضد لک',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',83,'feature',1,0,NULL,'6934a69b44e7c',NULL,'',6,NULL,0,NULL),
(300,'مقاوم در برابر رطوبت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',83,'feature',1,0,NULL,'6934a6a3a438a',NULL,'',7,NULL,0,NULL),
(301,'قابلیت جمع‌شدن / رول شدن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',83,'feature',1,0,NULL,'6934a6ab27aae',NULL,'',8,NULL,0,NULL),
(302,'قابلیت تنظیم نور',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',83,'feature',1,0,NULL,'6934a6b2b19f7',NULL,'',9,NULL,0,NULL),
(303,'قابل نصب آسان',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',83,'checkBox',1,0,NULL,'6934a6ba77757',NULL,'',10,NULL,0,NULL),
(304,'نوع نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u06cc\\u0644\\u0647\\u200c\\u0627\\u06cc\",\"\",\"\\u0631\\u06cc\\u0644\\u06cc\",\"\",\"\\u0686\\u0633\\u0628\\u06cc \\/ \\u0628\\u062f\\u0648\\u0646 \\u0633\\u0648\\u0631\\u0627\\u062e\",\"\",\"\\u067e\\u0627\\u0646\\u0686 \\u0648 \\u062d\\u0644\\u0642\\u0647\",\"\",\"\\u06a9\\u0631\\u06a9\\u0631\\u0647\\u200c\\u0627\\u06cc \\/ \\u0631\\u0648\\u0644\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',83,'select',1,0,NULL,'6934a6c376ae2',NULL,'',3,NULL,0,NULL),
(305,'مناسب برای',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u062a\\u0627\\u0642 \\u062e\\u0648\\u0627\\u0628\",\"\",\"\\u0633\\u0627\\u0644\\u0646 \\u067e\\u0630\\u06cc\\u0631\\u0627\\u06cc\\u06cc\",\"\",\"\\u0627\\u062a\\u0627\\u0642 \\u06a9\\u0648\\u062f\\u06a9\",\"\",\"\\u0622\\u0634\\u067e\\u0632\\u062e\\u0627\\u0646\\u0647\",\"\",\"\\u062f\\u0641\\u062a\\u0631 \\u06a9\\u0627\\u0631 \\u062e\\u0627\\u0646\\u06af\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',83,'multipleSelect',1,0,NULL,'6934a6d13d7a9',NULL,'',2,NULL,0,NULL),
(306,'متریال',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0641\\u0644\\u0632\",\"\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\",\"\\u0622\\u06a9\\u0631\\u06cc\\u0644\\u06cc\\u06a9\",\"\",\"\\u0686\\u0648\\u0628\",\"\",\"\\u0631\\u0632\\u06cc\\u0646\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc (\\u0641\\u0644\\u0632 + \\u0634\\u06cc\\u0634\\u0647\\u060c \\u0686\\u0648\\u0628 + \\u0634\\u06cc\\u0634\\u0647)\"]','Modules\\Listing\\App\\Models\\Category',84,'select',1,0,NULL,'6934a70c75311',NULL,'',4,NULL,0,NULL),
(307,'نوع نور',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0646\\u0648\\u0631 \\u06af\\u0631\\u0645 (Warm)\",\"\",\"\\u0646\\u0648\\u0631 \\u0633\\u0631\\u062f (Cool)\",\"\",\"\\u0646\\u0648\\u0631 \\u0637\\u0628\\u06cc\\u0639\\u06cc (Neutral)\",\"\",\"\\u0642\\u0627\\u0628\\u0644 \\u062a\\u0646\\u0638\\u06cc\\u0645 (Dimmable)\"]','Modules\\Listing\\App\\Models\\Category',84,'multipleSelect',1,0,NULL,'6934a73527762',NULL,'',2,NULL,0,NULL),
(308,'توان مصرفی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',84,'number',1,0,NULL,'6934a7566b57e','وات','',1,NULL,0,NULL),
(309,'ولتاژ',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"220V\",\"\",\"110V\",\"\",\"\\u0642\\u0627\\u0628\\u0644 \\u062a\\u0646\\u0638\\u06cc\\u0645\"]','Modules\\Listing\\App\\Models\\Category',84,'select',1,0,NULL,'6934a76bf3611',NULL,'',3,NULL,0,NULL),
(310,'نوع نصب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0633\\u0642\\u0641\\u06cc\",\"\",\"\\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc\",\"\",\"\\u0631\\u0648\\u0645\\u06cc\\u0632\\u06cc\",\"\",\"\\u0627\\u06cc\\u0633\\u062a\\u0627\\u062f\\u0647\"]','Modules\\Listing\\App\\Models\\Category',84,'select',1,0,NULL,'6934a7890fa65',NULL,'',5,NULL,0,NULL),
(311,'ویژگی‌های خاص',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0636\\u062f \\u0622\\u0628 \\/ \\u0645\\u0646\\u0627\\u0633\\u0628 \\u0641\\u0636\\u0627\\u06cc \\u0645\\u0631\\u0637\\u0648\\u0628\",\"\",\"\\u0636\\u062f \\u06af\\u0631\\u062f \\u0648 \\u063a\\u0628\\u0627\\u0631\",\"\",\"RGB \\/ \\u062a\\u063a\\u06cc\\u06cc\\u0631 \\u0631\\u0646\\u06af\"]','Modules\\Listing\\App\\Models\\Category',84,'multipleSelect',1,0,NULL,'6934a799142a9',NULL,'',6,NULL,0,NULL),
(312,'قابل تنظیم زاویه نور',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',84,'feature',1,0,NULL,'6934a7c566e9f',NULL,'',7,NULL,0,NULL),
(313,'ریموت کنترل',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',84,'feature',1,0,NULL,'6934a7cdbef9a',NULL,'',8,NULL,0,NULL),
(314,'سنسور حرکتی / هوشمند',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',84,'feature',1,0,NULL,'6934a7d585f84',NULL,'',9,NULL,0,NULL),
(315,'RGB / تغییر رنگ',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',84,'feature',1,0,NULL,'6934a7dd3dbbc',NULL,'',10,NULL,0,NULL),
(316,'جنس / متریال',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0648\\u0628\",\"\",\"MDF\",\"\",\"\\u0641\\u0644\\u0632 (\\u0622\\u0644\\u0648\\u0645\\u06cc\\u0646\\u06cc\\u0648\\u0645\\u060c \\u0622\\u0647\\u0646)\",\"\",\"UPVC\",\"\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc (\\u0686\\u0648\\u0628 + \\u0641\\u0644\\u0632\\u060c \\u0641\\u0644\\u0632 + \\u0634\\u06cc\\u0634\\u0647)\",\"\",\"\\u0634\\u06cc\\u0634\\u0647 \\u0633\\u06a9\\u0648\\u0631\\u06cc\\u062a\"]','Modules\\Listing\\App\\Models\\Category',94,'select',1,0,NULL,'6934a8f96d0be',NULL,'',1,NULL,0,NULL),
(317,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\Category',94,'number',1,0,NULL,'6934a90d41a85','سانتیمتر','',2,NULL,0,NULL),
(318,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',94,'number',1,0,NULL,'6934a929a50a0','سانتیمتر','',3,NULL,0,NULL),
(319,'ضخامت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',94,'number',1,0,NULL,'6934a9364e43d','سانتیمتر','',4,NULL,0,NULL),
(320,'نوع بازشو / حرکت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0644\\u0648\\u0644\\u0627\\u06cc\\u06cc\",\"\",\"\\u06a9\\u0634\\u0648\\u06cc\\u06cc\",\"\",\"\\u062f\\u0648\\u0644\\u0646\\u06af\\u0647\",\"\",\"\\u062a\\u06a9\\u200c\\u0644\\u0646\\u06af\\u0647\",\"\",\"\\u062f\\u0648 \\u062d\\u0627\\u0644\\u062a\\u0647 (\\u0644\\u0648\\u0644\\u0627\\u06cc\\u06cc + \\u06a9\\u0634\\u0648\\u06cc\\u06cc)\",\"\",\"\\u062a\\u0627\\u0634\\u0648 \\/ \\u0622\\u06a9\\u0627\\u0631\\u062f\\u0626\\u0648\\u0646\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',94,'select',1,0,NULL,'6934a9438cda2',NULL,'',6,NULL,0,NULL),
(321,'ضد سرقت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',94,'feature',1,0,NULL,'6934a95427ddd',NULL,'',9,NULL,0,NULL),
(322,'عایق صوتی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',94,'feature',1,0,NULL,'6934a96b6a27f',NULL,'',10,NULL,0,NULL),
(323,'عایق حرارتی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',94,'feature',1,0,NULL,'6934a973954f4',NULL,'',11,NULL,0,NULL),
(324,'مقاوم در برابر ضربه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',94,'feature',1,0,NULL,'6934a97aaab89',NULL,'',12,NULL,0,NULL),
(325,'شیشه دوجداره / سه‌جداره',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',94,'checkBox',1,0,NULL,'6934a990b7263',NULL,'',8,NULL,0,NULL),
(326,'قفل و دستگیره همراه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',94,'checkBox',1,0,NULL,'6934a9a111afd',NULL,'',7,NULL,0,NULL),
(327,'مناسب برای',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062f\\u0627\\u062e\\u0644\\u06cc\",\"\",\"\\u062e\\u0627\\u0631\\u062c\\u06cc\",\"\",\"\\u0627\\u062f\\u0627\\u0631\\u06cc\",\"\",\"\\u062e\\u0627\\u0646\\u06af\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',94,'multipleSelect',1,0,NULL,'6934a9a98b262',NULL,'',5,NULL,0,NULL),
(328,'نوع میز',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u06a9\\u0627\\u0631\\u0645\\u0646\\u062f\\u06cc\",\"\\u0645\\u062f\\u06cc\\u0631\\u06cc\\u062a\\u06cc\",\"\\u06a9\\u0627\\u0631\\u0634\\u0646\\u0627\\u0633\\u06cc\",\"\\u06a9\\u0646\\u0641\\u0631\\u0627\\u0646\\u0633\",\"\\u0627\\u067e\\u0646\",\"\\u0645\\u0646\\u0634\\u06cc\",\"\\u0627\\u06cc\\u0633\\u062a\\u0627\\u062f\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',143,'select',1,0,NULL,'693db44cb12c5',NULL,'',1,NULL,0,NULL),
(329,'کاربری میز',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u062f\\u0627\\u0631\\u06cc\",\"\\u0645\\u062f\\u06cc\\u0631\\u06cc\\u062a\\u06cc\",\"\\u062e\\u0627\\u0646\\u06af\\u06cc\",\"\\u0627\\u062f\\u0627\\u0631\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',143,'multipleSelect',1,0,NULL,'693db47a375a7',NULL,'',5,NULL,0,NULL),
(330,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'number',1,0,NULL,'693db49989f08','سانتیمتر','',2,NULL,0,NULL),
(331,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'number',1,0,NULL,'693db4c145e34','سانتیمتر','',3,NULL,0,NULL),
(332,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'number',1,0,NULL,'693db4ca7db9a','سانتیمتر','',4,NULL,0,NULL),
(333,'قابلیت تنظیم ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'feature',1,0,NULL,'693db4d45d670',NULL,'',8,NULL,0,NULL),
(334,'جنس صفحه میز',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u0641\\u0644\\u0632\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',143,'select',1,0,NULL,'693db4ea7769d',NULL,'',6,NULL,0,NULL),
(336,'فرم میز',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u0633\\u062a\\u0637\\u06cc\\u0644\\u06cc\",\"L \\u0634\\u06a9\\u0644\",\"U \\u0634\\u06a9\\u0644\",\"\\u06af\\u0631\\u062f\"]','Modules\\Listing\\App\\Models\\SubCategory',143,'select',1,0,NULL,'693db52546e42',NULL,'',7,NULL,0,NULL),
(337,'کشو',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'checkBox',1,0,NULL,'693db54662b5c',NULL,'',9,NULL,0,NULL),
(338,'مدیریت کابل (جای عبور سیم)',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'checkBox',1,0,NULL,'693db56682292',NULL,'',10,NULL,0,NULL),
(339,'محل کیس کامپیوتر',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'checkBox',1,0,NULL,'693db57485671',NULL,'',11,NULL,0,NULL),
(340,'پایه مانیتور یا شلف جانبی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'checkBox',1,0,NULL,'693db57e252f9',NULL,'',12,NULL,0,NULL),
(341,'پریز توکار',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'feature',1,0,NULL,'693db58789768',NULL,'',13,NULL,0,NULL),
(342,'پایه قابل تنظیم',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'feature',1,0,NULL,'693db5bd8f0a9',NULL,'',14,NULL,0,NULL),
(343,'قابلیت مونتاژ / دمونتاژ',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',143,'feature',1,0,NULL,'693db5d5ef456',NULL,'',15,NULL,0,NULL),
(344,'وضعیت محصول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0646\\u0648\",\"\\u062f\\u0631 \\u062d\\u062f \\u0646\\u0648\",\"\\u06a9\\u0627\\u0631\\u06a9\\u0631\\u062f\\u0647 \\u0633\\u0627\\u0644\\u0645\",\"\\u0646\\u06cc\\u0627\\u0632 \\u0628\\u0647 \\u062a\\u0639\\u0645\\u06cc\\u0631 \\u062c\\u0632\\u0626\\u06cc\"]','Modules\\Listing\\App\\Models\\MainCategory',12,'multipleSelect',1,0,NULL,'693db6135e0bf',NULL,'',1,NULL,0,NULL),
(345,'وضعیت ارسال',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0631\\u0627\\u06cc\\u06af\\u0627\\u0646\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0627 \\u0647\\u0632\\u06cc\\u0646\\u0647 \\u062b\\u0627\\u0628\\u062a\",\"\\u0647\\u0632\\u06cc\\u0646\\u0647 \\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0627 \\u062e\\u0631\\u06cc\\u062f\\u0627\\u0631\",\"\\u062a\\u062d\\u0648\\u06cc\\u0644 \\u062d\\u0636\\u0648\\u0631\\u06cc\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0627 \\u067e\\u06cc\\u06a9\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0627 \\u0628\\u0627\\u0631\\u0628\\u0631\\u06cc \\/ \\u0627\\u062a\\u0648\\u0628\\u0648\\u0633\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0628\\u0647 \\u06a9\\u0644 \\u06a9\\u0634\\u0648\\u0631\",\"\\u0627\\u0631\\u0633\\u0627\\u0644 \\u0641\\u0642\\u0637 \\u062f\\u0627\\u062e\\u0644 \\u0634\\u0647\\u0631\"]','Modules\\Listing\\App\\Models\\MainCategory',12,'multipleSelect',1,0,NULL,'693db641453b0',NULL,'',2,NULL,0,NULL),
(346,'سبک طراحی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u062f\\u0631\\u0646\",\"\\u0646\\u0626\\u0648\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u06a9\\u0644\\u0627\\u0633\\u06cc\\u06a9\",\"\\u0645\\u06cc\\u0646\\u06cc\\u0645\\u0627\\u0644\",\"\\u0635\\u0646\\u0639\\u062a\\u06cc\",\"\\u0631\\u0648\\u0633\\u062a\\u06cc\\u06a9 \\/ \\u0686\\u0648\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\MainCategory',12,'select',1,0,NULL,'693db668cd165',NULL,'',3,NULL,0,NULL),
(347,'نوع صندلی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0627\\u0631\\u0645\\u0646\\u062f\\u06cc\",\"\\u0645\\u062f\\u06cc\\u0631\\u06cc\\u062a\\u06cc\",\"\\u06a9\\u0627\\u0631\\u0634\\u0646\\u0627\\u0633\\u06cc\",\"\\u06a9\\u0646\\u0641\\u0631\\u0627\\u0646\\u0633\\u06cc\",\"\\u0627\\u0646\\u062a\\u0638\\u0627\\u0631\",\"\\u0627\\u067e\\u0631\\u0627\\u062a\\u0648\\u0631\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',144,'select',1,0,NULL,'693db6ffe7047',NULL,'',1,NULL,0,NULL),
(348,'کاربری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u062f\\u0627\\u0631\\u06cc\",\"\\u0645\\u062f\\u06cc\\u0631\\u06cc\\u062a\\u06cc\",\"\\u062e\\u0627\\u0646\\u06af\\u06cc\",\"\\u0627\\u062f\\u0627\\u0631\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',144,'multipleSelect',1,0,NULL,'693db71f168eb',NULL,'',2,NULL,0,NULL),
(349,'ارتفاع کلی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',144,'number',1,0,NULL,'693db73e530bc','سانتیمتر','',3,NULL,0,NULL),
(350,'ارتفاع نشیمن از زمین',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',144,'number',1,0,NULL,'693db76d589e3','سانتیمتر','',4,NULL,0,NULL),
(351,'جنس پایه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0641\\u0644\\u0632\\u06cc\",\"\\u0686\\u0648\\u0628\\u06cc\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9 \\u062a\\u0642\\u0648\\u06cc\\u062a\\u200c\\u0634\\u062f\\u0647\",\"\\u0622\\u0644\\u0648\\u0645\\u06cc\\u0646\\u06cc\\u0648\\u0645\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',144,'select',1,0,NULL,'693db780cf2e5',NULL,'',5,NULL,0,NULL),
(352,'جنس روکش نشیمن و پشتی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0631\\u0645 \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc\",\"\\u067e\\u0627\\u0631\\u0686\\u0647\",\"\\u0645\\u0634\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',144,'select',1,0,NULL,'693db7ae468c8',NULL,'',6,NULL,0,NULL),
(353,'قابلیت تنظیم ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',144,'feature',1,0,NULL,'693db7c685ac0',NULL,'',7,NULL,0,NULL),
(354,'پشتی قابل تنظیم',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',144,'feature',1,0,NULL,'693db7e558aef',NULL,'',8,NULL,0,NULL),
(355,'پشتی طبی / ارگونومیک',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',144,'feature',1,0,NULL,'693db7eeb8cf7',NULL,'',9,NULL,0,NULL),
(356,'ویژگی ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062a\\u0646\\u0638\\u06cc\\u0645 \\u0632\\u0627\\u0648\\u06cc\\u0647 \\u0646\\u0634\\u06cc\\u0645\\u0646\",\"\\u062f\\u0633\\u062a\\u0647 \\u0642\\u0627\\u0628\\u0644 \\u062a\\u0646\\u0638\\u06cc\\u0645\",\"\\u067e\\u0634\\u062a\\u06cc \\u06af\\u0631\\u062f\\u0646 \\/ \\u0647\\u062f\\u200c\\u0631\\u0633\\u062a\",\"\\u06af\\u0648\\u062f\\u06cc \\u06a9\\u0645\\u0631 (Lumbar Support)\"]','Modules\\Listing\\App\\Models\\SubCategory',144,'multipleSelect',1,0,NULL,'693db7f714349',NULL,'',10,NULL,0,NULL),
(357,'حرکت و ساختار',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',144,'feature',1,0,NULL,'693db83fa7e7e',NULL,'چرخ‌دار یا ثابت\nقابلیت چرخش ۳۶۰ درجه\nقفل پشتی',11,NULL,0,NULL),
(358,'نوع مبلمان',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u0628\\u0644 \\u0627\\u0646\\u062a\\u0638\\u0627\\u0631\",\"\\u0645\\u0628\\u0644 \\u0645\\u062f\\u06cc\\u0631\\u06cc\\u062a\\u06cc\",\"\\u0645\\u0628\\u0644 \\u0627\\u062f\\u0627\\u0631\\u06cc \\u062a\\u06a9\\u200c\\u0646\\u0641\\u0631\\u0647\",\"\\u062f\\u0648\\u0646\\u0641\\u0631\\u0647\",\"\\u0633\\u0647\\u200c\\u0646\\u0641\\u0631\\u0647\",\"\\u0646\\u06cc\\u0645\\u200c\\u0633\\u062a\"]','Modules\\Listing\\App\\Models\\SubCategory',172,'select',1,0,NULL,'693db8aa71bab',NULL,'',NULL,NULL,0,NULL),
(359,'کاربری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0630\\u06cc\\u0631\\u0634\",\"\\u0627\\u0646\\u062a\\u0638\\u0627\\u0631\",\"\\u0645\\u062f\\u06cc\\u0631\\u06cc\\u062a\\u06cc\",\"\\u06a9\\u0646\\u0641\\u0631\\u0627\\u0646\\u0633\"]','Modules\\Listing\\App\\Models\\SubCategory',172,'select',1,0,NULL,'693db8ce6ccdf',NULL,'',NULL,NULL,0,NULL),
(360,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',172,'number',1,0,NULL,'693db8e8bf978','سانتیمتر','',NULL,NULL,0,NULL),
(361,'عرض / عمق',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',172,'number',1,0,NULL,'693db90139532','سانتیمتر','',NULL,NULL,0,NULL),
(362,'جنس اسکلت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0648\\u0628\",\"\\u0641\\u0644\\u0632\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',172,'select',1,0,NULL,'693db91000383',NULL,'',NULL,NULL,0,NULL),
(363,'جنس پایه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0641\\u0644\\u0632\\u06cc\",\"\\u0686\\u0648\\u0628\\u06cc\",\"\\u067e\\u0644\\u0627\\u0633\\u062a\\u06cc\\u06a9 \\u062a\\u0642\\u0648\\u06cc\\u062a\\u200c\\u0634\\u062f\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',172,'select',1,0,NULL,'693db9828445c',NULL,'',NULL,NULL,0,NULL),
(364,'جنس روکش',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0686\\u0631\\u0645 \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc\",\"\\u0686\\u0631\\u0645 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u067e\\u0627\\u0631\\u0686\\u0647\",\"\\u0645\\u062e\\u0645\\u0644\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',172,'select',1,0,NULL,'693db98f9acde',NULL,'',NULL,NULL,0,NULL),
(365,'جنس فوم',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0641\\u0648\\u0645 \\u0633\\u0631\\u062f\",\"\\u0641\\u0648\\u0645 \\u06af\\u0631\\u0645\",\"\\u0627\\u0633\\u0641\\u0646\\u062c\"]','Modules\\Listing\\App\\Models\\SubCategory',172,'select',1,0,NULL,'693db99d4fad2',NULL,'',NULL,NULL,0,NULL),
(366,'پشتی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062b\\u0627\\u0628\\u062a\",\"\\u0646\\u06cc\\u0645\\u0647\\u200c\\u0645\\u0646\\u062d\\u0646\\u06cc\",\"\\u0627\\u0631\\u06af\\u0648\\u0646\\u0648\\u0645\\u06cc\\u06a9\"]','Modules\\Listing\\App\\Models\\SubCategory',172,'select',1,0,NULL,'693db9afdcae3',NULL,'',NULL,NULL,0,NULL),
(367,'ویژگی ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0642\\u0627\\u0628\\u0644\\u06cc\\u062a \\u062a\\u0639\\u0648\\u06cc\\u0636 \\u0631\\u0648\\u06a9\\u0634\",\"\\u062f\\u0633\\u062a\\u0647\",\"\\u0645\\u0646\\u0627\\u0633\\u0628 \\u0627\\u0633\\u062a\\u0641\\u0627\\u062f\\u0647 \\u0637\\u0648\\u0644\\u0627\\u0646\\u06cc\\u200c\\u0645\\u062f\\u062a\"]','Modules\\Listing\\App\\Models\\SubCategory',172,'multipleSelect',1,0,NULL,'693db9ce11215',NULL,'',NULL,NULL,0,NULL),
(368,'گارانتی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',172,'feature',1,0,NULL,'693db9fad2f3c',NULL,'',NULL,NULL,0,NULL),
(369,'کاربری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0628\\u0627\\u06cc\\u06af\\u0627\\u0646\\u06cc \\u0627\\u0633\\u0646\\u0627\\u062f\",\"\\u0646\\u06af\\u0647\\u062f\\u0627\\u0631\\u06cc \\u067e\\u0631\\u0648\\u0646\\u062f\\u0647\",\"\\u0646\\u06af\\u0647\\u062f\\u0627\\u0631\\u06cc \\u0632\\u0648\\u0646\\u06a9\\u0646\",\"\\u0646\\u0645\\u0627\\u06cc\\u0634\\u06cc\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',100,'multipleSelect',1,0,NULL,'693dbaa5566a1',NULL,'',NULL,NULL,0,NULL),
(370,'محل استفاده',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u062a\\u0627\\u0642 \\u06a9\\u0627\\u0631\",\"\\u0627\\u062a\\u0627\\u0642 \\u0645\\u062f\\u06cc\\u0631\\u06cc\\u062a\",\"\\u0641\\u0636\\u0627\\u06cc \\u0628\\u0627\\u06cc\\u06af\\u0627\\u0646\\u06cc\",\"\\u0641\\u0636\\u0627\\u06cc \\u0639\\u0645\\u0648\\u0645\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',100,'multipleSelect',1,0,NULL,'693dbab02458d',NULL,'',NULL,NULL,0,NULL),
(371,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0641\\u0644\\u0632\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',100,'select',1,0,NULL,'693dbac31b9d9',NULL,'',NULL,NULL,0,NULL),
(372,'جنس درب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0641\\u0644\\u0632\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u0646\\u062f\\u0627\\u0631\\u062f\"]','Modules\\Listing\\App\\Models\\Category',100,'select',1,0,NULL,'693dbad001a88',NULL,'',NULL,NULL,0,NULL),
(373,'نوع درب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0644\\u0648\\u0644\\u0627\\u06cc\\u06cc\",\"\\u06a9\\u0634\\u0648\\u06cc\\u06cc\",\"\\u0631\\u06cc\\u0644\\u06cc\",\"\\u0628\\u062f\\u0648\\u0646 \\u062f\\u0631\\u0628\"]','Modules\\Listing\\App\\Models\\Category',100,'select',1,0,NULL,'693dbae313935',NULL,'',NULL,NULL,0,NULL),
(374,'تعداد طبقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',100,'number',1,0,NULL,'693dbaf18d233','طبقه','',NULL,NULL,0,NULL),
(375,'نوع طبقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u062b\\u0627\\u0628\\u062a\",\"\\u0642\\u0627\\u0628\\u0644 \\u062a\\u0646\\u0638\\u06cc\\u0645\"]','Modules\\Listing\\App\\Models\\Category',100,'select',1,0,NULL,'693dbb023658c',NULL,'',NULL,NULL,0,NULL),
(376,'ویژگی ها',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0642\\u0641\\u0644 \\u062f\\u0627\\u0631\",\"\\u067e\\u0627\\u06cc\\u0647\\u200c\\u062f\\u0627\\u0631\",\"\\u0642\\u0627\\u0628\\u0644\\u06cc\\u062a \\u062c\\u0627\\u0628\\u0647\\u200c\\u062c\\u0627\\u06cc\\u06cc\",\"\"]','Modules\\Listing\\App\\Models\\Category',100,'multipleSelect',1,0,NULL,'693dbb171dcb1',NULL,'',NULL,NULL,0,NULL),
(377,'نوع کانتر',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u06cc\\u0634\\u062e\\u0648\\u0627\\u0646 \\u067e\\u0630\\u06cc\\u0631\\u0634\",\"\\u06a9\\u0627\\u0646\\u062a\\u0631 \\u0645\\u0646\\u0634\\u06cc\",\"\\u06a9\\u0627\\u0646\\u062a\\u0631 \\u0627\\u0637\\u0644\\u0627\\u0639\\u0627\\u062a\",\"\\u067e\\u06cc\\u0634\\u062e\\u0648\\u0627\\u0646 \\u0644\\u0627\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',164,'select',1,0,NULL,'693dbb8bc0ec9',NULL,'',1,NULL,0,NULL),
(378,'کاربری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0630\\u06cc\\u0631\\u0634\",\"\\u0645\\u0646\\u0634\\u06cc\",\"\\u0627\\u0637\\u0644\\u0627\\u0639\\u200c\\u0631\\u0633\\u0627\\u0646\\u06cc\",\"\\u0648\\u0631\\u0648\\u062f\\u06cc \\u0633\\u0627\\u0632\\u0645\\u0627\\u0646\"]','Modules\\Listing\\App\\Models\\SubCategory',164,'multipleSelect',1,0,NULL,'693dbb9ef1c9b',NULL,'',6,NULL,0,NULL),
(379,'فرم کانتر',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0645\\u0633\\u062a\\u0642\\u06cc\\u0645\",\"L \\u0634\\u06a9\\u0644\",\"U \\u0634\\u06a9\\u0644\",\"\\u0645\\u0646\\u062d\\u0646\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',164,'select',1,0,NULL,'693dbbae5b18e',NULL,'',5,NULL,0,NULL),
(380,'تعداد نفرات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06cc\\u06a9 \\u0646\\u0641\\u0631\\u0647\",\"\\u062f\\u0648 \\u0646\\u0641\\u0631\\u0647\",\"\\u0686\\u0646\\u062f \\u0646\\u0641\\u0631\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',164,'select',1,0,NULL,'693dbbbf89fd9',NULL,'',7,NULL,0,NULL),
(381,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628 \\u0637\\u0628\\u06cc\\u0639\\u06cc\",\"\\u0641\\u0644\\u0632\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\SubCategory',164,'select',1,0,NULL,'693dbbd150d85',NULL,'',8,NULL,0,NULL),
(382,'جنس صفحه رویی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628\",\"\\u0633\\u0646\\u06af \\u0645\\u0635\\u0646\\u0648\\u0639\\u06cc\",\"\\u0634\\u06cc\\u0634\\u0647\"]','Modules\\Listing\\App\\Models\\SubCategory',164,'select',1,0,NULL,'693dbbdfdb7ee',NULL,'',9,NULL,0,NULL),
(383,'امکانات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0634\\u0648\",\"\\u06a9\\u0645\\u062f\",\"\\u0642\\u0641\\u0633\\u0647 \\u062f\\u0627\\u062e\\u0644\\u06cc\",\"\\u062c\\u0627\\u06cc \\u06a9\\u06cc\\u0633\",\"\\u062c\\u0627\\u06cc \\u0645\\u0627\\u0646\\u06cc\\u062a\\u0648\\u0631\"]','Modules\\Listing\\App\\Models\\SubCategory',164,'multipleSelect',1,0,NULL,'693dbbf15d1e4',NULL,'',10,NULL,0,NULL),
(384,'مدیریت کابل',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',164,'feature',1,0,NULL,'693dbc079a098',NULL,'',11,NULL,0,NULL),
(385,'پریز توکار',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',164,'feature',1,0,NULL,'693dbc20dd22f',NULL,'',12,NULL,0,NULL),
(386,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',164,'number',1,0,NULL,'693dbc45cccdb','سانتیمتر','',2,NULL,0,NULL),
(387,'عرض',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',164,'number',1,0,NULL,'693dbc53e7ac8','سانتیمتر','',3,NULL,0,NULL),
(388,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\SubCategory',164,'number',1,0,NULL,'693dbc60d08a9','سانتیمتر','',4,NULL,0,NULL),
(389,'نوع پارتیشن',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u067e\\u0627\\u0631\\u062a\\u06cc\\u0634\\u0646 MDF\",\"\\u067e\\u0627\\u0631\\u062a\\u06cc\\u0634\\u0646 \\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\",\"\\u067e\\u0627\\u0631\\u062a\\u06cc\\u0634\\u0646 \\u0622\\u06a9\\u0648\\u0633\\u062a\\u06cc\\u06a9\",\"\\u067e\\u0627\\u0631\\u062a\\u06cc\\u0634\\u0646 \\u062f\\u0648\\u200c\\u062c\\u062f\\u0627\\u0631\\u0647\",\"\\u067e\\u0627\\u0631\\u062a\\u06cc\\u0634\\u0646 \\u0631\\u0648\\u0645\\u06cc\\u0632\\u06cc\",\"\\u062c\\u062f\\u0627\\u06a9\\u0646\\u0646\\u062f\\u0647 \\u0645\\u062a\\u062d\\u0631\\u06a9\"]','Modules\\Listing\\App\\Models\\Category',98,'select',1,0,NULL,'693dbda8b9eab',NULL,'',NULL,NULL,0,NULL),
(390,'کاربری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0627\\u062a\\u0627\\u0642 \\u06a9\\u0627\\u0631\",\"\\u0645\\u062f\\u06cc\\u0631\\u06cc\\u062a\\u06cc\",\"\\u06a9\\u0646\\u0641\\u0631\\u0627\\u0646\\u0633\",\"\\u0641\\u0636\\u0627\\u06cc \\u0639\\u0645\\u0648\\u0645\\u06cc\",\"\\u0644\\u0627\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',98,'multipleSelect',1,0,NULL,'693dbdb7368c5',NULL,'',NULL,NULL,0,NULL),
(391,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',98,'number',1,0,NULL,'693dbdc537211','سانتیمتر','',NULL,NULL,0,NULL),
(392,'عرض / ضخامت',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',98,'number',1,0,NULL,'693dbdda53d38','سانتیمتر','',NULL,NULL,0,NULL),
(393,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',98,'number',1,0,NULL,'693dbdec87636','سانتیمتر','',NULL,NULL,0,NULL),
(394,'متریال مصرفی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0641\\u0644\\u0632\",\"\\u0686\\u0648\\u0628\",\"MDF\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',98,'select',1,0,NULL,'693dbdf6dae00',NULL,'',NULL,NULL,0,NULL),
(395,'قابلیت جابه‌جایی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',98,'checkBox',1,0,NULL,'693dbe11673fc',NULL,'',NULL,NULL,0,NULL),
(396,'قابلیت تنظیم ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',98,'checkBox',1,0,NULL,'693dbe290914d',NULL,'',NULL,NULL,0,NULL),
(397,'نیاز به مونتاژ',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',98,'checkBox',1,0,NULL,'693dbe31754ad',NULL,'',NULL,NULL,0,NULL),
(398,'نوع محصول',NULL,'\"not_regex:\\/<[^>]*>\\/|required\"','[\"\\u0642\\u0641\\u0633\\u0647 \\u062f\\u06cc\\u0648\\u0627\\u0631\\u06cc\",\"\\u0642\\u0641\\u0633\\u0647 \\u0627\\u06cc\\u0633\\u062a\\u0627\\u062f\\u0647\",\"\\u0648\\u06cc\\u062a\\u0631\\u06cc\\u0646 \\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\",\"\\u0634\\u0644\\u0641 \\u0645\\u062d\\u0635\\u0648\\u0644\",\"\\u0627\\u0633\\u062a\\u0646\\u062f \\u0648\\u06cc\\u062a\\u0631\\u06cc\\u0646\"]','Modules\\Listing\\App\\Models\\Category',104,'select',1,0,NULL,'693dbf374817e',NULL,'',NULL,NULL,0,NULL),
(399,'کاربری',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u0646\\u0645\\u0627\\u06cc\\u0634 \\u0645\\u062d\\u0635\\u0648\\u0644\",\"\\u0646\\u06af\\u0647\\u062f\\u0627\\u0631\\u06cc \\u06a9\\u0627\\u0644\\u0627\",\"\\u062a\\u0632\\u0626\\u06cc\\u0646\\u06cc\",\"\\u062a\\u0628\\u0644\\u06cc\\u063a\\u0627\\u062a\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',104,'multipleSelect',1,0,NULL,'693dbf9cb6697',NULL,'',NULL,NULL,0,NULL),
(400,'طول',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',104,'number',1,0,NULL,'693dbfb123edb','سانتیمتر','',NULL,NULL,0,NULL),
(401,'عرض / عمق',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',104,'number',1,0,NULL,'693dbfc02cd51','سانتیمتر','',NULL,NULL,0,NULL),
(402,'ارتفاع',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',104,'number',1,0,NULL,'693dbfca5987e','سانتیمتر','',NULL,NULL,0,NULL),
(403,'ارتفاع هر طبقه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',104,'number',1,0,NULL,'693dbfd3dc4fb','سانتیمتر','',NULL,NULL,0,NULL),
(404,'جنس بدنه',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628\",\"\\u0641\\u0644\\u0632\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',104,'select',1,0,NULL,'693dbfec3d3ca',NULL,'',NULL,NULL,0,NULL),
(405,'جنس صفحه‌ها / طبقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"MDF\",\"\\u0686\\u0648\\u0628\",\"\\u0634\\u06cc\\u0634\\u0647\",\"\\u0641\\u0644\\u0632\",\"\\u062a\\u0631\\u06a9\\u06cc\\u0628\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',104,'select',1,0,NULL,'693dbff87986b',NULL,'',NULL,NULL,0,NULL),
(406,'تعداد طبقات',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',104,'number',1,0,NULL,'693dc00da6409','طبقه','',NULL,NULL,0,NULL),
(407,'درب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',104,'checkBox',1,0,NULL,'693dc01b68bba',NULL,'',NULL,NULL,0,NULL),
(408,'نوع درب',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','[\"\\u06a9\\u0634\\u0648\\u06cc\\u06cc\",\"\\u0644\\u0648\\u0644\\u0627\\u06cc\\u06cc\",\"\\u0631\\u06cc\\u0644\\u06cc\",\"\\u0634\\u06cc\\u0634\\u0647\\u200c\\u0627\\u06cc\"]','Modules\\Listing\\App\\Models\\Category',104,'select',1,0,NULL,'693dc02d07bcf',NULL,'',NULL,NULL,0,NULL),
(409,'قابلیت جابه‌جایی',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',104,'checkBox',1,0,NULL,'693dc036e101c',NULL,'',NULL,NULL,0,NULL),
(410,'نیاز به مونتاژ',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',104,'checkBox',1,0,NULL,'693dc046be04b',NULL,'',NULL,NULL,0,NULL),
(411,'نور مخفی / LED',NULL,'\"not_regex:\\/<[^>]*>\\/|nullable\"','null','Modules\\Listing\\App\\Models\\Category',104,'feature',1,0,NULL,'693dc0508b538',NULL,'',NULL,NULL,0,NULL);
/*!40000 ALTER TABLE `fields` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gift_cards`
--

DROP TABLE IF EXISTS `gift_cards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `gift_cards` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `code` varchar(191) NOT NULL,
  `amount` int(11) NOT NULL,
  `limit` int(11) NOT NULL DEFAULT 1,
  `usedBy` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`usedBy`)),
  `expiry_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gift_cards_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gift_cards`
--

LOCK TABLES `gift_cards` WRITE;
/*!40000 ALTER TABLE `gift_cards` DISABLE KEYS */;
/*!40000 ALTER TABLE `gift_cards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `images`
--

DROP TABLE IF EXISTS `images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(191) NOT NULL,
  `ad_id` bigint(20) unsigned NOT NULL,
  `order` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `images_path_unique` (`path`),
  KEY `images_ad_id_foreign` (`ad_id`),
  CONSTRAINT `images_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `images`
--

LOCK TABLES `images` WRITE;
/*!40000 ALTER TABLE `images` DISABLE KEYS */;
INSERT INTO `images` (`id`, `path`, `ad_id`, `order`, `deleted_at`) VALUES (1,'uploads/duib-myz-tloyzyon-gloh/6a80d9e5808f6.webp',1,3,NULL),
(2,'uploads/duib-myz-tloyzyon-gloh/6a80d9e5b8b67.webp',1,2,NULL),
(3,'uploads/duib-myz-tloyzyon-gloh/6a80d9e5e8edf.webp',1,1,NULL),
(4,'uploads/duib-myz-tloyzyon-gloh/6a80d9e628e58.webp',1,4,NULL);
/*!40000 ALTER TABLE `images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `in_app_purchases`
--

DROP TABLE IF EXISTS `in_app_purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `in_app_purchases` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `provider` varchar(30) NOT NULL,
  `intent_id` char(36) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `ad_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(40) NOT NULL,
  `sku` varchar(100) NOT NULL,
  `amount_toman` bigint(20) unsigned NOT NULL,
  `days` smallint(5) unsigned NOT NULL DEFAULT 1,
  `parameters` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`parameters`)),
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `order_id` varchar(191) DEFAULT NULL,
  `purchase_token` varchar(255) DEFAULT NULL,
  `purchase_data` longtext DEFAULT NULL,
  `data_signature` text DEFAULT NULL,
  `provider_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`provider_data`)),
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `in_app_purchases_intent_id_unique` (`intent_id`),
  UNIQUE KEY `in_app_purchases_provider_order_id_unique` (`provider`,`order_id`),
  UNIQUE KEY `in_app_purchases_provider_purchase_token_unique` (`provider`,`purchase_token`),
  KEY `in_app_purchases_user_id_foreign` (`user_id`),
  KEY `in_app_purchases_provider_user_id_status_index` (`provider`,`user_id`,`status`),
  KEY `in_app_purchases_ad_id_index` (`ad_id`),
  KEY `in_app_purchases_status_index` (`status`),
  CONSTRAINT `in_app_purchases_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `in_app_purchases`
--

LOCK TABLES `in_app_purchases` WRITE;
/*!40000 ALTER TABLE `in_app_purchases` DISABLE KEYS */;
/*!40000 ALTER TABLE `in_app_purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=27079 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `likes`
--

DROP TABLE IF EXISTS `likes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `likes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `ad_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `likes_ad_id_user_id_unique` (`ad_id`,`user_id`),
  KEY `likes_user_id_foreign` (`user_id`),
  CONSTRAINT `likes_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`),
  CONSTRAINT `likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `likes`
--

LOCK TABLES `likes` WRITE;
/*!40000 ALTER TABLE `likes` DISABLE KEYS */;
/*!40000 ALTER TABLE `likes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `ip` varchar(45) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `description` text NOT NULL,
  `json` text DEFAULT NULL,
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ad_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` (`ip`, `user_id`, `description`, `json`, `id`, `created_at`, `updated_at`, `ad_id`) VALUES ('37.254.128.215',1,'New AD','{\"user_id\":1,\"title\":\"\\u0645\\u06cc\\u0632 \\u062a\\u0644\\u0648\\u06cc\\u0632\\u06cc\\u0648\\u0646 \\u062c\\u0644\\u0648\\u0647\",\"price\":\"16780000\",\"status\":\"new\",\"city_id\":null,\"category_id\":\"74\",\"slug\":\"duib-myz-tloyzyon-gloh\",\"description\":\"\\u062a\\u0648\\u0644\\u06cc\\u062f \\u0634\\u062f\\u0647 \\u0627\\u0632 \\u0627\\u0645 \\u062f\\u06cc \\u0627\\u0641 \\u062f\\u0631\\u062c\\u0647 \\u06cc\\u06a9\\n\",\"type\":\"normal\",\"main_category_id\":11,\"aparat_video\":null,\"location_lat\":null,\"location_lng\":null,\"updated_at\":\"2026-08-15T21:23:13.000000Z\",\"created_at\":\"2026-08-15T21:23:13.000000Z\",\"id\":1}',1,'2026-08-15 21:23:13','2026-08-15 21:23:13',NULL),
('37.254.128.215',1,'Confirm AD','{\"ad_id\":1}',2,'2026-08-15 21:31:21','2026-08-15 21:31:21',NULL);
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `main_categories`
--

DROP TABLE IF EXISTS `main_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `main_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `slug` varchar(191) NOT NULL,
  `NumberStatus` enum('withNumber','withoutNumber','follow_parents') NOT NULL DEFAULT 'withNumber',
  `svg` text DEFAULT NULL,
  `price` int(11) DEFAULT 0,
  `seo_title` varchar(250) DEFAULT NULL,
  `seo_description` varchar(250) DEFAULT NULL,
  `order` int(11) DEFAULT NULL,
  `hasPrice` enum('0','1') NOT NULL DEFAULT '1',
  `visibility` enum('visible','hidden') NOT NULL DEFAULT 'visible',
  `content` text DEFAULT NULL,
  `quota` int(11) DEFAULT 0,
  `configs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`configs`)),
  `top_content` text DEFAULT NULL,
  `allowed_users` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_users`)),
  `image_link` varchar(191) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `main_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `main_categories`
--

LOCK TABLES `main_categories` WRITE;
/*!40000 ALTER TABLE `main_categories` DISABLE KEYS */;
INSERT INTO `main_categories` (`id`, `name`, `slug`, `NumberStatus`, `svg`, `price`, `seo_title`, `seo_description`, `order`, `hasPrice`, `visibility`, `content`, `quota`, `configs`, `top_content`, `allowed_users`, `image_link`) VALUES (11,'دکوراسیون خانگی','دکوراسیون-خانگی','withNumber','<svg class=\"size-8 mx-auto block my-2 opacity-50\" viewBox=\"0 0 24 24\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <path d=\"M9 16C9.85038 16.6303 10.8846 17 12 17C13.1154 17 14.1496 16.6303 15 16\" stroke=\"red\" stroke-width=\"1.5\" stroke-linecap=\"round\"></path> <path d=\"M22 12.2039V13.725C22 17.6258 22 19.5763 20.8284 20.7881C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.7881C2 19.5763 2 17.6258 2 13.725V12.2039C2 9.91549 2 8.77128 2.5192 7.82274C3.0384 6.87421 3.98695 6.28551 5.88403 5.10813L7.88403 3.86687C9.88939 2.62229 10.8921 2 12 2C13.1079 2 14.1106 2.62229 16.116 3.86687L18.116 5.10812C20.0131 6.28551 20.9616 6.87421 21.4808 7.82274\" stroke=\"red\" stroke-width=\"1.5\" stroke-linecap=\"round\"></path> </g></svg>',30000,'دکوراسیون خانگی | بازار تخصصی خرید و فروش دکوراسیون منزل در دکومی','بازار تخصصی دکوراسیون خانگی برای خرید و فروش انواع لوازم دکوراسیون منزل; از مبلمان و میز تا فرش، آینه و روشنایی. آگهی‌های نو و دست‌دوم دکوراسیون خانگی در دکومی',1,'1','visible','<h3 data-end=\"958\" data-start=\"911\"><span dir=\"auto\">دکوراسیون خانگی، وقتی انتخاب ساده تر می شود</span></h3>\n<p data-end=\"1208\" data-start=\"960\"><span dir=\"auto\">در انتخاب دکوراسیون خانگی، چیزی که بیش از آن متفاوت است &laquo;دسترسی درست&raquo; است. وقتی بهدنبال یک محصول مشخص است، دیدن صدها آگهی نامرتبط فقط شما را خسته می کند. دکومی دقیقاً برای حل همین مشکل طراحی شده است یک بازار تخصصی که فقط روی دکوراسیون دارد.</span></p>\n<p data-end=\"1375\" data-start=\"1210\"><span dir=\"auto\">در این بخش، آگهی&zwnj;های مرتبط با دکوراسیون منزل به صورت دسته&zwnj;بندی&zwnj;شده قرار می&zwnj;گیرند تا بتوانید سریعتر به چیزی که می&zwnj;توانید برسید. بدون جستجوی طولانی و بدون حواس&zwnj;پرتی.</span></p>\n<hr data-end=\"1380\" data-start=\"1377\">\n<h3 data-end=\"1436\" data-start=\"1382\"><span dir=\"auto\">چه محصولاتی در دکوراسیون خانگی دکومی پیدا می کنید؟</span></h3>\n<p data-end=\"1520\" data-start=\"1438\"><span dir=\"auto\">در دسته&zwnj;های دکوراسیون خانگی، آگهی&zwnj;های متنوعی از بخش&zwnj;های مختلف منزل قرار دارند، از جمله:</span></p>\n<ul data-end=\"1796\" data-start=\"1521\">\n<li data-end=\"1545\" data-start=\"1521\">\n<p data-end=\"1545\" data-start=\"1523\"><span dir=\"auto\">مبلمان و نشیمن خانگی</span></p>\n</li>\n<li data-end=\"1594\" data-start=\"1546\">\n<p data-end=\"1594\" data-start=\"1548\"><span dir=\"auto\">میز جلو مبلی، میز ناهارخوری و میزهای کاربردی</span></p>\n</li>\n<li data-end=\"1632\" data-start=\"1595\">\n<p data-end=\"1632\" data-start=\"1597\"><span dir=\"auto\">تخت خواب، سرویس خواب، کمد و دراور</span></p>\n</li>\n<li data-end=\"1670\" data-start=\"1633\">\n<p data-end=\"1670\" data-start=\"1635\"><span dir=\"auto\">قفسه، کتابخانه و شلف&zwnj;های دکوراتیو</span></p>\n</li>\n<li data-end=\"1708\" data-start=\"1671\">\n<p data-end=\"1708\" data-start=\"1673\"><span dir=\"auto\">آینه های دکوراتیو و تابلوهای هنری</span></p>\n</li>\n<li data-end=\"1742\" data-start=\"1709\">\n<p data-end=\"1742\" data-start=\"1711\"><span dir=\"auto\">فرش، گلیم، موکت و انواع کفپوش</span></p>\n</li>\n<li data-end=\"1764\" data-start=\"1743\">\n<p data-end=\"1764\" data-start=\"1745\"><span dir=\"auto\">پرده و پوشش پنجره</span></p>\n</li>\n<li data-end=\"1796\" data-start=\"1765\">\n<p data-end=\"1796\" data-start=\"1767\"><span dir=\"auto\">روشنایی و چراغهای دکوراتیو</span></p>\n</li>\n</ul>\n<p data-end=\"1891\" data-start=\"1798\"><span dir=\"auto\">این ساختار باعث می&zwnj;شود کاربر دقیقاً در همان چیزی باشد که به آن نیاز دارد، نه بیشتر و نه کمتر.</span></p>\n<hr data-end=\"1896\" data-start=\"1893\">\n<h3 data-end=\"1949\" data-start=\"1898\"><span dir=\"auto\">خرید و فروش دکوراسیون خانگی، بدون محدودیت مکانی</span></h3>\n<p data-end=\"2157\" data-start=\"1951\"><span dir=\"auto\">در دکومی، فروش می&zwnj;تواند آگهی دکوراسیون خانگی خود را به&zwnj;صورت نو یا دست&zwnj;دوم ثبت کند و همزمان آن را در چند شهر یا استان نشان دهد. این یعنی شانس بیشتر برای خرید و انتخاب های متنوع تر برای خریدار.</span></p>\n<p data-end=\"2275\" data-start=\"2159\"><span dir=\"auto\">از طرف دیگر، می&zwnj;توان آگهی&zwnj;ها را بر اساس شهر، استان و نوع محصول بررسی کرد و راحت&zwnj;تر به گزینه مناسب برسند.</span></p>\n<hr data-end=\"2280\" data-start=\"2277\">\n<h3 data-end=\"2334\" data-start=\"2282\"><span dir=\"auto\">چرا دکومی برای دکوراسیون خانگی بهتر است؟</span></h3>\n<p data-end=\"2424\" data-start=\"2336\"><span dir=\"auto\">دکومی یک سایت عمومی آگهی نیست؛ تمرکز آن فقط روی دکوراسیون است. همین تخصصی بودن باعث شد:</span></p>\n<ul data-end=\"2525\" data-start=\"2425\">\n<li data-end=\"2455\" data-start=\"2425\">\n<p data-end=\"2455\" data-start=\"2427\"><span dir=\"auto\">آگهی&zwnj;ها هدفمندتر دیده می&zwnj;شوند</span></p>\n</li>\n<li data-end=\"2486\" data-start=\"2456\">\n<p data-end=\"2486\" data-start=\"2458\"><span dir=\"auto\">خریدار سریعتر تصمیم گرفتن</span></p>\n</li>\n<li data-end=\"2525\" data-start=\"2487\">\n<p data-end=\"2525\" data-start=\"2489\"><span dir=\"auto\">فروشنده با مخاطب واقعی روبه&zwnj;رو شود</span></p>\n</li>\n</ul>\n<p data-end=\"2633\" data-start=\"2527\"><span dir=\"auto\">اگر به&zwnj;دنبال خرید هوشمندانه یا فروش دکوراسیون خانگی هستید، این دسته&zwnj;بندی نقطه شروع مناسبی برای شماست.</span></p>\n<hr data-end=\"2638\" data-start=\"2635\">\n<h3 data-end=\"2677\" data-start=\"2640\"><span dir=\"auto\">نکاتی برای فروش و فروشندگان</span></h3>\n<p data-end=\"2864\" data-start=\"2679\"><span dir=\"auto\">قبل از خرید، مشخصات آگهی&zwnj;ها را به دقت بررسی کنید و از یک محصول با فضای منزل مطمئن باشید. اگر فروشنده هستید، اطلاعات کامل و واضحی را ثبت می&zwnj;کنید که بیشتر مورد توجه قرار می&zwnj;گیرد و فروش سریع&zwnj;تر خواهد شد.</span></p>',5,'[\"link\",\"SecurePayment\"]','',NULL,'category-images/WyLXh1s4TcXYbrareOTANF9yDASWDvdnFhyMQKvj.png'),
(12,'دکوراسیون اداری','دکوراسیون-اداری','withNumber','<svg class=\"size-8 mx-auto block my-2 opacity-50\" viewBox=\"0 0 24 24\" version=\"1.1\" xml:space=\"preserve\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" fill=\"currentColor\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <style type=\"text/css\"> .st0{display:none;} .st1{display:inline;} .st2{opacity:0.2;fill:currentColor;stroke:currentColor;stroke-width:5.000000e-02;stroke-miterlimit:10;} </style> <g id=\"grid_system\"></g> <g id=\"_icons\"> <g> <path d=\"M16.3,9h-0.6C15.3,9,15,9.3,15,9.7v0.6c0,0.4,0.3,0.7,0.7,0.7h0.6c0.4,0,0.7-0.3,0.7-0.7V9.7C17,9.3,16.7,9,16.3,9z\"></path> <path d=\"M21,19V7.5c0-1.3-0.8-2.4-2-3l-3.8-1.6c-0.7-0.3-1.5-0.2-2.2,0.2c-0.6,0.4-1,1.1-1,1.9v4.3l-6.8,2.3C3.9,12,3,13.2,3,14.6 V19c-0.6,0-1,0.4-1,1s0.4,1,1,1h1h3h3h3h7h1c0.6,0,1-0.4,1-1S21.6,19,21,19z M9,19H8v-1h1V19z M12,19h-1v-2c0-0.6-0.4-1-1-1H7 c-0.6,0-1,0.4-1,1v2H5v-4.4c0-0.5,0.3-1,0.8-1.2l6.2-2.1V19z M19,19h-1v-3c0-0.6-0.4-1-1-1h-1c-0.6,0-1,0.4-1,1v3h-1v-9V5 c0-0.1,0.1-0.2,0.1-0.3c0.1,0,0.2-0.1,0.3,0l3.8,1.6C18.7,6.5,19,7,19,7.5V19z\"></path> </g> </g> </g></svg>',40000,NULL,NULL,2,'1','visible','',3,'[\"link\"]','',NULL,NULL),
(13,'دکوراسیون فروشگاهی و تجاری','دکوراسیون-فروشگاهی-و-تجاری','withNumber','<svg class=\"size-8 mx-auto block my-2 opacity-50\" viewBox=\"0 0 64 64\" xmlns=\"http://www.w3.org/2000/svg\" stroke-width=\"3\" stroke=\"red\" fill=\"none\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"><path d=\"M52,27.18V52.76a2.92,2.92,0,0,1-3,2.84H15a2.92,2.92,0,0,1-3-2.84V27.17\"></path><polyline points=\"26.26 55.52 26.26 38.45 37.84 38.45 37.84 55.52\"></polyline><path d=\"M8.44,19.18s-1.1,7.76,6.45,8.94a7.17,7.17,0,0,0,6.1-2A7.43,7.43,0,0,0,32,26a7.4,7.4,0,0,0,5,2.49,11.82,11.82,0,0,0,5.9-2.15,6.66,6.66,0,0,0,4.67,2.15,8,8,0,0,0,7.93-9.3L50.78,9.05a1,1,0,0,0-.94-.65H14a1,1,0,0,0-.94.66Z\"></path><line x1=\"8.44\" y1=\"19.18\" x2=\"55.54\" y2=\"19.18\"></line><line x1=\"21.04\" y1=\"19.18\" x2=\"21.04\" y2=\"8.4\"></line><line x1=\"32.05\" y1=\"19.18\" x2=\"32.05\" y2=\"8.4\"></line><line x1=\"43.01\" y1=\"19.18\" x2=\"43.01\" y2=\"8.4\"></line></g></svg>',40000,NULL,NULL,3,'1','visible','',3,'[]','',NULL,NULL),
(19,'خدمات دکوراسیون','خدمات-دکوراسیون','withNumber','',40000,NULL,NULL,4,'1','visible','',3,'[]','',NULL,NULL);
/*!40000 ALTER TABLE `main_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(191) NOT NULL,
  `type` varchar(191) NOT NULL,
  `mime_type` varchar(191) DEFAULT NULL,
  `size` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=240 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_10_12_000000_create_users_table',1),
(2,'2019_08_19_000000_create_failed_jobs_table',1),
(3,'2022_11_01_133149_create_countries_table',1),
(4,'2022_11_01_133337_create_states_table',1),
(5,'2022_11_01_203654_create_main_categories_table',1),
(6,'2022_11_02_125135_create_cities_table',1),
(7,'2022_11_02_183815_create_categories_table',1),
(8,'2022_11_03_000428_create_ads_table',1),
(9,'2022_11_03_205924_update_users_table',1),
(10,'2022_11_04_191710_create_cache_table',1),
(11,'2022_12_04_115341_create_calllogs_table',1),
(12,'2022_12_25_050739_create_jobs_table',1),
(13,'2023_01_05_002310_create_active_code',1),
(14,'2023_02_15_171115_create_images_table',1),
(15,'2023_04_04_133128_create_sub_categories_table',1),
(16,'2023_04_19_124859_create_invoices_table',1),
(17,'2023_07_12_210717_update_countries_table',1),
(18,'2023_07_12_212221_update_states_table',1),
(19,'2023_10_10_145337_create_transactions_table',1),
(20,'2023_11_11_115211_create_logs_table',1),
(21,'2023_11_17_152032_add_type_to_ads_table',1),
(22,'2023_11_17_195915_remove_title_from_categories_table',1),
(23,'2023_11_17_195956_remove_title_from_main_categories_table',1),
(24,'2023_11_20_120725_create_configs_table',1),
(25,'2023_11_27_063109_fix_column_name_in_ads_table',1),
(26,'2023_12_02_161944_create_sessions_table',1),
(27,'2023_12_04_221223_update_configs_table',1),
(28,'2023_12_21_183253_update_configs_table',1),
(29,'2023_12_29_163625_add_main_category_id_to_ads_table',1),
(30,'2024_01_01_000000_create_campaigns_table',1),
(31,'2024_01_13_214956_create_support_table',1),
(32,'2024_01_31_234908_create_posts_table',1),
(33,'2024_02_06_204118_update_configs_table',1),
(34,'2024_02_09_104514_create_notifications_table',1),
(35,'2024_02_09_114534_update_notifications_table',1),
(36,'2024_02_09_164247_update_notifications_table',1),
(37,'2024_02_21_151646_update_logs_table',1),
(38,'2024_03_01_155221_add_location_to_ads_table',1),
(39,'2024_03_03_005328_create_book_marks_table',1),
(40,'2024_03_10_174234_add_new_things_to_users_table',1),
(41,'2024_03_12_152154_add_published_at_to_ads_table',1),
(42,'2024_03_13_102353_add_national_code_to_users_table',1),
(43,'2024_03_13_184935_create_fields_table',1),
(44,'2024_03_17_163422_ad_verify_level_to_users_table',1),
(45,'2024_03_18_002825_ad_reject_info_to_ads_table',1),
(46,'2024_03_19_204705_disable_unique_for_national_code_in_users_table',1),
(47,'2024_03_20_010156_ad_link_to_notifications_table',1),
(48,'2024_03_22_083257_create_notes_table',1),
(49,'2024_03_29_093305_add_attributes_to_ads_table',1),
(50,'2024_03_30_020942_create_reports_table',1),
(51,'2024_04_02_044314_morph_fields_table',1),
(52,'2024_04_02_225710_update_fields_table',1),
(53,'2024_04_08_005028_update_cities_table',1),
(54,'2024_04_10_023947_ad_thumb_path_to_ads_table',1),
(55,'2024_04_14_134544_add_city_name_to_ads_table',1),
(56,'2024_04_14_225410_create_wallets_table',1),
(57,'2024_04_15_110532_update_transactions_table',1),
(58,'2024_04_15_112443_update_transactins_table',1),
(59,'2024_04_15_115128_update_transactins_table',1),
(60,'2024_04_16_115121_update_ads_table',1),
(61,'2024_04_21_131711_add_city_id_to_users_table',1),
(62,'2024_04_25_003638_fix_main_cats_conflict',1),
(63,'2024_04_25_225548_update_reports_table',1),
(64,'2024_04_26_171916_update_fields_table',1),
(65,'2024_04_28_152128_add_sub_category_id_to_ads_table',1),
(66,'2024_04_28_152514_delete_timestamps_from_main_categories_table',1),
(67,'2024_05_01_171755_add_suffix_to_fields_table',1),
(68,'2024_05_17_174949_update_posts_table',1),
(69,'2024_05_22_174623_add_allowed_users_to_categories',1),
(70,'2024_05_24_162820_add_show_number_to_categories',1),
(71,'2024_05_27_014123_add_svg_to_categories',1),
(72,'2024_05_31_113658_create_likes_table',1),
(73,'2024_05_31_113818_ad_likes_count_to_ads_table',1),
(74,'2024_06_03_224633_ad_featured_column_to_cities_table',1),
(75,'2024_06_06_112916_add_video_to_ads_table',1),
(76,'2024_06_16_005611_add_price_to_categories',1),
(77,'2024_06_16_034601_add_submit_price_to_ads_table',1),
(78,'2024_06_17_151401_add_payment_status_to_ads_table',1),
(79,'2024_06_18_205754_optimize_categories_table',1),
(80,'2024_06_23_145639_update_wallets_table',1),
(81,'2024_06_25_151016_seo_tables_for_main_categories',1),
(82,'2024_06_28_130220_add_note_to_transactions_table',1),
(83,'2024_07_01_171620_create_stories_table',1),
(84,'2024_07_12_171132_add_order_to_all_categories',1),
(85,'2024_07_13_224022_add_price_status_to_categories',1),
(86,'2024_07_19_135243_create_sample_notes_table',1),
(87,'2024_07_20_012218_delete_time_stamps_from_cities_table',1),
(88,'2024_07_20_012403_delete_time_stamps_from_images_table',1),
(89,'2024_07_21_182313_create_ads_data_table',1),
(90,'2024_08_02_155035_ad_status_to_main_categories',1),
(91,'2024_08_04_015642_ad_views_count_to_stories_table',1),
(92,'2024_08_04_020147_create_special_table',1),
(93,'2024_08_29_224145_add__config_type_to__configs_table',1),
(94,'2024_09_09_071016_add_content_to_categories',1),
(95,'2024_09_11_060027_add_icon_to_fields',1),
(96,'2024_09_22_162020_create_published_ads_table',1),
(97,'2024_09_28_164249_update_sample_notes_table',1),
(98,'2024_09_28_200303_create_draft_ads_table',1),
(99,'2024_09_29_053901_create_redirects_table',1),
(100,'2024_10_03_150441_change_published_at_default_value',1),
(101,'2024_10_05_194922_add_badges_to_ads_table',1),
(102,'2024_10_09_001436_create_shops_table',1),
(103,'2024_10_14_130605_add_order_to_fields_table',1),
(104,'2024_10_14_160325_add_quota_to_main_categories',1),
(105,'2024_10_14_163355_create_ads_quota_table',1),
(106,'2024_10_17_235712_create_gift_cards_table',1),
(107,'2024_10_20_112046_remove_non_used_columns_from_categories',1),
(108,'2024_10_21_222925_update_gift_cards_table',1),
(109,'2024_10_25_212759_create_slides_table',1),
(110,'2024_11_09_113340_create_pinned_ads_table',1),
(111,'2024_11_10_125917_update_pinned_ads_table',1),
(112,'2024_11_10_144845_create_republish_quota_table',1),
(113,'2024_11_15_191135_update_ads_data_table',1),
(114,'2024_11_17_182314_update_slides_table',1),
(115,'2024_11_18_145726_add_has_subscription_to_users_table',1),
(116,'2024_11_18_170526_add_subscription_expiry_to_users_table',1),
(117,'2024_11_24_182245_update_categories_table',1),
(118,'2024_11_24_235413_create_top_up_requests_table',1),
(119,'2024_11_27_015528_update_ads_table',1),
(120,'2024_12_13_215817_add_blocked_to_wallets_table',1),
(121,'2024_12_16_010541_add_province_id_to_cities_table',1),
(122,'2024_12_25_204111_create_conversations_table',1),
(123,'2024_12_25_210025_create_chats_table',1),
(124,'2024_12_27_235531_update_cities_table',1),
(125,'2024_12_28_144132_add_unread_messages_count_to_users_table',1),
(126,'2024_12_31_203843_update_conversations_table',1),
(127,'2025_01_01_203718_update_ads_table',1),
(128,'2025_01_01_223807_update_conversations_table',1),
(129,'2025_01_03_023043_update_wallets_table--table=wallets',1),
(130,'2025_01_09_110039_update_provinces_table',1),
(131,'2025_01_14_232957_update_conversations_table',1),
(132,'2025_02_03_205921_update_specials_table',1),
(133,'2025_02_17_133054_add_used_at_to_quota_table',1),
(134,'2025_02_24_191522_create_pages_table',1),
(135,'2025_02_25_153052_update_pages_table',1),
(136,'2025_03_05_200631_create_neighborhoods_table',1),
(137,'2025_03_06_000005_add_neighborhood_to_ads_table',1),
(138,'2025_03_09_235213_update_ads_table',1),
(139,'2025_04_09_130655_add_details_to_shops_table',1),
(140,'2025_04_10_053821_update_slides_table',1),
(141,'2025_04_19_131847_create_conversations_block_table',1),
(142,'2025_04_19_200103_create_blocked_phrases_table',1),
(143,'2025_04_26_003539_update_redirects_table',1),
(144,'2025_04_28_021824_update_quota_table',1),
(145,'2025_05_01_211449_add_configs_to_all_categories_table',1),
(146,'2025_05_05_004051_update_ads_table',1),
(147,'2025_05_27_232847_create_users_extra_data',1),
(148,'2025_05_28_084127_create_media_table',1),
(149,'2025_05_28_170244_update_users_extra_data_table',1),
(150,'2025_06_02_202806_add__top_content_to_all_categories',1),
(151,'2025_06_08_095657_ad_link_table_to_ads_table',1),
(152,'2025_06_09_175510_create_secure_payments_table',1),
(153,'2025_06_10_194002_create_withdrawals_table',1),
(154,'2025_06_19_131811_remove_allowed_users_column_from_all_categories',1),
(155,'2025_07_12_193212_create_views_table',1),
(156,'2025_07_15_232356_create_discount_codes_table',1),
(157,'2025_07_18_221749_restore_allowed_users',1),
(158,'2025_07_20_023657_update_secure_payments_table',1),
(159,'2025_07_23_002728_softdeletes_for_images_table',1),
(160,'2025_07_26_223235_updat_chats_table',1),
(161,'2025_07_30_105303_update_wallets_table',1),
(162,'2025_08_19_230151_create_models_table',1),
(163,'2025_08_23_141811_add_place_holder_and_labeled_to_fields',1),
(164,'2025_08_23_181400_add_label_to_ads_table',1),
(165,'2025_08_27_235545_create_permission_tables',1),
(166,'2025_08_29_031826_add_transaction_id_to_secure_payments_table',1),
(167,'2025_09_03_021541_add_list_id_to_fields_table',1),
(168,'2025_09_10_161331_update_fields_table',1),
(169,'2025_09_10_195023_update_chats_table',1),
(170,'2025_09_30_115226_make_phone_nullable_in_users_table',1),
(171,'2025_10_09_161631_add_google_id_to_users_table',1),
(172,'2025_10_17_195701_add_order_column_to_images_table',1),
(173,'2025_11_08_000001_add_searchable_column_to_fields_table',1),
(174,'2025_11_09_000000_create_otp_block_table',1),
(175,'2025_11_10_151929_add_image_link_to_categories',1),
(176,'2025_11_10_210000_add_story_fields',1),
(177,'2025_11_12_144335_create_smart_tasks_table',1),
(178,'2025_11_19_113118_add_coordinates_to_neighborhoods_table',1),
(179,'2025_11_21_113216_add_admin_only_to_fields_table',1),
(180,'2025_11_30_145339_add_tax_and_commission_to_secure_payments_table',1),
(181,'2025_11_30_145817_add_buyer_description_and_attachment_to_secure_payments_table',1),
(182,'2025_12_02_015716_add_additional_attachments_to_secure_payments_table',1),
(183,'2025_12_02_022439_create_videos_table',1),
(184,'2025_12_02_194441_rename_persianname_to_localname_in_countries_and_provinces',1),
(185,'2025_12_18_222625_add_help_text_to_fields_table',1),
(186,'2025_12_20_000000_add_due_date_to_secure_payments_table',1),
(187,'2025_12_20_214943_add_currency_to_ads_table',1),
(188,'2025_12_30_000000_add_photos_to_users_table',1),
(189,'2026_02_01_120000_update_redirects_url_destination_columns',1),
(190,'2026_02_04_190000_add_email_verified_at_to_users_table',1),
(191,'2026_02_05_190000_convert_myisam_to_innodb',1),
(192,'2026_02_22_120000_add_ad_id_to_top_up_requests_table',1),
(193,'2026_02_23_000001_expand_payment_status_enum_on_ads_table',1),
(194,'2026_02_24_210000_add_purpose_to_top_up_requests_table',1),
(195,'2026_04_04_000000_fix_auto_increment_on_notifications_table',1),
(196,'2026_04_17_120000_add_boost_image_id_to_top_up_requests_table',1),
(197,'2026_04_20_120000_add_boost_schedule_at_to_top_up_requests_table',1),
(198,'2026_05_08_130000_update_cities_name_unique_index',1),
(199,'2026_05_08_140000_add_purchased_count_to_ads_and_inventory_applied_at_to_secure_payments',1),
(200,'2026_05_08_160000_add_discount_inventory_to_ads_table',1),
(201,'2026_05_08_170000_add_quantity_to_secure_payments_table',1),
(202,'2025_04_25_230923_add_schedule_to_ads_table',2),
(203,'2025_07_05_122637_create_posts_table',3),
(204,'2025_07_05_124830_create_blog_categories_table',3),
(205,'2025_07_06_124830_update_blog_posts_table',3),
(206,'2025_09_08_104514_update_posts_table',3),
(207,'2025_12_30_000001_add_seo_fields_to_blog_categories_table',3),
(208,'2026_02_14_000001_add_status_to_posts_table',3),
(209,'2025_06_03_145109_add_pricicing_to_ads_table',4),
(210,'2024_08_30_093935_create_comments_table',5),
(211,'2025_04_11_000000_add_rating_to_comments_table',5),
(212,'2025_10_30_184700_create_tickets_table',6),
(213,'2025_10_30_184714_create_ticket_messages_table',6),
(214,'2025_11_04_165844_add_voice_message_to_ticket_messages_table',6),
(215,'2026_05_18_090000_add_order_to_slides_table',7),
(216,'2026_05_19_120000_create_ad_pending_boosts_table',7),
(217,'2026_06_06_123000_add_unique_city_id_name_to_neighborhoods_table',7),
(218,'2026_06_10_121700_add_description_to_neighborhoods_table',7),
(219,'2026_06_14_000000_add_home_performance_indexes',7),
(220,'2026_06_14_000001_replace_home_status_indexes_with_order_indexes',7),
(221,'2026_06_28_000001_add_map_coordinate_indexes_to_ads_table',7),
(222,'2026_07_01_000001_add_conditional_logic_to_fields_table',7),
(223,'2026_07_05_000001_add_expired_at_to_ads_table',7),
(224,'2026_07_05_000002_create_ad_renewal_reminder_logs_table',7),
(225,'2026_07_16_000001_create_listing_divar_imports_table',7),
(226,'2026_07_22_000003_add_reason_to_reports_and_report_sample_note_type',7),
(227,'2026_07_30_000001_add_chat_fields_to_reports_table',7),
(228,'2026_08_07_000001_create_blog_comments_table',8),
(229,'2026_08_19_000001_drop_listing_divar_imports_table',9),
(230,'2026_08_21_000001_add_city_id_to_slides_table',9),
(231,'2026_09_04_000001_add_read_tracking_to_chats_table',10),
(232,'2026_09_04_000002_create_chat_push_tables',10),
(233,'2026_09_05_000003_add_last_notified_at_to_chat_notification_states',10),
(234,'2026_09_05_000004_create_web_push_notification_tables',10),
(235,'2026_09_04_000001_create_web_push_subscriptions_table',11),
(236,'2026_09_18_000001_update_otp_block_identifier',12),
(237,'2026_09_27_000001_add_fields_cache_to_ads_table',13),
(238,'2026_09_28_000001_make_users_password_nullable',13),
(239,'2026_10_08_000001_create_in_app_purchases_table',14);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `models`
--

DROP TABLE IF EXISTS `models`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `models` (
  `id` varchar(60) NOT NULL,
  `name` varchar(191) NOT NULL,
  `models` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`models`)),
  UNIQUE KEY `models_id_unique` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `models`
--

LOCK TABLES `models` WRITE;
/*!40000 ALTER TABLE `models` DISABLE KEYS */;
/*!40000 ALTER TABLE `models` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `neighborhoods`
--

DROP TABLE IF EXISTS `neighborhoods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `neighborhoods` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `city_id` bigint(20) unsigned NOT NULL,
  `description` text DEFAULT NULL,
  `coordinates` varchar(191) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `neighborhoods_city_id_name_unique` (`city_id`,`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2052 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neighborhoods`
--

LOCK TABLES `neighborhoods` WRITE;
/*!40000 ALTER TABLE `neighborhoods` DISABLE KEYS */;
INSERT INTO `neighborhoods` (`id`, `name`, `city_id`, `description`, `coordinates`) VALUES (1,'آبشار',305,'هفده شهریور، ری، خیابان آبشار، گوته، محلاتی',NULL),
(2,'آبشار تهران',305,NULL,NULL),
(3,'آجودانیه',305,'سباری، موحد دانش، منجیل',NULL),
(4,'آذربایجان',305,'کلهر، آذربایجان، رودکی، آزادی',NULL),
(5,'آذری',305,'قدرت پاکی، لقمان حکیم، امام‌زاده حسن',NULL),
(6,'آرارات',305,'سئول، فجر، ونک، رشید یاسمی، آفتاب، خدامی',NULL),
(7,'آرژانتین',305,'آرژانتین، احمد قصیر، خالد اسلامبولی، ولیعصر، الوند، بیهقی',NULL),
(8,'آسمان',305,'فرحزادی، سرو غربی، کوهستان، طاهرخانی، هاشمی رفسنجانی',NULL),
(9,'آشتیانی',305,'دماوند، یاسینی، چایچی، خاقانی، اطلاعات، بلال حبشی',NULL),
(10,'آهنگ',305,'ابوذر، میثم، نبرد، محلاتی، علامه امینی، ده‌حقی، زمزم، گلشناس',NULL),
(11,'ائمه اطهار',305,'ائمه اطهار، ابوذر، نبرد شمالی، پرستار، مقداد، کریمشاهیان',NULL),
(12,'اباذر',305,'اباذر، پیامبر شرقی، دوم صادقیه، شالی، گلستان، اسکندرزاده، کاشانی',NULL),
(13,'ابراهیم‌آباد',305,NULL,NULL),
(14,'ابن بابویه',305,NULL,NULL),
(15,'ابوذر (منطقه ۱۵)',305,NULL,NULL),
(16,'اتابک',305,'ذوالفقاری، خاوران، رضایی، هاشم‌آباد، مبعث',NULL),
(17,'اتحاد',305,'اتحاد، احسان، فرهنگسرا',NULL),
(18,'اختیاریه',305,'اختیاریه شمالی، دیباجی جنوبی، کلاهدوز، پاسداران، منظریه، جهانتاب، کاوه، سنجابی',NULL),
(19,'اراج',305,NULL,NULL),
(20,'ارامنه',305,'ارامنه، نامجو، سبلان شمالی، مدنی، اجاره‌دار',NULL),
(21,'ارم',305,'فردوس غرب، بهار شمالی، بهار جنوبی، هلال احمر',NULL),
(22,'ازگل',305,'بیدستان، نوبهار، گلچین، ارتش، بابایی، آبشار، شهید محلاتی',NULL),
(23,'استاد معین',305,'استاد معین، لعل، آزادی، دامپزشکی، هاشمی، غیاثوند، دهقان، طوس غربی',NULL),
(24,'استخر',305,'استخر، شهید بهشتی، بابایی، دانشگاه، بهار، شهرک شهید بهشتی',NULL),
(25,'اسفندیاری',305,'میثاق، لطیفی، هویزه',NULL),
(26,'اسکندری',305,'اسکندری جنوبی، مرتضوی، کمیل، کمالی، نواب، امام خمینی، شکوفه، آذربایجان',NULL),
(27,'افسریه',305,NULL,NULL),
(28,'اقدسیه',305,'موحد دانش، گلستان شمالی، گلستان جنوبی، منجیل، عزت‌الله انتظامی، فیروزبخش، صاحبقرانیه',NULL),
(29,'اکباتان',305,'اکباتان، بوذری، صنایع هواپیمایی، شهرک اکباتان',NULL),
(30,'المهدی',305,'سردار جنگل شمالی، سیمون بولیوار، فکوری، زیتون، صبا، اشرفی اصفهانی',NULL),
(31,'الهیه',305,'فیاضی، ولیعصر، چناران، خزر، آقا بزرگی، شریفی‌منش، شریعتی، استانبول',NULL),
(32,'امامت',305,'امامت، دماوند، سی‌متری نیروی هوایی، ابوریحان، تیموری‌فر',NULL),
(33,'امامزاده حسن(ع)',305,NULL,NULL),
(34,'امامزاده قاسم',305,NULL,NULL),
(35,'امام سجاد(ع)',305,NULL,NULL),
(36,'امانیه',305,'نلسون ماندلا، اسفندیار، صبا، ناهید غربی، ناهید شرقی، جام جم، آرش غربی، ولیعصر',NULL),
(37,'امیرآباد',305,'کارگر شمالی، آزادگان، جانبازان، جلال آل آحمد، کردستان، فرشی‌مقدم',NULL),
(38,'امیر بهادر',305,'بشیری، فروزش، وحدت اسلامی، بشیری، مدرس، ولیعصر، تشکری موحد، مولوی',NULL),
(39,'امیریه',305,'وحدت اسلامی، بشیری، فرهنگ، ابوسعید، ولیعصر، منیریه، کارگر جنوبی، قزوین',NULL),
(40,'امین حضور',305,'ری، پانزده خرداد، مصطفی خمینی',NULL),
(41,'شهر‌زیبا',305,NULL,NULL),
(42,'اوقاف',305,'سراج، دلاوران، اردیبهشت، هنگام',NULL),
(43,'اوین',305,'درکه، اعرابی، غیاثی، کچویی، دانشجو',NULL),
(44,'ایران',305,'ایران، شهدا، گوته، فیاض‌بخش، دیالمه، هفده شهریور، مجاهدین',NULL),
(45,'ایرانشهر',305,'ایرانشهر، هفت تیر، کریمخان، خردمند جنوبی، مفتح، سپهبد قرنی، سمیه',NULL),
(46,'ایوانک',305,'ایوانک، خوارزم، فلامک، زرافشان، فرحزادی، سیمای ایران',NULL),
(47,'باغ آذری',305,NULL,NULL),
(48,'باغ خزانه',305,'عارف قزوینی، تهمتن، عبید زاکانی، مهمان نوازان، قزوین، امام‌زاده حسن',NULL),
(49,'باغ رضوان',305,NULL,NULL),
(50,'باغ فردوس',305,'دربندی، ولیعصر، توتونچی',NULL),
(51,'باغ فیض',305,'پیامبر مرکزی، هجرت، مهستان، ستاری، اشرفی اصفهانی، حکیم، عدل جنوبی، امیر ابراهیم، بیست و دو بهمن',NULL),
(52,'بریانک',305,'بریانک غربی، محبوب مجاز، صفدری، کمیل، نواب، قزوین',NULL),
(53,'بلوار کشاورز',305,'کشاورز، فلسطین شمالی، زرتشت غربی، حجاب، دائمی، فاطمی، ولیعصر، باباطاهر، جویبار، کبکانیان',NULL),
(54,'بلورسازی',305,'هلال احمر، برادران حسنی، نواب، چراغی، قزوین',NULL),
(55,'بهار',305,'بهار، شریعتی، طالقانی، بهار شیراز، میثاق، سمیه',NULL),
(56,'بهاران',305,'کوهسار، بهاران',NULL),
(57,'بهارستان',305,'بهارستان، ظهیرالاسلام، صفی علیشاه، سعدی، انقلاب، مصطفی خمینی',NULL),
(58,'بهجت‌آباد',305,'لارستان، میرزای شیرازی، مطهری، کریمخان، ولیعصر، حافظ، زرتشت',NULL),
(59,'بهداشت',305,'بهداشت، بافان، طالقانی، سعیدی',NULL),
(60,'بهمن یار',305,'بهمنیار، تندگویان، دانشگاه، وصال، لطیفی',NULL),
(61,'بیسیم',305,'هفده شهریور جنوبی، رضایی، قنبری، جهانگرد، انورزاده',NULL),
(62,'پاتریس لومومبا',305,NULL,NULL),
(63,'پاسداران',305,'پاسداران، شهید عراقی، ساقدوش، فرخی یزدی، صیاد شیرازی',NULL),
(64,'پامنار',305,'پامنار، ناصرخسرو، سعدی جنوبی، خیام، امیرکبیر',NULL),
(65,'پرستار',305,'پرستار، پیروزی، مقداد، افراسیابی، نبرد شمالی، سیزده آبان',NULL),
(66,'پرواز',305,'کوهسار، یادگار امام، ایثار، ایثارگران، پیام، بهرود',NULL),
(67,'پلیس',305,NULL,NULL),
(68,'پونک',305,'سردار جنگل، عدل، صادقیه، عدل شمالی، سردار جنگل، مخبری، حیدری مقدم، اشرفی اصفهانی، میرزا بابایی',NULL),
(69,'پیروزی',305,NULL,NULL),
(70,'تاکسیرانی',305,'ابوذر، نبرد شمالی، محلاتی',NULL),
(71,'تجریش',305,'تجریش، دربندی، قدس، شریعتی، شهرداری',NULL),
(72,'تسلیحات',305,'تسلیحات، مدنی، داوودی، واشقانی',NULL),
(73,'توانیر',305,NULL,NULL),
(74,'توحید',305,'توحید، پرچم غربی، بهبودی، ستارخان، رودکی شمالی، خوش شمالی، توحید',NULL),
(75,'تولید دارو',305,'تختی، معلم، مرادخانی، درجزینی، زرند',NULL),
(76,'تهرانپارس شرقی',305,'پروین، شبستری، شادلویی',NULL),
(77,'تهرانپارس غربی',305,'رشید، اردیبهشت، قزاقی، فرجام، باقری، رضوان، شیرود، فلکه سوم تهرانپارس',NULL),
(78,'تهران‌سر',305,NULL,NULL),
(79,'تهران‌نو',305,'دماوند، تیموری‌فر، مسیل جاجرود، ابوریحان، اطلاعات، چایچی',NULL),
(80,'تهران‌ویلا',305,'امام منتظر، ستارخان، منصوری کیا',NULL),
(81,'جابری',305,'شکوفه، درودیان، سیرجان',NULL),
(82,'جردن',305,'نلسون ماندلا، میرداماد، جهان کودک، گاندی، ولیعصر، رشید یاسمی، عطار، خدامی، اسفندیار',NULL),
(83,'جلفا',305,NULL,NULL),
(84,'جلیلی',305,'جلیلی، فلاح، غلامحسین بهبودی، سلامت',NULL),
(85,'جماران',305,NULL,NULL),
(86,'جمال‌زاده',305,'جمال‌زاده جنوبی، کلهر، جمهوری، دیلمان، یاسری، کارگر جنوبی، زرین قدم، گلشن، آذربایجان',NULL),
(87,'جمهوری',305,'گلشن، جمهوری، باستان، کلهر، اوستا، اسکندری، نواب، آذربایجان',NULL),
(88,'جنت‌آباد جنوبی',305,'جنت‌آباد جنوبی، مجاهد کبیر، جهاد اکبر، پیامبر غربی، چهارباغ، شاهین جنوبی، نمازی',NULL),
(89,'جنت‌آباد شمالی',305,'جنت‌آباد شمالی، مبعث، سیمون بولیوار، انصار المهدی، ایرانشهر',NULL),
(90,'جنت‌آباد مرکزی',305,'جنت‌آباد مرکزی، شاهین شمالی، بعثت، مخبری، اقاقیا، چمران',NULL),
(91,'جوادیه',305,'بیست‌متری جوادیه، دشت آزادگان، بهمن، یارجانی',NULL),
(92,'جوادیه تهرانپارس',305,'زهدی، اسفندانی، احسان، فرهنگسرا',NULL),
(93,'جوانمرد قصاب',305,NULL,NULL),
(94,'جهاد',305,'جهاد، سلماس، فتحی شقاقی، چهلستون، میدان جهاد',NULL),
(95,'جی',305,'بختیاری، برادران فلاح، جرجانی',NULL),
(96,'جیحون',305,'جیحون، دامپزشکی، کارون، کمیل، مالک اشتر، مرتضوی، قصرالدشت، طوس، امام خمینی، بهنود',NULL),
(97,'چهارصد دستگاه',305,'پیروزی، شکوفه، بروجردی، نیکنام، تاجری، دریاباری، دهم فروردین، عزیزی',NULL),
(98,'چیتگر',305,NULL,NULL),
(99,'چیذر',305,'اندرزگو، سلیمی جنوبی، قیطریه، چیذری، شیبانی، امام‌زاده علی‌اکبر',NULL),
(100,'حافظیه',305,'لوزی، سی‌متری نیروی هوایی',NULL),
(101,'حسن‌آباد',305,'حسن‌آباد، وحدت اسلامی، امام خمینی',NULL),
(102,'حسن‌آباد باقرفر',305,NULL,NULL),
(103,'حسین‌آباد',305,'افتخاریان، شعبانلو، وفامنش',NULL),
(104,'حشمتیه',305,'معلم، مرودشت، قدوسی، شریعتی، پلیس',NULL),
(105,'حصار بوعلی',305,'ثروتی، سعیدی، لواسانی شرقی، متقیان، عسگریان، باهنر، پاسداران شمالی، باهنر',NULL),
(106,'حصارک',305,'سیمون بولیوار، نسیم، دانشگاه',NULL),
(107,'حکمت',305,'اندرزگو، صبا، قیطریه، واعظی، موسیوند، رفعت، کریمی، سلیمی شمالی، شریعتی، سلیمانی غربی، سلیمانی شرقی، مژده، قدس، تجریش، قیطریه',NULL),
(108,'حکیمیه',305,'کوی دانشگاه، بهار، شهرک شهید بهشتی',NULL),
(109,'حمزه‌آباد',305,NULL,NULL),
(110,'خاقانی',305,NULL,NULL),
(111,'خاک سفید',305,'رهبر، احسان، زهدی',NULL),
(112,'خانی‌آباد',305,'وحدت اسلامی، مختاری، تختی، خیام، شوش، مولوی',NULL),
(113,'خانی‌آباد نو',305,NULL,NULL),
(114,'خاوران',305,'خاوران، خراسان، هفده شهریور، مخبر جنوبی، جهان‌پناه، آیت‌الله سعیدی',NULL),
(115,'خزانه',305,'بعثت، بخارایی، فداییان اسلام، ابریشم',NULL),
(116,'خلیج فارس',305,'خلیج فارس، سینا، فتح، آزادگان',NULL),
(117,'خواجه نصیر طوسی',305,'سپاه، طالقانی، شریعتی، حقوقی، نامجو، انقلاب، خواجه نصیرالدین طوسی',NULL),
(118,'خواجه نظام الملک',305,'نامجو، شیخ صفی، سپاه، خواجه نصیرالدین طوسی',NULL),
(119,'دارآباد',305,'پورابتهاج، افتخاری، ارتش',NULL),
(120,'دانشگاه تهران',305,NULL,NULL),
(121,'دانشگاه شریف',305,'تیموری، حبیب‌الله، لطفعلی‌خانی، اکبری، آزادی، دانشگاه شریف',NULL),
(122,'دانشگاه علم و صنعت',305,NULL,NULL),
(123,'دبستان',305,'سیدخندان، استاد حسن بنا جنوبی، حاجی پور',NULL),
(124,'درب دوم',305,'کلاهدوز، کیکاووس، کاوه، شریعتی، صدر، قلندری جنوبی',NULL),
(125,'دربند',305,'دربند، اسدالهی، فناخسرو، سعدآباد، قدس، تجریش، شهرداری، تجریش، طباطبایی‌پور، غلام جعفری، شکیبایی، ملکی',NULL),
(126,'دردشت',305,'دردشت، گلبرگ شرقی، باقری',NULL),
(127,'درکه',305,'درکه، شاه‌حسینی',NULL),
(128,'دروازه شمیران',305,'زرین نعل، خورشید، شهدا، صفا غربی، مجاهدین، انقلاب، هفده شهریور',NULL),
(129,'دروس',305,'پاسداران، یخچال، کلاهدوز، هدایت، شهرزاد، یارمحمدی، اختیاریه جنوبی، محسنیان',NULL),
(130,'دریا',305,'سعادت‌آباد جنوبی، دریا، مدیریت، پاکنژاد، فرهنگ، دادمان، صرافها، هاشمی رفسنجانی',NULL),
(131,'دریاچه شهدای خلیج فارس',305,'دریاچه، خرازی، شهرک دانشگاه شریف، مروارید شهر',NULL),
(132,'دریان‌نو',305,'ستارخان، زنجان شمالی، حبیب الله، همایون‌شهر جنوبی',NULL),
(133,'دزاشیب',305,'باهنر، لواسانی غربی، عمار، نجابت‌جو',NULL),
(134,'دکتر هوشیار',305,'دکتر هوشیار، استاد معین، دامپزشکی، طوس، ۲۱ متری جی، شهیدان، آزادی، هاشمی',NULL),
(135,'دلگشا',305,NULL,NULL),
(136,'دولاب',305,'سعیدی، خاوران، محلاتی',NULL),
(137,'دولت‌آباد',305,NULL,NULL),
(138,'دولتخواه',305,NULL,NULL),
(139,'دهقان',305,'دهقان، پیروزی، یکم نیرو هوایی',NULL),
(140,'دهکده المپیک',305,'دهکده المپیک، آبشار، ورزش، خرازی',NULL),
(141,'ده‌ونک',305,'شیخ بهایی شمالی، سئول',NULL),
(142,'دیلمان',305,NULL,NULL),
(143,'زاهد گیلانی',305,'زاهد گیلانی، پیروزی، کلینی، طبرسی، پیچک، پرواز',NULL),
(144,'زرکش',305,'داوودی، گلشن‌دوست، دماوند',NULL),
(145,'زرگنده',305,'شریعتی، عمرانی، دلیری، رودکی، صدر',NULL),
(146,'زعفرانیه',305,'اعجازی، مقدس اردبیلی، الف، فلاحی، ماکوئی‌پور، نیاززاده، فیروزکوه، ولیعصر',NULL),
(147,'زمزم',305,'شهید غلامرضایی، نواب، چراغی',NULL),
(148,'زنجان',305,NULL,NULL),
(149,'زهتابی',305,'شهید غلامرضایی، سعیدی، چراغی',NULL),
(150,'زیبادشت',305,'دهکده المپیک، چشمه، لاله، گلبانگ',NULL),
(151,'زینبیه',305,NULL,NULL),
(152,'سازمان آب',305,'شربیانی، نیلوفر، سرو، نیلوفر، نوروزی، فرساد، تعاون',NULL),
(153,'سازمان برنامه',305,NULL,NULL),
(154,'سبلان',305,NULL,NULL),
(155,'سپهر',305,NULL,NULL),
(156,'ستارخان',305,'ستارخان، حاجی‌پور، جهانی‌نسب، جلال آل آحمد، شیخ فضل‌الله، یادگار امام',NULL),
(157,'سرآسیاب دولاب',305,NULL,NULL),
(158,'سرآسیاب مهرآباد',305,NULL,NULL),
(159,'سرتخت',305,NULL,NULL),
(160,'سرخه حصار',305,NULL,NULL),
(161,'سرو آزاد',305,NULL,NULL),
(162,'سعادت‌آباد',305,'سعادت‌آباد، کاج، پاکنژاد، فرهنگ، بخشایش، سرو غربی، سرو شرقی، مروارید، فرهنگ، هاشمی رفسنجانی، یادگار امام',NULL),
(163,'سعیدآباد',305,'سعیدآباد',NULL),
(164,'سلامت',305,NULL,NULL),
(165,'سلسبیل',305,NULL,NULL),
(166,'سلیمانی',305,'سبحانی، حسام الدین، رنجبر، کاظمی، قزوین، نوری',NULL),
(167,'سنگلج',305,NULL,NULL),
(168,'سوهانک',305,'لاله، کوثر، ارتش، ابوذر، قائم، مینی سیتی',NULL),
(169,'سهروردی',305,'سهروردی جنوبی، ترکمنستان، مطهری، بهار شیراز، سلیمان خاطر، شریعتی، مفتح، یوسفیان',NULL),
(170,'سیدخندان',305,NULL,NULL),
(171,'سیروس',305,'سیروس، قیام، ری، پانزده خرداد، مولوی، مصطفی خمینی',NULL),
(172,'سیزده آبان',305,NULL,NULL),
(173,'شادآباد',305,'الزهرا، نگارستان، الغدیر، ابراهیم‌آباد، سعیدآباد',NULL),
(174,'شادمهر',305,NULL,NULL),
(175,'شارق شرقی',305,NULL,NULL),
(176,'شاندیز',305,NULL,NULL),
(177,'شاهد',305,NULL,NULL),
(178,'شاهین',305,'شاهین شمالی، بصارتی، چمران، مخبری',NULL),
(179,'شبیری',305,NULL,NULL),
(180,'شریف',305,NULL,NULL),
(181,'شریف‌آباد',305,NULL,NULL),
(182,'شکوفه',305,'شکوفه، پیروزی، شهدا، هفده شهریور، کیامنش',NULL),
(183,'شمس‌آباد',305,'ریحانی، ملت، بهشتی، کرد، استاد حسن بنا، گلها، رسالت',NULL),
(184,'شمشیری',305,'شمشیری، تفرش شرقی، زرند، قزوین',NULL),
(185,'شمیران‌نو',305,'الغدیر، هنگام',NULL),
(186,'شوش',305,'شوش، هفده شهریور جنوبی، ارج، مظاهری، رجب‌نیا، سجادیه، رضایی، فداییان اسلام',NULL),
(187,'شهادت',305,NULL,NULL),
(188,'شهرآرا',305,'شهرآرا، منصوری کیا، ستارخان، پاتریس لومومبا، آرش مهر',NULL),
(189,'شهران جنوبی',305,'شهران جنوبی، طوقانی، کوهسار، حکیم',NULL),
(190,'شهران شمالی',305,'شهران شمالی، کوهسار، خیابانی، نیرو، سوم شهران',NULL),
(191,'شهر زیبا',305,'شهرزیبا، لاله، مخابرات',NULL),
(192,'شهرک آپادانا',305,'آپادانا، آزادی، برادران رحمانی، ریاحی، میدان آزادی',NULL),
(193,'شهرک آزادی',305,'آزادی، لشگری، فهمیده، چوگان',NULL),
(194,'شهرک آسمان',305,'آسمان، فتح، گلها',NULL),
(195,'شهرک ابوذر',305,'ابوذر، آزادگان، کاظمی، خلازیل، احمدیه',NULL),
(196,'شهرک استقلال',305,'استقلال، لشگری، تهران-کرج، فتح، سپاه اسلام',NULL),
(197,'شهرک امام خمینی',305,'امام خمینی، الغدیر، هفدهم شهریور',NULL),
(198,'شهرک امید',305,'امید دژبان، استقلال، باقری',NULL),
(199,'شهرک امیرالمومنین',305,'امیرالمومنین',NULL),
(200,'شهرک انصار',305,'انصار، لشگری، فهمیده، آزادگان',NULL),
(201,'شهرک پاسداران',305,'پاسداران',NULL),
(202,'شهرک پرواز',305,'فردوس غرب، پروانه، ورزی، شقایق',NULL),
(203,'شهرک تختی',305,NULL,NULL),
(204,'شهرک دانشگاه تهران',305,NULL,NULL),
(205,'شهرک دانشگاهی',305,NULL,NULL),
(206,'شهرک دریا',305,'دریا',NULL),
(207,'شهرک راه‌آهن',305,NULL,NULL),
(208,'شهرک ژاندارمری',305,NULL,NULL),
(209,'شهرک سینمایی',305,NULL,NULL),
(210,'شهرک شریعتی',305,'شریعتی، مهران، چراغی، آزادگان',NULL),
(211,'شهرک شریفی',305,'شریفی، ورامینی، سعیدی، آزادگان',NULL),
(212,'شهرک شهید باقری',305,'شهید باقری، خرازی، دریاچه',NULL),
(213,'شهرک صدرا',305,'دهکده المپیک، غربی ورزشگاه آزادی، جهاد شمالی، جهاد جنوبی، ورزشگاه آزادی',NULL),
(214,'شهرک طالقانی',305,'طالقانی، خلیج فارس',NULL),
(215,'شهرک غرب',305,'صنعت، پاکنژاد، ایران‌زمین، فرحزادی، هرمزان، دادمان',NULL),
(216,'شهرک غزالی',305,'غزالی، لشگری، تهران-کرج',NULL),
(217,'شهرک فردوس',305,NULL,NULL),
(218,'شهرک فرهنگیان',305,'فرهنگیان، لشگری، فهمیده، شیشه مینا',NULL),
(219,'شهرک کوهسار',305,'اقبال‌پور، الوند، سیمون بولیوار، معین',NULL),
(220,'شهرک کیانشهر',305,NULL,NULL),
(221,'شهرک گلها',305,'مژدی، ارتش',NULL),
(222,'شهرک محلاتی',305,'ولایت، نخل، ارتش، شهدا، شهید محلاتی، قائم، قائم، بسیج، مینی سیتی',NULL),
(223,'شهرک مسلمین',305,NULL,NULL),
(224,'شهرک نفت (منطقه ۱)',305,NULL,NULL),
(225,'شهرک نفت (منطقه ۵)',305,NULL,NULL),
(226,'شهرک والفجر (منطقه ۶)',305,NULL,NULL),
(227,'شهرک ولیعصر',305,NULL,NULL),
(228,'شهید آوینی',305,NULL,NULL),
(229,'شهید اسدی',305,'زاهد گیلانی، دماوند، اسدی، ثارالله',NULL),
(230,'شهید بروجردی',305,NULL,NULL),
(231,'شهید دستغیب',305,NULL,NULL),
(232,'شهید رجایی',305,'سیدالشهدا، علیخانی، ایثارگران، زاهدی، آزادگان، سعیدی',NULL),
(233,'شیان',305,NULL,NULL),
(234,'شیخ هادی',305,'شیخ هادی، جمهوری، جامی، پاستور، اردیبهشت، ولیعصر، حافظ، کارگر جنوبی',NULL),
(235,'شیرازی',305,NULL,NULL),
(236,'شیوا',305,'تاجری، لرستان',NULL),
(237,'صاحب الزمان',305,'معلم، مسلمین، صاحب الزمان، زندیه، شهرک ولیعصر، شهدای دانش‌آموز',NULL),
(238,'صادقیه',305,'اول صادقیه، خسرو شمالی، گلاب، خبرنگار، جلال آل آحمد، ستارخان، اشرفی اصفهانی',NULL),
(239,'صالح‌آباد شرقی',305,NULL,NULL),
(240,'صد دستگاه',305,'پیروزی، دهم فروردین، نبرد شمالی، فرزانه، نجار محمودی',NULL),
(241,'صفا',305,'صفا، شهدا، پیروزی، خشکبارچی، هفده شهریور، ثارالله',NULL),
(242,'صفائیه (چشمه علی)',305,NULL,NULL),
(243,'طرشت',305,'سما، تیموری، صالحی، اکبری، آزادی',NULL),
(244,'طوس',305,NULL,NULL),
(245,'طیب',305,'طیب، خراسان، هفده شهریور، خاوران، بنی طبا، تفرشی',NULL),
(246,'ظفر',305,'ظفر، شریعتی، میرداماد، نفت، عمرانی، دلیری، فرید افشار، گوی آبادی',NULL),
(247,'ظهیرآباد',305,NULL,NULL),
(248,'عارف',305,NULL,NULL),
(249,'عباس‌آباد',305,'سهروردی شمالی، میرعماد، شریعتی، مفتح شمالی، بهشتی، مطهری',NULL),
(250,'عبدالله‌آباد',305,NULL,NULL),
(251,'عبدل‌آباد',305,'کاظمی، چراغی، بدر',NULL),
(252,'علی‌آباد',305,'ابریشم، دستواره، فلاحتی',NULL),
(253,'فاطمی',305,'دکتر فاطمی، گلها، رهی معیری، پروین اعتصامی، هشت‌بهشت، کارگر شمالی',NULL),
(254,'فتح',305,'فتح',NULL),
(255,'فدک',305,'گلبرگ غربی، گلشن‌دوست، رسالت، سمنگان، امام علی، هلال احمر',NULL),
(256,'فرحزاد',305,'امام‌زاده داود، فرحزادی، ایثارگران',NULL),
(257,'فردوسی',305,'فردوسی، سی تیر، انقلاب، جمهوری، لاله‌زار، حافظ، سعدی، نوفل لوشاتو، دروازه دولت',NULL),
(258,'فرمانیه',305,'لواسانی شرقی، دیباجی شمالی، پاشا ظهری، پاسداران شمالی، سنبل، لنگری، آذرمینا، نوریان، مریم، جهانبخش‌نژاد، نوبنیاد، صدر، نوبنیاد، اقدسیه',NULL),
(259,'فرودگاه مهرآباد',305,'لشگری، فتح، سعیدی',NULL),
(260,'فلاح',305,'اکبر سوری، فریدون احمدی، ابوذر، کمالی',NULL),
(261,'فیروزآبادی',305,NULL,NULL),
(262,'قاسم‌آباد',305,'دماوند، اشراقی، سی‌متری نیرو هوایی',NULL),
(263,'قبا',305,'قبا، ناطق نوری، شریعتی، پاسداران، شهرزاد',NULL),
(264,'قزل قلعه',305,'کارگر شمالی، جانبازان، جهان‌آرا، کردستان، جلال آل آحمد',NULL),
(265,'قصر فیروزه ۱',305,'قصر فیروزه، والفجر، کلاهدوز، بسیج',NULL),
(266,'قصر فیروزه ۲',305,'نیکوعمل، گل‌نرگس',NULL),
(267,'قلمستان',305,'قزوین، مدرس، کارگر جنوبی، ولیعصر',NULL),
(268,'قلهک',305,'شریعتی، یخچال، کلاهدوز، فکوریان، شهرزاد',NULL),
(269,'قنات‌کوثر',305,'استقلال، باقری، زین‌الدین',NULL),
(270,'قیام',305,'قیام، خراسان، هفده شهریور، ری، محلاتی',NULL),
(271,'قیام‌دشت',305,NULL,NULL),
(272,'قیطریه',305,'قیطریه، اندرزگو، صبا، کاوه، پل رومی، شریعتی، سبحان، سهیل، بهار شمالی، صدر، قلندری شمالی، صدر، قیطریه',NULL),
(273,'امام حسین(ع)',305,NULL,NULL),
(274,'بازار',305,'خیام، مولوی، محمدیه، مصطفی خمینی',NULL),
(275,'کاروان',305,NULL,NULL),
(276,'کاشانک',305,'پورابتهاج، صبوری، سپند، امیربهادر، نصیرآبادی',NULL),
(277,'کاظم‌آباد',305,NULL,NULL),
(278,'کامرانیه',305,'بازدار، لواسانی غربی، ثروتی، شیبانی، باهنر',NULL),
(279,'کرمان',305,'گلبرگ غربی، کرمان، رسالت، گلشن‌دوست، صفایی، اردستانی',NULL),
(280,'کریم‌آباد',305,NULL,NULL),
(281,'سنایی',305,NULL,NULL),
(282,'کن',305,'کوهسار، دره زرنو، عاصمی، حکیم',NULL),
(283,'کوثر',305,'حدادعادل، خراسان، هفده شهریور، لرزاده، ری، شوش',NULL),
(284,'کوهک',305,'علیمرادی، تهران-کرج',NULL),
(285,'کوی بیمه',305,'بیمه یکم، لشگری، نفیسی، بیمه',NULL),
(286,'کوی فراز',305,'فراز، ذبیحی، پیام، یادگار امام، بوعلی، مخابرات',NULL),
(287,'کوی فردوس',305,NULL,NULL),
(288,'کوی مهران',305,NULL,NULL),
(289,'کوی نوبنیاد',305,NULL,NULL),
(290,'کوی هفدهم شهریور',305,NULL,NULL),
(291,'گاندی',305,'گاندی جنوبی، نلسون ماندلا، جهان کودک، خالد اسلامبولی، ولیعصر، شهیدی',NULL),
(292,'گرگان',305,'نامجو، سلمان فارسی، مدنی، خواجه نصیرالدین طوسی، یزدی',NULL),
(293,'گلاب دره',305,'بوکان، کوهسار، صادقی قمی',NULL),
(294,'گلچین',305,'قدرتی، فتحی، ابوذر',NULL),
(295,'گمرک',305,'رازی، هلال احمر، مختاری، وحدت اسلامی، قزوین، کارگر جنوبی، نواب',NULL),
(296,'گیشا (کوی نصر)',305,NULL,NULL),
(297,'لشکر',305,NULL,NULL),
(298,'لویزان',305,'استقلال، سراج، شیان',NULL),
(299,'مبارک‌آباد بهشتی',305,NULL,NULL),
(300,'مجیدآباد',305,'فرهنگیان، پارس، کاج، استقلال، توحید، باقری، زین‌الدین',NULL),
(301,'مجیدیه',305,'گلبرگ غربی، استاد حسن بنا جنوبی، اثنی‌عشری',NULL),
(302,'محمودیه',305,'محمودیه، الف، مقدس اردبیلی، یمن، ولیعصر',NULL),
(303,'مخصوص',305,'مخصوص، محبوب مجاز، خرمشهر، غفاری، کمالی، کارگر جنوبی، قزوین',NULL),
(304,'مدائن',305,'مدائن، گلبرگ شرقی، رودباری، آیت، رسالت',NULL),
(305,'مرادآباد',305,'الوند، سیمون بولیوار',NULL),
(306,'مرزداران',305,'مرزداران غربی، ابراهیمی، لاله، ناهید، اشرفی اصفهانی، یادگار امام، حکیم',NULL),
(307,'مسعودیه',305,'والفجر، کلهر، امام رضا، ابومسلم خراسانی، خاتم الانبیا',NULL),
(308,'مسگرآباد',305,'کلهر',NULL),
(309,'مشیریه',305,'سازمان آب، بوعلی، آزادگان، امام رضا',NULL),
(310,'مقدم',305,'رشیدی جهان، حقیقی، فلاحی، ابوذر',NULL),
(311,'ملک‌آباد',305,NULL,NULL),
(312,'منصوریه (پل سیمان)',305,NULL,NULL),
(313,'منیریه',305,'منیریه، ابوسعید، وحدت اسلامی، امام خمینی، صنیعی پور، کارگر جنوبی، ولیعصر، اسدی منش',NULL),
(314,'مولوی',305,'مولوی، خیام، محمدیه، ری، هرندی، شوش، صاحب‌جمع',NULL),
(315,'مهرآباد جنوبی',305,'شمشیری، صفری، دانشگاه هوایی شمال، فتح',NULL),
(316,'میدان انقلاب',305,NULL,NULL),
(317,'میدان حر',305,NULL,NULL),
(318,'میدان ولیعصر',305,'ولیعصر، طالقانی، فلسطین، کریمخان، انقلاب، کشاورز، بزرگمهر، حافظ',NULL),
(319,'میرداماد',305,'میرداماد، حصاری، مادر، شمس تبریزی جنوبی، حقانی',NULL),
(320,'مینا',305,NULL,NULL),
(321,'مینابی',305,'ناصری، ذوالفقاری، خاوران، رضایی، انورزاده',NULL),
(322,'نارمک',305,'فرجام، حیدرخانی، نیروی دریایی، رسالت، عبادی',NULL),
(323,'نارمک جنوبی',305,'دماوند، ثانی، آیت جنوبی',NULL),
(324,'نازی‌آباد',305,'تولایی، رجایی، بهمن، نیکنام، سمندر شمالی',NULL),
(325,'نبی اکرم(ص)',305,NULL,NULL),
(326,'نجات اللهی',305,'نجات اللهی، کریمخان، سمیه، طالقانی، انقلاب، سپهبد قرنی، حافظ، رامسر',NULL),
(327,'نصرت',305,'نصرت شرقی، جمال‌زاده شمالی، کشاورز، قریب، فرصت شیرازی، کارگر شمالی، باقرخان، میدان انقلاب اسلامی',NULL),
(328,'نظام‌آباد',305,'مدنی، محمودی، دماوند',NULL),
(329,'نعمت‌آباد',305,'سعیدی، کاظمی',NULL),
(330,'نواب',305,NULL,NULL),
(331,'نیاوران',305,'باهنر، منظریه، شفیعی، زینعلی',NULL),
(332,'نیرو هوایی',305,NULL,NULL),
(333,'نیلوفر',305,'سهروردی شمالی، پالیزی، صابونچی، خرمشهر، هویزه، پاکستان',NULL),
(334,'وحیدیه',305,'داوودی، سبلان جنوبی، ارباب مهدی، دماوند، مدنی',NULL),
(335,'وردآورد',305,'وردآورد، داروپخش، لشگری، تهران-کرج',NULL),
(336,'وصفنارد',305,'بهاران، سلامت، فرد محمدی، برادران مقدم',NULL),
(337,'ولنجک',305,'ولنجک، ساسان، دانشجو، مقدس اردبیلی، عدالت، یمن، ثارالله',NULL),
(338,'ونک',305,'ونک، ولیعصر، ملاصدرا، شیراز شمالی، شیخ بهایی شمالی، برزیل',NULL),
(339,'هاشم‌آباد',305,'هاشم‌آباد، خاوران، عباس کاشی، رضایی، بعثت',NULL),
(340,'هاشمی',305,'هاشمی، مالک اشتر، کمیل، امام خمینی، جیحون، یادگار امام',NULL),
(341,'هروی',305,'هروی، ساقدوش، عقیلی، پناهی‌نیا، وفامنش، گلها، ضابطی',NULL),
(342,'هزارسنگ',305,'کوهسار',NULL),
(343,'هفت چنار',305,'کمیل، حسام الدین، رنجبر، نوری، جیحون، نواب، قزوین',NULL),
(344,'هفت حوض',305,'نبوت، سمنگان، گلبرگ غربی، رسالت، آیت',NULL),
(345,'هوانیروز',305,'هوانیروز، صدف، آزادگان',NULL),
(346,'یاخچی‌آباد',305,NULL,NULL),
(347,'یافت‌آباد',305,'سجاد، یافت‌آباد، برادران بهرامی، سعیدی، بهاران',NULL),
(348,'یوسف‌آباد',305,'اسدآبادی، ابن‌سینا، جهان‌آرا، اکبری، ولیعصر، کردستان',NULL),
(349,'آب جوار',672,NULL,NULL),
(350,'آبیاری',672,'سیاحتگر، سرباز، ایثارگران، اصلاح نژاد، اعتمادی، بلوار امیرکبیر',NULL),
(351,'آرامستان دارالرحمه',672,NULL,NULL),
(352,'ابونصر',672,NULL,NULL),
(353,'ابیوردی',672,'چمران، چوگیا، دانشجو',NULL),
(354,'احمدآباد',672,'فرهنگیان',NULL),
(355,'احمدی',672,NULL,NULL),
(356,'ارم',672,'نارون، خاکشناسی، دانشگاه، نشاط، چنچنه، فردوسی، دانشجو، سروناز',NULL),
(357,'اسحاق بیگ',672,NULL,NULL),
(358,'اصلاح‌نژاد',672,'سیاحتگر، لاله، قدمگاه، آبیاری، ایثارگران، شمس تبریزی، اعتمادی',NULL),
(359,'اطلسی',672,NULL,NULL),
(360,'امام حسین',672,'کامفیروزی دوم، اسماعیلی، شفیعی، کامفیروزی، صداقت',NULL),
(361,'بازار',672,'بیست و دو بهمن هفتم، زیرگذر کریمخان زند، تقاطع تختی و راهنمایی، کشاورز، شهدا',NULL),
(362,'باغ تخت',672,'سمیه، ابریشمی',NULL),
(363,'بالا کفت',672,'آستانه',NULL),
(364,'بریجستون',672,'بلوار فرصت شیرازی، بلوار مدرس، مینو، مطهر',NULL),
(365,'بعثت',672,'سرباز، شبان، خلدبرین، بلوار استقلال',NULL),
(366,'بنکداران',672,NULL,NULL),
(367,'پارک آزادی',672,'ابریشمی، سمیه، فردوسی، اطلسی، خاکشناسی، زند، نشاط، جهاد سازندگی',NULL),
(368,'پانصد دستگاه (بلوار رحمت)',672,NULL,NULL),
(369,'پای کتا',672,NULL,NULL),
(370,'پردیس ارم',672,NULL,NULL),
(371,'پودنک',672,'فاضل، بلوار مدرس، مطهر، شریف آباد، بلوار فرصت شیرازی، بلوار سرداران، روزی طلب',NULL),
(372,'تاچارا',672,'بلوار بهشت، گلدشت محمدی، چمران، شهامت، شهرک باهنر، معالی آباد',NULL),
(373,'تپه تلویزیون',672,'ابریشمی',NULL),
(374,'تحولی',672,NULL,NULL),
(375,'ترکان',672,NULL,NULL),
(376,'ترمینال باربری',672,'صنعتگر، اخلاق، بلوار پاسارگاد، میدان پارسه',NULL),
(377,'تل حسین‌آباد',672,NULL,NULL),
(378,'تلخ داش',672,'نه/دو تلخ دشت، قدوسی شرقی دوم، قدوسی شرقی هشتم، قدوسی شرقی ششم، تلخداش',NULL),
(379,'تندگویان',672,'معرفت، غلامی، فکوری، سپاه جنوبی، عدالت جنوبی',NULL),
(380,'جانبازان',672,'شهید فرزدقی جنوبی، میثم شمالی، خادم صادق، فراشبندی، امیرکبیر',NULL),
(381,'جمهوری',672,NULL,NULL),
(382,'جوادیه',672,'لاله',NULL),
(383,'چغا',672,NULL,NULL),
(384,'چنچنه',672,'خاکشناسی، نارون، ابریشمی، ارم',NULL),
(385,'چو گیاه',672,NULL,NULL),
(386,'حافظیه',672,'بلوار گلستان، اطلسی',NULL),
(387,'حسین‌آباد',672,NULL,NULL),
(388,'خلدبرین',672,'بهشتی، مشیر غربی',NULL),
(389,'خلیلی',672,'قصردشت، عفیف آباد',NULL),
(390,'دانشگاه شهید باهنر',672,NULL,NULL),
(391,'دباغ خانه',672,'قیام، مفتح نوزده ممیز یک، شاهداعی الله، حسین فهمیده، دوازده فروردین',NULL),
(392,'درکی',672,'سیاحتگر، آفتاب',NULL),
(393,'دروازه اصفهان',672,'تختی نوزدهم، تختی هفدهم، تحریر، راهنمایی، فردوسی',NULL),
(394,'دروازه کازرون',672,NULL,NULL),
(395,'دست خضر',672,NULL,NULL),
(396,'دشت چنار',672,'برهان، شهید زارعی، مستوفی، آب جوار، سرداران',NULL),
(397,'دوکوهک',672,'شهدای دوکوهک، کوی دانشگاه، صدرا',NULL),
(398,'ده پیاله',672,'ابوذر غفاری پنجم، مشایخ، کوچ، قشقایی، ماذون قشقایی',NULL),
(399,'دینکان',672,'پل معالی آباد، دینکان پانزدهم، شهامت، تاچارا، بهشت',NULL),
(400,'رحمت‌آباد',672,'قصردشت، قصرالدشت',NULL),
(401,'رضوان',672,NULL,NULL),
(402,'رکن‌آباد',672,NULL,NULL),
(403,'ریشمک',672,'کلاهدوز، صنعتگر، سرباز، رسالت، صاحب الامر، بلوار امیرکبیر، آبیاری، آفتاب',NULL),
(404,'زرگری',672,'ستارخان',NULL),
(405,'زرهی',672,'شبان، سرباز',NULL),
(406,'زند',672,'فردوسی، رودکی، نشاط',NULL),
(407,'زیباشهر',672,NULL,NULL),
(408,'سامان',672,NULL,NULL),
(409,'سایت اداری',672,'تابان، شهدای اصناف، مدرس پنجاه و هفتم، کاوه، پل پیرنیا',NULL),
(410,'ستارخان',672,'ستارخان نهم، ستارخان هفدهم، هفده/دو ستارخان، انصار، نمازی',NULL),
(411,'سجاد (بنی هاشم)',672,NULL,NULL),
(412,'سر باغ',672,NULL,NULL),
(413,'سعدیه',672,NULL,NULL),
(414,'سهل‌آباد',672,NULL,NULL),
(415,'سیلو',672,'اطلسی',NULL),
(416,'سینما سعدی',672,'وصال، صورتگر، مشیر فاطمی، پوستچی، زند، اصلاح نژاد',NULL),
(417,'شاه قلی بیگی',672,'زاگرس، سراج، بلوار صلح، امام خمینی، میدان پارسه',NULL),
(418,'شریف‌آباد',672,'شریف اباد، فاضل، بلوار اتحاد، بلوار فرصت شیرازی',NULL),
(419,'شهرک آرین',672,'سهرابی، خرد سوم، شهید سهرابی، سفیر امید',NULL),
(420,'شهرک امام حسین',672,'شهرک سعدی',NULL),
(421,'شهرک امام رضا (فرگاز)',672,NULL,NULL),
(422,'شهرک امیر کبیر',672,'بلوار امیرکبیر، مهدیه',NULL),
(423,'شهرک ایثار',672,'فلاحی، کلاهدوز، مبعث، بلوار پاسداران',NULL),
(424,'شهرک باهنر',672,NULL,NULL),
(425,'شهرک برق',672,'پرتو',NULL),
(426,'شهرک بزین',672,'کاظمی، سجادی، فاطمی، غدیر جنوبی، فرصتیان',NULL),
(427,'شهرک بوتان',672,NULL,NULL),
(428,'شهرک پردیس',672,'جوادیه',NULL),
(429,'شهرک پرواز',672,'آزادگان، بلوار سرداران، کلانتری، فیجانی',NULL),
(430,'شهرک جماران',672,'آزاده، احرار، جماران دوم، جماران یکم',NULL),
(431,'شهرک حجت‌آباد',672,NULL,NULL),
(432,'شهرک دارائی',672,NULL,NULL),
(433,'شهرک سجادیه',672,NULL,NULL),
(434,'شهرک سراج',672,'سفیر جنوبی، بلوار صلح، امام خمینی، بلوار پاسارگاد، بلوار زاگرس، پائیز، میدان مهارت',NULL),
(435,'شهرک سعدی',672,'نارنجستان هشتاد و دوم، نارنجستان هشتاد و چهارم',NULL),
(436,'شهرک شهید بهشتی',672,NULL,NULL),
(437,'شهرک شهید مطهری',672,NULL,NULL),
(438,'شهرک عرفان',672,'کمربندی شیراز',NULL),
(439,'شهرک فجر',672,'دوکوهک',NULL),
(440,'شهرک قصر قمشه',672,NULL,NULL),
(441,'شهرک کوشکک',672,'بلوار اتحاد',NULL),
(442,'شهرک گلستان',672,'رایحه، علامه امینی',NULL),
(443,'شهرک گلستان شمالی',672,'کوثر',NULL),
(444,'شهرک گلها',672,'بلوط، نارون، زیتون، صنعت، احمد ابن موسی',NULL),
(445,'شهرک مخابرات',672,'سروش شرقی دوم، امیر کبیر سی و پنج/پنج، امیرکبیر سی و پنجم، سروش شرقی ششم، سروش شرقی',NULL),
(446,'شهرک مدرس',672,'مشکل گشا یکم، مشکل گشا پنجم، مشکل گشا دهم، مشکل گشا ششم، خرمشهر',NULL),
(447,'شهرک مهدی‌آباد',672,NULL,NULL),
(448,'شهرک مهرگان',672,'پنجاه و دو/بیست و دو',NULL),
(449,'شهرک نواب صفوی',672,NULL,NULL),
(450,'شهرک نیروی انتظامی',672,'جانبازان',NULL),
(451,'شهرک والفجر',672,'سپیده، هویزه',NULL),
(452,'شهرک ولیعصر',672,'فدک، فضل آباد، بلوار هرمزگان',NULL),
(453,'شهید بهنام امیری',672,NULL,NULL),
(454,'شیخ علی چوپان',672,'حسن پور، عابدینی، کارگران، رحمت، کوزه گری',NULL),
(455,'شیشه‌گری',672,'بلوار رازی',NULL),
(456,'صاحب الزمان',672,'فتح، فتح الفتوح، سعادت، نصر، بیست متری صاحب الزمان',NULL),
(457,'صاحب دیوان',672,NULL,NULL),
(458,'عادل‌آباد (بلوار عدالت)',672,NULL,NULL),
(459,'عفیف‌آباد',672,'ولیعصر، ستارخان، قصردشت، خلدبرین، خلیلی',NULL),
(460,'علی‌آباد',672,NULL,NULL),
(461,'فرزانگان',672,NULL,NULL),
(462,'فرهنگ شهر',672,'تاکستان، میدان معلم، اندیشه، پزشکان، معالی آباد، سجادیه دوم، ایمان جنوبی',NULL),
(463,'فرهنگیان',672,'بلوار صلح، نبی اکرم، بیست متری امام خمینی، سفیر جنوبی',NULL),
(464,'فضل‌آباد',672,'فدک',NULL),
(465,'فضیلت',672,NULL,NULL),
(466,'قدوسی شرقی',672,'کلاهدوز، فلاحی، صدا و سیما، زرهی، مبعث، جهان آرا، بلوار پاسداران، ستارخان',NULL),
(467,'قدوسی غربی',672,'قدوسی غربی دوازدهم، سبحانی، محلاتی جنوبی، پاسداران، وکلا',NULL),
(468,'قصرالدشت',672,'قصردشت، چمران، نیایش، ابیوردی، زرگری، قم آباد، متین، دانش آموز',NULL),
(469,'قلعه شاهزاده بیگم',672,'شهرک ولیعصر',NULL),
(470,'قلعه قبله',672,NULL,NULL),
(471,'قلعه نو',672,'بلوار اتحاد',NULL),
(472,'کاراندیش',672,'بلوار گلستان، سلمان فارسی، سفر، معزی',NULL),
(473,'کفترک',672,'گشنکان، قبادی، اقبال آباد، علی آباد، گردخون',NULL),
(474,'کوزه‌گری',672,NULL,NULL),
(475,'کوی آزادی',672,NULL,NULL),
(476,'کوی زهرا',672,'فدک، بلوار رازی، بلوار مدرس، شهرک ولیعصر، بلوار هرمزگان، فضل آباد، بلوار ایثار',NULL),
(477,'کوی فرهنگیان',672,NULL,NULL),
(478,'کوی قضات',672,'حقیقت، مطهری شمالی بیست و هشتم، مطهری بیست و هشت/هشت شمالی، قدوسی غربی یازدهم، قدوسی غربی یکم',NULL),
(479,'کوی ولیعصر',672,NULL,NULL),
(480,'کوی یاس',672,NULL,NULL),
(481,'کیان شهر',672,NULL,NULL),
(482,'گلدشت',672,NULL,NULL),
(483,'گلدشت حافظ',672,NULL,NULL),
(484,'گلدشت محمدی',672,NULL,NULL),
(485,'گلدشت معالی‌آباد',672,'معالی آباد، دوستان، فرهنگ شهر، چمران، تاچارا، شهرک باهنر، خیابان دنا',NULL),
(486,'گلشن',672,'مطهری، کمیل، میدان معلم',NULL),
(487,'گلکوب',672,'احمدی نوه، زائری، کارگر، احمدی شمالی، ارتش',NULL),
(488,'گود عربان',672,'پیروزی ششم، پیروزی، پل ولیعصر، دهنادی، طالقانی',NULL),
(489,'گویم',672,'زیتون یکم، صدرا، زیتون پنجم، زیتون یازدهم، ولایت',NULL),
(490,'لاله',672,'فلکه فرودگاه',NULL),
(491,'لب آب',672,'حسینی، سیبویه',NULL),
(492,'لشکری',672,'بنی هاشمی چهل و دوم، قائم دوازدهم، شهید فعال، شهید کشوری، بنی هاشمی',NULL),
(493,'ماه فیروزان',672,NULL,NULL),
(494,'محراب',672,'عابد، مؤذن، احمدبن موسی ششم، کار، ابوذر غفاری',NULL),
(495,'محله انجیر (کلبه)',672,NULL,NULL),
(496,'محله سر دزک',672,NULL,NULL),
(497,'محله سنگ سیاه',672,NULL,NULL),
(498,'محله طلاب (نیستان)',672,NULL,NULL),
(499,'محمدیه',672,'عصر ایران یکم، عصر ایران، توانیر',NULL),
(500,'محمودیه',672,'چمران، نیایش',NULL),
(501,'مسلم',672,'بنی هاشمی سیزدهم، معراج، عاشورا، سجاد، مسلم ابن عقیل',NULL),
(502,'مشیر غربی',672,NULL,NULL),
(503,'معالی‌آباد',672,NULL,NULL),
(504,'مقر',672,NULL,NULL),
(505,'ملاصدرا',672,'خلیلی، قصردشت، برق، رحمت آباد، نشاط، دانشجو',NULL),
(506,'منصورآباد',672,'چمران چهل و هشتم',NULL),
(507,'منطقه هوایی دوران',672,NULL,NULL),
(508,'مهدی‌آباد',672,'قصردشت',NULL),
(509,'مهدیه',672,NULL,NULL),
(510,'میانرود',672,'سامان، طلائیه، شهرک مدرس، فرزانگان، بلوار نارنج',NULL),
(511,'میدان شاه',672,NULL,NULL),
(512,'نارنجستان',672,'نیستان',NULL),
(513,'نشاط',672,'پل باغ صفا، فردوسی',NULL),
(514,'نصرآباد',672,NULL,NULL),
(515,'نیایش',672,'محمودیه',NULL),
(516,'وحدت (بلوار مدرس)',672,NULL,NULL),
(517,'وزیرآباد',672,'شهید فهمیده، کوثر، محمدی، خلیج فارس، سلامی شمالی',NULL),
(518,'وصال',672,'خیابان منوچهری',NULL),
(519,'ویلاشهر کیمیا',672,NULL,NULL),
(520,'هفت تنان',672,'بلوار گلستان، استاد شهریار، قانعی',NULL),
(521,'هویزه',672,NULL,NULL),
(522,'آزادگان',927,NULL,NULL),
(523,'استادسرا',927,'معلم',NULL),
(524,'استقامت',927,NULL,NULL),
(525,'اسماعیل آباد',927,'غدیر',NULL),
(526,'امام حسین',927,NULL,NULL),
(527,'امین‌الضرب',927,NULL,NULL),
(528,'انصاری',927,'ایران',NULL),
(529,'بازار',927,'مطهری',NULL),
(530,'باقرآباد',927,NULL,NULL),
(531,'بلوار گیلان',927,'تربیت',NULL),
(532,'بوسار',927,'مشخ',NULL),
(533,'پارک شهر',927,'سیادتی',NULL),
(534,'پل تالشان',927,'شهدای پل طالشان',NULL),
(535,'پل عراق',927,NULL,NULL),
(536,'پورسینا',927,'پرستار',NULL),
(537,'پیرسرا',927,'امین اصغری، سبزه میدان',NULL),
(538,'پیرکلاچای',927,'امام حسین، کوثر',NULL),
(539,'تختی',927,NULL,NULL),
(540,'توشیبا',927,'محسن لک، هجده متری کریم‌پور',NULL),
(541,'چله‌خانه',927,NULL,NULL),
(542,'چمارسرا',927,'سرچشمه، سردار جنگل، سام',NULL),
(543,'چهارراه گلسار',927,NULL,NULL),
(544,'حاجی آباد',927,'ابریشم، شهید پاینده',NULL),
(545,'حافظ آباد',927,'بابایی',NULL),
(546,'حسین آباد',927,'یوسف زاده، پورنقاشیان',NULL),
(547,'حمیدیان',927,'الغدیر',NULL),
(548,'دیانتی',927,'کودک',NULL),
(549,'رازی',927,NULL,NULL),
(550,'رسالت',927,NULL,NULL),
(551,'رشتیان',927,'جهاد، شهید رجایی',NULL),
(552,'رودباری',927,'دفاع مقدس، تقاطع ضیابری و دوم، جوادزاده',NULL),
(553,'ساغری سازان',927,'مستشاری، ساغریسازان',NULL),
(554,'سام',927,NULL,NULL),
(555,'سعدی',927,NULL,NULL),
(556,'سلیمانداراب',927,'آسایش سیزدهم، آسایش نوزدهم، آسایش هفتم',NULL),
(557,'سیا اسطلخ',927,'شهدای گمنام',NULL),
(558,'شالکو',927,'شهید نوری هریس، باب الحوائج',NULL),
(559,'شهدا',927,NULL,NULL),
(560,'شهریاران',927,NULL,NULL),
(561,'علی آباد',927,'سرگل، شمسی پور',NULL),
(562,'عینک',927,'باقرالعلوم دوم',NULL),
(563,'فلسطین',927,'شهید مدرس',NULL),
(564,'قاسمیه',927,'قاسمیه دوم',NULL),
(565,'قلی پور',927,NULL,NULL),
(566,'کوی حسینی',927,'قلیپور، فخب، شهیدان یوسفی',NULL),
(567,'گاز',927,NULL,NULL),
(568,'گلباغ نماز',927,'مهارت، مکتب نرجس، بخت‌پسند، استاد معین',NULL),
(569,'گلسار',927,'صابرین، شهید انصاری، توحید، سمیه، نبوت، اصفهان، اردشیری',NULL),
(570,'مطهری',927,NULL,NULL),
(571,'لاکانی',927,'نقره‌دشت، عطا آفرین',NULL),
(572,'معلم',927,'مادر، امام هادی، پدر',NULL),
(573,'معلولین',927,'جانباز، نوآوران، استقامت دوم',NULL),
(574,'مفتح',927,NULL,NULL),
(575,'منظریه',927,'فرهنگ، نامجو، بیمارستان حشمت، امام خمینی، آزادی، شهید بهشتی',NULL),
(576,'نظری',927,'لاکان',NULL),
(577,'نواب',927,NULL,NULL),
(578,'نیروی دریایی',927,NULL,NULL),
(579,'نیکرام',927,NULL,NULL),
(580,'یخسازی',927,'شهدای گمنام',NULL),
(581,'آذر',741,NULL,NULL),
(582,'آزادگان',741,'شهید حاجی زاده',NULL),
(583,'امام',741,NULL,NULL),
(584,'امامزاده ابراهیم',741,NULL,NULL),
(585,'انسجام',741,'انسجام پانزدهم، نماز، قیام، قائم، فردوسی',NULL),
(586,'انصار‌الحسین',741,NULL,NULL),
(587,'انقلاب (چهارمردان)',741,NULL,NULL),
(588,'باجک (۱۹ دی)',741,NULL,NULL),
(589,'بلوار ۱۵ خرداد',741,NULL,NULL),
(590,'بلوار امین',741,NULL,NULL),
(591,'بلوار کاشانی',741,NULL,NULL),
(592,'بنیاد',741,'حقانی، لقمان حکیم، ایثار، شهید کریمی، جوان',NULL),
(593,'پردیسان',741,'شهیدان اقلیمی، شهروند، بهشت، بصیرت، البرز',NULL),
(594,'پلیس',741,NULL,NULL),
(595,'پیام نور',741,NULL,NULL),
(596,'توحید',741,NULL,NULL),
(597,'جمهوری',741,NULL,NULL),
(598,'حرم',741,NULL,NULL),
(599,'دانیال',741,NULL,NULL),
(600,'دورشهر',741,'دورشهر بیست و هشتم، دورشهر بیست و پنجم، فاطمی، جانبازان، رسالت',NULL),
(601,'زنبیل‌آباد (شهید صدوقی)',741,NULL,NULL),
(602,'سالاریه',741,'لاله، پیچک، نسترن، اقاقیا، میثم',NULL),
(603,'سمیه',741,NULL,NULL),
(604,'شهرک قدس',741,'مولوی، آوینی جنوبی، هدایت، چمران جنوبی، ولیعصر شرقی',NULL),
(605,'شهید بهشتی',741,NULL,NULL),
(606,'صفائیه',741,'بیگدلی، شهدا بیست و چهارم، شهدا',NULL),
(607,'صفاشهر',741,'چهارده‌معصوم',NULL),
(608,'عطاران',741,NULL,NULL),
(609,'عمار یاسر',741,'عمار یاسر هفتاد و پنجم، بیگدلی بیستم، عمار یاسر چهل و پنجم، عمار یاسر سی و یکم، تعاون',NULL),
(610,'کلهری',741,'شهیدان حیدریان، کلهری بیست وششم، کلهری دوازدهم، دل آذر دهم، شهید کلهری',NULL),
(611,'کیوانفر',741,NULL,NULL),
(612,'گلزار',741,'باغ کرباسی، شهید ابراهیمی',NULL),
(613,'مدرس',741,NULL,NULL),
(614,'هفت تیر',741,'شهدای هفت تیر، هفت تیر شصت و یکم، میلاد، نواب صفوی، شهرداری',NULL),
(615,'هنرستان',741,'بسیج بیست و هفت، میرزا کوچک خان، شیخ‌عباس قمی، معلم شرقی، بسیج',NULL),
(616,'یزدان‌شهر',741,NULL,NULL),
(617,'۱۰ دی',451,NULL,NULL),
(618,'۱۷ شهریور',451,NULL,NULL),
(619,'آبکوه',451,'عطار، کلاهدوز، سناباد، فلسطین، راهنمایی',NULL),
(620,'آزادشهر',451,'مدرس، فرهنگ، بیهقی، آزادی، میرزا کوچک خان، سید رضی، وکیل آباد',NULL),
(621,'آیت الله خامنه‌ای',451,NULL,NULL),
(622,'آیت الله عبادی',451,NULL,NULL),
(623,'ابوذر',451,'میثم، طبرسی',NULL),
(624,'ابوطالب',451,NULL,NULL),
(625,'احمدآباد',451,'ناصر خسرو، بخارایی، پاستور، ابوذر، حکیم نظامی، بهشتی، راهنمایی، فلسطین',NULL),
(626,'ارشاد',451,'هجرت، بیستون، پیام، وحدت، توفیق، مالک اشتر',NULL),
(627,'اروند',451,'حر چهل و دو + بخشی پنج',NULL),
(628,'اقبال',451,'برسلانی، بنفشه، وکیل آباد، لادن ۷، فارغ التحصیلان',NULL),
(629,'الهیه',451,'امیریه، رحمانیه، مجیدیه ۲۷، محمدیه ۱۰، اقدسیه ۲۱، نقویه ۱۴، سجادیه ۱۶، میثاق ۱۲',NULL),
(630,'امام خمینی',451,'همت',NULL),
(631,'امام رضا',451,NULL,NULL),
(632,'امیرآباد',451,'طوس نود و نهم، توس نود و نه، توس نود و پنج',NULL),
(633,'امیریه',451,'عصمتیه، الهیه، منجم',NULL),
(634,'انصار',451,'شهرک شهید رجایی',NULL),
(635,'انقلاب',451,'سحر، سیدی',NULL),
(636,'ایثار',451,'علیمردانی، وحید',NULL),
(637,'ایثارگران',451,'شفا، ابوطالب، میدان امام حسین، هدایت ۲۱',NULL),
(638,'ایمان',451,'امام خمینی',NULL),
(639,'ایوان',451,'ساعی سی و یک',NULL),
(640,'باغ ملک‌آباد',451,NULL,NULL),
(641,'باهنر',451,NULL,NULL),
(642,'بلال',451,'رسالت',NULL),
(643,'بلوار توس',451,NULL,NULL),
(644,'بلوار سجاد',451,NULL,NULL),
(645,'بهاران',451,'جانباز',NULL),
(646,'بهارستان',451,'کاوه، فکوری هفتاد و نهم، پیروزی دو/دو، منتظری، فکوری هشتاد و پنج',NULL),
(647,'بهشتی',451,NULL,NULL),
(648,'بهمن',451,'خواجه ربیع، میدان امام حسین',NULL),
(649,'پردیس',451,NULL,NULL),
(650,'پروین اعتصامی',451,'اعتصامی ششم، فدائیان اسلام بیست و نهم، فدائیان اسلام، سلیمانی منش، فدائیان اسلام بیست و هفت',NULL),
(651,'پنج تن آل عبا',451,NULL,NULL),
(652,'تربت حیدریه',451,NULL,NULL),
(653,'تلگرد',451,'ستایش',NULL),
(654,'ثامن',451,'سخاوت پنج، بابانظر شصت و چهارم، کرامت چهاردهم، کرامت چهارده، کرامت',NULL),
(655,'جانباز',451,'یاس، تلاش، وصال، جانباز۷، فخر، میلاد',NULL),
(656,'جنت',451,'گلستان',NULL),
(657,'چهارباغ',451,'آخوند خراسانی',NULL),
(658,'چهنو',451,'شیرودی، چمن',NULL),
(659,'حجت',451,'کریمی، مطهری جنوبی، کلاهدوز، ابوطالب',NULL),
(660,'حرم مطهر',451,NULL,NULL),
(661,'حسین‌آباد',451,'علیمردانی',NULL),
(662,'خواجه ربیع',451,'بلال، بهمن',NULL),
(663,'دانش',451,'سرشور سی و هفتم، آخوند خراسانی بیست و هشت، آیت الله مصباح یزدی، سرشور بیست و هفت، امام رضا پنجم',NULL),
(664,'دانشجو',451,'صدف، فرهنگ، بولوار معلم، وکیل آباد، سید رضی',NULL),
(665,'دانشگاه فردوسی مشهد',451,NULL,NULL),
(666,'دروی',451,NULL,NULL),
(667,'دهنوی',451,NULL,NULL),
(668,'راه آهن',451,'عبادی، هاشمی نژاد، هاتف، میدان شهدا',NULL),
(669,'راهنمایی',451,'بخارایی، فلسطین، سلمان فارسی، آبکوه',NULL),
(670,'رباط طرق',451,'خدمت، پیشه، کارآفرین دو، کار آفرین سیزده + پیشه پنج، کارآفرین',NULL),
(671,'رسالت',451,'طبرسی، گاز، مقداد، فتاح، کافی',NULL),
(672,'رضاشهر',451,'خاقانی، رودکی، دهخدا، فرخی، شهرک طالقانی، انوری، کسایی، پیروزی ۲۰',NULL),
(673,'رضاییه',451,'امت یک، وحدت هجده، وحدت چهارده، وحدت دوازده، وحدت',NULL),
(674,'سپاد',451,NULL,NULL),
(675,'ستاری',451,NULL,NULL),
(676,'سجادیه',451,'امت پنج، چمن نود و دو، چمن هشتاد و هشت، میرزا کوچک خان سه',NULL),
(677,'سعدی',451,NULL,NULL),
(678,'سلام',451,'امام رضا پانزدهم، جهاد پنجم، جهاد، امام رضا نوزدهم، بسیج',NULL),
(679,'سمرقند',451,NULL,NULL),
(680,'سناباد',451,'عطار، دانشسرا، تربیت، منوچهری، گلستان، مطهری جنوبی، آبکوه، مولوی',NULL),
(681,'سیدی',451,NULL,NULL),
(682,'سیس‌آباد',451,NULL,NULL),
(683,'شفا',451,'ایثارگران',NULL),
(684,'شهرآرا',451,'لادن، صابر، اقبال، برسلانی، صیاد شیرازی',NULL),
(685,'شهرک ابوذر',451,'ابریشم، سردار سلیمانی',NULL),
(686,'شهرک شهید رجایی',451,NULL,NULL),
(687,'شهرک شیرین',451,NULL,NULL),
(688,'شهرک طالقانی',451,NULL,NULL),
(689,'شهید آوینی',451,'گلبو، آوینی سه، آوینی بیست و پنجم، شفیعی بیست و ششم',NULL),
(690,'شهید قربانی',451,'پنجتن هفتاد + حسینیان، جماران نه + طبرسی شمالی چهل و یک، پنج تن، طبرسی جنوبی شصت و پنج، حسینی محراب',NULL),
(691,'شهید مطهری شمالی',451,NULL,NULL),
(692,'شهید معقول',451,'حر سیزده ممیز نوزده، حر پانزدهم، معقول چهارده، حر سیزده ممیز چهل و چهارم، حر نوزدهم',NULL),
(693,'شهید هنرور',451,NULL,NULL),
(694,'شیرودی',451,'شیرودی بیست و دوم، مصلی سیزده، مصلی هفت، مصلی پانزدهم، مصلی هفت ممیز یک',NULL),
(695,'صدف',451,NULL,NULL),
(696,'صیاد شیرازی',451,'اقبال، شقایق، صابر، هفت تیر، وکیل آباد، نور، بنفشه، فکوری ۱۱',NULL),
(697,'طبرسی',451,NULL,NULL),
(698,'طبرسی شمالی',451,'طباطبایی، جماران، بابانظر',NULL),
(699,'طرق',451,'ولیعصر دو، ساعی سی و هفتم',NULL),
(700,'عامل',451,'کریمی، عبادی، میدان شهدا، توحید، هاشمی نژاد، حر عاملی، موسوی',NULL),
(701,'عباس‌آباد',451,NULL,NULL),
(702,'عبدالمطلب',451,NULL,NULL),
(703,'عسگریه',451,'احسان',NULL),
(704,'عنصری',451,'عنصری نهم، حنایی دهم، امام رضا هشتم، هفده شهریور، امام رضا دوازدهم',NULL),
(705,'عیدگاه',451,'عیدگاه شش، نواب صفوی پنج، شهید حسنی کارگر، شهید حججی، عیدگاه ده',NULL),
(706,'فارغ التحصیلان',451,'آموزگار، ستاری',NULL),
(707,'فاطمیه',451,'شهید ابراهیمی، مسلم جنوبی هفت، مجلسی غربی، شیخ صدوق، گاز',NULL),
(708,'فدک',451,'ذوالفقار',NULL),
(709,'فرامرز عباسی',451,NULL,NULL),
(710,'فرودگاه',451,'پارکینگ ترمینال دو',NULL),
(711,'فرهنگ',451,'سید رضی، سروش، معاد، عدل، دانشجو، شیخ مفید، وکیل آباد، قاسمی',NULL),
(712,'فلکه برق (میدان بسیج)',451,NULL,NULL),
(713,'فلکه ضد (۱۵ خرداد)',451,NULL,NULL),
(714,'قاسم‌آباد (شهرک غرب)',451,NULL,NULL),
(715,'قوچان',451,NULL,NULL),
(716,'کارگران',451,'شهیدان سلطانی، چمن یکم، چمن بیست و پنجم، چمن بیست و هفتم، چمن بیست و سوم',NULL),
(717,'کارمندان اول',451,NULL,NULL),
(718,'کارمندان دوم',451,'مصلی بیست و دوم، رستمی دوم، مصلی سی ام، شهید رستمی',NULL),
(719,'پورسینا',451,'پورسینا پنجاهم، شهید آزادی، وطن دوست هفتم، مفتح شرقی، حر',NULL),
(720,'کاشمر',451,NULL,NULL),
(721,'کشاورز',451,NULL,NULL),
(722,'کلاهدوز',451,'مجد، عطار، تورج، آبکوه',NULL),
(723,'فلسطین',451,'فرهاد، هجرت، قدس، بیستون، نسترن، توفیق، راهنمایی، وحدت',NULL),
(724,'کوشش',451,'امام رضا سی و شش، امام رضا شصت و چهار، امام رضا چهل و دوم، جمهوری اسلامی، پانزده خرداد',NULL),
(725,'کوه سنگی',451,'بهشتی، حکیم نظامی، رودکی، پارس، همت، جهان آرا، ابوذر، محتشمی',NULL),
(726,'کوی امیرالمومنین',451,NULL,NULL),
(727,'کوی پلیس',451,'پروین اعتصامی، کوشش بیست و چهار، پروین اعتصامی بیست و هفتم، کوشش سی و دوم، کوشش',NULL),
(728,'کوی مهدی',451,NULL,NULL),
(729,'گاز',451,'رسالت، فاطمیه، میدان امام حسین',NULL),
(730,'گلشور',451,'مفتح سی و چهار، مفتح بیست و دو، نبوت، عسکریه، مفتح',NULL),
(731,'گوهرشاد',451,'کلاهدوز',NULL),
(732,'مجد',451,NULL,NULL),
(733,'محله امیرالمومنین',451,NULL,NULL),
(734,'محله بالا خیابان',451,NULL,NULL),
(735,'محله پایین خیابان',451,NULL,NULL),
(736,'محله پنج تن',451,NULL,NULL),
(737,'محله جاهدشهر',451,NULL,NULL),
(738,'محله چهارچشمه',451,NULL,NULL),
(739,'محله رده',451,NULL,NULL),
(740,'محله سرافرازان',451,NULL,NULL),
(741,'محله طلاب',451,NULL,NULL),
(742,'محله کوثر',451,NULL,NULL),
(743,'محله نان رضوی',451,NULL,NULL),
(744,'محله نیرو هوایی',451,NULL,NULL),
(745,'محله وحید',451,NULL,NULL),
(746,'محله هنرستان',451,NULL,NULL),
(747,'محمدآباد',451,NULL,NULL),
(748,'مصطفی خمینی',451,'عمار یاسر هشتم، بسیج سی و هشتم',NULL),
(749,'مصلی',451,NULL,NULL),
(750,'مطهری جنوبی',451,NULL,NULL),
(751,'مقدم',451,'پروین اعتصامی، کوشش',NULL),
(752,'موسوی قوچانی',451,'عبدالمطلب، حر عاملی',NULL),
(753,'موعود',451,'پورسینا هفدهم',NULL),
(754,'مهدی آباد',451,'مهدی آباد یازده، مهدی آباد سیزده، همت آباد، امام علی شمالی، اروند',NULL),
(755,'مهرآباد',451,NULL,NULL),
(756,'میدان عدل خمینی',451,NULL,NULL),
(757,'نمایشگاه بین المللی مشهد',451,NULL,NULL),
(758,'نوغان',451,'نوغان دوازدهم، نوغان ششم، طبرسی شانزدهم، نوغان دهم، اصیلی',NULL),
(759,'نوفل لوشاتو',451,'نوفلوشاتو بیست',NULL),
(760,'نیزه',451,'شهید آوینی پنجاه و نهم، بازار شلوغه گلشهر، آوینی چهل و پنج، آوینی',NULL),
(761,'وکیل‌آباد',451,'اقبال، فارغ التحصیلان، دادگر، ستاری، صدف، سروش، فرهنگ، صیاد شیرازی',NULL),
(762,'ولیعصر',451,NULL,NULL),
(763,'هاشمی‌نژاد',451,NULL,NULL),
(764,'هاشمیه',451,NULL,NULL),
(765,'هفت تیر',451,NULL,NULL),
(766,'۳۵۰ متری',132,NULL,NULL),
(767,'آق تپه',132,'میلاد، بلوار ارم، ششم شرقی، پنجم شرقی',NULL),
(768,'اتحاد',132,'گوهردشت، استقلال جنوبی',NULL),
(769,'احدآباد',132,'افشار، عدالت، بنفشه',NULL),
(770,'اخترآباد',132,NULL,NULL),
(771,'اخگرآباد',132,NULL,NULL),
(772,'اسدآباد',132,'توانیر',NULL),
(773,'اسلام‌آباد',132,'عظیمیه',NULL),
(774,'اصفهانی‌ها',132,'هفت تیر، طالقانی، بهاران، مظاهری، بلوار بلال، میدان توحید، آبان',NULL),
(775,'اکبرآباد',132,NULL,NULL),
(776,'باغستان',132,'لاله، پیروزی، گلستان، شاهین ویلا، شهرک بهارستان، نیایش، کوثر شمالی، گوهردشت',NULL),
(777,'برغان',132,'فروغی، بهار، طالقانی، آزادگان، شاهد',NULL),
(778,'بهار',132,NULL,NULL),
(779,'پیشاهنگی',132,'گلدشت، بهار، حصارک',NULL),
(780,'جهان‌شهر',132,'مطهری، بلوار مولانا، کسری، بهارستان، اتحاد، بلوار ماهان، کوی کارمندان شمالی، میدان گلها',NULL),
(781,'چمن',132,'چمن یکم، چمن دوم، چمن سوم',NULL),
(782,'چهارصد دستگاه',132,'طالقانی، هفت تیر',NULL),
(783,'حسین‌آباد',132,'بلوار ارم، فرهنگ، شبنم، افشار، عدالت',NULL),
(784,'حصارک',132,NULL,NULL),
(785,'حیدرآباد',132,'عدل، بنی نجار، شاهین ویلا، فرشید فر، قرنی، علامه مجلسی، فاضلی، چمران',NULL),
(786,'خرمدشت',132,'میثم ۱، پیشاهنگی، بهار، کمالی',NULL),
(787,'درختی',132,NULL,NULL),
(788,'دولت‌آباد',132,'ابوسعید',NULL),
(789,'دهقان ویلا',132,'یاسر، کرج نو، قاصدی، انقلاب، ابوذر، مینا',NULL),
(790,'رجب‌آباد',132,NULL,NULL),
(791,'ساسانی',132,NULL,NULL),
(792,'ساماندهی',132,'کیانمهر، معراج، خداکرم، زنبق، مروارید، ایثار، کوی مهر، بلوار آزادی',NULL),
(793,'شاهین‌ویلا',132,'شهرک یاس، باغستان، حیدرآباد، خیابان قلم، بهاران، مدرس جنوبی، شهرک گلها، گوهر',NULL),
(794,'شعبان‌آباد',132,NULL,NULL),
(795,'شهر جدید اندیشه',132,NULL,NULL),
(796,'شهرک آسمان',132,'پیروزی، گوهردشت، بلوار موذن',NULL),
(797,'شهرک ابریشم',132,NULL,NULL),
(798,'شهرک استادان',132,NULL,NULL),
(799,'شهرک البرز',132,NULL,NULL),
(800,'شهرک امام رضا',132,NULL,NULL),
(801,'شهرک اوج',132,'کوهپایه، مهستان، شهرک امام رضا، بلوار نبوت، عمار',NULL),
(802,'شهرک بنفشه',132,'ایثار، وحدت، بهارستان، شقایق، زنبق، بلوار استقلال، لاله، سرحد آباد',NULL),
(803,'شهرک بهارستان',132,'پیروزی شمالی، باغستان',NULL),
(804,'شهرک جهان‌نما',132,'جهان نما، کلاک نو، المهدی، گرمدره',NULL),
(805,'شهرک رازی',132,NULL,NULL),
(806,'شهرک سهرابیه',132,NULL,NULL),
(807,'شهرک ظفر',132,'دانش آموز، مدرس شمالی، بیست و دو بهمن شمالی، باهنر',NULL),
(808,'شهرک علی ابن ابیطالب',132,NULL,NULL),
(809,'شهرک فهمیده',132,'هفت تیر، مصباح',NULL),
(810,'شهرک گلها',132,NULL,NULL),
(811,'شهرک نهال و بذر',132,NULL,NULL),
(812,'شهرک وحدت',132,NULL,NULL),
(813,'شهرک یاس',132,NULL,NULL),
(814,'شهریار',132,NULL,NULL),
(815,'طالقانی',132,NULL,NULL),
(816,'عظیمیه',132,'بهتویی، زنبق، میدان اسبی، بعثت، مهرگان، الهام، مطهری، طالقانی',NULL),
(817,'آزادگان',132,NULL,NULL),
(818,'کرج نو',132,'گلشهر، ابوذر، ترابی، جنیدی، بلوار محمدی، گلایل، دهقان ویلا',NULL),
(819,'کلاک بالا',132,NULL,NULL),
(820,'کلاک نو',132,'محمودی منش، رحمانی، اسکندری، کارگر',NULL),
(821,'کمال‌شهر',132,'پیشاهنگی، باغ زمانی، بوستان، رضوانیه، گلدشت، بلوار شهرداری، پاسارگاد',NULL),
(822,'کوی امامیه',132,'گوهردشت',NULL),
(823,'کوی بهار',132,NULL,NULL),
(824,'کوی زنبق',132,'بلوار ارم، میعاد، ساماندهی، کیانمهر، میخک',NULL),
(825,'کوی فرهنگ',132,'حسین آباد',NULL),
(826,'کوی فرهنگیان',132,NULL,NULL),
(827,'کوی کارمندان جنوبی',132,'بلال',NULL),
(828,'کوی کارمندان شمالی',132,'دهقان ویلا',NULL),
(829,'کوی مدرس',132,'مطهری، بلوار امام رضا',NULL),
(830,'کوی مهر',132,'بلوار ارم، زنبق، ساماندهی، بلوار آزادی، ۱۲ دستگاه، بلوار شهرداری',NULL),
(831,'کیانمهر',132,'ساماندهی، خداکرم، معراج، زنبق، بسیج، ارغوان، مهرگان، بلوار امام رضا',NULL),
(832,'گلدشت',132,'پیشاهنگی',NULL),
(833,'گلستان',132,'گلستانک',NULL),
(834,'گلشهر',132,'تاجداری، کوکب غربی، ارغوان شرقی، ابوذر، بهاران، کرج نو، اختر شرقی، کتوئی زاده',NULL),
(835,'گلشهر ویلا',132,NULL,NULL),
(836,'گوهردشت',132,'اشتراکی، بلوار انقلاب، پیروزی شمالی، اتحاد، باغستان، مطهری، بلوار موذن، شهرداری',NULL),
(837,'مارلیک',132,NULL,NULL),
(838,'محمود آباد',132,'محمودآباد',NULL),
(839,'مشکین‌دشت',132,NULL,NULL),
(840,'مصباح',132,'فردوسی، ساسانی، نجاری، بلوار امامزاده حسن',NULL),
(841,'ملارد',132,NULL,NULL),
(842,'ملک‌آباد',132,NULL,NULL),
(843,'منظریه',132,NULL,NULL),
(844,'مهرشهر - فاز ۱',132,NULL,NULL),
(845,'مهرشهر - فاز ۲',132,NULL,NULL),
(846,'مهرشهر - فاز ۳',132,NULL,NULL),
(847,'مهرشهر - فاز ۴',132,NULL,NULL),
(848,'مهرشهر - فاز ۵',132,NULL,NULL),
(849,'مهرویلا',132,NULL,NULL),
(850,'ولیعصر',132,NULL,NULL),
(851,'هفت تیر',132,NULL,NULL),
(852,'آبشار',29,'سپهسالار، مسرور، الهیه، مشتاق، باغ ارم',NULL),
(853,'آذر',29,NULL,NULL),
(854,'آزادان',29,'آتشگاه',NULL),
(855,'آزادگان',29,NULL,NULL),
(856,'آفاران',29,'نواب صفوی، خرم، شهیدان غربی، صمدیه لباف، جمهوری اسلامی',NULL),
(857,'آینه خانه',29,NULL,NULL),
(858,'ابر',29,'اطشاران، اریسون، لاله',NULL),
(859,'احمدآباد',29,'سروش، بزرگمهر، لاله، میلاد، گلزار، ولی عصر، احمد آباد، مهرگان',NULL),
(860,'ارداجی',29,'مالک اشتر، سلمان فارسی، سلمان، شهید فولادی، خاتون آباد',NULL),
(861,'ارغوانیه',29,'شهرک الهیه، مروارید',NULL),
(862,'اشراق',29,NULL,NULL),
(863,'الیادران',29,NULL,NULL),
(864,'امیریه',29,NULL,NULL),
(865,'امین‌آباد',29,NULL,NULL),
(866,'اندوان',29,NULL,NULL),
(867,'بابوکان',29,'کوثر، طالقانی',NULL),
(868,'باتون',29,'زینبیه',NULL),
(869,'بازار',29,NULL,NULL),
(870,'بازوگاه',29,NULL,NULL),
(871,'باغ دریاچه',29,'رودکی، دقیقی، خاقانی، ناژوان، سهروردی، علامه جعفری، آذر، وحید',NULL),
(872,'باغ زرشک',29,'حکیم نظامی، توحید، نظر شرقی، ملت',NULL),
(873,'باغ زیار',29,'سهروردی، ناژوان، فرهنگ، وحید',NULL),
(874,'باغ غدیر',29,NULL,NULL),
(875,'باغ فدک',29,'غرضی، گلستان، مجتمع کوثر، شهید احمدی',NULL),
(876,'باغ فردوس',29,'شهید میثمی، دستگرد، حبیب الهی',NULL),
(877,'باغ نگار',29,NULL,NULL),
(878,'باقوشخانه',29,NULL,NULL),
(879,'برازنده',29,'بلوار ایمان، گلستان، اشراق، کاوه، آل محمد، نگارستان، بعثت، صفائیه',NULL),
(880,'برلیان',29,'فیروزه',NULL),
(881,'بزرگمهر',29,NULL,NULL),
(882,'بوزان',29,'شهروند',NULL),
(883,'بهار آزادی',29,'حکیم نظامی، شریعتی، توحید، محتشم کاشانی، دقیقی',NULL),
(884,'بهاران',29,'رجایی، مهدیه، همدانیان',NULL),
(885,'بهارستان',29,'شفق، گلستان، بهشت، کوهسار، فرشته، فروردین، بهار، شمشاد',NULL),
(886,'بهرام‌آباد',29,'خانه اصفهان، ملک شهر',NULL),
(887,'بیدآباد',29,'فروغی، طیب، پنج رمضان، جامی، خادمی، مسجد سید، طالقانی، چهارباغ پایین',NULL),
(888,'بیست و چهار متری',29,NULL,NULL),
(889,'بیسیم',29,NULL,NULL),
(890,'بیشه حبیب',29,NULL,NULL),
(891,'پا قلعه',29,NULL,NULL),
(892,'پایین دروازه',29,NULL,NULL),
(893,'پرتمان',29,'امام خمینی، ساحل',NULL),
(894,'پزوه',29,'مسجد علی',NULL),
(895,'پینارت',29,'مشتاق',NULL),
(896,'تالار',29,NULL,NULL),
(897,'تخت فولاد',29,'خوانساری، فیض جنوبی',NULL),
(898,'تیران',29,'باهنر، کاوه، چمران، علاقمندان، نگین',NULL),
(899,'جابر انصاری',29,NULL,NULL),
(900,'جاوان بالا',29,NULL,NULL),
(901,'جاوان پایین',29,NULL,NULL),
(902,'جروکان',29,NULL,NULL),
(903,'جلفا',29,'خاقانی، توحید، حکیم نظامی، دقیقی، نظر غربی، محتشم کاشانی، شریعتی، مهرداد',NULL),
(904,'جلوان',29,NULL,NULL),
(905,'جنیران',29,NULL,NULL),
(906,'جوباره',29,NULL,NULL),
(907,'جوزدان',29,NULL,NULL),
(908,'جی شیر',29,'سروستان',NULL),
(909,'چرخاب',29,'فردوسی، کمال اسماعیل',NULL),
(910,'حسین‌آباد',29,'حکیم نظامی، ارتش، دقیقی، محتشم کاشانی، سجادیه، جوشقانی، بیژن، صفه',NULL),
(911,'حصه',29,NULL,NULL),
(912,'خاتون‌آباد',29,NULL,NULL),
(913,'خانه اصفهان',29,'رسالت، رزمندگان، گلخانه، سپاه، میخک، ماه فرخی، بهارستان، بنفشه',NULL),
(914,'خرم',29,'امام خمینی، باهنر، رباط، فروغی، دروازه تهران، شهیدان غربی',NULL),
(915,'خلجا',29,'شیخ بهایی، طالقانی، اردیبهشت، طیب، شمس آبادی، جهاد، آذر',NULL),
(916,'خمینی‌شهر',29,NULL,NULL),
(917,'خواجو',29,'شریف واقفی، فردوسی، بزرگمهر، شهدا، منوچهری، نشاط، گلزار، مشتاق اول',NULL),
(918,'خیادان',29,NULL,NULL),
(919,'دانشگاه صنعتی اصفهان',29,NULL,NULL),
(920,'دارک',29,NULL,NULL),
(921,'درب سیبه',29,NULL,NULL),
(922,'درچه',29,NULL,NULL),
(923,'دستگرد',29,NULL,NULL),
(924,'دستگرد قداره',29,NULL,NULL),
(925,'دستگرده',29,'صادقی',NULL),
(926,'دشتستان',29,'پروین، سروش، فرسان، عسگریه، آل خجند، کاخ، هفت تیر، صباحی',NULL),
(927,'دنارت',29,NULL,NULL),
(928,'دوطفلان',29,'بعثت',NULL),
(929,'دولت‌آباد',29,NULL,NULL),
(930,'دهنو',29,'کیانپارس، حکیم فرزانه، استقلال',NULL),
(931,'راران',29,NULL,NULL),
(932,'رحیم‌آباد',29,'غرضی',NULL),
(933,'ردان',29,NULL,NULL),
(934,'رزمندگان',29,'رباط، اصفهان ویلا، ساحل، رستم شیرازی، زیتون، جابر انصاری',NULL),
(935,'رسالت',29,'امام خمینی',NULL),
(936,'رکن‌الدوله',29,NULL,NULL),
(937,'روشن‌دشت',29,'شهرک زاینده رود',NULL),
(938,'رهنان',29,'درخشان، امام خمینی، شریف شرقی، کهندژ، شهیدان غربی',NULL),
(939,'زرین‌شهر',29,NULL,NULL),
(940,'زوان',29,'ارغوانیه',NULL),
(941,'زهران',29,'میرزاطاهر، آتشگاه',NULL),
(942,'زینبیه',29,NULL,NULL),
(943,'سپاهان‌شهر',29,'توحید، شاهد، غدیر، اندیشه، خوارزمی',NULL),
(944,'ستار',29,'جی',NULL),
(945,'سجادیه',29,NULL,NULL),
(946,'سعادت‌آباد',29,'ملاصدرا، دروازه شیراز، مرداویج، شیخ صدوق',NULL),
(947,'سلطان‌آباد',29,NULL,NULL),
(948,'سنجوانمره',29,NULL,NULL),
(949,'سودان',29,'کهندژ',NULL),
(950,'سودان زینبیه',29,NULL,NULL),
(951,'سیچان',29,'توحید، شریعتی، چهار باغ بالا، مهرداد، نظر شرقی، بهار',NULL),
(952,'شاهزید',29,'لاهور',NULL),
(953,'شفق',29,'گلزار',NULL),
(954,'شهرستان',29,'مشتاق، باغ مشهد، بازارچه',NULL),
(955,'شهرضا',29,NULL,NULL),
(956,'شهرک الهیه',29,NULL,NULL),
(957,'شهرک امام حسین',29,NULL,NULL),
(958,'شهرک زاینده رود',29,'روشن دشت',NULL),
(959,'شهرک شهید منتظری',29,NULL,NULL),
(960,'شهرک فرهنگیان',29,NULL,NULL),
(961,'شهرک کاوه',29,'غرضی، گلستان، خردمند، برازنده، آزادی، فرهنگیان، ایمان، اشراق',NULL),
(962,'شهرک کوثر',29,'شهرک قدس، امام خمینی',NULL),
(963,'شهرک مهدیه',29,'قائم مقام فراهانی',NULL),
(964,'شهرک میلاد',29,'غرضی، خردمند، شهرک کاوه، باغ فدک',NULL),
(965,'شهرک ولی عصر',29,NULL,NULL),
(966,'شهرک ولیعصر',29,'کاوه',NULL),
(967,'شهریار',29,'رباط، جابر انصاری، پنج آذر، رستم شیرازی، نگارستان، ایمان، رزمندگان، چمران',NULL),
(968,'شهشهان',29,'ابن سینا، عبدالرزاق، چهارباغ پایین، میدان شهدا، مدرس',NULL),
(969,'شهید رجائی',29,NULL,NULL),
(970,'شهیش‌آباد',29,NULL,NULL),
(971,'شیخ صدوق',29,NULL,NULL),
(972,'شیخ یوسف',29,NULL,NULL),
(973,'صدف',29,'حکمت، آزادگان، نگین',NULL),
(974,'صفه',29,NULL,NULL),
(975,'طامه',29,'مخابرات',NULL),
(976,'طوقچی',29,NULL,NULL),
(977,'عاشق‌آباد',29,NULL,NULL),
(978,'عباس‌آباد',29,'آذر، کمال اسماعیل، فردوسی، شمس آبادی، صائب',NULL),
(979,'عسگریه',29,'سروش، دشتستان، پروین، فرسان، گلستان، همافر، حکیم شفایی، آل خجند',NULL),
(980,'عقیق',29,NULL,NULL),
(981,'عمان سامانی',29,'عاشق اصفهانی، شانزده متری طالقانی، بی بی مریم، هشت متری لاله، آقابابایی',NULL),
(982,'فتح‌آباد',29,NULL,NULL),
(983,'فردوان',29,'امام خمینی',NULL),
(984,'فردوس',29,NULL,NULL),
(985,'فروردین',29,'شاهد',NULL),
(986,'فرهنگ',29,NULL,NULL),
(987,'فرهنگیان',29,'بزرگمهر، علامه امینی غربی، ۲۲ بهمن',NULL),
(988,'فیزادان',29,NULL,NULL),
(989,'قائمیه',29,'شمس آبادی',NULL),
(990,'قلعه برتیانچی',29,NULL,NULL),
(991,'قلعه طبره',29,'نشاط، هشت بهشت غربی',NULL),
(992,'قلعه نو',29,'جلادران، مزرعه گورت، حتم آباد، جیلان آباد، امام خمینی',NULL),
(993,'کارلادان',29,'آتشگاه، اتشگاه',NULL),
(994,'کردآباد',29,'مهدیه جنوبی',NULL),
(995,'کساره',29,'رباط',NULL),
(996,'کشاورزی',29,'دکتر حسابی، کشاورز، فرهنگ، وحید',NULL),
(997,'کلمان',29,'میثم، نیرو، همدانیان',NULL),
(998,'کلمه خوران',29,'مشتاق سوم، مشتاق دوم',NULL),
(999,'کنگاز',29,'اریسون',NULL),
(1000,'کوجان',29,'امام خمینی، خانه اصفهان، رزمندگان، ملت',NULL),
(1001,'کوله پارچه',29,NULL,NULL),
(1002,'کوی امام',29,'بهار، هزارجریب',NULL),
(1003,'کوی امام جعفر صادق',29,NULL,NULL),
(1004,'کوی سپاهان',29,NULL,NULL),
(1005,'کوی شهید کشوری',29,'گلستان چهار، شهید کشوری',NULL),
(1006,'کوی گلزار',29,'گلزار هفتم',NULL),
(1007,'کیان',29,NULL,NULL),
(1008,'گبر‌آباد',29,NULL,NULL),
(1009,'گز',29,NULL,NULL),
(1010,'گلبهار',29,NULL,NULL),
(1011,'گلزار',29,'بزرگمهر، مهرگان، آراسته، هشت بهشت غربی',NULL),
(1012,'گلستان',29,NULL,NULL),
(1013,'گل محمدی',29,NULL,NULL),
(1014,'گورت',29,'جلادران، مزرعه گورت، حتم آباد، جیلان آباد، امام خمینی',NULL),
(1015,'گورتان',29,'آتشگاه',NULL),
(1016,'لادان',29,NULL,NULL),
(1017,'لاله',29,'پروین، شاهد',NULL),
(1018,'لمجیر',29,NULL,NULL),
(1019,'لنبان',29,'خیام، میرزاطاهر، شاداب، آذرمهر، بهشتی، مقداد',NULL),
(1020,'مارچین',29,'خانه اصفهان',NULL),
(1021,'مارنان',29,NULL,NULL),
(1022,'مبارکه',29,NULL,NULL),
(1023,'محله سفلی',29,'خوراسگان',NULL),
(1024,'محله نو',29,NULL,NULL),
(1025,'محمدآباد',29,NULL,NULL),
(1026,'محمد طاهر',29,NULL,NULL),
(1027,'محمودآباد',29,'پتروشیمی، بیست و ششم، سی و چهارم، گچ، کوی پرتو',NULL),
(1028,'محمودیه',29,'ارتش، سهروردی، جانبازان، نستوه',NULL),
(1029,'مدرس',29,NULL,NULL),
(1030,'مرداویج',29,'ملاصدرا، رسالت، کوی امام، فرایبورگ، هزارجریب، صفه، کارگر',NULL),
(1031,'مشتاق',29,NULL,NULL),
(1032,'مفتح',29,'لاهور، بزرگمهر، مبارزان، سیمین',NULL),
(1033,'ملک',29,'شریف واقفی، هشت بهشت غربی',NULL),
(1034,'ملک‌شهر',29,'رباط سوم، گلستان، نگارستان، انقلاب اسلامی، بهارستان، مهتاب، نگین، نقش جهان',NULL),
(1035,'مهرآباد',29,'مشتاق دوم، باغ غدیر، مهر',NULL),
(1036,'میرعماد',29,'پنج آذر',NULL),
(1037,'نازبند',29,NULL,NULL),
(1038,'ناژوان',29,'میرزاطاهر، باغ دریاچه، خیام، وحید، نظر غربی، ارتش، لنبان، صائب',NULL),
(1039,'ناصرخسرو',29,'آرمان، امین، ناصر خسرو',NULL),
(1040,'نصرآباد',29,'میرزاطاهر، آتشگاه',NULL),
(1041,'نقش جهان',29,'نشاط، هشت بهشت غربی',NULL),
(1042,'نگارستان',29,NULL,NULL),
(1043,'نورباران',29,NULL,NULL),
(1044,'وحید',29,'رودکی، باغ دریاچه، سپهر، ارتش، سهروردی، دقیقی، علامه جعفری، محتشم کاشانی',NULL),
(1045,'ولدان',29,'ملت',NULL),
(1046,'هشت بهشت',29,NULL,NULL),
(1047,'هفتون',29,'پروین، میثم، جی، معراج، خواجه عمید، عسگریه، زرینکوب، سروش',NULL),
(1048,'همت‌آباد',29,'سپهسالار، حجتیه',NULL),
(1049,'همدانیان',29,'مهدیه',NULL),
(1050,'هیستان',29,NULL,NULL),
(1051,'یزد‌آباد',29,NULL,NULL),
(1052,'آریاشهر',484,'آریاشهر سوم، آریاشهر دوم',NULL),
(1053,'امانیه',484,'عارف، منصفی، پودات، سقراط، ساعت',NULL),
(1054,'باهنر',484,NULL,NULL),
(1055,'بهارستان',484,'آقارب پرست، صدف یکم، صدف، خلیج فارس، نارنجستان',NULL),
(1056,'پادادشهر',484,'دباغ زاده، پادادشهر چهاردهم، زیباشهر، کافی',NULL),
(1057,'پردیس',484,'نوبهار دوم، گلدیس، گلشن',NULL),
(1058,'پیروزی',484,NULL,NULL),
(1059,'حصیرآباد',484,'لین یکم فرعی',NULL),
(1060,'دغاغله',484,NULL,NULL),
(1061,'زرگان',484,NULL,NULL),
(1062,'زیباشهر',484,'دستغیب',NULL),
(1063,'زیتون کارگری',484,'زمرد، علامه، حجت',NULL),
(1064,'زیتون کارمندی',484,'فاطمی، انوشه، حجت، کمیل، چیتا',NULL),
(1065,'سپیدار',484,'سپیدار سی و چهارم، مهاجرین، سپیدار سی و پنجم، ایمان، سپیدار سی وششم',NULL),
(1066,'سیصد دستگاه',484,NULL,NULL),
(1067,'شریعتی جنوبی',484,'نشان، ساحلی شرقی، جنت، فاطمی زاده، ادهم',NULL),
(1068,'شهرک آغاجری',484,NULL,NULL),
(1069,'شهرک حفاری',484,NULL,NULL),
(1070,'شهرک دانشگاه',484,'کودک، گلستان',NULL),
(1071,'شهرک نفت',484,NULL,NULL),
(1072,'صد دستگاه',484,NULL,NULL),
(1073,'طالقانی',484,'جانبازان',NULL),
(1074,'فاز دو پاداد',484,NULL,NULL),
(1075,'فاز یک پادادشهر',484,NULL,NULL),
(1076,'فرهنگ شهر',484,NULL,NULL),
(1077,'فولادشهر',484,NULL,NULL),
(1078,'کانتکس',484,NULL,NULL),
(1079,'رسالت',484,'رسالت هشتم، رسالت هفتم، رسالت نهم، تپه شهدای گمنام جانبازان، رسالت یکم',NULL),
(1080,'کمپلو جنوبی (کوی انقلاب)',484,NULL,NULL),
(1081,'کمپلوی شمالی (لشکر)',484,NULL,NULL),
(1082,'کوت عبدالله',484,NULL,NULL),
(1083,'کوروش (کوی ملت)',484,NULL,NULL),
(1084,'کوی رمضان',484,'لین یکم، کوهسار',NULL),
(1085,'کوی سلطان منش',484,NULL,NULL),
(1086,'کوی علوی',484,'نورالاسلام، سروش، مدرس',NULL),
(1087,'کوی فرهنگیان',484,NULL,NULL),
(1088,'کوی مدرس',484,NULL,NULL),
(1089,'کوی مهدیس',484,'تعاون',NULL),
(1090,'کوی نبوت',484,NULL,NULL),
(1091,'کوی نفت',484,'ارشاد',NULL),
(1092,'کیان آباد',484,NULL,NULL),
(1093,'کیانپارس ',484,NULL,NULL),
(1094,'کیانشهر',484,'الحدید یکم، الحدید هفتم، امام رضا، پاسداران',NULL),
(1095,'گلستان',484,'اقبال، اردیبهشت، دی، کارگر شرقی، فروردین',NULL),
(1096,'لشکرآباد',484,NULL,NULL),
(1097,'معین زاده',484,'نارنج چهار',NULL),
(1098,'ملی راه',484,NULL,NULL),
(1099,'نادری',484,'خوانساری، موسوی، امام خمینی، تقاطع ادهم و نادری، شهدا',NULL),
(1100,'نیوسایت',484,NULL,NULL),
(1101,'یوسفی',484,'تقاطع مهربند و تمار، میثم تمار، امام شرقی',NULL),
(1102,'آبشار تهران (دریاچه)',305,'امید دژبان، خرازی، نمونه',NULL),
(1103,'آزادشهر',305,'هفتم غربی، باغ گیاه شناسی، همایونی، گودرزی',NULL),
(1104,'آهنگران (سراسیاب دولاب)',305,'تاجیک، پاسدار گمنام، خضرایی، کرمان، امام علی',NULL),
(1105,'ابوذر',305,'ابوذر، مسلم، نبرد، وحدت، اقاجانلو، خاوران، ده‌حقی',NULL),
(1106,'اراضی عباس آباد',305,'هتل بزرگ ارم، کتابخانه ملی، حقانی، شهید همت',NULL),
(1107,'ارجمندی راد',305,'آموزنده فرد، صفری، شریفی جنوبی، تکیه اکبرآبادی، آیت‌الله سعیدی',NULL),
(1108,'استقلال',305,'ایوب نیا، سروش شمالی، شهید ونایی، مظفری‌نیا، تقاطع هنگام و استقلال',NULL),
(1109,'افسریه جنوبی',305,'عنابستانی، تاج بندان، زالی، خاتم الانبیاء، ثروتی',NULL),
(1110,'افسریه شمالی',305,'۲۰ متری افسریه، خاتم الانبیا، نیکوعمل، بسیج',NULL),
(1111,'امام حسین',305,'امام حسین، هفده شهریور',NULL),
(1112,'امام خمینی',305,'بهنیا، امیر‌عبداللهیان، مشق',NULL),
(1113,'امام زاده حسن',305,'امام‌زاده حسن، مهمان نوازان، فریدون احمدی، قزوین',NULL),
(1114,'امام زاده عبدالله',305,'خمار باغی، هرمزان، برادران فلاح، شاه پروری، بختیاری',NULL),
(1115,'امام زاده قاسم (نیاوران)',305,'باهنر، مژده، الفت، تبریزی، مقدسی، مرجان، همایون، بوکان، دربند، قدس، صادقی قمی',NULL),
(1116,'امجدیه (خاقانی)',305,'هفت تیر، مفتح، بهار، مفتح، سمیه، طالقانی، بهار شیراز',NULL),
(1117,'انبار نفت',305,'خیام، بهداری، سعید خطیب، صیامی حاجی آبادی، زربافیان',NULL),
(1118,'باشگاه نفت',305,'پنجم، نیلگون، شهید خسرو پرویز، تهرانسر، کمال الملک',NULL),
(1119,'بروجردی',305,'بروجردی، بعثت، آزادگان، امام علی',NULL),
(1120,'بنی‌هاشم',305,'بنی‌هاشم، ملت، استاد حسن بنا، ساقدوش',NULL),
(1121,'بوستان بعثت (باغ آذری)',305,'رسول عالی، مرسلی، بخارایی، شوش خ صابونیان، صابونیان',NULL),
(1122,'بوستان جنگلی لویزان',305,'کوهستان',NULL),
(1123,'بوستان چیتگر',305,'هیرمند، جنگلبان، اقاقیا، میرکمالی، کاج',NULL),
(1124,'بوستان سرخه حصار',305,'یاسینی، دماوند',NULL),
(1125,'بوستان شیان',305,'شیان',NULL),
(1126,'بوستان ولایت',305,NULL,NULL),
(1127,'پادگان امام حسین',305,NULL,NULL),
(1128,'پارک شهر',305,'چیت چیان، عدالت خواه، پانزده خرداد، بهشت، ابوسعید',NULL),
(1129,'پردیسان',305,'مرزداران شرقی، اطاعتی، سپهر، گلبرگ، ایثار، جانبازان، جلال آل آحمد، شیخ فضل‌الله، حکیم، یادگار امام',NULL),
(1130,'پیکان شهر',305,'هفتم غربی، باغ گیاه شناسی، همایونی، گودرزی',NULL),
(1131,'تختی',305,'تختی، بهشتی، سمندر جنوبی، ابریشم، رجایی، آزادگان',NULL),
(1132,'ترمینال جنوب',305,'رسول عالی، مرسلی، بخارایی، شوش خ صابونیان، صابونیان',NULL),
(1133,'ترمینال غرب',305,'ایستگاه تاکسی تهرانپارس، ایستگاه تاکسی سه راه مارلیک، ایستگاه تاکسی میدان آقانور، ایستگاه تاکسی فاز چهار مهرشهر، آزادی',NULL),
(1134,'تهرانپارس جنوبی',305,NULL,NULL),
(1135,'تهرانسر شرقی',305,'تهران‌سر، یاس، آزادگان، لشگری، فتح',NULL),
(1136,'تهرانسر شمالی',305,'دمیرچیلو دوم، جنت مکان شرقی، لشگری، بدخشان، شهدای کمیته انقلاب',NULL),
(1137,'تهرانسر غربی',305,'مالک اشتر، بهشتی، دستغیب، رجایی جنوبی، شاهد',NULL),
(1138,'تهرانسر مرکزی',305,'قباد جنوبی، قبادشمالی، نفت شمالی، چهاردهم، لاله',NULL),
(1139,'جماران (نیاوران)',305,'یاسر، باهنر، فیضیه، امیدوار، صادقی قمی',NULL),
(1140,'جوانمردان (اندیشه)',305,'مرادی، همت، علامه جعفری، تعاون',NULL),
(1141,'چوب تراش',305,'گلناز غربی، حساس، صفاریه، صلاحی، شهرک گلستان',NULL),
(1142,'چیتگر جنوبی',305,'لشگری، فتح، مروارید شهر',NULL),
(1143,'چیتگر شمالی',305,'چیتگر جنوبی، انقلاب، پنجاه و دوم، زامیاد، ایران خودرو',NULL),
(1144,'حبیب الله',305,'دهقان، پنجم دریان نو، خارک، برادران توکلی، همایون شهر جنوبی',NULL),
(1145,'حر',305,'پاستور، کاشان، کارگر جنوبی، آژیده، کمالی، اذربایجان، حر، امام خمینی',NULL),
(1146,'خانی آباد نو جنوبی',305,'میعاد، میثاق، لطیفی، تندگویان، آزادگان',NULL),
(1147,'خانی آباد نو شمالی',305,'شقایق، میثاق شمالی، ابن سینا، لطیفی، میعاد شمالی',NULL),
(1148,'خرمشهر',305,'نواب، محبوب مجاز، بریانک شرقی، خرمشهر، جوانمرد، کمیل',NULL),
(1149,'خلازیر',305,'خلازیل، خمینی، ورامینی، سهیل، ثارالله',NULL),
(1150,'درختی',305,'سپهر، فرحزادی، دادمان، درختی، هاشمی رفسنجانی',NULL),
(1151,'دژکام',305,'غضایری، ابن یمین، عامری، شریعتی، گیلکی',NULL),
(1152,'دستغیب',305,'شهید دستغیب، نوری نیارکی، هاشمی، یادگار امام',NULL),
(1153,'دهم فروردین',305,'تقاطع درودیان و مغانلو، دریاباری، رضائی تاجری، اندرزگو، بروجردی',NULL),
(1154,'دولتخواه جنوبی',305,'گلسار، سعیدی، آزادگان',NULL),
(1155,'دولتخواه شمالی',305,'پونه، شکری شمالی، نرگس، پیروز شمالی',NULL),
(1156,'راه آهن',305,'علیزاده، یحیی مقدسی، رجعتی، مختاری غربی، وحدت اسلامی',NULL),
(1157,'زنجان جنوبی',305,'طوس، بهنود، دامپزشکی، جیحون، یادگار امام، آزادی، شهیدان، هاشمی',NULL),
(1158,'سازمان برنامه جنوبی',305,'بهاردوست، اینانلو، شقایق جنوبی، سازمان برنامه مرکزی، ناصر حجازی',NULL),
(1159,'سازمان برنامه شمالی',305,'سازمان برنامه، شقایق، فردوس غرب، لاله، آیت‌الله کاشانی',NULL),
(1160,'سبلان (لشگر)',305,'گلشن‌دوست، حیدری، استاد حسن بنا، مدنی',NULL),
(1161,'سجاد',305,'سجاد جنوبی، غلامحسین بهبودی، ابوذر، بهاران',NULL),
(1162,'سردارجنگل',305,'تقاطع ستاری و مخبری، حیدری مقدم، ایران زمین شمالی، استاندارد، میرزابابایی',NULL),
(1163,'سلسبیل جنوبی',305,'رودکی، قصرالدشت، کمیل، مرتضوی، امام خمینی، مالک اشتر، خوش، اذربایجان، بهنود، کلهر، هاشمی، آزادی، نواب',NULL),
(1164,'سلسبیل شمالی',305,'جمهوری اسلامی، تونل توحید، هاشمی، دامپزشکی، رودکی جنوبی',NULL),
(1165,'سنائی',305,'سنایی، هفت تیر، خردمند شمالی، مطهری، میرزای شیرازی، قائم مقام، مشاهیر، بهشتی',NULL),
(1166,'سنگلج (شاپور)',305,'وحدت اسلامی، مولوی، خیام، دکتر فیاض‌بخش، امام خمینی',NULL),
(1167,'سید خندان (جلفا)',305,'جلفا، شریعتی، سیدخندان، ارسباران، احمدی‌روشن',NULL),
(1168,'سیمای ایران',305,'گل افشان جنوبی، خوارزم، زرافشان شمالی، محمدرضا شجریان شمالی، صنعت',NULL),
(1169,'شادمان',305,'شادمان، ستارخان، بهبودی، زنجان شمالی، شادمان',NULL),
(1170,'شارق',305,'سبلان جنوبی، مدنی، انصارالحسین، دماوند، محمودی',NULL),
(1171,'شکوفه (عبدل آباد)',305,'لقمان شمالی، کاووسی، بخشنده، رحمان، لقمان جنوبی',NULL),
(1172,'شکیبا',305,'لرستان، فرشته آزادی، پاسدار گمنام',NULL),
(1173,'شهرک آتی شهر',305,'آینده، شهید زحمتکش، کرمانشاه، تقاطع خرازی و اردستانی، اردستانی',NULL),
(1174,'شهرک آزمایش',305,'تات، جانبازان، تقاطع مرزداران و آریافر، پورجعفری، اطاعتی جنوبی',NULL),
(1175,'شهرک المهدی',305,NULL,NULL),
(1176,'شهرک الهیه غرب',305,'خادمین',NULL),
(1177,'شهرک بعثت',305,'آذرجاویدان، اول سنگبریها، شیشه گر، فرزانه، زنگنه',NULL),
(1178,'شهرک بوعلی',305,'آتش نشانی، صبحی',NULL),
(1179,'شهرک پردیسان',305,'خوارزم، زرافشان شمالی، سیمای ایران، محمدرضا شجریان شمالی، صنعت',NULL),
(1180,'شهرک چیتگر',305,'آزادشهر، تهران-کرج، خرازی',NULL),
(1181,'شهرک خرازی',305,'وردیج',NULL),
(1182,'شهرک دانشگاه',305,'دانشگاهی، لشگری، تهران-کرج، ایران‌خودرو',NULL),
(1183,'شهرک دانشگاه شریف',305,'دانشگاه شریف، اردستانی، تهران-کرج، خرازی',NULL),
(1184,'شهرک رضویه',305,'رضویه، امام خمینی',NULL),
(1185,'شهرک زینبیه',305,'دوران، یاسینی',NULL),
(1186,'شهرک شهرداری',305,'چهل و نهم',NULL),
(1187,'شهرک شهید رجایی (کوی نوبنیاد)',305,'صدر، صیاد شیرازی، امام علی',NULL),
(1188,'شهرک صادقیه',305,'فولادی، شهید چراغی، کاظمی',NULL),
(1189,'شهرک علم و فناوری',305,'آینده، شهید زحمتکش، کرمانشاه، تقاطع خرازی و اردستانی، اردستانی',NULL),
(1190,'شهرک فردوس (حسینی)',305,'تختی، معلم، برادران اسماعیلی، چهارده معصوم',NULL),
(1191,'شهرک گلها (تهرانسر)',305,NULL,NULL),
(1192,'شهرک مخابرات',305,'فاتحان، پیوند، هنر، حق شناس، شاهنامه',NULL),
(1193,'شهرک نفت',305,'نفت، معین، سیمون بولیوار',NULL),
(1194,'شهرک هما',305,'حسن اذری، آذری، صدوقی، بیدکی، قموشی',NULL),
(1195,'شهرک ولیعصر جنوبی',305,'ولیعصر، طالقانی، احمد حسینی، حیدری، به خیال، برادران بهرامی',NULL),
(1196,'شهرک ولیعصر شمالی',305,'شهید آقایی، یاسر، رجایی، به خیال، شریعتی',NULL),
(1197,'شهرک یاس',305,'نسیم پنجم، نسیم سوم، نسیم هفتم، نسیم نهم غربی، علیمرادی',NULL),
(1198,'شهمیرزادی',305,'تاجیک، مخبر شمالی، محلاتی، شهمیرزادی',NULL),
(1199,'شهید فکوری',305,NULL,NULL),
(1200,'شوش (باغ آذری)',305,'صابونیان، بخارایی، فداییان اسلام، شوش، بعثت',NULL),
(1201,'شیراز',305,'شیخ بهایی جنوبی، شیراز جنوبی، ایرانشناسی، شصت و چهارم، کردستان',NULL),
(1202,'صاحبقرانیه',305,'سیفان، قاسمی، نارنجستان نهم، موحد دانش، شهید باهنر',NULL),
(1203,'عباسی',305,'قدمی، ابراهیمی جنوبی، خورک، ایروانی، نواب',NULL),
(1204,'علم و صنعت',305,'فرجام، هنگام، سراج، دلاوران، حیدرخانی',NULL),
(1205,'فردوس',305,'فردوس شرق، عقیل، رامین، وفا آذر، دوم صادقیه، کاشانی، ستاری، جناح، صادقیه',NULL),
(1206,'فرزانه',305,'حسین جانی، حقیقت، زینب کبری، داوودآبادی، شیردم',NULL),
(1207,'فلسطین (میدان انقلاب)',305,'انقلاب، کارگر جنوبی، فلسطین، نوفل لوشاتو، جمهوری، خارک، حافظ',NULL),
(1208,'کاج',305,'کلیم کاشانی، پلیس، شریعتی، ادیبی، شیخ صفی، سپاه، کشواد، خواجه نصیرالدین طوسی',NULL),
(1209,'کوهسار',305,'شهدای برق',NULL),
(1210,'کوی نصر مهرآباد',305,'الله، معلم، ستاری، متوسلیان، لشگری',NULL),
(1211,'کیانشهر',305,'رجب‌نیا، جمهوری، مطهری، شاهد، فداییان اسلام، بعثت، آزادگان',NULL),
(1212,'گلستان (شهرک راه آهن)',305,'اتریش، یاس، ساحل، خرازی، گلها، برادران زینعلی، کاشان، هاشم‌زاده',NULL),
(1213,'گیشا',305,'گیشا، بلوچستان، فاضل، جلال آل آحمد',NULL),
(1214,'لاله زار',305,'باربد، رفاهی، فردوسی، برلن، امام خمینی‌',NULL),
(1215,'مختاری',305,'زاهدی، دادخواه، جافر، وکیلی، جنابی',NULL),
(1216,'مروارید شهر',305,'آینده، شهید زحمتکش، کرمانشاه، تقاطع خرازی و اردستانی، اردستانی',NULL),
(1217,'مطهری',305,'غلامی، بعثت، رستگاری مقدم، شهرک سجادیه، رضایی',NULL),
(1218,'مظاهری',305,'غمخوار، ابوفاضلی، ستاره، سعیدی، فرشته',NULL),
(1219,'مهرآباد',305,'طالقانی، تهران-کرج، تفرش غربی، واشقانی فراهانی، زرند',NULL),
(1220,'مهران',305,'اباذر، پیامبر شرقی، بهنام، مقداد، کاشانی، حکیم',NULL),
(1221,'مهران (سیدخندان)',305,'سیدخندان، شهید عراقی، تیسفون، خواجه عبدالله انصاری، ابوذر غفاری، شریعتی، رسالت',NULL),
(1222,'مهستان',305,NULL,NULL),
(1223,'میدان میوه و تره‌بار مرکزی',305,'فاز یک موسوی، گلها، شقایق',NULL),
(1224,'مینای جنوبی',305,'گیلکی، مخبر، هفده شهریور، آیت‌الله سعیدی، محلاتی، کیامنش',NULL),
(1225,'مینای شمالی (مخبر)',305,'باغ فرید، سرهنگ آبادی، خدامی، کیامنش، مخبر شمالی',NULL),
(1226,'مینی‌سیتی (شهرک نفت)',305,'یاران، مینی سیتی، محک، نخل، صدف، مژدی، ارتش، شهید محلاتی، کنگان، لاوان، وزارت امور خارجه',NULL),
(1227,'نبی اکرم',305,'نبرد شمالی، دهم فروردین، نبی اکرم',NULL),
(1228,'نظامی گنجوی (توانیر)',305,'ولیعصر، دوستان، نظامی گنجوی',NULL),
(1229,'نگین غرب',305,NULL,NULL),
(1230,'نمایشگاه بین المللی',305,'صدا و سیما، تندرستی باشگاه انقلاب، درب غربی باشگاه انقلاب، تقاطع سئول و نمایشگاه، تونل نیایش',NULL),
(1231,'نیروی دریایی',305,'شوشتری، جاجرودی، طرقی، طاهرخانی، شهدای هفتم آذر',NULL),
(1232,'نیروی هوایی (پیروزی)',305,'سی‌متری نیرو هوایی، پنجم نیرو هوایی، یکم نیرو هوایی',NULL),
(1233,'نیکنام',305,'شکوفه، دژکام، کرمان، درودیان، نیکنام، شکوری',NULL),
(1234,'هرندی',305,'انبار گندم، صاحب جمع، فداییان اسلام، قیام، شوش',NULL),
(1235,'هفده شهریور',305,'هفدهم شهریور، فتح، شهدای صنایع فلزی',NULL),
(1236,'هلال احمر',305,'مرادی، پل عابر پیاده عباسی هلال احمر، میرجلیلی، احمدی سخا، ابراهیمی شمالی',NULL),
(1237,'والفجر',305,'والفجر، کارگر شمالی، ایرانشناسی، همت',NULL),
(1238,'والفجر (افسریه)',305,'دستغیب دوم، نیکوعمل، هدیه لو، شهید قدیانی، ابومسلم خراسانی',NULL),
(1239,'ورزشگاه آزادی',305,'آفتاب یکم، جهاد شمالی، ساحل، علامه جعفری، المپیک',NULL),
(1240,'ویلاشهر',305,'سینمایی، لشگری، تهران-کرج',NULL),
(1241,'یاخجی آباد',305,'یاخچی‌آباد، بهمنیار، فرهنگیان، وصال، رجایی، آزادگان',NULL),
(1242,'یافت آباد جنوبی',305,'الغدیر، الغدیر، نسترن، زندیه، آزادگان، ابراهیم آباد، نمونه',NULL),
(1243,'یافت آباد شمالی',305,'ابراهیم‌آباد، زندیه، اسدآبادی، الغدیر',NULL),
(1244,'آبزنگی',672,'امام رضا، آب زنگی',NULL),
(1245,'آزادگان',672,'آزادگان، شهرک پرواز، باران، طلاب، بلوار مدرس، کاوه، مریم',NULL),
(1246,'آزادی',672,'ربانی هفتم، ربانی هفدهم، ابوالکلام آزاد، قائم',NULL),
(1247,'احمدی جنوبی',672,'امام حسین، ارتش',NULL),
(1248,'اکبر آباد',672,NULL,NULL),
(1249,'انجیر',672,'جهانگردی، بلوار گلستان، استاد شهریار، کسری، سلمان فارسی',NULL),
(1250,'انجیره',672,'دکتر حسابی چهلم، چهل/یک دکتر حسابی، قرائتی، دکتر حسابی چهل و دوم، دکتر حسابی چهل و هشت',NULL),
(1251,'باباکوهی',672,NULL,NULL),
(1252,'باجگاه',672,NULL,NULL),
(1253,'باغشهر اهل بیت',672,'آب، صنوبر، فروردین',NULL),
(1254,'باغشهر قصر سبز',672,NULL,NULL),
(1255,'باهنر',672,NULL,NULL),
(1256,'برمشور علیا',672,'برمشور سفلی، برمشورعلیا',NULL),
(1257,'بهارستان',672,'شهیدان گواهی',NULL),
(1258,'بوتان گاز',672,NULL,NULL),
(1259,'بید زرد',672,'دولت آباد، دهک، تفیهان، دهنو',NULL),
(1260,'بیمارستان اعصاب و روان محرری',672,NULL,NULL),
(1261,'بیمارستان غدیر',672,NULL,NULL),
(1262,'پادگان بعثت',672,'مجتمع فتح المبین، شهدا زرهی',NULL),
(1263,'پادگان نیروی هوایی بعثت',672,NULL,NULL),
(1264,'پادگان ولیعصر',672,'ولایت',NULL),
(1265,'پارک کوهستانی بوستان',672,'شهرک سعدی',NULL),
(1266,'پانصد دستگاه ارتش',672,'لشکری',NULL),
(1267,'پایانه مسافربری سعدی',672,'نارنجستان',NULL),
(1268,'پشم شیشه',672,'ادیب شیرازی، هویزه',NULL),
(1269,'تحویلی',672,'لاله',NULL),
(1270,'جرسقان',672,NULL,NULL),
(1271,'جمال آباد',672,'کفری',NULL),
(1272,'چشمه سید صفری',672,NULL,NULL),
(1273,'چوگیاه‎',672,'چوگیا، فرزانگان',NULL),
(1274,'حجت آباد',672,'شهدای محیط‌بان، شهید غلامی',NULL),
(1275,'حسن آباد',672,NULL,NULL),
(1276,'حومه شیراز',672,'باستان، تلاش غربی، شهدا زرهی، تلاش شرقی، کمربندی شیراز',NULL),
(1277,'دارالرحمه',672,'دارالرحمه ورودی یکم، دارالرحمه ورودی دوم، نواب صفوی',NULL),
(1278,'داریون',672,'تربرلابیشه، بردج، دیندارلو، تربرجعفری، داریان',NULL),
(1279,'دانشکده دامپزشکی شیراز',672,NULL,NULL),
(1280,'دانشکده کشاورزی دانشگاه شیراز',672,NULL,NULL),
(1281,'دانشکده موشکی امام صادق (ع)',672,NULL,NULL),
(1282,'دانشگاه شیراز',672,'نماز، جمهوری اسلامی',NULL),
(1283,'دروازه قران',672,'حافظ بیستم، قرآن، هفت تنان',NULL),
(1284,'دکتر حسابی',672,'شانزده/دو دکتر حسابی، دینکانی، فرمانداری، آدینه، صنایع',NULL),
(1285,'دلجو',672,'بیست شش ممیز دو، نصر غربی سی ام، بوستان سوم، نیک نژاد، فضیلت شمالی',NULL),
(1286,'دلگشا',672,'نارنجستان',NULL),
(1287,'دودمان',672,NULL,NULL),
(1288,'رازی',672,'انجوی امیری، پل دفاع مقدس، نرجس',NULL),
(1289,'راهنمایی',672,'تختی',NULL),
(1290,'ریاستی',672,'شش، قناعت پیشه سه، سرداران ششم، موعود جنوبی، ریاستی اول',NULL),
(1291,'سجادیه',672,'امیرکبیر چهل و هفتم، سبوکی هشتم، عصر ایران دوم، ابرار',NULL),
(1292,'سرو',672,'رحمت شصت و پنجم، احمدی جنوبی هشتم، احمدی جنوبی',NULL),
(1293,'سعدیه جنوبی',672,'بوستان، نارنجستان شصت و یکم، آبخوان غربی',NULL),
(1294,'سعدیه شمالی',672,'نیستان چهل و چهارم، نارنجستان شصت و هشتم',NULL),
(1295,'سفیرشمالی',672,'صفایی شمالی یکم، خجسته، رسالت، آفتاب، شهید صفایی شمالی',NULL),
(1296,'سلطان آباد',672,'خدادوست هفتم، خدادوست، خاتونک',NULL),
(1297,'سیاه سنگ',672,'محلاتی، بازارچه دروازه کازرون، نه دی، نمازی، حضرتی',NULL),
(1298,'شاپورجان',672,'شهید شاپورجانی',NULL),
(1299,'شاهجیان',672,'کدخدایی، فضیلت دوازدهم، شاهیجان غربی، فضیلت جنوبی',NULL),
(1300,'شاهچراغ',672,'بین الحرمین، زند چهل و هفتم، زند چهل و سوم، بازار زرگرها، احمدی',NULL),
(1301,'شهدای شهرک سعدی',672,'شهید وفایی سیزدهم، وفایی نوزدهم، آبخوان شرقی، شهید وفایی',NULL),
(1302,'شهرک استقلال',672,'جهاد، کشاورز، دانش، تلاش',NULL),
(1303,'شهرک امام حسن',672,NULL,NULL),
(1304,'شهرک برف فروشان',672,NULL,NULL),
(1305,'شهرک بهار',672,'شجاعی، مدرس هجدهم، غدیر، اسلامی، ایثار شمالی',NULL),
(1306,'شهرک بهشتی',672,'گلدشت حافظ، شهرک آرین',NULL),
(1307,'شهرک ترکان',672,'اتحاد بیست و سوم',NULL),
(1308,'شهرک دارایی',672,'شهید عبادت، قهرمانان',NULL),
(1309,'شهرک رضوان',672,'شهید رضایی',NULL),
(1310,'شهرک زینبیه',672,NULL,NULL),
(1311,'شهرک صادقیه',672,NULL,NULL),
(1312,'شهرک صدا و سیما',672,'سلحشور شمالی، هنر، آوا، جانبازان',NULL),
(1313,'شهرک صنعتی',672,NULL,NULL),
(1314,'شهرک صنعتی شیراز',672,'نوبنیاد، تولید، صنعت جنوبی، نوآوران، پژوهش شمالی',NULL),
(1315,'شهرک فرزانگان',672,'بلوار نارنج، میانرود',NULL),
(1316,'شهرک فرهنگیان',672,'رشد، فرزانگان، هویزه',NULL),
(1317,'شهرک قمشه',672,'کابل سازی، لامپ سازی',NULL),
(1318,'شهرک کوثر',672,'همت، دریانورد، بازرگان',NULL),
(1319,'شهرک گلدشت حافظ‎',672,'هاتف',NULL),
(1320,'شهرک گلدشت محمدی',672,'میرزای شیرازی غربی بیست و پنجم',NULL),
(1321,'شهرک گلشن',672,NULL,NULL),
(1322,'شهرک مطهری',672,'بلوار دولت',NULL),
(1323,'شهرک مفتح',672,'آیت‌الله حقیقت جنوبی، آرامی، ظریف، فدک نهم، فدک',NULL),
(1324,'شهرک مهدیه',672,'مهدیه، غفاری برشنه، فاخته دوم، فاخته یکم، مهندسین',NULL),
(1325,'شهرک نفت ۲',672,NULL,NULL),
(1326,'شهرک نیایش',672,NULL,NULL),
(1327,'شهرک ویلایی بهاران',672,NULL,NULL),
(1328,'شهرک یاس طلاییه',672,NULL,NULL),
(1329,'شیخ روزبهان',672,'بنفشه، ارغوان، شکوفه، پامچال، بهارستان غربی',NULL),
(1330,'شیمی گیاه',672,'شیمی گیاه سوم',NULL),
(1331,'صدا و سیما',672,NULL,NULL),
(1332,'صنایع الکترونیک',672,'میرزای شیرازی غربی، صنایع',NULL),
(1333,'طلاب',672,'لاله، طلاب، ریاستی، فیض، سرداران، فضیلت، پاییزان',NULL),
(1334,'ظفرآباد',672,NULL,NULL),
(1335,'عادل آباد',672,'بلوار صلح، روی سازی، میانرود، همایون، کاوه',NULL),
(1336,'علوم پزشکی',672,'دانش، جام جم، پارمین، پالیز، آپادانا',NULL),
(1337,'علی آباد',672,NULL,NULL),
(1338,'غدیر جنوبی',672,'سنگی، آبشار، بوستان، گلزار، رایحه',NULL),
(1339,'غدیر شمالی',672,'شهید زارعی، بامداد، سحر، یاسمن، علامه امینی',NULL),
(1340,'فاضل',672,'محبت، فاضل نهم، دانا',NULL),
(1341,'فخرآباد (دروازه کازرون)',672,'وصال',NULL),
(1342,'فرگاز',672,'نبی اکرم، دستغیب، بلوار صلح، سفیر جنوبی، فتح المبین، بلوار پاسارگاد',NULL),
(1343,'فرودگاه شهید دستغیب شیراز',672,'سلامی جنوبی، فرودگاه شیراز',NULL),
(1344,'فلکه گاز',672,NULL,NULL),
(1345,'قالیشویی',672,'باهنر جنوبی هجدهم، پرنیان، باهنر جنوبی چهارم، صفایی جنوبی، باهنر جنوبی ششم',NULL),
(1346,'قلات',672,'تقاطع شیراز و اصفهان، گلستان، امیر کبیر، حسینی الهاشمی',NULL),
(1347,'کرونی(خاتونک)',672,'فرعی کرونی، کرونی',NULL),
(1348,'کلاهدوز',672,'شهید کلاهدوز، کلاهدوز دهم، کلاهدوز ششم، فلاحی سوم، زرهی',NULL),
(1349,'کودیان',672,'آب پرده، قلات',NULL),
(1350,'کوزه گری',672,'ستاره، رضوان، ابوالفضل، لاوان',NULL),
(1351,'کوشک بیدک',672,'قره باغ، نیروگاه شیراز، تقاطع فسا و شیراز، سنجانک، دام شیراز',NULL),
(1352,'کوشک میدان',672,'کوشک میدان',NULL),
(1353,'کوهسار',672,NULL,NULL),
(1354,'کوهستان',672,NULL,NULL),
(1355,'کوی آزادگان',672,'رادفر چهارم، رادفر دوم',NULL),
(1356,'کوی وحدت',672,'کوی وحدت سوم',NULL),
(1357,'کیان آباد',672,'فرعی کرونی',NULL),
(1358,'گچی',672,'امام خمینی',NULL),
(1359,'گلستان',672,'کلستان',NULL),
(1360,'گل سرخ',672,'گل یخ غربی، شهید شیرودی',NULL),
(1361,'گود خزینه',672,'چهل مقام دوازدهم، چهل مقام دهم، عمادی',NULL),
(1362,'مبعث',672,'علیزاده، مطهری جنوبی هجدهم، گلچین شرقی، شهید جهان آرا، آقایی هجدهم',NULL),
(1363,'مجتمع شهید پرویزی',672,NULL,NULL),
(1364,'محمودآباد',672,NULL,NULL),
(1365,'مسکن مهر شیراز',672,NULL,NULL),
(1366,'منطقه هوایی شهید دوران',672,'محراب، بلوار مدرس، پودنک، بلوار فرصت شیرازی',NULL),
(1367,'منطقه ویژه اقتصادی',672,NULL,NULL),
(1368,'میدان قائم',672,NULL,NULL),
(1369,'میرزاکوچک خان',672,'رمضانی، کبار، صاحب الامری، میرزای شیرازی شرقی هفتم، شاهد',NULL),
(1370,'نجم آباد',672,'سیاخ دارنگان، ایمان جنوبی',NULL),
(1371,'نصر',672,'ماهر، والعصر، سایه، اسماعیلی ابهری، نصر غربی',NULL),
(1372,'نیستان',672,'وفایی دوم، تونل سعدی',NULL),
(1373,'وحدت',672,'بلوار مدرس، فضل آباد، پل غدیر',NULL),
(1374,'ویلاشهر',672,NULL,NULL),
(1375,'یخ سازی',672,'بلوار پاسداران، قدوسی شرقی، بلوار استقلال، ریشمک، ستارخان',NULL),
(1376,'آب آسیاب',927,NULL,NULL),
(1377,'آب و برق',927,'عاشوری، خوش انس',NULL),
(1378,'آتشگاه',927,NULL,NULL),
(1379,'احمد گوراب',927,NULL,NULL),
(1380,'استقامت ۱',927,'پژمان، استقامت',NULL),
(1381,'استقامت ۲',927,'رازی',NULL),
(1382,'امین الضرب',927,'فتحی، شهدا',NULL),
(1383,'بالاکویه',927,NULL,NULL),
(1384,'باهنر',927,'شهید مسافر',NULL),
(1385,'بیجارپس',927,NULL,NULL),
(1386,'پاره بیجار',927,'رزمندگان، امیرکبیر',NULL),
(1387,'پاستوریزه',927,NULL,NULL),
(1388,'پستک',927,NULL,NULL),
(1389,'پسیخان',927,'طرازکوه، پسویشه',NULL),
(1390,'پیله داربن',927,NULL,NULL),
(1391,'تازه آباد',927,'پل جانبازان، خرمشهر',NULL),
(1392,'ترمینال',927,'صنایع‌دستی گیل',NULL),
(1393,'جانبازان',927,'حاجی، تک ماسوله، پل جانبازان',NULL),
(1394,'جماران',927,'تقاطع زاده و سوم',NULL),
(1395,'جهاد',927,'سیزده آبان، بعثت',NULL),
(1396,'چله خانه',927,'دکتر حشمت، حافظ',NULL),
(1397,'حومه رشت',927,'گرفم، پاچکنار، گوراب سر، پیشه ور، مرزدشت، پلکو، کوی امام رضا، میشامندان، دارسازی',NULL),
(1398,'خبرنگار',927,NULL,NULL),
(1399,'خرسندی',927,NULL,NULL),
(1400,'خمیران زاهدان',927,'گذر فرخ، آزادگان',NULL),
(1401,'خواهر امام',927,'گذر خواهر امام',NULL),
(1402,'دباغیان',927,'توشیبا، پاسداران',NULL),
(1403,'دخانیات',927,NULL,NULL),
(1404,'دروازه لاکان',927,'شهرک فجر',NULL),
(1405,'دیلمان',927,'نماز، امام علی، اسپیلی، آسیابر',NULL),
(1406,'رودبارتان',927,'رسالت',NULL),
(1407,'سعدی (تختی)',927,'شهرداری، صیقلان، شهید انصاری، تقاطع تختی و شریعتی، تقاطع سعدی و پورنقاشیان، احسان بخش',NULL),
(1408,'شکار اسطلخ',927,NULL,NULL),
(1409,'شهرک آیت الله منتظری',927,'نیروی دریایی',NULL),
(1410,'شهرک احمد خمینی',927,NULL,NULL),
(1411,'شهرک الغدیر',927,NULL,NULL),
(1412,'شهرک پارس خزر',927,NULL,NULL),
(1413,'شهرک پردیسان',927,'یعقوب زاده',NULL),
(1414,'شهرک شهید رجایی',927,NULL,NULL),
(1415,'شهرک شهید عباسپور',927,NULL,NULL),
(1416,'شهرک شهید مفتح',927,NULL,NULL),
(1417,'شهرک صبا',927,'کوی چمران',NULL),
(1418,'شهرک صنعتی',927,NULL,NULL),
(1419,'شهرک قدس',927,'کارگر یکم، اتقیاء',NULL),
(1420,'صفاری',927,'هشتم دی، طالقانی',NULL),
(1421,'فخب',927,NULL,NULL),
(1422,'فرزانه',927,'ولیعصر',NULL),
(1423,'فرودگاه سردار جنگل رشت',927,NULL,NULL),
(1424,'کاکتوس',927,'توحید، گلایل',NULL),
(1425,'کوی امام رضا',927,'خرمشهر',NULL),
(1426,'کوی بیانی',927,'فرجام، فکوری',NULL),
(1427,'کوی جام جم',927,'شهید چمران',NULL),
(1428,'کوی طالقانی',927,'طالقانی، پاییزان',NULL),
(1429,'کوی عرفان',927,'خانجانی',NULL),
(1430,'کوی غلام نیا',927,'پروفسور سمیعی، کامرانیه',NULL),
(1431,'کوی فرهنگیان',927,NULL,NULL),
(1432,'کوی فکوری',927,'مهدی‌زاده، قربان زاده',NULL),
(1433,'کوی قدس',927,'امام علی',NULL),
(1434,'کوی مهر',927,'ولایت',NULL),
(1435,'کوی یخ',927,'عرفان یکم، عرفان یازدهم',NULL),
(1436,'گلزاران',927,'شهید قلیپور، شهرک فرهنگیان',NULL),
(1437,'گیل',927,NULL,NULL),
(1438,'لاکان',927,'فلک ده، سقالکسار، آقاسیدشریف، سلکی سر، ویشکاماتیر، تخسم',NULL),
(1439,'لاکان شهر',927,'هوشنگ مرادی',NULL),
(1440,'نامجو',927,'فلکه گاز',NULL),
(1441,'نخودچر',927,'تندگویان',NULL),
(1442,'نیکمرام',927,'معلم',NULL),
(1443,'هلال احمر',927,NULL,NULL),
(1444,'ولکس',927,'هنرپرور',NULL),
(1445,'آبادگران',451,'بهارستان، ارغوان، رضاشهر، نماز ۲۷',NULL),
(1446,'آپارتمان های مرتفع',451,'بوعلی، فردوسی',NULL),
(1447,'آیت الله کاشانی',451,'هاشمی نژاد بیست و چهار، کاشانی چهل و هفت، شهید کامیاب چهل و شش، هاشمی نژاد، کاشانی سی و هشتم',NULL),
(1448,'ابرغن',451,'امرغان',NULL),
(1449,'ادیب نیشابوری (شهرک غرب)',451,'ادیب بیست و نه، امامیه شصت و پنج، ادیب سی و دو، حجاب شصت و پنج، دکترحسابی پنجاه و سه',NULL),
(1450,'ارمغان',451,'ارمغان سوم',NULL),
(1451,'اروند (کشف)',451,'کشف، جانباز هفتم',NULL),
(1452,'استاد یوسفی (شهرک غرب)',451,'تقاطع سی/یک و ام، شاهد هفتاد و سه، حجاب بیست و دو، امامیه، مادر',NULL),
(1453,'اسماعیل آباد',451,'توس صد و بیست و یکم',NULL),
(1454,'اسماعیل آباد (سپاد)',451,NULL,NULL),
(1455,'امام رضا (ع)',451,'امام رضا',NULL),
(1456,'امامیه (شهرک غرب)',451,'امامیه شصت و ششم، امامیه، حسابی شمالی سی و دو/چهار، امامیه شصت و هشتم، شهید فلاحی',NULL),
(1457,'امیر',451,'خیام، ولیعصر، امیر، کشاورز، توس، ذوالفقار، شقایق، جانباز',NULL),
(1458,'امیر آباد',451,'امیر اباد بیست و دوم، بصیرت، حر یک ممیز سه، طب عارف یکم',NULL),
(1459,'امیر المومنین',451,'شفیعی چهل و دو، شهید یعقوبی بیست ودوم، شفیعی پنجاه، امام رضا یکم، فلکه دوم گلشهر',NULL),
(1460,'امین آباد',451,'توس صد و هفتاد و ششم، توس صد و شصت و یک، توس صد و شصت و پنجم',NULL),
(1461,'انبارنفت',451,NULL,NULL),
(1462,'باغستان',451,NULL,NULL),
(1463,'باغ فراگرد',451,NULL,NULL),
(1464,'بالا خیابان',451,'خیابان شیرازی',NULL),
(1465,'بهار',451,NULL,NULL),
(1466,'بهشت',451,'پاستور، قائم، کلاهدوز یکم، کفایی، احمد آباد',NULL),
(1467,'پادگان شهید برونسی',451,NULL,NULL),
(1468,'پارک کوهستان',451,NULL,NULL),
(1469,'پایگاه شکاری',451,NULL,NULL),
(1470,'پایین خیابان',451,'آصفی، طبرسی هفده، نواب صفوی هشت، امر به معروف، طبرسی جنوبی',NULL),
(1471,'پرکندآباد',451,NULL,NULL),
(1472,'پنجتن',451,'پنجتن هشتاد و پنج+یعقوبی، محسن زاده، پنجتن چهل و پنج، پنج تن پنجاه و پنج، پنج تن',NULL),
(1473,'تبادکان',451,'کارخانه سیمان، چای دره، خوش هوا، کشمیری هشتاد و هفت، فارمد',NULL),
(1474,'تربیت (صدف)',451,'دانشجو، وکیل آباد، معلم ۶۳',NULL),
(1475,'ترمینال',451,NULL,NULL),
(1476,'توس (بلوار توس)',451,'امام هادی، خادم الشریعه، حجت، حشمتی، امین، آتشکار، آزادی ۹۳، بصیر',NULL),
(1477,'توس فردوسی',451,NULL,NULL),
(1478,'جاهد شهر',451,'رحمانیه، الهیه، بوستان',NULL),
(1479,'جلالیه',451,'چمن، شیرودی',NULL),
(1480,'جوادیه',451,'حرم مطهر',NULL),
(1481,'چاهشک',451,'پیامبر اعظم',NULL),
(1482,'چهاربرج',451,'شاهنامه شصت و هشتم، شاهنامه شصت و یک، سهراب، شاهنامه هفتاد و ششم',NULL),
(1483,'چهارچشمه',451,'کوثر جنوبی، نیاوران، بهاران',NULL),
(1484,'حجاب (شهرک غرب)',451,'حجاب هشتاد و نهم، عفاف، حجاب هفتاد و پنج/پنج، رستگاری، حجاب',NULL),
(1485,'حرم مطهر رضوی',451,'امام رضا، طبرسی',NULL),
(1486,'حسابی جنوبی (شهرک غرب)',451,'شریعتی شصت/دو، دکتر حسابی جنوبی، شریعتی، شاهد دهم، شاهد',NULL),
(1487,'حضرت حجت',451,'بلوار توس',NULL),
(1488,'حیدرآباد',451,'طبرسی جنوبی چهل و شش، المهدی، شیخ صدوق پانزدهم، طبرسی پنجاه و دوم، مقداد',NULL),
(1489,'خاتم الانبیا',451,'حرعاملی هفتاد و ششم',NULL),
(1490,'خرم آباد',451,NULL,NULL),
(1491,'خرمشهر',451,'امام رضا',NULL),
(1492,'خلق آباد سفلی',451,NULL,NULL),
(1493,'خین عرب',451,NULL,NULL),
(1494,'درابد امام',451,NULL,NULL),
(1495,'درزآب',451,'ماریان، دزق، امرودک، گوارشک',NULL),
(1496,'دریادل',451,'کاشانی پنجم، شهید کامیاب، کامیاب ده، کامیاب بیست و دوم، کامیاب چهارده',NULL),
(1497,'ده دی',451,'امام خمینی، رازی، آخوند خراسانی',NULL),
(1498,'دهشک',451,'سرآسیاب',NULL),
(1499,'دوست آباد',451,'توس صد و چهل و شش، توس صد و پنجاه، توس صد و هفدهم، توس صد و چهل و دوم، توس صد و نهم',NULL),
(1500,'رده',451,'طبرسی، میثم',NULL),
(1501,'رستگار',451,'خیام، موسوی قوچانی، ابوطالب، قائم، رستگار مقدم',NULL),
(1502,'زکریا',451,NULL,NULL),
(1503,'زمانه',451,'جانباز ششم، جانباز دهم',NULL),
(1504,'زمرد',451,'نگین',NULL),
(1505,'زیبا شهر',451,'امامت شصت و دو، امامت شصت و چهار، امامت پنجاه و هشت، امامت هفتادم، امامت چهل و پنج',NULL),
(1506,'زیرکن',451,NULL,NULL),
(1507,'سازمان آب',451,'هفت خان، سعدی',NULL),
(1508,'سجاد شهر',451,'بزرگمهر، گلریز، گویا، یاسمن، اقاقیا، نیلوفر، بنفشه، میلاد',NULL),
(1509,'سراب',451,'دانشگاه، امام خمینی',NULL),
(1510,'سرافرازان',451,'نخل، رهایی، زیتون، نارنج، آرمان، خسروی، دلاوران ۲۰، پیروزی ۳۰',NULL),
(1511,'سعد آباد',451,'عطار، مجد، توحید، منوچهری، تربیت، کفاش، آبکوه، خیابان صاحب الزمان',NULL),
(1512,'سمزقند',451,'راه آهن',NULL),
(1513,'سید رضی',451,'سید رضی چهل و چهارم، معلم سی و سه، معلم بیست و هفت، سید رضی سی و ششم، جلال آل احمد',NULL),
(1514,'سیلو',451,'طبرسی سی و هشتم',NULL),
(1515,'شاهد (شهرک غرب)',451,'شاهد پنجاه و پنجم، شاهد هفده، استاد یوسفی، امام حسن، شاهد پنجاه و نه/دو',NULL),
(1516,'شایه',451,'کامجو نه',NULL),
(1517,'شترک',451,'ستایش پانزده',NULL),
(1518,'شریف',451,'آموزگار، وکیل آباد',NULL),
(1519,'شمس آباد',451,'بعثت دوم، بعثت چهارم',NULL),
(1520,'شهرآباد',451,NULL,NULL),
(1521,'شهرک امام سجاد',451,NULL,NULL),
(1522,'شهرک امام هادی (شهرک غرب)',451,'پیامبر اعظم بیست ونهم، پیامبر اعظم نهم، امام هادی، خادم الشریعه، معراج',NULL),
(1523,'شهرک بهارستان',451,'سپاه، سیدی، مزدوری',NULL),
(1524,'شهرک رازی (شهرک غرب)',451,'حجاب، مشکینی، بهورز، یوسفیه، نهضت، میعاد، مروارید، رازی',NULL),
(1525,'شهرک شهید باهنر',451,'حر هشتاد و چهارم، حر چهل و یکم، حرنود و دوم، حر نودم',NULL),
(1526,'شهرک صنعتی توس',451,'تلاش شمالی، حسن آباد، مدرس، آزادراه مشهد',NULL),
(1527,'شهرک صنعتی مشهد',451,'کوشش',NULL),
(1528,'شهرک لشکر (شهرک غرب)',451,'فلاحی هشتم، فلاحی چهارده، هاشمی رفسنجانی بیست و یکم، هاشمی مهنه، فلاحی سی و هشت',NULL),
(1529,'شهرک مطهری',451,NULL,NULL),
(1530,'شهرک مهر آباد',451,'کرامت، عباسپور، مهرآباد، بابانظر هشتاد و ششم، مفتح شرقی',NULL),
(1531,'شهرک مهرگان',451,'عترت، امام رضا بیست و یک، امام رضا بیست و دو، امام رضا بیست و چهار',NULL),
(1532,'شهید احمدی روشن',451,'کشمیرییک، کشمیری نوزدهم، کشمیری، کشمیری ششم، کشمیری هفت',NULL),
(1533,'شهید بصیر',451,'بصیر، انفرادی',NULL),
(1534,'شهید بهشتی',451,'لشکر ثامن الائمه، بهشتی چهل و دوم، جهان آرا، نامجو دوم، شهید نامجو',NULL),
(1535,'شهید جنگی',451,'جنگی سیزده، توس نود و شش، توس صد و چهار',NULL),
(1536,'شهید رضوی',451,'جلال آل احمد شصت و چهار، سید رضی پنجاه و هفت، جلال آل احمد هفتاد، امام علی، جلال آل احمد شصت و دو',NULL),
(1537,'شهید شهریاری',451,'قرقی',NULL),
(1538,'شهید علی محمدی',451,'شهید کشمیری چهل، شهید کشمیری چهل و هفت',NULL),
(1539,'شهید فرامرز عباسی',451,'رسالت، بهاران، یاس، بنفشه، میلاد، حر، خیابان مهدی، تعاون',NULL),
(1540,'شهید مطهری',451,'کریمی، ابوطالب، موسوی قوچانی، شیشه چی، حسین باشی، هجرت، نکاح، حر عاملی',NULL),
(1541,'شهید هاشمی نژاد',451,'هاشمی نژاد نهم، هاشمی نژاد یازدهم، کاشانی بیست و دو، بهجت هشت، شهدا',NULL),
(1542,'شیرحصار',451,'طبرسی شمالی',NULL),
(1543,'صداقیه',451,NULL,NULL),
(1544,'صیدآباد',451,'الزهرا',NULL),
(1545,'طلاب',451,'وحید، ایثار، طبرسی، ابوذر، تلگرد، علامه طباطبایی',NULL),
(1546,'عبادی',451,'حسین باشی، مجلسی، راه آهن، موحدین',NULL),
(1547,'علی آباد',451,'تقاطع سیمان و کشمیری',NULL),
(1548,'فتح المبین',451,'موسوی قوچانی چهارده، حر عاملی شصت و پنج، شفا، شهید قرنی، حر عاملی',NULL),
(1549,'فرخد',451,NULL,NULL),
(1550,'فردوسی',451,'مهدی سه، ثمانه، ثمانه اول، جانباز دوم، مهدی',NULL),
(1551,'فرهنگیان (شهرک غرب)',451,'فلاحی نه، حسابی شمالی سیزده، فلاحی بیست وهفتم، فلاحی سیزده، فلاحی یکم',NULL),
(1552,'فریزی',451,NULL,NULL),
(1553,'قائم',451,'سلمان فارسی پنج، قائم بیست و پنج، رسالت شصت و هشت، میرزایی دوازده، رسالت شصت و چهار',NULL),
(1554,'كنويست',451,'فیض آباد، هندل آباد، تبادکان، برزش آباد، قاسم آباد',NULL),
(1555,'کارده',451,'مارشک',NULL),
(1556,'کاظم آباد',451,NULL,NULL),
(1557,'کاظم آباد پنجشنبه',451,'کاظم آباد',NULL),
(1558,'کریم آباد',451,'عباس آباد',NULL),
(1559,'کشف',451,'جانباز هفتم',NULL),
(1560,'کلاته برفی',451,'توس صد و هشتاد و پنج، شاهنامه سی و پنجم، توس صد و هشتاد و هفت، شاهنامه هجدهم، قدیم قوچان',NULL),
(1561,'کلاته تیموری',451,NULL,NULL),
(1562,'کلاکوب',451,NULL,NULL),
(1563,'کوثر',451,'هاشمیه، لاله، فرشته، گلدیس، ارشاد',NULL),
(1564,'کوشک مهدی',451,NULL,NULL),
(1565,'کوی المهدی',451,'سیدی، قائم، کوشش، بولوار صبا، شهید دایی، خلج',NULL),
(1566,'کوی دروی',451,'رسالت',NULL),
(1567,'کوی راد',451,'وحدت بیست و یک، نواب صفوی دوازده، وحدت بیست و یکم، وحدت یازده، نواب صفوی',NULL),
(1568,'کوی سیدی',451,'سحر، سپاه، کوی مهدی، خلج، بولوار صبا، شهید دایی',NULL),
(1569,'کوی ولیعصر',451,'ریاضی چهل و نهم، خلج، خلج سی و پنج + ریاضی چهل و چهار، ریاضی پنجاه و هفت، کمربند سبز',NULL),
(1570,'گرجی علیا',451,'گرجی دو، گرجی هفدهم، گرجی',NULL),
(1571,'گلبرگ',451,'ابوطالب سی و شش، ابوطالب بیست و هشت، حرعاملی پنجاه و سه، عبدالمطلب چهل و چهارم، ابوطالب',NULL),
(1572,'گلبرگ شمالی',451,'ایثارگران، عبدالمطلب، موسوی قوچانی، هدایت ۳۵، حر عاملی، پردیس',NULL),
(1573,'گنبدواز',451,NULL,NULL),
(1574,'لقمانی',451,NULL,NULL),
(1575,'لک لک',451,NULL,NULL),
(1576,'مشکینی (شهرک غرب)',451,'مشکینی نوزدهم، اندیشه هفتاد و نهم، پیامبراعظم هیجدهم، شاهد شصت و شش/هشت، اندیشه هفتاد و یک/یک',NULL),
(1577,'مشهدقلی',451,'عبدی، علیزاده',NULL),
(1578,'مصلی (کارمندان اول)',451,'چمن شصت و دوم، مصلی هشتم، چمن پنجاه و ششم، مصلی، شهدای فاطمیون',NULL),
(1579,'مقصود آباد',451,NULL,NULL),
(1580,'ملک‌آباد',451,'فرهاد، نسترن، فلسطین، قدس، بزرگمهر، گویا، هوشیار',NULL),
(1581,'منزل آباد',451,'بهشت یک، خاکی منزل آباد',NULL),
(1582,'مهدی آباد (بلوار توس)',451,'بلوار توس',NULL),
(1583,'میان ولایت',451,'شاهنامه چهاردهم، کورده، ناظریه، ساغروان، چهارفصل',NULL),
(1584,'میعاد (شهرک غرب)',451,'میعاد هفتم، آزاده هفتم، میعاد نهم، شهید فلاحی دو/دو، خلیج فارس',NULL),
(1585,'نرگس (شهرک غرب)',451,'رفیعی چهارده، شریعتی هفتاد و دو، شهید رفیعی',NULL),
(1586,'نظام دوست',451,'طبرسی شمالی ده، سوختانلو، نظام دوست بیست و چهارم، شهید نظام دوست، طبرسی شمالی',NULL),
(1587,'نکاح',451,'رئوف، آرام حائری، شهید کریمی، عبدالمطلب سی/دو، کریمی پانزدهم',NULL),
(1588,'نوچاه',451,NULL,NULL),
(1589,'نوده',451,'نجف هشت + وطن خواه، توس شصت و هفت، توس شصت و یک، نجف، توس شصت و سه',NULL),
(1590,'نوید',451,'توس، خین عرب، چراغچی ۴۹',NULL),
(1591,'نیروی هوایی',451,'برکپور، هاشمیه، نسترن، هفت تیر، نوزده بهمن',NULL),
(1592,'هدایت',451,'هدایت ۳۵',NULL),
(1593,'هفت تیر (آب و برق)',451,'پیروزی شصت و چهارم، هفت تیر بیست و سه ممیز یک، حافظ، صیاد شیرازی بیست و سه، هفت تیر',NULL),
(1594,'هفت تیر (حافظ)',451,'شقایق، گلشن، ارشاد، ویلا، صیاد شیرازی، صابر، فکوری ۱۱، وکیل آباد',NULL),
(1595,'هفت تیر (نه دره)',451,'شقایق، صیاد شیرازی چهل و هشت، صیاد شیرازی شصت و پنج، شیرازی پنجم، فکوری نهم',NULL),
(1596,'هفده شهریور',451,'پروین اعتصامی، شیرودی، کوشش، عنصری',NULL),
(1597,'همت آباد',451,'امام خمینی بیست و هشت، امام خمینی، طالقانی، رسالت صد و سی، رسالت صد و بیستم',NULL),
(1598,'هنرستان',451,'گلشن، هاشمیه، سامانیه، هفت تیر، ارشاد، صارمی ۳۶، تابان',NULL),
(1599,'هنرور',451,'شفا، ابوطالب',NULL),
(1600,'وحید',451,'وحید یازده، وحید بیست و سه، وحید نوزدهم، وحید بیست و یک، وحید پانزدهم',NULL),
(1601,'ولیعصر (شهرک غرب)',451,'شریعتی بیست و هشتم، امامیه پانزدهم، شریعتی چهل و ششم، امامیه هفتم، امام علی',NULL),
(1602,'ویلاشهر',451,'امام رضا نهم، امام رضا بیست و هشتم، امام رضا شانزده، امام رضا پنجم، امام رضا هفدهم',NULL),
(1603,'یاس',451,'شهید حسین نژاد، ابوطالب چهل و نه، شهید محمد زاده، ابوطالب',NULL),
(1604,'باغون آباد',451,'پیامبر اعظم نود و یکم، باغون آباد، پیامبراعظم صد و یکم',NULL),
(1605,'یوسفیه (شهرک غرب)',451,'یوسفیه نهم، یوسفیه، نهضت، شریعتی هفتاد و پنجم، هاشمی رفسنجانی',NULL),
(1606,'آتشگاه',132,'تقاطع برغان و آتشگاه، برغان',NULL),
(1607,'آسیاب برجی',132,'موسیوند، فهمیده',NULL),
(1608,'اتمسفر',132,'جهان نما، لشگری',NULL),
(1609,'استاندارد',132,'بهارستان، راه آهن، دودانگه، تاکسیرانی، صدوقی',NULL),
(1610,'المهدی',132,'هشت متری دوم، امام زاده محمد',NULL),
(1611,'انبار مپنا',132,NULL,NULL),
(1612,'بازار آهن',132,NULL,NULL),
(1613,'بازار مصالح ساختمانی',132,NULL,NULL),
(1614,'باغ سیب',132,'رسولی، امام خمینی',NULL),
(1615,'بنیاد',132,'شهرک یاس، شاهین ویلا، حصارک',NULL),
(1616,'بهشت سکینه',132,'شهدا، کمال‌شهر',NULL),
(1617,'بیسیم',132,NULL,NULL),
(1618,'بیلقان',132,'آزادراه شهدای البرز، امیر کبیر',NULL),
(1619,'پارک علم و فناوری البرز',132,NULL,NULL),
(1620,'ترمینال کلانتری',132,NULL,NULL),
(1621,'چمران',132,'مدرس، تهران، امام حسین، حافظ',NULL),
(1622,'چنارک',132,NULL,NULL),
(1623,'حاجی آباد',132,'مدنی، ابوعلی سینا، جهان فرهنگ، شکوفه، بهار',NULL),
(1624,'حسن آباد',132,'کوهپایه، بوعلی',NULL),
(1625,'حسین آباد (اکبر آباد)',132,'منبع آب',NULL),
(1626,'حصار',132,'خط یک حصار، شورا',NULL),
(1627,'حصار سرجوب',132,'طالقانی، خط سه حصار',NULL),
(1628,'حصارک بالا',132,'ایران زمین، المهدی، شهرک رازی، پیشاهنگی، برزنت، گلشهر، انقلاب، لاله',NULL),
(1629,'حصارک پایین',132,'گلستان حصارک، انقلاب، فروردین، مالک اشتر، حصارک',NULL),
(1630,'خلج آباد',132,'مطهری',NULL),
(1631,'دانشکده علوم پزشکی البرز',132,NULL,NULL),
(1632,'دانشگاه آزاد',132,NULL,NULL),
(1633,'دانشگاه پیام نور',132,NULL,NULL),
(1634,'دانشگاه خوارزمی',132,'خوارزمی',NULL),
(1635,'دانشگاه هنر تهران (پردیس کرج)',132,NULL,NULL),
(1636,'رباط ماشین',132,NULL,NULL),
(1637,'ساسانی (قلمستان)',132,'چمران، قلمستان، مصباح، فردوسی، استقلال',NULL),
(1638,'سیاه کلان',132,NULL,NULL),
(1639,'سی متری صنعتکاران',132,NULL,NULL),
(1640,'شهر صنعتی',132,'کامیون داران، تقاطع کرج و فهمیده',NULL),
(1641,'شهرک احمدیه‎',132,'احمدیه، قطعات فولادی، شریعتی، آزادراه شهید فهمیده',NULL),
(1642,'شهرک البرز ۳',132,NULL,NULL),
(1643,'شهرک الهیه',132,NULL,NULL),
(1644,'شهرک امام رضا (ع)',132,'معلم، فرهنگ',NULL),
(1645,'شهرک امیر المومنین',132,NULL,NULL),
(1646,'شهرک بهداری',132,NULL,NULL),
(1647,'شهرک بیدارچشمه',132,NULL,NULL),
(1648,'شهرک پردیسان',132,'ایرانی',NULL),
(1649,'شهرک جهازیها',132,NULL,NULL),
(1650,'شهرک جهان آرا',132,'جهان آرا، شهرداری',NULL),
(1651,'شهرک خاتم النبیا',132,NULL,NULL),
(1652,'شهرک دریا',132,'امام زاده طاهر',NULL),
(1653,'شهرک رازی (بنیاد)',132,'بیست و دوم بهمن جنوبی',NULL),
(1654,'شهرک رازی (حصارک)',132,'حصارک',NULL),
(1655,'شهرک رضوانیه',132,'ثمره، تقاطع کرج و رضوانیه، رضوانیه',NULL),
(1656,'شهرک سپهر',132,'گلها، انقلاب شمالی',NULL),
(1657,'شهرک شهرداری',132,NULL,NULL),
(1658,'شهرک شهید احسانی نژاد',132,NULL,NULL),
(1659,'شهرک شیخ سعدی',132,'سراج',NULL),
(1660,'شهرک صدف',132,NULL,NULL),
(1661,'شهرک صنعتی بهارستان',132,NULL,NULL),
(1662,'شهرک صنعتی بهارستان فاز ۲',132,NULL,NULL),
(1663,'شهرک طالقانی',132,NULL,NULL),
(1664,'شهرک علی ابن ابیطالب (کوثر)',132,NULL,NULL),
(1665,'شهرک فرهنگیان',132,'شهرک امام رضا، بلوار تعاون',NULL),
(1666,'شهرک کوثر',132,NULL,NULL),
(1667,'شهرک کیوانیه(معراج)',132,NULL,NULL),
(1668,'شهرک لاله',132,'گلستان حصارک، انقلاب، فروردین، مالک اشتر، حصارک',NULL),
(1669,'شهرک مترو',132,'سوسن شمالی',NULL),
(1670,'شهرک ولیعصر',132,'چهارصد دستگاه، دانش آموز، پروین اعتصامی، بسیج، علامه جعفری',NULL),
(1671,'شهرک ویلایی ۳۲ دستگاه',132,NULL,NULL),
(1672,'شهرک یاس جنوبی',132,'شهرک گلها، کوثر، گلسار',NULL),
(1673,'شهرک یاس شمالی',132,'شهرک یاس',NULL),
(1674,'شیخ آباد',132,'کامیونداران، کوی گلها، استاندارد',NULL),
(1675,'فاز ۱ مهرشهر',132,'بلوار ارم، بلوار شهرداری، بلوار دانش، شبنم، بنفشه، افشار، نسترن، حسین آباد',NULL),
(1676,'فاز ۲ مهرشهر',132,'بلوار شهرداری، بلوار ارم، پنجم شرقی',NULL),
(1677,'فاز ۳ گوهردشت',132,'شهرداری، اول اوقافی، مصطفی خمینی جنوبی، انقلاب، توحید',NULL),
(1678,'فاز ۳ مهرشهر',132,'میلاد، بلوار شهرداری، بلوار ارم، بوستان، گلستان، کوی مهر',NULL),
(1679,'فاز ۴ مهرشهر',132,'گلستان، سلمان فارسی، حسین آباد، لادن، مهرویلا، گلها',NULL),
(1680,'فاز ۵ مهرشهر',132,'سلمان فارسی',NULL),
(1681,'کارخانه قند',132,'فدایی، پناهی',NULL),
(1682,'کلاک پایین',132,'خلج، ویلا جنوبی، افشار، میرالی، لشگری',NULL),
(1683,'کوی ایثار',132,'بسیج غربی',NULL),
(1684,'کوی بعثت',132,'بعثت هشتم',NULL),
(1685,'کوی گلها',132,'گلهای یکم، المهدی',NULL),
(1686,'لشکر ده سید الشهدا',132,'اصناف',NULL),
(1687,'مجتمع صنفی صنعتی',132,'نارون نهم، ذوب آهن',NULL),
(1688,'محمد آباد',132,'تقاطع کرج و نبوت، نبوت',NULL),
(1689,'مرکز آموزشی شهید مدرس',132,NULL,NULL),
(1690,'مرکز تحقیقات البرز',132,NULL,NULL),
(1691,'مطهری',132,'مسلم ابن عقیل شرقی، ابوذر شمالی، ابوذر جنوبی، نبوت، ملاصدرا',NULL),
(1692,'منطقه ویژه اقتصادی پیام',132,NULL,NULL),
(1693,'مهرویلا جنوبی',132,'رودکی غربی، انوشیروان غربی، سهروردی، گلشهر، درختی، بزرگمهر شرقی، حافظ، ارغوان شرقی',NULL),
(1694,'مهرویلا شمالی',132,'رودکی شرقی، ابن سینا، خیام شرقی، پارسیان میدان مادر، دانش آموز',NULL),
(1695,'میدان میوه و تره بار مرکزی',132,'کوی دوستان، آب و خاک، مهندسی زراعی، میوه و تره بار مرکزی کرج',NULL),
(1696,'ندامتگاه کرج (قزلحصار)',132,NULL,NULL),
(1697,'نوروزآباد',132,'کوی دوستان، آب و خاک، مهندسی زراعی، میوه و تره بار مرکزی کرج',NULL),
(1698,'هلجرد',132,NULL,NULL),
(1699,'آموزشگاه شهید بهشتی',29,NULL,NULL),
(1700,'آهنگران',29,'باهنر، فروغی، رسالت، امام خمینی، بابک، ابوریحان، دروازه تهران، پنج رمضان',NULL),
(1701,'ارزنان',29,'شهرک امام حسین',NULL),
(1702,'اشکاوند',29,NULL,NULL),
(1703,'اصفهانک',29,'یخچال، ازادی',NULL),
(1704,'اطشاران',29,NULL,NULL),
(1705,'الهیه',29,'گل رز، جوان، آل بویه جنوبی، بعثت، برازنده',NULL),
(1706,'امامزاده اسماعیل',29,'هاتف',NULL),
(1707,'امیرعرب',29,'بهاران',NULL),
(1708,'باب الدشت',29,'بابلدشت، مدرس',NULL),
(1709,'بابوکان جنوبی',29,'پروفسور میردامادی، شهدای بابوکان',NULL),
(1710,'باغ کاران',29,'بزرگمهر، پل بزرگمهر',NULL),
(1711,'باغ گلها',29,'شریف واقفی، بزرگمهر، ۲۲ بهمن، فرهنگیان، علامه امینی غربی',NULL),
(1712,'باغ نگاره',29,'هفت دست، فیض',NULL),
(1713,'بختیاردشت (شهرک پرتو)',29,'بیست و ششم، سی و چهارم، گچ، کوی پرتو، محمودآباد',NULL),
(1714,'براآن شمالی',29,'کوهان، فساران، دستجاه، برسیان، منشیان',NULL),
(1715,'برزان',29,'شهید رضایی',NULL),
(1716,'بهارانچی',29,'شهید حجازی، آتشگاه',NULL),
(1717,'بهارستان (مخابرات)',29,'عارف، بهارستان شرقی، عادل پور، مخابرات',NULL),
(1718,'بوستان آینه خانه',29,'فردوسی، نظر شرقی',NULL),
(1719,'بوستان زاینده رود',29,'ارغوانیه',NULL),
(1720,'بوستان کوهستانی صفه',29,NULL,NULL),
(1721,'بوستان ناژوان',29,'کشاورزی، کشاورز',NULL),
(1722,'بیمارستان خانواده',29,NULL,NULL),
(1723,'پارک ایثارگران',29,'آبشار اول',NULL),
(1724,'پارک خبرنگار',29,'آبشار',NULL),
(1725,'پارک سلمان فارسی',29,'سلمان فارسی، مشتاق',NULL),
(1726,'پارک مشتاق',29,'باغ مشهد، ارغوانیه، مهران، بازارچه، جی شیر، لاله، مهرآباد، سجاد',NULL),
(1727,'پروین',29,'حکیم سنایی، میرزا نصیر، عسگریه دوم، معراج، آل خجند',NULL),
(1728,'پل شریعتی',29,NULL,NULL),
(1729,'پوریای ولی',29,'مولوی، اشراق',NULL),
(1730,'تصفیه خانه فاضلاب',29,'شهید قوچانی',NULL),
(1731,'توپخانه ارتش',29,NULL,NULL),
(1732,'جامی',29,NULL,NULL),
(1733,'جاوان',29,'کهندژ',NULL),
(1734,'جلالیه',29,'رزمندگان، خانه اصفهان، رباط، ملک شهر',NULL),
(1735,'جنیران (لادان)',29,'قدس',NULL),
(1736,'جوزدان الیادران',29,'کهندژ، خرم، خیام',NULL),
(1737,'جویباره',29,'سروش، عسگریه، صغیر',NULL),
(1738,'چشمه باقرخان',29,'لاهور',NULL),
(1739,'حصه جنوبی',29,'رئیسی، شهید خزایی، شش راه',NULL),
(1740,'حصه شمالی',29,'باهنر',NULL),
(1741,'خلیل آباد',29,'پردیس، فردوس، کوثر، بازارچه، نیرو',NULL),
(1742,'خواجه عمید',29,'صباحی، شهروند',NULL),
(1743,'خوراسگان',29,'علوی، تقاطع جی و شریعتی، شریعتی، اباذر',NULL),
(1744,'دانشگاه اصفهان',29,'حکیم نظامی، کوی بهار، ارتش، دروازه شیراز، چهار باغ بالا، شیخ صدوق، هزارجریب، مرداویج',NULL),
(1745,'دانشگاه افسری امیرالمومنین',29,NULL,NULL),
(1746,'درب سیبه علیا',29,'یخچال',NULL),
(1747,'درب کوشک',29,'میرداماد، اردیبهشت شمالی، مسجد سید',NULL),
(1748,'راه آهن',29,'کاج، ورودی پارکینگ سیتی سنتر',NULL),
(1749,'رکن الدوله شرقی',29,'کوثر، رکن الدوله، نیرو',NULL),
(1750,'رکن الدوله غربی',29,NULL,NULL),
(1751,'زاجان',29,'آتشگاه، اتشگاه، نبوی منش، شهدا',NULL),
(1752,'زیار',29,'برکان، هرمدان، شیدان، پیله وران، روران',NULL),
(1753,'سرتاوه',29,'مجلسی، صاحب الزمان',NULL),
(1754,'سرچشمه',29,'باغ سهیل، ادیب، دردشت، سروش، ابن سینا',NULL),
(1755,'سرشبادران',29,'سروش بادران، شهید بهشتی، جوزدان، زردنجان جی، زردنجان',NULL),
(1756,'سروستان',29,'سپیده کاشانی، طیب، تالار، جی، احمد آباد',NULL),
(1757,'سمسور',29,NULL,NULL),
(1758,'سنبلستان',29,'دروازه دولت',NULL),
(1759,'شاه پسند',29,'برازنده، گلها',NULL),
(1760,'شاهد',29,'لاله جنوبی، مولوی',NULL),
(1761,'شاهزاده ابراهیم',29,'شیخ بهایی، اردیبهشت، مطهری، عباس آباد',NULL),
(1762,'شمس آباد',29,'شیخ فائض، ردانی پور',NULL),
(1763,'شهرک آزمایش',29,NULL,NULL),
(1764,'شهرک امام خمینی',29,'شاکر، فلکه تاکسیرانی',NULL),
(1765,'شهرک امام زمان',29,'هدایت جنوبی، هدایت شمالی',NULL),
(1766,'شهرک پارسیان',29,NULL,NULL),
(1767,'شهرک سلامت',29,'فروغی، سپهر',NULL),
(1768,'شهرک شهید حاج میرزایی',29,NULL,NULL),
(1769,'شهرک صنعتی امیرکبیر (شاپور جدید)',29,'دانش، دوازده بهمن، عطاالملک، باباگلی، مشیرالدوله',NULL),
(1770,'شهرک صنعتی جی',29,'جلادران، مزرعه گورت، حتم آباد، جیلان آباد، امام خمینی',NULL),
(1771,'شهرک صنعتی مولانا',29,NULL,NULL),
(1772,'شهرک قدس',29,'باغ تمیزی، عاشق آباد، بهارستان غربی',NULL),
(1773,'شهرک گل نرگس',29,NULL,NULL),
(1774,'شهید رجایی',29,'رجایی، اریسون',NULL),
(1775,'شیخ اشراق',29,'برازنده، ایمان، آل محمد، گلستان، یکتا، اتحاد، بعثت، لاله',NULL),
(1776,'شیخ طوسی',29,'حکیم اسدی، اوحدی، انقلاب، رضاییان، شیخ طوسی غربی',NULL),
(1777,'صائب',29,'خیام، مقداد، صائب، آتش، ناژوان، کسری، مارنان',NULL),
(1778,'طاحونه',29,'امام رضا',NULL),
(1779,'عطار نیشابوری',29,'پروین، شیخ طوسی، معراج، عسگریه، لاله',NULL),
(1780,'علی قلی آقا',29,'طیب، تهران، میرداماد',NULL),
(1781,'غدیر',29,NULL,NULL),
(1782,'فجر',29,'فجر دوم، شهید اول، معراج، عطار نیشابوری، زرین کوب',NULL),
(1783,'فرح آباد',29,'حکیم نظامی، ارتش',NULL),
(1784,'فرماندهی انتظامی اصفهان',29,NULL,NULL),
(1785,'فرودگاه',29,'همت، آبشار سوم',NULL),
(1786,'فرودگاه شهید بهشتی',29,'هفتشویه، دینان قهاب، مولنجان، سروش، قهجاورستان',NULL),
(1787,'فیض',29,'سپهسالار',NULL),
(1788,'قلعه جوم',29,'امام خمینی، اشکاوند',NULL),
(1789,'قهاب جنوبی',29,'جلادران، مزرعه گورت، حتم آباد، جیلان آباد، امام خمینی',NULL),
(1790,'قهجاورستان',29,'امید، هفتشویه، دینان قهاب، مولنجان، سروش',NULL),
(1791,'کارخانه قند اصفهان',29,'جی شرقی',NULL),
(1792,'کوهانستان',29,NULL,NULL),
(1793,'کوی امیریه',29,'شهرک ولیعصر، دکتر حسابی، کشاورز، کشاورزی',NULL),
(1794,'کوی راه حق',29,NULL,NULL),
(1795,'کوی میلاد',29,NULL,NULL),
(1796,'کوی نرگس',29,'گل نرگس',NULL),
(1797,'کوی ولی عصر',29,'دکتر حسابی، جانبازان',NULL),
(1798,'گرکان',29,'بلوارمیثم، کوشش، مفتح، میثم، شیخ طوسی شرقی',NULL),
(1799,'گیان',29,'اندوان',NULL),
(1800,'لیمجیر',29,'درخشان، امام رضا، خانه اصفهان',NULL),
(1801,'محله اسلامی',29,'شریف شرقی',NULL),
(1802,'مرکز همایش های بین المللی اصفهان',29,NULL,NULL),
(1803,'مسجد مصلی',29,'ملاصدرا، مصلی، هفت دست، دروازه شیراز، نیکبخت، نظر شرقی، چهار باغ بالا، شریعتی',NULL),
(1804,'مشکین',29,NULL,NULL),
(1805,'مصلی',29,'سروش، ابن سینا، مولوی، مدرس، مصلی، ادیب',NULL),
(1806,'ملاصدرا',29,'پروین، شهروند، سروستان، میلاد، خواجه عمید، صباحی، حکیم شفایی سوم، هفت تیر',NULL),
(1807,'منتظرالمهدی',29,NULL,NULL),
(1808,'مهدی آباد',29,'رباط سوم، بهارستان، مهتاب، ملک شهر، اندیشه، ورزشگاه، غرضی، نگین',NULL),
(1809,'مهدیه',29,'میرزاطاهر، آتشگاه',NULL),
(1810,'مولوی',29,'ابن سینا، مولوی، کاوه، ضابط زاده، ادیب، پوریای ولی، گلها',NULL),
(1811,'نمایشگاه بین المللی اصفهان',29,NULL,NULL),
(1812,'نیروگاه',29,NULL,NULL),
(1813,'هزارجریب',29,'فارابی شمالی، فرایبورگ، ملاصدرا، شیخ صدوق جنوبی، هزار جریب',NULL),
(1814,'هوانیروز',29,'کمربندی شرقی اصفهان',NULL),
(1815,'ورزشگاه نقش جهان',29,NULL,NULL),
(1816,'۲۰۰۰واحدی',484,NULL,NULL),
(1817,'۲۰۰دستگاه',484,NULL,NULL),
(1818,'۲۴ متری',484,'آزادگان، امام خمینی، بیست و چهار متری، رستگاری، شهدا',NULL),
(1819,'۲۵۴دستگاه',484,NULL,NULL),
(1820,'۳۰ متری',484,'شهید معمارزاده، مسلم، مصطفایی، تقاطع موسوی و طالقانی، آیت الله طالقانی',NULL),
(1821,'آسیاباد',484,'علامه',NULL),
(1822,'اسلام آباد شرقی',484,NULL,NULL),
(1823,'اسلام آباد غربی',484,'صابر، اکباتان',NULL),
(1824,'اسماعیلیه',484,'بیوض یک، صفحه دو، ام الطمیر، جفیر',NULL),
(1825,'الصافی',484,NULL,NULL),
(1826,'الهائی',484,NULL,NULL),
(1827,'اهواز',484,'مناطق، حلاف یک، جسانیه بزرگ، الباجی، پلیس',NULL),
(1828,'بازار آهن',484,NULL,NULL),
(1829,'باغ شیخ',484,'شهید شریف زاده، تقاطع ادهم و وکیلی',NULL),
(1830,'بعثت',484,NULL,NULL),
(1831,'بنکداری',484,'حافظ، سعدی، نظامی',NULL),
(1832,'بهزاد شهر',484,'مرجان، زمرد',NULL),
(1833,'بهشت آباد',484,NULL,NULL),
(1834,'بیست متری شهدا',484,NULL,NULL),
(1835,'بیست متری شهرداری',484,NULL,NULL),
(1836,'پاستوریزه',484,NULL,NULL),
(1837,'پدافند',484,NULL,NULL),
(1838,'پردیس دو',484,'گلفام، هدیه',NULL),
(1839,'جانبازان',484,NULL,NULL),
(1840,'چنیبه پایین',484,NULL,NULL),
(1841,'چنیبه علیا',484,'مالیات، ساحلی غربی',NULL),
(1842,'چهارصد دستگاه',484,NULL,NULL),
(1843,'دانشگاه چمران',484,NULL,NULL),
(1844,'زردشت',484,NULL,NULL),
(1845,'زندوکیلی',484,'دهبان، فرهنگ، شریعتی، کرمی خراط، کتانباف',NULL),
(1846,'زوویه ۲',484,'فرشید دوم',NULL),
(1847,'سخیریه',484,NULL,NULL),
(1848,'سلطانمنش',484,'هفده شهریور',NULL),
(1849,'سلیم آباد(سه راه خرمشهر)',484,'انقلاب',NULL),
(1850,'سیاحی(سه راه خرمشهر)',484,NULL,NULL),
(1851,'سید خلف',484,'دغاغله، چمران',NULL),
(1852,'شهدای انتظامی',484,NULL,NULL),
(1853,'شهرک اکباتان',484,NULL,NULL),
(1854,'شهرک الهیه',484,NULL,NULL),
(1855,'شهرک اندیشه',484,NULL,NULL),
(1856,'شهرک برق',484,'شهرداری دهم، پل ششم',NULL),
(1857,'شهرک پیام',484,NULL,NULL),
(1858,'شهرک توسعه نیشکر',484,NULL,NULL),
(1859,'شهرک رزمندگان',484,'الهادی، بیست دو بهمن',NULL),
(1860,'شهرک شهید عباس پور',484,NULL,NULL),
(1861,'شهرک شهید میثمی',484,NULL,NULL),
(1862,'شهرک صنعتی شماره ۳',484,NULL,NULL),
(1863,'شهرک صنعتی شماره 4',484,NULL,NULL),
(1864,'شهرک محلاتی',484,NULL,NULL),
(1865,'عامری',484,'پهلوان شرقی',NULL),
(1866,'علی آباد',484,NULL,NULL),
(1867,'عین ۲',484,'عین دو',NULL),
(1868,'غیزانیه',484,'کریت کمپ، دامغه کوچک، آزادراه اهواز',NULL),
(1869,'فاز ۱ پادادشهر',484,'هاتف، دهم، سینا، وصال، جوادالائمه',NULL),
(1870,'فاز ۲ پادادشهر',484,'هاتف، دهم، سینا، وصال، جوادالائمه',NULL),
(1871,'فاز ۵ پاداد',484,'بشارت دوم، مهدیس',NULL),
(1872,'فتح',484,NULL,NULL),
(1873,'فدک',484,NULL,NULL),
(1874,'فرودگاه',484,NULL,NULL),
(1875,'فولاد',484,NULL,NULL),
(1876,'کارون',484,NULL,NULL),
(1877,'کمپلو جنوبی',484,'کسایی، هلالی، ناصرخسرو جنوبی، بنی هاشم، شیخ بها جنوبی',NULL),
(1878,'کمپلو شمالی',484,'ناصرخسرو شمالی، قصرشیرین، امیر کبیر شمالی، قدس، انقلاب',NULL),
(1879,'کوروش',484,'عامری شانزدهم، اقبال نوزدهم، عامری، اقبال، دانیال',NULL),
(1880,'کوی آزادی',484,NULL,NULL),
(1881,'کوی آغاجاری',484,'شهرک آغاجاری، چهار اسب',NULL),
(1882,'کوی ابوالفضل',484,NULL,NULL),
(1883,'کوی ایثار',484,'ناصح شرقی',NULL),
(1884,'کوی باهنر',484,'دانش، آموزگار چهارم، صداقت شرقی، آرش، نگهبانی',NULL),
(1885,'کوی بشارت',484,NULL,NULL),
(1886,'کوی پلیس',484,NULL,NULL),
(1887,'کوی پیروزی',484,'فرودگاه',NULL),
(1888,'کوی ترابری',484,'معلم',NULL),
(1889,'کوی جانبازان(دانش)',484,'جانبازان چهارم، دانش، جانبازان یکم',NULL),
(1890,'کوی جواهری',484,'منجزی پور، جواهری، تقاطع جواهری و وزیری',NULL),
(1891,'کوی راه کربلا',484,'دعبل خزائی',NULL),
(1892,'کوی سعدی',484,'اقبال، اردیبهشت، دی، کارگر شرقی، فروردین',NULL),
(1893,'کوی شاهد',484,NULL,NULL),
(1894,'کوی شایسته',484,NULL,NULL),
(1895,'کوی شهروند',484,'شهروند یکم',NULL),
(1896,'کوی صادقیه',484,'صنایع فولاد، ستایش دوم',NULL),
(1897,'کوی صنایع',484,NULL,NULL),
(1898,'کوی طالقانی',484,'معلم، خلیج فارس',NULL),
(1899,'کوی طلاب',484,'بهبهانی، جمهوری اسلامی',NULL),
(1900,'کوی عابدی',484,NULL,NULL),
(1901,'کوی فاطمیه',484,'مهربند',NULL),
(1902,'کوی فرهنگیان ۱',484,'فرهنگیان، احسان، کوی فرهنگیان، انقلاب',NULL),
(1903,'کوی فرهنگیان ۲',484,'فرهنگیان، احسان، کوی فرهنگیان، انقلاب',NULL),
(1904,'کوی قائم',484,NULL,NULL),
(1905,'کوی کربن',484,'ناصح غربی، سپاه غربی',NULL),
(1906,'کوی ملی راه',484,'ملی راه، فردوسی، مهران، سنگر، نخل',NULL),
(1907,'کوی منابع طبیعی',484,NULL,NULL),
(1908,'کوی مندلی(سه راه خرمشهر)',484,'كروشات چهارم، سی متری',NULL),
(1909,'کوی مهندسان',484,NULL,NULL),
(1910,'کوی نیرو',484,'هفده شهریور',NULL),
(1911,'کیان اباد',484,'سپید، احداثی',NULL),
(1912,'گلدشت',484,NULL,NULL),
(1913,'گیت بوستان',484,'آریا',NULL),
(1914,'مجاهد',484,'فضیلت یکم',NULL),
(1915,'مستغلات',484,NULL,NULL),
(1916,'ملاشیه',484,NULL,NULL),
(1917,'منازل سپاه',484,NULL,NULL),
(1918,'منازل کارون',484,'منصوری',NULL),
(1919,'منبع اب',484,'دوازده متری اول',NULL),
(1920,'مهرشهر',484,'پهلوان غربی',NULL),
(1921,'ناحیه صنعتی کارون',484,'نواب صفوی، فنی حرفه‌ای، لوله سازی',NULL),
(1922,'نبوت',484,'مطهر ششم، دماوند، سبلان شمالی',NULL),
(1923,'نیوساید',484,NULL,NULL),
(1924,'ویلاشهر',484,'مناطق، حلاف یک، جسانیه بزرگ، الباجی، پلیس',NULL),
(1925,'آذر (نکویی)',741,NULL,NULL),
(1926,'آرامستان بهشت معصومه',741,NULL,NULL),
(1927,'آلوچو',741,'هفت متری باجک، شهدای دروازه ری، عمار یاسر بیست و هفت',NULL),
(1928,'ارم',741,'ورودی حرم مطهر، مرعشی نجفی، شهید منتظری',NULL),
(1929,'اسمعیل آباد',741,'تختی',NULL),
(1930,'الغدیر',741,'الغدیر چهل و هفتم، الغدیر سی و سوم، علوی، الغدیر چهل و نهم، الغدیر چهل و سوم',NULL),
(1931,'الوندیه و گذر صادق',741,'عماریاسر ششم، انقلاب اسلامی، عماریاسر هشتم، عمار یاسر، انقلاب',NULL),
(1932,'باجک دو',741,'عمار یاسر هفتاد و هشتم، ظریفیان، بیطرفان پنجم، عمار یاسر هفتاد و دوم، امام علی',NULL),
(1933,'باجک سه',741,'صدف، مهر، امام صادق، گلها، نوزده دی',NULL),
(1934,'باجک یک',741,'نوزده دی سوم، نوزده دی سی و سوم، نوزده دی دهم، لواسانی، جهاد',NULL),
(1935,'باسکول',741,'کارگر نهم، شهید بهشتی، امام خمینی',NULL),
(1936,'باغ اشرافی',741,NULL,NULL),
(1937,'باغ پنبه',741,NULL,NULL),
(1938,'باغ شازده',741,'امام خمینی سی وهفتم، نیروی هوایی، زینبیه، راه آهن، آیت الله سعیدی',NULL),
(1939,'باغ شریفی',741,'مقدس اردبیلی، انصار المهدی، جواد‌الائمه سیزدهم، دوطفلان مسلم، جواد‌الائمه هفدهم',NULL),
(1940,'باغ کرباسی',741,'نجف زاده پانزدهم، آل یاسین چهاردهم، تراب نجفزاده',NULL),
(1941,'براسون',741,NULL,NULL),
(1942,'بقیع',741,NULL,NULL),
(1943,'بکایی',741,'عطاران دهم، شهید اخلاقی، مفتح، عطاران، سپاه',NULL),
(1944,'بلوار امین و ساحلی',741,'محمد امین هفتم، محمد امین پنجاه و سوم، محمدِ امین، ساحلی، الغدیر',NULL),
(1945,'بوستان جوان',741,NULL,NULL),
(1946,'بوستان خلیج فارس',741,NULL,NULL),
(1947,'بوستان علوی',741,NULL,NULL),
(1948,'بیانی',741,'سردار سلیمانی، شهید بادیان',NULL),
(1949,'بیست متری ولیعصر',741,'خلیج فارس شانزده، شهید شمس، خلیج فارس',NULL),
(1950,'پاسدار',741,NULL,NULL),
(1951,'پامنار',741,NULL,NULL),
(1952,'پشت انبار نفت',741,'هشت متری لوله',NULL),
(1953,'تعویض پلاک',741,'محلاتی پنج، محلاتی نهم',NULL),
(1954,'تکیه آقا سید حسنی',741,NULL,NULL),
(1955,'تولید دارو و یخچال',741,'امام خمینی بیست و یکم، دوازده متری ولیعصر، سعیدی، تولید دارو',NULL),
(1956,'جاده معدن',741,NULL,NULL),
(1957,'جمکران',741,'انتظار، آل یاسین، ظهور، پیامبر اعظم',NULL),
(1958,'جهان بینی',741,'صدوقی هفتم، بوعلی سوم، شهید جهان بینی، شهید صدوقی، فلکه زنبیل آباد',NULL),
(1959,'جوی شور',741,'دورشهر هجدهم، شهیدین',NULL),
(1960,'چهار امامزاده',741,'حائری هفتم، حائری بیست و یکم، آیت الله حائری، حائری هشتم، عماریاسر پنجاه و هشت',NULL),
(1961,'چهار مردان',741,NULL,NULL),
(1962,'چهل اختران',741,'روحانی سی و دوم، شهید فقیهی، آیت‌الله طالقانی',NULL),
(1963,'چهل درخت‎',741,'طباطبایی، شهید دادخواه، پاسداران شرقی، امام رضا، جوادالائمه',NULL),
(1964,'حاج خلیل',741,'کیوانفر یازدهم، چمران جنوبی، کیوانفر سیزدهم',NULL),
(1965,'حاج زینل',741,'هفت تیر هشتم، هفت تیر بیست و یکم، پورزند یازدهم، هفت تیر سی و هشتم، هفت تیر هفتم',NULL),
(1966,'حقیقت',741,NULL,NULL),
(1967,'حکمت شمالی',741,'حکمت شمالی هفتم',NULL),
(1968,'حمام تالار',741,'سمیه سی وسوم، معلم',NULL),
(1969,'حنیف نژاد',741,'شهید جعفری نیا، شهیدان حسنی، چمران شمالی، کیوانفر بیست و یکم، بیست متری شهید بهشتی',NULL),
(1970,'خاکفرج',741,'نو، مولوی، امام موسی صدر چهل و یکم، مولوی سوم، کیوانفر دوم',NULL),
(1971,'خداکرم',741,'خداکرم دوم',NULL),
(1972,'خندق',741,NULL,NULL),
(1973,'دانش',741,NULL,NULL),
(1974,'دانشگاه قم',741,'معصومیه دانشگاه، قاضی خرم آبادی، امام خمینی، مفید',NULL),
(1975,'در بهشت',741,'روحانی چهارم، طالقانی هفتاد، روحانی پنجم، روحانی هفتم',NULL),
(1976,'دروازه چوبی',741,'دلجو، هندیان، سلامت بیست و سوم، امامزاده ابراهیم، سلامت',NULL),
(1977,'دروازه ری',741,NULL,NULL),
(1978,'دروازه قلعه',741,'سمیه یازده، سمیه',NULL),
(1979,'دروازه کاشان',741,'انقلاب چهلم',NULL),
(1980,'دوبرادر',741,NULL,NULL),
(1981,'رضویه',741,'کهنه',NULL),
(1982,'زاد',741,'رئیس کرمی',NULL),
(1983,'زاویه',741,'قدس، آهنی',NULL),
(1984,'زمان زاده',741,'باغ زمان زاده',NULL),
(1985,'زنبیل آباد',741,'شهید دستغیب، دانیال نبی، شیخ مفید، شهید صدوقی، بیست متری امام حسین',NULL),
(1986,'زند آباد',741,'تقاطع خرداد و شوندی، کشاورز جنوبی هجدهم، هفده شهریور، کارگر، کشاورز شمالی',NULL),
(1987,'زینبیه',741,'امین چهاردهم، امین دوازدهم، امین دهم',NULL),
(1988,'ژاندارمها',741,NULL,NULL),
(1989,'سراجه (۱۵ خرداد)',741,'پانزده خرداد پنجاه، پانزده خرداد پنجاه و چهارم، شهید اسدپور، محلاتی، پانزده خرداد',NULL),
(1990,'سربخش',741,'برقعی',NULL),
(1991,'سرحوض',741,NULL,NULL),
(1992,'سعادتی',741,'شهید سعادتی، شهید وطن دوست، جمهوری اسلامی، انسجام، مرجعیت',NULL),
(1993,'سنگ بند',741,NULL,NULL),
(1994,'سیدان',741,NULL,NULL),
(1995,'سید معصوم',741,'نوبنیاد بیست و دوم، شهید دفتری، بشارت، حضرت حمزه سیدالشهدا',NULL),
(1996,'شاد قلی',741,'صداقت، یادگار امام چهل و پنجم، مولایی، شهدای شادقلی خان',NULL),
(1997,'شاه ابراهیم',741,'ثامن الائمه، فهیمی، نظامی گنجوی، کاشانی سی و ششم، زنگارکی',NULL),
(1998,'شاه احمد قاسم',741,'سمیه دهم، سمیه',NULL),
(1999,'شاه سید علی',741,'شهید خسروبیگی، دارالحدیث، نظری ثابت، ولیعصر، شهید فراشاهی',NULL),
(2000,'شهدا',741,'دل آذر پانزده ممیز یکم، دل آذر پانزدهم، دل آذر نوزدهم، دل آذر بیست و یکم، پانزده خرداد چهل و سوم',NULL),
(2001,'شهر قائم',741,'شهیدان رضانژاد، کبیری یازدهم، قائم سی ام، کبیری هفدهم، قائم',NULL),
(2002,'شهرک امام حسن',741,'شیرازی بیست وچهارم، مطهری شمالی',NULL),
(2003,'شهرک امام حسین',741,'بعثت پنجم، سوم خرداد بیست و دو، امام حسین، سوم خرداد',NULL),
(2004,'شهرک توانیر',741,'تلاش، شهید فهمیده شمالی، خداکرم',NULL),
(2005,'شهرک خودرو',741,NULL,NULL),
(2006,'شهرک سازمان آب',741,'سعدی، اندیشه هشتم، بهاالدینی',NULL),
(2007,'شهرک شهرداری',741,'سعدی',NULL),
(2008,'شهرک طالقانی',741,NULL,NULL),
(2009,'شهرک فاطمیه',741,'گلشن، بعثت بیست و دوم، سروستان، شهید همت، بعثت',NULL),
(2010,'شهرک مهدیه',741,'نورالمهدی، مقاومت و پیشرفت شهدای فردو',NULL),
(2011,'شهرک مهدیه (مدرس)',741,'جعفری شمالی، تقاطع توانیر و مهدیه، بهارستان، مهدیه، توانیر',NULL),
(2012,'شهید رجایی',741,'سمیه ششم، بسیج دوازدهم، فاطمی سی ام، رجایی، بسیج',NULL),
(2013,'شهید صیاد شیرازی',741,'تهرانی مقدم یکم',NULL),
(2014,'صادقی',741,'امین هشتم',NULL),
(2015,'صدوق',741,'فاطمی بیست و چهارم',NULL),
(2016,'طلاب غیر ایرانی',741,'مطهری جنوبی، شهید عابدی، فلسطین',NULL),
(2017,'عربستان',741,NULL,NULL),
(2018,'عشقعلی',741,NULL,NULL),
(2019,'علی آباد',741,'یادگار امام پنجاه و یکم، موسوی بیستم، معصومیه جنوبی، باهنر، شهید موسوی',NULL),
(2020,'علی آباد سعدگان',741,'یادگار امام شصت و دوم، شهید سامانلو، پاسداران غربی، شهید علیدوست، امام حسین',NULL),
(2021,'فرهنگیان و شهربانی',741,'نواب صفوی',NULL),
(2022,'قلعه صدری',741,NULL,NULL),
(2023,'قلعه عموحسین',741,'بسیج یازدهم',NULL),
(2024,'قلعه کامکار',741,'ثامن الائمه بیست و یکم، فاطمه الزهرا، جانبازان، غفاری، حضرت معصومه',NULL),
(2025,'قلعه یزدیها',741,'عطاران یازدهم، عطاران هفدهم، محمودنژاد هشتم، عراقی چهاردهم',NULL),
(2026,'قم نو',741,'امیرکبیر پانزدهم، پل حجتیه',NULL),
(2027,'کاسه گران',741,'شهید دل‌آذر، ولیعصر',NULL),
(2028,'کوه سفید',741,'سی متری سپهر، آزادراه امیر کبیر، کوه سفید بیست و سوم',NULL),
(2029,'گذر قلعه',741,NULL,NULL),
(2030,'لبچال',741,NULL,NULL),
(2031,'لسانی',741,'هشت متری امام حسن، نواب صفوی نهم، امیرالمومنین',NULL),
(2032,'مجیدیه',741,'کلهری پنجم، کلهری هفدهم، آل یاسین، کلهری بیست و سوم',NULL),
(2033,'محمد آباد',741,'بنی فضل، یادگار امام',NULL),
(2034,'مسجد امام حسن',741,'قندی، اشراق',NULL),
(2035,'مسکن مهر',741,NULL,NULL),
(2036,'مصلاء',741,'محمدِ امین، مصلی، نیایش',NULL),
(2037,'منبع آب',741,NULL,NULL),
(2038,'مهدی آباد',741,NULL,NULL),
(2039,'مهدیه',741,'شاهرودی سوم، شهیدان شاهرودی، کوثر، پلیس',NULL),
(2040,'مهر آباد',741,'باهنر، توحید سی و پنجم، امام جواد',NULL),
(2041,'میدان نو',741,'حاج نمازی، سپاه، امیرکبیر',NULL),
(2042,'میرزائیه',741,'عطاران بیست و پنجم، جمهوری پنجاه، رسالت سی و سوم، جمهوری سی و ششم، بقیه الله',NULL),
(2043,'ناصردیوان',741,'چهل و پنج',NULL),
(2044,'نخودی',741,'طالقانی، میثم جنوبی، خیام جنوبی، مدرس، زین الدین',NULL),
(2045,'نوبهار',741,'تقاطع مطهری و غفاری، پانزده خرداد بیست و نهم، شهید روحانی',NULL),
(2046,'نوقطار',741,'شهید تقوی، شهید قدوسی، محتشم کاشانی',NULL),
(2047,'نیروگاه',741,'کشاورز جنوبی، بیست متری مطهری، امینی بیات، نبوت، توحید',NULL),
(2048,'وادی السلام',741,'رضوی، سعیدی، الهادی، مدنی، امام موسی صدر',NULL),
(2049,'ولیعصر',741,'صداقت، قمر بنی هاشم، خازنی، حکمت جنوبی، شانزده متری ولیعصر',NULL),
(2050,'یخچال قاضی',741,'معلم غربی، روح الله',NULL);
/*!40000 ALTER TABLE `neighborhoods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notes`
--

DROP TABLE IF EXISTS `notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `note` text NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `ad_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notes_ad_id_user_id_unique` (`ad_id`,`user_id`),
  KEY `notes_user_id_foreign` (`user_id`),
  CONSTRAINT `notes_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notes`
--

LOCK TABLES `notes` WRITE;
/*!40000 ALTER TABLE `notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(191) NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` char(26) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `link` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `otp_block`
--

DROP TABLE IF EXISTS `otp_block`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `otp_block` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `identifier` varchar(191) DEFAULT NULL,
  `request_count` int(10) unsigned NOT NULL DEFAULT 0,
  `blocked_until` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `otp_block_identifier_unique` (`identifier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `otp_block`
--

LOCK TABLES `otp_block` WRITE;
/*!40000 ALTER TABLE `otp_block` DISABLE KEYS */;
/*!40000 ALTER TABLE `otp_block` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `seo_title` varchar(250) DEFAULT NULL,
  `seo_description` varchar(300) DEFAULT NULL,
  `seo_content` text DEFAULT NULL,
  `canonical` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `html` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_name_unique` (`name`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (1,'artisan','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(2,'manage_users','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(3,'manage_ads','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(4,'configManager','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(5,'withdrawals','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(6,'SecurePayments','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(7,'top-up-requests','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(8,'reports','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(9,'shahkar_verify_request','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(10,'manage_conversations','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(11,'stats','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(12,'transactions','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(13,'blog_newPost','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(14,'blog_categories','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(15,'shahkar_settings','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(16,'slides','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(17,'sendGlobalNotification','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(18,'PageManager','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(19,'faq','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(20,'contactMethods','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(21,'main_settings','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(22,'localization','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(23,'ad_settings','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(24,'rewards','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(25,'category_manager','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(26,'province_manager','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(27,'city_manager','web','2026-08-15 20:20:04','2026-08-15 20:20:04'),
(28,'sample_notes','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(29,'archived_ads','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(30,'validations','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(31,'map_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(32,'manage_brands','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(33,'seo_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(34,'robots_file','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(35,'redirects','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(36,'tagManager','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(37,'tag_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(38,'conversation_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(39,'chat_BlockedPhrases','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(40,'shop_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(41,'shop_registerFields','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(42,'shop_manage','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(43,'pricing','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(44,'wallet_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(45,'manage_giftCards','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(46,'SecurePayment_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(47,'subscriptions_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(48,'payment_gateways','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(49,'users_income_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(50,'auth_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(51,'sms_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(52,'personalize','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(53,'featureBox','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(54,'sidebar','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(55,'socialMedia_links','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(56,'fonts_and_custom_styles','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(57,'watermark_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(58,'sidebar_links','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(59,'translate','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(60,'logs','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(61,'call_logs','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(62,'modules','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(63,'android_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(64,'api_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(65,'pwa_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(66,'ai_settings','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(67,'update','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(68,'abandoned_ads','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(69,'manage_stories','web','2026-08-15 20:20:05','2026-08-15 20:20:05'),
(70,'manage_comments','web','2026-08-15 21:34:37','2026-08-15 21:34:37');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pinned_ads`
--

DROP TABLE IF EXISTS `pinned_ads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pinned_ads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ad_id` bigint(20) unsigned NOT NULL,
  `expire_at` datetime DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pinned_ads_ad_id_unique` (`ad_id`),
  KEY `pinned_ads_views_ad_id_idx` (`views`,`ad_id`),
  CONSTRAINT `pinned_ads_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pinned_ads`
--

LOCK TABLES `pinned_ads` WRITE;
/*!40000 ALTER TABLE `pinned_ads` DISABLE KEYS */;
/*!40000 ALTER TABLE `pinned_ads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `body` text NOT NULL,
  `image` varchar(191) NOT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'published',
  `postable_type` varchar(191) DEFAULT NULL,
  `postable_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `blog_category_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `posts_postable_type_postable_id_index` (`postable_type`,`postable_id`),
  KEY `posts_blog_category_id_foreign` (`blog_category_id`),
  CONSTRAINT `posts_blog_category_id_foreign` FOREIGN KEY (`blog_category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `provinces`
--

DROP TABLE IF EXISTS `provinces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `provinces` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `localName` varchar(191) DEFAULT NULL,
  `country_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `states_country_id_foreign` (`country_id`),
  CONSTRAINT `states_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `provinces`
--

LOCK TABLES `provinces` WRITE;
/*!40000 ALTER TABLE `provinces` DISABLE KEYS */;
INSERT INTO `provinces` (`id`, `slug`, `name`, `localName`, `country_id`) VALUES (1,'east-azerbaijan','east azerbaijan','آذربایجان شرقی',1),
(2,'west-azerbaijan','West azerbaijan','آذربایجان غربی',1),
(3,'ardabil','ardabil','اردبیل',1),
(4,'isfahan','Isfahan','اصفهان',1),
(5,'alborz','Alborz','البرز',1),
(6,'ilam','Ilam','ایلام',1),
(7,'bushehr','Bushehr','بوشهر',1),
(8,'tehran','Tehran','تهران',1),
(9,'chaharmahal-and-bakhtiari','Chaharmahal and Bakhtiari','چهار محال و بختیاری',1),
(10,'south-Khorasan','South Khorasan','خراسان جنوبی',1),
(11,'razavi-Khorasan','Razavi Khorasan','خراسان رضوی',1),
(12,'north-Khorasan','North Khorasan','خراسان شمالی',1),
(13,'khuzestan','Khuzestan','خوزستان',1),
(14,'zanjan','Zanjan','زنجان',1),
(15,'semnan','Semnan','سمنان',1),
(16,'sistan-and-Baluchestan','Sistan and Baluchestan','سیستان و بلوچستان',1),
(17,'fars','fars','فارس',1),
(18,'qazvin','Qazvin','قزوین',1),
(19,'qom','qom','قم',1),
(20,'kurdistan','Kurdistan','کردستان',1),
(21,'kerman','Kerman','کرمان',1),
(22,'kermanshah','Kermanshah','کرمانشاه',1),
(23,'kohgiluyeh-and-boyer-Ahmad','Kohgiluyeh and Boyer-Ahmad','کهگیلویه و بویراحمد',1),
(24,'golestan','Golestan','گلستان',1),
(25,'gilan','Gilan','گیلان',1),
(26,'lorestan','Lorestan','لرستان',1),
(27,'mazandaran','Mazandaran','مازندران',1),
(28,'markazi','Markazi','مرکزی',1),
(29,'hormozgan','Hormozgan','هرمزگان',1),
(30,'hamadan','Hamadan','همدان',1),
(31,'yazd','Yazd','یزد',1);
/*!40000 ALTER TABLE `provinces` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `published_ads`
--

DROP TABLE IF EXISTS `published_ads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `published_ads` (
  `ad_id` bigint(20) unsigned NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  KEY `published_ads_ad_id_foreign` (`ad_id`),
  CONSTRAINT `published_ads_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `published_ads`
--

LOCK TABLES `published_ads` WRITE;
/*!40000 ALTER TABLE `published_ads` DISABLE KEYS */;
INSERT INTO `published_ads` (`ad_id`, `published_at`) VALUES (1,'2026-08-15 21:31:21');
/*!40000 ALTER TABLE `published_ads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quota`
--

DROP TABLE IF EXISTS `quota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `quota` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` enum('ad','pin','story','republish','request','special') DEFAULT NULL,
  `expire_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `used_at` datetime DEFAULT NULL,
  `used_for` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`used_for`)),
  PRIMARY KEY (`id`),
  KEY `quota_user_id_foreign` (`user_id`),
  CONSTRAINT `quota_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quota`
--

LOCK TABLES `quota` WRITE;
/*!40000 ALTER TABLE `quota` DISABLE KEYS */;
/*!40000 ALTER TABLE `quota` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `redirects`
--

DROP TABLE IF EXISTS `redirects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `redirects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `url` text DEFAULT NULL,
  `destination` text DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `status` enum('301','302') NOT NULL DEFAULT '302',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `redirects`
--

LOCK TABLES `redirects` WRITE;
/*!40000 ALTER TABLE `redirects` DISABLE KEYS */;
/*!40000 ALTER TABLE `redirects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `reported_user_id` bigint(20) unsigned DEFAULT NULL,
  `ad_id` bigint(20) unsigned NOT NULL,
  `conversation_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(191) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reports_user_id_foreign` (`user_id`),
  KEY `reports_ad_id_foreign` (`ad_id`),
  KEY `reports_reported_user_id_foreign` (`reported_user_id`),
  KEY `reports_conversation_id_reported_user_id_index` (`conversation_id`,`reported_user_id`),
  CONSTRAINT `reports_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reports_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reports_reported_user_id_foreign` FOREIGN KEY (`reported_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reports`
--

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sample_notes`
--

DROP TABLE IF EXISTS `sample_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sample_notes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `text` varchar(250) NOT NULL,
  `type` enum('note','reject','report') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `type` (`text`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sample_notes`
--

LOCK TABLES `sample_notes` WRITE;
/*!40000 ALTER TABLE `sample_notes` DISABLE KEYS */;
INSERT INTO `sample_notes` (`id`, `text`, `type`) VALUES (1,'کلاهبرداری','report'),
(2,'قیمت بالا','report'),
(3,'عدم پاسخگویی','report'),
(4,'توهین','report');
/*!40000 ALTER TABLE `sample_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `secure_payments`
--

DROP TABLE IF EXISTS `secure_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `secure_payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ad_id` bigint(20) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `buyer_id` bigint(20) unsigned NOT NULL,
  `seller_id` bigint(20) unsigned NOT NULL,
  `type` enum('product','service') NOT NULL DEFAULT 'product',
  `amount` decimal(12,2) NOT NULL,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `buyer_commission_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `seller_commission_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_paid_amount` decimal(12,2) DEFAULT NULL COMMENT 'Total amount paid by buyer (amount + tax + buyer commission)',
  `status` enum('pending','in_progress','shipped','received','disputed','refunded','completed') NOT NULL DEFAULT 'pending',
  `tracking_code` varchar(191) DEFAULT NULL,
  `buyer_note` text DEFAULT NULL,
  `buyer_description` text DEFAULT NULL COMMENT 'Optional buyer description',
  `buyer_attachment` varchar(191) DEFAULT NULL COMMENT 'Buyer attachment file path',
  `additional_attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Additional files uploaded after payment started' CHECK (json_valid(`additional_attachments`)),
  `seller_note` text DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `due_date` timestamp NULL DEFAULT NULL COMMENT 'تاریخ انجام/تحویل خدمت یا کالا',
  `released_at` timestamp NULL DEFAULT NULL,
  `transaction_id` varchar(191) DEFAULT NULL,
  `ad_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ad_details`)),
  `refund_transaction_id` varchar(191) DEFAULT NULL,
  `inventory_applied_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `secure_payments_ad_id_foreign` (`ad_id`),
  KEY `secure_payments_buyer_id_foreign` (`buyer_id`),
  KEY `secure_payments_seller_id_foreign` (`seller_id`),
  CONSTRAINT `secure_payments_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `secure_payments_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `secure_payments_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `secure_payments`
--

LOCK TABLES `secure_payments` WRITE;
/*!40000 ALTER TABLE `secure_payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `secure_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shops`
--

DROP TABLE IF EXISTS `shops`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `shops` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) NOT NULL,
  `name` varchar(191) DEFAULT NULL,
  `profile` varchar(191) DEFAULT NULL,
  `status` enum('confirmed','unconfirmed','awaiting','draft') NOT NULL,
  `description` text DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `registered_at` timestamp NULL DEFAULT NULL,
  `badges` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`badges`)),
  `labels` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`labels`)),
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  PRIMARY KEY (`id`),
  UNIQUE KEY `shops_slug_unique` (`slug`),
  KEY `shops_user_id_foreign` (`user_id`),
  CONSTRAINT `shops_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shops`
--

LOCK TABLES `shops` WRITE;
/*!40000 ALTER TABLE `shops` DISABLE KEYS */;
/*!40000 ALTER TABLE `shops` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `slides`
--

DROP TABLE IF EXISTS `slides`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `slides` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `src` varchar(191) NOT NULL,
  `url` varchar(191) DEFAULT NULL,
  `page` varchar(191) NOT NULL DEFAULT 'home',
  `expiry_date` datetime DEFAULT NULL,
  `device` enum('mobile','desktop') NOT NULL DEFAULT 'desktop',
  `city_id` bigint(20) unsigned DEFAULT NULL,
  `slidable_type` varchar(191) NOT NULL,
  `slidable_id` bigint(20) unsigned NOT NULL,
  `order` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `slides_slidable_type_slidable_id_index` (`slidable_type`,`slidable_id`),
  KEY `slides_order_index` (`order`),
  KEY `slides_city_id_foreign` (`city_id`),
  CONSTRAINT `slides_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `slides`
--

LOCK TABLES `slides` WRITE;
/*!40000 ALTER TABLE `slides` DISABLE KEYS */;
/*!40000 ALTER TABLE `slides` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `smart_tasks`
--

DROP TABLE IF EXISTS `smart_tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `smart_tasks` (
  `task_key` varchar(191) NOT NULL,
  `last_run_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`task_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `smart_tasks`
--

LOCK TABLES `smart_tasks` WRITE;
/*!40000 ALTER TABLE `smart_tasks` DISABLE KEYS */;
/*!40000 ALTER TABLE `smart_tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specials`
--

DROP TABLE IF EXISTS `specials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `specials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ad_id` bigint(20) unsigned NOT NULL,
  `views` int(11) DEFAULT 0,
  `expire_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `specials_ad_id_foreign` (`ad_id`),
  CONSTRAINT `specials_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specials`
--

LOCK TABLES `specials` WRITE;
/*!40000 ALTER TABLE `specials` DISABLE KEYS */;
/*!40000 ALTER TABLE `specials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stories`
--

DROP TABLE IF EXISTS `stories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `type` enum('image','video') NOT NULL DEFAULT 'image',
  `media_path` varchar(191) NOT NULL,
  `link` varchar(191) DEFAULT NULL,
  `expire_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stories`
--

LOCK TABLES `stories` WRITE;
/*!40000 ALTER TABLE `stories` DISABLE KEYS */;
/*!40000 ALTER TABLE `stories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sub_categories`
--

DROP TABLE IF EXISTS `sub_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sub_categories` (
  `slug` varchar(191) NOT NULL,
  `seo_title` text DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `number` text DEFAULT NULL,
  `name` text DEFAULT NULL,
  `type` text DEFAULT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `NumberStatus` enum('withNumber','withoutNumber','follow_parents') NOT NULL DEFAULT 'follow_parents',
  `svg` text DEFAULT NULL,
  `price` varchar(191) DEFAULT 'follow_parents',
  `order` int(11) DEFAULT NULL,
  `hasPrice` enum('0','1','follow_parents') NOT NULL DEFAULT 'follow_parents',
  `configs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`configs`)),
  `top_content` text DEFAULT NULL,
  `allowed_users` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_users`)),
  `image_link` varchar(191) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sub_categories_slug_unique` (`slug`),
  KEY `sub_categories_category_id_foreign` (`category_id`),
  CONSTRAINT `sub_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=181 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sub_categories`
--

LOCK TABLES `sub_categories` WRITE;
/*!40000 ALTER TABLE `sub_categories` DISABLE KEYS */;
INSERT INTO `sub_categories` (`slug`, `seo_title`, `seo_description`, `content`, `number`, `name`, `type`, `category_id`, `id`, `NumberStatus`, `svg`, `price`, `order`, `hasPrice`, `configs`, `top_content`, `allowed_users`, `image_link`) VALUES ('sofa-relax','مبل راحتی | خرید و فروش تخصصی مبل راحتی و نشیمن در دکومی','بازار تخصصی مبل راحتی برای خرید و فروش انواع مبل کلاسیک، مدرن و مینیمال. انتخاب آسان، مشاهده مدل‌های نو و دست‌دوم و تجربه خرید سریع و مطمئن','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"55f2bd1a-8407-4d3c-acfa-ea840c4667a9\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"573\" data-start=\"530\">مبل راحتی؛ آرامش و زیبایی در فضای نشیمن</h3>\n<p data-end=\"775\" data-start=\"575\">مبل راحتی یکی از مهم&zwnj;ترین عناصر دکوراسیون نشیمن است که علاوه بر راحتی، جلوه&zwnj;ای شیک و دعوت&zwnj;کننده به فضای خانه می&zwnj;دهد. انتخاب مناسب مبل راحتی باعث ایجاد فضایی گرم و دلنشین برای خانواده و مهمانان می&zwnj;شود.</p>\n<p data-end=\"1002\" data-start=\"777\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش مبل راحتی سریع، هدفمند و آسان انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1007\" data-start=\"1004\">\n<h3 data-end=\"1053\" data-start=\"1009\">چه مدل&zwnj;هایی در دسته مبل راحتی موجود است؟</h3>\n<ul data-end=\"1180\" data-start=\"1055\">\n<li data-end=\"1075\" data-start=\"1055\">\n<p data-end=\"1075\" data-start=\"1057\">مبل راحتی کلاسیک</p>\n</li>\n<li data-end=\"1094\" data-start=\"1076\">\n<p data-end=\"1094\" data-start=\"1078\">مبل راحتی مدرن</p>\n</li>\n<li data-end=\"1116\" data-start=\"1095\">\n<p data-end=\"1116\" data-start=\"1097\">مبل راحتی مینیمال</p>\n</li>\n<li data-end=\"1135\" data-start=\"1117\">\n<p data-end=\"1135\" data-start=\"1119\">مبل راحتی چرمی</p>\n</li>\n<li data-end=\"1158\" data-start=\"1136\">\n<p data-end=\"1158\" data-start=\"1138\">مبل راحتی پارچه&zwnj;ای</p>\n</li>\n<li data-end=\"1180\" data-start=\"1159\">\n<p data-end=\"1180\" data-start=\"1161\">مبل راحتی دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1242\" data-start=\"1182\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1247\" data-start=\"1244\">\n<h3 data-end=\"1287\" data-start=\"1249\">خرید و فروش مبل راحتی بدون سردرگمی</h3>\n<p data-end=\"1453\" data-start=\"1289\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و سبک به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1458\" data-start=\"1455\">\n<h3 data-end=\"1499\" data-start=\"1460\">چرا دکومی برای مبل راحتی مناسب است؟</h3>\n<ul data-end=\"1607\" data-start=\"1501\">\n<li data-end=\"1539\" data-start=\"1501\">\n<p data-end=\"1539\" data-start=\"1503\">بازار تخصصی دکوراسیون نشیمن و منزل</p>\n</li>\n<li data-end=\"1572\" data-start=\"1540\">\n<p data-end=\"1572\" data-start=\"1542\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1607\" data-start=\"1573\">\n<p data-end=\"1607\" data-start=\"1575\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1660\" data-start=\"1609\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1665\" data-start=\"1662\">\n<h3 data-end=\"1699\" data-start=\"1667\">نکته مهم در انتخاب مبل راحتی</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1842\" data-start=\"1701\">به ابعاد، جنس، راحتی، سبک طراحی و هماهنگی با دکوراسیون نشیمن توجه کنید. انتخاب مناسب باعث ایجاد فضای دلنشین، راحت و شیک در خانه شما خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>',NULL,'مبل راحتی',NULL,76,1,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[]\"','<p>مبل راحتی؛ راحتی و زیبایی را به نشیمن خانه شما اضافه کنید</p>',NULL,NULL),
('chester-sofa','مبل چستر | خرید و فروش تخصصی مبل چستر و کلاسیک در دکومی','بازار تخصصی مبل چستر برای خرید و فروش انواع مبل کلاسیک، چرمی و مدرن. مشاهده مدل‌های نو و دست‌دوم، ثبت آسان آگهی و خرید سریع و مطمئن','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"dab0d0e7-64d0-4921-b8ad-73df497b5f50\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"568\" data-start=\"527\">مبل چستر؛ شکوه کلاسیک و راحتی بی&zwnj;نظیر</h3>\n<p data-end=\"739\" data-start=\"570\">مبل چستر با طراحی منحصر به فرد و کلاسیک، ترکیبی از زیبایی و راحتی را به فضای نشیمن می&zwnj;آورد. این مبل، انتخابی ایده&zwnj;آل برای ایجاد فضایی شیک، مجلل و دعوت&zwnj;کننده در خانه است.</p>\n<p data-end=\"965\" data-start=\"741\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش مبل چستر سریع، هدفمند و آسان انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"970\" data-start=\"967\">\n<h3 data-end=\"1015\" data-start=\"972\">چه مدل&zwnj;هایی در دسته مبل چستر موجود است؟</h3>\n<ul data-end=\"1115\" data-start=\"1017\">\n<li data-end=\"1034\" data-start=\"1017\">\n<p data-end=\"1034\" data-start=\"1019\">مبل چستر چرمی</p>\n</li>\n<li data-end=\"1056\" data-start=\"1035\">\n<p data-end=\"1056\" data-start=\"1037\">مبل چستر پارچه&zwnj;ای</p>\n</li>\n<li data-end=\"1076\" data-start=\"1057\">\n<p data-end=\"1076\" data-start=\"1059\">مبل چستر کلاسیک</p>\n</li>\n<li data-end=\"1094\" data-start=\"1077\">\n<p data-end=\"1094\" data-start=\"1079\">مبل چستر مدرن</p>\n</li>\n<li data-end=\"1115\" data-start=\"1095\">\n<p data-end=\"1115\" data-start=\"1097\">مبل چستر دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1177\" data-start=\"1117\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1182\" data-start=\"1179\">\n<h3 data-end=\"1221\" data-start=\"1184\">خرید و فروش مبل چستر بدون سردرگمی</h3>\n<p data-end=\"1387\" data-start=\"1223\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و سبک به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1392\" data-start=\"1389\">\n<h3 data-end=\"1432\" data-start=\"1394\">چرا دکومی برای مبل چستر مناسب است؟</h3>\n<ul data-end=\"1540\" data-start=\"1434\">\n<li data-end=\"1472\" data-start=\"1434\">\n<p data-end=\"1472\" data-start=\"1436\">بازار تخصصی دکوراسیون نشیمن و منزل</p>\n</li>\n<li data-end=\"1505\" data-start=\"1473\">\n<p data-end=\"1505\" data-start=\"1475\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1540\" data-start=\"1506\">\n<p data-end=\"1540\" data-start=\"1508\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1593\" data-start=\"1542\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1598\" data-start=\"1595\">\n<h3 data-end=\"1631\" data-start=\"1600\">نکته مهم در انتخاب مبل چستر</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1768\" data-start=\"1633\">به جنس، رنگ، راحتی، ابعاد و هماهنگی با دکوراسیون نشیمن توجه کنید. انتخاب مناسب باعث ایجاد فضای کلاسیک، شیک و راحت در خانه شما خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>',NULL,'مبل چستر',NULL,76,2,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"','<p>مبل چستر؛ جلوه&zwnj;ای شیک و کلاسیک به فضای نشیمن خانه شما اضافه کنید</p>',NULL,NULL),
('classic-sofa','مبل کلاسیک | خرید و فروش تخصصی مبل کلاسیک و لوکس در دکومی','بازار تخصصی مبل کلاسیک برای خرید و فروش انواع مبل چوبی، چرمی و پارچه‌ای با طراحی لوکس و شیک. مشاهده مدل‌های نو و دست‌دوم و ثبت آسان آگهی','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"b9fcb86c-b03b-4e1b-a60e-f2102019cc77\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"581\" data-start=\"538\">مبل کلاسیک؛ زیبایی و شکوه در فضای نشیمن</h3>\n<p data-end=\"790\" data-start=\"583\">مبل کلاسیک با طراحی لوکس و جزئیات دقیق، جلوه&zwnj;ای شیک و مجلل به فضای خانه می&zwnj;بخشد. این مبل&zwnj;ها برای کسانی که به دکوراسیون سنتی و شیک علاقه دارند، انتخابی ایده&zwnj;آل هستند و فضایی دعوت&zwnj;کننده و باشکوه ایجاد می&zwnj;کنند.</p>\n<p data-end=\"985\" data-start=\"792\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش مبل کلاسیک سریع، هدفمند و راحت انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و بازدید هدفمند بیشتری دریافت کنند.</p>\n<hr data-end=\"990\" data-start=\"987\">\n<h3 data-end=\"1037\" data-start=\"992\">چه مدل&zwnj;هایی در دسته مبل کلاسیک موجود است؟</h3>\n<ul data-end=\"1140\" data-start=\"1039\">\n<li data-end=\"1058\" data-start=\"1039\">\n<p data-end=\"1058\" data-start=\"1041\">مبل کلاسیک چوبی</p>\n</li>\n<li data-end=\"1078\" data-start=\"1059\">\n<p data-end=\"1078\" data-start=\"1061\">مبل کلاسیک چرمی</p>\n</li>\n<li data-end=\"1102\" data-start=\"1079\">\n<p data-end=\"1102\" data-start=\"1081\">مبل کلاسیک پارچه&zwnj;ای</p>\n</li>\n<li data-end=\"1117\" data-start=\"1103\">\n<p data-end=\"1117\" data-start=\"1105\">مبل سلطنتی</p>\n</li>\n<li data-end=\"1140\" data-start=\"1118\">\n<p data-end=\"1140\" data-start=\"1120\">مبل کلاسیک دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1202\" data-start=\"1142\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1207\" data-start=\"1204\">\n<h3 data-end=\"1248\" data-start=\"1209\">خرید و فروش مبل کلاسیک بدون سردرگمی</h3>\n<p data-end=\"1414\" data-start=\"1250\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و سبک به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1419\" data-start=\"1416\">\n<h3 data-end=\"1461\" data-start=\"1421\">چرا دکومی برای مبل کلاسیک مناسب است؟</h3>\n<ul data-end=\"1569\" data-start=\"1463\">\n<li data-end=\"1501\" data-start=\"1463\">\n<p data-end=\"1501\" data-start=\"1465\">بازار تخصصی دکوراسیون نشیمن و منزل</p>\n</li>\n<li data-end=\"1534\" data-start=\"1502\">\n<p data-end=\"1534\" data-start=\"1504\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1569\" data-start=\"1535\">\n<p data-end=\"1569\" data-start=\"1537\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1622\" data-start=\"1571\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1627\" data-start=\"1624\">\n<h3 data-end=\"1662\" data-start=\"1629\">نکته مهم در انتخاب مبل کلاسیک</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1811\" data-start=\"1664\">به جنس چوب، نوع پارچه یا چرم، رنگ، ابعاد و هماهنگی با دکوراسیون نشیمن توجه کنید. انتخاب مناسب باعث ایجاد فضایی باشکوه، شیک و راحت در خانه خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>',NULL,'مبل کلاسیک',NULL,76,3,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"','<h2 data-end=\"230\" data-start=\"194\">مبل کلاسیک؛ شکوه و زیبایی را به نشیمن و فضای خانه خود اضافه کنید&nbsp;</h2>',NULL,NULL),
('steel-sofa','مبل استیل | خرید و فروش تخصصی مبل استیل و لوکس در دکومی','بازار تخصصی مبل استیل برای خرید و فروش انواع مبل کلاسیک، سلطنتی و لوکس با طراحی شیک و مقاوم. مشاهده مدل‌های نو و دست‌دوم و ثبت آسان آگهی','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"1f386497-e9db-4c3a-87f9-a063cb7aec3d\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"582\" data-start=\"539\">مبل استیل؛ شکوه و لوکس بودن در خانه شما</h3>\n<p data-end=\"797\" data-start=\"584\">مبل استیل با طراحی سلطنتی و جزئیات ظریف، فضایی شیک و مجلل در نشیمن یا پذیرایی ایجاد می&zwnj;کند. این مبل&zwnj;ها برای کسانی که به دکوراسیون لوکس و کلاسیک علاقه دارند، انتخابی ایده&zwnj;آل هستند و جلوه&zwnj;ای باشکوه به خانه می&zwnj;بخشند.</p>\n<p data-end=\"1024\" data-start=\"799\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش مبل استیل سریع، هدفمند و آسان انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1029\" data-start=\"1026\">\n<h3 data-end=\"1075\" data-start=\"1031\">چه مدل&zwnj;هایی در دسته مبل استیل موجود است؟</h3>\n<ul data-end=\"1178\" data-start=\"1077\">\n<li data-end=\"1095\" data-start=\"1077\">\n<p data-end=\"1095\" data-start=\"1079\">مبل استیل چوبی</p>\n</li>\n<li data-end=\"1116\" data-start=\"1096\">\n<p data-end=\"1116\" data-start=\"1098\">مبل استیل سلطنتی</p>\n</li>\n<li data-end=\"1137\" data-start=\"1117\">\n<p data-end=\"1137\" data-start=\"1119\">مبل استیل کلاسیک</p>\n</li>\n<li data-end=\"1156\" data-start=\"1138\">\n<p data-end=\"1156\" data-start=\"1140\">مبل استیل لوکس</p>\n</li>\n<li data-end=\"1178\" data-start=\"1157\">\n<p data-end=\"1178\" data-start=\"1159\">مبل استیل دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1240\" data-start=\"1180\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1245\" data-start=\"1242\">\n<h3 data-end=\"1285\" data-start=\"1247\">خرید و فروش مبل استیل بدون سردرگمی</h3>\n<p data-end=\"1451\" data-start=\"1287\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و سبک به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1456\" data-start=\"1453\">\n<h3 data-end=\"1497\" data-start=\"1458\">چرا دکومی برای مبل استیل مناسب است؟</h3>\n<ul data-end=\"1605\" data-start=\"1499\">\n<li data-end=\"1537\" data-start=\"1499\">\n<p data-end=\"1537\" data-start=\"1501\">بازار تخصصی دکوراسیون نشیمن و منزل</p>\n</li>\n<li data-end=\"1570\" data-start=\"1538\">\n<p data-end=\"1570\" data-start=\"1540\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1605\" data-start=\"1571\">\n<p data-end=\"1605\" data-start=\"1573\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1658\" data-start=\"1607\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1663\" data-start=\"1660\">\n<h3 data-end=\"1697\" data-start=\"1665\">نکته مهم در انتخاب مبل استیل</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1837\" data-start=\"1699\">به جنس چوب، نوع پارچه یا چرم، رنگ، ابعاد و هماهنگی با دکوراسیون توجه کنید. انتخاب مناسب باعث ایجاد فضای شیک، لوکس و مجلل در خانه خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>',NULL,'مبل استیل',NULL,76,4,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"','<p>مبل استیل؛ شکوه و لوکس بودن را به فضای نشیمن و پذیرایی خانه اضافه کنید</p>',NULL,NULL),
('modern-sofa','مبل مدرن | خرید و فروش تخصصی مبل مدرن و مینیمال در دکومی','بازار تخصصی مبل مدرن برای خرید و فروش انواع مبل راحتی و مینیمال با طراحی شیک و کاربردی. مشاهده مدل‌های نو و دست‌دوم و ثبت آسان آگهی','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"065b5149-0acd-410c-8803-f60b054c344a\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"573\" data-start=\"519\">مبل مدرن؛ طراحی شیک و کاربردی برای خانه&zwnj;های امروزی</h3>\n<p data-end=\"807\" data-start=\"575\">مبل مدرن با طراحی ساده، مینیمال و کاربردی، فضایی راحت و زیبا در نشیمن ایجاد می&zwnj;کند. این مبل&zwnj;ها برای کسانی که به دکوراسیون مدرن و کارآمد علاقه دارند، گزینه&zwnj;ای ایده&zwnj;آل محسوب می&zwnj;شوند و باعث ایجاد حس آرامش و دعوت&zwnj;کنندگی در خانه می&zwnj;شوند.</p>\n<p data-end=\"1033\" data-start=\"809\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش مبل مدرن سریع، هدفمند و آسان انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1038\" data-start=\"1035\">\n<h3 data-end=\"1083\" data-start=\"1040\">چه مدل&zwnj;هایی در دسته مبل مدرن موجود است؟</h3>\n<ul data-end=\"1176\" data-start=\"1085\">\n<li data-end=\"1103\" data-start=\"1085\">\n<p data-end=\"1103\" data-start=\"1087\">مبل راحتی مدرن</p>\n</li>\n<li data-end=\"1119\" data-start=\"1104\">\n<p data-end=\"1119\" data-start=\"1106\">مبل مینیمال</p>\n</li>\n<li data-end=\"1137\" data-start=\"1120\">\n<p data-end=\"1137\" data-start=\"1122\">مبل چوبی مدرن</p>\n</li>\n<li data-end=\"1155\" data-start=\"1138\">\n<p data-end=\"1155\" data-start=\"1140\">مبل چرمی مدرن</p>\n</li>\n<li data-end=\"1176\" data-start=\"1156\">\n<p data-end=\"1176\" data-start=\"1158\">مبل مدرن دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1238\" data-start=\"1178\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1243\" data-start=\"1240\">\n<h3 data-end=\"1282\" data-start=\"1245\">خرید و فروش مبل مدرن بدون سردرگمی</h3>\n<p data-end=\"1448\" data-start=\"1284\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و سبک به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1453\" data-start=\"1450\">\n<h3 data-end=\"1493\" data-start=\"1455\">چرا دکومی برای مبل مدرن مناسب است؟</h3>\n<ul data-end=\"1601\" data-start=\"1495\">\n<li data-end=\"1533\" data-start=\"1495\">\n<p data-end=\"1533\" data-start=\"1497\">بازار تخصصی دکوراسیون نشیمن و منزل</p>\n</li>\n<li data-end=\"1566\" data-start=\"1534\">\n<p data-end=\"1566\" data-start=\"1536\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1601\" data-start=\"1567\">\n<p data-end=\"1601\" data-start=\"1569\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1654\" data-start=\"1603\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1659\" data-start=\"1656\">\n<h3 data-end=\"1692\" data-start=\"1661\">نکته مهم در انتخاب مبل مدرن</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1829\" data-start=\"1694\">به ابعاد، جنس، راحتی، سبک طراحی و هماهنگی با دکوراسیون نشیمن توجه کنید. انتخاب مناسب باعث ایجاد فضای آرام، شیک و مدرن در خانه خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>',NULL,'مبل مدرن',NULL,76,5,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"','<p>مبل مدرن؛ راحتی و سبک مدرن را به نشیمن خانه شما بیاورید</p>',NULL,NULL),
('sofa-bed','مبل تخت‌خواب‌شو | خرید و فروش تخصصی مبل تخت‌خواب‌شو و چندکاره در دکومی','بازار تخصصی مبل تخت‌خواب‌شو برای خرید و فروش انواع مبل راحتی و چندکاره با قابلیت تبدیل به تخت. مشاهده مدل‌های نو و دست‌دوم و ثبت آسان آگهی','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"2498255c-c317-4da8-86a5-75a7a1e24810\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"596\" data-start=\"549\">مبل تخت&zwnj;خواب&zwnj;شو؛ راحتی و کارایی در یک محصول</h3>\n<p data-end=\"811\" data-start=\"598\">مبل تخت&zwnj;خواب&zwnj;شو ترکیبی هوشمندانه از مبل راحتی و تخت&zwnj;خواب است که فضای نشیمن شما را بهینه می&zwnj;کند. این مبل&zwnj;ها مناسب خانه&zwnj;های کوچک، مهمانان غیرمنتظره و کسانی هستند که به دنبال راحتی و کاربرد چندکاره در یک محصول هستند.</p>\n<p data-end=\"1044\" data-start=\"813\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش مبل تخت&zwnj;خواب&zwnj;شو سریع، هدفمند و آسان انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1049\" data-start=\"1046\">\n<h3 data-end=\"1101\" data-start=\"1051\">چه مدل&zwnj;هایی در دسته مبل تخت&zwnj;خواب&zwnj;شو موجود است؟</h3>\n<ul data-end=\"1235\" data-start=\"1103\">\n<li data-end=\"1128\" data-start=\"1103\">\n<p data-end=\"1128\" data-start=\"1105\">مبل تخت&zwnj;خواب&zwnj;شو راحتی</p>\n</li>\n<li data-end=\"1153\" data-start=\"1129\">\n<p data-end=\"1153\" data-start=\"1131\">مبل تخت&zwnj;خواب&zwnj;شو مدرن</p>\n</li>\n<li data-end=\"1178\" data-start=\"1154\">\n<p data-end=\"1178\" data-start=\"1156\">مبل تخت&zwnj;خواب&zwnj;شو چرمی</p>\n</li>\n<li data-end=\"1207\" data-start=\"1179\">\n<p data-end=\"1207\" data-start=\"1181\">مبل تخت&zwnj;خواب&zwnj;شو پارچه&zwnj;ای</p>\n</li>\n<li data-end=\"1235\" data-start=\"1208\">\n<p data-end=\"1235\" data-start=\"1210\">مبل تخت&zwnj;خواب&zwnj;شو دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1297\" data-start=\"1237\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1302\" data-start=\"1299\">\n<h3 data-end=\"1348\" data-start=\"1304\">خرید و فروش مبل تخت&zwnj;خواب&zwnj;شو بدون سردرگمی</h3>\n<p data-end=\"1514\" data-start=\"1350\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و سبک به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1519\" data-start=\"1516\">\n<h3 data-end=\"1566\" data-start=\"1521\">چرا دکومی برای مبل تخت&zwnj;خواب&zwnj;شو مناسب است؟</h3>\n<ul data-end=\"1674\" data-start=\"1568\">\n<li data-end=\"1606\" data-start=\"1568\">\n<p data-end=\"1606\" data-start=\"1570\">بازار تخصصی دکوراسیون نشیمن و منزل</p>\n</li>\n<li data-end=\"1639\" data-start=\"1607\">\n<p data-end=\"1639\" data-start=\"1609\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1674\" data-start=\"1640\">\n<p data-end=\"1674\" data-start=\"1642\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1727\" data-start=\"1676\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1732\" data-start=\"1729\">\n<h3 data-end=\"1772\" data-start=\"1734\">نکته مهم در انتخاب مبل تخت&zwnj;خواب&zwnj;شو</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1911\" data-start=\"1774\">به ابعاد، راحتی، جنس، سبک طراحی و قابلیت تبدیل آسان به تخت توجه کنید. انتخاب مناسب باعث ایجاد فضای کاربردی، راحت و زیبا در خانه خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>',NULL,'مبل تخت‌خواب‌شو',NULL,76,6,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',6,'follow_parents','\"[]\"','<p>مبل تخت&zwnj;خواب&zwnj;شو؛ راحتی و کارایی را در یک محصول تجربه کنید</p>',NULL,NULL),
('couch','کاناپه | خرید و فروش تخصصی کاناپه و مبل نشیمن در دکومی','بازار تخصصی کاناپه برای خرید و فروش انواع مبل راحتی، مدرن و کلاسیک. مشاهده مدل‌های نو و دست‌دوم و ثبت آسان آگهی برای خانه‌ای زیبا و راحت','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-328\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-67\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"41e72e7a-7ca6-49e3-8dcb-3e8158731380\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"571\" data-start=\"529\">کاناپه؛ راحتی و جلوه شیک در فضای نشیمن</h3>\n<p data-end=\"765\" data-start=\"573\">کاناپه یکی از عناصر کلیدی دکوراسیون نشیمن است که علاوه بر راحتی، جلوه&zwnj;ای شیک و مدرن به فضای خانه می&zwnj;دهد. انتخاب مناسب کاناپه باعث ایجاد فضایی دعوت&zwnj;کننده و دلنشین برای خانواده و مهمانان می&zwnj;شود.</p>\n<p data-end=\"989\" data-start=\"767\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش کاناپه سریع، هدفمند و آسان انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"994\" data-start=\"991\">\n<h3 data-end=\"1037\" data-start=\"996\">چه مدل&zwnj;هایی در دسته کاناپه موجود است؟</h3>\n<ul data-end=\"1144\" data-start=\"1039\">\n<li data-end=\"1055\" data-start=\"1039\">\n<p data-end=\"1055\" data-start=\"1041\">کاناپه راحتی</p>\n</li>\n<li data-end=\"1071\" data-start=\"1056\">\n<p data-end=\"1071\" data-start=\"1058\">کاناپه مدرن</p>\n</li>\n<li data-end=\"1089\" data-start=\"1072\">\n<p data-end=\"1089\" data-start=\"1074\">کاناپه کلاسیک</p>\n</li>\n<li data-end=\"1105\" data-start=\"1090\">\n<p data-end=\"1105\" data-start=\"1092\">کاناپه چرمی</p>\n</li>\n<li data-end=\"1125\" data-start=\"1106\">\n<p data-end=\"1125\" data-start=\"1108\">کاناپه پارچه&zwnj;ای</p>\n</li>\n<li data-end=\"1144\" data-start=\"1126\">\n<p data-end=\"1144\" data-start=\"1128\">کاناپه دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1206\" data-start=\"1146\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1211\" data-start=\"1208\">\n<h3 data-end=\"1248\" data-start=\"1213\">خرید و فروش کاناپه بدون سردرگمی</h3>\n<p data-end=\"1414\" data-start=\"1250\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و سبک به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1419\" data-start=\"1416\">\n<h3 data-end=\"1457\" data-start=\"1421\">چرا دکومی برای کاناپه مناسب است؟</h3>\n<ul data-end=\"1565\" data-start=\"1459\">\n<li data-end=\"1497\" data-start=\"1459\">\n<p data-end=\"1497\" data-start=\"1461\">بازار تخصصی دکوراسیون نشیمن و منزل</p>\n</li>\n<li data-end=\"1530\" data-start=\"1498\">\n<p data-end=\"1530\" data-start=\"1500\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1565\" data-start=\"1531\">\n<p data-end=\"1565\" data-start=\"1533\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1618\" data-start=\"1567\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1623\" data-start=\"1620\">\n<h3 data-end=\"1654\" data-start=\"1625\">نکته مهم در انتخاب کاناپه</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1787\" data-start=\"1656\">به ابعاد، راحتی، جنس، رنگ و هماهنگی با دکوراسیون نشیمن توجه کنید. انتخاب مناسب باعث ایجاد فضای شیک، راحت و دلنشین در خانه خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>\n</div>\n</div>\n</article>\n</div>\n<div data-edge=\"true\" aria-hidden=\"true\">&nbsp;</div>',NULL,'کاناپه',NULL,76,7,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"','<p>کاناپه؛ راحتی و زیبایی را به نشیمن و پذیرایی خانه شما اضافه کنید</p>',NULL,NULL),
('pouf-beanbag','پاف و بین‌بگ | خرید و فروش تخصصی پاف و بین‌بگ راحتی در دکومی','بازار تخصصی پاف و بین‌بگ برای خرید و فروش انواع پاف راحتی، مدرن و دست‌دوم. مشاهده مدل‌های نو و ثبت آسان آگهی برای ایجاد نشیمنی راحت و شیک','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-330\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-68\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"a21a090f-6f1d-48da-b74a-7c0f46062ce6\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"592\" data-start=\"540\">پاف و بین&zwnj;بگ؛ راحتی و انعطاف&zwnj;پذیری در فضای نشیمن</h3>\n<p data-end=\"817\" data-start=\"594\">پاف و بین&zwnj;بگ گزینه&zwnj;ای ایده&zwnj;آل برای ایجاد فضایی راحت، آزاد و مدرن در خانه هستند. این محصولات سبک و قابل حمل، مناسب برای نشستن کوتاه یا استراحت هستند و به شما امکان می&zwnj;دهند فضای نشیمن خود را به شکل منعطف و کاربردی طراحی کنید.</p>\n<p data-end=\"1047\" data-start=\"819\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش پاف و بین&zwnj;بگ سریع، هدفمند و آسان انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1052\" data-start=\"1049\">\n<h3 data-end=\"1101\" data-start=\"1054\">چه مدل&zwnj;هایی در دسته پاف و بین&zwnj;بگ موجود است؟</h3>\n<ul data-end=\"1178\" data-start=\"1103\">\n<li data-end=\"1116\" data-start=\"1103\">\n<p data-end=\"1116\" data-start=\"1105\">پاف راحتی</p>\n</li>\n<li data-end=\"1129\" data-start=\"1117\">\n<p data-end=\"1129\" data-start=\"1119\">پاف مدرن</p>\n</li>\n<li data-end=\"1142\" data-start=\"1130\">\n<p data-end=\"1142\" data-start=\"1132\">پاف چرمی</p>\n</li>\n<li data-end=\"1159\" data-start=\"1143\">\n<p data-end=\"1159\" data-start=\"1145\">بین&zwnj;بگ راحتی</p>\n</li>\n<li data-end=\"1178\" data-start=\"1160\">\n<p data-end=\"1178\" data-start=\"1162\">بین&zwnj;بگ دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1240\" data-start=\"1180\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1245\" data-start=\"1242\">\n<h3 data-end=\"1288\" data-start=\"1247\">خرید و فروش پاف و بین&zwnj;بگ بدون سردرگمی</h3>\n<p data-end=\"1454\" data-start=\"1290\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و سبک به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1459\" data-start=\"1456\">\n<h3 data-end=\"1503\" data-start=\"1461\">چرا دکومی برای پاف و بین&zwnj;بگ مناسب است؟</h3>\n<ul data-end=\"1611\" data-start=\"1505\">\n<li data-end=\"1543\" data-start=\"1505\">\n<p data-end=\"1543\" data-start=\"1507\">بازار تخصصی دکوراسیون نشیمن و منزل</p>\n</li>\n<li data-end=\"1576\" data-start=\"1544\">\n<p data-end=\"1576\" data-start=\"1546\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1611\" data-start=\"1577\">\n<p data-end=\"1611\" data-start=\"1579\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1664\" data-start=\"1613\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1669\" data-start=\"1666\">\n<h3 data-end=\"1706\" data-start=\"1671\">نکته مهم در انتخاب پاف و بین&zwnj;بگ</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1848\" data-start=\"1708\">به جنس، اندازه، راحتی، قابلیت حمل و هماهنگی با دکوراسیون نشیمن توجه کنید. انتخاب مناسب باعث ایجاد فضایی منعطف، راحت و جذاب در خانه خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>\n</div>\n</div>\n</article>\n</div>\n<div data-edge=\"true\" aria-hidden=\"true\">&nbsp;</div>',NULL,'پاف و بین‌بگ',NULL,76,8,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',8,'follow_parents','\"[]\"','<p>پاف و بین&zwnj;بگ؛ راحتی و آزادی حرکت را به فضای نشیمن خانه بیاورید</p>',NULL,NULL),
('bench-seating','نیمکت و نشیمن | خرید و فروش تخصصی نیمکت و صندلی نشیمن در دکومی','بازار تخصصی نیمکت و نشیمن برای خرید و فروش انواع نیمکت راحتی، مدرن و دست‌دوم. مشاهده مدل‌های نو و ثبت آسان آگهی برای ایجاد فضای نشیمن کاربردی و شیک','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-332\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-69\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"97b628c2-cc9d-4f7e-8c4c-a44d5ac1fc74\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"603\" data-start=\"557\">نیمکت و نشیمن؛ راحتی و کارایی در فضای خانه</h3>\n<p data-end=\"860\" data-start=\"605\">نیمکت و نشیمن گزینه&zwnj;ای ایده&zwnj;آل برای ایجاد فضایی کاربردی و راحت در خانه، ورودی یا پذیرایی هستند. این محصولات می&zwnj;توانند به عنوان نشیمن اضافی، محلی برای استراحت کوتاه یا حتی فضای ذخیره&zwnj;سازی کوچک مورد استفاده قرار بگیرند و جلوه&zwnj;ای شیک به دکوراسیون اضافه کنند.</p>\n<p data-end=\"1091\" data-start=\"862\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش نیمکت و نشیمن سریع، هدفمند و آسان انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1096\" data-start=\"1093\">\n<h3 data-end=\"1146\" data-start=\"1098\">چه مدل&zwnj;هایی در دسته نیمکت و نشیمن موجود است؟</h3>\n<ul data-end=\"1226\" data-start=\"1148\">\n<li data-end=\"1163\" data-start=\"1148\">\n<p data-end=\"1163\" data-start=\"1150\">نیمکت راحتی</p>\n</li>\n<li data-end=\"1178\" data-start=\"1164\">\n<p data-end=\"1178\" data-start=\"1166\">نیمکت مدرن</p>\n</li>\n<li data-end=\"1193\" data-start=\"1179\">\n<p data-end=\"1193\" data-start=\"1181\">نیمکت چرمی</p>\n</li>\n<li data-end=\"1208\" data-start=\"1194\">\n<p data-end=\"1208\" data-start=\"1196\">نیمکت چوبی</p>\n</li>\n<li data-end=\"1226\" data-start=\"1209\">\n<p data-end=\"1226\" data-start=\"1211\">نیمکت دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1288\" data-start=\"1228\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1293\" data-start=\"1290\">\n<h3 data-end=\"1337\" data-start=\"1295\">خرید و فروش نیمکت و نشیمن بدون سردرگمی</h3>\n<p data-end=\"1503\" data-start=\"1339\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و سبک به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1508\" data-start=\"1505\">\n<h3 data-end=\"1553\" data-start=\"1510\">چرا دکومی برای نیمکت و نشیمن مناسب است؟</h3>\n<ul data-end=\"1661\" data-start=\"1555\">\n<li data-end=\"1593\" data-start=\"1555\">\n<p data-end=\"1593\" data-start=\"1557\">بازار تخصصی دکوراسیون نشیمن و منزل</p>\n</li>\n<li data-end=\"1626\" data-start=\"1594\">\n<p data-end=\"1626\" data-start=\"1596\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1661\" data-start=\"1627\">\n<p data-end=\"1661\" data-start=\"1629\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1714\" data-start=\"1663\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1719\" data-start=\"1716\">\n<h3 data-end=\"1757\" data-start=\"1721\">نکته مهم در انتخاب نیمکت و نشیمن</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1895\" data-start=\"1759\">به جنس، راحتی، ابعاد، سبک طراحی و هماهنگی با دکوراسیون خانه توجه کنید. انتخاب مناسب باعث ایجاد فضای نشیمن کاربردی، راحت و زیبا خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>\n</div>\n</div>\n</article>\n</div>\n<div data-edge=\"true\" aria-hidden=\"true\">&nbsp;</div>',NULL,'نیمکت و نشیمن',NULL,76,9,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"','<p>نیمکت و نشیمن؛ راحتی و زیبایی را به فضای خانه و پذیرایی اضافه کنید</p>',NULL,NULL),
('sofa-frame','کلاف خام مبل | خرید و فروش تخصصی کلاف خام مبل برای تولیدکننده‌ها در دکومی','بازار تخصصی کلاف خام مبل برای تولیدکنندگان و کارگاه‌ها. خرید و فروش انواع کلاف خام چوبی و فلزی با کیفیت مناسب برای تولید مبل نو و دست‌دوم','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-334\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-70\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"44fc8e52-0301-4469-acca-4b5d23c59560\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"611\" data-start=\"570\">کلاف خام مبل؛ پایه تولید مبل با کیفیت</h3>\n<p data-end=\"822\" data-start=\"613\">کلاف خام مبل یکی از مهم&zwnj;ترین بخش&zwnj;ها در تولید انواع مبل است که کیفیت و دوام مبل نهایی را تضمین می&zwnj;کند. این کلاف&zwnj;ها معمولاً از چوب یا فلز ساخته می&zwnj;شوند و برای تولید مبل راحتی، کلاسیک، استیل یا مدرن کاربرد دارند.</p>\n<p data-end=\"1073\" data-start=\"824\">دکومی این دسته را به صورت تخصصی برای تولیدکنندگان طراحی کرده تا خرید و فروش کلاف خام مبل سریع، هدفمند و آسان انجام شود. تولیدکنندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1078\" data-start=\"1075\">\n<h3 data-end=\"1127\" data-start=\"1080\">چه مدل&zwnj;هایی در دسته کلاف خام مبل موجود است؟</h3>\n<ul data-end=\"1233\" data-start=\"1129\">\n<li data-end=\"1142\" data-start=\"1129\">\n<p data-end=\"1142\" data-start=\"1131\">کلاف چوبی</p>\n</li>\n<li data-end=\"1156\" data-start=\"1143\">\n<p data-end=\"1156\" data-start=\"1145\">کلاف فلزی</p>\n</li>\n<li data-end=\"1190\" data-start=\"1157\">\n<p data-end=\"1190\" data-start=\"1159\">کلاف استاندارد برای مبل راحتی</p>\n</li>\n<li data-end=\"1216\" data-start=\"1191\">\n<p data-end=\"1216\" data-start=\"1193\">کلاف مخصوص مبل کلاسیک</p>\n</li>\n<li data-end=\"1233\" data-start=\"1217\">\n<p data-end=\"1233\" data-start=\"1219\">کلاف دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1295\" data-start=\"1235\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1300\" data-start=\"1297\">\n<h3 data-end=\"1343\" data-start=\"1302\">خرید و فروش کلاف خام مبل بدون سردرگمی</h3>\n<p data-end=\"1520\" data-start=\"1345\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای تولیدکنندگان فراهم شود. مشاهده مدل&zwnj;ها، مقایسه جنس و ابعاد به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1525\" data-start=\"1522\">\n<h3 data-end=\"1569\" data-start=\"1527\">چرا دکومی برای کلاف خام مبل مناسب است؟</h3>\n<ul data-end=\"1683\" data-start=\"1571\">\n<li data-end=\"1609\" data-start=\"1571\">\n<p data-end=\"1609\" data-start=\"1573\">بازار تخصصی تولید و دکوراسیون منزل</p>\n</li>\n<li data-end=\"1649\" data-start=\"1610\">\n<p data-end=\"1649\" data-start=\"1612\">نمایش آگهی&zwnj;ها به تولیدکنندگان واقعی</p>\n</li>\n<li data-end=\"1683\" data-start=\"1650\">\n<p data-end=\"1683\" data-start=\"1652\">امکان مقایسه جنس، مدل و ابعاد</p>\n</li>\n</ul>\n<p data-end=\"1736\" data-start=\"1685\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1741\" data-start=\"1738\">\n<h3 data-end=\"1778\" data-start=\"1743\">نکته مهم در انتخاب کلاف خام مبل</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1916\" data-start=\"1780\">به جنس چوب یا فلز، ضخامت، اندازه و سازگاری با نوع مبل مورد نظر توجه کنید. انتخاب مناسب باعث تولید مبل با کیفیت، مقاوم و بادوام خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>\n</div>\n</div>\n</article>\n</div>\n<div data-edge=\"true\" aria-hidden=\"true\">&nbsp;</div>',NULL,'کلاف خام مبل (برای تولیدکننده‌ها)',NULL,76,10,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',10,'follow_parents','\"[]\"','<p>کلاف خام مبل؛ پایه&zwnj;ای محکم برای تولید مبل با کیفیت و متنوع</p>',NULL,NULL),
('vases-plants',NULL,NULL,NULL,NULL,'گلدان و گل مصنوعی',NULL,77,11,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[]\"',NULL,NULL,NULL),
('statues',NULL,NULL,NULL,NULL,'مجسمه و تندیس',NULL,77,12,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"',NULL,NULL,NULL),
('candles-holders',NULL,NULL,NULL,NULL,'شمع و شمعدان',NULL,77,13,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"',NULL,NULL,NULL),
('wall-hangings',NULL,NULL,NULL,NULL,'آویز و دکوری‌های دیواری',NULL,77,14,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"',NULL,NULL,NULL),
('decor-frames',NULL,NULL,NULL,NULL,'تابلو دکوراتیو و هنرهای دیواری',NULL,77,15,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"',NULL,NULL,NULL),
('decor-mirrors',NULL,NULL,NULL,NULL,'آینه‌های دکوراتیو',NULL,77,16,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"',NULL,NULL,NULL),
('decor-dishes',NULL,NULL,NULL,NULL,'ظروف دکوری (کریستال، سرامیک، رزین)',NULL,77,17,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"',NULL,NULL,NULL),
('decor-clocks',NULL,NULL,NULL,NULL,'ساعت دیواری و رومیزی',NULL,77,18,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"',NULL,NULL,NULL),
('table-decor',NULL,NULL,NULL,NULL,'وسایل دکور میز (آرایشی، پذیرایی، رومیزی)',NULL,77,19,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"',NULL,NULL,NULL),
('decor-shelves',NULL,NULL,NULL,NULL,'شلف‌ها و باکس‌های دکوری',NULL,77,20,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',10,'follow_parents','\"[]\"',NULL,NULL,NULL),
('cushions',NULL,NULL,NULL,NULL,'کوسن و روکش‌ها',NULL,77,21,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',11,'follow_parents','\"[]\"',NULL,NULL,NULL),
('decor-baskets',NULL,NULL,NULL,NULL,'سبدهای تزیینی و نظم‌دهنده',NULL,77,22,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',12,'follow_parents','\"[]\"',NULL,NULL,NULL),
('wooden-decor',NULL,NULL,NULL,NULL,'دکور چوبی (هندمید، روستیک)',NULL,77,23,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',13,'follow_parents','\"[]\"',NULL,NULL,NULL),
('metal-decor',NULL,NULL,NULL,NULL,'دکور فلزی و مدرن',NULL,77,24,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',14,'follow_parents','\"[]\"',NULL,NULL,NULL),
('luxury-accessories',NULL,NULL,NULL,NULL,'اکسسوری‌های خاص (لوکس و کلکسیونی)',NULL,77,25,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',15,'follow_parents','\"[]\"',NULL,NULL,NULL),
('carpet',NULL,NULL,'',NULL,'فرش',NULL,82,26,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[]\"','',NULL,NULL),
('kilim-gabeh',NULL,NULL,NULL,NULL,'گلیم و گبه',NULL,82,27,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"',NULL,NULL,NULL),
('rugs-doormats',NULL,NULL,NULL,NULL,'قالیچه و پادری',NULL,82,28,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"',NULL,NULL,NULL),
('carpet-flooring',NULL,NULL,NULL,NULL,'موکت و کف‌پوش نرم',NULL,82,29,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"',NULL,NULL,NULL),
('parquet-laminate',NULL,NULL,NULL,NULL,'پارکت و لمینت',NULL,82,30,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"',NULL,NULL,NULL),
('pvc-flooring',NULL,NULL,NULL,NULL,'کفپوش PVC و وینیل',NULL,82,31,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"',NULL,NULL,NULL),
('artificial-grass',NULL,NULL,NULL,NULL,'چمن مصنوعی',NULL,82,32,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"',NULL,NULL,NULL),
('tile-flooring',NULL,NULL,NULL,NULL,'سرامیک و کاشی کف',NULL,82,33,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"',NULL,NULL,NULL),
('stone-flooring',NULL,NULL,NULL,NULL,'سنگ کفپوش (مرمر، گرانیت، تراورتن)',NULL,82,34,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"',NULL,NULL,NULL),
('wood-flooring',NULL,NULL,NULL,NULL,'کفپوش چوب طبیعی (پارکت چوبی واقعی)',NULL,82,35,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',10,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-mat',NULL,NULL,NULL,NULL,'زیرانداز کودک و پلی‌مت',NULL,82,36,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',11,'follow_parents','\"[]\"',NULL,NULL,NULL),
('lounge-chair',NULL,NULL,NULL,NULL,'صندلی راحتی',NULL,81,37,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[]\"',NULL,NULL,NULL),
('dining-chair',NULL,NULL,NULL,NULL,'صندلی غذاخوری',NULL,81,38,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"',NULL,NULL,NULL),
('office-chair',NULL,NULL,NULL,NULL,'صندلی اداری و مدیریتی',NULL,81,39,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"',NULL,NULL,NULL),
('guest-chair',NULL,NULL,NULL,NULL,'صندلی پذیرایی و مهمان',NULL,81,40,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"',NULL,NULL,NULL),
('bar-stool',NULL,NULL,NULL,NULL,'صندلی بار و کانتر',NULL,81,41,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-chair',NULL,NULL,NULL,NULL,'صندلی کودک و نوجوان',NULL,81,42,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',6,'follow_parents','\"[]\"',NULL,NULL,NULL),
('folding-chair',NULL,NULL,NULL,NULL,'صندلی تاشو و جمع‌شونده',NULL,81,43,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"',NULL,NULL,NULL),
('acrylic-chair',NULL,NULL,NULL,NULL,'صندلی شیشه‌ای / اکریلیک',NULL,81,44,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"',NULL,NULL,NULL),
('classic-wood-chair',NULL,NULL,NULL,NULL,'صندلی چوبی کلاسیک',NULL,81,45,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"',NULL,NULL,NULL),
('metal-chair',NULL,NULL,NULL,NULL,'صندلی فلزی و مدرن',NULL,81,46,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',10,'follow_parents','\"[]\"',NULL,NULL,NULL),
('pouf-bench',NULL,NULL,NULL,NULL,'پاف و نیمکت نشیمن',NULL,81,47,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',11,'follow_parents','\"[]\"',NULL,NULL,NULL),
('outdoor-chair',NULL,NULL,NULL,NULL,'صندلی مخصوص فضای باز و تراس',NULL,81,48,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',12,'follow_parents','\"[]\"',NULL,NULL,NULL),
('classic-curtain',NULL,NULL,NULL,NULL,'پرده کلاسیک',NULL,83,49,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[]\"',NULL,NULL,NULL),
('modern-curtain',NULL,NULL,NULL,NULL,'پرده مدرن',NULL,83,50,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"',NULL,NULL,NULL),
('zebra-curtain',NULL,NULL,NULL,NULL,'پرده زبرا',NULL,83,51,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"',NULL,NULL,NULL),
('roman-curtain',NULL,NULL,NULL,NULL,'پرده رومی',NULL,83,52,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"',NULL,NULL,NULL),
('blind-curtain',NULL,NULL,NULL,NULL,'پرده کرکره‌ای (فلزی / چوبی / PVC)',NULL,83,53,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"',NULL,NULL,NULL),
('roller-blind',NULL,NULL,NULL,NULL,'پرده شید رول',NULL,83,54,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',6,'follow_parents','\"[]\"',NULL,NULL,NULL),
('tie-up-curtain',NULL,NULL,NULL,NULL,'پرده پانچ و گره‌ای',NULL,83,55,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"',NULL,NULL,NULL),
('sheer-curtain',NULL,NULL,NULL,NULL,'پرده حریر و تور',NULL,83,56,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',8,'follow_parents','\"[]\"',NULL,NULL,NULL),
('printed-roller',NULL,NULL,NULL,NULL,'شید رول تصویری / چاپی',NULL,83,57,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"',NULL,NULL,NULL),
('window-canopy',NULL,NULL,NULL,NULL,'سایبان و پوشش خارجی پنجره',NULL,83,58,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',10,'follow_parents','\"[]\"',NULL,NULL,NULL),
('curtain-rail',NULL,NULL,NULL,NULL,'ریل و تجهیزات نصب پرده',NULL,83,59,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',11,'follow_parents','\"[]\"',NULL,NULL,NULL),
('chandelier',NULL,NULL,NULL,NULL,'لوستر سقفی',NULL,84,60,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[]\"',NULL,NULL,NULL),
('pendant-light',NULL,NULL,NULL,NULL,'آویز سقفی',NULL,84,61,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"',NULL,NULL,NULL),
('wall-light',NULL,NULL,NULL,NULL,'چراغ دیواری (وال‌لایت)',NULL,84,62,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"',NULL,NULL,NULL),
('table-lamp',NULL,NULL,NULL,NULL,'چراغ رومیزی',NULL,84,63,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"',NULL,NULL,NULL),
('floor-lamp',NULL,NULL,NULL,NULL,'چراغ ایستاده',NULL,84,64,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"',NULL,NULL,NULL),
('recessed-light',NULL,NULL,NULL,NULL,'چراغ سقفی توکار',NULL,84,65,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',6,'follow_parents','\"[]\"',NULL,NULL,NULL),
('led-lighting',NULL,NULL,NULL,NULL,'چراغ LED و نور مخفی',NULL,84,66,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"',NULL,NULL,NULL),
('crystal-chandelier',NULL,NULL,NULL,NULL,'لوستر کریستالی',NULL,84,67,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',8,'follow_parents','\"[]\"',NULL,NULL,NULL),
('outdoor-light',NULL,NULL,NULL,NULL,'چراغ مخصوص فضای باز و باغ',NULL,84,68,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"',NULL,NULL,NULL),
('decorative-lights',NULL,NULL,NULL,NULL,'چراغ‌های تزئینی کوچک (فانوس، شمع برقی، نئون)',NULL,84,69,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',10,'follow_parents','\"[]\"',NULL,NULL,NULL),
('spotlight',NULL,NULL,NULL,NULL,'هالوژن و چراغ‌های سقفی کوچک',NULL,84,70,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',11,'follow_parents','\"[]\"',NULL,NULL,NULL),
('smart-lighting',NULL,NULL,NULL,NULL,'چراغ‌های هوشمند / اسمارت لایتینگ',NULL,84,71,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',12,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kitchen-cabinets','کابینت آشپزخانه | خرید و فروش تخصصی انواع کابینت مدرن و کلاسیک در دکومی','کابینت آشپزخانه | خرید و فروش تخصصی انواع کابینت مدرن و کلاسیک در دکومی','<h3 data-end=\"588\" data-start=\"541\">کابینت آشپزخانه؛ زیبایی و کارایی در کنار هم</h3>\n<p data-end=\"780\" data-start=\"590\">کابینت آشپزخانه قلب هر آشپزخانه&zwnj;ای است؛ علاوه بر نظم و سازماندهی، زیبایی و سبک فضا را مشخص می&zwnj;کند. انتخاب درست کابینت می&zwnj;تواند محیطی کاربردی و دلنشین برای پخت و پز و نگهداری وسایل فراهم کند.</p>\n<p data-end=\"871\" data-start=\"782\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش کابینت سریع و هدفمند انجام شود.</p>\n<hr data-end=\"876\" data-start=\"873\">\n<h3 data-end=\"928\" data-start=\"878\">چه مدل&zwnj;هایی در دسته کابینت آشپزخانه موجود است؟</h3>\n<p data-end=\"981\" data-start=\"930\">در این بخش می&zwnj;توانید انواع کابینت را مشاهده کنید:</p>\n<ul data-end=\"1122\" data-start=\"982\">\n<li data-end=\"1007\" data-start=\"982\">\n<p data-end=\"1007\" data-start=\"984\">کابینت MDF و ام&zwnj;دی&zwnj;اف</p>\n</li>\n<li data-end=\"1026\" data-start=\"1008\">\n<p data-end=\"1026\" data-start=\"1010\">کابینت هایگلاس</p>\n</li>\n<li data-end=\"1044\" data-start=\"1027\">\n<p data-end=\"1044\" data-start=\"1029\">کابینت ممبران</p>\n</li>\n<li data-end=\"1072\" data-start=\"1045\">\n<p data-end=\"1072\" data-start=\"1047\">کابینت آشپزخانه دست&zwnj;دوم</p>\n</li>\n<li data-end=\"1097\" data-start=\"1073\">\n<p data-end=\"1097\" data-start=\"1075\">کابینت مدرن و کلاسیک</p>\n</li>\n<li data-end=\"1122\" data-start=\"1098\">\n<p data-end=\"1122\" data-start=\"1100\">کابینت جزیره و کانتر</p>\n</li>\n</ul>\n<p data-end=\"1184\" data-start=\"1124\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1189\" data-start=\"1186\">\n<h3 data-end=\"1226\" data-start=\"1191\">خرید و فروش کابینت بدون سردرگمی</h3>\n<p data-end=\"1509\" data-start=\"1228\">در بازارهای عمومی، پیدا کردن کابینت مناسب میان محصولات نامرتبط دشوار است. دکومی با تمرکز روی دکوراسیون آشپزخانه، مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1381\" data-start=\"1378\">فروشندگان می&zwnj;توانند کابینت نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری داشته باشند.</p>\n<hr data-end=\"1514\" data-start=\"1511\">\n<h3 data-end=\"1561\" data-start=\"1516\">چرا دکومی برای کابینت آشپزخانه مناسب است؟</h3>\n<ul data-end=\"1716\" data-start=\"1563\">\n<li data-end=\"1597\" data-start=\"1563\">\n<p data-end=\"1597\" data-start=\"1565\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1630\" data-start=\"1598\">\n<p data-end=\"1630\" data-start=\"1600\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1671\" data-start=\"1631\">\n<p data-end=\"1671\" data-start=\"1633\">امکان مقایسه سبک&zwnj;ها، جنس و اندازه&zwnj;ها</p>\n</li>\n<li data-end=\"1716\" data-start=\"1672\">\n<p data-end=\"1716\" data-start=\"1674\">مناسب برای کابینت&zwnj;های سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1776\" data-start=\"1718\">تمرکز تخصصی باعث تجربه خرید و فروش مطمئن و سریع&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1781\" data-start=\"1778\">\n<h3 data-end=\"1821\" data-start=\"1783\">نکته مهم در انتخاب کابینت آشپزخانه</h3>\n<p data-end=\"1998\" data-start=\"1823\">به جنس، سبک، رنگ&zwnj;بندی، فضای موجود و قابلیت&zwnj;های کابینت (مانند کشو، درب نرم&zwnj;بازشو یا ریلی) توجه کنید. انتخاب مناسب کابینت باعث افزایش زیبایی، نظم و راحتی محیط آشپزخانه خواهد شد.</p>',NULL,'کابینت آشپزخانه',NULL,90,72,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[\\\"link\\\",\\\"SecurePayment\\\"]\"','<p>آشپزخانه خود را با کابینت&zwnj;های کاربردی و زیبا دکوری کنید</p>',NULL,NULL),
('kitchen-island','جزیره و کانتر آشپزخانه | خرید و فروش تخصصی جزیره و کانتر مدرن در دکومی','بازار تخصصی جزیره و کانتر آشپزخانه برای خرید و فروش انواع جزیره‌های مدرن، کانترهای کاربردی و سفارشی. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"602\" data-start=\"547\">جزیره و کانتر آشپزخانه؛ کاربرد و زیبایی در یک محصول</h3>\n<p data-end=\"846\" data-start=\"604\">جزیره و کانتر آشپزخانه یکی از عناصر کلیدی در طراحی مدرن آشپزخانه هستند. علاوه بر ایجاد فضای کار بیشتر، امکان قرار دادن سینک، اجاق یا فضای نشیمن را فراهم می&zwnj;کنند. انتخاب صحیح جزیره یا کانتر باعث بهبود عملکرد آشپزخانه و زیبایی بصری محیط می&zwnj;شود.</p>\n<p data-end=\"950\" data-start=\"848\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش جزیره و کانتر سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"955\" data-start=\"952\">\n<h3 data-end=\"1014\" data-start=\"957\">چه مدل&zwnj;هایی در دسته جزیره و کانتر آشپزخانه موجود است؟</h3>\n<p data-end=\"1074\" data-start=\"1016\">در این بخش می&zwnj;توانید انواع جزیره و کانتر را مشاهده کنید:</p>\n<ul data-end=\"1259\" data-start=\"1075\">\n<li data-end=\"1111\" data-start=\"1075\">\n<p data-end=\"1111\" data-start=\"1077\">جزیره مدرن با سطح کار MDF یا سنگ</p>\n</li>\n<li data-end=\"1133\" data-start=\"1112\">\n<p data-end=\"1133\" data-start=\"1114\">جزیره چوبی کلاسیک</p>\n</li>\n<li data-end=\"1168\" data-start=\"1134\">\n<p data-end=\"1168\" data-start=\"1136\">کانتر جزیره&zwnj;ای با کشو و کابینت</p>\n</li>\n<li data-end=\"1200\" data-start=\"1169\">\n<p data-end=\"1200\" data-start=\"1171\">کانتر آشپزخانه کوتاه و بلند</p>\n</li>\n<li data-end=\"1233\" data-start=\"1201\">\n<p data-end=\"1233\" data-start=\"1203\">جزیره با قابلیت نشیمن یا بار</p>\n</li>\n<li data-end=\"1259\" data-start=\"1234\">\n<p data-end=\"1259\" data-start=\"1236\">جزیره و کانتر دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1321\" data-start=\"1261\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1326\" data-start=\"1323\">\n<h3 data-end=\"1370\" data-start=\"1328\">خرید و فروش جزیره و کانتر بدون سردرگمی</h3>\n<p data-end=\"1659\" data-start=\"1372\">در بازارهای عمومی، پیدا کردن جزیره یا کانتر مناسب میان محصولات نامرتبط دشوار است. دکومی با تمرکز روی دکوراسیون آشپزخانه، مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1533\" data-start=\"1530\">فروشندگان می&zwnj;توانند آگهی نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1664\" data-start=\"1661\">\n<h3 data-end=\"1718\" data-start=\"1666\">چرا دکومی برای جزیره و کانتر آشپزخانه مناسب است؟</h3>\n<ul data-end=\"1875\" data-start=\"1720\">\n<li data-end=\"1754\" data-start=\"1720\">\n<p data-end=\"1754\" data-start=\"1722\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1787\" data-start=\"1755\">\n<p data-end=\"1787\" data-start=\"1757\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1824\" data-start=\"1788\">\n<p data-end=\"1824\" data-start=\"1790\">امکان مقایسه سبک&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1875\" data-start=\"1825\">\n<p data-end=\"1875\" data-start=\"1827\">مناسب برای جزیره و کانترهای سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1935\" data-start=\"1877\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1940\" data-start=\"1937\">\n<h3 data-end=\"1978\" data-start=\"1942\">نکته مهم در انتخاب جزیره و کانتر</h3>\n<p data-end=\"2148\" data-start=\"1980\">به ابعاد فضای آشپزخانه، کارایی، جنس سطح کار، قابلیت&zwnj;های ذخیره&zwnj;سازی و سبک دکوراسیون توجه کنید. انتخاب درست جزیره یا کانتر، آشپزخانه&zwnj;ای کاربردی، زیبا و منظم ایجاد می&zwnj;کند.</p>',NULL,'جزیره و کانتر آشپزخانه',NULL,90,73,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"','<p>آشپزخانه خود را با جزیره و کانترهای کاربردی و زیبا تکمیل کنید</p>',NULL,NULL),
('kitchen-chairs-stools','صندلی و چهارپایه آشپزخانه | خرید و فروش تخصصی صندلی و چهارپایه مدرن در دکومی','بازار تخصصی صندلی و چهارپایه آشپزخانه برای خرید و فروش انواع صندلی‌های مدرن، کلاسیک، میز ناهارخوری و جزیره آشپزخانه. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"637\" data-start=\"581\">صندلی و چهارپایه آشپزخانه؛ راحتی و زیبایی در کنار هم</h3>\n<p data-end=\"833\" data-start=\"639\">صندلی و چهارپایه آشپزخانه علاوه بر ایجاد جایگاه مناسب برای نشستن، بخشی از دکور آشپزخانه هستند. انتخاب مدل مناسب باعث هماهنگی با میز ناهارخوری، جزیره یا کانتر و افزایش راحتی هنگام استفاده می&zwnj;شود.</p>\n<p data-end=\"940\" data-start=\"835\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش صندلی و چهارپایه سریع، هدفمند و ساده انجام شود.</p>\n<hr data-end=\"945\" data-start=\"942\">\n<h3 data-end=\"1007\" data-start=\"947\">چه مدل&zwnj;هایی در دسته صندلی و چهارپایه آشپزخانه موجود است؟</h3>\n<p data-end=\"1070\" data-start=\"1009\">در این بخش می&zwnj;توانید انواع صندلی و چهارپایه را مشاهده کنید:</p>\n<ul data-end=\"1258\" data-start=\"1071\">\n<li data-end=\"1104\" data-start=\"1071\">\n<p data-end=\"1104\" data-start=\"1073\">صندلی ناهارخوری مدرن و کلاسیک</p>\n</li>\n<li data-end=\"1132\" data-start=\"1105\">\n<p data-end=\"1132\" data-start=\"1107\">چهارپایه جزیره آشپزخانه</p>\n</li>\n<li data-end=\"1165\" data-start=\"1133\">\n<p data-end=\"1165\" data-start=\"1135\">صندلی با قابلیت تنظیم ارتفاع</p>\n</li>\n<li data-end=\"1197\" data-start=\"1166\">\n<p data-end=\"1197\" data-start=\"1168\">صندلی با پشتی کوتاه یا بلند</p>\n</li>\n<li data-end=\"1229\" data-start=\"1198\">\n<p data-end=\"1229\" data-start=\"1200\">صندلی دسته&zwnj;دار یا بدون دسته</p>\n</li>\n<li data-end=\"1258\" data-start=\"1230\">\n<p data-end=\"1258\" data-start=\"1232\">صندلی و چهارپایه دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1320\" data-start=\"1260\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1325\" data-start=\"1322\">\n<h3 data-end=\"1372\" data-start=\"1327\">خرید و فروش صندلی و چهارپایه بدون سردرگمی</h3>\n<p data-end=\"1664\" data-start=\"1374\">در بازارهای عمومی، پیدا کردن صندلی یا چهارپایه مناسب میان محصولات نامرتبط دشوار است. دکومی با تمرکز روی دکوراسیون آشپزخانه، مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1538\" data-start=\"1535\">فروشندگان می&zwnj;توانند آگهی نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1669\" data-start=\"1666\">\n<h3 data-end=\"1726\" data-start=\"1671\">چرا دکومی برای صندلی و چهارپایه آشپزخانه مناسب است؟</h3>\n<ul data-end=\"1887\" data-start=\"1728\">\n<li data-end=\"1762\" data-start=\"1728\">\n<p data-end=\"1762\" data-start=\"1730\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1795\" data-start=\"1763\">\n<p data-end=\"1795\" data-start=\"1765\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1832\" data-start=\"1796\">\n<p data-end=\"1832\" data-start=\"1798\">امکان مقایسه سبک&zwnj;ها، جنس و راحتی</p>\n</li>\n<li data-end=\"1887\" data-start=\"1833\">\n<p data-end=\"1887\" data-start=\"1835\">مناسب برای صندلی و چهارپایه&zwnj;های سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1947\" data-start=\"1889\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1952\" data-start=\"1949\">\n<h3 data-end=\"1993\" data-start=\"1954\">نکته مهم در انتخاب صندلی و چهارپایه</h3>\n<p data-end=\"2126\" data-start=\"1995\">به راحتی نشیمن، ارتفاع، جنس، سبک و هماهنگی با میز و جزیره توجه کنید. انتخاب صحیح باعث افزایش راحتی و زیبایی محیط آشپزخانه خواهد شد.</p>',NULL,'صندلی و چهارپایه آشپزخانه',NULL,90,75,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"','<p>صندلی و چهارپایه&zwnj;های آشپزخانه خود را با سبک و راحتی دلخواه انتخاب کنید</p>',NULL,NULL),
('kitchen-hood','هود و تهویه آشپزخانه | خرید و فروش تخصصی هود و سیستم تهویه در دکومی','بازار تخصصی هود و تهویه آشپزخانه برای خرید و فروش انواع هود سقفی، مخفی، شومینه‌ای و سیستم‌های تهویه. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"601\" data-start=\"551\">هود و تهویه آشپزخانه؛ پاکیزگی و راحتی در آشپزی</h3>\n<p data-end=\"767\" data-start=\"603\">هود و سیستم تهویه آشپزخانه از اجزای کلیدی برای حفظ هوای پاکیزه، کاهش بو و دود و افزایش کیفیت آشپزی است. انتخاب هود مناسب باعث بهبود عملکرد و زیبایی آشپزخانه می&zwnj;شود.</p>\n<p data-end=\"869\" data-start=\"769\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش هود و تهویه آسان، هدفمند و سریع انجام شود.</p>\n<hr data-end=\"874\" data-start=\"871\">\n<h3 data-end=\"931\" data-start=\"876\">چه مدل&zwnj;هایی در دسته هود و تهویه آشپزخانه موجود است؟</h3>\n<p data-end=\"995\" data-start=\"933\">در این بخش می&zwnj;توانید انواع هود و سیستم تهویه را مشاهده کنید:</p>\n<ul data-end=\"1140\" data-start=\"996\">\n<li data-end=\"1020\" data-start=\"996\">\n<p data-end=\"1020\" data-start=\"998\">هود سقفی و شومینه&zwnj;ای</p>\n</li>\n<li data-end=\"1047\" data-start=\"1021\">\n<p data-end=\"1047\" data-start=\"1023\">هود مخفی و زیر کابینتی</p>\n</li>\n<li data-end=\"1064\" data-start=\"1048\">\n<p data-end=\"1064\" data-start=\"1050\">هود جزیره&zwnj;ای</p>\n</li>\n<li data-end=\"1095\" data-start=\"1065\">\n<p data-end=\"1095\" data-start=\"1067\">سیستم تهویه مطبوع آشپزخانه</p>\n</li>\n<li data-end=\"1124\" data-start=\"1096\">\n<p data-end=\"1124\" data-start=\"1098\">هود با فیلتر چربی و ذرات</p>\n</li>\n<li data-end=\"1140\" data-start=\"1125\">\n<p data-end=\"1140\" data-start=\"1127\">هود دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1202\" data-start=\"1142\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1207\" data-start=\"1204\">\n<h3 data-end=\"1249\" data-start=\"1209\">خرید و فروش هود و تهویه بدون سردرگمی</h3>\n<p data-end=\"1527\" data-start=\"1251\">در بازارهای عمومی، پیدا کردن هود مناسب میان محصولات نامرتبط دشوار است. دکومی با تمرکز روی دکوراسیون آشپزخانه، مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1401\" data-start=\"1398\">فروشندگان می&zwnj;توانند آگهی نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1532\" data-start=\"1529\">\n<h3 data-end=\"1584\" data-start=\"1534\">چرا دکومی برای هود و تهویه آشپزخانه مناسب است؟</h3>\n<ul data-end=\"1742\" data-start=\"1586\">\n<li data-end=\"1620\" data-start=\"1586\">\n<p data-end=\"1620\" data-start=\"1588\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1653\" data-start=\"1621\">\n<p data-end=\"1653\" data-start=\"1623\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1700\" data-start=\"1654\">\n<p data-end=\"1700\" data-start=\"1656\">امکان مقایسه مدل&zwnj;ها، اندازه&zwnj;ها و قابلیت&zwnj;ها</p>\n</li>\n<li data-end=\"1742\" data-start=\"1701\">\n<p data-end=\"1742\" data-start=\"1703\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1802\" data-start=\"1744\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1807\" data-start=\"1804\">\n<h3 data-end=\"1843\" data-start=\"1809\">نکته مهم در انتخاب هود و تهویه</h3>\n<p data-end=\"1974\" data-start=\"1845\">به نوع نصب، قدرت مکش، میزان صدا، سبک طراحی و ابعاد توجه کنید. هود مناسب باعث حفظ پاکیزگی، راحتی و جلوه زیبا در آشپزخانه خواهد شد.</p>',NULL,'هود و تهویه آشپزخانه',NULL,90,76,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"','<p>آشپزخانه خود را با هود و سیستم تهویه مناسب، پاکیزه و دلنشین نگه دارید</p>',NULL,NULL),
('kitchen-sink','سینک ظرفشویی | خرید و فروش تخصصی سینک آشپزخانه در دکومی','بازار تخصصی سینک ظرفشویی برای خرید و فروش انواع سینک استیل، سنگی، شیشه‌ای و تک یا دو لگنه. آگهی‌های نو و دست‌دوم در دکومی','<h3 data-end=\"569\" data-start=\"530\">سینک ظرفشویی؛ ترکیب کاربرد و زیبایی</h3>\n<p data-end=\"734\" data-start=\"571\">سینک ظرفشویی یکی از عناصر کلیدی آشپزخانه است که نقش مهمی در راحتی شستشو و نظم محیط دارد. انتخاب سینک مناسب باعث بهینه شدن فضای کار و افزایش زیبایی آشپزخانه می&zwnj;شود.</p>\n<p data-end=\"829\" data-start=\"736\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش سینک آسان، هدفمند و سریع انجام شود.</p>\n<hr data-end=\"834\" data-start=\"831\">\n<h3 data-end=\"883\" data-start=\"836\">چه مدل&zwnj;هایی در دسته سینک ظرفشویی موجود است؟</h3>\n<p data-end=\"943\" data-start=\"885\">در این بخش می&zwnj;توانید انواع سینک آشپزخانه را مشاهده کنید:</p>\n<ul data-end=\"1079\" data-start=\"944\">\n<li data-end=\"960\" data-start=\"944\">\n<p data-end=\"960\" data-start=\"946\">سینک تک لگنه</p>\n</li>\n<li data-end=\"977\" data-start=\"961\">\n<p data-end=\"977\" data-start=\"963\">سینک دو لگنه</p>\n</li>\n<li data-end=\"992\" data-start=\"978\">\n<p data-end=\"992\" data-start=\"980\">سینک استیل</p>\n</li>\n<li data-end=\"1015\" data-start=\"993\">\n<p data-end=\"1015\" data-start=\"995\">سینک سنگی و کوارتز</p>\n</li>\n<li data-end=\"1039\" data-start=\"1016\">\n<p data-end=\"1039\" data-start=\"1018\">سینک شیشه&zwnj;ای و مدرن</p>\n</li>\n<li data-end=\"1062\" data-start=\"1040\">\n<p data-end=\"1062\" data-start=\"1042\">سینک توکار و روکار</p>\n</li>\n<li data-end=\"1079\" data-start=\"1063\">\n<p data-end=\"1079\" data-start=\"1065\">سینک دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1141\" data-start=\"1081\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1146\" data-start=\"1143\">\n<h3 data-end=\"1189\" data-start=\"1148\">خرید و فروش سینک ظرفشویی بدون سردرگمی</h3>\n<p data-end=\"1395\" data-start=\"1191\">دکومی با تمرکز روی دکوراسیون آشپزخانه مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1269\" data-start=\"1266\">فروشندگان می&zwnj;توانند سینک نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1400\" data-start=\"1397\">\n<h3 data-end=\"1444\" data-start=\"1402\">چرا دکومی برای سینک ظرفشویی مناسب است؟</h3>\n<ul data-end=\"1592\" data-start=\"1446\">\n<li data-end=\"1480\" data-start=\"1446\">\n<p data-end=\"1480\" data-start=\"1448\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1513\" data-start=\"1481\">\n<p data-end=\"1513\" data-start=\"1483\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1550\" data-start=\"1514\">\n<p data-end=\"1550\" data-start=\"1516\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1592\" data-start=\"1551\">\n<p data-end=\"1592\" data-start=\"1553\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1652\" data-start=\"1594\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1657\" data-start=\"1654\">\n<h3 data-end=\"1694\" data-start=\"1659\">نکته مهم در انتخاب سینک ظرفشویی</h3>\n<p data-end=\"1843\" data-start=\"1696\">به جنس، تعداد لگن، عمق لگن، نوع نصب و هماهنگی با سبک کابینت&zwnj;ها توجه کنید. سینک مناسب باعث راحتی در آشپزی و شستشو و جلوه&zwnj;ای زیبا در آشپزخانه می&zwnj;شود.</p>',NULL,'سینک ظرفشویی',NULL,90,77,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"','<p>سینک آشپزخانه مناسب را انتخاب کنید تا شستشو راحت و آشپزخانه&zwnj;ای زیبا داشته باشید</p>',NULL,NULL),
('kitchen-shelves','قفسه و شلف آشپزخانه | خرید و فروش تخصصی قفسه و شلف مدرن در دکومی','قفسه و شلف آشپزخانه | خرید و فروش تخصصی قفسه و شلف مدرن در دکومی','<h3 data-end=\"597\" data-start=\"549\">قفسه و شلف آشپزخانه؛ نظم و زیبایی در کنار هم</h3>\n<p data-end=\"775\" data-start=\"599\">قفسه و شلف آشپزخانه کمک می&zwnj;کند وسایل آشپزخانه منظم و در دسترس باشند و فضای ذخیره&zwnj;سازی بیشتری ایجاد می&zwnj;کنند. انتخاب مناسب شلف یا قفسه باعث بهبود کارایی و زیبایی آشپزخانه می&zwnj;شود.</p>\n<p data-end=\"876\" data-start=\"777\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش قفسه و شلف سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"881\" data-start=\"878\">\n<h3 data-end=\"937\" data-start=\"883\">چه مدل&zwnj;هایی در دسته قفسه و شلف آشپزخانه موجود است؟</h3>\n<p data-end=\"994\" data-start=\"939\">در این بخش می&zwnj;توانید انواع قفسه و شلف را مشاهده کنید:</p>\n<ul data-end=\"1129\" data-start=\"995\">\n<li data-end=\"1018\" data-start=\"995\">\n<p data-end=\"1018\" data-start=\"997\">شلف دیواری آشپزخانه</p>\n</li>\n<li data-end=\"1035\" data-start=\"1019\">\n<p data-end=\"1035\" data-start=\"1021\">قفسه کابینتی</p>\n</li>\n<li data-end=\"1061\" data-start=\"1036\">\n<p data-end=\"1061\" data-start=\"1038\">شلف طبقه&zwnj;ای و ماژولار</p>\n</li>\n<li data-end=\"1084\" data-start=\"1062\">\n<p data-end=\"1084\" data-start=\"1064\">شلف مدرن و مینیمال</p>\n</li>\n<li data-end=\"1106\" data-start=\"1085\">\n<p data-end=\"1106\" data-start=\"1087\">قفسه فلزی یا چوبی</p>\n</li>\n<li data-end=\"1129\" data-start=\"1107\">\n<p data-end=\"1129\" data-start=\"1109\">قفسه و شلف دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1191\" data-start=\"1131\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1196\" data-start=\"1193\">\n<h3 data-end=\"1237\" data-start=\"1198\">خرید و فروش قفسه و شلف بدون سردرگمی</h3>\n<p data-end=\"1450\" data-start=\"1239\">دکومی با تمرکز روی دکوراسیون آشپزخانه مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1317\" data-start=\"1314\">فروشندگان می&zwnj;توانند شلف یا قفسه نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1455\" data-start=\"1452\">\n<h3 data-end=\"1506\" data-start=\"1457\">چرا دکومی برای قفسه و شلف آشپزخانه مناسب است؟</h3>\n<ul data-end=\"1654\" data-start=\"1508\">\n<li data-end=\"1542\" data-start=\"1508\">\n<p data-end=\"1542\" data-start=\"1510\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1575\" data-start=\"1543\">\n<p data-end=\"1575\" data-start=\"1545\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1612\" data-start=\"1576\">\n<p data-end=\"1612\" data-start=\"1578\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1654\" data-start=\"1613\">\n<p data-end=\"1654\" data-start=\"1615\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1714\" data-start=\"1656\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1719\" data-start=\"1716\">\n<h3 data-end=\"1754\" data-start=\"1721\">نکته مهم در انتخاب قفسه و شلف</h3>\n<p data-end=\"1900\" data-start=\"1756\">به جنس، ابعاد، تعداد طبقات، قابلیت نصب و هماهنگی با سبک کابینت&zwnj;ها توجه کنید. انتخاب درست شلف یا قفسه باعث نظم، راحتی و زیبایی آشپزخانه خواهد شد.</p>',NULL,'قفسه و شلف آشپزخانه',NULL,90,78,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',6,'follow_parents','\"[]\"','<p>قفسه و شلف مناسب آشپزخانه را انتخاب کنید و نظم و زیبایی فضا را افزایش دهید</p>',NULL,NULL),
('kitchen-lighting','نورپردازی آشپزخانه | خرید و فروش تخصصی چراغ و نورپردازی آشپزخانه در دکومی','نورپردازی آشپزخانه | خرید و فروش تخصصی چراغ و نورپردازی آشپزخانه در دکومی','<h3 data-end=\"587\" data-start=\"538\">نورپردازی آشپزخانه؛ زیبایی و کارایی در یک قاب</h3>\n<p data-end=\"757\" data-start=\"589\">نورپردازی آشپزخانه نقش مهمی در کارایی، جلوه دکوراسیون و راحتی هنگام آشپزی دارد. انتخاب چراغ و نور مناسب باعث افزایش روشنایی، کاهش خستگی چشم و ایجاد فضایی دلنشین می&zwnj;شود.</p>\n<p data-end=\"857\" data-start=\"759\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش نورپردازی سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"862\" data-start=\"859\">\n<h3 data-end=\"917\" data-start=\"864\">چه مدل&zwnj;هایی در دسته نورپردازی آشپزخانه موجود است؟</h3>\n<p data-end=\"986\" data-start=\"919\">در این بخش می&zwnj;توانید انواع چراغ و سیستم نورپردازی را مشاهده کنید:</p>\n<ul data-end=\"1130\" data-start=\"987\">\n<li data-end=\"1009\" data-start=\"987\">\n<p data-end=\"1009\" data-start=\"989\">چراغ سقفی آشپزخانه</p>\n</li>\n<li data-end=\"1037\" data-start=\"1010\">\n<p data-end=\"1037\" data-start=\"1012\">چراغ آویز جزیره و کانتر</p>\n</li>\n<li data-end=\"1061\" data-start=\"1038\">\n<p data-end=\"1061\" data-start=\"1040\">چراغ LED زیرکابینتی</p>\n</li>\n<li data-end=\"1085\" data-start=\"1062\">\n<p data-end=\"1085\" data-start=\"1064\">چراغ توکار و هالوژن</p>\n</li>\n<li data-end=\"1113\" data-start=\"1086\">\n<p data-end=\"1113\" data-start=\"1088\">نورپردازی مدرن و کلاسیک</p>\n</li>\n<li data-end=\"1130\" data-start=\"1114\">\n<p data-end=\"1130\" data-start=\"1116\">چراغ دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1192\" data-start=\"1132\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1197\" data-start=\"1194\">\n<h3 data-end=\"1237\" data-start=\"1199\">خرید و فروش نورپردازی بدون سردرگمی</h3>\n<p data-end=\"1448\" data-start=\"1239\">دکومی با تمرکز روی دکوراسیون آشپزخانه مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1317\" data-start=\"1314\">فروشندگان می&zwnj;توانند نورپردازی نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1453\" data-start=\"1450\">\n<h3 data-end=\"1503\" data-start=\"1455\">چرا دکومی برای نورپردازی آشپزخانه مناسب است؟</h3>\n<ul data-end=\"1652\" data-start=\"1505\">\n<li data-end=\"1539\" data-start=\"1505\">\n<p data-end=\"1539\" data-start=\"1507\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1572\" data-start=\"1540\">\n<p data-end=\"1572\" data-start=\"1542\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1610\" data-start=\"1573\">\n<p data-end=\"1610\" data-start=\"1575\">امکان مقایسه مدل&zwnj;ها، سبک و اندازه</p>\n</li>\n<li data-end=\"1652\" data-start=\"1611\">\n<p data-end=\"1652\" data-start=\"1613\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1712\" data-start=\"1654\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1717\" data-start=\"1714\">\n<h3 data-end=\"1760\" data-start=\"1719\">نکته مهم در انتخاب نورپردازی آشپزخانه</h3>\n<p data-end=\"1902\" data-start=\"1762\">به میزان نور مورد نیاز، سبک دکوراسیون، مکان نصب و نوع چراغ توجه کنید. انتخاب نورپردازی مناسب باعث آشپزخانه&zwnj;ای کاربردی، روشن و جذاب خواهد شد.</p>',NULL,'نورپردازی آشپزخانه',NULL,90,79,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"','<p>بازار تخصصی نورپردازی آشپزخانه برای خرید و فروش انواع چراغ سقفی، آویز، LED و نورپردازی مدرن. آگهی&zwnj;های نو و دست&zwnj;دوم در دکومی</p>',NULL,NULL),
('kitchen-decor','اکسسوری و ظروف دکوری آشپزخانه | خرید و فروش تخصصی لوازم تزئینی آشپزخانه در دکومی','بازار تخصصی اکسسوری و ظروف دکوری آشپزخانه برای خرید و فروش انواع لوازم تزئینی، ظروف سرو و تزیینی نو و دست‌دوم. آگهی‌های آشپزخانه را در دکومی مشاهده کنید','<h1 data-end=\"656\" data-start=\"596\">اکسسوری و ظروف دکوری آشپزخانه؛ تزئین و کاربرد در یک نگاه</h1>\n<p data-end=\"866\" data-start=\"658\">اکسسوری و ظروف دکوری آشپزخانه علاوه بر کاربرد، جلوه و زیبایی آشپزخانه را تکمیل می&zwnj;کنند. از ظروف سرو، جا ادویه، گلدان و جا قاشقی گرفته تا انواع لوازم تزئینی، هر قطعه می&zwnj;تواند فضای آشپزخانه را منحصر به فرد کند.</p>\n<p data-end=\"977\" data-start=\"868\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش اکسسوری و ظروف دکوری سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"982\" data-start=\"979\">\n<h2 data-end=\"1048\" data-start=\"984\">چه مدل&zwnj;هایی در دسته اکسسوری و ظروف دکوری آشپزخانه موجود است؟</h2>\n<p data-end=\"1115\" data-start=\"1050\">در این بخش می&zwnj;توانید انواع اکسسوری و ظروف دکوری را مشاهده کنید:</p>\n<ul data-end=\"1259\" data-start=\"1116\">\n<li data-end=\"1138\" data-start=\"1116\">\n<p data-end=\"1138\" data-start=\"1118\">ظروف سرو و پذیرایی</p>\n</li>\n<li data-end=\"1168\" data-start=\"1139\">\n<p data-end=\"1168\" data-start=\"1141\">ظروف دکوری چوبی و شیشه&zwnj;ای</p>\n</li>\n<li data-end=\"1192\" data-start=\"1169\">\n<p data-end=\"1192\" data-start=\"1171\">جا ادویه و جا قاشقی</p>\n</li>\n<li data-end=\"1217\" data-start=\"1193\">\n<p data-end=\"1217\" data-start=\"1195\">گلدان و لوازم تزئینی</p>\n</li>\n<li data-end=\"1239\" data-start=\"1218\">\n<p data-end=\"1239\" data-start=\"1220\">سینی و میز تزئینی</p>\n</li>\n<li data-end=\"1259\" data-start=\"1240\">\n<p data-end=\"1259\" data-start=\"1242\">اکسسوری دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1321\" data-start=\"1261\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1326\" data-start=\"1323\">\n<h2 data-end=\"1377\" data-start=\"1328\">خرید و فروش اکسسوری و ظروف دکوری بدون سردرگمی</h2>\n<p data-end=\"1586\" data-start=\"1379\">دکومی با تمرکز روی دکوراسیون آشپزخانه مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1457\" data-start=\"1454\">فروشندگان می&zwnj;توانند اکسسوری نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1591\" data-start=\"1588\">\n<h2 data-end=\"1652\" data-start=\"1593\">چرا دکومی برای اکسسوری و ظروف دکوری آشپزخانه مناسب است؟</h2>\n<ul data-end=\"1800\" data-start=\"1654\">\n<li data-end=\"1688\" data-start=\"1654\">\n<p data-end=\"1688\" data-start=\"1656\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1721\" data-start=\"1689\">\n<p data-end=\"1721\" data-start=\"1691\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1755\" data-start=\"1722\">\n<p data-end=\"1755\" data-start=\"1724\">امکان مقایسه سبک، جنس و ابعاد</p>\n</li>\n<li data-end=\"1800\" data-start=\"1756\">\n<p data-end=\"1800\" data-start=\"1758\">مناسب برای محصولات تزئینی نو یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1860\" data-start=\"1802\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1865\" data-start=\"1862\">\n<h2 data-end=\"1910\" data-start=\"1867\">نکته مهم در انتخاب اکسسوری و ظروف دکوری</h2>\n<p data-end=\"2050\" data-start=\"1912\">به جنس، سبک، هماهنگی با دکور آشپزخانه و کاربرد وسایل توجه کنید. انتخاب درست اکسسوری و ظروف باعث آشپزخانه&zwnj;ای زیبا، منظم و کاربردی خواهد شد.</p>',NULL,'اکسسوری و ظروف دکوری آشپزخانه',NULL,90,80,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',8,'follow_parents','\"[]\"','<p>اکسسوری و ظروف دکوری مناسب آشپزخانه، زیبایی و نظم فضا را دوچندان می&zwnj;کند</p>',NULL,NULL),
('back-splash','بک‌اسپلش و بین کابینتی | خرید و فروش تخصصی بک‌اسپلش آشپزخانه در دکومی','بازار تخصصی بک‌اسپلش و بین کابینتی برای خرید و فروش انواع کاشی، شیشه، استیل و سنگ بین کابینتی آشپزخانه. آگهی‌های نو و دست‌دوم در دکومی','<h2 data-end=\"620\" data-start=\"567\">بک&zwnj;اسپلش و بین کابینتی؛ ترکیبی از زیبایی و کارایی</h2>\n<p data-end=\"869\" data-start=\"622\">بک&zwnj;اسپلش و بین کابینتی یکی از عناصر کلیدی آشپزخانه است که علاوه بر محافظت از دیوار در برابر رطوبت، چربی و پاشش مواد غذایی، جلوه دکوراسیون آشپزخانه را تکمیل می&zwnj;کند. انتخاب مناسب بک&zwnj;اسپلش باعث هماهنگی با کابینت، کانتر و سایر تجهیزات آشپزخانه می&zwnj;شود.</p>\n<p data-end=\"982\" data-start=\"871\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش بک&zwnj;اسپلش و بین کابینتی سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"987\" data-start=\"984\">\n<h3 data-end=\"1046\" data-start=\"989\">چه مدل&zwnj;هایی در دسته بک&zwnj;اسپلش و بین کابینتی موجود است؟</h3>\n<p data-end=\"1115\" data-start=\"1048\">در این بخش می&zwnj;توانید انواع بک&zwnj;اسپلش و بین کابینتی را مشاهده کنید:</p>\n<ul data-end=\"1253\" data-start=\"1116\">\n<li data-end=\"1136\" data-start=\"1116\">\n<p data-end=\"1136\" data-start=\"1118\">بک&zwnj;اسپلش شیشه&zwnj;ای</p>\n</li>\n<li data-end=\"1154\" data-start=\"1137\">\n<p data-end=\"1154\" data-start=\"1139\">بک&zwnj;اسپلش سنگی</p>\n</li>\n<li data-end=\"1175\" data-start=\"1155\">\n<p data-end=\"1175\" data-start=\"1157\">بک&zwnj;اسپلش سرامیکی</p>\n</li>\n<li data-end=\"1200\" data-start=\"1176\">\n<p data-end=\"1200\" data-start=\"1178\">بک&zwnj;اسپلش فلزی و مدرن</p>\n</li>\n<li data-end=\"1232\" data-start=\"1201\">\n<p data-end=\"1232\" data-start=\"1203\">بک&zwnj;اسپلش طرح چوب یا مینیمال</p>\n</li>\n<li data-end=\"1253\" data-start=\"1233\">\n<p data-end=\"1253\" data-start=\"1235\">بک&zwnj;اسپلش دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1315\" data-start=\"1255\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1320\" data-start=\"1317\">\n<h3 data-end=\"1373\" data-start=\"1322\">خرید و فروش بک&zwnj;اسپلش و بین کابینتی بدون سردرگمی</h3>\n<p data-end=\"1583\" data-start=\"1375\">دکومی با تمرکز روی دکوراسیون آشپزخانه مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1453\" data-start=\"1450\">فروشندگان می&zwnj;توانند بک&zwnj;اسپلش نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1588\" data-start=\"1585\">\n<h3 data-end=\"1642\" data-start=\"1590\">چرا دکومی برای بک&zwnj;اسپلش و بین کابینتی مناسب است؟</h3>\n<ul data-end=\"1788\" data-start=\"1644\">\n<li data-end=\"1678\" data-start=\"1644\">\n<p data-end=\"1678\" data-start=\"1646\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1711\" data-start=\"1679\">\n<p data-end=\"1711\" data-start=\"1681\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1746\" data-start=\"1712\">\n<p data-end=\"1746\" data-start=\"1714\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n<li data-end=\"1788\" data-start=\"1747\">\n<p data-end=\"1788\" data-start=\"1749\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1848\" data-start=\"1790\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1853\" data-start=\"1850\">\n<h3 data-end=\"1900\" data-start=\"1855\">نکته مهم در انتخاب بک&zwnj;اسپلش و بین کابینتی</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"2058\" data-start=\"1902\">به جنس، طرح، مقاومت در برابر رطوبت و چربی، ابعاد و هماهنگی با کابینت و کانتر توجه کنید. انتخاب صحیح بک&zwnj;اسپلش باعث آشپزخانه&zwnj;ای کاربردی، زیبا و منظم خواهد شد.</p>',NULL,'بک‌اسپلش یا بین کابینتی',NULL,90,81,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"','<p>بک&zwnj;اسپلش آشپزخانه مناسب انتخاب کنید و زیبایی و تمیزی آشپزخانه را دوچندان کنید</p>',NULL,NULL),
('bedroom-bed-set','تخت خواب و سرویس خواب | خرید و فروش تخصصی سرویس خواب در دکومی','بازار تخصصی تخت خواب و سرویس خواب برای خرید و فروش انواع تخت دو نفره، یک نفره، کودک و نوجوان، همراه با کمد و دراور. آگهی‌های نو و دست‌دوم در دکومی','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"3d746522-774a-45ee-aa40-c1485f9c5675\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"597\" data-start=\"546\">تخت خواب و سرویس خواب؛ راحتی و زیبایی در یک قاب</h3>\n<p data-end=\"799\" data-start=\"599\">تخت خواب و سرویس خواب از مهم&zwnj;ترین عناصر دکوراسیون اتاق خواب هستند که علاوه بر راحتی خواب، جلوه&zwnj;ای زیبا و هماهنگ با فضای اتاق ایجاد می&zwnj;کنند. انتخاب سرویس خواب مناسب باعث نظم، دوام و زیبایی محیط می&zwnj;شود.</p>\n<p data-end=\"906\" data-start=\"801\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش تخت و سرویس خواب سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"911\" data-start=\"908\">\n<h3 data-end=\"969\" data-start=\"913\">چه مدل&zwnj;هایی در دسته تخت خواب و سرویس خواب موجود است؟</h3>\n<p data-end=\"1026\" data-start=\"971\">در این بخش می&zwnj;توانید انواع سرویس خواب را مشاهده کنید:</p>\n<ul data-end=\"1168\" data-start=\"1027\">\n<li data-end=\"1042\" data-start=\"1027\">\n<p data-end=\"1042\" data-start=\"1029\">تخت دو نفره</p>\n</li>\n<li data-end=\"1058\" data-start=\"1043\">\n<p data-end=\"1058\" data-start=\"1045\">تخت یک نفره</p>\n</li>\n<li data-end=\"1080\" data-start=\"1059\">\n<p data-end=\"1080\" data-start=\"1061\">تخت کودک و نوجوان</p>\n</li>\n<li data-end=\"1103\" data-start=\"1081\">\n<p data-end=\"1103\" data-start=\"1083\">تخت با کمد و دراور</p>\n</li>\n<li data-end=\"1123\" data-start=\"1104\">\n<p data-end=\"1123\" data-start=\"1106\">تخت فلزی و چوبی</p>\n</li>\n<li data-end=\"1152\" data-start=\"1124\">\n<p data-end=\"1152\" data-start=\"1126\">سرویس خواب مدرن و کلاسیک</p>\n</li>\n<li data-end=\"1168\" data-start=\"1153\">\n<p data-end=\"1168\" data-start=\"1155\">تخت دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1230\" data-start=\"1170\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1235\" data-start=\"1232\">\n<h3 data-end=\"1282\" data-start=\"1237\">خرید و فروش تخت و سرویس خواب بدون سردرگمی</h3>\n<p data-end=\"1495\" data-start=\"1284\">دکومی با تمرکز روی دکوراسیون اتاق خواب مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1363\" data-start=\"1360\">فروشندگان می&zwnj;توانند سرویس خواب نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1500\" data-start=\"1497\">\n<h3 data-end=\"1553\" data-start=\"1502\">چرا دکومی برای تخت خواب و سرویس خواب مناسب است؟</h3>\n<ul data-end=\"1702\" data-start=\"1555\">\n<li data-end=\"1590\" data-start=\"1555\">\n<p data-end=\"1590\" data-start=\"1557\">بازار تخصصی دکوراسیون اتاق خواب</p>\n</li>\n<li data-end=\"1623\" data-start=\"1591\">\n<p data-end=\"1623\" data-start=\"1593\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1660\" data-start=\"1624\">\n<p data-end=\"1660\" data-start=\"1626\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1702\" data-start=\"1661\">\n<p data-end=\"1702\" data-start=\"1663\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1762\" data-start=\"1704\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1767\" data-start=\"1764\">\n<h3 data-end=\"1813\" data-start=\"1769\">نکته مهم در انتخاب تخت خواب و سرویس خواب</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1952\" data-start=\"1815\">به ابعاد، جنس، طراحی، دوام و هماهنگی با دکوراسیون اتاق توجه کنید. انتخاب سرویس خواب مناسب باعث راحتی، آرامش و جلوه زیبا در اتاق خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>',NULL,'تخت خواب و سرویس خواب',NULL,91,82,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[\\\"link\\\"]\"','<p>تخت خواب مناسب، آرامش و راحتی خواب شما را تضمین می&zwnj;کند</p>',NULL,NULL),
('clothes-rack','کمد و رگال | خرید و فروش تخصصی کمد و رگال لباس در دکومی','بازار تخصصی کمد و رگال برای خرید و فروش انواع کمد ایستاده، دیواری، رگال لباس و کمد دست‌دوم. آگهی‌های نو و دست‌دوم در دکومی','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"bb080fb1-1fc1-4469-9b72-d23c26db8afd\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"571\" data-start=\"525\">کمد و رگال؛ نظم و زیبایی در دکوراسیون خانه</h3>\n<p data-end=\"783\" data-start=\"573\">کمد و رگال از اجزای مهم اتاق خواب و فضاهای ذخیره&zwnj;سازی هستند که علاوه بر نظم&zwnj;دهی، جلوه&zwnj;ای زیبا به دکوراسیون می&zwnj;دهند. انتخاب مناسب کمد و رگال باعث استفاده بهینه از فضا و راحتی در دسترسی به لباس&zwnj;ها و وسایل می&zwnj;شود.</p>\n<p data-end=\"884\" data-start=\"785\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش کمد و رگال سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"889\" data-start=\"886\">\n<h3 data-end=\"936\" data-start=\"891\">چه مدل&zwnj;هایی در دسته کمد و رگال موجود است؟</h3>\n<p data-end=\"993\" data-start=\"938\">در این بخش می&zwnj;توانید انواع کمد و رگال را مشاهده کنید:</p>\n<ul data-end=\"1105\" data-start=\"994\">\n<li data-end=\"1009\" data-start=\"994\">\n<p data-end=\"1009\" data-start=\"996\">کمد ایستاده</p>\n</li>\n<li data-end=\"1024\" data-start=\"1010\">\n<p data-end=\"1024\" data-start=\"1012\">کمد دیواری</p>\n</li>\n<li data-end=\"1043\" data-start=\"1025\">\n<p data-end=\"1043\" data-start=\"1027\">رگال لباس آزاد</p>\n</li>\n<li data-end=\"1066\" data-start=\"1044\">\n<p data-end=\"1066\" data-start=\"1046\">کمد با کشو و دراور</p>\n</li>\n<li data-end=\"1089\" data-start=\"1067\">\n<p data-end=\"1089\" data-start=\"1069\">کمد مدرن و مینیمال</p>\n</li>\n<li data-end=\"1105\" data-start=\"1090\">\n<p data-end=\"1105\" data-start=\"1092\">کمد دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1167\" data-start=\"1107\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1172\" data-start=\"1169\">\n<h3 data-end=\"1213\" data-start=\"1174\">خرید و فروش کمد و رگال بدون سردرگمی</h3>\n<p data-end=\"1422\" data-start=\"1215\">دکومی با تمرکز روی دکوراسیون منزل مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1289\" data-start=\"1286\">فروشندگان می&zwnj;توانند کمد یا رگال نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1427\" data-start=\"1424\">\n<h3 data-end=\"1469\" data-start=\"1429\">چرا دکومی برای کمد و رگال مناسب است؟</h3>\n<ul data-end=\"1613\" data-start=\"1471\">\n<li data-end=\"1501\" data-start=\"1471\">\n<p data-end=\"1501\" data-start=\"1473\">بازار تخصصی دکوراسیون منزل</p>\n</li>\n<li data-end=\"1534\" data-start=\"1502\">\n<p data-end=\"1534\" data-start=\"1504\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1571\" data-start=\"1535\">\n<p data-end=\"1571\" data-start=\"1537\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1613\" data-start=\"1572\">\n<p data-end=\"1613\" data-start=\"1574\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1673\" data-start=\"1615\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1678\" data-start=\"1675\">\n<h3 data-end=\"1713\" data-start=\"1680\">نکته مهم در انتخاب کمد و رگال</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1860\" data-start=\"1715\">به ابعاد، تعداد کشو و طبقات، جنس، طراحی و هماهنگی با دکوراسیون اتاق توجه کنید. انتخاب کمد و رگال مناسب باعث نظم، راحتی و زیبایی در خانه خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>',NULL,'کمد و رگال',NULL,91,83,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"','<p>کمد و رگال مناسب، نظم و دسترسی آسان به لباس&zwnj;ها و وسایل شما را تضمین می&zwnj;کند</p>',NULL,NULL),
('bedroom-mirror','آینه اتاق خواب | خرید و فروش تخصصی آینه دکوراتیو در دکومی','آینه اتاق خواب | خرید و فروش تخصصی آینه دکوراتیو در دکومی','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-282\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-44\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"6b16e759-6ed1-4e88-9690-4637d7e5a2a2\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"557\" data-start=\"512\">آینه اتاق خواب؛ زیبایی و کاربرد در یک قاب</h3>\n<p data-end=\"745\" data-start=\"559\">آینه اتاق خواب علاوه بر کاربرد اصلی خود برای بازتاب نور و بزرگ&zwnj;تر نشان دادن فضا، نقش مهمی در دکوراسیون و زیبایی اتاق دارد. انتخاب آینه مناسب باعث هماهنگی با سبک اتاق و دیگر وسایل می&zwnj;شود.</p>\n<p data-end=\"850\" data-start=\"747\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش آینه اتاق خواب سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"855\" data-start=\"852\">\n<h3 data-end=\"906\" data-start=\"857\">چه مدل&zwnj;هایی در دسته آینه اتاق خواب موجود است؟</h3>\n<p data-end=\"967\" data-start=\"908\">در این بخش می&zwnj;توانید انواع آینه اتاق خواب را مشاهده کنید:</p>\n<ul data-end=\"1062\" data-start=\"968\">\n<li data-end=\"980\" data-start=\"968\">\n<p data-end=\"980\" data-start=\"970\">آینه قدی</p>\n</li>\n<li data-end=\"996\" data-start=\"981\">\n<p data-end=\"996\" data-start=\"983\">آینه دیواری</p>\n</li>\n<li data-end=\"1021\" data-start=\"997\">\n<p data-end=\"1021\" data-start=\"999\">آینه دکوراتیو و مدرن</p>\n</li>\n<li data-end=\"1045\" data-start=\"1022\">\n<p data-end=\"1045\" data-start=\"1024\">آینه قاب&zwnj;دار و ساده</p>\n</li>\n<li data-end=\"1062\" data-start=\"1046\">\n<p data-end=\"1062\" data-start=\"1048\">آینه دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1124\" data-start=\"1064\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1129\" data-start=\"1126\">\n<h3 data-end=\"1174\" data-start=\"1131\">خرید و فروش آینه اتاق خواب بدون سردرگمی</h3>\n<p data-end=\"1376\" data-start=\"1176\">دکومی با تمرکز روی دکوراسیون منزل مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1250\" data-start=\"1247\">فروشندگان می&zwnj;توانند آینه نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1381\" data-start=\"1378\">\n<h3 data-end=\"1427\" data-start=\"1383\">چرا دکومی برای آینه اتاق خواب مناسب است؟</h3>\n<ul data-end=\"1572\" data-start=\"1429\">\n<li data-end=\"1459\" data-start=\"1429\">\n<p data-end=\"1459\" data-start=\"1431\">بازار تخصصی دکوراسیون منزل</p>\n</li>\n<li data-end=\"1492\" data-start=\"1460\">\n<p data-end=\"1492\" data-start=\"1462\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1530\" data-start=\"1493\">\n<p data-end=\"1530\" data-start=\"1495\">امکان مقایسه مدل&zwnj;ها، اندازه و سبک</p>\n</li>\n<li data-end=\"1572\" data-start=\"1531\">\n<p data-end=\"1572\" data-start=\"1533\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1632\" data-start=\"1574\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1637\" data-start=\"1634\">\n<h3 data-end=\"1676\" data-start=\"1639\">نکته مهم در انتخاب آینه اتاق خواب</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1824\" data-start=\"1678\">به ابعاد، جنس، قاب، نوع نصب و هماهنگی با سبک دکوراسیون توجه کنید. انتخاب آینه مناسب باعث جلوه زیبا، کاربردی و افزایش حس فضا در اتاق خواب خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>\n</div>\n</div>\n</article>\n</div>\n<div data-edge=\"true\" aria-hidden=\"true\">&nbsp;</div>',NULL,'آینه اتاق خواب',NULL,91,84,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"','<p>آینه مناسب اتاق خواب، جلوه&zwnj;ای زیبا و کاربردی به فضای شما می&zwnj;دهد</p>',NULL,NULL),
('bedroom-lighting','روشنایی و چراغ خواب | خرید و فروش تخصصی چراغ خواب و روشنایی منزل در دکومی','بازار تخصصی روشنایی و چراغ خواب برای خرید و فروش انواع چراغ رومیزی، دیواری، سقفی و دکوراتیو. آگهی‌های نو و دست‌دوم در دکومی','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-286\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-46\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"4d923fe7-5027-47a0-ae7d-33af22f57fa5\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"606\" data-start=\"553\">روشنایی و چراغ خواب؛ نورپردازی کاربردی و دکوراتیو</h3>\n<p data-end=\"784\" data-start=\"608\">چراغ خواب و روشنایی اتاق نقش مهمی در ایجاد محیطی آرام و دلنشین دارند. انتخاب چراغ مناسب علاوه بر نوردهی کافی، جلوه زیبایی به دکوراسیون می&zwnj;بخشد و فضای اتاق را گرم و جذاب می&zwnj;کند.</p>\n<p data-end=\"899\" data-start=\"786\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش چراغ خواب و روشنایی منزل سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"904\" data-start=\"901\">\n<h3 data-end=\"960\" data-start=\"906\">چه مدل&zwnj;هایی در دسته روشنایی و چراغ خواب موجود است؟</h3>\n<p data-end=\"1021\" data-start=\"962\">در این بخش می&zwnj;توانید انواع چراغ و روشنایی را مشاهده کنید:</p>\n<ul data-end=\"1143\" data-start=\"1022\">\n<li data-end=\"1042\" data-start=\"1022\">\n<p data-end=\"1042\" data-start=\"1024\">چراغ خواب رومیزی</p>\n</li>\n<li data-end=\"1058\" data-start=\"1043\">\n<p data-end=\"1058\" data-start=\"1045\">چراغ دیواری</p>\n</li>\n<li data-end=\"1079\" data-start=\"1059\">\n<p data-end=\"1079\" data-start=\"1061\">چراغ سقفی و آویز</p>\n</li>\n<li data-end=\"1099\" data-start=\"1080\">\n<p data-end=\"1099\" data-start=\"1082\">چراغ LED و مدرن</p>\n</li>\n<li data-end=\"1126\" data-start=\"1100\">\n<p data-end=\"1126\" data-start=\"1102\">چراغ دکوراتیو و تزئینی</p>\n</li>\n<li data-end=\"1143\" data-start=\"1127\">\n<p data-end=\"1143\" data-start=\"1129\">چراغ دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1205\" data-start=\"1145\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1210\" data-start=\"1207\">\n<h3 data-end=\"1260\" data-start=\"1212\">خرید و فروش روشنایی و چراغ خواب بدون سردرگمی</h3>\n<p data-end=\"1462\" data-start=\"1262\">دکومی با تمرکز روی دکوراسیون منزل مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1336\" data-start=\"1333\">فروشندگان می&zwnj;توانند چراغ نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1467\" data-start=\"1464\">\n<h3 data-end=\"1518\" data-start=\"1469\">چرا دکومی برای روشنایی و چراغ خواب مناسب است؟</h3>\n<ul data-end=\"1660\" data-start=\"1520\">\n<li data-end=\"1550\" data-start=\"1520\">\n<p data-end=\"1550\" data-start=\"1522\">بازار تخصصی دکوراسیون منزل</p>\n</li>\n<li data-end=\"1583\" data-start=\"1551\">\n<p data-end=\"1583\" data-start=\"1553\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1618\" data-start=\"1584\">\n<p data-end=\"1618\" data-start=\"1586\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n<li data-end=\"1660\" data-start=\"1619\">\n<p data-end=\"1660\" data-start=\"1621\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1720\" data-start=\"1662\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1725\" data-start=\"1722\">\n<h3 data-end=\"1769\" data-start=\"1727\">نکته مهم در انتخاب چراغ خواب و روشنایی</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1932\" data-start=\"1771\">به نوع نور، شدت روشنایی، سبک طراحی، اندازه و هماهنگی با دکوراسیون اتاق توجه کنید. انتخاب چراغ مناسب باعث نورپردازی بهینه، آرامش و جلوه زیبا در فضای شما خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'روشنایی و چراغ خواب',NULL,91,86,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"','<p>روشنایی و چراغ خواب مناسب، جلوه&zwnj;ای زیبا و آرامش&zwnj;بخش به فضای اتاق شما می&zwnj;دهد</p>',NULL,NULL),
('bedroom-decor','دکوریجات و اکسسوری اتاق خواب | خرید و فروش لوازم دکوراتیو و تزئینی در دکومی','دکوریجات و اکسسوری اتاق خواب | خرید و فروش لوازم دکوراتیو و تزئینی در دکومی','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-288\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-47\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"66f2b051-bb0c-409d-9ddb-4b6df84ee61b\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"648\" data-start=\"590\">دکوریجات و اکسسوری اتاق خواب؛ زیبایی و شخصیت در جزئیات</h3>\n<p data-end=\"830\" data-start=\"650\">اکسسوری و دکوریجات اتاق خواب به فضا شخصیت و جذابیت می&zwnj;بخشند و می&zwnj;توانند با سبک دکوراسیون شما هماهنگ شوند. انتخاب درست این لوازم باعث ایجاد محیطی آرام، دلنشین و منحصر به فرد می&zwnj;شود.</p>\n<p data-end=\"949\" data-start=\"832\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش دکوریجات و اکسسوری اتاق خواب سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"954\" data-start=\"951\">\n<h3 data-end=\"1019\" data-start=\"956\">چه مدل&zwnj;هایی در دسته دکوریجات و اکسسوری اتاق خواب موجود است؟</h3>\n<p data-end=\"1084\" data-start=\"1021\">در این بخش می&zwnj;توانید انواع دکوریجات و اکسسوری را مشاهده کنید:</p>\n<ul data-end=\"1264\" data-start=\"1085\">\n<li data-end=\"1111\" data-start=\"1085\">\n<p data-end=\"1111\" data-start=\"1087\">مجسمه و تندیس دکوراتیو</p>\n</li>\n<li data-end=\"1139\" data-start=\"1112\">\n<p data-end=\"1139\" data-start=\"1114\">قاب عکس و تابلوهای کوچک</p>\n</li>\n<li data-end=\"1164\" data-start=\"1140\">\n<p data-end=\"1164\" data-start=\"1142\">ساعت دیواری و رومیزی</p>\n</li>\n<li data-end=\"1189\" data-start=\"1165\">\n<p data-end=\"1189\" data-start=\"1167\">گلدان و وسایل تزئینی</p>\n</li>\n<li data-end=\"1218\" data-start=\"1190\">\n<p data-end=\"1218\" data-start=\"1192\">شمع و لوازم روشنایی کوچک</p>\n</li>\n<li data-end=\"1243\" data-start=\"1219\">\n<p data-end=\"1243\" data-start=\"1221\">لوازم دست&zwnj;ساز و هنری</p>\n</li>\n<li data-end=\"1264\" data-start=\"1244\">\n<p data-end=\"1264\" data-start=\"1246\">دکوریجات دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1326\" data-start=\"1266\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1331\" data-start=\"1328\">\n<h3 data-end=\"1380\" data-start=\"1333\">خرید و فروش دکوریجات و اکسسوری بدون سردرگمی</h3>\n<p data-end=\"1585\" data-start=\"1382\">دکومی با تمرکز روی دکوراسیون منزل مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1456\" data-start=\"1453\">فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1590\" data-start=\"1587\">\n<h3 data-end=\"1650\" data-start=\"1592\">چرا دکومی برای دکوریجات و اکسسوری اتاق خواب مناسب است؟</h3>\n<ul data-end=\"1791\" data-start=\"1652\">\n<li data-end=\"1682\" data-start=\"1652\">\n<p data-end=\"1682\" data-start=\"1654\">بازار تخصصی دکوراسیون منزل</p>\n</li>\n<li data-end=\"1715\" data-start=\"1683\">\n<p data-end=\"1715\" data-start=\"1685\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1749\" data-start=\"1716\">\n<p data-end=\"1749\" data-start=\"1718\">امکان مقایسه جنس، سبک و ابعاد</p>\n</li>\n<li data-end=\"1791\" data-start=\"1750\">\n<p data-end=\"1791\" data-start=\"1752\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1851\" data-start=\"1793\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1856\" data-start=\"1853\">\n<h3 data-end=\"1899\" data-start=\"1858\">نکته مهم در انتخاب دکوریجات و اکسسوری</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"2037\" data-start=\"1901\">به سبک، اندازه، جنس و هماهنگی با دکوراسیون اتاق توجه کنید. انتخاب درست دکوریجات باعث جلوه زیبا، شخصیت و حس دلنشین در اتاق خواب خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'دکوریجات و اکسسوری اتاق خواب',NULL,91,87,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"','<p>دکوریجات و اکسسوری مناسب، جلوه&zwnj;ای زیبا و شخصیت&zwnj;دار به اتاق خواب شما می&zwnj;دهد</p>',NULL,NULL),
('bedroom-bedding','بالش، کوسن و روتختی | خرید و فروش تخصصی کالای خواب در دکومی','بازار تخصصی بالش، کوسن و روتختی برای خرید و فروش انواع بالش نرم و طبی، کوسن تزئینی و روتختی مدرن و سنتی. آگهی‌های نو و دست‌دوم در دکومی','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-290\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-48\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"950fa22f-9025-46f4-8ed0-2abc09ddda82\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"594\" data-start=\"547\">بالش، کوسن و روتختی؛ راحتی و زیبایی در خواب</h3>\n<p data-end=\"793\" data-start=\"596\">بالش، کوسن و روتختی از اجزای مهم اتاق خواب هستند که علاوه بر راحتی خواب، جلوه&zwnj;ای زیبا و هماهنگ با دکوراسیون ایجاد می&zwnj;کنند. انتخاب مناسب این محصولات باعث آرامش، سلامت خواب و زیبایی فضای اتاق می&zwnj;شود.</p>\n<p data-end=\"903\" data-start=\"795\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش بالش، کوسن و روتختی سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"908\" data-start=\"905\">\n<h3 data-end=\"964\" data-start=\"910\">چه مدل&zwnj;هایی در دسته بالش، کوسن و روتختی موجود است؟</h3>\n<p data-end=\"1023\" data-start=\"966\">در این بخش می&zwnj;توانید انواع محصولات خواب را مشاهده کنید:</p>\n<ul data-end=\"1167\" data-start=\"1024\">\n<li data-end=\"1042\" data-start=\"1024\">\n<p data-end=\"1042\" data-start=\"1026\">بالش نرم و طبی</p>\n</li>\n<li data-end=\"1066\" data-start=\"1043\">\n<p data-end=\"1066\" data-start=\"1045\">کوسن تزئینی و راحتی</p>\n</li>\n<li data-end=\"1091\" data-start=\"1067\">\n<p data-end=\"1091\" data-start=\"1069\">روتختی مدرن و کلاسیک</p>\n</li>\n<li data-end=\"1124\" data-start=\"1092\">\n<p data-end=\"1124\" data-start=\"1094\">سرویس خواب یک نفره و دو نفره</p>\n</li>\n<li data-end=\"1148\" data-start=\"1125\">\n<p data-end=\"1148\" data-start=\"1127\">بالش و کوسن دست&zwnj;دوم</p>\n</li>\n<li data-end=\"1167\" data-start=\"1149\">\n<p data-end=\"1167\" data-start=\"1151\">روتختی دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1229\" data-start=\"1169\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1234\" data-start=\"1231\">\n<h3 data-end=\"1284\" data-start=\"1236\">خرید و فروش بالش، کوسن و روتختی بدون سردرگمی</h3>\n<p data-end=\"1494\" data-start=\"1286\">دکومی با تمرکز روی دکوراسیون اتاق خواب مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1365\" data-start=\"1362\">فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1499\" data-start=\"1496\">\n<h3 data-end=\"1550\" data-start=\"1501\">چرا دکومی برای بالش، کوسن و روتختی مناسب است؟</h3>\n<ul data-end=\"1697\" data-start=\"1552\">\n<li data-end=\"1587\" data-start=\"1552\">\n<p data-end=\"1587\" data-start=\"1554\">بازار تخصصی دکوراسیون اتاق خواب</p>\n</li>\n<li data-end=\"1620\" data-start=\"1588\">\n<p data-end=\"1620\" data-start=\"1590\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1655\" data-start=\"1621\">\n<p data-end=\"1655\" data-start=\"1623\">امکان مقایسه جنس، اندازه و سبک</p>\n</li>\n<li data-end=\"1697\" data-start=\"1656\">\n<p data-end=\"1697\" data-start=\"1658\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1757\" data-start=\"1699\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1762\" data-start=\"1759\">\n<h3 data-end=\"1806\" data-start=\"1764\">نکته مهم در انتخاب بالش، کوسن و روتختی</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1956\" data-start=\"1808\">به جنس، نرم بودن، راحتی، سبک طراحی و هماهنگی با دیگر لوازم اتاق خواب توجه کنید. انتخاب مناسب باعث خواب بهتر، آرامش و جلوه زیبا در اتاق شما خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'بالش، کوسن و روتختی',NULL,91,88,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',6,'follow_parents','\"[]\"','<p>بالش، کوسن و روتختی مناسب، راحتی و جلوه&zwnj;ای زیبا به اتاق خواب شما می&zwnj;دهد</p>',NULL,NULL),
('bedside-table','میز کنار تخت / پاتختی | خرید و فروش تخصصی میز کنار تخت در دکومی','میز کنار تخت / پاتختی | خرید و فروش تخصصی میز کنار تخت در دکومی','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"c29c9b3c-8370-4a44-86fd-0dcbc03d7da2\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"596\" data-start=\"538\">میز کنار تخت / پاتختی؛ راحتی و دسترسی آسان در کنار تخت</h3>\n<p data-end=\"820\" data-start=\"598\">میز کنار تخت یا پاتختی جزو اجزای کاربردی اتاق خواب است که علاوه بر نظم&zwnj;دهی، فضایی برای قرار دادن وسایل ضروری مانند چراغ خواب، کتاب یا گوشی فراهم می&zwnj;کند. انتخاب مناسب باعث دسترسی آسان و جلوه زیبایی در دکوراسیون اتاق می&zwnj;شود.</p>\n<p data-end=\"923\" data-start=\"822\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش میز کنار تخت سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"928\" data-start=\"925\">\n<h3 data-end=\"986\" data-start=\"930\">چه مدل&zwnj;هایی در دسته میز کنار تخت / پاتختی موجود است؟</h3>\n<p data-end=\"1045\" data-start=\"988\">در این بخش می&zwnj;توانید انواع میز کنار تخت را مشاهده کنید:</p>\n<ul data-end=\"1187\" data-start=\"1046\">\n<li data-end=\"1067\" data-start=\"1046\">\n<p data-end=\"1067\" data-start=\"1048\">میز کنار تخت چوبی</p>\n</li>\n<li data-end=\"1088\" data-start=\"1068\">\n<p data-end=\"1088\" data-start=\"1070\">میز کنار تخت MDF</p>\n</li>\n<li data-end=\"1114\" data-start=\"1089\">\n<p data-end=\"1114\" data-start=\"1091\">پاتختی مدرن و مینیمال</p>\n</li>\n<li data-end=\"1138\" data-start=\"1115\">\n<p data-end=\"1138\" data-start=\"1117\">میز کنار تخت کلاسیک</p>\n</li>\n<li data-end=\"1162\" data-start=\"1139\">\n<p data-end=\"1162\" data-start=\"1141\">میز کنار تخت با کشو</p>\n</li>\n<li data-end=\"1187\" data-start=\"1163\">\n<p data-end=\"1187\" data-start=\"1165\">میز کنار تخت دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1249\" data-start=\"1189\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1254\" data-start=\"1251\">\n<h3 data-end=\"1297\" data-start=\"1256\">خرید و فروش میز کنار تخت بدون سردرگمی</h3>\n<p data-end=\"1503\" data-start=\"1299\">دکومی با تمرکز روی دکوراسیون اتاق خواب مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1378\" data-start=\"1375\">فروشندگان می&zwnj;توانند میز نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1508\" data-start=\"1505\">\n<h3 data-end=\"1552\" data-start=\"1510\">چرا دکومی برای میز کنار تخت مناسب است؟</h3>\n<ul data-end=\"1701\" data-start=\"1554\">\n<li data-end=\"1589\" data-start=\"1554\">\n<p data-end=\"1589\" data-start=\"1556\">بازار تخصصی دکوراسیون اتاق خواب</p>\n</li>\n<li data-end=\"1622\" data-start=\"1590\">\n<p data-end=\"1622\" data-start=\"1592\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1659\" data-start=\"1623\">\n<p data-end=\"1659\" data-start=\"1625\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1701\" data-start=\"1660\">\n<p data-end=\"1701\" data-start=\"1662\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1761\" data-start=\"1703\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1766\" data-start=\"1763\">\n<h3 data-end=\"1803\" data-start=\"1768\">نکته مهم در انتخاب میز کنار تخت</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1944\" data-start=\"1805\">به ابعاد، جنس، تعداد کشوها، سبک طراحی و هماهنگی با دکوراسیون توجه کنید. انتخاب میز مناسب باعث نظم، راحتی و جلوه زیبا در اتاق خواب خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>',NULL,'میز کنار تخت / پاتختی',NULL,91,89,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',8,'follow_parents','\"[]\"','<p>میز کنار تخت مناسب، راحتی و نظم بیشتری در فضای اتاق خواب شما ایجاد می&zwnj;کند</p>',NULL,NULL),
('drawer','دراور | خرید و فروش تخصصی دراور و کشو در دکومی','بازار تخصصی دراور برای خرید و فروش انواع دراور چوبی، MDF، مدرن و کلاسیک، همراه با کشوهای متعدد. آگهی‌های نو و دست‌دوم در دکومی','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-292\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-49\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"7088d61d-76de-4dbf-a8d0-ec58f3c13ee2\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"551\" data-start=\"500\">دراور؛ نظم و زیبایی در اتاق و فضاهای ذخیره&zwnj;سازی</h3>\n<p data-end=\"734\" data-start=\"553\">دراور یکی از عناصر کاربردی دکوراسیون است که علاوه بر نظم&zwnj;دهی به فضا، جلوه زیبایی به محیط می&zwnj;بخشد. انتخاب دراور مناسب باعث دسترسی آسان به وسایل و افزایش بهره&zwnj;وری از فضای اتاق می&zwnj;شود.</p>\n<p data-end=\"830\" data-start=\"736\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش دراور سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"835\" data-start=\"832\">\n<h3 data-end=\"877\" data-start=\"837\">چه مدل&zwnj;هایی در دسته دراور موجود است؟</h3>\n<p data-end=\"929\" data-start=\"879\">در این بخش می&zwnj;توانید انواع دراور را مشاهده کنید:</p>\n<ul data-end=\"1044\" data-start=\"930\">\n<li data-end=\"944\" data-start=\"930\">\n<p data-end=\"944\" data-start=\"932\">دراور چوبی</p>\n</li>\n<li data-end=\"958\" data-start=\"945\">\n<p data-end=\"958\" data-start=\"947\">دراور MDF</p>\n</li>\n<li data-end=\"983\" data-start=\"959\">\n<p data-end=\"983\" data-start=\"961\">دراور مدرن و مینیمال</p>\n</li>\n<li data-end=\"1000\" data-start=\"984\">\n<p data-end=\"1000\" data-start=\"986\">دراور کلاسیک</p>\n</li>\n<li data-end=\"1026\" data-start=\"1001\">\n<p data-end=\"1026\" data-start=\"1003\">دراور با کشوهای متعدد</p>\n</li>\n<li data-end=\"1044\" data-start=\"1027\">\n<p data-end=\"1044\" data-start=\"1029\">دراور دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1106\" data-start=\"1046\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1111\" data-start=\"1108\">\n<h3 data-end=\"1147\" data-start=\"1113\">خرید و فروش دراور بدون سردرگمی</h3>\n<p data-end=\"1350\" data-start=\"1149\">دکومی با تمرکز روی دکوراسیون منزل مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1223\" data-start=\"1220\">فروشندگان می&zwnj;توانند دراور نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1355\" data-start=\"1352\">\n<h3 data-end=\"1392\" data-start=\"1357\">چرا دکومی برای دراور مناسب است؟</h3>\n<ul data-end=\"1536\" data-start=\"1394\">\n<li data-end=\"1424\" data-start=\"1394\">\n<p data-end=\"1424\" data-start=\"1396\">بازار تخصصی دکوراسیون منزل</p>\n</li>\n<li data-end=\"1457\" data-start=\"1425\">\n<p data-end=\"1457\" data-start=\"1427\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1494\" data-start=\"1458\">\n<p data-end=\"1494\" data-start=\"1460\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1536\" data-start=\"1495\">\n<p data-end=\"1536\" data-start=\"1497\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1596\" data-start=\"1538\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1601\" data-start=\"1598\">\n<h3 data-end=\"1631\" data-start=\"1603\">نکته مهم در انتخاب دراور</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1773\" data-start=\"1633\">به ابعاد، جنس، تعداد کشوها، سبک طراحی و هماهنگی با دکوراسیون توجه کنید. انتخاب دراور مناسب باعث نظم، راحتی و جلوه زیبا در فضای شما خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'دراور',NULL,91,90,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"','<p>دراور مناسب، نظم و دسترسی آسان به وسایل شما را فراهم می&zwnj;کند</p>',NULL,NULL),
('entryway-console-table','میز ورودی و کنسول | خرید و فروش تخصصی میز کنسول و میز ورودی در دکومی','بازار تخصصی میز ورودی و کنسول برای خرید و فروش انواع میز کنسول چوبی، MDF، مدرن و کلاسیک','<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"false\" data-testid=\"conversation-turn-298\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-52\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"4dd7ecf8-5eb8-4963-bd01-9843613a5d7e\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"611\" data-start=\"565\">میز ورودی و کنسول؛ اولین نگاه، اولین تاثیر</h3>\n<p data-end=\"878\" data-start=\"613\">میز ورودی و کنسول جزو المان&zwnj;های کلیدی در طراحی ورودی منزل است. این محصولات نه تنها برای نظم&zwnj;دهی و قرار دادن وسایل ضروری کاربرد دارند، بلکه اولین جلوه زیبایی را به مهمانان ارائه می&zwnj;کنند. با انتخاب درست، ورودی منزل شما شیک، کاربردی و هماهنگ با سبک دکوراسیون خواهد شد.</p>\n<p data-end=\"1128\" data-start=\"880\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش میز ورودی و کنسول سریع، هدفمند و بدون سردرگمی انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و در چند شهر و استان همزمان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1133\" data-start=\"1130\">\n<h3 data-end=\"1187\" data-start=\"1135\">چه مدل&zwnj;هایی در دسته میز ورودی و کنسول موجود است؟</h3>\n<p data-end=\"1251\" data-start=\"1189\">در این بخش می&zwnj;توانید انواع میز ورودی و کنسول را مشاهده کنید:</p>\n<ul data-end=\"1388\" data-start=\"1252\">\n<li data-end=\"1270\" data-start=\"1252\">\n<p data-end=\"1270\" data-start=\"1254\">میز ورودی چوبی</p>\n</li>\n<li data-end=\"1288\" data-start=\"1271\">\n<p data-end=\"1288\" data-start=\"1273\">میز کنسول MDF</p>\n</li>\n<li data-end=\"1317\" data-start=\"1289\">\n<p data-end=\"1317\" data-start=\"1291\">میز ورودی مدرن و مینیمال</p>\n</li>\n<li data-end=\"1338\" data-start=\"1318\">\n<p data-end=\"1338\" data-start=\"1320\">میز کنسول کلاسیک</p>\n</li>\n<li data-end=\"1366\" data-start=\"1339\">\n<p data-end=\"1366\" data-start=\"1341\">میز ورودی با کشو و طبقه</p>\n</li>\n<li data-end=\"1388\" data-start=\"1367\">\n<p data-end=\"1388\" data-start=\"1369\">میز کنسول دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1450\" data-start=\"1390\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1455\" data-start=\"1452\">\n<h3 data-end=\"1503\" data-start=\"1457\">خرید و فروش میز ورودی و کنسول بدون سردرگمی</h3>\n<p data-end=\"1668\" data-start=\"1505\">دکومی مسیر انتخاب و فروش را کوتاه کرده تا تجربه&zwnj;ای هدفمند و راحت برای شما فراهم شود. ثبت آگهی آسان، نمایش چندگانه و بازدید هدفمند، از مزایای بازار تخصصی دکومی است.</p>\n<hr data-end=\"1673\" data-start=\"1670\">\n<h3 data-end=\"1722\" data-start=\"1675\">چرا دکومی برای میز ورودی و کنسول مناسب است؟</h3>\n<ul data-end=\"1876\" data-start=\"1724\">\n<li data-end=\"1762\" data-start=\"1724\">\n<p data-end=\"1762\" data-start=\"1726\">بازار تخصصی دکوراسیون منزل و ورودی</p>\n</li>\n<li data-end=\"1795\" data-start=\"1763\">\n<p data-end=\"1795\" data-start=\"1765\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1832\" data-start=\"1796\">\n<p data-end=\"1832\" data-start=\"1798\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1876\" data-start=\"1833\">\n<p data-end=\"1876\" data-start=\"1835\">مناسب برای محصولات نو، دست&zwnj;دوم و سفارشی</p>\n</li>\n</ul>\n<p data-end=\"1936\" data-start=\"1878\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1941\" data-start=\"1938\">\n<h3 data-end=\"1983\" data-start=\"1943\">نکته مهم در انتخاب میز ورودی و کنسول</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"2131\" data-start=\"1985\">به ابعاد، جنس، طراحی، تعداد کشوها و هماهنگی با دکوراسیون توجه کنید. انتخاب مناسب باعث نظم، راحتی و جلوه&zwnj;ای زیبا در ورودی و فضای منزل شما خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n</div>\n</div>\n</article>',NULL,'میز ورودی و کنسول',NULL,92,91,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[]\"','<p>میز ورودی و کنسول شیک و کاربردی؛ فضای خانه&zwnj;تان را زیباتر و مرتب&zwnj;تر کنید!</p>',NULL,NULL),
('entryway-mirror','آینه ورودی | خرید و فروش تخصصی آینه‌های دکوراتیو و ورودی در دکومی','آینه ورودی | خرید و فروش تخصصی آینه‌های دکوراتیو و ورودی در دکومی','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-304\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-55\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"91905172-52d7-4f1a-9d8e-2cdc5cb642d9\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"590\" data-start=\"553\">آینه ورودی؛ اولین نگاه، تاثیرگذار</h3>\n<p data-end=\"790\" data-start=\"592\">آینه ورودی یکی از عناصر کلیدی در دکوراسیون فضای ورودی منزل است. علاوه بر ایجاد جلوه بصری زیبا، کاربردی برای اصلاح ظاهر پیش از خروج از خانه دارد و می&zwnj;تواند حس فضای خانه را بزرگ&zwnj;تر و روشن&zwnj;تر نشان دهد.</p>\n<p data-end=\"1033\" data-start=\"792\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش آینه ورودی سریع، هدفمند و بدون سردرگمی انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1038\" data-start=\"1035\">\n<h3 data-end=\"1085\" data-start=\"1040\">چه مدل&zwnj;هایی در دسته آینه ورودی موجود است؟</h3>\n<ul data-end=\"1218\" data-start=\"1087\">\n<li data-end=\"1105\" data-start=\"1087\">\n<p data-end=\"1105\" data-start=\"1089\">آینه قدی ورودی</p>\n</li>\n<li data-end=\"1130\" data-start=\"1106\">\n<p data-end=\"1130\" data-start=\"1108\">آینه دیواری دکوراتیو</p>\n</li>\n<li data-end=\"1153\" data-start=\"1131\">\n<p data-end=\"1153\" data-start=\"1133\">آینه با قاب کلاسیک</p>\n</li>\n<li data-end=\"1177\" data-start=\"1154\">\n<p data-end=\"1177\" data-start=\"1156\">آینه مدرن و مینیمال</p>\n</li>\n<li data-end=\"1201\" data-start=\"1178\">\n<p data-end=\"1201\" data-start=\"1180\">آینه دست&zwnj;ساز و هنری</p>\n</li>\n<li data-end=\"1218\" data-start=\"1202\">\n<p data-end=\"1218\" data-start=\"1204\">آینه دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1280\" data-start=\"1220\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1285\" data-start=\"1282\">\n<h3 data-end=\"1326\" data-start=\"1287\">خرید و فروش آینه ورودی بدون سردرگمی</h3>\n<p data-end=\"1491\" data-start=\"1328\">دکومی مسیر انتخاب و فروش را کوتاه کرده تا تجربه&zwnj;ای هدفمند و راحت برای شما فراهم شود. ثبت آگهی آسان، نمایش چندگانه و بازدید هدفمند، از مزایای بازار تخصصی دکومی است.</p>\n<hr data-end=\"1496\" data-start=\"1493\">\n<h3 data-end=\"1538\" data-start=\"1498\">چرا دکومی برای آینه ورودی مناسب است؟</h3>\n<ul data-end=\"1692\" data-start=\"1540\">\n<li data-end=\"1578\" data-start=\"1540\">\n<p data-end=\"1578\" data-start=\"1542\">بازار تخصصی دکوراسیون منزل و ورودی</p>\n</li>\n<li data-end=\"1611\" data-start=\"1579\">\n<p data-end=\"1611\" data-start=\"1581\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1648\" data-start=\"1612\">\n<p data-end=\"1648\" data-start=\"1614\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1692\" data-start=\"1649\">\n<p data-end=\"1692\" data-start=\"1651\">مناسب برای محصولات نو، دست&zwnj;دوم و سفارشی</p>\n</li>\n</ul>\n<p data-end=\"1752\" data-start=\"1694\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1757\" data-start=\"1754\">\n<h3 data-end=\"1792\" data-start=\"1759\">نکته مهم در انتخاب آینه ورودی</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1935\" data-start=\"1794\">به ابعاد، نوع قاب، سبک طراحی و هماهنگی با دکوراسیون توجه کنید. انتخاب آینه مناسب باعث زیبایی، روشنایی و حس دلنشین در ورودی خانه شما خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'آینه ورودی',NULL,92,92,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"','<p>آینه ورودی زیبا و کاربردی؛ جلوه&zwnj;ای شیک و مرتب به فضای ورودی خانه شما می&zwnj;دهد</p>',NULL,NULL),
('shoe-rack','جا کفشی | خرید و فروش تخصصی انواع جا کفشی در دکومی','بازار تخصصی جا کفشی برای خرید و فروش انواع جا کفشی چوبی، MDF، مدرن و کلاسیک.','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-306\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-56\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"f3330c9d-7f67-48d8-90e2-93bf6e207873\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"571\" data-start=\"532\">جا کفشی؛ نظم و زیبایی در ورودی خانه</h3>\n<p data-end=\"774\" data-start=\"573\">جا کفشی یکی از المان&zwnj;های ضروری برای ورودی خانه است که علاوه بر نظم دادن به کفش&zwnj;ها، جلوه&zwnj;ای مرتب و شیک به فضا می&zwnj;بخشد. انتخاب مناسب باعث راحتی دسترسی، استفاده بهینه از فضا و هماهنگی با دکوراسیون می&zwnj;شود.</p>\n<p data-end=\"1014\" data-start=\"776\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش جا کفشی سریع، هدفمند و بدون سردرگمی انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1019\" data-start=\"1016\">\n<h3 data-end=\"1063\" data-start=\"1021\">چه مدل&zwnj;هایی در دسته جا کفشی موجود است؟</h3>\n<ul data-end=\"1184\" data-start=\"1065\">\n<li data-end=\"1081\" data-start=\"1065\">\n<p data-end=\"1081\" data-start=\"1067\">جا کفشی چوبی</p>\n</li>\n<li data-end=\"1097\" data-start=\"1082\">\n<p data-end=\"1097\" data-start=\"1084\">جا کفشی MDF</p>\n</li>\n<li data-end=\"1124\" data-start=\"1098\">\n<p data-end=\"1124\" data-start=\"1100\">جا کفشی مدرن و مینیمال</p>\n</li>\n<li data-end=\"1143\" data-start=\"1125\">\n<p data-end=\"1143\" data-start=\"1127\">جا کفشی کلاسیک</p>\n</li>\n<li data-end=\"1164\" data-start=\"1144\">\n<p data-end=\"1164\" data-start=\"1146\">جا کفشی چند طبقه</p>\n</li>\n<li data-end=\"1184\" data-start=\"1165\">\n<p data-end=\"1184\" data-start=\"1167\">جا کفشی دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1246\" data-start=\"1186\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1251\" data-start=\"1248\">\n<h3 data-end=\"1289\" data-start=\"1253\">خرید و فروش جا کفشی بدون سردرگمی</h3>\n<p data-end=\"1454\" data-start=\"1291\">دکومی مسیر انتخاب و فروش را کوتاه کرده تا تجربه&zwnj;ای هدفمند و راحت برای شما فراهم شود. ثبت آگهی آسان، نمایش چندگانه و بازدید هدفمند، از مزایای بازار تخصصی دکومی است.</p>\n<hr data-end=\"1459\" data-start=\"1456\">\n<h3 data-end=\"1498\" data-start=\"1461\">چرا دکومی برای جا کفشی مناسب است؟</h3>\n<ul data-end=\"1652\" data-start=\"1500\">\n<li data-end=\"1538\" data-start=\"1500\">\n<p data-end=\"1538\" data-start=\"1502\">بازار تخصصی دکوراسیون ورودی و منزل</p>\n</li>\n<li data-end=\"1571\" data-start=\"1539\">\n<p data-end=\"1571\" data-start=\"1541\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1608\" data-start=\"1572\">\n<p data-end=\"1608\" data-start=\"1574\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1652\" data-start=\"1609\">\n<p data-end=\"1652\" data-start=\"1611\">مناسب برای محصولات نو، دست&zwnj;دوم و سفارشی</p>\n</li>\n</ul>\n<p data-end=\"1712\" data-start=\"1654\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1717\" data-start=\"1714\">\n<h3 data-end=\"1749\" data-start=\"1719\">نکته مهم در انتخاب جا کفشی</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1892\" data-start=\"1751\">به ابعاد، جنس، تعداد طبقات و هماهنگی با دکوراسیون ورودی توجه کنید. انتخاب جا کفشی مناسب باعث نظم، راحتی و جلوه&zwnj;ای زیبا در فضای خانه خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'جا کفشی',NULL,92,93,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"','<p>جا کفشی مناسب، نظم و زیبایی را به فضای ورودی و خانه شما می&zwnj;آورد</p>',NULL,NULL),
('entryway-clothes-rack','رگال و استند لباس ورودی | خرید و فروش تخصصی رگال و استند لباس در دکومی','بازار تخصصی رگال و استند لباس ورودی برای خرید و فروش انواع رگال و استند با طراحی مدرن و کلاسیک، مناسب برای نظم‌دهی به لباس‌ها و ورودی خانه','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-308\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-57\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"2caa0efc-2793-4f46-8da6-6720a01ca04e\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"637\" data-start=\"591\">رگال و استند لباس ورودی؛ نظم و دسترسی آسان</h3>\n<p data-end=\"843\" data-start=\"639\">رگال و استند لباس ورودی یکی از اجزای کاربردی در ورودی خانه است که علاوه بر نظم&zwnj;دهی به لباس&zwnj;ها و پوشاک، جلوه&zwnj;ای مرتب و شیک به فضا می&zwnj;دهد. انتخاب مناسب باعث دسترسی آسان و استفاده بهینه از فضای ورودی می&zwnj;شود.</p>\n<hr data-end=\"848\" data-start=\"845\">\n<h3 data-end=\"908\" data-start=\"850\">چه مدل&zwnj;هایی در دسته رگال و استند لباس ورودی موجود است؟</h3>\n<ul data-end=\"1023\" data-start=\"910\">\n<li data-end=\"926\" data-start=\"910\">\n<p data-end=\"926\" data-start=\"912\">رگال ایستاده</p>\n</li>\n<li data-end=\"942\" data-start=\"927\">\n<p data-end=\"942\" data-start=\"929\">رگال دیواری</p>\n</li>\n<li data-end=\"966\" data-start=\"943\">\n<p data-end=\"966\" data-start=\"945\">استند لباس چند طبقه</p>\n</li>\n<li data-end=\"990\" data-start=\"967\">\n<p data-end=\"990\" data-start=\"969\">رگال مدرن و مینیمال</p>\n</li>\n<li data-end=\"1006\" data-start=\"991\">\n<p data-end=\"1006\" data-start=\"993\">رگال کلاسیک</p>\n</li>\n<li data-end=\"1023\" data-start=\"1007\">\n<p data-end=\"1023\" data-start=\"1009\">رگال دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1085\" data-start=\"1025\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1090\" data-start=\"1087\">\n<h3 data-end=\"1138\" data-start=\"1092\">خرید و فروش رگال و استند لباس بدون سردرگمی</h3>\n<p data-end=\"1302\" data-start=\"1140\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. ثبت آگهی آسان و مشاهده مدل&zwnj;ها به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1307\" data-start=\"1304\">\n<h3 data-end=\"1356\" data-start=\"1309\">چرا دکومی برای رگال و استند لباس مناسب است؟</h3>\n<ul data-end=\"1466\" data-start=\"1358\">\n<li data-end=\"1396\" data-start=\"1358\">\n<p data-end=\"1396\" data-start=\"1360\">بازار تخصصی دکوراسیون ورودی و منزل</p>\n</li>\n<li data-end=\"1429\" data-start=\"1397\">\n<p data-end=\"1429\" data-start=\"1399\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1466\" data-start=\"1430\">\n<p data-end=\"1466\" data-start=\"1432\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n</ul>\n<p data-end=\"1519\" data-start=\"1468\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1524\" data-start=\"1521\">\n<h3 data-end=\"1566\" data-start=\"1526\">نکته مهم در انتخاب رگال و استند لباس</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1709\" data-start=\"1568\">به ابعاد، جنس، تعداد طبقات، طراحی و هماهنگی با دکوراسیون ورودی توجه کنید. انتخاب مناسب باعث نظم، راحتی و جلوه&zwnj;ای زیبا در فضای ورودی خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'رگال و استند لباس ورودی',NULL,92,94,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"','<p>رگال و استند لباس ورودی؛ نظم و زیبایی را به فضای ورودی خانه شما اضافه کنید</p>',NULL,NULL),
('entryway-bench','صندلی و نیمکت ورودی | خرید و فروش تخصصی صندلی و نیمکت ورودی در دکومی','بازار تخصصی صندلی و نیمکت ورودی برای خرید و فروش انواع نیمکت و صندلی ورودی چوبی، MDF، مدرن و کلاسیک. نظم و راحتی را به فضای ورودی خانه بیاورید','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-310\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-58\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"c73056a9-0a9f-47d7-be5e-5f4c6f4653a7\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"596\" data-start=\"552\">صندلی و نیمکت ورودی؛ راحتی و دسترسی آسان</h3>\n<p data-end=\"803\" data-start=\"598\">صندلی و نیمکت ورودی علاوه بر زیبایی و جلوه شیک، به شما فضایی برای نشستن هنگام پوشیدن یا درآوردن کفش&zwnj;ها می&zwnj;دهد و نظم ورودی خانه را افزایش می&zwnj;دهد. انتخاب مناسب باعث دسترسی آسان و استفاده بهینه از فضا می&zwnj;شود.</p>\n<hr data-end=\"808\" data-start=\"805\">\n<h3 data-end=\"864\" data-start=\"810\">چه مدل&zwnj;هایی در دسته صندلی و نیمکت ورودی موجود است؟</h3>\n<ul data-end=\"1003\" data-start=\"866\">\n<li data-end=\"880\" data-start=\"866\">\n<p data-end=\"880\" data-start=\"868\">نیمکت چوبی</p>\n</li>\n<li data-end=\"894\" data-start=\"881\">\n<p data-end=\"894\" data-start=\"883\">نیمکت MDF</p>\n</li>\n<li data-end=\"925\" data-start=\"895\">\n<p data-end=\"925\" data-start=\"897\">صندلی ورودی مدرن و مینیمال</p>\n</li>\n<li data-end=\"942\" data-start=\"926\">\n<p data-end=\"942\" data-start=\"928\">صندلی کلاسیک</p>\n</li>\n<li data-end=\"977\" data-start=\"943\">\n<p data-end=\"977\" data-start=\"945\">نیمکت با کشو و فضای ذخیره&zwnj;سازی</p>\n</li>\n<li data-end=\"1003\" data-start=\"978\">\n<p data-end=\"1003\" data-start=\"980\">صندلی و نیمکت دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1065\" data-start=\"1005\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1070\" data-start=\"1067\">\n<h3 data-end=\"1120\" data-start=\"1072\">خرید و فروش صندلی و نیمکت ورودی بدون سردرگمی</h3>\n<p data-end=\"1286\" data-start=\"1122\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها و مقایسه ویژگی&zwnj;ها به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1291\" data-start=\"1288\">\n<h3 data-end=\"1342\" data-start=\"1293\">چرا دکومی برای صندلی و نیمکت ورودی مناسب است؟</h3>\n<ul data-end=\"1452\" data-start=\"1344\">\n<li data-end=\"1382\" data-start=\"1344\">\n<p data-end=\"1382\" data-start=\"1346\">بازار تخصصی دکوراسیون ورودی و منزل</p>\n</li>\n<li data-end=\"1415\" data-start=\"1383\">\n<p data-end=\"1415\" data-start=\"1385\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1452\" data-start=\"1416\">\n<p data-end=\"1452\" data-start=\"1418\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n</ul>\n<p data-end=\"1505\" data-start=\"1454\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1510\" data-start=\"1507\">\n<h3 data-end=\"1554\" data-start=\"1512\">نکته مهم در انتخاب صندلی و نیمکت ورودی</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1701\" data-start=\"1556\">به ابعاد، جنس، نوع طراحی، قابلیت ذخیره&zwnj;سازی و هماهنگی با دکوراسیون توجه کنید. انتخاب مناسب باعث نظم، راحتی و جلوه&zwnj;ای زیبا در فضای ورودی خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'صندلی و نیمکت ورودی',NULL,92,95,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"','<p>صندلی و نیمکت ورودی؛ راحتی و نظم در فضای ورودی خانه شما</p>',NULL,NULL),
('entryway-accessories','جاکلیدی و اکسسوری کوچک ورودی | خرید و فروش تخصصی جاکلیدی و اکسسوری ورودی در دکومی','بازار تخصصی جاکلیدی و اکسسوری کوچک ورودی برای خرید و فروش انواع جاکلیدی دیواری، رومیزی و دکوراتیو. نظم و زیبایی را به فضای ورودی خانه بیاورید','<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"14929383-5713-4aee-88b0-85faf89f13e1\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"653\" data-start=\"597\">جاکلیدی و اکسسوری کوچک ورودی؛ نظم و زیبایی در جزئیات</h3>\n<p data-end=\"874\" data-start=\"655\">جاکلیدی و اکسسوری کوچک ورودی علاوه بر نظم&zwnj;دهی به کلیدها و وسایل کوچک، جلوه&zwnj;ای جذاب و دکوراتیو به فضای ورودی خانه می&zwnj;بخشند. این محصولات کوچک اما کاربردی، تجربه ورود و خروج راحت&zwnj;تر و سازمان&zwnj;دهی بهتر خانه را فراهم می&zwnj;کنند.</p>\n<hr data-end=\"879\" data-start=\"876\">\n<h3 data-end=\"944\" data-start=\"881\">چه مدل&zwnj;هایی در دسته جاکلیدی و اکسسوری کوچک ورودی موجود است؟</h3>\n<ul data-end=\"1094\" data-start=\"946\">\n<li data-end=\"964\" data-start=\"946\">\n<p data-end=\"964\" data-start=\"948\">جاکلیدی دیواری</p>\n</li>\n<li data-end=\"983\" data-start=\"965\">\n<p data-end=\"983\" data-start=\"967\">جاکلیدی رومیزی</p>\n</li>\n<li data-end=\"1011\" data-start=\"984\">\n<p data-end=\"1011\" data-start=\"986\">آویز کلید و قلاب دیواری</p>\n</li>\n<li data-end=\"1037\" data-start=\"1012\">\n<p data-end=\"1037\" data-start=\"1014\">اکسسوری دکوراتیو کوچک</p>\n</li>\n<li data-end=\"1064\" data-start=\"1038\">\n<p data-end=\"1064\" data-start=\"1040\">جاکلیدی مدرن و مینیمال</p>\n</li>\n<li data-end=\"1094\" data-start=\"1065\">\n<p data-end=\"1094\" data-start=\"1067\">جاکلیدی و اکسسوری دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1156\" data-start=\"1096\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1161\" data-start=\"1158\">\n<h3 data-end=\"1220\" data-start=\"1163\">خرید و فروش جاکلیدی و اکسسوری کوچک ورودی بدون سردرگمی</h3>\n<p data-end=\"1386\" data-start=\"1222\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها و مقایسه ویژگی&zwnj;ها به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1391\" data-start=\"1388\">\n<h3 data-end=\"1451\" data-start=\"1393\">چرا دکومی برای جاکلیدی و اکسسوری کوچک ورودی مناسب است؟</h3>\n<ul data-end=\"1561\" data-start=\"1453\">\n<li data-end=\"1491\" data-start=\"1453\">\n<p data-end=\"1491\" data-start=\"1455\">بازار تخصصی دکوراسیون ورودی و منزل</p>\n</li>\n<li data-end=\"1524\" data-start=\"1492\">\n<p data-end=\"1524\" data-start=\"1494\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1561\" data-start=\"1525\">\n<p data-end=\"1561\" data-start=\"1527\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n</ul>\n<p data-end=\"1614\" data-start=\"1563\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1619\" data-start=\"1616\">\n<h3 data-end=\"1672\" data-start=\"1621\">نکته مهم در انتخاب جاکلیدی و اکسسوری کوچک ورودی</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1834\" data-start=\"1674\">به جنس، طراحی، تعداد قلاب&zwnj;ها یا جای کلید، قابلیت نصب و هماهنگی با دکوراسیون ورودی توجه کنید. انتخاب مناسب باعث نظم، راحتی و جلوه&zwnj;ای زیبا در فضای ورودی خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>',NULL,'جاکلیدی و اکسسوری کوچک ورودی',NULL,92,96,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',6,'follow_parents','\"[]\"','<p>جاکلیدی و اکسسوری کوچک ورودی؛ نظم و جذابیت را به اولین نگاه خانه شما اضافه کنید</p>',NULL,NULL),
('entryway-wall-art','تابلو و آثار دیواری ورودی | خرید و فروش تخصصی تابلو و آثار دیواری در دکومی','بازار تخصصی تابلو و آثار دیواری ورودی برای خرید و فروش انواع تابلو دکوراتیو، نقاشی و آثار هنری مناسب ورودی منزل. جلوه‌ای زیبا و شیک به فضای خانه بیاورید','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-314\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-60\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"0d0543fa-c6d6-40a1-8457-aeea2dc8d76c\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"647\" data-start=\"595\">تابلو و آثار دیواری ورودی؛ جلوه&zwnj;ای جذاب و دلنشین</h3>\n<p data-end=\"892\" data-start=\"649\">تابلو و آثار دیواری ورودی، اولین نکته&zwnj;ای است که مهمانان با آن مواجه می&zwnj;شوند. این آثار علاوه بر زیبایی، می&zwnj;توانند حس شخصیت و سبک شما را به فضای ورودی منتقل کنند. انتخاب درست تابلو و اثر هنری باعث هماهنگی با دکوراسیون و ایجاد فضای دلنشین می&zwnj;شود.</p>\n<p data-end=\"1129\" data-start=\"894\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش تابلو و آثار دیواری سریع، هدفمند و راحت انجام شود. فروشندگان می&zwnj;توانند محصولات نو یا دست&zwnj;دوم خود را ثبت کرده و در چند شهر و استان نمایش دهند تا بازدید هدفمند بیشتری داشته باشند.</p>\n<hr data-end=\"1134\" data-start=\"1131\">\n<h3 data-end=\"1196\" data-start=\"1136\">چه مدل&zwnj;هایی در دسته تابلو و آثار دیواری ورودی موجود است؟</h3>\n<ul data-end=\"1327\" data-start=\"1198\">\n<li data-end=\"1222\" data-start=\"1198\">\n<p data-end=\"1222\" data-start=\"1200\">تابلو نقاشی دکوراتیو</p>\n</li>\n<li data-end=\"1247\" data-start=\"1223\">\n<p data-end=\"1247\" data-start=\"1225\">تابلو مدرن و مینیمال</p>\n</li>\n<li data-end=\"1264\" data-start=\"1248\">\n<p data-end=\"1264\" data-start=\"1250\">تابلو کلاسیک</p>\n</li>\n<li data-end=\"1285\" data-start=\"1265\">\n<p data-end=\"1285\" data-start=\"1267\">آثار هنری دیواری</p>\n</li>\n<li data-end=\"1303\" data-start=\"1286\">\n<p data-end=\"1303\" data-start=\"1288\">تابلو دست&zwnj;ساز</p>\n</li>\n<li data-end=\"1327\" data-start=\"1304\">\n<p data-end=\"1327\" data-start=\"1306\">تابلو و اثر دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1389\" data-start=\"1329\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1394\" data-start=\"1391\">\n<h3 data-end=\"1444\" data-start=\"1396\">خرید و فروش تابلو و آثار دیواری بدون سردرگمی</h3>\n<p data-end=\"1610\" data-start=\"1446\">دکومی مسیر انتخاب و خرید را کوتاه کرده تا تجربه&zwnj;ای راحت و هدفمند برای شما فراهم شود. مشاهده مدل&zwnj;ها و مقایسه ویژگی&zwnj;ها به شما کمک می&zwnj;کند بهترین انتخاب را داشته باشید.</p>\n<hr data-end=\"1615\" data-start=\"1612\">\n<h3 data-end=\"1672\" data-start=\"1617\">چرا دکومی برای تابلو و آثار دیواری ورودی مناسب است؟</h3>\n<ul data-end=\"1780\" data-start=\"1674\">\n<li data-end=\"1712\" data-start=\"1674\">\n<p data-end=\"1712\" data-start=\"1676\">بازار تخصصی دکوراسیون ورودی و منزل</p>\n</li>\n<li data-end=\"1745\" data-start=\"1713\">\n<p data-end=\"1745\" data-start=\"1715\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1780\" data-start=\"1746\">\n<p data-end=\"1780\" data-start=\"1748\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n</ul>\n<p data-end=\"1833\" data-start=\"1782\">تمرکز تخصصی باعث تجربه خرید سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1838\" data-start=\"1835\">\n<h3 data-end=\"1888\" data-start=\"1840\">نکته مهم در انتخاب تابلو و آثار دیواری ورودی</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"2038\" data-start=\"1890\">به ابعاد، سبک، رنگ&zwnj;بندی و هماهنگی با دکوراسیون ورودی توجه کنید. انتخاب مناسب باعث جلوه&zwnj;ای زیبا، شخصیت&zwnj;بخشی و تاثیرگذاری در فضای ورودی خانه خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'تابلو و آثار دیواری ورودی',NULL,92,97,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"','<p>تابلو و آثار دیواری ورودی؛ زیبایی و شخصیت به فضای ورودی خانه شما اضافه کنید</p>',NULL,NULL),
('kids-bed',NULL,NULL,NULL,NULL,'تخت کودک و نوجوان',NULL,93,98,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',1,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-wardrobe-drawer',NULL,NULL,NULL,NULL,'کمد و دراور کودک',NULL,93,99,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',2,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-desk-chair',NULL,NULL,NULL,NULL,'میز تحریر و صندلی کودک',NULL,93,100,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',3,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-shelves',NULL,NULL,NULL,NULL,'قفسه و شلف کودک',NULL,93,101,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',4,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-lighting',NULL,NULL,NULL,NULL,'نورپردازی و چراغ کودک',NULL,93,102,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',5,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-curtains',NULL,NULL,NULL,NULL,'پرده و پوشش پنجره کودک',NULL,93,103,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',6,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-rugs-flooring',NULL,NULL,NULL,NULL,'فرش و کفپوش کودک',NULL,93,104,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',7,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-decor',NULL,NULL,NULL,NULL,'دکوریجات و اکسسوری کودک',NULL,93,105,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',8,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-bench-chair',NULL,NULL,NULL,NULL,'صندلی و نیمکت کودک',NULL,93,106,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',9,'follow_parents','\"[]\"',NULL,NULL,NULL),
('kids-play-table',NULL,NULL,NULL,NULL,'میز بازی و لوازم سرگرمی',NULL,93,107,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',10,'follow_parents','\"[]\"',NULL,NULL,NULL),
('cabinet-countertop','صفحه کابینت (تاپ کابینت) | خرید و فروش تخصصی صفحات کابینت آشپزخانه در دکومی','بازار تخصصی صفحات کابینت آشپزخانه برای خرید و فروش انواع تاپ کابینت MDF، سنگی، کوارتز و چوبی. آگهی‌های نو و دست‌دوم در دکومی','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-274\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-40\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"406b3fc8-cd6e-4fff-8f2a-c693f8843910\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"616\" data-start=\"561\">صفحه کابینت (تاپ کابینت)؛ دوام و زیبایی در آشپزخانه</h3>\n<p data-end=\"827\" data-start=\"618\">صفحه کابینت یا تاپ کابینت یکی از عناصر اصلی آشپزخانه است که علاوه بر ایجاد سطح کار مناسب، جلوه دکوراسیون و هماهنگی با کابینت&zwnj;ها را تضمین می&zwnj;کند. انتخاب جنس و رنگ مناسب باعث افزایش دوام و راحتی در آشپزی می&zwnj;شود.</p>\n<p data-end=\"929\" data-start=\"829\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش صفحه کابینت آسان، هدفمند و سریع انجام شود.</p>\n<hr data-end=\"934\" data-start=\"931\">\n<h3 data-end=\"982\" data-start=\"936\">چه مدل&zwnj;هایی در دسته صفحه کابینت موجود است؟</h3>\n<p data-end=\"1040\" data-start=\"984\">در این بخش می&zwnj;توانید انواع صفحه کابینت را مشاهده کنید:</p>\n<ul data-end=\"1186\" data-start=\"1041\">\n<li data-end=\"1059\" data-start=\"1041\">\n<p data-end=\"1059\" data-start=\"1043\">تاپ کابینت MDF</p>\n</li>\n<li data-end=\"1089\" data-start=\"1060\">\n<p data-end=\"1089\" data-start=\"1062\">تاپ کابینت سنگی و گرانیتی</p>\n</li>\n<li data-end=\"1111\" data-start=\"1090\">\n<p data-end=\"1111\" data-start=\"1092\">تاپ کابینت کوارتز</p>\n</li>\n<li data-end=\"1131\" data-start=\"1112\">\n<p data-end=\"1131\" data-start=\"1114\">تاپ کابینت چوبی</p>\n</li>\n<li data-end=\"1162\" data-start=\"1132\">\n<p data-end=\"1162\" data-start=\"1134\">صفحات کابینت مدرن و کلاسیک</p>\n</li>\n<li data-end=\"1186\" data-start=\"1163\">\n<p data-end=\"1186\" data-start=\"1165\">صفحه کابینت دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1248\" data-start=\"1188\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1253\" data-start=\"1250\">\n<h3 data-end=\"1295\" data-start=\"1255\">خرید و فروش صفحه کابینت بدون سردرگمی</h3>\n<p data-end=\"1509\" data-start=\"1297\">دکومی با تمرکز روی دکوراسیون آشپزخانه مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1375\" data-start=\"1372\">فروشندگان می&zwnj;توانند صفحات کابینت نو یا دست&zwnj;دوم خود را ثبت کرده و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1514\" data-start=\"1511\">\n<h3 data-end=\"1557\" data-start=\"1516\">چرا دکومی برای صفحه کابینت مناسب است؟</h3>\n<ul data-end=\"1702\" data-start=\"1559\">\n<li data-end=\"1593\" data-start=\"1559\">\n<p data-end=\"1593\" data-start=\"1561\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1626\" data-start=\"1594\">\n<p data-end=\"1626\" data-start=\"1596\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1660\" data-start=\"1627\">\n<p data-end=\"1660\" data-start=\"1629\">امکان مقایسه جنس، رنگ و ابعاد</p>\n</li>\n<li data-end=\"1702\" data-start=\"1661\">\n<p data-end=\"1702\" data-start=\"1663\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1762\" data-start=\"1704\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1767\" data-start=\"1764\">\n<h3 data-end=\"1803\" data-start=\"1769\">نکته مهم در انتخاب صفحه کابینت</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1956\" data-start=\"1805\">به جنس، مقاومت در برابر رطوبت و حرارت، طول عمر و هماهنگی با کابینت&zwnj;ها توجه کنید. انتخاب صحیح تاپ کابینت باعث آشپزخانه&zwnj;ای کاربردی، زیبا و منظم خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n</div>\n</div>\n</article>\n</div>',NULL,'صفحه کابینت (تاپ کابینت)',NULL,90,108,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',10,'follow_parents','\"[]\"','<p>صفحه کابینت مناسب آشپزخانه خود را انتخاب کنید و زیبایی و دوام را تجربه کنید</p>',NULL,NULL),
('kitchen-faucets','شیرآلات آشپزخانه | خرید و فروش تخصصی شیرآلات مدرن و کلاسیک در دکومی','شیرآلات آشپزخانه | خرید و فروش تخصصی شیرآلات مدرن و کلاسیک در دکومی','<h3 data-end=\"577\" data-start=\"530\">شیرآلات آشپزخانه؛ ترکیبی از زیبایی و کارایی</h3>\n<p data-end=\"781\" data-start=\"579\">شیرآلات آشپزخانه از اجزای کلیدی هر آشپزخانه هستند که علاوه بر تامین آب، نقش مهمی در جلوه دکوراسیون و راحتی هنگام آشپزی دارند. انتخاب شیر مناسب باعث دوام، سهولت استفاده و هماهنگی با سینک و کابینت می&zwnj;شود.</p>\n<p data-end=\"888\" data-start=\"783\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش شیرآلات آشپزخانه سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"893\" data-start=\"890\">\n<h3 data-end=\"946\" data-start=\"895\">چه مدل&zwnj;هایی در دسته شیرآلات آشپزخانه موجود است؟</h3>\n<p data-end=\"1009\" data-start=\"948\">در این بخش می&zwnj;توانید انواع شیرآلات آشپزخانه را مشاهده کنید:</p>\n<ul data-end=\"1121\" data-start=\"1010\">\n<li data-end=\"1030\" data-start=\"1010\">\n<p data-end=\"1030\" data-start=\"1012\">شیر ظرفشویی ساده</p>\n</li>\n<li data-end=\"1052\" data-start=\"1031\">\n<p data-end=\"1052\" data-start=\"1033\">شیر ظرفشویی عصایی</p>\n</li>\n<li data-end=\"1074\" data-start=\"1053\">\n<p data-end=\"1074\" data-start=\"1055\">شیر فانتزی و مدرن</p>\n</li>\n<li data-end=\"1101\" data-start=\"1075\">\n<p data-end=\"1101\" data-start=\"1077\">شیر سینک توکار و روکار</p>\n</li>\n<li data-end=\"1121\" data-start=\"1102\">\n<p data-end=\"1121\" data-start=\"1104\">شیرآلات دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1183\" data-start=\"1123\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1188\" data-start=\"1185\">\n<h3 data-end=\"1235\" data-start=\"1190\">خرید و فروش شیرآلات آشپزخانه بدون سردرگمی</h3>\n<p data-end=\"1444\" data-start=\"1237\">دکومی با تمرکز روی دکوراسیون آشپزخانه مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1315\" data-start=\"1312\">فروشندگان می&zwnj;توانند شیرآلات نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1449\" data-start=\"1446\">\n<h3 data-end=\"1497\" data-start=\"1451\">چرا دکومی برای شیرآلات آشپزخانه مناسب است؟</h3>\n<ul data-end=\"1643\" data-start=\"1499\">\n<li data-end=\"1533\" data-start=\"1499\">\n<p data-end=\"1533\" data-start=\"1501\">بازار تخصصی دکوراسیون آشپزخانه</p>\n</li>\n<li data-end=\"1566\" data-start=\"1534\">\n<p data-end=\"1566\" data-start=\"1536\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1601\" data-start=\"1567\">\n<p data-end=\"1601\" data-start=\"1569\">امکان مقایسه مدل&zwnj;ها، جنس و سبک</p>\n</li>\n<li data-end=\"1643\" data-start=\"1602\">\n<p data-end=\"1643\" data-start=\"1604\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1703\" data-start=\"1645\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1708\" data-start=\"1705\">\n<h3 data-end=\"1749\" data-start=\"1710\">نکته مهم در انتخاب شیرآلات آشپزخانه</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1898\" data-start=\"1751\">به جنس، طول عمر، سهولت استفاده، قابلیت چرخش و هماهنگی با سینک و دکور توجه کنید. انتخاب شیر مناسب باعث راحتی، دوام و جلوه زیبا در آشپزخانه خواهد شد.</p>',NULL,'شیرآلات آشپزخانه',NULL,90,109,'follow_parents','<svg class=\"size-8 mx-auto block my-2 opacity-50\" fill=\"red\" viewBox=\"-8.5 0 32 32\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\"><g id=\"SVGRepo_bgCarrier\" stroke-width=\"0\"></g><g id=\"SVGRepo_tracerCarrier\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></g><g id=\"SVGRepo_iconCarrier\"> <title>left</title> <path d=\"M7.094 15.938l7.688 7.688-3.719 3.563-11.063-11.063 11.313-11.344 3.531 3.5z\"></path> </g></svg>','follow_parents',11,'follow_parents','\"[]\"','<p>شیرآلات آشپزخانه مناسب، راحتی و زیبایی آشپزخانه شما را تکمیل می&zwnj;کند</p>',NULL,NULL),
('ketabkhane-istaade',NULL,NULL,NULL,NULL,'کتابخانه ایستاده',NULL,87,110,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('ketabkhane-divari',NULL,NULL,NULL,NULL,'کتابخانه دیواری',NULL,87,111,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('ghafase-divari',NULL,NULL,NULL,NULL,'قفسه دیواری',NULL,87,112,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('shelf-divari',NULL,NULL,NULL,NULL,'شلف دیواری',NULL,87,113,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL),
('shelf-tabaghei',NULL,NULL,NULL,NULL,'شلف طبقه‌ای',NULL,87,114,'follow_parents',NULL,'follow_parents',5,'follow_parents',NULL,NULL,NULL,NULL),
('ketabkhane-modular',NULL,NULL,NULL,NULL,'کتابخانه ماژولار',NULL,87,115,'follow_parents',NULL,'follow_parents',6,'follow_parents',NULL,NULL,NULL,NULL),
('ghafase-modern-minimal',NULL,NULL,NULL,NULL,'قفسه مدرن / مینیمال',NULL,87,116,'follow_parents',NULL,'follow_parents',7,'follow_parents',NULL,NULL,NULL,NULL),
('wall-mirror',NULL,NULL,NULL,NULL,'آینه دیواری',NULL,89,117,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('full-length-mirror',NULL,NULL,NULL,NULL,'آینه قدی (ایستاده)',NULL,89,118,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('tabletop-mirror',NULL,NULL,NULL,NULL,'آینه رومیزی',NULL,89,119,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('round-mirror',NULL,NULL,NULL,NULL,'آینه گرد',NULL,89,120,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL),
('rectangular-mirror',NULL,NULL,NULL,NULL,'آینه مربعی / مستطیلی',NULL,89,121,'follow_parents',NULL,'follow_parents',5,'follow_parents',NULL,NULL,NULL,NULL),
('multi-piece-mirror',NULL,NULL,NULL,NULL,'آینه دکوراتیو چند تکه',NULL,89,122,'follow_parents',NULL,'follow_parents',6,'follow_parents',NULL,NULL,NULL,NULL),
('sunburst-mirror',NULL,NULL,NULL,NULL,'آینه خورشیدی (سان‌برست)',NULL,89,123,'follow_parents',NULL,'follow_parents',7,'follow_parents',NULL,NULL,NULL,NULL),
('backlit-mirror',NULL,NULL,NULL,NULL,'آینه بک‌لایت (نور مخفی)',NULL,89,124,'follow_parents',NULL,'follow_parents',8,'follow_parents',NULL,NULL,NULL,NULL),
('classic-framed-mirror',NULL,NULL,NULL,NULL,'آینه کلاسیک قاب‌دار',NULL,89,125,'follow_parents',NULL,'follow_parents',9,'follow_parents',NULL,NULL,NULL,NULL),
('frameless-modern-mirror',NULL,NULL,NULL,NULL,'آینه مدرن بدون قاب',NULL,89,126,'follow_parents',NULL,'follow_parents',10,'follow_parents',NULL,NULL,NULL,NULL),
('beveled-mirror',NULL,NULL,NULL,NULL,'آینه تراش‌دار',NULL,89,127,'follow_parents',NULL,'follow_parents',11,'follow_parents',NULL,NULL,NULL,NULL),
('touch-mirror',NULL,NULL,NULL,NULL,'آینه لمسی (تاچ)',NULL,89,128,'follow_parents',NULL,'follow_parents',12,'follow_parents',NULL,NULL,NULL,NULL),
('smart-mirror',NULL,NULL,NULL,NULL,'آینه هوشمند',NULL,89,129,'follow_parents',NULL,'follow_parents',13,'follow_parents',NULL,NULL,NULL,NULL),
('decorative-fancy-mirror',NULL,NULL,NULL,NULL,'آینه تزئینی فانتزی',NULL,89,130,'follow_parents',NULL,'follow_parents',14,'follow_parents',NULL,NULL,NULL,NULL),
('console-mirror',NULL,NULL,NULL,NULL,'آینه کنسولی',NULL,89,131,'follow_parents',NULL,'follow_parents',15,'follow_parents',NULL,NULL,NULL,NULL),
('Interior-door',NULL,NULL,NULL,NULL,'درب داخلی',NULL,94,132,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('Entrance-door',NULL,NULL,NULL,NULL,'درب ورودی / ضد سرقت',NULL,94,133,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('Bedroom-door',NULL,NULL,NULL,NULL,'درب اتاق خواب',NULL,94,134,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('Bathroom-door',NULL,NULL,NULL,NULL,'درب حمام / سرویس بهداشتی',NULL,94,135,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL),
('Sliding-window',NULL,NULL,NULL,NULL,'پنجره کشویی',NULL,94,136,'follow_parents',NULL,'follow_parents',5,'follow_parents',NULL,NULL,NULL,NULL),
('Fixed-window',NULL,NULL,NULL,NULL,'پنجره ثابت',NULL,94,137,'follow_parents',NULL,'follow_parents',6,'follow_parents',NULL,NULL,NULL,NULL),
('Double-glazed-window',NULL,NULL,NULL,NULL,'پنجره دو جداره',NULL,94,138,'follow_parents',NULL,'follow_parents',7,'follow_parents',NULL,NULL,NULL,NULL),
('Aluminum-window',NULL,NULL,NULL,NULL,'پنجره آلومینیومی',NULL,94,139,'follow_parents',NULL,'follow_parents',8,'follow_parents',NULL,NULL,NULL,NULL),
('UPVC-window',NULL,NULL,NULL,NULL,'پنجره UPVC',NULL,94,140,'follow_parents',NULL,'follow_parents',9,'follow_parents',NULL,NULL,NULL,NULL),
('Wooden-window',NULL,NULL,NULL,NULL,'پنجره چوبی',NULL,94,141,'follow_parents',NULL,'follow_parents',10,'follow_parents',NULL,NULL,NULL,NULL),
('Decorative-Metal-Window',NULL,NULL,NULL,NULL,'پنجره دکوراتیو / فلزی',NULL,94,142,'follow_parents',NULL,'follow_parents',11,'follow_parents',NULL,NULL,NULL,NULL),
('میز-اداری',NULL,NULL,'',NULL,'میز اداری',NULL,96,143,'follow_parents','','follow_parents',1,'follow_parents','\"[]\"','',NULL,NULL),
('صندلی-اداری',NULL,NULL,NULL,NULL,'صندلی اداری',NULL,96,144,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('دکوریجات-اداری',NULL,NULL,NULL,NULL,'دکوریجات اداری',NULL,97,145,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('گلدان-و-فضای-سبز-اداری',NULL,NULL,NULL,NULL,'گلدان و فضای سبز اداری',NULL,97,146,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('ساعت-دیواری-اداری',NULL,NULL,NULL,NULL,'ساعت دیواری اداری',NULL,97,147,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('چراغ-سقفی-اداری',NULL,NULL,NULL,NULL,'چراغ سقفی اداری',NULL,99,152,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('چراغ-خطی',NULL,NULL,NULL,NULL,'چراغ خطی',NULL,99,153,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('نور-مخفی-اداری',NULL,NULL,NULL,NULL,'نور مخفی اداری',NULL,99,154,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('آباژور-اداری',NULL,NULL,NULL,NULL,'آباژور اداری',NULL,99,155,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL),
('کمد-اداری',NULL,NULL,NULL,NULL,'کمد اداری',NULL,100,156,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('فایل-کشویی',NULL,NULL,NULL,NULL,'فایل کشویی',NULL,100,157,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('قفسه-بایگانی',NULL,NULL,NULL,NULL,'قفسه بایگانی',NULL,100,158,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('کتابخانه-اداری',NULL,NULL,NULL,NULL,'کتابخانه اداری',NULL,100,159,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL),
('کفپوش اداری',NULL,NULL,NULL,NULL,'کفپوش اداری',NULL,101,160,'follow_parents',NULL,'follow_parents',99999,'follow_parents',NULL,NULL,NULL,NULL),
('موکت اداری',NULL,NULL,NULL,NULL,'موکت اداری',NULL,101,161,'follow_parents',NULL,'follow_parents',99999,'follow_parents',NULL,NULL,NULL,NULL),
('دیوارپوش اداری',NULL,NULL,NULL,NULL,'دیوارپوش اداری',NULL,101,162,'follow_parents',NULL,'follow_parents',99999,'follow_parents',NULL,NULL,NULL,NULL),
('پنل آکوستیک',NULL,NULL,NULL,NULL,'پنل آکوستیک',NULL,101,163,'follow_parents',NULL,'follow_parents',99999,'follow_parents',NULL,NULL,NULL,NULL),
('کانتر-پذیرش',NULL,NULL,NULL,NULL,'کانتر پذیرش',NULL,102,164,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('صندلی-انتظار',NULL,NULL,NULL,NULL,'صندلی انتظار',NULL,102,166,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('تابلو-راهنما',NULL,NULL,NULL,NULL,'تابلو راهنما',NULL,102,167,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL),
('استند-و-اکسسوری',NULL,NULL,NULL,NULL,'استند و اکسسوری',NULL,102,168,'follow_parents',NULL,'follow_parents',5,'follow_parents',NULL,NULL,NULL,NULL),
('پرده-اداری',NULL,NULL,NULL,NULL,'پرده اداری',NULL,103,169,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('تخته-وایت‌برد-و-گلس‌برد',NULL,NULL,NULL,NULL,'تخته وایت‌برد و گلس‌برد',NULL,103,170,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('اکسسوری-رومیزی',NULL,NULL,NULL,NULL,'اکسسوری رومیزی',NULL,103,171,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('مبل-اداری',NULL,NULL,NULL,NULL,'مبل اداری',NULL,96,172,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('زیرپایی-اداری',NULL,NULL,NULL,NULL,'زیرپایی اداری',NULL,103,173,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL),
('ارگانایزر-رومیزی',NULL,NULL,NULL,NULL,'ارگانایزر رومیزی',NULL,103,174,'follow_parents',NULL,'follow_parents',5,'follow_parents',NULL,NULL,NULL,NULL),
('پایه-مانیتور',NULL,NULL,NULL,NULL,'پایه مانیتور',NULL,103,175,'follow_parents',NULL,'follow_parents',6,'follow_parents',NULL,NULL,NULL,NULL),
('قفسه-دیواری',NULL,NULL,NULL,NULL,'قفسه دیواری',NULL,104,176,'follow_parents',NULL,'follow_parents',1,'follow_parents',NULL,NULL,NULL,NULL),
('قفسه-ایستاده',NULL,NULL,NULL,NULL,'قفسه ایستاده',NULL,104,177,'follow_parents',NULL,'follow_parents',2,'follow_parents',NULL,NULL,NULL,NULL),
('ویترین-شیشه‌ای',NULL,NULL,NULL,NULL,'ویترین شیشه‌ای',NULL,104,178,'follow_parents',NULL,'follow_parents',3,'follow_parents',NULL,NULL,NULL,NULL),
('شلف-و-استند-محصول',NULL,NULL,NULL,NULL,'شلف و استند محصول',NULL,104,179,'follow_parents',NULL,'follow_parents',4,'follow_parents',NULL,NULL,NULL,NULL),
('میز-آرایش','میز آرایش | خرید و فروش تخصصی میز آرایش و توالت در دکومی','بازار تخصصی میز آرایش برای خرید و فروش انواع میز آرایش چوبی، MDF، مدرن و کلاسیک با کشو و آینه. آگهی‌های نو و دست‌دوم در دکومی','<div>\n<article dir=\"auto\" tabindex=\"-1\" data-turn=\"assistant\" data-scroll-anchor=\"true\" data-testid=\"conversation-turn-296\" data-turn-id=\"request-69235b7a-ec90-8327-8024-651fc88bafb1-51\">\n<div>\n<div tabindex=\"-1\">\n<div>\n<div dir=\"auto\" data-message-model-slug=\"gpt-5-mini\" data-message-id=\"fdb6d06a-287c-4dc2-ae06-92600933cd44\" data-message-author-role=\"assistant\">\n<div>\n<div>\n<h3 data-end=\"549\" data-start=\"512\">میز آرایش؛ زیبایی و نظم در یک قاب</h3>\n<p data-end=\"767\" data-start=\"551\">میز آرایش جزو اجزای مهم اتاق خواب و اتاق آرایش است که علاوه بر ایجاد نظم برای لوازم آرایشی، جلوه&zwnj;ای زیبا و کاربردی به فضا می&zwnj;بخشد. انتخاب میز آرایش مناسب باعث راحتی استفاده، دسترسی آسان و هماهنگی با دکوراسیون می&zwnj;شود.</p>\n<p data-end=\"867\" data-start=\"769\">دکومی این دسته را به صورت تخصصی طراحی کرده تا خرید و فروش میز آرایش سریع، هدفمند و آسان انجام شود.</p>\n<hr data-end=\"872\" data-start=\"869\">\n<h3 data-end=\"918\" data-start=\"874\">چه مدل&zwnj;هایی در دسته میز آرایش موجود است؟</h3>\n<p data-end=\"974\" data-start=\"920\">در این بخش می&zwnj;توانید انواع میز آرایش را مشاهده کنید:</p>\n<ul data-end=\"1111\" data-start=\"975\">\n<li data-end=\"993\" data-start=\"975\">\n<p data-end=\"993\" data-start=\"977\">میز آرایش چوبی</p>\n</li>\n<li data-end=\"1011\" data-start=\"994\">\n<p data-end=\"1011\" data-start=\"996\">میز آرایش MDF</p>\n</li>\n<li data-end=\"1040\" data-start=\"1012\">\n<p data-end=\"1040\" data-start=\"1014\">میز آرایش مدرن و مینیمال</p>\n</li>\n<li data-end=\"1061\" data-start=\"1041\">\n<p data-end=\"1061\" data-start=\"1043\">میز آرایش کلاسیک</p>\n</li>\n<li data-end=\"1089\" data-start=\"1062\">\n<p data-end=\"1089\" data-start=\"1064\">میز آرایش با کشو و آینه</p>\n</li>\n<li data-end=\"1111\" data-start=\"1090\">\n<p data-end=\"1111\" data-start=\"1092\">میز آرایش دست&zwnj;دوم</p>\n</li>\n</ul>\n<p data-end=\"1173\" data-start=\"1113\">تمام این محصولات در یک بازار تخصصی و قابل مقایسه قرار دارند.</p>\n<hr data-end=\"1178\" data-start=\"1175\">\n<h3 data-end=\"1218\" data-start=\"1180\">خرید و فروش میز آرایش بدون سردرگمی</h3>\n<p data-end=\"1419\" data-start=\"1220\">دکومی با تمرکز روی دکوراسیون منزل مسیر انتخاب و فروش را کوتاه کرده است.<br data-end=\"1294\" data-start=\"1291\">فروشندگان می&zwnj;توانند میز نو یا دست&zwnj;دوم خود را ثبت کنند و همزمان در چند شهر و استان نمایش دهند تا بازدید هدفمندتری دریافت کنند.</p>\n<hr data-end=\"1424\" data-start=\"1421\">\n<h3 data-end=\"1465\" data-start=\"1426\">چرا دکومی برای میز آرایش مناسب است؟</h3>\n<ul data-end=\"1609\" data-start=\"1467\">\n<li data-end=\"1497\" data-start=\"1467\">\n<p data-end=\"1497\" data-start=\"1469\">بازار تخصصی دکوراسیون منزل</p>\n</li>\n<li data-end=\"1530\" data-start=\"1498\">\n<p data-end=\"1530\" data-start=\"1500\">نمایش آگهی&zwnj;ها به مخاطب واقعی</p>\n</li>\n<li data-end=\"1567\" data-start=\"1531\">\n<p data-end=\"1567\" data-start=\"1533\">امکان مقایسه مدل&zwnj;ها، جنس و ابعاد</p>\n</li>\n<li data-end=\"1609\" data-start=\"1568\">\n<p data-end=\"1609\" data-start=\"1570\">مناسب برای محصولات سفارشی یا کم&zwnj;تیراژ</p>\n</li>\n</ul>\n<p data-end=\"1669\" data-start=\"1611\">تمرکز تخصصی باعث تجربه خرید و فروش سریع و مطمئن&zwnj;تر می&zwnj;شود.</p>\n<hr data-end=\"1674\" data-start=\"1671\">\n<h3 data-end=\"1708\" data-start=\"1676\">نکته مهم در انتخاب میز آرایش</h3>\n<p data-is-only-node=\"\" data-is-last-node=\"\" data-end=\"1858\" data-start=\"1710\">به ابعاد، جنس، تعداد کشوها، نوع آینه و هماهنگی با سبک دکوراسیون توجه کنید. انتخاب میز آرایش مناسب باعث نظم، راحتی و جلوه زیبا در فضای اتاق خواهد شد.</p>\n</div>\n</div>\n</div>\n</div>\n<div>&nbsp;</div>\n<div>\n<div>&nbsp;</div>\n</div>\n</div>\n</div>\n</article>\n</div>\n<div data-edge=\"true\" aria-hidden=\"true\">&nbsp;</div>',NULL,'میز آرایش',NULL,91,180,'follow_parents','','follow_parents',9,'follow_parents','\"[]\"','<p data-end=\"461\" data-start=\"401\">میز آرایش مناسب، نظم و زیبایی فضای اتاق شما را تکمیل می&zwnj;کند</p>',NULL,NULL);
/*!40000 ALTER TABLE `sub_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `support`
--

DROP TABLE IF EXISTS `support`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `support` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ip` varchar(45) NOT NULL,
  `name` varchar(191) NOT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `title` varchar(191) DEFAULT NULL,
  `message` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support`
--

LOCK TABLES `support` WRITE;
/*!40000 ALTER TABLE `support` DISABLE KEYS */;
/*!40000 ALTER TABLE `support` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ticket_messages`
--

DROP TABLE IF EXISTS `ticket_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `message` text NOT NULL,
  `is_admin_reply` tinyint(1) NOT NULL DEFAULT 0,
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attachments`)),
  `voice_message` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_messages_ticket_id_foreign` (`ticket_id`),
  KEY `ticket_messages_user_id_foreign` (`user_id`),
  CONSTRAINT `ticket_messages_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ticket_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ticket_messages`
--

LOCK TABLES `ticket_messages` WRITE;
/*!40000 ALTER TABLE `ticket_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `ticket_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tickets`
--

DROP TABLE IF EXISTS `tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tickets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `subject` varchar(191) NOT NULL,
  `status` enum('open','waiting','answered','closed') NOT NULL DEFAULT 'open',
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `category` varchar(191) DEFAULT NULL,
  `last_reply_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tickets_user_id_foreign` (`user_id`),
  CONSTRAINT `tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tickets`
--

LOCK TABLES `tickets` WRITE;
/*!40000 ALTER TABLE `tickets` DISABLE KEYS */;
/*!40000 ALTER TABLE `tickets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `top_up_requests`
--

DROP TABLE IF EXISTS `top_up_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `top_up_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `amount` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `ad_id` bigint(20) unsigned DEFAULT NULL,
  `purpose` varchar(191) DEFAULT NULL,
  `boost_days` smallint(5) unsigned DEFAULT NULL,
  `boost_image_id` bigint(20) unsigned DEFAULT NULL,
  `boost_schedule_at` datetime DEFAULT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `receipt_path` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `top_up_requests_user_id_foreign` (`user_id`),
  KEY `top_up_requests_ad_id_index` (`ad_id`),
  KEY `top_up_requests_purpose_index` (`purpose`),
  CONSTRAINT `top_up_requests_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE SET NULL,
  CONSTRAINT `top_up_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `top_up_requests`
--

LOCK TABLES `top_up_requests` WRITE;
/*!40000 ALTER TABLE `top_up_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `top_up_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `user_id` bigint(20) unsigned NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `type` varchar(191) NOT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'waiting',
  `amount` varchar(191) NOT NULL,
  `title` varchar(191) NOT NULL,
  `return_url` varchar(191) DEFAULT NULL,
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `transactionId` varchar(191) NOT NULL,
  `referenceId` varchar(191) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transactions_transactionid_unique` (`transactionId`),
  KEY `transactions_user_id_foreign` (`user_id`),
  CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) DEFAULT NULL,
  `google_id` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `role` varchar(191) DEFAULT 'user',
  `avatar` varchar(191) DEFAULT NULL,
  `provider` varchar(20) DEFAULT NULL,
  `provider_id` varchar(191) DEFAULT NULL,
  `access_token` varchar(191) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `username` text DEFAULT NULL,
  `useridcode` text DEFAULT NULL,
  `verifydate` timestamp NULL DEFAULT NULL,
  `registerip` text DEFAULT NULL,
  `lastloginip` text DEFAULT NULL,
  `lastlogindate` timestamp NULL DEFAULT NULL,
  `bookmarks_count` int(11) DEFAULT NULL,
  `ads_count` int(11) DEFAULT NULL,
  `notifications_count` int(11) DEFAULT NULL,
  `national_code` varchar(10) DEFAULT NULL,
  `verify_level` varchar(30) DEFAULT 'not_verified',
  `city_name` varchar(191) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `has_subscription` tinyint(1) NOT NULL DEFAULT 0,
  `subscription_expiry` datetime DEFAULT NULL,
  `unread_messages_count` int(11) NOT NULL DEFAULT 0,
  `photo` varchar(191) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_google_id_unique` (`google_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `google_id`, `phone`, `email_verified_at`, `password`, `is_admin`, `role`, `avatar`, `provider`, `provider_id`, `access_token`, `remember_token`, `created_at`, `updated_at`, `username`, `useridcode`, `verifydate`, `registerip`, `lastloginip`, `lastlogindate`, `bookmarks_count`, `ads_count`, `notifications_count`, `national_code`, `verify_level`, `city_name`, `city_id`, `has_subscription`, `subscription_expiry`, `unread_messages_count`, `photo`) VALUES (1,'دکومی',NULL,NULL,'09130108100',NULL,'q60SqcwMdbRe4Dt1igRZlzSYBYBjafzi',1,'superuser',NULL,NULL,NULL,NULL,NULL,'2026-08-15 20:19:01','2026-08-16 19:35:14',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,0,NULL,'not_verified',NULL,NULL,0,NULL,0,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users_extra_data`
--

DROP TABLE IF EXISTS `users_extra_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users_extra_data` (
  `user_id` int(11) NOT NULL,
  `referer` varchar(191) DEFAULT NULL,
  `referral_code` varchar(191) NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  UNIQUE KEY `users_extra_data_user_id_unique` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users_extra_data`
--

LOCK TABLES `users_extra_data` WRITE;
/*!40000 ALTER TABLE `users_extra_data` DISABLE KEYS */;
INSERT INTO `users_extra_data` (`user_id`, `referer`, `referral_code`, `data`, `created_at`, `updated_at`) VALUES (1,NULL,'Gctq2o','{\"firstLogin\":false,\"hasPublishedAnyAdBefore\":true}',NULL,NULL);
/*!40000 ALTER TABLE `users_extra_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `videos`
--

DROP TABLE IF EXISTS `videos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `videos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(191) NOT NULL,
  `ad_id` bigint(20) unsigned NOT NULL,
  `order` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `videos_path_unique` (`path`),
  KEY `videos_ad_id_foreign` (`ad_id`),
  CONSTRAINT `videos_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `videos`
--

LOCK TABLES `videos` WRITE;
/*!40000 ALTER TABLE `videos` DISABLE KEYS */;
/*!40000 ALTER TABLE `videos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `views`
--

DROP TABLE IF EXISTS `views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `views` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `viewable_type` varchar(191) NOT NULL,
  `viewable_id` bigint(20) unsigned NOT NULL,
  `visitor` text DEFAULT NULL,
  `collection` varchar(191) DEFAULT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `views_viewable_type_viewable_id_index` (`viewable_type`,`viewable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=116 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `views`
--

LOCK TABLES `views` WRITE;
/*!40000 ALTER TABLE `views` DISABLE KEYS */;
INSERT INTO `views` (`id`, `viewable_type`, `viewable_id`, `visitor`, `collection`, `viewed_at`) VALUES (1,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-08-15 21:31:25'),
(2,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-08-15 21:32:34'),
(3,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-08-15 21:33:35'),
(4,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-08-15 21:38:57'),
(5,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-08-15 21:39:00'),
(6,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-08-16 06:01:58'),
(7,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-08-16 06:02:25'),
(8,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-08-16 06:02:44'),
(9,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-08-16 09:21:10'),
(10,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-08-20 14:07:57'),
(11,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-08-27 14:17:37'),
(12,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-09-01 19:26:37'),
(13,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-09-02 21:06:09'),
(14,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-09-02 21:06:48'),
(15,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-09-02 21:07:35'),
(16,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-09-02 21:08:06'),
(17,'Modules\\Listing\\App\\Models\\Ad',1,'uww2M4tZzTa8HNTmegNV1o96bUTiqa9ihcLdFVTvmTuVpneeMNy3DgqG1VrBay2AgE5wmWYTFrYM3gxk',NULL,'2026-09-02 21:08:48'),
(18,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-09-04 11:19:19'),
(19,'Modules\\Listing\\App\\Models\\Ad',1,'Klq1cu8ZwPm8I51VeVS892HIRqOvEyuY828sz6a7hw3uWBVNr7SXNkbqqX0PalVqcrajMBf3QO3sCl7f',NULL,'2026-09-10 21:35:07'),
(20,'Modules\\Listing\\App\\Models\\Ad',1,'Klq1cu8ZwPm8I51VeVS892HIRqOvEyuY828sz6a7hw3uWBVNr7SXNkbqqX0PalVqcrajMBf3QO3sCl7f',NULL,'2026-09-10 21:37:04'),
(21,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-09-15 09:18:31'),
(22,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-09-15 09:18:48'),
(23,'Modules\\Listing\\App\\Models\\Ad',1,'iM5MqfFQM5GumMTdvN1CW7oFZuDpVeXXcVxIoW9E2a3BSbYWaZw4CY11taMkl1zDEWrBLgfxezFRYcpS',NULL,'2026-09-15 16:54:53'),
(24,'Modules\\Listing\\App\\Models\\Ad',1,'n08i2i8C9h7hnagviWxNVnLku8pSFS1TwyOcHxkUUM6JzLPS0irwpRWjGnFg1oBQPJ0S7Wvg7hHoTfvq',NULL,'2026-09-18 15:12:45'),
(25,'Modules\\Listing\\App\\Models\\Ad',1,'CCcifvm5uIoggOeKTuC5c82bGdn1CjwPTYjJ9n4Qohir7kdmf1GcKdEGOIVf6Boi4WTw0NpUzwNHTFEt',NULL,'2026-09-22 18:22:08'),
(26,'Modules\\Listing\\App\\Models\\Ad',1,'ud8vtasXwp1yoZV32zgEE7FYA7lrU3czcuhDfOomchR7abvirY5vSmuJs4gXbJuOJWVk1dvBoeh3EvZC',NULL,'2026-09-23 21:55:08'),
(27,'Modules\\Listing\\App\\Models\\Ad',1,'Rh7Ia3KXDoDwLR1um2I2fgkoMBAuiDc2A3mcg7gliVI29WqacNlQMvt9BlvW4xpQKFDy9YjuiA1dCUF5',NULL,'2026-09-25 02:11:29'),
(28,'Modules\\Listing\\App\\Models\\Ad',1,'dYm1kBo5oKygj5zab3CY2HvZqQ7FuF1WRkjRSQVSMNTHvuHRkaL05AArtT8JfjaocTzqLs1KT1ofAXvB',NULL,'2026-09-25 02:11:36'),
(29,'Modules\\Listing\\App\\Models\\Ad',1,'ROynbPZcXkxaleGeI8oEc7FiSezOUBpq457NTn8SKskjwP4A4yT6Tid2w1seAKtUQgTGzQ2em43qZOmX',NULL,'2026-09-25 12:19:05'),
(30,'Modules\\Listing\\App\\Models\\Ad',1,'JjubRE2zaR9sIUg0i2pxwKHrUoqsz1cPPyrgiNeriKAzhzaVaRZP8jk2MhnIhPBcYyTvIeaIFAnoniSV',NULL,'2026-09-25 12:19:16'),
(31,'Modules\\Listing\\App\\Models\\Ad',1,'nUvwy2jNJEcQhkrG72NOEnVuogVpovwZdCY92alDE1YN4FS850gTDy5rgqrwHw5mgZ6JxHojho0Hoyn7',NULL,'2026-09-27 11:38:01'),
(32,'Modules\\Listing\\App\\Models\\Ad',1,'pFjjsqBuZG8awfVz9mGgS7Riei5AbftcFRBzECfvrTsa4BHwyRwSiqf6CRFsGUNl1RrUZypn6tUOgywn',NULL,'2026-09-29 03:28:59'),
(33,'Modules\\Listing\\App\\Models\\Ad',1,'RCOqbyM5VdARhl4xiVWkmdLTBQRXfujYkrlradypv313J3gKqIHiQTBv6cYtiBZSN9zKlZoRSMk75LfR',NULL,'2026-09-29 03:29:03'),
(34,'Modules\\Listing\\App\\Models\\Ad',1,'1exM8cd0363UAI9lqtKy60vMkapZ57GnRbMyPVpJu7hnaaFaGIfSfxUkGMaVGA45UDhnTjv807s7F3YR',NULL,'2026-10-01 09:53:23'),
(35,'Modules\\Listing\\App\\Models\\Ad',1,'DcJk62QVkQtWTyL2Lxr3dk6eeWGtzpExEt5cmbVSYzMyxjulMMRPeeLhQWqftttKKtKdPjZ0RjlyJacw',NULL,'2026-10-02 03:40:24'),
(36,'Modules\\Listing\\App\\Models\\Ad',1,'5DQFqyRWVQ0m9jcOO7JGjtCgrkbOvlMFYIJx8fezRodc7URdqorTwKZtWyrZayRYF5AuHhLx1wt2zSOA',NULL,'2026-10-02 03:40:26'),
(37,'Modules\\Listing\\App\\Models\\Ad',1,'ujMmUUSPDthe4ulZV1OZO4PXU8eIaGQUTdMvxI8jCSEDOADkA7SVtNbGCjw1pB4A0tK60QvshG4QCbDA',NULL,'2026-10-02 03:40:35'),
(38,'Modules\\Listing\\App\\Models\\Ad',1,'MGD7rf1EoGkhgfLm5sMEGaMGck1MoC6eXtPTGy8Cuwc3UwAhTkKLMXsEHqd2d813m8ScakHCuSp6w1tY',NULL,'2026-10-02 03:40:38'),
(39,'Modules\\Listing\\App\\Models\\Ad',1,'CdyP2q1aOL5disSZ6IiiJi66owCcu87YU5l7bL4PlOSAHX69cwkn8DEsnqY8YtZjJIpR6MWUp0W4kqvQ',NULL,'2026-10-02 04:52:22'),
(40,'Modules\\Listing\\App\\Models\\Ad',1,'N3siXV9gc441Qe6DqGRR3Y8ztNgyic6ks2ZqUxYSAdOn4WagHnw9sLnQUlPUqKNyHNN3wC5txIgPq2Pq',NULL,'2026-10-02 04:52:30'),
(41,'Modules\\Listing\\App\\Models\\Ad',1,'usPZHAhCRZjodCeiuXRo20Eehht1pqTWXorcizatH99aJjuH3pzLnxzkoT5RzbW6u9qyoNb1Mzq5u6tb',NULL,'2026-10-02 04:52:33'),
(42,'Modules\\Listing\\App\\Models\\Ad',1,'wf0hiE95dEf1fRawvR93r9AVCR9kyIFqK5qQIEYzny2OEC1DUnCkXTvIDOZrd6oZcPkv6EN5ED55ynRR',NULL,'2026-10-03 09:24:34'),
(43,'Modules\\Listing\\App\\Models\\Ad',1,'g2fS3j14VOSgncVoeAMo0YvoNzemSiL25CZwW9O8OgFmOGu7UXY2jlc7TDuU1mz5q98xViKdwDXyCbZU',NULL,'2026-10-03 10:40:54'),
(44,'Modules\\Listing\\App\\Models\\Ad',1,'QB9GNQSr1rpzGYkGYKQRlEGrn9Qejy2UGliRmcnkomJBrEw9G2dFwHz1Y6m9oyjPQrP2TfChncs5sLcV',NULL,'2026-10-04 20:43:01'),
(45,'Modules\\Listing\\App\\Models\\Ad',1,'mQ75liuCmY0bwfGbd3pJoz0e3FdFx9naEIwodKr0PPGamOgaprn1FRk5i9Q60qI2vWk9cPcgdnfd9PWA',NULL,'2026-10-04 20:43:02'),
(46,'Modules\\Listing\\App\\Models\\Ad',1,'Th6etp48ChcFSla4CybRpxgtPikB8rpVbZEBMqmQfKVPiCLYNlqmOQPhvZ3ryvQSdE374UlT5ztpcUIP',NULL,'2026-10-04 20:43:04'),
(47,'Modules\\Listing\\App\\Models\\Ad',1,'j8hkpE2B5pE7F1inEQJZfnfsCKeM6i5Rsnu7SsdNwguzQZ7AcRix7ZOkLJlp5BW0rGSgDlB5mHK2WnSW',NULL,'2026-10-04 21:29:02'),
(48,'Modules\\Listing\\App\\Models\\Ad',1,'UmIWmfkPxxscb1hEoX9zspEf9HT8dtzQ9KqVBBDphSeFfuvH4562uDE4tSEJVSQDw4skp2bAx5oDZUBA',NULL,'2026-10-04 23:35:42'),
(49,'Modules\\Listing\\App\\Models\\Ad',1,'zGrfwJCV3Cp6MPXEOGNElalS5LItckVLUTCZJljKcQKBf2vLWhVmVODnTXuJgt6e2iOEPM5QGOGZti12',NULL,'2026-10-05 14:35:15'),
(50,'Modules\\Listing\\App\\Models\\Ad',1,'RM3PgkR6qHpU0WPWcDQ5fT9WpsKyhbWpXfWqszCTzGv438qr2l1WagEIeiQ0bZIRoOz5tCmCoqyC4djh',NULL,'2026-10-05 14:41:43'),
(51,'Modules\\Listing\\App\\Models\\Ad',1,'JPn21OCARsuQR2ospRm612KyaHP75h1lHU5rMu1C3vYVsq3LZINILmKnpdlOkq0T9LwjD8W71abkvSU5',NULL,'2026-10-05 14:41:43'),
(52,'Modules\\Listing\\App\\Models\\Ad',1,'NMxKNYG4em6UDT2vvioj7oGkR3KJEjP2DNVGkkL9Wh9DQaDqPLCrL7eqwqtjYaWgeGAbR8Ui3gQsosWg',NULL,'2026-10-05 14:41:44'),
(53,'Modules\\Listing\\App\\Models\\Ad',1,'NX4KmJFEzcZC50GqCSyTsGBHktKFH9wJA06ik7FDT7woGhj5oM6vLeVOVvjBbRHWcqebBEHZF7cbRl04',NULL,'2026-10-05 14:41:51'),
(54,'Modules\\Listing\\App\\Models\\Ad',1,'oibotvm7Gy7eBA5mCz8486JBErXIAVuM0iE7SJGisdJBcWqLqlcyXtWqBksCaHRaZvozGBjNub8xxWF6',NULL,'2026-10-05 14:41:51'),
(55,'Modules\\Listing\\App\\Models\\Ad',1,'hH2Pz5uuP8wsGztq2XpzM3Le2YKTRsgYPRbE77hbAux2NcBuoLiGhjKTZDo3BVITTAeAbzJHxZHiggTZ',NULL,'2026-10-05 16:40:11'),
(56,'Modules\\Listing\\App\\Models\\Ad',1,'Zz9pCFPNzIvU1xIO4cyHkSBw265uoWbRBb5ST99JOTY5FqOML10VRacaXQb1ZAvtiuGwQqoJEzZ2pVJ3',NULL,'2026-10-05 16:40:20'),
(57,'Modules\\Listing\\App\\Models\\Ad',1,'iCmba47bwELvYnibEcVEaMC3Iiy9r0M6JRZcBZDFkmG9UJaeSRQt9VerqpvIdiLrfeVRdx1kSunAZyxL',NULL,'2026-10-05 18:23:24'),
(58,'Modules\\Listing\\App\\Models\\Ad',1,'Kct8ZA3I3KqxNvxJjOOBpPq1HBzh5IPv6FXMwPTTK43AkrYOrCsksCjyGcTZjCWkSJCv2WFXRyK00JXB',NULL,'2026-10-06 02:40:48'),
(59,'Modules\\Listing\\App\\Models\\Ad',1,'m1AM3qcoXn53BFE4LSwIvwAiyufD535ZdgOj4YKIjci9Vel9BIQ54gHfdIDGdvq85VYCiaPO3OWvnZAE',NULL,'2026-10-06 02:40:49'),
(60,'Modules\\Listing\\App\\Models\\Ad',1,'bpPyB6mC3B6Eeksr2Dx4g187CDcdrlLwK1C0F90kYxVxu74hTtAJoYtQ5hiwjyK57SHmysaCMkaOzeyi',NULL,'2026-10-06 02:40:59'),
(61,'Modules\\Listing\\App\\Models\\Ad',1,'Dj4JZgdAH1eliQFoOcrbUsEOTRON4WZmVzmU8dtAkWOYGR8p2VxKwDF7eiN1Xh6yZyRmc9YVO5G3DAZS',NULL,'2026-10-06 03:28:03'),
(62,'Modules\\Listing\\App\\Models\\Ad',1,'2rblveeNKV2CJHKyUcnZjFsxLdTJ29X0k0qsZtjG3yLbMyyBLodKGY15lkjL4u46B9w9XUEhAxZXwVMd',NULL,'2026-10-06 03:28:06'),
(63,'Modules\\Listing\\App\\Models\\Ad',1,'WnIpwOe8W0uFDjs6Io41H5VBCcCttgNuHw9mOFP1xaNsPiobsrIUlIpZ9cfnxmj5hnE7eIcUdIsh383N',NULL,'2026-10-07 21:07:29'),
(64,'Modules\\Listing\\App\\Models\\Ad',1,'jQtxeQ0KVnJ73t7bWQKxKyEn4Rvyqse2BoRDhxldqsdl0uxxRkrwgx8tO1eke4fQPDlcWq58WCaYWA5k',NULL,'2026-10-07 21:07:29'),
(65,'Modules\\Listing\\App\\Models\\Ad',1,'MBZeKQhPd1W3FctbmLfOrn5z8vTX8xEyCEI8KRqKneRhq0AxEpiBqm01bT3wp4BdaUN4vpekcpHJWlom',NULL,'2026-10-07 21:49:46'),
(66,'Modules\\Listing\\App\\Models\\Ad',1,'vfC0XXoQAdb3zpCaIg58zasfuRjZEzgURCEwijqbketiOEqv7D85EeRdw8KONGedz1HGclc8ihrIdGpB',NULL,'2026-10-07 21:49:47'),
(67,'Modules\\Listing\\App\\Models\\Ad',1,'LXEhRnSblmCzx07XUhz318c8mtDvrKHQjnC3UDKty9KBgLW9NLcvgyczUcWPDwO2N3ITjJQ5Cl0ZsuQO',NULL,'2026-10-07 21:49:49'),
(68,'Modules\\Listing\\App\\Models\\Ad',1,'ocjZMGbqFYn0srEum2WwzXwpXJjidxxTN7jI1NoWyEHlL8UJKAihXHcjd7g5zsBDEGSOIgosHNmsC15S',NULL,'2026-10-08 14:32:47'),
(69,'Modules\\Listing\\App\\Models\\Ad',1,'3vt6X1OlLfniMnU16hV2FSbotbkkMYWIfCd49haRXHxW8PpmVCIo5WRJRTgo92StXFuVChZVosaincyE',NULL,'2026-10-08 14:32:53'),
(70,'Modules\\Listing\\App\\Models\\Ad',1,'rsqqGa9vrNUrrQtqh7u8WOsnkgkiJtogNMAsoin4CKdq7D5onEmSiRjOBKidC8X5i7KL67ZongUsUEyS',NULL,'2026-10-08 14:32:57'),
(71,'Modules\\Listing\\App\\Models\\Ad',1,'kk2ZrUUrep1aYlP6AjYrrZZiBdXOOgpu4gjrEGeLJI8hgS52FpLn0nyEpw37fNUcnMgho7XT7Db4iVh0',NULL,'2026-10-08 14:33:00'),
(72,'Modules\\Listing\\App\\Models\\Ad',1,'6t1vOBghvxRgh1c3mXx1Ml7dAlJ5HozOZmsbug7Nkiwend21hpn0CGtQTL3BAFamCBai7K5diDuIC1Ab',NULL,'2026-10-10 02:55:32'),
(73,'Modules\\Listing\\App\\Models\\Ad',1,'Z1azLtwQe3tq7LzngUiPoEHN2A4ZBDNXORNuQk03MOSyp8IZ16LhzqgZZt7AGy8irKQ6NpbqbJNQGEsy',NULL,'2026-10-10 02:55:44'),
(74,'Modules\\Listing\\App\\Models\\Ad',1,'MkII9ln8fGhJGflbHlTFGGT4pzZaq7nYlwnya6YYZqVTgojnXG32Ud1u23Ykm4pP8wRhjim4gpZTrbxF',NULL,'2026-10-10 02:55:46'),
(75,'Modules\\Listing\\App\\Models\\Ad',1,'379xccUuzDOpJMqSlFGTuNmfb1vtYBCXjMCC4hnumRRVMJjpgbCQaagwr19jiaLFLbR3JWN4uPztagoG',NULL,'2026-10-11 05:41:00'),
(76,'Modules\\Listing\\App\\Models\\Ad',1,'6Vy35n599eQRHz7iyBkZ1aViNVv3LsYIdj2MYzHi0TldRUi6rEO5InBAx68hcEgNHLjuUk84KfYuUjb1',NULL,'2026-10-11 06:24:39'),
(77,'Modules\\Listing\\App\\Models\\Ad',1,'GUqfUWk5Tr61NWCA9vdPLAJwWDkYWG9G2GDypCMC9QZCClpkQM2CLRB8OxCzCQF5PqtgFrb4HPCuJNbQ',NULL,'2026-10-11 06:24:44'),
(78,'Modules\\Listing\\App\\Models\\Ad',1,'hKMHjug36au7z912hF7eEmTufSUJKlmJx1ibSPASQiCqODbAn4uMeTaYjWc7CVevRdpXU85IkBqBVvZ9',NULL,'2026-10-11 06:30:23'),
(79,'Modules\\Listing\\App\\Models\\Ad',1,'3iC3GFBrsQagi95CO5Q0pgHGlbdmcLsDre41HKvDUdC80nnkWxCbWzZeExhDFUupEOG0QGrGN1ZSjDSv',NULL,'2026-10-11 08:35:08'),
(80,'Modules\\Listing\\App\\Models\\Ad',1,'AwiFswa7Ij765lyfs2FwB5JAEVUfaLAoPhIRSTySmLmnhseNSuzBjSCnk00Hq0i5gDYI5zjETDp8XTUp',NULL,'2026-10-13 02:37:43'),
(81,'Modules\\Listing\\App\\Models\\Ad',1,'0UL3GleTD6ICQ4DkG0IcstthzaLNNS5rNLX9uVj2TNIH2Zi4NlZck9nnYsgfP5d78vwRiUoJq4A71lCe',NULL,'2026-10-13 02:37:46'),
(82,'Modules\\Listing\\App\\Models\\Ad',1,'nl5M23sVp4u9wWVUvng20S3ZlhPFanAEVpFYoJfta18l3WijzJijNGIc1SGIuFGZFeeTrHaZyVesINBW',NULL,'2026-10-13 02:37:46'),
(83,'Modules\\Listing\\App\\Models\\Ad',1,'QnjgEQsWQEoJpCl6nbtFUVdQIjmyVkFTV39PnOqXRhIQVKNEWdoZpdar9V4t76dGp0ZVxvHKsDPfCySw',NULL,'2026-10-15 02:41:33'),
(84,'Modules\\Listing\\App\\Models\\Ad',1,'AP5pceOKhtSzO4SvJls6ZiwKtxiIitDwjSCMLUfDjNAb6bSbBVaQrG9SySNNE8MTSdwfWbZyMpHMLyDG',NULL,'2026-10-15 02:41:36'),
(85,'Modules\\Listing\\App\\Models\\Ad',1,'EsulUddOnT2Hu4P9U97pS09YklmxB6GU6vKmyNY1C5adX1V0o51NW85v62SCHSo1GPT2lrrGPRaXtGxM',NULL,'2026-10-15 02:41:43'),
(86,'Modules\\Listing\\App\\Models\\Ad',1,'1nYBDyVAGKnw9qX9uSGwq6yVgUwAsDhcyeNrYg2VJqQe7iA7mvtogPqUQYYOZmYtbOvM6kMcL1qoozJK',NULL,'2026-10-16 02:36:07'),
(87,'Modules\\Listing\\App\\Models\\Ad',1,'lynicJxWkUG2J0HAyKNscx7uuNwqFoXZ4PPJFvZ1gYzE45Mwr9hQ6Ocx2veL0IrCSu8yDD0Bq6Yn7s5Y',NULL,'2026-10-16 02:36:21'),
(88,'Modules\\Listing\\App\\Models\\Ad',1,'smrMilWtbc5aplwz0Eo0n13Hf2fhpzCH8kaqxGQsFLxI7idLpdoqW9oMy368vlJlswfBiPzMDPc1rUpM',NULL,'2026-10-17 02:38:59'),
(89,'Modules\\Listing\\App\\Models\\Ad',1,'qh1qyqdIc9dBS7xbQ5TGtkfeVUKOV7unRLf3rbjjYkpvYWkzBc0sircEeStpuYC1dBFp3U1ZlqJ1p3QS',NULL,'2026-10-17 02:39:03'),
(90,'Modules\\Listing\\App\\Models\\Ad',1,'4haLpr8IJZ5BZJCqmhrzaFlgWpJPWc0gDcKafzxUHcjX51B0Yu36jVVJGsWUsL4rBfYElgu0wPXl0M6G',NULL,'2026-10-17 03:44:38'),
(91,'Modules\\Listing\\App\\Models\\Ad',1,'qe6tzgh8IHsVu9Mcojf5PO61mM05XMFPnDn5DMrh46CV3LJCRAPWPZuG4XtiiF9jxfeqMv6bfKsXJYlj',NULL,'2026-10-17 11:09:33'),
(92,'Modules\\Listing\\App\\Models\\Ad',1,'jAdO4tRMroLWZnDTCkMRER5yOWYk4E87K2LowmSNLgJUfkUuaMqRCe0Yq7a8sqaYWS1fIDa0iBLUxPbV',NULL,'2026-10-17 11:09:36'),
(93,'Modules\\Listing\\App\\Models\\Ad',1,'9SyiD6XAHfn6w6PLwEuTOXW04JNn0lSFHDC3hEQwoZcQMXx3Kf2NO3ltVEvssqaolPwnDiDV0r5ZcN4M',NULL,'2026-10-18 03:05:11'),
(94,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-10-18 21:53:19'),
(95,'Modules\\Listing\\App\\Models\\Ad',1,'mh6N7Q7tYzn6PQsZIYFmLscOdP8ryzQq7ZJDUe2Ridxb58hW5smMimHFTXn9oKW34c7lDRk7z3VZgQl2',NULL,'2026-10-19 01:01:33'),
(96,'Modules\\Listing\\App\\Models\\Ad',1,'7NBiv3SpNfPuijGlgrEvripanQwrOeNW5zveSQh9cbgnAss7XFB01RciuIpNAWim0Sn7LIeLAvzdQluy',NULL,'2026-10-19 03:45:34'),
(97,'Modules\\Listing\\App\\Models\\Ad',1,'jzVtxAFSACGsEq5BlYrjsZQDoveIW0itxq3SxGGK9JpoE8liGj1By8dqjMJepQnpezF5yjebS5a0LqsS',NULL,'2026-10-19 04:17:17'),
(98,'Modules\\Listing\\App\\Models\\Ad',1,'0WxZBCMP7KunV4KtddC3ptXAv9JP1DDd0rtiKjHqF6QrAQJ3in53YnpoVBWbhpgaL7XnpPevICFKcGpq',NULL,'2026-10-19 04:17:27'),
(99,'Modules\\Listing\\App\\Models\\Ad',1,'DQzULSXUgcevybVEkuduMZsd76fI03AdvCCTOk3TMwwENpHM84xSeprBcrzi60GDo73ppATibucYWv1I',NULL,'2026-10-19 04:49:53'),
(100,'Modules\\Listing\\App\\Models\\Ad',1,'HDUalXT3TIAN2xuzrza0sqnIfEjAWLla0wQygAMH0VKsHKJbweOZLkdaNWCSk7hm39l9zVQUWUXkAc7I',NULL,'2026-10-19 07:12:57'),
(101,'Modules\\Listing\\App\\Models\\Ad',1,'1O1qp0Dh0O38aREeFZp9fhSDLUhvo2L9FLAUSBNRdkfPugvgtL5rhZ4QJEkfLUHdW4AbSqUXVz3BqIW5',NULL,'2026-10-20 02:36:07'),
(102,'Modules\\Listing\\App\\Models\\Ad',1,'70fpDUN4DIRHnE7qQ7fwQTRGU43DTA8oGCJiIXgMElabbowqFJ2bDkiqwnONvSW9ZJJONe9CiE4cavPY',NULL,'2026-10-20 02:36:13'),
(103,'Modules\\Listing\\App\\Models\\Ad',1,'OIN1TDTQexf2OUCVvv1ojyiNxqh51CZBpRUlG5h3Il75U0SjNvwWlB0PGniz029yPaDTVgU9jfQVomP9',NULL,'2026-10-20 02:36:16'),
(104,'Modules\\Listing\\App\\Models\\Ad',1,'6d10ZJ6BiYmPvhHlzswQOMAwbLrQE2GWTWJ3UqIToRLpQd8W8efpXipLmN1dT59N2srNiefcPu10vvYe',NULL,'2026-10-20 02:36:17'),
(105,'Modules\\Listing\\App\\Models\\Ad',1,'xUjgkSyIxDf3suaEBEpj9Nwsp1pHnRGavbJqkLEhnERoQv2GARRjB17qtb92354cQuzYI5vmAkxgrjMq',NULL,'2026-10-20 03:44:56'),
(106,'Modules\\Listing\\App\\Models\\Ad',1,'S51klVJT7PiUMSItuWCeBGgQ2DtqPAGOFPJZ0GjjtB9DUmYC9x9WFVXGsNP6DdXAyuB0dcgBn8GkVoeg',NULL,'2026-10-21 02:37:54'),
(107,'Modules\\Listing\\App\\Models\\Ad',1,'36oL1degllgl3uuqucadbowKOJ1KV2pGad3f3ZuobDhmaJ9Ah7gacO8tYHntAyxRqzU9aT5AXJZecrEP',NULL,'2026-10-21 03:27:48'),
(108,'Modules\\Listing\\App\\Models\\Ad',1,'CPaJ0y75pn7bezvS2bM34wjbd7f6eTSffJFAYaj946a73pQyQ8KvAbHQ8TiqNDDnYk3ebaWdZkZnCHyy',NULL,'2026-10-21 20:31:00'),
(109,'Modules\\Listing\\App\\Models\\Ad',1,'bwsqtvBhscibsnmmWQT4H3gxpOhTdsxMEkcxOt72wvWBUXVcHkUePufULofRRPXVkRUaE34G9Qc6iiSD',NULL,'2026-11-02 08:35:17'),
(110,'Modules\\Listing\\App\\Models\\Ad',1,'Zofp3cQjy9Mg2KwSu86oQPMls9wTFdWPHHXzCq7Eq6GGRfGD3hT4ELMWducOWnwqxEG33PxXmTTXkUD1',NULL,'2026-11-02 08:35:25'),
(111,'Modules\\Listing\\App\\Models\\Ad',1,'yBu0iFdueL3JQzTX48WGJ8dnevqB3ZbhaePWCwZlm8w2O8XRo4k1wOnFKiaY27sBg8DltZLjOkqbFjcD',NULL,'2026-11-02 08:36:30'),
(112,'Modules\\Listing\\App\\Models\\Ad',1,'fh6QFIsrbBYMm5ziK58DHphnVLB1I3CeMdXcXDG8CJCv5jVlp0PLvLGOEZ6R45x8K8qcHsUSVsBSZXRL',NULL,'2026-11-02 09:35:07'),
(113,'Modules\\Listing\\App\\Models\\Ad',1,'BTHnB9a09OjaxC9leA5jA9r4kcBDJoO9vHdBsWa2tNuV4K0k7ZOKgowXv6upLfn83mhTnA9g5LwCqXpJ',NULL,'2026-11-03 02:55:55'),
(114,'Modules\\Listing\\App\\Models\\Ad',1,'eTjUrIKK1hOYvVwdZ7gNBKDml3WOhjsrMm3PDKfg0tt2AVbtt3b79CYkZPv3wTn6z0HLc7ZzfEJhBGiA',NULL,'2026-11-15 04:32:33'),
(115,'Modules\\Listing\\App\\Models\\Ad',1,'KzGauI5Dqbr3Jp7HaGuiIx0NeZPOc6tFnS4lUFDr099EGhT4xyASTOn489AhCOE1hOYQvijESmjw6HKX',NULL,'2026-11-19 03:18:39');
/*!40000 ALTER TABLE `views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wallets`
--

DROP TABLE IF EXISTS `wallets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `wallets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `balance` decimal(20,2) DEFAULT 0.00,
  `gift_balance` decimal(20,2) DEFAULT 0.00,
  `income_balance` decimal(20,2) DEFAULT 0.00,
  `currency` varchar(191) NOT NULL DEFAULT 'IRT',
  `blocked_balance` decimal(20,2) DEFAULT 0.00,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallets_user_id_unique` (`user_id`),
  CONSTRAINT `wallets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wallets`
--

LOCK TABLES `wallets` WRITE;
/*!40000 ALTER TABLE `wallets` DISABLE KEYS */;
INSERT INTO `wallets` (`id`, `user_id`, `balance`, `gift_balance`, `income_balance`, `currency`, `blocked_balance`) VALUES (1,1,0.00,0.00,0.00,'IRT',0.00);
/*!40000 ALTER TABLE `wallets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `web_push_notification_deliveries`
--

DROP TABLE IF EXISTS `web_push_notification_deliveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `web_push_notification_deliveries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `notification_id` bigint(20) unsigned NOT NULL,
  `subscription_id` bigint(20) unsigned NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `claimed_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `attempts` smallint(5) unsigned NOT NULL DEFAULT 0,
  `last_error` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `web_push_notification_subscription_unique` (`notification_id`,`subscription_id`),
  KEY `web_push_notification_deliveries_subscription_id_foreign` (`subscription_id`),
  KEY `web_push_notification_deliveries_status_claimed_at_index` (`status`,`claimed_at`),
  CONSTRAINT `web_push_notification_deliveries_notification_id_foreign` FOREIGN KEY (`notification_id`) REFERENCES `web_push_notifications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `web_push_notification_deliveries_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `web_push_subscriptions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `web_push_notification_deliveries`
--

LOCK TABLES `web_push_notification_deliveries` WRITE;
/*!40000 ALTER TABLE `web_push_notification_deliveries` DISABLE KEYS */;
/*!40000 ALTER TABLE `web_push_notification_deliveries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `web_push_notifications`
--

DROP TABLE IF EXISTS `web_push_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `web_push_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `notification_key` varchar(191) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `url` text DEFAULT NULL,
  `tag` varchar(191) DEFAULT NULL,
  `icon` text DEFAULT NULL,
  `badge` text DEFAULT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `renotify` tinyint(1) NOT NULL DEFAULT 1,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `sent_at` timestamp NULL DEFAULT NULL,
  `last_error` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `web_push_notifications_notification_key_unique` (`notification_key`),
  KEY `web_push_notifications_user_id_status_index` (`user_id`,`status`),
  CONSTRAINT `web_push_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `web_push_notifications`
--

LOCK TABLES `web_push_notifications` WRITE;
/*!40000 ALTER TABLE `web_push_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `web_push_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `web_push_subscriptions`
--

DROP TABLE IF EXISTS `web_push_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `web_push_subscriptions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `endpoint` text NOT NULL,
  `endpoint_hash` char(64) NOT NULL,
  `public_key` varchar(255) NOT NULL,
  `auth_token` varchar(255) NOT NULL,
  `content_encoding` varchar(32) DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `web_push_subscriptions_endpoint_hash_unique` (`endpoint_hash`),
  KEY `web_push_subscriptions_user_id_revoked_at_index` (`user_id`,`revoked_at`),
  CONSTRAINT `web_push_subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `web_push_subscriptions`
--

LOCK TABLES `web_push_subscriptions` WRITE;
/*!40000 ALTER TABLE `web_push_subscriptions` DISABLE KEYS */;
INSERT INTO `web_push_subscriptions` (`id`, `user_id`, `endpoint`, `endpoint_hash`, `public_key`, `auth_token`, `content_encoding`, `last_used_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (1,1,'https://fcm.googleapis.com/fcm/send/eppibKHl_OA:APA91bFehHCKrSxFjpTPHKV0f2B-bJhPlzNg1tdBTSfgmCnus_Lm18PogV0nR7x4SNlPdhYtOObfwEpcPsCh99648Ueyn8AbMgJcYN65hEOcgierulOY_wsbOh_ntLc-3LyUxUtxNixY','3a6b0df66ee5e0acf273946588b1fe7269792518c875dccba5c5f11d1a8b00ab','BKXo5P2d4GQVtQWMS5Db-vwIn2xgPW-ewu3uwrru5t3rmmSAAaylQsE6o1bzJ4d1LSgvpJlkZrdQQAWU3mUhhIM','UkYsfmMSSQqZLVUtXhTtrw','aes128gcm','2026-09-25 18:10:20',NULL,'2026-09-07 13:49:34','2026-09-25 18:10:20'),
(2,1,'https://fcm.googleapis.com/fcm/send/eRWAqekf3VQ:APA91bFdrqfPaLpJxGPR0xja_wp_t1U-XJqgzvU6sjOp4J5oWmITYmOJqfZMh8G_Ddaw5-ksi9afUUKt5gp4bysQpRjZqRkx-PBHVK4kk5CVfEzlcswXrWoXtye-UH5bZXkTHkU4J2Vu','67713f52d998014ea0fc2ea27fe2825170e753130dff4f6fd3215765bf559b8f','BE7T2FMhHXsOFOwh3r-iJhZJMoV5Lnr0qHfj8w-TiYxfY4lrxTHeKFu-QVQ68EyKidpG-STdXbcUlcggka09_BU','avY4DZcsFUPfHfhTIZoQhQ','aes128gcm','2026-10-23 20:28:47',NULL,'2026-09-10 21:32:54','2026-10-23 20:28:47'),
(3,1,'https://fcm.googleapis.com/fcm/send/eP3GjN4KGmM:APA91bHIProy8MAN19Uhw0rc8ZQGUmZYVvdu3KF9Yue88lICcbSCOWzXsIJdjlHZ0utYvX5PxPHMJOV2teKebagcQg111VItXzShSCW2rqBSS8v3SodkbsLN8T2CLaShWrkYyKg5HdC9','d93c23e051e57a7fd1aaf6cb11a7b3c7dbfaebc4903d4f489f1875707e663b94','BBnuV9S4yxNVt1c43jZKDR-mYRaCRnVdAHAuqEVN1w8kbR-jASs_N9uL6Bk0Z_ASogFeZVyKvJOtFvr82QDHRB0','Wx1yHTYmMSwfdiy5CRrT_A','aes128gcm','2026-09-28 05:25:03',NULL,'2026-09-28 05:25:03','2026-09-28 05:25:03'),
(4,1,'https://fcm.googleapis.com/fcm/send/dXAV_KZ6zvc:APA91bE9AeOqIssLcHvNVEf_ACrMJqgfymf-c-IK-EOBhpObiFNyogCE_qiHYC6WKylSCoydlvcYKb-t2e84JD3Esb60zk7w5FwJOSQNELqV6BrvYgYSlX44zPWuOlHilD8c62kwWzZP','937830a07608e568b59e427f597111cd8ad3f326fd22a085751f08ba33055546','BNARCMKN7FgrOouzvaUjOEMH7vv_CWO33JbLuqOMPrmTTd5mha3EqnbR1K2kFxb1XqsDn-DcyyBoKjTavFbnfTg','XR1juNxOvSGWD-JsAiJLGw','aes128gcm','2026-10-11 06:43:33',NULL,'2026-09-30 04:25:16','2026-10-11 06:43:33'),
(5,1,'https://fcm.googleapis.com/fcm/send/cilqxKkLSJE:APA91bEQmXjP064bDzfVpCRW5xMxxD4O6C0THnA682CnHoimC7nalaXw4iZyJM_TmgYCTUJMEd1kGfIkTzt_V-VTz5f8WGwuo9QGFAaxwcYWgkAWV6RclmAmZZpd-8cZgfjEEqiKkl_C','aa78a76030b9ef0bafb69a81141b3163858e614d109a11f13731f17d484d8a47','BCjAsB34WZg_xQhkDVh6IIkEY8tahPRzrg9h8BgZGaS4mYP77WZUPk8f_baxFbq50q8maFjTao552mVkjhDQSa4','J66ASE_mSPBTh0qCIKPmvQ','aes128gcm','2026-10-13 14:19:27',NULL,'2026-10-13 14:19:27','2026-10-13 14:19:27'),
(6,1,'https://fcm.googleapis.com/fcm/send/fLDwcnj039k:APA91bGuBVRwe411YH4BBZA1nFkWBha5m7j3euXqtw4Hb4OxO5dsZ-zXuqUaGFQZQ6PuOLROSRj-QqKaJ3ONEqSMnrI6S9HVRUeiRjNBAMzW7N-rqKmLwzUcq573DYgYO41lpEHJzclJ','272f38f475db867af4e4e7ea5ee88c682251958b6473447337fef76f4f10875e','BNPFIiJuJlccRSAHG3ZAqErJsVyKhWIeqn77sn6_BdkpOo_sSa8It0QFmlFNfFdQ9RTfcAXX_U7_Bwb24et5or0','M1NLiMdJvX8sisxdPNHzPQ','aes128gcm','2026-10-17 17:12:48',NULL,'2026-10-17 17:12:48','2026-10-17 17:12:48'),
(7,1,'https://fcm.googleapis.com/fcm/send/cJNiAzTwGpU:APA91bHk7F6-T5T1bdD09aWSkFdOq-sUBKbMCGHwRM5V4LvizCuynlHz60jZyl_3YPs0fc82EBIvhXcQvVSDsIBKrBviS6Gfr9F0GJkvgiUwHKTnpVgacsvTPZylrlzIKmdPxIEEYbwV','08dc708458cfbde07f20dd3f99ca963be9f4aaff388ccfcccc3b1fe99cb17cab','BBhwJods8PjyEP-pIsXgPUN5g8Jel3x1k4WOpXXjwENtNF0qMrpokBmyU0SOefTauXXtUl6D86_6Q7X-muqL3Iw','Q7gz9g1aieXYVGNXNp3Umw','aes128gcm','2026-10-19 20:41:12',NULL,'2026-10-19 07:01:31','2026-10-19 20:41:12'),
(8,1,'https://fcm.googleapis.com/fcm/send/eUmPEdsY6X4:APA91bH1GbmQisk6HzVxEP5egyDZ6OyDujpTu86ZudVHuFoSnVeWTBTZoOd6_CuDiyx13KR0MC90OEziooUhBNztUbVEw2OpH9s6QikJbAzZ5r_bnceiptOXnEp--TppgFyk8F4lfKvD','89e2d16ec1dffda27723d73dda1d83727a8de62ba50a58b4eadbdafbffd23ca1','BNxJ9cKTO1lLT-fy0WiI79ozjW5303U1i-SSwIRlWKjRNXLxFsTFlXgdSvEoGQOXXxF4wgtfySweLYjd-3jU8U0','Gc_LNCEWf9XWYafYwyRoFw','aes128gcm','2026-11-01 06:19:58',NULL,'2026-11-01 06:19:58','2026-11-01 06:19:58'),
(9,1,'https://fcm.googleapis.com/fcm/send/eRTUQLeQlOI:APA91bFsVJrFM3d11MXsNE8XrvuQJoGJjSMTFLBX2qJ5SWa8h8EV9jRV4nTirBll_d_wGhhc86V1Jy_Kp_P2TasRwYro2Y_i2PgWHi9d3UOjpSYj2-_Lm6CBKIzpPwEJeB99qxzoMqq9','db0785db8e2a5a7eaa80341f67981fb97860fdc4b6eb33bd1f1f1c2acd778887','BBsbWn1QAOW-bIqhkg73vd-Vsp_9W_gIc2KyGJ-BnrTgFqFQUGO3XrY9DE-ohdMYXjfy45A7Qgx2OsKm9Z7x_hY','Fv3_Ojw8MfT8ijRr1GdAgA','aes128gcm','2026-11-02 09:21:21',NULL,'2026-11-02 09:21:16','2026-11-02 09:21:21'),
(10,1,'https://fcm.googleapis.com/fcm/send/cl3JE9RF57Y:APA91bEVe7vXygyZeZRhRkxru_yJve4l2pk2mYecL9IkjLiiLSnUjdvHIFTUALuNMXXSNZTpfkEbuFnKcc10Bgmat2fdAULANzcVaGkUFzvXpZx6CJ9a3XwiT8bTS73vNy1Hy3zRjEvC','7bfa430aa9b40f8a5ae0f4c3e9f757a586ca2038a5cf78d39264ffd3dd419e59','BPnBoGc9TVoLppJcmYyALZaFt5MdwO0fk0ioCFl3cWjf6KdUMCOrEDHMsDWhyR6VM7eLrMyMIsb2-xkCLvt3cd0','xXFXjDBOECwpYFnml7KduQ','aes128gcm','2026-11-17 11:01:34',NULL,'2026-11-09 22:22:18','2026-11-17 11:01:34'),
(11,1,'https://fcm.googleapis.com/fcm/send/eF-GPnQNctk:APA91bFwkiNuEwMnZNGgXqOYs9PcuN7YYhSrKbLvSo2ibCZqN7wgdt-DSVtSpYjcqQagkSMjWRmWoK-y2r9qqTZ7KRqeXtH6MdmR-IYG3q1A8555NX1QtBCKSEg4mmldEpTNEAs4qT_h','76eebe8ca352b19432727c2d64a15649a04fbe674c3547afdcb6a603ddc90bca','BFasRIRtul-iCIcqgmIbZ_FFx4rGUArs08xDeHmaYKZpgno0_j1iCR8MfiPNK1wkFQDuZ5cmEbGRplce0jhasD8','dAklX1kVJE0K-4G5HIMn8g','aes128gcm','2026-11-24 15:32:41',NULL,'2026-11-23 21:42:24','2026-11-24 15:32:41');
/*!40000 ALTER TABLE `web_push_subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `withdrawals`
--

DROP TABLE IF EXISTS `withdrawals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `withdrawals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `amount` bigint(20) unsigned NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `note` text DEFAULT NULL,
  `bankAccountInfo` varchar(250) DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `withdrawals_user_id_foreign` (`user_id`),
  CONSTRAINT `withdrawals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `withdrawals`
--

LOCK TABLES `withdrawals` WRITE;
/*!40000 ALTER TABLE `withdrawals` DISABLE KEYS */;
/*!40000 ALTER TABLE `withdrawals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'moderna2_decoomefinal'
--

--
-- Dumping routines for database 'moderna2_decoomefinal'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-11-24 19:03:56
