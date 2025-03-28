/*
SQLyog Community
MySQL - 8.0.31 : Database - resource_booking
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*Table structure for table `bookings` */

DROP TABLE IF EXISTS `bookings`;

CREATE TABLE `bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `resource_id` int NOT NULL,
  `date_from` datetime NOT NULL,
  `date_to` datetime NOT NULL,
  `price` float NOT NULL,
  PRIMARY KEY (`booking_id`),
  KEY `user_id` (`user_id`),
  KEY `resource_id` (`resource_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`resource_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

/*Data for the table `bookings` */

insert  into `bookings`(`booking_id`,`user_id`,`resource_id`,`date_from`,`date_to`,`price`) values 
(13,1,2,'2025-03-04 00:00:00','2025-03-04 03:00:00',1),
(16,3,2,'2025-02-27 15:19:32','2025-02-27 15:19:34',10.1),
(18,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(19,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(20,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(21,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(22,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(23,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(24,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(25,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(26,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(27,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(28,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(29,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(30,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(31,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(32,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(33,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(34,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(35,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(36,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(37,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(38,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(39,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(40,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(41,1,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(43,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(44,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(45,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(46,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(47,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(48,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(49,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(50,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(51,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(52,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(53,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(54,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(55,3,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(83,1,2,'2025-03-13 10:32:00','2025-03-13 11:32:00',15.1);

/*Table structure for table `resources` */

DROP TABLE IF EXISTS `resources`;

CREATE TABLE `resources` (
  `resource_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb3_swedish_ci NOT NULL,
  `description` text COLLATE utf8mb3_swedish_ci,
  `price` float NOT NULL,
  `min_booking_time` time NOT NULL,
  `max_booking_time` time NOT NULL,
  `booking_interval` time NOT NULL,
  `booking_limit` int DEFAULT NULL,
  `color` char(7) COLLATE utf8mb3_swedish_ci NOT NULL,
  PRIMARY KEY (`resource_id`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

/*Data for the table `resources` */

insert  into `resources`(`resource_id`,`name`,`description`,`price`,`min_booking_time`,`max_booking_time`,`booking_interval`,`booking_limit`,`color`) values 
(2,'bastu','Ät veden!',15.1,'00:30:00','03:00:00','00:15:00',1,''),
(3,'bastu','Ät veden!',15.1,'00:30:00','03:00:00','00:15:00',1,''),
(7,'Vedhus','Ät veden!',15.1,'00:30:00','03:00:00','00:15:00',NULL,''),
(9,'Vedhus','Ät veden!',15.1,'00:30:00','99:59:00','00:15:00',NULL,''),
(10,'Vedhus','Ät veden!',15,'00:30:00','99:59:00','00:15:00',NULL,''),
(11,'Vedhus','Ät veden!',30,'00:30:00','99:59:00','00:15:00',NULL,''),
(12,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',NULL,''),
(13,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:30:00',NULL,''),
(14,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:30:00',NULL,''),
(15,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',NULL,''),
(16,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',NULL,''),
(17,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',1,''),
(18,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',-1,''),
(19,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',-1,''),
(20,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',1,''),
(21,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',NULL,''),
(22,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',NULL,''),
(23,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',5,''),
(24,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',5,''),
(25,'Vedhus','Ät veden!',30,'00:30:00','00:30:00','00:15:00',5,''),
(26,'Tvätsstuga','Tvätta efter du är färdig!',30,'00:30:00','02:00:00','00:15:00',6,'#FF44FF'),
(27,'Tvätsstuga',NULL,30,'00:30:00','02:00:00','00:15:00',6,'#FF44FF'),
(28,'Tvätsstuga','Tvätta efter du är färdig!',30,'00:30:00','02:00:00','00:15:00',6,'#FF44FF'),
(29,'Tvätsstuga','Tvätta efter du är färdig!',30,'00:30:00','02:00:00','00:15:00',NULL,'#FF44FF'),
(31,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(32,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(33,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(34,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(35,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(36,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(37,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(38,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(39,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(40,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(41,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(42,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(43,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(44,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(45,'Bastu 25',NULL,0,'00:15:00','00:15:00','00:05:00',NULL,'#FF1133'),
(46,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:10:00',NULL,'#FF1133'),
(47,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:10:00',NULL,'#FF1133'),
(48,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',1,'#FF1133'),
(49,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',1,'#8A2BE2'),
(50,'Bastu 26',NULL,1.05,'02:00:00','03:00:00','00:05:00',1,'#3357FF'),
(51,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',1,'#FFB6C1'),
(52,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',1,'#FF1493'),
(53,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',1,'#2E8B57'),
(54,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',NULL,'#33FF57'),
(55,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',NULL,'#8A2BE2'),
(56,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',NULL,'#33FF57'),
(57,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',NULL,'#FF33A1'),
(58,'Bastu 25',NULL,0,'00:30:00','01:00:00','00:05:00',NULL,'#00FFFF');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `firstname` varchar(25) COLLATE utf8mb3_swedish_ci DEFAULT NULL,
  `lastname` varchar(25) COLLATE utf8mb3_swedish_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb3_swedish_ci NOT NULL,
  `role` enum('user','kiosk','administrator') CHARACTER SET utf8mb3 COLLATE utf8mb3_swedish_ci NOT NULL,
  `apartment` varchar(50) COLLATE utf8mb3_swedish_ci DEFAULT NULL,
  `password_hash` varchar(255) COLLATE utf8mb3_swedish_ci NOT NULL,
  `is_password_temporary` tinyint(1) NOT NULL DEFAULT '1',
  `refresh_token` varchar(255) COLLATE utf8mb3_swedish_ci NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

/*Data for the table `users` */

insert  into `users`(`user_id`,`firstname`,`lastname`,`email`,`role`,`apartment`,`password_hash`,`is_password_temporary`,`refresh_token`) values 
(1,'Eric','Häggblom','eric.haggblom@gmail.com','administrator',NULL,'$2y$10$faqBBgYEu9aCRV1ezZRE8.Qno1KvZ.AVEQOpTjBbjExjj6DKo/wLO',0,'eyJ0eXAiOiJKV1QiLCJhbGciOiJub25lIn0ueyJ1c2VySWQiOjEsImlzcyI6ImxvY2FsaG9zdCIsImlhdCI6MTc0MjIxMTM0MywiZXhwIjoxNzQ0ODAzMzQzfQ=='),
(3,'Test','User','test.user@mail.com','user','west 33','12345',0,'12345'),
(4,'Walle','Nilsson','walle.nillson@mail.com','user','Werb 33','$2y$10$dXpcV/1qYHqXejdLYqmvLOHoBlMIfa5d5uwVEqtOHu.kRoe36hLJq',1,''),
(6,'Eric','Häggblom','eric.eric@gmail.com','kiosk','','$2y$10$dfrjtAvrDvCq5balhR6KSOlF90/oRQMCLfgWpYTa6opPxmQvMO7c.',1,''),
(7,'Eric','Häggblom','eric@gmail.com','user','Werb 33','$2y$10$6lLzMZZBjYbs49njUCRAkeUoRxXOeI0rRL7rmPZrDKyspIQfdL8zG',0,''),
(9,'Eric','Häggblom','eric@mal.com','user','Werb 33','$2y$10$tNjQNnjPcRaOj/y00MmysONLRTbks2ae/8FmGXaAr10dcJPLhvzL.',1,''),
(11,'Eric','Häggblom','eric@ml.com','user','Werb 33','$2y$10$eNpfLuja2yv8zbY2.uIa9OJCZm4e1l36xDcK/qCELtn2x4KhJdssq',1,''),
(12,NULL,NULL,'kiosk@kiosk.kiosk','kiosk',NULL,'$2y$10$p0YqWHR5hMADq7rQlnUE7epFje17ToK1yELK5RLYaiqb0Q9LXPmR6',1,'eyJ0eXAiOiJKV1QiLCJhbGciOiJub25lIn0ueyJ1c2VySWQiOjEyLCJpc3MiOiJsb2NhbGhvc3QiLCJpYXQiOjE3NDE4OTUwNzIsImV4cCI6MTc0NDQ4NzA3Mn0=');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
