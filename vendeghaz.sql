-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: vendeghaz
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
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `house_id` int(11) NOT NULL,
  `arrival_date` date NOT NULL,
  `departure_date` date NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `guests` int(11) NOT NULL,
  `zip_code` varchar(4) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `street_address` varchar(255) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_method` text NOT NULL,
  `status` text NOT NULL,
  `message` text DEFAULT NULL,
  `confirmation_email_sent` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `house_id` (`house_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`house_id`) REFERENCES `houses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=375 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (236,1,'2026-10-12','2026-10-15','Teszt001','Péter','teszt1@example.com','+36300000001',2,'9021','Győr','Teszt utca 1',90000.00,'Utalásra vár','Lemondva',NULL,1,'2026-10-10 21:36:32'),(237,1,'2026-10-21','2026-10-25','Teszt002','Kata','teszt2@example.com','+36300000002',3,'9021','Győr','Teszt utca 2',120000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(238,1,'2026-10-25','2026-10-27','Teszt003','Gábor','teszt3@example.com','+36300000003',4,'9021','Győr','Teszt utca 3',60000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(239,1,'2026-11-05','2026-11-08','Teszt004','Eszter','teszt4@example.com','+36300000004',5,'9021','Győr','Teszt utca 4',90000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(240,1,'2026-11-09','2026-11-13','Teszt005','Bence','teszt5@example.com','+36300000005',1,'9021','Győr','Teszt utca 5',120000.00,'Utalásra vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(241,1,'2026-11-18','2026-11-20','Teszt006','Réka','teszt6@example.com','+36300000006',2,'9021','Győr','Teszt utca 6',60000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(242,1,'2026-11-29','2026-12-02','Teszt007','Ádám','teszt7@example.com','+36300000007',3,'9021','Győr','Teszt utca 7',90000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(243,1,'2026-12-03','2026-12-07','Teszt008','Anna','teszt8@example.com','+36300000008',4,'9021','Győr','Teszt utca 8',120000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(244,1,'2026-12-12','2026-12-14','Teszt009','Péter','teszt9@example.com','+36300000009',5,'9021','Győr','Teszt utca 9',60000.00,'Utalásra vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(245,1,'2026-12-18','2026-12-21','Teszt010','Kata','teszt10@example.com','+36300000010',1,'9021','Győr','Teszt utca 10',90000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(246,1,'2026-12-27','2026-12-31','Teszt011','Gábor','teszt11@example.com','+36300000011',2,'9021','Győr','Teszt utca 11',120000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(247,1,'2027-01-05','2027-01-07','Teszt012','Eszter','teszt12@example.com','+36300000012',3,'9021','Győr','Teszt utca 12',60000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(248,1,'2027-01-11','2027-01-14','Teszt013','Bence','teszt13@example.com','+36300000013',4,'9021','Győr','Teszt utca 13',90000.00,'Utalásra vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(249,1,'2027-01-20','2027-01-24','Teszt014','Réka','teszt14@example.com','+36300000014',5,'9021','Győr','Teszt utca 14',120000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(250,1,'2027-01-24','2027-01-26','Teszt015','Ádám','teszt15@example.com','+36300000015',1,'9021','Győr','Teszt utca 15',60000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(251,1,'2027-02-04','2027-02-07','Teszt016','Anna','teszt16@example.com','+36300000016',2,'9021','Győr','Teszt utca 16',90000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(252,1,'2027-02-13','2027-02-17','Teszt017','Péter','teszt17@example.com','+36300000017',3,'9021','Győr','Teszt utca 17',120000.00,'Utalásra vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(253,1,'2027-02-17','2027-02-19','Teszt018','Kata','teszt18@example.com','+36300000018',4,'9021','Győr','Teszt utca 18',60000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(254,1,'2027-02-28','2027-03-03','Teszt019','Gábor','teszt19@example.com','+36300000019',5,'9021','Győr','Teszt utca 19',90000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(255,1,'2027-03-04','2027-03-08','Teszt020','Eszter','teszt20@example.com','+36300000020',1,'9021','Győr','Teszt utca 20',120000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(256,1,'2027-03-13','2027-03-15','Teszt021','Bence','teszt21@example.com','+36300000021',2,'9021','Győr','Teszt utca 21',60000.00,'Utalásra vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(257,1,'2027-03-24','2027-03-27','Teszt022','Réka','teszt22@example.com','+36300000022',3,'9021','Győr','Teszt utca 22',90000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(258,1,'2027-03-28','2027-04-01','Teszt023','Ádám','teszt23@example.com','+36300000023',4,'9021','Győr','Teszt utca 23',120000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(259,1,'2027-04-06','2027-04-08','Teszt024','Anna','teszt24@example.com','+36300000024',5,'9021','Győr','Teszt utca 24',60000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(260,1,'2027-04-12','2027-04-15','Teszt025','Péter','teszt25@example.com','+36300000025',1,'9021','Győr','Teszt utca 25',90000.00,'Utalásra vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(261,1,'2027-04-21','2027-04-25','Teszt026','Kata','teszt26@example.com','+36300000026',2,'9021','Győr','Teszt utca 26',120000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(262,1,'2027-04-30','2027-05-02','Teszt027','Gábor','teszt27@example.com','+36300000027',3,'9021','Győr','Teszt utca 27',60000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(263,1,'2027-05-06','2027-05-09','Teszt028','Eszter','teszt28@example.com','+36300000028',4,'9021','Győr','Teszt utca 28',90000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(264,1,'2027-05-15','2027-05-19','Teszt029','Bence','teszt29@example.com','+36300000029',5,'9021','Győr','Teszt utca 29',120000.00,'Utalásra vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(265,1,'2027-05-19','2027-05-21','Teszt030','Réka','teszt30@example.com','+36300000030',1,'9021','Győr','Teszt utca 30',60000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(266,1,'2027-05-30','2027-06-02','Teszt031','Ádám','teszt31@example.com','+36300000031',2,'9021','Győr','Teszt utca 31',90000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(267,1,'2027-06-08','2027-06-12','Teszt032','Anna','teszt32@example.com','+36300000032',3,'9021','Győr','Teszt utca 32',120000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(268,1,'2027-06-12','2027-06-14','Teszt033','Péter','teszt33@example.com','+36300000033',4,'9021','Győr','Teszt utca 33',60000.00,'Utalásra vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(269,1,'2027-06-23','2027-06-26','Teszt034','Kata','teszt34@example.com','+36300000034',5,'9021','Győr','Teszt utca 34',90000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(270,1,'2027-06-27','2027-07-01','Teszt035','Gábor','teszt35@example.com','+36300000035',1,'9021','Győr','Teszt utca 35',120000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(271,1,'2027-07-06','2027-07-08','Teszt036','Eszter','teszt36@example.com','+36300000036',2,'9021','Győr','Teszt utca 36',60000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(272,1,'2027-07-17','2027-07-20','Teszt037','Bence','teszt37@example.com','+36300000037',3,'9021','Győr','Teszt utca 37',90000.00,'Utalásra vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(273,1,'2027-07-21','2027-07-25','Teszt038','Réka','teszt38@example.com','+36300000038',4,'9021','Győr','Teszt utca 38',120000.00,'Átutalva','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(274,1,'2027-07-30','2027-08-01','Teszt039','Ádám','teszt39@example.com','+36300000039',5,'9021','Győr','Teszt utca 39',60000.00,'Fizetésre vár','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(275,1,'2027-08-05','2027-08-08','Teszt040','Anna','teszt40@example.com','+36300000040',1,'9021','Győr','Teszt utca 40',90000.00,'Fizetve','Érvényes Foglalás',NULL,1,'2026-10-10 21:36:32'),(276,1,'2027-08-14','2027-08-18','Teszt041','Péter','teszt41@example.com','+36300000041',2,'9021','Győr','Teszt utca 41',120000.00,'Utalásra vár','Lemondva',NULL,1,'2026-10-10 21:36:32'),(277,1,'2027-08-23','2027-08-25','Teszt042','Kata','teszt42@example.com','+36300000042',3,'9021','Győr','Teszt utca 42',60000.00,'Átutalva','Lemondva',NULL,1,'2026-10-10 21:36:32'),(278,1,'2027-08-29','2027-09-01','Teszt043','Gábor','teszt43@example.com','+36300000043',4,'9021','Győr','Teszt utca 43',90000.00,'Fizetésre vár','Lemondva',NULL,1,'2026-10-10 21:36:32'),(279,1,'2027-09-07','2027-09-11','Teszt044','Eszter','teszt44@example.com','+36300000044',5,'9021','Győr','Teszt utca 44',120000.00,'Fizetve','Lemondva',NULL,1,'2026-10-10 21:36:32'),(280,1,'2027-09-11','2027-09-13','Teszt045','Bence','teszt45@example.com','+36300000045',1,'9021','Győr','Teszt utca 45',60000.00,'Utalásra vár','Lemondva',NULL,1,'2026-10-10 21:36:32'),(281,1,'2027-09-22','2027-09-25','Teszt046','Réka','teszt46@example.com','+36300000046',2,'9021','Győr','Teszt utca 46',90000.00,'Átutalva','Archív',NULL,1,'2026-10-10 21:36:32'),(282,1,'2027-10-01','2027-10-05','Teszt047','Ádám','teszt47@example.com','+36300000047',3,'9021','Győr','Teszt utca 47',120000.00,'Fizetésre vár','Archív',NULL,1,'2026-10-10 21:36:32'),(283,1,'2027-10-05','2027-10-07','Teszt048','Anna','teszt48@example.com','+36300000048',4,'9021','Győr','Teszt utca 48',60000.00,'Fizetve','Archív',NULL,1,'2026-10-10 21:36:32'),(299,2,'2026-10-11','2026-10-14','Kovács','Anna','teszt2_001@example.com','+36301000001',2,'9021','Győr','Teszt utca 1',90000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 1',1,'2026-10-10 21:47:45'),(300,2,'2026-10-19','2026-10-23','Nagy','Péter','teszt2_002@example.com','+36301000002',3,'9021','Győr','Teszt utca 2',120000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 2',1,'2026-10-10 21:47:45'),(301,2,'2026-10-24','2026-10-26','Tóth','Éva','teszt2_003@example.com','+36301000003',4,'9021','Győr','Teszt utca 3',60000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 3',1,'2026-10-10 21:47:45'),(302,2,'2026-11-01','2026-11-04','Szabó','Gábor','teszt2_004@example.com','+36301000004',5,'9021','Győr','Teszt utca 4',90000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 4',1,'2026-10-10 21:47:45'),(303,2,'2026-11-10','2026-11-14','Horváth','Katalin','teszt2_005@example.com','+36301000005',6,'9021','Győr','Teszt utca 5',120000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 5',1,'2026-10-10 21:47:45'),(304,2,'2026-11-15','2026-11-17','Varga','Bence','teszt2_006@example.com','+36301000006',7,'9021','Győr','Teszt utca 6',60000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 6',1,'2026-10-10 21:47:45'),(305,2,'2026-11-23','2026-11-26','Kiss','Zsófia','teszt2_007@example.com','+36301000007',8,'9021','Győr','Teszt utca 7',90000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 7',1,'2026-10-10 21:47:45'),(306,2,'2026-12-02','2026-12-06','Molnár','Dávid','teszt2_008@example.com','+36301000008',1,'9021','Győr','Teszt utca 8',120000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 8',1,'2026-10-10 21:47:45'),(307,2,'2026-12-07','2026-12-09','Németh','Eszter','teszt2_009@example.com','+36301000009',2,'9021','Győr','Teszt utca 9',60000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 9',1,'2026-10-10 21:47:45'),(308,2,'2026-12-15','2026-12-18','Farkas','Máté','teszt2_010@example.com','+36301000010',3,'9021','Győr','Teszt utca 10',90000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 10',1,'2026-10-10 21:47:45'),(309,2,'2026-12-24','2026-12-28','Kovács','Anna','teszt2_011@example.com','+36301000011',4,'9021','Győr','Teszt utca 11',120000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 11',1,'2026-10-10 21:47:45'),(310,2,'2026-12-29','2026-12-31','Nagy','Péter','teszt2_012@example.com','+36301000012',5,'9021','Győr','Teszt utca 12',60000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 12',1,'2026-10-10 21:47:45'),(311,2,'2027-01-06','2027-01-09','Tóth','Éva','teszt2_013@example.com','+36301000013',6,'9021','Győr','Teszt utca 13',90000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 13',1,'2026-10-10 21:47:45'),(312,2,'2027-01-14','2027-01-18','Szabó','Gábor','teszt2_014@example.com','+36301000014',7,'9021','Győr','Teszt utca 14',120000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 14',1,'2026-10-10 21:47:45'),(313,2,'2027-01-20','2027-01-22','Horváth','Katalin','teszt2_015@example.com','+36301000015',8,'9021','Győr','Teszt utca 15',60000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 15',1,'2026-10-10 21:47:45'),(314,2,'2027-01-28','2027-01-31','Varga','Bence','teszt2_016@example.com','+36301000016',1,'9021','Győr','Teszt utca 16',90000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 16',1,'2026-10-10 21:47:45'),(315,2,'2027-02-05','2027-02-09','Kiss','Zsófia','teszt2_017@example.com','+36301000017',2,'9021','Győr','Teszt utca 17',120000.00,'Fizetve','Lemondva','Automatikusan generált tesztfoglalás – 17',1,'2026-10-10 21:47:45'),(316,2,'2027-02-11','2027-02-13','Molnár','Dávid','teszt2_018@example.com','+36301000018',3,'9021','Győr','Teszt utca 18',60000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 18',1,'2026-10-10 21:47:45'),(317,2,'2027-02-19','2027-02-22','Németh','Eszter','teszt2_019@example.com','+36301000019',4,'9021','Győr','Teszt utca 19',90000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 19',1,'2026-10-10 21:47:45'),(318,2,'2027-02-27','2027-03-03','Farkas','Máté','teszt2_020@example.com','+36301000020',5,'9021','Győr','Teszt utca 20',120000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 20',1,'2026-10-10 21:47:45'),(319,2,'2027-03-05','2027-03-07','Kovács','Anna','teszt2_021@example.com','+36301000021',6,'9021','Győr','Teszt utca 21',60000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 21',1,'2026-10-10 21:47:45'),(320,2,'2027-03-13','2027-03-16','Nagy','Péter','teszt2_022@example.com','+36301000022',7,'9021','Győr','Teszt utca 22',90000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 22',1,'2026-10-10 21:47:45'),(321,2,'2027-03-21','2027-03-25','Tóth','Éva','teszt2_023@example.com','+36301000023',8,'9021','Győr','Teszt utca 23',120000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 23',1,'2026-10-10 21:47:45'),(322,2,'2027-03-26','2027-03-28','Szabó','Gábor','teszt2_024@example.com','+36301000024',1,'9021','Győr','Teszt utca 24',60000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 24',1,'2026-10-10 21:47:45'),(323,2,'2027-04-04','2027-04-07','Horváth','Katalin','teszt2_025@example.com','+36301000025',2,'9021','Győr','Teszt utca 25',90000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 25',1,'2026-10-10 21:47:45'),(324,2,'2027-04-12','2027-04-16','Varga','Bence','teszt2_026@example.com','+36301000026',3,'9021','Győr','Teszt utca 26',120000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 26',1,'2026-10-10 21:47:45'),(325,2,'2027-04-17','2027-04-19','Kiss','Zsófia','teszt2_027@example.com','+36301000027',4,'9021','Győr','Teszt utca 27',60000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 27',1,'2026-10-10 21:47:45'),(326,2,'2027-04-26','2027-04-29','Molnár','Dávid','teszt2_028@example.com','+36301000028',5,'9021','Győr','Teszt utca 28',90000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 28',1,'2026-10-10 21:47:45'),(327,2,'2027-05-04','2027-05-08','Németh','Eszter','teszt2_029@example.com','+36301000029',6,'9021','Győr','Teszt utca 29',120000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 29',1,'2026-10-10 21:47:45'),(328,2,'2027-05-09','2027-05-11','Farkas','Máté','teszt2_030@example.com','+36301000030',7,'9021','Győr','Teszt utca 30',60000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 30',1,'2026-10-10 21:47:45'),(329,2,'2027-05-18','2027-05-21','Kovács','Anna','teszt2_031@example.com','+36301000031',8,'9021','Győr','Teszt utca 31',90000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 31',1,'2026-10-10 21:47:45'),(330,2,'2027-05-26','2027-05-30','Nagy','Péter','teszt2_032@example.com','+36301000032',1,'9021','Győr','Teszt utca 32',120000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 32',1,'2026-10-10 21:47:45'),(331,2,'2027-05-31','2027-06-02','Tóth','Éva','teszt2_033@example.com','+36301000033',2,'9021','Győr','Teszt utca 33',60000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 33',1,'2026-10-10 21:47:45'),(332,2,'2027-06-08','2027-06-11','Szabó','Gábor','teszt2_034@example.com','+36301000034',3,'9021','Győr','Teszt utca 34',90000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 34',1,'2026-10-10 21:47:45'),(333,2,'2027-06-17','2027-06-21','Horváth','Katalin','teszt2_035@example.com','+36301000035',4,'9021','Győr','Teszt utca 35',120000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 35',1,'2026-10-10 21:47:45'),(334,2,'2027-06-22','2027-06-24','Varga','Bence','teszt2_036@example.com','+36301000036',5,'9021','Győr','Teszt utca 36',60000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 36',1,'2026-10-10 21:47:45'),(335,2,'2027-06-30','2027-07-03','Kiss','Zsófia','teszt2_037@example.com','+36301000037',6,'9021','Győr','Teszt utca 37',90000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 37',1,'2026-10-10 21:47:45'),(336,2,'2027-07-09','2027-07-13','Molnár','Dávid','teszt2_038@example.com','+36301000038',7,'9021','Győr','Teszt utca 38',120000.00,'Utalásra vár','Lemondva','Automatikusan generált tesztfoglalás – 38',1,'2026-10-10 21:47:45'),(337,2,'2027-07-14','2027-07-16','Németh','Eszter','teszt2_039@example.com','+36301000039',8,'9021','Győr','Teszt utca 39',60000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 39',1,'2026-10-10 21:47:45'),(338,2,'2027-07-22','2027-07-25','Farkas','Máté','teszt2_040@example.com','+36301000040',1,'9021','Győr','Teszt utca 40',90000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 40',1,'2026-10-10 21:47:45'),(339,2,'2027-07-31','2027-08-04','Kovács','Anna','teszt2_041@example.com','+36301000041',2,'9021','Győr','Teszt utca 41',120000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 41',1,'2026-10-10 21:47:45'),(340,2,'2027-08-05','2027-08-07','Nagy','Péter','teszt2_042@example.com','+36301000042',3,'9021','Győr','Teszt utca 42',60000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 42',1,'2026-10-10 21:47:45'),(341,2,'2027-08-13','2027-08-16','Tóth','Éva','teszt2_043@example.com','+36301000043',4,'9021','Győr','Teszt utca 43',90000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 43',1,'2026-10-10 21:47:45'),(342,2,'2027-08-21','2027-08-25','Szabó','Gábor','teszt2_044@example.com','+36301000044',5,'9021','Győr','Teszt utca 44',120000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 44',1,'2026-10-10 21:47:45'),(343,2,'2027-08-27','2027-08-29','Horváth','Katalin','teszt2_045@example.com','+36301000045',6,'9021','Győr','Teszt utca 45',60000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 45',1,'2026-10-10 21:47:45'),(344,2,'2027-09-04','2027-09-07','Varga','Bence','teszt2_046@example.com','+36301000046',7,'9021','Győr','Teszt utca 46',90000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 46',1,'2026-10-10 21:47:45'),(345,2,'2027-09-12','2027-09-16','Kiss','Zsófia','teszt2_047@example.com','+36301000047',8,'9021','Győr','Teszt utca 47',120000.00,'Átutalva','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 47',1,'2026-10-10 21:47:45'),(346,2,'2027-09-18','2027-09-20','Molnár','Dávid','teszt2_048@example.com','+36301000048',1,'9021','Győr','Teszt utca 48',60000.00,'Fizetésre vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 48',1,'2026-10-10 21:47:45'),(347,2,'2027-09-26','2027-09-29','Németh','Eszter','teszt2_049@example.com','+36301000049',2,'9021','Győr','Teszt utca 49',90000.00,'Fizetve','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 49',1,'2026-10-10 21:47:45'),(348,2,'2027-10-04','2027-10-08','Farkas','Máté','teszt2_050@example.com','+36301000050',3,'9021','Győr','Teszt utca 50',120000.00,'Utalásra vár','Érvényes Foglalás','Automatikusan generált tesztfoglalás – 50',1,'2026-10-10 21:47:45'),(362,2,'2026-10-15','2026-10-18','Bónyai','Zsolt','zsoltbonyai@gmail.com','06203786526',2,'9024','Győr','Ikva utca 28',203200.00,'Fizetésre vár','lemondásra vár','Sziaa',1,'2026-10-10 21:53:22'),(368,2,'2026-10-28','2026-10-31','Bónyai','Zsolt','zsoltbonyai@gmail.com','06203786526',3,'9024','Győr','Ikva utca 28',203200.00,'Fizetésre vár','Érvényes Foglalás','teszt3',1,'2026-10-12 20:53:23'),(369,2,'2026-11-19','2026-11-21','Bónyai','Zsolt','zsoltbonyai@gmail.com','06203786526',4,'9024','Győr','Ikva utca 28',138300.00,'Utalásra vár','Érvényes Foglalás','Sziaa szerelmem szeretnék foglalni tulajdonos asszony <3',1,'2026-10-12 20:55:27'),(370,1,'2026-10-15','2026-10-17','Bónyai','Zsolt','zsoltbonyai@gmail.com','06203786526',2,'9024','Győr','Ikva utca 28',118700.00,'Utalásra vár','Érvényes Foglalás','teszt email ',1,'2026-10-12 21:40:31'),(371,1,'2026-10-29','2026-10-31','Molnár','Viktória','viktoriamolnar2005@gmail.com','06 30 749 9377',4,'9300','Csorna','Soproni út 48.',138700.00,'Fizetésre vár','Érvényes Foglalás','',1,'2026-10-14 10:47:36'),(372,1,'2026-11-24','2026-11-26','Molnár','Viktória','viktoriamolnar2005@gmail.com','06 30 749 9377',4,'9300','Csorna','Soproni út 48.',118700.00,'Utalásra vár','Érvényes Foglalás','',1,'2026-10-14 10:49:57'),(373,2,'2026-11-28','2026-11-30','Molnár','Viktória','viktoriamolnar2005@gmail.com','06 30 749 9377',6,'9300','Csorna','Soproni út 48.',138300.00,'Utalásra vár','Lemondva','',1,'2026-10-14 11:18:33'),(374,1,'2026-12-22','2026-12-24','Molnár','Viktória','viktoriamolnar2005@gmail.com','06 30 749 9377',4,'9300','Csorna','Soproni út 48.',138700.00,'Utalásra vár','Érvényes Foglalás','',1,'2026-10-14 11:39:24');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `houses`
--

DROP TABLE IF EXISTS `houses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `houses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `title_text` text NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `section1_title` varchar(255) DEFAULT NULL,
  `section1_text` text DEFAULT NULL,
  `section2_title` varchar(255) DEFAULT NULL,
  `section2_text` text DEFAULT NULL,
  `facilities_text` text DEFAULT NULL,
  `standard_price` decimal(10,2) DEFAULT NULL,
  `peak_period_price` decimal(10,2) DEFAULT NULL,
  `once_cleaning_fee` decimal(10,2) DEFAULT NULL,
  `checkin_checkout_info` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `index_img` varchar(255) NOT NULL,
  `title_img` varchar(255) DEFAULT NULL,
  `section1_img` varchar(255) DEFAULT NULL,
  `section2_img` varchar(255) DEFAULT NULL,
  `section3_img` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `houses`
--

LOCK TABLES `houses` WRITE;
/*!40000 ALTER TABLE `houses` DISABLE KEYS */;
INSERT INTO `houses` VALUES (1,'Erdei Nyugalom Vendégház','Az Erdei Nyugalom Vendégház a természet szerelmeseinek tökéletes választás. Csendes környezetben, erdők és túraútvonalak mellett helyezkedik el, ahol a friss levegő és a madárcsicsergés garantálja a teljes kikapcsolódást. \r\n\r\nEgy igazi kis ékszerdoboz, ahol otthonos szobák és hangulatos terasz várja a vendégeket.','Egy hely ahol, megáll az idő','Tökéletes kikapcsolódás','Az Erdei Nyugalom Vendégház ideális választás mindazoknak, akik szeretik az erdőt, a túrázást és a természet közelségét, vagy egyszerűen csak szeretnének kiszakadni a város zajából egy csendes, nyugodt környezetben.\r\n\r\nA vendégház egész évben tökéletes helyszín a kikapcsolódásra: télen síeléshez és szánkózáshoz, máskor pedig a természet felfedezéséhez vagy teljes feltöltődéshez. Itt minden adott ahhoz, hogy párban, családdal vagy baráti társasággal igazán minőségi időt töltsenek el.\r\n\r\nA reggeli kávé az erdő illatában, a közös vacsorák a teraszon és az esték meghitt, szabad ég alatti szaunázással teszik igazán emlékezetessé az itt eltöltött napokat.','Mindenkit szeretettel várunk','Ha kisgyermekkel érkeztek, mindenre gondoltunk, hogy a pihenés valóban gondtalan legyen. Vendégházunkban kérés esetén kiságy, etetőszék és fürdetőkád is rendelkezésre áll, így ezeket nem kell magatokkal hoznotok. 🙂\r\n\r\nSzeretnénk, hogy az egész család otthon érezze magát nálunk, ezért arra törekszünk, hogy a legkisebb vendégeink számára is kényelmes és barátságos környezetet biztosítsunk.\r\n\r\n','2 hálószoba (1 franciaágyas, 1 kétágyas szoba), \r\nnappali (tágas kanapé), konyha, fürdőszoba\r\n\r\n- 4-5 fő kényelmes befogadására ideális\r\n- Ingyenes privát parkoló\r\n- Wifi elérhetőség\r\n- Szauna\r\n- Jakuzzi\r\n- Projektor + Netflix\r\n- Grill lehetőség\r\n- Sütő, főzőlap, mikrohullámú sütő, hűtő, mosógép\r\n- Napozóágyakkal felszerelt terasz\r\n- Klíma\r\n- Gyereksarok\r\n',54900.00,64900.00,8900.00,'Az érkezés 10:00 óra után lehetséges. \r\nKijelentkezéskor pedig kérjük 14:00 óráig elhagyni a szállást.\r\n\r\nA foglalási naptárban az érkezés és a távozás napja is teljes foglalási napnak számít. A távozás napján a ház takarítása miatt új vendég érkezése nem lehetséges.\r\n\r\nA foglalási árak az egész házra értendőek éjszakánként és feltüntetett napoknak megfelelően!\r\n\r\nA házba történő foglalás minimum foglalási ideje 2 éjszaka!\r\n\r\nAmennyiben van olyan hely a foglalási naptárban, ahová már csak 1 éjszaka foglalható, azt telefonon vagy e-mailben lehetőség van lefoglalni.\r\n\r\nMegértésüket előre is köszönjük!','2026-05-31 11:30:28','2026-10-09 12:31:56','assets/house1/1784919712_index__index_img.webp','assets/house1/20260724-210210-title_img.jpg','assets/house1/20260724-210210-section1_img.jpg','assets/house1/20260724-210210-section2_img.webp','assets/house1/20260726-164432-section3_img.webp'),(2,'Panoráma Liget Vendégház','A Panoráma Liget Vendégház közvetlenül a vízpart mellett található, ahol a reggeli kávé mellé lenyűgöző kilátás társul. Ideális választás családoknak, pároknak és baráti társaságoknak is.\r\n\r\nSaját stég, hangulatos terasz és modern felszereltség biztosítja a tökéletes pihenést. A környék számos programot és élményszerzési lehetőséget kínál.','Balaton a javából','Kikapcsolódás mesterfokon','A Panoráma Liget Vendégház egész évben kiváló választás mindazok számára, akik szeretnének kiszakadni a mindennapok rohanásából, és egy nyugodt, természetközeli környezetben feltöltődni. \r\n\r\nA modern, igényesen kialakított szálláshely minden kényelmi szempontot figyelembe véve lett megtervezve, hogy a vendégek valóban otthon érezzék magukat az itt töltött idő alatt. A tágas, világos terek, a jól felszerelt helyiségek és a barátságos hangulat hozzájárulnak ahhoz, hogy a pihenés zavartalan és élvezetes legyen.','Fedezze fel a Balaton-felvidék élményeit','A vendégház kiváló kiindulópont a Balaton és a környék látnivalóinak felfedezéséhez. Nyáron strandolás, vízi sportok, hajókirándulások, szabadtéri rendezvények és fesztiválok várják az ide látogatókat, míg a hűvösebb hónapokban a borászatok, hangulatos pincészetek és gasztronómiai programok kínálnak különleges élményeket.\r\n\r\nA közeli tanösvények, kilátók és erdei túraútvonalak kiváló lehetőséget biztosítanak a természet szerelmeseinek, emellett a Balaton-felvidék bájos települései, történelmi emlékhelyei és panorámás kirándulóhelyei is könnyedén elérhetők. A környék minden évszakban számtalan lehetőséget kínál az aktív kikapcsolódásra és a tartalmas pihenésre.','A kétszintes ház földszintjén található egy nagy méretű konyha-étkező-nappali, 2 hálószoba franciaággyal, és egy fürdőszoba zuhanyzóval, káddal és WC-vel.\r\nAz emeleten 2 háló, az egyikben franciaágy a másikban kihúzható kétszemélyes kanapé (pótágy) és egy WC található. Az emeleti szobák légkondicionáltak.\r\nMaximum 8 fő befogadására alkalmas!\r\n\r\n- mosogatógép\r\n- kávéfőző \r\n- kenyérpirító \r\n- mikró, főzőlap, villanysütő, vasaló, botmixer, robotgép\r\n- ingyenes Wifi + Tv + Netflix\r\n- grill\r\n- függőágy, társasjátékok és tollas\r\n- kis árnyékos kert\r\n- udvari és ház előtti parkolási lehetőség\r\n\r\nA legközelebbi élelmiszerbolt és étterem 300 méterre fekszik. Egy kisebb szabadstrand 500m, amely strandröplabda pályával, játszótérrel szabadtéri tornapályával felszeret. A Balatonfenyvesi nagy strand kb 2 km távolságra található. ',64900.00,74900.00,8500.00,'Az érkezés 10:00 óra után lehetséges. \r\nKijelentkezéskor pedig kérjük 14:00 óráig elhagyni a szállást.\r\n\r\nA foglalási naptárban az érkezés és a távozás napja is teljes foglalási napnak számít. A távozás napján a ház takarítása miatt új vendég érkezése nem lehetséges.\r\n\r\nA foglalási árak az egész házra értendőek éjszakánként és feltüntetett napoknak megfelelően!\r\n\r\nA házba történő foglalás minimum foglalási ideje 2 éjszaka!\r\nAmennyiben van olyan olyan hely a foglalási naptárban, ahová már csak 1 éjszaka foglalható, azt telefonon vagy e-mailben lehetőség van lefoglalni. \r\n\r\nKisállatokat sajnos nem tudunk fogadni.\r\n\r\nMegértésüket előre is köszönjük!','2026-06-02 17:54:24','2026-10-09 13:56:58','assets/house2/1785077450_index_index_img.webp','assets/house2/20260726-164703-title_img.webp','assets/house2/20260726-164703-section1_img.webp','assets/house2/20260726-164703-section2_img.jpg','assets/house2/20260726-164703-section3_img.webp');
/*!40000 ALTER TABLE `houses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `images`
--

