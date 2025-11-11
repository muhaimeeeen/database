-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: hdb_analytics
-- ------------------------------------------------------
-- Server version	8.0.39

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `propertyinfo`
--

DROP TABLE IF EXISTS `propertyinfo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `propertyinfo` (
  `property_id` int NOT NULL AUTO_INCREMENT,
  `blk_no` varchar(20) DEFAULT NULL,
  `street` varchar(150) DEFAULT NULL,
  `max_floor_lvl` int DEFAULT NULL,
  `year_completed` year DEFAULT NULL,
  `residential` char(1) DEFAULT NULL,
  `commercial` char(1) DEFAULT NULL,
  `market_hawker` char(1) DEFAULT NULL,
  `miscellaneous` char(1) DEFAULT NULL,
  `multistorey_carpark` char(1) DEFAULT NULL,
  `precinct_pavilion` char(1) DEFAULT NULL,
  `bldg_contract_town` varchar(100) DEFAULT NULL,
  `total_dwelling_units` int DEFAULT NULL,
  `1room_sold` int DEFAULT NULL,
  `2room_sold` int DEFAULT NULL,
  `3room_sold` int DEFAULT NULL,
  `4room_sold` int DEFAULT NULL,
  `5room_sold` int DEFAULT NULL,
  `exec_sold` int DEFAULT NULL,
  `multigen_sold` int DEFAULT NULL,
  `studio_apartment_sold` int DEFAULT NULL,
  `1room_rental` int DEFAULT NULL,
  `2room_rental` int DEFAULT NULL,
  `3room_rental` int DEFAULT NULL,
  `other_room_rental` int DEFAULT NULL,
  `town_id` int DEFAULT NULL,
  PRIMARY KEY (`property_id`),
  KEY `fk_propertyinfo_town` (`town_id`),
  CONSTRAINT `fk_propertyinfo_town` FOREIGN KEY (`town_id`) REFERENCES `town` (`town_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `propertyinfo`
--

LOCK TABLES `propertyinfo` WRITE;
/*!40000 ALTER TABLE `propertyinfo` DISABLE KEYS */;
INSERT INTO `propertyinfo` VALUES (1,'1','BEACH RD',16,1970,'Y','Y','N','N','N','N','KWN',142,0,1,138,1,2,0,0,0,0,0,0,0,15),(2,'1','BEDOK STH AVE 1',14,1975,'Y','N','N','Y','N','N','BD',206,0,0,204,0,2,0,0,0,0,0,0,0,2),(3,'1','CANTONMENT RD',2,2010,'N','Y','N','N','N','N','CT',0,0,0,0,0,0,0,0,0,0,0,0,0,8),(4,'1','CHAI CHEE RD',15,1982,'Y','N','N','N','N','N','BD',102,0,0,0,10,92,0,0,0,0,0,0,0,2),(5,'1','CHANGI VILLAGE RD',4,1975,'Y','Y','N','N','N','N','PRC',55,0,0,54,0,1,0,0,0,0,0,0,0,17),(6,'1','DELTA AVE',25,1982,'Y','N','N','N','N','N','BM',96,0,0,0,0,96,0,0,0,0,0,0,0,5),(7,'1','DOVER RD',12,1975,'Y','N','N','Y','N','N','QT',125,0,0,118,0,7,0,0,0,0,0,0,0,19),(8,'1','EUNOS CRES',14,1977,'Y','N','N','Y','N','N','GL',247,0,0,0,0,0,0,0,0,0,247,0,0,11),(9,'1','EVERTON PK',12,1965,'Y','Y','N','N','N','N','BM',95,0,0,62,0,33,0,0,0,0,0,0,0,5),(10,'1','GEYLANG SERAI',2,2009,'N','Y','N','N','N','N','GL',0,0,0,0,0,0,0,0,0,0,0,0,0,11),(11,'1','GHIM MOH RD',15,1975,'Y','N','N','Y','N','N','QT',220,0,0,216,0,4,0,0,0,0,0,0,0,19),(12,'1','HAIG RD',15,1976,'Y','N','N','Y','N','N','GL',219,0,0,213,0,5,0,0,0,0,0,1,0,11),(13,'1','HOLLAND CL',13,1973,'Y','N','N','Y','N','N','QT',319,0,0,0,0,0,0,0,0,319,0,0,0,19),(14,'1','HOUGANG AVE 3',14,1974,'Y','N','N','Y','N','N','HG',204,0,0,200,0,4,0,0,0,0,0,0,0,12),(15,'1','JLN KUKOH',17,1969,'Y','N','Y','Y','N','N','CT',84,0,0,0,0,0,0,0,0,0,56,14,14,8),(16,'1','JLN BT MERAH',14,1974,'Y','Y','N','N','N','N','BM',244,0,0,243,0,0,0,0,0,0,0,1,0,5),(17,'1','JOO CHIAT RD',5,1984,'N','Y','N','N','N','N','GL',0,0,0,0,0,0,0,0,0,0,0,0,0,11),(18,'1','KEMPAS RD',1,2025,'N','N','N','N','N','Y','KWN',0,0,0,0,0,0,0,0,0,0,0,0,0,15);
/*!40000 ALTER TABLE `propertyinfo` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-27 14:29:17
