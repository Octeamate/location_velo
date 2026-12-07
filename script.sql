-- Active: 1772526259666@@127.0.0.1@3306@reservation_velo
CREATE DATABASE IF NOT EXISTS reservation_velo;
USE reservation_velo;

DROP DATABASE reservation_velo;

-- user Jean Dupont; Login = 123456; Mot de passe : test123;
-- Admin : Mot de passe : Velo2026!  user : 987654

CREATE TABLE `users`(
   `user_id` INT AUTO_INCREMENT,
   `firstname` VARCHAR(255) NOT NULL,
   `lastname` VARCHAR(255) NOT NULL,
   `login` INT NOT NULL,
   `password` VARCHAR(255),
   PRIMARY KEY(`user_id`),
   UNIQUE(`login`)
);

-- Commande qui attribue le rôle employee aux utilisateurs déjà présents
ALTER TABLE users
ADD role ENUM('admin', 'employee') NOT NULL DEFAULT 'employee';

CREATE TABLE `bikes`(
   `bike_id` INT AUTO_INCREMENT,
   `registration_number` VARCHAR(50) NOT NULL,
   `availability` BOOLEAN,
   `photo` VARCHAR(255),    
   PRIMARY KEY(`bike_id`)
);

CREATE TABLE reservations (
   `user_id` INT,
   `bike_id` INT,
   `res_num` INT,
   `res_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
   `start_date` DATETIME NOT NULL,
   `end_date` DATETIME NOT NULL,
   status ENUM('pending', 'accepted', 'rejected') NOT NULL DEFAULT 'pending',
   PRIMARY KEY(`user_id`, `bike_id`),
   UNIQUE(`res_num`),
   FOREIGN KEY(`user_id`) REFERENCES `users`(`user_id`),
   FOREIGN KEY(`bike_id`) REFERENCES `bikes`(`bike_id`)
);
