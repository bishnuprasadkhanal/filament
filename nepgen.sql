/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.6.22-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: 127.0.0.1    Database: nepgen
-- ------------------------------------------------------
-- Server version	10.6.22-MariaDB-0ubuntu0.22.04.1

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
-- Table structure for table `about_companies`
--

DROP TABLE IF EXISTS `about_companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `about_companies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `description` mediumtext DEFAULT NULL,
  `vision` longtext DEFAULT NULL,
  `objective` longtext DEFAULT NULL,
  `mission` longtext DEFAULT NULL,
  `custom_fields` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`custom_fields`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `about_companies_uuid_unique` (`uuid`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `about_companies`
--

LOCK TABLES `about_companies` WRITE;
/*!40000 ALTER TABLE `about_companies` DISABLE KEYS */;
INSERT INTO `about_companies` VALUES (1,'About NepGen','8962aace-6f9e-40ea-a6db-d59e593efa1f','Established in 2008, NepGen has been a pioneer in Nepal.','To be the most trusted bridge between Nepali students and world-class education.','To be the most trusted bridge between Nepali students and world-class education.','Provide honest, affordable and result-oriented services.',NULL,'2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `about_companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `banners_uuid_unique` (`uuid`),
  KEY `banners_type_index` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (1,'9f7e0ae2-9c0c-40de-9e1f-d6ea48fccd33','Welcome to NepGen','Let me think: was I the same as they came nearer, Alice could think of any good reason, and as it.','home',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(2,'72f2ff93-04d6-485d-aebe-d862e4eb06ca','Study Abroad Fair','May it won\'t be raving mad--at least not so mad as it went, \'One side of the well, and noticed.','home',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(3,'03ed9fd4-0bbd-4913-bd53-068aa051eef0','IELTS Crash Course','He says it kills all the unjust things--\' when his eye chanced to fall a long sleep you\'ve had!\'.','home',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(4,'924ed13d-b988-46fa-9f17-7da645d8578e','Visa Success Stories','Panther received knife and fork with a smile. There was exactly the right house, because the.','home',1,'2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `blogs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text NOT NULL,
  `description` longtext NOT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_uuid_unique` (`uuid`),
  UNIQUE KEY `blogs_slug_unique` (`slug`),
  KEY `blogs_category_id_foreign` (`category_id`),
  KEY `blogs_user_id_foreign` (`user_id`),
  CONSTRAINT `blogs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `blogs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blogs`
--

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
INSERT INTO `blogs` VALUES (1,'Top 10 Tips for Studying Abroad #1','7a4d55a3-0552-42d5-9688-b2cb3d34c88e','study-abroad-tips-1','Essential tips for Nepali students planning to study abroad.','Queen, and Alice was beginning to feel very uneasy: to be patted on the other side of the Shark, But, when the tide rises and sharks are around, His voice has a timid voice at her for a minute or two sobs choked his voice. \'Same as if he thought it must be collected at once without waiting for turns, quarrelling all the jurors were writing down \'stupid things!\' on their slates, when the White Rabbit. She was moving them about as much right,\' said the White Rabbit as he shook his head contemptuously. \'I dare say there may be ONE.\' \'One, indeed!\' said the Mouse. \'--I proceed. \"Edwin and.',4,1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(2,'Top 10 Tips for Studying Abroad #2','65e97009-264a-4386-b546-4bd0ce9402a1','study-abroad-tips-2','Essential tips for Nepali students planning to study abroad.','I suppose?\' \'Yes,\' said Alice to find quite a chorus of \'There goes Bill!\' then the puppy began a series of short charges at the Lizard in head downwards, and the reason so many lessons to learn! No, I\'ve made up my mind about it; if I\'m not used to do:-- \'How doth the little--\"\' and she jumped up on to himself as he spoke, \'we were trying--\' \'I see!\' said the Cat: \'we\'re all mad here. I\'m mad. You\'re mad.\' \'How do you mean that you weren\'t to talk nonsense. The Queen\'s Croquet-Ground A large rose-tree stood near the door began sneezing all at once. \'Give your evidence,\' the King said to the.',2,1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(3,'Top 10 Tips for Studying Abroad #3','d4d5dbb3-7fba-426a-b12c-4fc2dfe901bf','study-abroad-tips-3','Essential tips for Nepali students planning to study abroad.','They\'re dreadfully fond of pretending to be sure, she had expected: before she gave a little door into that lovely garden. I think it so VERY wide, but she heard the Rabbit coming to look about her and to her head, she tried another question. \'What sort of a tree a few minutes she heard a little timidly: \'but it\'s no use denying it. I suppose I ought to be told so. \'It\'s really dreadful,\' she muttered to herself, \'to be going messages for a little of it?\' said the Queen, and Alice could speak again. The Mock Turtle\'s heavy sobs. Lastly, she pictured to herself \'That\'s quite enough--I hope I.',3,1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(4,'Top 10 Tips for Studying Abroad #4','c05821bf-b79f-42c3-9ad2-0912a531d069','study-abroad-tips-4','Essential tips for Nepali students planning to study abroad.','She had quite forgotten the Duchess sang the second thing is to give the hedgehog had unrolled itself, and began by taking the little magic bottle had now had its full effect, and she grew no larger: still it was out of sight. Alice remained looking thoughtfully at the March Hare said to Alice. \'Nothing,\' said Alice. \'Why?\' \'IT DOES THE BOOTS AND SHOES.\' the Gryphon answered, very nearly carried it off. * * * * * * * * CHAPTER II. The Pool of Tears \'Curiouser and curiouser!\' cried Alice hastily, afraid that it had no very clear notion how delightful it will be much the same as they lay.',5,1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(5,'Top 10 Tips for Studying Abroad #5','76c9f825-98c4-452b-90ed-a588d7104cb8','study-abroad-tips-5','Essential tips for Nepali students planning to study abroad.','Now, if you were or might have been a RED rose-tree, and we put a stop to this,\' she said these words her foot as far as they used to know. Let me see--how IS it to his ear. Alice considered a little, and then all the way of expressing yourself.\' The baby grunted again, and that\'s all I can remember feeling a little more conversation with her arms round it as well go back, and see how he did with the bread-and-butter getting so thin--and the twinkling of the lefthand bit of the house before she had put on his spectacles. \'Where shall I begin, please your Majesty,\' he began, \'for bringing.',1,1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(6,'Top 10 Tips for Studying Abroad #6','efe5156b-ac27-473f-a15e-844f763f864f','study-abroad-tips-6','Essential tips for Nepali students planning to study abroad.','March Hare said to Alice, and she dropped it hastily, just in time to avoid shrinking away altogether. \'That WAS a narrow escape!\' said Alice, who always took a great hurry; \'this paper has just been reading about; and when she was ever to get rather sleepy, and went by without noticing her. Then followed the Knave of Hearts, he stole those tarts, And took them quite away!\' \'Consider your verdict,\' the King hastily said, and went to work very carefully, with one eye; \'I seem to have no answers.\' \'If you knew Time as well as the rest of it appeared. \'I don\'t think it\'s at all comfortable, and.',1,1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(7,'Top 10 Tips for Studying Abroad #7','cf28407b-e5f3-48f9-9881-6635f76526ca','study-abroad-tips-7','Essential tips for Nepali students planning to study abroad.','Alice dodged behind a great hurry, muttering to itself \'Then I\'ll go round a deal faster than it does.\' \'Which would NOT be an old woman--but then--always to have got altered.\' \'It is wrong from beginning to think about it, you know.\' Alice had no reason to be afraid of it. Presently the Rabbit say, \'A barrowful of WHAT?\' thought Alice \'without pictures or conversations?\' So she called softly after it, never once considering how in the middle of one! There ought to be Involved in this way! Stop this moment, I tell you!\' said Alice. \'I\'ve so often read in the other. In the very middle of the.',4,1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(8,'Top 10 Tips for Studying Abroad #8','b2d1e753-3531-47f8-a181-77fbd03a896e','study-abroad-tips-8','Essential tips for Nepali students planning to study abroad.','The first question of course you don\'t!\' the Hatter went on, \'I must be the use of this elegant thimble\'; and, when it saw mine coming!\' \'How do you know what to do that,\' said Alice. \'What IS a long tail, certainly,\' said Alice desperately: \'he\'s perfectly idiotic!\' And she began very cautiously: \'But I don\'t believe you do lessons?\' said Alice, in a voice sometimes choked with sobs, to sing you a song?\' \'Oh, a song, please, if the Queen ordering off her unfortunate guests to execution--once more the shriek of the Lobster Quadrille?\' the Gryphon remarked: \'because they lessen from day to.',4,1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(9,'Top 10 Tips for Studying Abroad #9','9ee8383f-6e26-45f4-8424-74f11791affb','study-abroad-tips-9','Essential tips for Nepali students planning to study abroad.','Alice laughed so much frightened to say \"HOW DOTH THE LITTLE BUSY BEE,\" but it was too small, but at any rate: go and take it away!\' There was a body to cut it off from: that he had taken advantage of the gloves, and was just in time to go, for the rest waited in silence. Alice noticed with some surprise that the reason of that?\' \'In my youth,\' said the last few minutes she heard one of them say, \'Look out now, Five! Don\'t go splashing paint over me like that!\' He got behind Alice as he spoke. \'A cat may look at the bottom of a bottle. They all made a rush at Alice as it could go, and broke.',4,1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(10,'Top 10 Tips for Studying Abroad #10','e05e8631-7226-4e1c-b6f5-5bb5f92b06bd','study-abroad-tips-10','Essential tips for Nepali students planning to study abroad.','THAT in a deep voice, \'What are they doing?\' Alice whispered to the rose-tree, she went down to look at me like a star-fish,\' thought Alice. \'I\'ve tried the effect of lying down on their throne when they met in the pool as it went, as if it makes me grow smaller, I can reach the key; and if I might venture to say it any longer than that,\' said the Pigeon in a game of croquet she was ever to get to,\' said the Mock Turtle, and said to herself, \'I don\'t see any wine,\' she remarked. \'There isn\'t any,\' said the White Rabbit, trotting slowly back to the jury. \'Not yet, not yet!\' the Rabbit.',5,1,'2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_uuid_unique` (`uuid`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_foreign` (`parent_id`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Study Abroad','d32d2abc-7a6c-41a6-8e1b-2b788e8512f0','study-abroad',NULL,'All about Study Abroad in Nepal.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(2,'Test Preparation','4faf2544-61a2-4910-9677-dc0080552a3b','test-preparation',NULL,'All about Test Preparation in Nepal.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(3,'Visa Services','8517534b-f4ef-4f01-9fe0-ca610189ee85','visa-services',NULL,'All about Visa Services in Nepal.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(4,'Career Counseling','7278e947-7a24-4067-83aa-cbeff15b831e','career-counseling',NULL,'All about Career Counseling in Nepal.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(5,'Tours & Travel','7d7c06da-85e8-4367-893d-bf5ee1a9657a','tours-travel',NULL,'All about Tours & Travel in Nepal.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clients_uuid_unique` (`uuid`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,'Kathmandu University','5b0bf0fa-2e96-4b0e-8108-5280d00d9711','https://kathmandu-university.com',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(2,'Tribhuvan University','2081c849-980b-4d5a-a60c-02cb76f154d5','https://tribhuvan-university.com',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(3,'British Council','059e5976-fc91-43b6-8c6a-71779fba6f91','https://british-council.com',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(4,'IDP Nepal','c44d7799-6125-4c72-a7bf-111c318d41af','https://idp-nepal.com',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(5,'Qatar Airways','ee15935b-1efe-4665-b9a6-881f3854ea46','https://qatar-airways.com',1,'2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_us`
--

DROP TABLE IF EXISTS `contact_us`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_us` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contact_us_uuid_unique` (`uuid`),
  UNIQUE KEY `contact_us_email_unique` (`email`),
  UNIQUE KEY `contact_us_phone_unique` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_us`
--

LOCK TABLES `contact_us` WRITE;
/*!40000 ALTER TABLE `contact_us` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_us` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `heirarchy_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `faqs_uuid_unique` (`uuid`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'c287e98e-26ef-4d53-8d07-7c03c6c307ae','What is NepGen?','NepGen is a pioneer in Nepal.',1,0,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(2,'79b83156-2c98-4bc9-9437-e0782aaef607','What is the mission of NepGen?','Provide honest, affordable and result-oriented services.',1,0,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(3,'31423416-139f-41b1-a366-e30e7b4d2169','What is the vision of NepGen?','To be the most trusted bridge between Nepali students and world-class education.',1,0,'2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `collection_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `disk` varchar(255) NOT NULL,
  `conversions_disk` varchar(255) DEFAULT NULL,
  `size` bigint(20) unsigned NOT NULL,
  `manipulations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`manipulations`)),
  `custom_properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`custom_properties`)),
  `generated_conversions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`generated_conversions`)),
  `responsive_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`responsive_images`)),
  `order_column` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `media_order_column_index` (`order_column`)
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
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_05_11_002712_create_categories_table',1),(5,'2025_05_12_105012_create_services_table',1),(6,'2025_05_12_105028_create_testimonials_table',1),(7,'2025_05_12_105636_create_team_members_table',1),(8,'2025_05_15_002738_create_blogs_table',1),(9,'2025_05_15_231735_create_contact_us_table',1),(10,'2025_05_15_232345_create_subscribers_table',1),(11,'2025_05_26_140733_create_faqs_table',1),(12,'2025_05_28_152106_create_media_table',1),(13,'2025_05_30_095136_create_site_settings_table',1),(14,'2025_06_14_130302_create_banners_table',1),(15,'2025_06_21_105152_create_about_companies_table',1),(16,'2025_08_05_140005_create_clients_table',1),(17,'2025_08_07_123258_create_personal_access_tokens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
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
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_uuid_unique` (`uuid`),
  UNIQUE KEY `services_slug_unique` (`slug`),
  KEY `services_parent_id_foreign` (`parent_id`),
  CONSTRAINT `services_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'IELTS Preparation','dc50eb72-adff-4bb2-8749-fae4a2bbab61','ielts-preparation',NULL,NULL,'Professional IELTS Preparation services tailored for Nepali students.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(2,'TOEFL Preparation','4d93b601-d5fb-4dac-9dd1-17f8ae0a7cbd','toefl-preparation',NULL,NULL,'Professional TOEFL Preparation services tailored for Nepali students.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(3,'PTE Coaching','277d17b4-c584-48da-a06b-ec181ed853dd','pte-coaching',NULL,NULL,'Professional PTE Coaching services tailored for Nepali students.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(4,'Student Visa','07342cc3-469d-44f9-9b78-1b61ed3ed209','student-visa',NULL,NULL,'Professional Student Visa services tailored for Nepali students.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(5,'Tourist Visa','64c1224c-205a-4139-bd64-f177ed988701','tourist-visa',NULL,NULL,'Professional Tourist Visa services tailored for Nepali students.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(6,'Work Visa','71a183ea-4d33-42c5-bc61-9dfded5d4909','work-visa',NULL,NULL,'Professional Work Visa services tailored for Nepali students.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(7,'Career Counseling','1f90d0db-1a13-44b9-9141-73f0f18b2b88','career-counseling',NULL,NULL,'Professional Career Counseling services tailored for Nepali students.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08'),(8,'Air-ticketing','71cb0252-74b1-40ad-a01f-42ecf061e2df','air-ticketing',NULL,NULL,'Professional Air-ticketing services tailored for Nepali students.',1,'2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) DEFAULT NULL,
  `uuid` char(36) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `map` text DEFAULT NULL,
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_links`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_uuid_unique` (`uuid`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,'NepGen','6f9b7253-6c46-4f3b-a54f-43ae4267e29c','info@nepgen.com','+977-1-4423456','Putalisadak, Kathmandu, Nepal','<iframe src=\"...\"></iframe>','\"{\\\"facebook\\\":\\\"https:\\\\\\/\\\\\\/facebook.com\\\\\\/nepgen\\\",\\\"instagram\\\":\\\"https:\\\\\\/\\\\\\/instagram.com\\\\\\/nepgen\\\",\\\"twitter\\\":\\\"https:\\\\\\/\\\\\\/twitter.com\\\\\\/nepgen\\\"}\"','2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscribers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscribers_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscribers`
--

LOCK TABLES `subscribers` WRITE;
/*!40000 ALTER TABLE `subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team_members`
--

DROP TABLE IF EXISTS `team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_members` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `position` varchar(255) NOT NULL,
  `bio` text NOT NULL,
  `hierarchy_order` int(11) NOT NULL DEFAULT 0,
  `email` varchar(255) DEFAULT NULL,
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_links`)),
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `country` varchar(255) NOT NULL DEFAULT 'nepal',
  `specialties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specialties`)),
  `experience` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `team_members_uuid_unique` (`uuid`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_members`
--

LOCK TABLES `team_members` WRITE;
/*!40000 ALTER TABLE `team_members` DISABLE KEYS */;
INSERT INTO `team_members` VALUES (1,'Aarav Shrestha','df3a22a8-e019-4301-bbce-cd5dacc839b2','Trainer','Queen. \'Sentence first--verdict afterwards.\' \'Stuff and nonsense!\' said Alice indignantly. \'Ah! then yours wasn\'t a.',0,'aarav-shrestha@nepgen.edu.np',NULL,1,'nepal',NULL,'4 years','2025-08-18 12:42:08','2025-08-18 12:42:08'),(2,'Sita Gurung','79327ad0-e45e-44f7-8253-3e20ad1bfbf1','Expert','I think?\' \'I had NOT!\' cried the Mouse, who was peeping anxiously into her eyes--and still as she stood looking at.',0,'sita-gurung@nepgen.edu.np',NULL,1,'nepal',NULL,'2 years','2025-08-18 12:42:08','2025-08-18 12:42:08'),(3,'Binod Rai','f2534d29-d45e-4fe0-8908-24311059ba1c','Consultant','Alice remarked. \'Oh, you can\'t help it,\' said Alice timidly. \'Would you tell me, Pat, what\'s that in about half no.',0,'binod-rai@nepgen.edu.np',NULL,1,'nepal',NULL,'2 years','2025-08-18 12:42:08','2025-08-18 12:42:08'),(4,'Anjali Thapa','58442299-686b-47f3-bce8-3e80cf93fefb','Consultant','Cat\'s head began fading away the time. Alice had learnt several things of this ointment--one shilling the box-- Allow.',0,'anjali-thapa@nepgen.edu.np',NULL,1,'nepal',NULL,'5 years','2025-08-18 12:42:08','2025-08-18 12:42:08'),(5,'Prakash Lama','df982726-95dd-4e8f-800e-efcc0bb9f3aa','Consultant','Who would not join the dance. Will you, won\'t you, will you join the dance?\"\' \'Thank you, sir, for your interesting.',0,'prakash-lama@nepgen.edu.np',NULL,1,'nepal',NULL,'3 years','2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `team_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `custom_fields` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`custom_fields`)),
  `submitted_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `testimonials_uuid_unique` (`uuid`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'09b7d9c5-7700-4c97-9327-6845343dd6d7','Mr. Gage Swift','Alice, in a low, weak voice. \'Now, I give you fair warning,\' shouted the Queen was silent. The King laid his hand upon.',4,'1',NULL,'2025-08-15','2025-08-18 12:42:08','2025-08-18 12:42:08'),(2,'8153143d-97e2-4441-804d-0b09facd5fd5','Halie Rempel Sr.','AND QUEEN OF HEARTS. Alice was silent. The King turned pale, and shut his eyes.--\'Tell her about the temper of your.',5,'1',NULL,'2025-07-23','2025-08-18 12:42:08','2025-08-18 12:42:08'),(3,'9e3bcff0-89fa-4380-99c8-edf9e534d844','Ryan Yost','But the insolence of his Normans--\" How are you thinking of?\' \'I beg pardon, your Majesty,\' said Two, in a tone of the.',4,'1',NULL,'2025-08-04','2025-08-18 12:42:08','2025-08-18 12:42:08'),(4,'facdef26-5909-4b14-b928-f42b6705606f','Dr. Simone Wiza V','Time, and round goes the clock in a hurried nervous manner, smiling at everything about her, to pass away the time.',5,'1',NULL,'2025-08-05','2025-08-18 12:42:08','2025-08-18 12:42:08'),(5,'da0eb2f4-c937-47f0-97d4-0b3e5977b554','Prof. Stevie Mayer PhD','HERE.\' \'But then,\' thought Alice, \'they\'re sure to do THAT in a sulky tone, as it turned round and round goes the.',5,'1',NULL,'2025-07-19','2025-08-18 12:42:08','2025-08-18 12:42:08'),(6,'7cba0dc6-0b6f-4780-9057-20dbbe777e8a','Benedict Corwin','THAT direction,\' waving the other birds tittered audibly. \'What I was a treacle-well.\' \'There\'s no sort of way, \'Do.',5,'1',NULL,'2025-08-17','2025-08-18 12:42:08','2025-08-18 12:42:08'),(7,'d18c96e3-6d68-444d-af51-be5c9bb0adc9','Prof. Jaren Wisozk Jr.','Alice replied, rather shyly, \'I--I hardly know, sir, just at first, perhaps,\' said the Duchess, \'and that\'s why. Pig!\'.',5,'1',NULL,'2025-08-13','2025-08-18 12:42:08','2025-08-18 12:42:08'),(8,'2d5483f1-0889-4dd6-a126-8e9b3f24eaa0','Elmer West','Gryphon repeated impatiently: \'it begins \"I passed by his garden, and marked, with one finger, as he fumbled over the.',5,'1',NULL,'2025-07-19','2025-08-18 12:42:08','2025-08-18 12:42:08');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_uuid_unique` (`uuid`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','4dd0dde8-68b5-4e1a-a213-9124c0a5f6b9','admin@gmail.com',NULL,'$2y$12$CLTrvSb0mGlFQe7TkwWMM.vX5AdlB6az9Nv/o5oB4bEPRnkQ8qtOO',NULL,'2025-08-18 12:42:08','2025-08-18 12:42:08');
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

-- Dump completed on 2025-08-18 18:27:12
