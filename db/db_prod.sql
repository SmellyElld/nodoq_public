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
) ENGINE=InnoDB AUTO_INCREMENT=328 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

/*Table structure for table `resources` */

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
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

/*Table structure for table `users` */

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
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_swedish_ci;

INSERT INTO `users` (email, role, password_hash, is_password_temporary ,refresh_token) VALUES 
('kiosk@kiosk.kiosk', 'kiosk', '', 0, ''),
('default@admin.com','administrator','$2y$10$faqBBgYEu9aCRV1ezZRE8.Qno1KvZ.AVEQOpTjBbjExjj6DKo/wLO', 1, '');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;