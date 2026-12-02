CREATE DATABASE `comp1841_w5` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `comp1841_w5`;
CREATE TABLE joke (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    joketext TEXT NOT NULL, jokedate DATE NOT NULL
) ENGINE=InnoDB;
INSERT INTO joke (id,joketext,jokedate) VALUES
(1,'Why did the chicken cross the road? To get to the other\r\n? side!','2024-04-01'),
(2,'Why did the chicken cross the road? To get to the other side!','2024-04-01'),
(3,'Why did the chicken cross the road? To get to the other\r\n? side!','2024-04-01'),
(4,'Knock-knock! Who''s there? Boo! "Boo" who? Don''t cry; it''s only a\r\n? joke!','2024-04-01');
