CREATE DATABASE `comp1841_w8` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `comp1841_w8`;
CREATE TABLE author (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL
) ENGINE=InnoDB;
INSERT INTO author (id,name,email) VALUES (1,'Alex','alex@example.test'), (2,'Minh','minh@example.test');
CREATE TABLE category (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    categoryName VARCHAR(120) NOT NULL
) ENGINE=InnoDB;
INSERT INTO category (id,categoryName) VALUES (1,'Animal jokes'), (2,'Knock-knock jokes');
CREATE TABLE joke (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    joketext TEXT NOT NULL, jokedate DATE NOT NULL,
    authorid INT NOT NULL,
    FOREIGN KEY (authorid) REFERENCES author(id) ON DELETE CASCADE,
    categoryid INT NOT NULL,
    FOREIGN KEY (categoryid) REFERENCES category(id) ON DELETE RESTRICT
) ENGINE=InnoDB;
INSERT INTO joke (id,joketext,jokedate,authorid,categoryid) VALUES
(1,'Why did the chicken cross the road? To get to the other\r\n? side!','2024-04-01',1,1),
(2,'Why did the chicken cross the road? To get to the other side!','2024-04-01',2,1),
(3,'Why did the chicken cross the road? To get to the other\r\n? side!','2024-04-01',1,1),
(4,'Knock-knock! Who''s there? Boo! "Boo" who? Don''t cry; it''s only a\r\n? joke!','2024-04-01',2,2);
