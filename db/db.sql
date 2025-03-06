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
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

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
(56,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(57,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(58,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(59,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(60,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(61,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(62,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(63,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(64,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(65,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(66,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(67,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(68,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(69,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(70,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(71,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(72,5,2,'2024-02-17 23:00:00','2024-02-17 23:59:00',15.1),
(73,5,2,'2024-03-02 00:00:00','2024-03-03 14:00:00',15.1),
(74,5,2,'2025-03-02 00:00:00','2025-03-03 14:00:00',15.1),
(75,5,4,'2025-03-02 00:00:00','2025-03-03 14:00:00',15.1),
(76,1,4,'2025-03-01 22:01:00','2025-03-01 23:01:00',15.1),
(79,1,4,'2025-03-04 00:30:00','2025-03-04 01:00:00',15.1),
(80,1,4,'2025-03-04 02:30:00','2025-03-04 03:00:00',15.1);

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
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

/*Data for the table `resources` */

insert  into `resources`(`resource_id`,`name`,`description`,`price`,`min_booking_time`,`max_booking_time`,`booking_interval`,`booking_limit`,`color`) values 
(2,'bastu','Ät veden!',15.1,'00:30:00','03:00:00','00:15:00',1,''),
(3,'bastu','Ät veden!',15.1,'00:30:00','03:00:00','00:15:00',1,''),
(4,'Vedhus','Ät veden!',15.1,'00:30:00','03:00:00','00:15:00',4,''),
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
(26,'Tvätsstuga','Tvätta efter du är färdig!',30,'00:30:00','02:00:00','00:15:00',6,'#FF44FF');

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

/*Data for the table `users` */

insert  into `users`(`user_id`,`firstname`,`lastname`,`email`,`role`,`apartment`,`password_hash`,`is_password_temporary`,`refresh_token`) values 
(1,'Eric','Häggblom','eric.haggblom@gmail.com','administrator',NULL,'$2y$10$tNjQNnjPcRaOj/y00MmysONLRTbks2ae/8FmGXaAr10dcJPLhvzL.',0,'eyJ0eXAiOiJKV1QiLCJhbGciOiJub25lIn0ueyJ1c2VySWQiOjEsImlzcyI6ImxvY2FsaG9zdCIsImlhdCI6MTc0MDYzNzYxNiwiZXhwIjoxNzQzMjI5NjE2fQ=='),
(3,'Test','User','test.user@mail.com','user','west 33','12345',0,'12345'),
(4,'Walle','Nilsson','walle.nillson@mail.com','user','Werb 33','$2y$10$dXpcV/1qYHqXejdLYqmvLOHoBlMIfa5d5uwVEqtOHu.kRoe36hLJq',1,''),
(5,'Eric','Häggblom','eric@eric.eric','user','','$2y$10$T3IOkyHk6hV4hu5o3aN3rOYwQ8uo6Z63BRtTyLy.b9FZ/tErPgr1e',1,''),
(6,'Eric','Häggblom','eric.eric@gmail.com','kiosk','','$2y$10$dfrjtAvrDvCq5balhR6KSOlF90/oRQMCLfgWpYTa6opPxmQvMO7c.',1,''),
(7,'Eric','Häggblom','eric@gmail.com','user','Werb 33','$2y$10$6IkfhPrjgurD9yqkNp0.puRYTG1ETWG2hodpnx34p1u7fIEHHUnoW',1,''),
(9,'Eric','Häggblom','eric@mal.com','user','Werb 33','$2y$10$tNjQNnjPcRaOj/y00MmysONLRTbks2ae/8FmGXaAr10dcJPLhvzL.',1,'');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