DROP TABLE IF EXISTS `images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `house_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `house_id` (`house_id`),
  CONSTRAINT `images_ibfk_1` FOREIGN KEY (`house_id`) REFERENCES `houses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `images`
--

LOCK TABLES `images` WRITE;
/*!40000 ALTER TABLE `images` DISABLE KEYS */;
INSERT INTO `images` VALUES (45,1,'assets/house1/1784919796_g1.webp'),(46,1,'assets/house1/1784919801_g2.webp'),(47,1,'assets/house1/1784919806_g3.webp'),(48,1,'assets/house1/1784919811_g4.webp'),(49,1,'assets/house1/1784919816_g5.webp'),(50,1,'assets/house1/1784919821_g6.webp'),(51,1,'assets/house1/1784919825_g7.webp'),(52,1,'assets/house1/1784919831_g8.webp'),(53,1,'assets/house1/1784919836_g9.webp'),(54,1,'assets/house1/1784919841_g10.webp'),(55,1,'assets/house1/1784919846_g11.webp'),(56,1,'assets/house1/1784919851_g12.webp'),(57,1,'assets/house1/1784919857_g13.webp'),(58,1,'assets/house1/1784919862_g14.webp'),(59,1,'assets/house1/1784919867_g15.webp'),(60,2,'assets/house2/1784920348_g1.webp'),(61,2,'assets/house2/1784920351_g2.webp'),(62,2,'assets/house2/1784920355_g3.webp'),(63,2,'assets/house2/1784920363_g4.jpg'),(64,2,'assets/house2/1784920368_g5.jpg'),(65,2,'assets/house2/1784920373_g6.jpg'),(66,2,'assets/house2/1784920379_g7.jpg'),(67,2,'assets/house2/1784920383_g8.jpg'),(68,2,'assets/house2/1784920389_g9.jpg'),(69,2,'assets/house2/1791553670_15832687.webp'),(70,2,'assets/house2/1791553828_14222210.webp'),(72,2,'assets/house2/1791553853_14224476.webp'),(73,2,'assets/house2/1791553866_14224478.webp'),(74,2,'assets/house2/1791553878_14224521.webp'),(75,2,'assets/house2/1791553889_14224522.webp'),(76,2,'assets/house2/1791553900_15098835.webp'),(77,2,'assets/house2/1791553907_15098836.webp'),(79,2,'assets/house2/1791553932_15832695.webp');
/*!40000 ALTER TABLE `images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peak_periods`
--

DROP TABLE IF EXISTS `peak_periods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `peak_periods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `house_id` int(11) NOT NULL,
  `start_month` int(11) NOT NULL,
  `start_day` int(11) NOT NULL,
  `end_month` int(11) NOT NULL,
  `end_day` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `house_id` (`house_id`),
  CONSTRAINT `peak_periods_ibfk_1` FOREIGN KEY (`house_id`) REFERENCES `houses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peak_periods`
--

LOCK TABLES `peak_periods` WRITE;
/*!40000 ALTER TABLE `peak_periods` DISABLE KEYS */;
INSERT INTO `peak_periods` VALUES (34,1,1,10,1,31),(35,1,4,3,4,6),(37,1,6,15,8,31),(38,1,10,23,11,1),(39,1,12,19,1,3),(40,2,4,3,4,6),(41,2,5,1,5,3),(42,2,6,1,9,15),(43,2,10,23,10,25),(44,2,12,19,1,3);
/*!40000 ALTER TABLE `peak_periods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'viktoriamolnar2005@gmail.com','$2y$10$oPlADKlb8yxqh0VMamrb9eKPbMVm1/nwSqqozF7OlxBAuqLx7vOW6','Admin','Super','2026-05-25 11:29:11',NULL,NULL);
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

-- Dump completed on 2026-12-01 20:25:54
