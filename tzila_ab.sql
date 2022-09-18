-- MySQL dump 10.13  Distrib 8.0.30, for Linux (x86_64)
--
-- Host: localhost    Database: tzila_db
-- ------------------------------------------------------
-- Server version	8.0.30-0ubuntu0.20.04.2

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
-- Table structure for table `activities_bahareya`
--

DROP TABLE IF EXISTS `activities_bahareya`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activities_bahareya` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahariya_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahariya_body` text COLLATE utf8mb4_unicode_ci,
  `offroading_body` text COLLATE utf8mb4_unicode_ci,
  `offroading_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `djara_body` text COLLATE utf8mb4_unicode_ci,
  `djara_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instgram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahariya_extry` text COLLATE utf8mb4_unicode_ci,
  `offroading_extry` text COLLATE utf8mb4_unicode_ci,
  `djara_extry` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activities_bahareya`
--

LOCK TABLES `activities_bahareya` WRITE;
/*!40000 ALTER TABLE `activities_bahareya` DISABLE KEYS */;
INSERT INTO `activities_bahareya` VALUES (1,'activities-bahareya/April2022/Ft5XMTzxX58aQXmnnsRa.jpeg','activities-bahareya/April2022/I6pZrDGnK7jGAautgWG9.png','We are pleased to announce our collaboration with Saharina Adventure Club, the go-to travel agency for accommodating all your adventurous and educational desires. Whether you\'re one person, a group of friends and family, or a multinational corporation. Saharina will find the perfect itinerary tailed and customized specifically for your needs','We are pleased to announce our collaboration with Saharina Adventure Club, the go-to travel agency for accommodating all your adventurous and educational desires. Whether you\'re one person, a group of friends and family, or a multinational corporation. Saharina will find the perfect itinerary tailed and customized specifically for your needs','activities-bahareya/April2022/DcwMnzf45LKwUmBG52fT.jpeg','We are pleased to announce our collaboration with Saharina Adventure Club, the go-to travel agency for accommodating all your adventurous and educational desires. Whether you\'re one person, a group of friends and family, or a multinational corporation. Saharina will find the perfect itinerary tailed and customized specifically for your needs','activities-bahareya/April2022/GOTs1er64IEtkx0NLvcj.jpeg','2022-04-23 11:54:00','2022-09-11 07:37:57','We are pleased to announce our collaboration with Saharina Adventure Club, the go-to travel agency for accommodating all your adventurous and educational desires. Whether you\'re one person, a group of friends and family, or a multinational corporation. Saharina will find the perfect itinerary tailed and customized specifically for your needs','Odit quas sed amet','Odit quas sed amet','Voluptatem Eius rer','We are pleased to announce our collaboration \r\nwith Saharina Adventure Club, the go-to travel agency for a\r\nccommodating all your adventurous and educational desires\r\n. Whether you\'re one person, a group of friends and family, or a mu\r\nltinational corporation. Saharina will find the perfect itinerary\r\n tailed and customized specifically for your needs','We are pleased to announce our collaboration with Sahari\r\nna Adventure Club, the go-to travel agency for accommoda\r\nting all your adventurous and educational desires. Whether you\'re on\r\ne person, a group of friends and family, or a multinational corporation. Saharina will fin\r\nd the perfect itinerary tailed and customized specifically for your needs','We are pleased to announce our collaboration with Sahar\r\nina Adventure Club, the go-to travel agency for accommod\r\nating all your adventurous and educational desires. Whether y\r\nou\'re one person, a group of friends and family, or a multinational corporat\r\nion. Saharina will find the perfect itinerary tailed and customized specifically for your needs');
/*!40000 ALTER TABLE `activities_bahareya` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activities_camps`
--

DROP TABLE IF EXISTS `activities_camps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activities_camps` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activities_camps`
--

LOCK TABLES `activities_camps` WRITE;
/*!40000 ALTER TABLE `activities_camps` DISABLE KEYS */;
INSERT INTO `activities_camps` VALUES (1,'Corrupti quis labor','Corrupti quis laborCorrupti quis laborCorrupti quis laborCorrupti quis labor','activities-camps/September2022/crhVI0IKBZ75gjAAfpAD.jpeg','2022-09-15 08:45:00','2022-09-15 08:46:02'),(2,'Corrupti quis labor','Corrupti quis laborCorrupti quis laborCorrupti quis laborCorrupti quis laborCorrupti quis laborCorrupti quis laborCorrupti quis labor','activities-camps/September2022/S5jOkpN1gSDPce8OHKKE.jpeg','2022-09-15 08:46:12','2022-09-15 08:46:12');
/*!40000 ALTER TABLE `activities_camps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activities_lodges`
--

DROP TABLE IF EXISTS `activities_lodges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activities_lodges` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activities_lodges`
--

LOCK TABLES `activities_lodges` WRITE;
/*!40000 ALTER TABLE `activities_lodges` DISABLE KEYS */;
INSERT INTO `activities_lodges` VALUES (1,'Corrupti quis laborCorrupti quis laborCorrupti quis labor','Corrupti quis labor','activities-lodges/September2022/nMiVgHxxDR7veHPs46D5.jpg','2022-09-15 08:46:51','2022-09-15 08:46:51');
/*!40000 ALTER TABLE `activities_lodges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bahareya_rooms`
--

DROP TABLE IF EXISTS `bahareya_rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bahareya_rooms` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `week_day` int DEFAULT NULL,
  `week_end` int DEFAULT NULL,
  `sqm` int DEFAULT NULL,
  `adults` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bahareya_rooms`
--

LOCK TABLES `bahareya_rooms` WRITE;
/*!40000 ALTER TABLE `bahareya_rooms` DISABLE KEYS */;
INSERT INTO `bahareya_rooms` VALUES (1,'Ex culpa vel quo so','Quae dolor commodi e','bahareya-rooms/September2022/1ItPimVHGib3vtmIsg2H.jpg',20,10,61,65,'2022-09-11 08:29:42','2022-09-11 08:29:42');
/*!40000 ALTER TABLE `bahareya_rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bahariyas`
--

DROP TABLE IF EXISTS `bahariyas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bahariyas` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `saharina_activities_id` int DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bahariyas`
--

LOCK TABLES `bahariyas` WRITE;
/*!40000 ALTER TABLE `bahariyas` DISABLE KEYS */;
INSERT INTO `bahariyas` VALUES (3,'bahariyas/April2022/PtAIugVo8M1gUjieYI9l.jpeg','Quaerat anim eum qui','2022-04-23 11:14:04','2022-04-23 11:14:04',1,'Bahariya'),(4,'bahariyas/April2022/CMVpUX9t0YjGr3VVX7Sn.png','Ipsam eos quo natus','2022-04-23 11:14:40','2022-04-23 11:14:40',1,'Fayoum'),(5,'bahariyas/April2022/3YQCnrVhz5uTMgll0inJ.jpeg','Non commodo ipsum e','2022-04-23 11:43:00','2022-04-23 11:43:00',1,'Bahariya');
/*!40000 ALTER TABLE `bahariyas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `camp_rooms`
--

DROP TABLE IF EXISTS `camp_rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `camp_rooms` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `single` int DEFAULT NULL,
  `double` int DEFAULT NULL,
  `qriple` int DEFAULT NULL,
  `quadruple` int DEFAULT NULL,
  `price` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `camp_rooms`
--

LOCK TABLES `camp_rooms` WRITE;
/*!40000 ALTER TABLE `camp_rooms` DISABLE KEYS */;
INSERT INTO `camp_rooms` VALUES (1,'Nisi culpa nulla ac','Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam','camp-rooms/September2022/22bQbk9hrT2awNd9iqtx.jpeg',63,41,34,80,151,'2022-09-11 09:38:28','2022-09-11 09:38:28'),(2,'Fugiat voluptates no','Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam','camp-rooms/September2022/mwmkcQdWB1Vgk3gOcaR2.jpeg',NULL,NULL,NULL,NULL,890,'2022-09-11 09:38:42','2022-09-11 09:38:42'),(3,'Eos aliquip rem dolo','Ullamco soluta in ulDolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam Dolores earum totam','camp-rooms/September2022/gmU6S9wztP4D0JKQIWxu.jpg',NULL,NULL,NULL,NULL,NULL,'2022-09-11 09:38:55','2022-09-11 09:38:55');
/*!40000 ALTER TABLE `camp_rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned DEFAULT NULL,
  `order` int NOT NULL DEFAULT '1',
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_foreign` (`parent_id`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,NULL,1,'Category 1','category-1','2022-04-10 07:11:28','2022-04-10 07:11:28'),(2,NULL,1,'Category 2','category-2','2022-04-10 07:11:28','2022-04-10 07:11:28');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contacts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` text COLLATE utf8mb4_unicode_ci,
  `massage` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES (1,'Irma','Waters','rugytojog@mailinator.com','Impedit ad laborum','Tzila Lodge',NULL,NULL,'2022-04-30 10:38:35','2022-04-30 10:38:35'),(2,'Kathleen','Walton','zulut@mailinator.com','Suscipit cupidatat u','Tzila Camp',NULL,NULL,'2022-04-30 10:39:19','2022-04-30 10:39:19'),(3,'Kathleen','Walton','zulut@mailinator.com','Suscipit cupidatat u','Tzila Camp',NULL,NULL,'2022-04-30 10:39:28','2022-04-30 10:39:28'),(4,'Kathleen','Walton','zulut@mailinator.com','Suscipit cupidatat u','Tzila Camp',NULL,NULL,'2022-04-30 10:39:45','2022-04-30 10:39:45'),(5,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2022-09-07 07:42:26','2022-09-07 07:42:26'),(6,NULL,NULL,'mohej@mailinator.com','Quos quis vel in dol','Tzila Lodge',NULL,NULL,'2022-09-12 11:02:19','2022-09-12 11:02:19'),(7,NULL,NULL,'cizinep@mailinator.com','Architecto libero vo','Tzila Bahariya',NULL,NULL,'2022-09-12 11:02:42','2022-09-12 11:02:42');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `data_rows`
--

DROP TABLE IF EXISTS `data_rows`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `data_rows` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `data_type_id` int unsigned NOT NULL,
  `field` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `required` tinyint(1) NOT NULL DEFAULT '0',
  `browse` tinyint(1) NOT NULL DEFAULT '1',
  `read` tinyint(1) NOT NULL DEFAULT '1',
  `edit` tinyint(1) NOT NULL DEFAULT '1',
  `add` tinyint(1) NOT NULL DEFAULT '1',
  `delete` tinyint(1) NOT NULL DEFAULT '1',
  `details` text COLLATE utf8mb4_unicode_ci,
  `order` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `data_rows_data_type_id_foreign` (`data_type_id`),
  CONSTRAINT `data_rows_data_type_id_foreign` FOREIGN KEY (`data_type_id`) REFERENCES `data_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=291 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `data_rows`
--

LOCK TABLES `data_rows` WRITE;
/*!40000 ALTER TABLE `data_rows` DISABLE KEYS */;
INSERT INTO `data_rows` VALUES (1,1,'id','number','ID',1,0,0,0,0,0,NULL,1),(2,1,'name','text','Name',1,1,1,1,1,1,NULL,2),(3,1,'email','text','Email',1,1,1,1,1,1,NULL,3),(4,1,'password','password','Password',1,0,0,1,1,0,NULL,4),(5,1,'remember_token','text','Remember Token',0,0,0,0,0,0,NULL,5),(6,1,'created_at','timestamp','Created At',0,1,1,0,0,0,NULL,6),(7,1,'updated_at','timestamp','Updated At',0,0,0,0,0,0,NULL,7),(8,1,'avatar','image','Avatar',0,1,1,1,1,1,NULL,8),(9,1,'user_belongsto_role_relationship','relationship','Role',0,1,1,1,1,0,'{\"model\":\"TCG\\\\Voyager\\\\Models\\\\Role\",\"table\":\"roles\",\"type\":\"belongsTo\",\"column\":\"role_id\",\"key\":\"id\",\"label\":\"display_name\",\"pivot_table\":\"roles\",\"pivot\":0}',10),(10,1,'user_belongstomany_role_relationship','relationship','voyager::seeders.data_rows.roles',0,1,1,1,1,0,'{\"model\":\"TCG\\\\Voyager\\\\Models\\\\Role\",\"table\":\"roles\",\"type\":\"belongsToMany\",\"column\":\"id\",\"key\":\"id\",\"label\":\"display_name\",\"pivot_table\":\"user_roles\",\"pivot\":\"1\",\"taggable\":\"0\"}',11),(11,1,'settings','hidden','Settings',0,0,0,0,0,0,NULL,12),(12,2,'id','number','ID',1,0,0,0,0,0,NULL,1),(13,2,'name','text','Name',1,1,1,1,1,1,NULL,2),(14,2,'created_at','timestamp','Created At',0,0,0,0,0,0,NULL,3),(15,2,'updated_at','timestamp','Updated At',0,0,0,0,0,0,NULL,4),(16,3,'id','number','ID',1,0,0,0,0,0,NULL,1),(17,3,'name','text','Name',1,1,1,1,1,1,NULL,2),(18,3,'created_at','timestamp','Created At',0,0,0,0,0,0,NULL,3),(19,3,'updated_at','timestamp','Updated At',0,0,0,0,0,0,NULL,4),(20,3,'display_name','text','Display Name',1,1,1,1,1,1,NULL,5),(21,1,'role_id','text','Role',1,1,1,1,1,1,NULL,9),(29,5,'id','number','ID',1,0,0,0,0,0,NULL,1),(30,5,'author_id','text','Author',1,0,1,1,0,1,NULL,2),(31,5,'category_id','text','Category',1,0,1,1,1,0,NULL,3),(32,5,'title','text','Title',1,1,1,1,1,1,NULL,4),(33,5,'excerpt','text_area','Excerpt',1,0,1,1,1,1,NULL,5),(34,5,'body','rich_text_box','Body',1,0,1,1,1,1,NULL,6),(35,5,'image','image','Post Image',0,1,1,1,1,1,'{\"resize\":{\"width\":\"1000\",\"height\":\"null\"},\"quality\":\"70%\",\"upsize\":true,\"thumbnails\":[{\"name\":\"medium\",\"scale\":\"50%\"},{\"name\":\"small\",\"scale\":\"25%\"},{\"name\":\"cropped\",\"crop\":{\"width\":\"300\",\"height\":\"250\"}}]}',7),(36,5,'slug','text','Slug',1,0,1,1,1,1,'{\"slugify\":{\"origin\":\"title\",\"forceUpdate\":true},\"validation\":{\"rule\":\"unique:posts,slug\"}}',8),(37,5,'meta_description','text_area','Meta Description',1,0,1,1,1,1,NULL,9),(38,5,'meta_keywords','text_area','Meta Keywords',1,0,1,1,1,1,NULL,10),(39,5,'status','select_dropdown','Status',1,1,1,1,1,1,'{\"default\":\"DRAFT\",\"options\":{\"PUBLISHED\":\"published\",\"DRAFT\":\"draft\",\"PENDING\":\"pending\"}}',11),(40,5,'created_at','timestamp','Created At',0,1,1,0,0,0,NULL,12),(41,5,'updated_at','timestamp','Updated At',0,0,0,0,0,0,NULL,13),(42,5,'seo_title','text','SEO Title',0,1,1,1,1,1,NULL,14),(43,5,'featured','checkbox','Featured',1,1,1,1,1,1,NULL,15),(44,6,'id','number','ID',1,0,0,0,0,0,NULL,1),(45,6,'author_id','text','Author',1,0,0,0,0,0,NULL,2),(46,6,'title','text','Title',1,1,1,1,1,1,NULL,3),(47,6,'excerpt','text_area','Excerpt',1,0,1,1,1,1,NULL,4),(48,6,'body','rich_text_box','Body',1,0,1,1,1,1,NULL,5),(49,6,'slug','text','Slug',1,0,1,1,1,1,'{\"slugify\":{\"origin\":\"title\"},\"validation\":{\"rule\":\"unique:pages,slug\"}}',6),(50,6,'meta_description','text','Meta Description',1,0,1,1,1,1,NULL,7),(51,6,'meta_keywords','text','Meta Keywords',1,0,1,1,1,1,NULL,8),(52,6,'status','select_dropdown','Status',1,1,1,1,1,1,'{\"default\":\"INACTIVE\",\"options\":{\"INACTIVE\":\"INACTIVE\",\"ACTIVE\":\"ACTIVE\"}}',9),(53,6,'created_at','timestamp','Created At',1,1,1,0,0,0,NULL,10),(54,6,'updated_at','timestamp','Updated At',1,0,0,0,0,0,NULL,11),(55,6,'image','image','Page Image',0,1,1,1,1,1,NULL,12),(56,9,'id','text','Id',1,0,0,0,0,0,'{}',1),(57,9,'image','image','Image',1,1,1,1,1,1,'{}',2),(58,12,'id','text','Id',1,0,0,0,0,0,'{}',1),(59,12,'know_us','markdown_editor','Know Us',0,1,1,1,1,1,'{}',2),(60,12,'story','markdown_editor','Story',0,1,1,1,1,1,'{}',3),(61,12,'banner','image','Banner',0,1,1,1,1,1,'{}',4),(62,12,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',5),(63,12,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',6),(67,13,'id','text','Id',1,0,0,0,0,0,'{}',1),(68,13,'banner','image','Banner',0,1,1,1,1,1,'{}',2),(75,13,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',9),(76,13,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',10),(77,15,'id','text','Id',1,0,0,0,0,0,'{}',1),(78,15,'type','radio_btn','Type',0,1,1,1,1,1,'{\"checked\":true,\"options\":{\"Bahariya\'s\":\"Bahariya\'s\",\"Lodge\'s\":\"Lodge\'s\",\"Camp\'s\":\"Camp\'s\"}}',2),(79,15,'title','text','Title',0,1,1,1,1,1,'{}',3),(80,15,'body','text_area','Body',0,1,1,1,1,1,'{}',4),(81,15,'week_day','number','Week Day',0,1,1,1,1,1,'{}',5),(82,15,'week_end','number','Week End',0,1,1,1,1,1,'{}',6),(83,15,'image','image','Image',0,1,1,1,1,1,'{}',7),(84,15,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',9),(85,15,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',10),(86,16,'id','text','Id',1,0,0,0,0,0,'{}',1),(87,16,'banner','image','Banner',0,1,1,1,1,1,'{}',2),(88,16,'title','text_area','Title',0,1,1,1,1,1,'{}',3),(95,16,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',10),(96,16,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',11),(97,17,'id','text','Id',1,0,0,0,0,0,'{}',1),(98,17,'banner','image','Banner',0,1,1,1,1,1,'{}',2),(99,17,'room_title','markdown_editor','Room Title',0,1,1,1,1,1,'{}',3),(100,17,'room_image','image','Room Image',0,1,1,1,1,1,'{}',4),(101,17,'service_title','markdown_editor','Service Title',0,1,1,1,1,1,'{}',5),(102,17,'service_image','image','Service Image',0,1,1,1,1,1,'{}',6),(103,17,'activities_title','markdown_editor','Activities Title',0,1,1,1,1,1,'{}',7),(104,17,'activities_image','image','Activities Image',0,1,1,1,1,1,'{}',8),(105,17,'dining_title','markdown_editor','Dining Title',0,1,1,1,1,1,'{}',9),(113,17,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',17),(114,17,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',18),(115,18,'id','text','Id',1,0,0,0,0,0,'{}',1),(116,18,'banner','image','Banner',0,1,1,1,1,1,'{}',2),(117,18,'tents_body','markdown_editor','Tents Body',0,1,1,1,1,1,'{}',3),(118,18,'tents_image','image','Tents Image',0,1,1,1,1,1,'{}',4),(119,18,'service_body','markdown_editor','Service Body',0,1,1,1,1,1,'{}',5),(120,18,'service_image','image','Service Image',0,1,1,1,1,1,'{}',6),(121,18,'activities_body','markdown_editor','Activities Body',0,1,1,1,1,1,'{}',7),(122,18,'activities_image','image','Activities Image',0,1,1,1,1,1,'{}',8),(123,18,'dining_body','markdown_editor','Dining Body',0,1,1,1,1,1,'{}',9),(124,18,'dining_image','image','Dining Image',0,1,1,1,1,1,'{}',10),(131,18,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',17),(132,18,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',18),(133,20,'id','text','Id',1,0,0,0,0,0,'{}',1),(134,20,'banner','image','Banner',0,1,1,1,1,1,'{}',2),(135,20,'rooms_body','markdown_editor','Rooms Body',0,1,1,1,1,1,'{}',3),(136,20,'rooms_image','image','Rooms Image',0,1,1,1,1,1,'{}',4),(137,20,'service_body','markdown_editor','Service Body',0,1,1,1,1,1,'{}',5),(138,20,'service_image','image','Service Image',0,1,1,1,1,1,'{}',6),(139,20,'activities_body','markdown_editor','Activities Body',0,1,1,1,1,1,'{}',7),(140,20,'activities_image','image','Activities Image',0,1,1,1,1,1,'{}',8),(141,20,'dining_body','markdown_editor','Dining Body',0,1,1,1,1,1,'{}',9),(142,20,'dining_image','image','Dining Image',0,1,1,1,1,1,'{}',10),(149,20,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',17),(150,20,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',18),(151,21,'id','text','Id',1,0,0,0,0,0,'{}',1),(152,21,'banner','image','Banner',0,1,1,1,1,1,'{}',2),(153,21,'body','text_area','Body',0,1,1,1,1,1,'{}',3),(154,21,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',4),(155,21,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',5),(161,23,'id','text','Id',1,0,0,0,0,0,'{}',1),(162,23,'image','image','Image',0,1,1,1,1,1,'{}',2),(163,23,'title','text','Title',0,1,1,1,1,1,'{}',3),(164,23,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',4),(165,23,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',5),(167,21,'saharina_activity_hasmany_bahariya_relationship','relationship','bahariyas',0,1,1,1,1,1,'{\"model\":\"App\\\\Models\\\\Bahariya\",\"table\":\"bahariyas\",\"type\":\"hasMany\",\"column\":\"saharina_activities_id\",\"key\":\"id\",\"label\":\"title\",\"pivot_table\":\"bahariyas\",\"pivot\":\"0\",\"taggable\":\"0\"}',6),(168,23,'bahariya_belongsto_saharina_activity_relationship','relationship','saharina_activities',1,1,1,1,1,1,'{\"model\":\"App\\\\Models\\\\SaharinaActivity\",\"table\":\"saharina_activities\",\"type\":\"belongsTo\",\"column\":\"saharina_activities_id\",\"key\":\"id\",\"label\":\"id\",\"pivot_table\":\"bahariyas\",\"pivot\":\"0\",\"taggable\":\"0\"}',7),(169,23,'saharina_activities_id','radio_btn','Saharina Activities Id',0,1,1,1,1,1,'{}',6),(170,23,'type','radio_btn','Type',1,1,1,1,1,1,'{\"default\":\"radio1\",\"options\":{\"Bahariya\":\"Bahariya\",\"Fayoum\":\"Fayoum\"}}',7),(171,24,'id','text','Id',1,0,0,0,0,0,'{}',1),(172,24,'banner','image','Banner',0,1,1,1,1,1,'{}',2),(173,24,'bahariya_image','image','Bahariya Image',0,1,1,1,1,1,'{}',4),(174,24,'bahariya_body','markdown_editor','Bahariya Body',0,1,1,1,1,1,'{}',5),(175,24,'offroading_body','markdown_editor','Offroading Body',0,1,1,1,1,1,'{}',8),(176,24,'offroading_image','image','Offroading Image',0,1,1,1,1,1,'{}',7),(177,24,'djara_body','markdown_editor','Djara Body',0,1,1,1,1,1,'{}',11),(178,24,'djara_image','image','Djara Image',0,1,1,1,1,1,'{}',10),(179,24,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',16),(180,24,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',17),(181,25,'id','text','Id',1,0,0,0,0,0,'{}',1),(182,25,'title','text','Title',0,1,1,1,1,1,'{}',2),(183,25,'body','text','Body',0,1,1,1,1,1,'{}',3),(184,25,'images','image','Images',0,1,1,1,1,1,'{}',4),(185,25,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',5),(186,25,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',6),(187,26,'id','text','Id',1,0,0,0,0,0,'{}',1),(188,26,'title','text','Title',0,1,1,1,1,1,'{}',2),(189,26,'body','markdown_editor','Body',0,1,1,1,1,1,'{}',3),(190,26,'image','image','Image',0,1,1,1,1,1,'{}',4),(191,26,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',5),(192,26,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',6),(193,27,'id','text','Id',1,0,0,0,0,0,'{}',1),(194,27,'first_name','text','First Name',0,1,1,1,1,1,'{}',2),(195,27,'last_name','text','Last Name',0,1,1,1,1,1,'{}',3),(196,27,'email','text','Email',0,1,1,1,1,1,'{}',4),(197,27,'mobile','text','Mobile',0,1,1,1,1,1,'{}',5),(198,27,'type','text','Type',0,1,1,1,1,1,'{}',6),(199,27,'subject','text','Subject',0,1,1,1,1,1,'{}',7),(200,27,'massage','text','Massage',0,1,1,1,1,1,'{}',8),(201,27,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',9),(202,27,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',10),(203,29,'id','text','Id',1,0,0,0,0,0,'{}',1),(204,29,'lower_images','multiple_images','Lower Images',0,1,1,1,1,1,'{}',2),(205,29,'left_images','multiple_images','Left Images',0,1,1,1,1,1,'{}',3),(206,29,'right_images','multiple_images','Right Images',0,1,1,1,1,1,'{}',4),(207,29,'midd_image','image','Midd Image',0,1,1,1,1,1,'{}',5),(208,29,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',6),(209,29,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',7),(210,16,'slider_images','multiple_images','Slider Images',0,1,1,1,1,1,'{}',4),(211,30,'id','text','Id',1,0,0,0,0,0,'{}',1),(212,30,'title','text','Title',0,1,1,1,1,1,'{}',2),(214,30,'image','image','Image',0,1,1,1,1,1,'{}',5),(215,30,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',6),(216,30,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',7),(217,12,'top_images','multiple_images','Top Images',0,1,1,1,1,1,'{}',7),(218,12,'down_images','multiple_images','Down Images',0,1,1,1,1,1,'{}',8),(219,13,'community','text','Community',0,1,1,1,1,1,'{}',3),(220,13,'sustainability','text','Sustainability',0,1,1,1,1,1,'{}',4),(221,13,'awareness','text','Awareness',0,1,1,1,1,1,'{}',5),(222,13,'images','multiple_images','Images',0,1,1,1,1,1,'{}',8),(223,21,'facebook','text','Facebook',0,1,1,1,1,1,'{}',6),(224,21,'instagram','text','Instagram',0,1,1,1,1,1,'{}',7),(225,21,'youtube','text','Youtube',0,1,1,1,1,1,'{}',8),(226,21,'cover','image','Cover',0,1,1,1,1,1,'{}',9),(227,21,'bahareya','image','Bahareya',0,1,1,1,1,1,'{}',10),(228,21,'fayoum','image','Fayoum',0,1,1,1,1,1,'{}',11),(229,21,'destinations','image','Destinations',0,1,1,1,1,1,'{}',12),(230,17,'dining_image','text','Dining Image',0,1,1,1,1,1,'{}',10),(231,17,'body','text','Body',0,1,1,1,1,1,'{}',11),(232,17,'images','multiple_images','Images',0,1,1,1,1,1,'{}',12),(233,18,'body','markdown_editor','Body',0,1,1,1,1,1,'{}',11),(234,18,'images','multiple_images','Images',0,1,1,1,1,1,'{}',12),(235,20,'body','markdown_editor','Body',0,1,1,1,1,1,'{}',11),(236,20,'images','multiple_images','Images',0,1,1,1,1,1,'{}',12),(237,24,'body','text_area','Body',0,1,1,1,1,1,'{}',3),(238,24,'facebook','text','Facebook',0,1,1,1,1,1,'{}',13),(239,24,'instgram','text','Instgram',0,1,1,1,1,1,'{}',14),(240,24,'youtube','text','Youtube',0,1,1,1,1,1,'{}',15),(241,24,'bahariya_extry','text_area','Bahariya Extry',0,1,1,1,1,1,'{}',6),(242,24,'offroading_extry','text_area','Offroading Extry',0,1,1,1,1,1,'{}',9),(243,24,'djara_extry','text_area','Djara Extry',0,1,1,1,1,1,'{}',12),(244,31,'id','text','Id',1,0,0,0,0,0,'{}',1),(245,31,'title','text','Title',0,1,1,1,1,1,'{}',2),(246,31,'body','markdown_editor','Body',0,1,1,1,1,1,'{}',3),(247,31,'weeK_day','number','WeeK Day',0,1,1,1,1,1,'{}',4),(248,31,'week_end','number','Week End',0,1,1,1,1,1,'{}',5),(249,31,'sqm','number','Sqm',0,1,1,1,1,1,'{}',6),(250,31,'adults','number','Adults',0,1,1,1,1,1,'{}',7),(251,31,'image','image','Image',0,1,1,1,1,1,'{}',8),(252,31,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',9),(253,31,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',10),(254,32,'id','text','Id',1,0,0,0,0,0,'{}',1),(255,32,'title','text','Title',0,1,1,1,1,1,'{}',2),(256,32,'body','markdown_editor','Body',0,1,1,1,1,1,'{}',3),(257,32,'image','image','Image',0,1,1,1,1,1,'{}',4),(258,32,'week_day','number','WeeK Day',0,1,1,1,1,1,'{}',5),(259,32,'week_end','number','WeeK End',0,1,1,1,1,1,'{}',6),(260,32,'sqm','number','Sqm',0,1,1,1,1,1,'{}',7),(261,32,'adults','number','Adults',0,1,1,1,1,1,'{}',8),(262,32,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',9),(263,32,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',10),(264,33,'id','text','Id',1,0,0,0,0,0,'{}',1),(265,33,'title','text','Title',0,1,1,1,1,1,'{}',2),(266,33,'body','text_area','Body',0,1,1,1,1,1,'{}',3),(267,33,'image','image','Image',0,1,1,1,1,1,'{}',4),(268,33,'single','number','Single',0,1,1,1,1,1,'{}',5),(269,33,'double','number','Double',0,1,1,1,1,1,'{}',6),(270,33,'qriple','number','Qriple',0,1,1,1,1,1,'{}',7),(271,33,'quadruple','number','Quadruple',0,1,1,1,1,1,'{}',8),(272,33,'price','number','Price',0,1,1,1,1,1,'{}',9),(273,33,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',10),(274,33,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',11),(275,21,'worked','image','Worked',0,1,1,1,1,1,'{}',13),(276,15,'note','text_area','Note',0,1,1,1,1,1,'{}',8),(277,30,'from','date','From',0,1,1,1,1,1,'{}',3),(278,30,'to','date','To',0,1,1,1,1,1,'{}',4),(279,36,'id','text','Id',1,0,0,0,0,0,'{}',1),(280,36,'title','text','Title',0,1,1,1,1,1,'{}',2),(281,36,'body','markdown_editor','Body',0,1,1,1,1,1,'{}',3),(282,36,'image','image','Image',0,1,1,1,1,1,'{}',4),(283,36,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',5),(284,36,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',6),(285,37,'id','text','Id',1,0,0,0,0,0,'{}',1),(286,37,'title','text','Title',0,1,1,1,1,1,'{}',2),(287,37,'body','markdown_editor','Body',0,1,1,1,1,1,'{}',3),(288,37,'image','image','Image',0,1,1,1,1,1,'{}',4),(289,37,'created_at','timestamp','Created At',0,1,1,1,0,1,'{}',5),(290,37,'updated_at','timestamp','Updated At',0,0,0,0,0,0,'{}',6);
/*!40000 ALTER TABLE `data_rows` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `data_types`
--

DROP TABLE IF EXISTS `data_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `data_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name_singular` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name_plural` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `policy_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `controller` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `generate_permissions` tinyint(1) NOT NULL DEFAULT '0',
  `server_side` tinyint NOT NULL DEFAULT '0',
  `details` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `data_types_name_unique` (`name`),
  UNIQUE KEY `data_types_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `data_types`
--

LOCK TABLES `data_types` WRITE;
/*!40000 ALTER TABLE `data_types` DISABLE KEYS */;
INSERT INTO `data_types` VALUES (1,'users','users','User','Users','voyager-person','TCG\\Voyager\\Models\\User','TCG\\Voyager\\Policies\\UserPolicy','TCG\\Voyager\\Http\\Controllers\\VoyagerUserController','',1,0,NULL,'2022-04-10 07:10:10','2022-04-10 07:10:10'),(2,'menus','menus','Menu','Menus','voyager-list','TCG\\Voyager\\Models\\Menu',NULL,'','',1,0,NULL,'2022-04-10 07:10:10','2022-04-10 07:10:10'),(3,'roles','roles','Role','Roles','voyager-lock','TCG\\Voyager\\Models\\Role',NULL,'TCG\\Voyager\\Http\\Controllers\\VoyagerRoleController','',1,0,NULL,'2022-04-10 07:10:10','2022-04-10 07:10:10'),(5,'posts','posts','Post','Posts','voyager-news','TCG\\Voyager\\Models\\Post','TCG\\Voyager\\Policies\\PostPolicy','','',1,0,NULL,'2022-04-10 07:11:28','2022-04-10 07:11:28'),(6,'pages','pages','Page','Pages','voyager-file-text','TCG\\Voyager\\Models\\Page',NULL,'','',1,0,NULL,'2022-04-10 07:11:28','2022-04-10 07:11:28'),(9,'galleries','galleries','Gallery','Galleries',NULL,'App\\Models\\Gallery',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null}','2022-04-11 08:27:05','2022-04-11 08:27:05'),(12,'who_we_ares','who-we-ares','Who We Are','Who We Ares','voyager-double-right','App\\Models\\WhoWeAre',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-12 09:25:26','2022-09-07 09:52:13'),(13,'our_impacts','our-impacts','Our Impact','Our Impacts','voyager-paper-plane','App\\Models\\OurImpact',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-12 09:53:56','2022-09-07 10:15:45'),(15,'offers','offers','Offer','Offers','voyager-anchor','App\\Models\\Offer',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-12 11:16:08','2022-09-14 19:13:51'),(16,'events','events','Event','Events','voyager-boat','App\\Models\\Event',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-16 10:20:09','2022-09-07 09:22:52'),(17,'tzila_bahareya','tzila-bahareya','Tzila Bahareya','Tzila Bahareyas','voyager-bubble-hear','App\\Models\\TzilaBahareya',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-16 11:03:33','2022-09-08 07:15:22'),(18,'tzila_camp','tzila-camp','Tzila Camp','Tzila Camps','voyager-diamond','App\\Models\\TzilaCamp',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-19 07:51:57','2022-09-15 07:28:01'),(20,'tzila_lodge','tzila-lodge','Tzila Lodge','Tzila Lodges','voyager-paper-plane','App\\Models\\TzilaLodge',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-23 10:12:43','2022-09-15 07:27:27'),(21,'saharina_activities','saharina-activities','Saharina Activity','Saharina Activities','voyager-photo','App\\Models\\SaharinaActivity',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-23 10:37:20','2022-09-14 19:10:23'),(23,'bahariyas','bahariyas','Bahariya','Bahariyas','voyager-lightbulb','App\\Models\\Bahariya',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-23 10:52:28','2022-04-23 11:42:44'),(24,'activities_bahareya','activities-bahareya','Activities Bahareya','Activities Bahareyas','voyager-paw','App\\Models\\ActivitiesBahareya',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-23 11:51:55','2022-09-11 07:37:12'),(25,'home_banners','home-banners','Home Banner','Home Banners','voyager-anchor','App\\Models\\HomeBanner',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null}','2022-04-29 10:17:29','2022-04-29 10:17:29'),(26,'home','home','Home','Homes','voyager-categories','App\\Models\\Home',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-04-29 10:25:58','2022-04-29 10:27:07'),(27,'contacts','contacts','Contact','Contacts','voyager-paper-plane','App\\Models\\Contact',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null}','2022-04-30 09:41:45','2022-04-30 09:41:45'),(29,'home_images','home-images','Home Image','Home Images','voyager-leaf','App\\Models\\HomeImage',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null}','2022-04-30 10:45:26','2022-04-30 10:45:26'),(30,'upcoming_events','upcoming-events','Upcoming Event','Upcoming Events',NULL,'App\\Models\\UpcomingEvent',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-09-07 09:25:18','2022-09-14 19:38:44'),(31,'lodge_rooms','lodge-rooms','Lodge Room','Lodge Rooms','voyager-hotdog','App\\Models\\LodgeRoom',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-09-11 08:12:15','2022-09-15 07:26:32'),(32,'bahareya_rooms','bahareya-rooms','Bahareya Room','Bahareya Rooms','voyager-tv','App\\Models\\BahareyaRoom',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-09-11 08:29:28','2022-09-15 07:26:06'),(33,'camp_rooms','camp-rooms','Camp Room','Camp Rooms',NULL,'App\\Models\\CampRoom',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null,\"scope\":null}','2022-09-11 09:37:10','2022-09-11 09:38:16'),(35,'request_datas','request-datas','Request Data','Request Datas',NULL,'App\\Models\\RequestData',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null}','2022-09-12 10:02:40','2022-09-12 10:02:40'),(36,'activities_camps','activities-camps','Activities Camp','Activities Camps',NULL,'App\\Models\\ActivitiesCamp',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null}','2022-09-15 08:30:30','2022-09-15 08:30:30'),(37,'activities_lodges','activities-lodges','Activities Lodge','Activities Lodges',NULL,'App\\Models\\ActivitiesLodge',NULL,NULL,NULL,1,0,'{\"order_column\":null,\"order_display_column\":null,\"order_direction\":\"asc\",\"default_search_key\":null}','2022-09-15 08:44:44','2022-09-15 08:44:44');
/*!40000 ALTER TABLE `data_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` text COLLATE utf8mb4_unicode_ci,
  `slider_images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,'events/April2022/lfBQD66oc9wbsRuJJGC4.jpeg','xsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdf\r\nxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxs\r\ndfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfx\r\nsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdfxsdfsdf','[\"events\\/September2022\\/jtqbEj41DIfCfut6YqIY.jpeg\",\"events\\/September2022\\/OamYC7oti1QvE5k42v3k.jpg\"]','2022-04-16 10:27:00','2022-09-07 09:29:54');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `image` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(2,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(3,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(4,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(5,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(6,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(7,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(8,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(9,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(10,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(11,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(12,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11'),(13,'tzila-lodge/April2022/o9qvFyiIGVfz9W4PCDhm.jpeg','2022-04-11 08:28:11','2022-04-11 08:28:11');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home`
--

DROP TABLE IF EXISTS `home`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `home` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home`
--

LOCK TABLES `home` WRITE;
/*!40000 ALTER TABLE `home` DISABLE KEYS */;
INSERT INTO `home` VALUES (1,'sdfsfsfdsfsd','sdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsd','home/April2022/q5jN61zFRwZDSS2ZdS5N.png','2022-04-29 10:27:37','2022-04-29 10:27:37'),(2,'sdfsfsfdsfsd','sdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsdsdfsfsfdsfsd','home/April2022/q5jN61zFRwZDSS2ZdS5N.png','2022-04-29 10:27:37','2022-04-29 10:27:37'),(3,'Occaecat ab duis eve',NULL,NULL,'2022-09-14 18:39:12','2022-09-14 18:39:12'),(4,'Qui et mollitia eum','Qui et mollitia eum','home/September2022/iVDj89gFapKVQ7NeHhod.jpg','2022-09-14 18:39:30','2022-09-14 18:39:30');
/*!40000 ALTER TABLE `home` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home_banners`
--

DROP TABLE IF EXISTS `home_banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `home_banners` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home_banners`
--

LOCK TABLES `home_banners` WRITE;
/*!40000 ALTER TABLE `home_banners` DISABLE KEYS */;
INSERT INTO `home_banners` VALUES (1,'Accusantium aut face','Iste dolores qui sun','home-banners/April2022/txNJfOUM2UfdGpBLotQk.jpeg','2022-04-29 10:17:45','2022-04-29 10:17:45'),(2,'Accusantium sit volu','Fuga Dolorem cupidi','home-banners/April2022/kZ2x390In1f0lDF13FCY.jpeg','2022-04-29 10:17:52','2022-04-29 10:17:52');
/*!40000 ALTER TABLE `home_banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home_images`
--

DROP TABLE IF EXISTS `home_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `home_images` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lower_images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `left_images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `right_images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `midd_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home_images`
--

LOCK TABLES `home_images` WRITE;
/*!40000 ALTER TABLE `home_images` DISABLE KEYS */;
INSERT INTO `home_images` VALUES (1,'[\"home-images\\/April2022\\/yAoYfsHneRp5jjERJXud.jpeg\",\"home-images\\/April2022\\/jsgdFvwq17kf2VaABVjy.png\",\"home-images\\/April2022\\/DEszwy3rOcrqSmiwoWVl.jpeg\"]','[\"home-images\\/April2022\\/X1cGlb03xGOMRxWzT7uz.jpeg\",\"home-images\\/April2022\\/XCO1fMqvkDtQOgxpgnLz.png\",\"home-images\\/April2022\\/kfT909kLN44yvtgRCl1A.jpeg\"]','[\"home-images\\/April2022\\/mmbJxxwgMwx2Ngb1MxNq.jpeg\",\"home-images\\/April2022\\/F873wqiqYawfg5wurgG2.png\",\"home-images\\/April2022\\/euYeQYnItV4MdMKguggO.jpeg\"]','home-images/April2022/wm9M68gSzb5PpMM12UO3.png','2022-04-30 10:46:18','2022-04-30 10:46:18');
/*!40000 ALTER TABLE `home_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home_offers`
--

DROP TABLE IF EXISTS `home_offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `home_offers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home_offers`
--

LOCK TABLES `home_offers` WRITE;
/*!40000 ALTER TABLE `home_offers` DISABLE KEYS */;
/*!40000 ALTER TABLE `home_offers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lodge_rooms`
--

DROP TABLE IF EXISTS `lodge_rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lodge_rooms` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `weeK_day` float DEFAULT NULL,
  `week_end` float DEFAULT NULL,
  `sqm` int DEFAULT NULL,
  `adults` int DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lodge_rooms`
--

LOCK TABLES `lodge_rooms` WRITE;
/*!40000 ALTER TABLE `lodge_rooms` DISABLE KEYS */;
INSERT INTO `lodge_rooms` VALUES (1,'Animi excepturi qua','Our Standard rooms offer the rustic lifestyle of Fayoum in a convenient yet cozy environment for travelers.',25,77,23,60,'lodge-rooms/September2022/JSjSSJdsRUy6ua2oqhZQ.jpeg','2022-09-11 08:12:38','2022-09-11 08:12:38'),(2,'Error similique sed','Our Standard rooms offer the rustic lifestyle of Fayoum in a convenient yet cozy environment for travelers.',6,9,80,54,'lodge-rooms/September2022/h8GfIiBKxoBgJtH4jLwz.jpeg','2022-09-11 08:12:46','2022-09-11 08:12:46'),(3,'Sint iure expedita c','Our Standard rooms offer the rustic lifestyle of Fayoum in a convenient yet cozy environment for travelers.',5,71,12,2,'lodge-rooms/September2022/DixwedeaQ8mWVhC6XHqq.jpg','2022-09-11 08:12:54','2022-09-11 08:12:54');
/*!40000 ALTER TABLE `lodge_rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `menu_id` int unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '_self',
  `icon_class` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `order` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `route` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parameters` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `menu_items_menu_id_foreign` (`menu_id`),
  CONSTRAINT `menu_items_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_items`
--

LOCK TABLES `menu_items` WRITE;
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
INSERT INTO `menu_items` VALUES (1,1,'Dashboard','','_self','voyager-boat',NULL,NULL,1,'2022-04-10 07:10:10','2022-04-10 07:10:10','voyager.dashboard',NULL),(2,1,'Media','','_self','voyager-images',NULL,NULL,4,'2022-04-10 07:10:10','2022-04-13 06:15:55','voyager.media.index',NULL),(3,1,'Users','','_self','voyager-person',NULL,NULL,3,'2022-04-10 07:10:10','2022-04-10 07:10:10','voyager.users.index',NULL),(4,1,'Roles','','_self','voyager-lock',NULL,NULL,2,'2022-04-10 07:10:10','2022-04-10 07:10:10','voyager.roles.index',NULL),(5,1,'Tools','','_self','voyager-tools',NULL,NULL,11,'2022-04-10 07:10:10','2022-04-13 06:16:02',NULL,NULL),(6,1,'Menu Builder','','_self','voyager-list',NULL,5,1,'2022-04-10 07:10:10','2022-04-13 06:15:55','voyager.menus.index',NULL),(7,1,'Database','','_self','voyager-data',NULL,5,2,'2022-04-10 07:10:10','2022-04-13 06:15:55','voyager.database.index',NULL),(8,1,'Compass','','_self','voyager-compass',NULL,5,3,'2022-04-10 07:10:10','2022-04-13 06:15:55','voyager.compass.index',NULL),(9,1,'BREAD','','_self','voyager-bread',NULL,5,4,'2022-04-10 07:10:10','2022-04-13 06:15:56','voyager.bread.index',NULL),(10,1,'Settings','','_self','voyager-settings',NULL,NULL,12,'2022-04-10 07:10:10','2022-04-13 06:16:02','voyager.settings.index',NULL),(14,1,'Galleries','','_self',NULL,NULL,NULL,13,'2022-04-11 08:27:05','2022-04-13 06:16:02','voyager.galleries.index',NULL),(16,1,'Who We Ares','','_self','voyager-double-right',NULL,NULL,6,'2022-04-12 09:25:26','2022-04-13 06:15:55','voyager.who-we-ares.index',NULL),(17,1,'Our Impacts','','_self','voyager-paper-plane',NULL,NULL,7,'2022-04-12 09:53:56','2022-04-13 06:16:00','voyager.our-impacts.index',NULL),(18,1,'Offers','','_self','voyager-anchor',NULL,NULL,8,'2022-04-12 11:16:08','2022-04-13 06:16:02','voyager.offers.index',NULL),(19,1,'Events','','_self','voyager-boat',NULL,NULL,14,'2022-04-16 10:20:09','2022-04-16 10:20:09','voyager.events.index',NULL),(20,1,'Tzila Bahareyas','','_self','voyager-bubble-hear',NULL,NULL,15,'2022-04-16 11:03:33','2022-04-16 11:03:33','voyager.tzila-bahareya.index',NULL),(21,1,'Tzila Camps','','_self','voyager-diamond',NULL,NULL,16,'2022-04-19 07:51:57','2022-04-19 07:51:57','voyager.tzila-camp.index',NULL),(23,1,'Tzila Lodges','','_self','voyager-paper-plane',NULL,NULL,17,'2022-04-23 10:12:43','2022-04-23 10:12:43','voyager.tzila-lodge.index',NULL),(24,1,'Saharina Activities','','_self','voyager-photo',NULL,NULL,18,'2022-04-23 10:37:20','2022-04-23 10:37:20','voyager.saharina-activities.index',NULL),(25,1,'Bahariyas','','_self','voyager-lightbulb',NULL,NULL,19,'2022-04-23 10:52:28','2022-04-23 10:52:28','voyager.bahariyas.index',NULL),(26,1,'Activities Bahareyas','','_self','voyager-paw',NULL,NULL,20,'2022-04-23 11:51:55','2022-04-23 11:51:55','voyager.activities-bahareya.index',NULL),(27,1,'Home Banners','','_self','voyager-anchor',NULL,NULL,21,'2022-04-29 10:17:29','2022-04-29 10:17:29','voyager.home-banners.index',NULL),(28,1,'Homes','','_self','voyager-categories',NULL,NULL,22,'2022-04-29 10:25:58','2022-04-29 10:25:58','voyager.home.index',NULL),(29,1,'Contacts','','_self','voyager-paper-plane',NULL,NULL,23,'2022-04-30 09:41:45','2022-04-30 09:41:45','voyager.contacts.index',NULL),(30,1,'Home Images','','_self','voyager-leaf',NULL,NULL,24,'2022-04-30 10:45:26','2022-04-30 10:45:26','voyager.home-images.index',NULL),(31,1,'Upcoming Events','','_self',NULL,NULL,NULL,25,'2022-09-07 09:25:18','2022-09-07 09:25:18','voyager.upcoming-events.index',NULL),(32,1,'Lodge Rooms','','_self','voyager-hotdog',NULL,NULL,26,'2022-09-11 08:12:15','2022-09-11 08:12:15','voyager.lodge-rooms.index',NULL),(33,1,'Bahareya Rooms','','_self','voyager-tv',NULL,NULL,27,'2022-09-11 08:29:28','2022-09-11 08:29:28','voyager.bahareya-rooms.index',NULL),(34,1,'Camp Rooms','','_self',NULL,NULL,NULL,28,'2022-09-11 09:37:10','2022-09-11 09:37:10','voyager.camp-rooms.index',NULL),(35,1,'Request Datas','','_self',NULL,NULL,NULL,29,'2022-09-12 10:02:40','2022-09-12 10:02:40','voyager.request-datas.index',NULL),(36,1,'Activities Camps','','_self',NULL,NULL,NULL,30,'2022-09-15 08:30:30','2022-09-15 08:30:30','voyager.activities-camps.index',NULL),(37,1,'Activities Lodges','','_self',NULL,NULL,NULL,31,'2022-09-15 08:44:44','2022-09-15 08:44:44','voyager.activities-lodges.index',NULL);
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `menus_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (1,'admin','2022-04-10 07:10:10','2022-04-10 07:10:10');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2016_01_01_000000_add_voyager_user_fields',1),(4,'2016_01_01_000000_create_data_types_table',1),(5,'2016_05_19_173453_create_menu_table',1),(6,'2016_10_21_190000_create_roles_table',1),(7,'2016_10_21_190000_create_settings_table',1),(8,'2016_11_30_135954_create_permission_table',1),(9,'2016_11_30_141208_create_permission_role_table',1),(10,'2016_12_26_201236_data_types__add__server_side',1),(11,'2017_01_13_000000_add_route_to_menu_items_table',1),(12,'2017_01_14_005015_create_translations_table',1),(13,'2017_01_15_000000_make_table_name_nullable_in_permissions_table',1),(14,'2017_03_06_000000_add_controller_to_data_types_table',1),(15,'2017_04_21_000000_add_order_to_data_rows_table',1),(16,'2017_07_05_210000_add_policyname_to_data_types_table',1),(17,'2017_08_05_000000_add_group_to_settings_table',1),(18,'2017_11_26_013050_add_user_role_relationship',1),(19,'2017_11_26_015000_create_user_roles_table',1),(20,'2018_03_11_000000_add_user_settings',1),(21,'2018_03_14_000000_add_details_to_data_types_table',1),(22,'2018_03_16_000000_make_settings_value_nullable',1),(23,'2019_08_19_000000_create_failed_jobs_table',1),(24,'2019_12_14_000001_create_personal_access_tokens_table',1),(25,'2016_01_01_000000_create_pages_table',2),(26,'2016_01_01_000000_create_posts_table',2),(27,'2016_02_15_204651_create_categories_table',2),(28,'2017_04_11_000000_alter_post_nullable_fields_table',2),(29,'2022_05_16_071545_home_offers',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `offers`
--

DROP TABLE IF EXISTS `offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `week_day` double DEFAULT NULL,
  `week_end` double DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `note` longtext COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `offers`
--

LOCK TABLES `offers` WRITE;
/*!40000 ALTER TABLE `offers` DISABLE KEYS */;
INSERT INTO `offers` VALUES (1,'Bahariya\'s','1','Inventore quo tempor',15,14,'offers/April2022/ond24jq7ZUmEO5gpBjVp.jpeg','2022-04-12 11:26:29','2022-04-12 11:26:29',NULL),(2,'Lodge\'s','3','Velit necessitatibus',3,37,'offers/April2022/iQ7v3imRzyzIPwE5hxu2.png','2022-04-12 11:26:39','2022-04-12 11:26:39',NULL),(3,'Camp\'s','sdfsdfsdfds','Veniam consequatur',8,41,'offers/April2022/hBL5ExO9Z6RFWSO8aZyt.jpeg','2022-04-12 11:26:00','2022-09-14 18:43:26',NULL),(4,'Camp\'s','6','Veniam consequatur',NULL,NULL,'offers/April2022/hBL5ExO9Z6RFWSO8aZyt.jpeg','2022-04-12 11:26:00','2022-09-14 19:16:21','sdfsdfsdfsd'),(5,'Bahariya\'s','23','Inventore quo tempor',15,14,'offers/April2022/ond24jq7ZUmEO5gpBjVp.jpeg','2022-04-12 11:26:29','2022-04-12 11:26:29',NULL),(6,'Lodge\'s','4','Velit necessitatibus',3,37,'offers/April2022/iQ7v3imRzyzIPwE5hxu2.png','2022-04-12 11:26:39','2022-04-12 11:26:39',NULL);
/*!40000 ALTER TABLE `offers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `our_impacts`
--

DROP TABLE IF EXISTS `our_impacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `our_impacts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `community` longtext COLLATE utf8mb4_unicode_ci,
  `sustainability` longtext COLLATE utf8mb4_unicode_ci,
  `awareness` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `images` longtext COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `our_impacts`
--

LOCK TABLES `our_impacts` WRITE;
/*!40000 ALTER TABLE `our_impacts` DISABLE KEYS */;
INSERT INTO `our_impacts` VALUES (1,'our-impacts/April2022/ucCxVAkdmNUgDhgjGCy1.jpeg','With Tzila Hospitality, community is key. We take pride in actively including the local community in all our endeavors. Prioritizing the local community is an essential pillar to giving you the most authentic experience while simultaneously giving back to the community that so generously hosts us.','With Tzila Hospitality, community is key. We take pride in actively including the local community in all our endeavors. Prioritizing the local community is an essential pillar to giving you the most authentic experience while simultaneously giving back to the community that so generously hosts us.','With Tzila Hospitality, community is key. We take pride in actively including the local community in all our endeavors. Prioritizing the local community is an essential pillar to giving you the most authentic experience while simultaneously giving back to the community that so generously hosts us.','2022-04-12 09:54:00','2022-09-14 19:03:52','[\"our-impacts\\/September2022\\/ThVTnBdG9W6XDIgzOU0H.png\",\"our-impacts\\/September2022\\/MwKU6Pdj49G5kkleOmM3.jpeg\",\"our-impacts\\/September2022\\/Jq5mW8HofkEhJWiS9S54.jpg\",\"our-impacts\\/September2022\\/xjObZCniRbps0rLi8bF3.jpeg\",\"our-impacts\\/September2022\\/QNfDfsMhYqNietcEIJNK.jpg\",\"our-impacts\\/September2022\\/XSeGB8xB0B5QbmH2VjKI.jpeg\",\"our-impacts\\/September2022\\/gvyPsDcGkOe6Qki8TR3E.png\",\"our-impacts\\/September2022\\/Fsgs3hEswXN9Wb9vqGJ9.png\",\"our-impacts\\/September2022\\/vpsudKxQYYRaaX8GBe2c.png\"]');
/*!40000 ALTER TABLE `our_impacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `author_id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `body` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text COLLATE utf8mb4_unicode_ci,
  `status` enum('ACTIVE','INACTIVE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INACTIVE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,0,'Hello World','Hang the jib grog grog blossom grapple dance the hempen jig gangway pressgang bilge rat to go on account lugger. Nelsons folly gabion line draught scallywag fire ship gaff fluke fathom case shot. Sea Legs bilge rat sloop matey gabion long clothes run a shot across the bow Gold Road cog league.','<p>Hello World. Scallywag grog swab Cat o\'nine tails scuttle rigging hardtack cable nipper Yellow Jack. Handsomely spirits knave lad killick landlubber or just lubber deadlights chantey pinnace crack Jennys tea cup. Provost long clothes black spot Yellow Jack bilged on her anchor league lateen sail case shot lee tackle.</p>\n<p>Ballast spirits fluke topmast me quarterdeck schooner landlubber or just lubber gabion belaying pin. Pinnace stern galleon starboard warp carouser to go on account dance the hempen jig jolly boat measured fer yer chains. Man-of-war fire in the hole nipperkin handsomely doubloon barkadeer Brethren of the Coast gibbet driver squiffy.</p>','pages/page1.jpg','hello-world','Yar Meta Description','Keyword1, Keyword2','ACTIVE','2022-04-10 07:11:28','2022-04-10 07:11:28');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_role`
--

DROP TABLE IF EXISTS `permission_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_role` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `permission_role_permission_id_index` (`permission_id`),
  KEY `permission_role_role_id_index` (`role_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_role`
--

LOCK TABLES `permission_role` WRITE;
/*!40000 ALTER TABLE `permission_role` DISABLE KEYS */;
INSERT INTO `permission_role` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(21,1),(22,1),(23,1),(24,1),(25,1),(31,1),(32,1),(33,1),(34,1),(35,1),(36,1),(37,1),(38,1),(39,1),(40,1),(41,1),(42,1),(43,1),(44,1),(45,1),(51,1),(52,1),(53,1),(54,1),(55,1),(56,1),(57,1),(58,1),(59,1),(60,1),(61,1),(62,1),(63,1),(64,1),(65,1),(66,1),(67,1),(68,1),(69,1),(70,1),(71,1),(72,1),(73,1),(74,1),(75,1),(76,1),(77,1),(78,1),(79,1),(80,1),(86,1),(87,1),(88,1),(89,1),(90,1),(91,1),(92,1),(93,1),(94,1),(95,1),(96,1),(97,1),(98,1),(99,1),(100,1),(101,1),(102,1),(103,1),(104,1),(105,1),(106,1),(107,1),(108,1),(109,1),(110,1),(111,1),(112,1),(113,1),(114,1),(115,1),(116,1),(117,1),(118,1),(119,1),(120,1),(121,1),(122,1),(123,1),(124,1),(125,1),(126,1),(127,1),(128,1),(129,1),(130,1),(131,1),(132,1),(133,1),(134,1),(135,1),(136,1),(137,1),(138,1),(139,1),(140,1),(141,1),(142,1),(143,1),(144,1),(145,1),(146,1),(147,1),(148,1),(149,1),(150,1),(151,1),(152,1),(153,1),(154,1),(155,1),(156,1),(157,1),(158,1),(159,1),(160,1);
/*!40000 ALTER TABLE `permission_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `permissions_key_index` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=161 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'browse_admin',NULL,'2022-04-10 07:10:10','2022-04-10 07:10:10'),(2,'browse_bread',NULL,'2022-04-10 07:10:10','2022-04-10 07:10:10'),(3,'browse_database',NULL,'2022-04-10 07:10:10','2022-04-10 07:10:10'),(4,'browse_media',NULL,'2022-04-10 07:10:10','2022-04-10 07:10:10'),(5,'browse_compass',NULL,'2022-04-10 07:10:10','2022-04-10 07:10:10'),(6,'browse_menus','menus','2022-04-10 07:10:10','2022-04-10 07:10:10'),(7,'read_menus','menus','2022-04-10 07:10:10','2022-04-10 07:10:10'),(8,'edit_menus','menus','2022-04-10 07:10:10','2022-04-10 07:10:10'),(9,'add_menus','menus','2022-04-10 07:10:10','2022-04-10 07:10:10'),(10,'delete_menus','menus','2022-04-10 07:10:10','2022-04-10 07:10:10'),(11,'browse_roles','roles','2022-04-10 07:10:10','2022-04-10 07:10:10'),(12,'read_roles','roles','2022-04-10 07:10:10','2022-04-10 07:10:10'),(13,'edit_roles','roles','2022-04-10 07:10:10','2022-04-10 07:10:10'),(14,'add_roles','roles','2022-04-10 07:10:10','2022-04-10 07:10:10'),(15,'delete_roles','roles','2022-04-10 07:10:10','2022-04-10 07:10:10'),(16,'browse_users','users','2022-04-10 07:10:10','2022-04-10 07:10:10'),(17,'read_users','users','2022-04-10 07:10:10','2022-04-10 07:10:10'),(18,'edit_users','users','2022-04-10 07:10:10','2022-04-10 07:10:10'),(19,'add_users','users','2022-04-10 07:10:10','2022-04-10 07:10:10'),(20,'delete_users','users','2022-04-10 07:10:10','2022-04-10 07:10:10'),(21,'browse_settings','settings','2022-04-10 07:10:10','2022-04-10 07:10:10'),(22,'read_settings','settings','2022-04-10 07:10:10','2022-04-10 07:10:10'),(23,'edit_settings','settings','2022-04-10 07:10:10','2022-04-10 07:10:10'),(24,'add_settings','settings','2022-04-10 07:10:11','2022-04-10 07:10:11'),(25,'delete_settings','settings','2022-04-10 07:10:11','2022-04-10 07:10:11'),(31,'browse_posts','posts','2022-04-10 07:11:28','2022-04-10 07:11:28'),(32,'read_posts','posts','2022-04-10 07:11:28','2022-04-10 07:11:28'),(33,'edit_posts','posts','2022-04-10 07:11:28','2022-04-10 07:11:28'),(34,'add_posts','posts','2022-04-10 07:11:28','2022-04-10 07:11:28'),(35,'delete_posts','posts','2022-04-10 07:11:28','2022-04-10 07:11:28'),(36,'browse_pages','pages','2022-04-10 07:11:28','2022-04-10 07:11:28'),(37,'read_pages','pages','2022-04-10 07:11:28','2022-04-10 07:11:28'),(38,'edit_pages','pages','2022-04-10 07:11:28','2022-04-10 07:11:28'),(39,'add_pages','pages','2022-04-10 07:11:28','2022-04-10 07:11:28'),(40,'delete_pages','pages','2022-04-10 07:11:28','2022-04-10 07:11:28'),(41,'browse_galleries','galleries','2022-04-11 08:27:05','2022-04-11 08:27:05'),(42,'read_galleries','galleries','2022-04-11 08:27:05','2022-04-11 08:27:05'),(43,'edit_galleries','galleries','2022-04-11 08:27:05','2022-04-11 08:27:05'),(44,'add_galleries','galleries','2022-04-11 08:27:05','2022-04-11 08:27:05'),(45,'delete_galleries','galleries','2022-04-11 08:27:05','2022-04-11 08:27:05'),(51,'browse_who_we_ares','who_we_ares','2022-04-12 09:25:26','2022-04-12 09:25:26'),(52,'read_who_we_ares','who_we_ares','2022-04-12 09:25:26','2022-04-12 09:25:26'),(53,'edit_who_we_ares','who_we_ares','2022-04-12 09:25:26','2022-04-12 09:25:26'),(54,'add_who_we_ares','who_we_ares','2022-04-12 09:25:26','2022-04-12 09:25:26'),(55,'delete_who_we_ares','who_we_ares','2022-04-12 09:25:26','2022-04-12 09:25:26'),(56,'browse_our_impacts','our_impacts','2022-04-12 09:53:56','2022-04-12 09:53:56'),(57,'read_our_impacts','our_impacts','2022-04-12 09:53:56','2022-04-12 09:53:56'),(58,'edit_our_impacts','our_impacts','2022-04-12 09:53:56','2022-04-12 09:53:56'),(59,'add_our_impacts','our_impacts','2022-04-12 09:53:56','2022-04-12 09:53:56'),(60,'delete_our_impacts','our_impacts','2022-04-12 09:53:56','2022-04-12 09:53:56'),(61,'browse_offers','offers','2022-04-12 11:16:08','2022-04-12 11:16:08'),(62,'read_offers','offers','2022-04-12 11:16:08','2022-04-12 11:16:08'),(63,'edit_offers','offers','2022-04-12 11:16:08','2022-04-12 11:16:08'),(64,'add_offers','offers','2022-04-12 11:16:08','2022-04-12 11:16:08'),(65,'delete_offers','offers','2022-04-12 11:16:08','2022-04-12 11:16:08'),(66,'browse_events','events','2022-04-16 10:20:09','2022-04-16 10:20:09'),(67,'read_events','events','2022-04-16 10:20:09','2022-04-16 10:20:09'),(68,'edit_events','events','2022-04-16 10:20:09','2022-04-16 10:20:09'),(69,'add_events','events','2022-04-16 10:20:09','2022-04-16 10:20:09'),(70,'delete_events','events','2022-04-16 10:20:09','2022-04-16 10:20:09'),(71,'browse_tzila_bahareya','tzila_bahareya','2022-04-16 11:03:33','2022-04-16 11:03:33'),(72,'read_tzila_bahareya','tzila_bahareya','2022-04-16 11:03:33','2022-04-16 11:03:33'),(73,'edit_tzila_bahareya','tzila_bahareya','2022-04-16 11:03:33','2022-04-16 11:03:33'),(74,'add_tzila_bahareya','tzila_bahareya','2022-04-16 11:03:33','2022-04-16 11:03:33'),(75,'delete_tzila_bahareya','tzila_bahareya','2022-04-16 11:03:33','2022-04-16 11:03:33'),(76,'browse_tzila_camp','tzila_camp','2022-04-19 07:51:57','2022-04-19 07:51:57'),(77,'read_tzila_camp','tzila_camp','2022-04-19 07:51:57','2022-04-19 07:51:57'),(78,'edit_tzila_camp','tzila_camp','2022-04-19 07:51:57','2022-04-19 07:51:57'),(79,'add_tzila_camp','tzila_camp','2022-04-19 07:51:57','2022-04-19 07:51:57'),(80,'delete_tzila_camp','tzila_camp','2022-04-19 07:51:57','2022-04-19 07:51:57'),(86,'browse_tzila_lodge','tzila_lodge','2022-04-23 10:12:43','2022-04-23 10:12:43'),(87,'read_tzila_lodge','tzila_lodge','2022-04-23 10:12:43','2022-04-23 10:12:43'),(88,'edit_tzila_lodge','tzila_lodge','2022-04-23 10:12:43','2022-04-23 10:12:43'),(89,'add_tzila_lodge','tzila_lodge','2022-04-23 10:12:43','2022-04-23 10:12:43'),(90,'delete_tzila_lodge','tzila_lodge','2022-04-23 10:12:43','2022-04-23 10:12:43'),(91,'browse_saharina_activities','saharina_activities','2022-04-23 10:37:20','2022-04-23 10:37:20'),(92,'read_saharina_activities','saharina_activities','2022-04-23 10:37:20','2022-04-23 10:37:20'),(93,'edit_saharina_activities','saharina_activities','2022-04-23 10:37:20','2022-04-23 10:37:20'),(94,'add_saharina_activities','saharina_activities','2022-04-23 10:37:20','2022-04-23 10:37:20'),(95,'delete_saharina_activities','saharina_activities','2022-04-23 10:37:20','2022-04-23 10:37:20'),(96,'browse_bahariyas','bahariyas','2022-04-23 10:52:28','2022-04-23 10:52:28'),(97,'read_bahariyas','bahariyas','2022-04-23 10:52:28','2022-04-23 10:52:28'),(98,'edit_bahariyas','bahariyas','2022-04-23 10:52:28','2022-04-23 10:52:28'),(99,'add_bahariyas','bahariyas','2022-04-23 10:52:28','2022-04-23 10:52:28'),(100,'delete_bahariyas','bahariyas','2022-04-23 10:52:28','2022-04-23 10:52:28'),(101,'browse_activities_bahareya','activities_bahareya','2022-04-23 11:51:55','2022-04-23 11:51:55'),(102,'read_activities_bahareya','activities_bahareya','2022-04-23 11:51:55','2022-04-23 11:51:55'),(103,'edit_activities_bahareya','activities_bahareya','2022-04-23 11:51:55','2022-04-23 11:51:55'),(104,'add_activities_bahareya','activities_bahareya','2022-04-23 11:51:55','2022-04-23 11:51:55'),(105,'delete_activities_bahareya','activities_bahareya','2022-04-23 11:51:55','2022-04-23 11:51:55'),(106,'browse_home_banners','home_banners','2022-04-29 10:17:29','2022-04-29 10:17:29'),(107,'read_home_banners','home_banners','2022-04-29 10:17:29','2022-04-29 10:17:29'),(108,'edit_home_banners','home_banners','2022-04-29 10:17:29','2022-04-29 10:17:29'),(109,'add_home_banners','home_banners','2022-04-29 10:17:29','2022-04-29 10:17:29'),(110,'delete_home_banners','home_banners','2022-04-29 10:17:29','2022-04-29 10:17:29'),(111,'browse_home','home','2022-04-29 10:25:58','2022-04-29 10:25:58'),(112,'read_home','home','2022-04-29 10:25:58','2022-04-29 10:25:58'),(113,'edit_home','home','2022-04-29 10:25:58','2022-04-29 10:25:58'),(114,'add_home','home','2022-04-29 10:25:58','2022-04-29 10:25:58'),(115,'delete_home','home','2022-04-29 10:25:58','2022-04-29 10:25:58'),(116,'browse_contacts','contacts','2022-04-30 09:41:45','2022-04-30 09:41:45'),(117,'read_contacts','contacts','2022-04-30 09:41:45','2022-04-30 09:41:45'),(118,'edit_contacts','contacts','2022-04-30 09:41:45','2022-04-30 09:41:45'),(119,'add_contacts','contacts','2022-04-30 09:41:45','2022-04-30 09:41:45'),(120,'delete_contacts','contacts','2022-04-30 09:41:45','2022-04-30 09:41:45'),(121,'browse_home_images','home_images','2022-04-30 10:45:26','2022-04-30 10:45:26'),(122,'read_home_images','home_images','2022-04-30 10:45:26','2022-04-30 10:45:26'),(123,'edit_home_images','home_images','2022-04-30 10:45:26','2022-04-30 10:45:26'),(124,'add_home_images','home_images','2022-04-30 10:45:26','2022-04-30 10:45:26'),(125,'delete_home_images','home_images','2022-04-30 10:45:26','2022-04-30 10:45:26'),(126,'browse_upcoming_events','upcoming_events','2022-09-07 09:25:18','2022-09-07 09:25:18'),(127,'read_upcoming_events','upcoming_events','2022-09-07 09:25:18','2022-09-07 09:25:18'),(128,'edit_upcoming_events','upcoming_events','2022-09-07 09:25:18','2022-09-07 09:25:18'),(129,'add_upcoming_events','upcoming_events','2022-09-07 09:25:18','2022-09-07 09:25:18'),(130,'delete_upcoming_events','upcoming_events','2022-09-07 09:25:18','2022-09-07 09:25:18'),(131,'browse_lodge_rooms','lodge_rooms','2022-09-11 08:12:15','2022-09-11 08:12:15'),(132,'read_lodge_rooms','lodge_rooms','2022-09-11 08:12:15','2022-09-11 08:12:15'),(133,'edit_lodge_rooms','lodge_rooms','2022-09-11 08:12:15','2022-09-11 08:12:15'),(134,'add_lodge_rooms','lodge_rooms','2022-09-11 08:12:15','2022-09-11 08:12:15'),(135,'delete_lodge_rooms','lodge_rooms','2022-09-11 08:12:15','2022-09-11 08:12:15'),(136,'browse_bahareya_rooms','bahareya_rooms','2022-09-11 08:29:28','2022-09-11 08:29:28'),(137,'read_bahareya_rooms','bahareya_rooms','2022-09-11 08:29:28','2022-09-11 08:29:28'),(138,'edit_bahareya_rooms','bahareya_rooms','2022-09-11 08:29:28','2022-09-11 08:29:28'),(139,'add_bahareya_rooms','bahareya_rooms','2022-09-11 08:29:28','2022-09-11 08:29:28'),(140,'delete_bahareya_rooms','bahareya_rooms','2022-09-11 08:29:28','2022-09-11 08:29:28'),(141,'browse_camp_rooms','camp_rooms','2022-09-11 09:37:10','2022-09-11 09:37:10'),(142,'read_camp_rooms','camp_rooms','2022-09-11 09:37:10','2022-09-11 09:37:10'),(143,'edit_camp_rooms','camp_rooms','2022-09-11 09:37:10','2022-09-11 09:37:10'),(144,'add_camp_rooms','camp_rooms','2022-09-11 09:37:10','2022-09-11 09:37:10'),(145,'delete_camp_rooms','camp_rooms','2022-09-11 09:37:10','2022-09-11 09:37:10'),(146,'browse_request_datas','request_datas','2022-09-12 10:02:40','2022-09-12 10:02:40'),(147,'read_request_datas','request_datas','2022-09-12 10:02:40','2022-09-12 10:02:40'),(148,'edit_request_datas','request_datas','2022-09-12 10:02:40','2022-09-12 10:02:40'),(149,'add_request_datas','request_datas','2022-09-12 10:02:40','2022-09-12 10:02:40'),(150,'delete_request_datas','request_datas','2022-09-12 10:02:40','2022-09-12 10:02:40'),(151,'browse_activities_camps','activities_camps','2022-09-15 08:30:30','2022-09-15 08:30:30'),(152,'read_activities_camps','activities_camps','2022-09-15 08:30:30','2022-09-15 08:30:30'),(153,'edit_activities_camps','activities_camps','2022-09-15 08:30:30','2022-09-15 08:30:30'),(154,'add_activities_camps','activities_camps','2022-09-15 08:30:30','2022-09-15 08:30:30'),(155,'delete_activities_camps','activities_camps','2022-09-15 08:30:30','2022-09-15 08:30:30'),(156,'browse_activities_lodges','activities_lodges','2022-09-15 08:44:44','2022-09-15 08:44:44'),(157,'read_activities_lodges','activities_lodges','2022-09-15 08:44:44','2022-09-15 08:44:44'),(158,'edit_activities_lodges','activities_lodges','2022-09-15 08:44:44','2022-09-15 08:44:44'),(159,'add_activities_lodges','activities_lodges','2022-09-15 08:44:44','2022-09-15 08:44:44'),(160,'delete_activities_lodges','activities_lodges','2022-09-15 08:44:44','2022-09-15 08:44:44');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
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
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `author_id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('PUBLISHED','DRAFT','PENDING') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DRAFT',
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (1,0,NULL,'Lorem Ipsum Post',NULL,'This is the excerpt for the Lorem Ipsum Post','<p>This is the body of the lorem ipsum post</p>','posts/post1.jpg','lorem-ipsum-post','This is the meta description','keyword1, keyword2, keyword3','PUBLISHED',0,'2022-04-10 07:11:28','2022-04-10 07:11:28'),(2,0,NULL,'My Sample Post',NULL,'This is the excerpt for the sample Post','<p>This is the body for the sample post, which includes the body.</p>\n                <h2>We can use all kinds of format!</h2>\n                <p>And include a bunch of other stuff.</p>','posts/post2.jpg','my-sample-post','Meta Description for sample post','keyword1, keyword2, keyword3','PUBLISHED',0,'2022-04-10 07:11:28','2022-04-10 07:11:28'),(3,0,NULL,'Latest Post',NULL,'This is the excerpt for the latest post','<p>This is the body for the latest post</p>','posts/post3.jpg','latest-post','This is the meta description','keyword1, keyword2, keyword3','PUBLISHED',0,'2022-04-10 07:11:28','2022-04-10 07:11:28'),(4,0,NULL,'Yarr Post',NULL,'Reef sails nipperkin bring a spring upon her cable coffer jury mast spike marooned Pieces of Eight poop deck pillage. Clipper driver coxswain galleon hempen halter come about pressgang gangplank boatswain swing the lead. Nipperkin yard skysail swab lanyard Blimey bilge water ho quarter Buccaneer.','<p>Swab deadlights Buccaneer fire ship square-rigged dance the hempen jig weigh anchor cackle fruit grog furl. Crack Jennys tea cup chase guns pressgang hearties spirits hogshead Gold Road six pounders fathom measured fer yer chains. Main sheet provost come about trysail barkadeer crimp scuttle mizzenmast brig plunder.</p>\n<p>Mizzen league keelhaul galleon tender cog chase Barbary Coast doubloon crack Jennys tea cup. Blow the man down lugsail fire ship pinnace cackle fruit line warp Admiral of the Black strike colors doubloon. Tackle Jack Ketch come about crimp rum draft scuppers run a shot across the bow haul wind maroon.</p>\n<p>Interloper heave down list driver pressgang holystone scuppers tackle scallywag bilged on her anchor. Jack Tar interloper draught grapple mizzenmast hulk knave cable transom hogshead. Gaff pillage to go on account grog aft chase guns piracy yardarm knave clap of thunder.</p>','posts/post4.jpg','yarr-post','this be a meta descript','keyword1, keyword2, keyword3','PUBLISHED',0,'2022-04-10 07:11:28','2022-04-10 07:11:28');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `request_datas`
--

DROP TABLE IF EXISTS `request_datas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `request_datas` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `destination` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` text COLLATE utf8mb4_unicode_ci,
  `inquiry` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `request_datas`
--

LOCK TABLES `request_datas` WRITE;
/*!40000 ALTER TABLE `request_datas` DISABLE KEYS */;
/*!40000 ALTER TABLE `request_datas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin','Administrator','2022-04-10 07:10:10','2022-04-10 07:10:10'),(2,'user','Normal User','2022-04-10 07:10:10','2022-04-10 07:10:10');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `saharina_activities`
--

DROP TABLE IF EXISTS `saharina_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `saharina_activities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahareya` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fayoum` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `destinations` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `worked` longtext COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `saharina_activities`
--

LOCK TABLES `saharina_activities` WRITE;
/*!40000 ALTER TABLE `saharina_activities` DISABLE KEYS */;
INSERT INTO `saharina_activities` VALUES (1,'saharina-activities/April2022/bx3Wr8Jz48tZMxm4iaic.jpeg','We are pleased to announce our collaboration with Saharina Adventure Club, the go-to travel agency for accommodating all your adventurous and educational desires. Whether you’re one person, a group of friends and family, or a multinational corporation, Saharina will find the perfect itinerary tailored and customized specifically for your needs.','2022-04-23 10:57:00','2022-09-08 06:58:19','Odit quas sed amet','Nihil consequatur q','Voluptatem Eius rer','saharina-activities/September2022/DSsHDDGUI9ZajO56mvvt.jpeg','saharina-activities/September2022/JVkmz2dhgdK3ayAaxBp5.jpeg','saharina-activities/September2022/e2y5l7qZfZijJ9mxBNJ4.jpeg','saharina-activities/September2022/R1zL58tm0vKjarsm8SAJ.jpeg',NULL);
/*!40000 ALTER TABLE `saharina_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `details` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int NOT NULL DEFAULT '1',
  `group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site.title','Site Title','Site Title','','text',1,'Site'),(2,'site.description','Site Description','Site Description','','text',2,'Site'),(3,'site.logo','Site Logo','','','image',3,'Site'),(4,'site.google_analytics_tracking_id','Google Analytics Tracking ID','','','text',4,'Site'),(5,'admin.bg_image','Admin Background Image','','','image',5,'Admin'),(6,'admin.title','Admin Title','Voyager','','text',1,'Admin'),(7,'admin.description','Admin Description','Welcome to Voyager. The Missing Admin for Laravel','','text',2,'Admin'),(8,'admin.loader','Admin Loader','','','image',3,'Admin'),(9,'admin.icon_image','Admin Icon Image','','','image',4,'Admin'),(10,'admin.google_analytics_client_id','Google Analytics Client ID (used for admin dashboard)','','','text',1,'Admin');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `translations`
--

DROP TABLE IF EXISTS `translations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `translations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `table_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `column_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foreign_key` int unsigned NOT NULL,
  `locale` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `translations_table_name_column_name_foreign_key_locale_unique` (`table_name`,`column_name`,`foreign_key`,`locale`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `translations`
--

LOCK TABLES `translations` WRITE;
/*!40000 ALTER TABLE `translations` DISABLE KEYS */;
INSERT INTO `translations` VALUES (1,'data_types','display_name_singular',5,'pt','Post','2022-04-10 07:11:28','2022-04-10 07:11:28'),(2,'data_types','display_name_singular',6,'pt','Página','2022-04-10 07:11:28','2022-04-10 07:11:28'),(3,'data_types','display_name_singular',1,'pt','Utilizador','2022-04-10 07:11:28','2022-04-10 07:11:28'),(4,'data_types','display_name_singular',4,'pt','Categoria','2022-04-10 07:11:28','2022-04-10 07:11:28'),(5,'data_types','display_name_singular',2,'pt','Menu','2022-04-10 07:11:28','2022-04-10 07:11:28'),(6,'data_types','display_name_singular',3,'pt','Função','2022-04-10 07:11:28','2022-04-10 07:11:28'),(7,'data_types','display_name_plural',5,'pt','Posts','2022-04-10 07:11:28','2022-04-10 07:11:28'),(8,'data_types','display_name_plural',6,'pt','Páginas','2022-04-10 07:11:28','2022-04-10 07:11:28'),(9,'data_types','display_name_plural',1,'pt','Utilizadores','2022-04-10 07:11:28','2022-04-10 07:11:28'),(10,'data_types','display_name_plural',4,'pt','Categorias','2022-04-10 07:11:28','2022-04-10 07:11:28'),(11,'data_types','display_name_plural',2,'pt','Menus','2022-04-10 07:11:28','2022-04-10 07:11:28'),(12,'data_types','display_name_plural',3,'pt','Funções','2022-04-10 07:11:28','2022-04-10 07:11:28'),(13,'categories','slug',1,'pt','categoria-1','2022-04-10 07:11:28','2022-04-10 07:11:28'),(14,'categories','name',1,'pt','Categoria 1','2022-04-10 07:11:28','2022-04-10 07:11:28'),(15,'categories','slug',2,'pt','categoria-2','2022-04-10 07:11:28','2022-04-10 07:11:28'),(16,'categories','name',2,'pt','Categoria 2','2022-04-10 07:11:28','2022-04-10 07:11:28'),(17,'pages','title',1,'pt','Olá Mundo','2022-04-10 07:11:28','2022-04-10 07:11:28'),(18,'pages','slug',1,'pt','ola-mundo','2022-04-10 07:11:28','2022-04-10 07:11:28'),(19,'pages','body',1,'pt','<p>Olá Mundo. Scallywag grog swab Cat o\'nine tails scuttle rigging hardtack cable nipper Yellow Jack. Handsomely spirits knave lad killick landlubber or just lubber deadlights chantey pinnace crack Jennys tea cup. Provost long clothes black spot Yellow Jack bilged on her anchor league lateen sail case shot lee tackle.</p>\r\n<p>Ballast spirits fluke topmast me quarterdeck schooner landlubber or just lubber gabion belaying pin. Pinnace stern galleon starboard warp carouser to go on account dance the hempen jig jolly boat measured fer yer chains. Man-of-war fire in the hole nipperkin handsomely doubloon barkadeer Brethren of the Coast gibbet driver squiffy.</p>','2022-04-10 07:11:28','2022-04-10 07:11:28'),(20,'menu_items','title',1,'pt','Painel de Controle','2022-04-10 07:11:28','2022-04-10 07:11:28'),(21,'menu_items','title',2,'pt','Media','2022-04-10 07:11:28','2022-04-10 07:11:28'),(22,'menu_items','title',12,'pt','Publicações','2022-04-10 07:11:28','2022-04-10 07:11:28'),(23,'menu_items','title',3,'pt','Utilizadores','2022-04-10 07:11:28','2022-04-10 07:11:28'),(24,'menu_items','title',11,'pt','Categorias','2022-04-10 07:11:28','2022-04-10 07:11:28'),(25,'menu_items','title',13,'pt','Páginas','2022-04-10 07:11:28','2022-04-10 07:11:28'),(26,'menu_items','title',4,'pt','Funções','2022-04-10 07:11:28','2022-04-10 07:11:28'),(27,'menu_items','title',5,'pt','Ferramentas','2022-04-10 07:11:28','2022-04-10 07:11:28'),(28,'menu_items','title',6,'pt','Menus','2022-04-10 07:11:28','2022-04-10 07:11:28'),(29,'menu_items','title',7,'pt','Base de dados','2022-04-10 07:11:28','2022-04-10 07:11:28'),(30,'menu_items','title',10,'pt','Configurações','2022-04-10 07:11:28','2022-04-10 07:11:28');
/*!40000 ALTER TABLE `translations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tzila_bahareya`
--

DROP TABLE IF EXISTS `tzila_bahareya`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tzila_bahareya` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `room_title` longtext COLLATE utf8mb4_unicode_ci,
  `room_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_title` longtext COLLATE utf8mb4_unicode_ci,
  `service_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activities_title` longtext COLLATE utf8mb4_unicode_ci,
  `activities_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dining_title` longtext COLLATE utf8mb4_unicode_ci,
  `dining_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `images` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tzila_bahareya`
--

LOCK TABLES `tzila_bahareya` WRITE;
/*!40000 ALTER TABLE `tzila_bahareya` DISABLE KEYS */;
INSERT INTO `tzila_bahareya` VALUES (1,'tzila-bahareya/April2022/p3h21CKynlSWQYV6nv7J.jpeg','dsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfds','tzila-bahareya/April2022/OuydwZrwI1XFvKuh0Udb.png','dsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfds','tzila-bahareya/April2022/Vzc4J3nMnKiyNjmSo236.png','dsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfds','tzila-bahareya/April2022/PcZJ9quDD3XPhD1dYGoc.jpeg','dsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfdsdsfsdfds','tzila-bahareya/April2022/BZMz6BbAiV1DzDzp4XQY.jpeg','tzila-bahareya/April2022/1R1LCx4mjIxqn9rwr0UQ.png','[\"tzila-bahareya\\/September2022\\/LwE3DtvjBLW3GBwPyVFe.jpeg\",\"tzila-bahareya\\/September2022\\/VlYFv7gZ7cKnWwactAOc.jpeg\",\"tzila-bahareya\\/September2022\\/JLGkBIhapmXs6EXesV9N.jpg\"]','2022-04-16 11:08:00','2022-09-08 07:15:49');
/*!40000 ALTER TABLE `tzila_bahareya` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tzila_camp`
--

DROP TABLE IF EXISTS `tzila_camp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tzila_camp` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tents_body` text COLLATE utf8mb4_unicode_ci,
  `tents_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_body` text COLLATE utf8mb4_unicode_ci,
  `service_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activities_body` text COLLATE utf8mb4_unicode_ci,
  `activities_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dining_body` text COLLATE utf8mb4_unicode_ci,
  `dining_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `images` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tzila_camp`
--

LOCK TABLES `tzila_camp` WRITE;
/*!40000 ALTER TABLE `tzila_camp` DISABLE KEYS */;
INSERT INTO `tzila_camp` VALUES (1,'tzila-camp/April2022/hJZeUEKoVk35tYHxP3ve.jpeg','Necessitatibus quod Necessitatibus quod Necessitatibus quod Necessitatib\r\nus quod Necessitatibus quod Necessitatibus quod Necessitatibus quod Nece\r\nssitatibus quod Necessitatibus quod Necessitatibus quod Necessitatibus quod','tzila-camp/April2022/tdQwRMgVqwdu0epuM63e.png','Necessitatibus quod Necessitatibus quod Necessitatibus quod Necessitatib\r\nus quod Necessitatibus quod Necessitatibus quod Necessitatibus quod Nece\r\nssitatibus quod Necessitatibus quod Necessitatibus quod Necessitatibus quod','tzila-camp/April2022/MJEBn2eKL7Tro7ReRlSn.jpeg','Eveniet laboriosamNecessitatibus quod Necessitatibus quod Necessitatibus quod Necessitatib\r\nus quod Necessitatibus quod Necessitatibus quod Necessitatibus quod Nece\r\nssitatibus quod Necessitatibus quod Necessitatibus quod Necessitatibus quod','tzila-camp/April2022/OReK2lCbCit9uFhLDvAz.jpeg','Veniam qui aliqua Necessitatibus quod Necessitatibus quod Necessitatibus quod Necessitatib\r\nus quod Necessitatibus quod Necessitatibus quod Necessitatibus quod Nece\r\nssitatibus quod Necessitatibus quod Necessitatibus quod Necessitatibus quod','tzila-camp/April2022/NV5ucprDIHpLkV7vzulc.jpg','tzila-camp/April2022/HgXQdLHhpbyHcI3GaGeq.png','tzila-camp/April2022/lThaDkuwn0j3akDIU5kT.jpeg','2022-04-19 07:55:01','2022-04-19 07:55:01');
/*!40000 ALTER TABLE `tzila_camp` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tzila_lodge`
--

DROP TABLE IF EXISTS `tzila_lodge`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tzila_lodge` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rooms_body` text COLLATE utf8mb4_unicode_ci,
  `rooms_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_body` text COLLATE utf8mb4_unicode_ci,
  `service_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activities_body` text COLLATE utf8mb4_unicode_ci,
  `activities_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dining_body` text COLLATE utf8mb4_unicode_ci,
  `dining_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `images` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tzila_lodge`
--

LOCK TABLES `tzila_lodge` WRITE;
/*!40000 ALTER TABLE `tzila_lodge` DISABLE KEYS */;
INSERT INTO `tzila_lodge` VALUES (1,'tzila-lodge/April2022/A6uxrLKLiKdojxHjTUus.jpeg','Laborum autem a exce ,m,mm,m,,mm,,m,mm,\r\n\r\n<br/>\r\n<a href=\'https://svgshare.com/s/mh2\' ><img src=\'https://svgshare.com/i/mh2.svg\' title=\'\' /></a> sdfsdf \r\n<br/>\r\n<a href=\'https://svgshare.com/s/mh2\' ><img src=\'https://svgshare.com/i/mh2.svg\' title=\'\' /></a> sdfsdf\r\n<br/>\r\n<a href=\'https://svgshare.com/s/mh2\' ><img src=\'https://svgshare.com/i/mh2.svg\' title=\'\' /></a> sdfsdf','tzila-lodge/April2022/GsNeeNrGCe8wOS9p6Yfh.png','Eligendi eaque magni','tzila-lodge/April2022/L4d2m56MojtAxP4Vg8cI.jpeg','Nesciunt sed autem','tzila-lodge/April2022/enm4ygJnGi94WI6WzUSU.jpeg','Cupidatat dolor porr','tzila-lodge/April2022/Ek3a2Hgx24htPVdRcOR4.jpg','tzila-lodge/April2022/AMP5TR5BQV1tk64CsuqL.jpeg','tzila-lodge/April2022/GKzQAQsFyYeB4H1uVtga.png','2022-04-23 10:13:00','2022-09-15 07:43:03');
/*!40000 ALTER TABLE `tzila_lodge` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `upcoming_events`
--

DROP TABLE IF EXISTS `upcoming_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `upcoming_events` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext COLLATE utf8mb4_unicode_ci,
  `from` datetime DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `to` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `upcoming_events`
--

LOCK TABLES `upcoming_events` WRITE;
/*!40000 ALTER TABLE `upcoming_events` DISABLE KEYS */;
INSERT INTO `upcoming_events` VALUES (1,'Consequatur amet e','2008-04-23 00:00:00','upcoming-events/September2022/Jenglw43enWXvB468jBh.jpeg','2022-09-07 09:25:50','2022-09-07 09:25:50',NULL),(2,'Officia dolore praes','2002-07-26 00:00:00','upcoming-events/September2022/JklhzO7026I3CVRhxpAt.jpg','2022-09-07 09:25:00','2022-09-14 19:38:58','2002-07-13 00:00:00');
/*!40000 ALTER TABLE `upcoming_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_roles` (
  `user_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `user_roles_user_id_index` (`user_id`),
  KEY `user_roles_role_id_index` (`role_id`),
  CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'users/default.png',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `settings` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'Admin','admin@admin.com','users/default.png',NULL,'$2y$10$tgZQBUVRyTrBOn7Ro1T96uFqDabjRMvPqjb8HrxGXLdQoDu4WTvbq','q5ew1VDOfA6nwgOY5a1y93njQ8YoiEXAIJcI677mR95MdCZUcwNy0uHRsWwA',NULL,'2022-04-10 07:11:28','2022-04-10 07:11:28');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `who_we_ares`
--

DROP TABLE IF EXISTS `who_we_ares`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `who_we_ares` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `know_us` longtext COLLATE utf8mb4_unicode_ci,
  `story` longtext COLLATE utf8mb4_unicode_ci,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `top_images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `down_images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `who_we_ares`
--

LOCK TABLES `who_we_ares` WRITE;
/*!40000 ALTER TABLE `who_we_ares` DISABLE KEYS */;
INSERT INTO `who_we_ares` VALUES (2,'sdfsdfdsfsdfsdfdsfsdfsdfdsfsdfsdfdsfsdfsdfdsfsdfsdfdsfsdfsdfdsf\r\n\r\n<a href=\'https://svgshare.com/s/mh2\' ><img src=\'https://svgshare.com/i/mh2.svg\' title=\'\' /></a>dsfsdf','sdfsdfdsfsdfsdfdsfsdfsdfdsfsdfsdfdsfsdfsdfdsfsdfsdfdsf','who-we-ares/September2022/IqbghxEl8NEWQneEJ1zm.jpg','2022-09-14 18:56:00','2022-09-15 07:25:02','[\"who-we-ares\\/September2022\\/ZrxaPysEPYhQOY9BF0IJ.jpg\"]','[\"who-we-ares\\/September2022\\/mYAtpp1Vyz8O1mpfWhkn.jpeg\"]');
/*!40000 ALTER TABLE `who_we_ares` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2022-09-15 14:09:57
