-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 28, 2026 lúc 08:25 AM
-- Phiên bản máy phục vụ: 10.11.16-MariaDB
-- Phiên bản PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Cơ sở dữ liệu: `comp1841_forum`
--
CREATE DATABASE IF NOT EXISTS `comp1841_forum` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `comp1841_forum`;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `answer`
--

CREATE TABLE `answer` (
  `id` int(11) NOT NULL,
  `jokeid` int(11) NOT NULL,
  `authorid` int(11) NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `answer`
--

INSERT INTO `answer` (`id`, `jokeid`, `authorid`, `body`, `created_at`) VALUES
(1, 1, 2, 'The text can repeat. The primary key lets the edit form load one specific record.', '2026-11-25 02:00:00'),
(2, 3, 1, 'Use the ID for the option value and print the name between the option tags.', '2026-11-27 03:00:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `author`
--

CREATE TABLE `author` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `author`
--

INSERT INTO `author` (`id`, `name`, `email`) VALUES
(1, 'Mai Tran', 'mai@example.test'),
(2, 'Sam Patel', 'sam@example.test'),
(3, 'Linh Nguyen', 'linh@example.test');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `categoryName` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `category`
--

INSERT INTO `category` (`id`, `categoryName`) VALUES
(1, 'PHP & templates'),
(2, 'Relational databases'),
(3, 'Web forms');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `forum_image`
--

CREATE TABLE `forum_image` (
  `id` int(11) NOT NULL,
  `label` varchar(90) NOT NULL,
  `filename` varchar(100) NOT NULL,
  `alt` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `forum_image`
--

INSERT INTO `forum_image` (`id`, `label`, `filename`, `alt`) VALUES
(1, 'PDO query', 'pdo-query.png', 'PHP code selecting id and joketext from the joke table.'),
(2, 'Author join', 'author-join.png', 'SQL joins the joke and author tables using the author ID.'),
(3, 'Form options', 'form-options.png', 'PHP loops over authors to render one HTML option per author.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `joke`
--

CREATE TABLE `joke` (
  `id` int(11) NOT NULL,
  `joketext` text NOT NULL,
  `jokedate` date NOT NULL,
  `authorid` int(11) NOT NULL,
  `categoryid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `joke`
--

INSERT INTO `joke` (`id`, `joketext`, `jokedate`, `authorid`, `categoryid`) VALUES
(1, 'Why does the query need to select the ID?', '2026-11-24', 1, 1),
(2, 'How does the author ID connect two tables?', '2026-11-25', 2, 2),
(3, 'How can a dropdown show names but submit IDs?', '2026-11-26', 3, 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `question_detail`
--

CREATE TABLE `question_detail` (
  `jokeid` int(11) NOT NULL,
  `body` text NOT NULL,
  `image_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `question_detail`
--

INSERT INTO `question_detail` (`jokeid`, `body`, `image_id`) VALUES
(1, 'I can display the joke text. Why does the edit link also need the ID in the SELECT statement?', 1),
(2, 'My joke table stores authorid, but I want to show each author by name. What does the JOIN match?', 2),
(3, 'I want students to see a name in the list while the database stores a numeric foreign key. Which value should each option contain?', 3);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jokeid` (`jokeid`),
  ADD KEY `authorid` (`authorid`);

--
-- Chỉ mục cho bảng `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `forum_image`
--
ALTER TABLE `forum_image`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `filename` (`filename`);

--
-- Chỉ mục cho bảng `joke`
--
ALTER TABLE `joke`
  ADD PRIMARY KEY (`id`),
  ADD KEY `authorid` (`authorid`),
  ADD KEY `categoryid` (`categoryid`);

--
-- Chỉ mục cho bảng `question_detail`
--
ALTER TABLE `question_detail`
  ADD PRIMARY KEY (`jokeid`),
  ADD KEY `image_id` (`image_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `answer`
--
ALTER TABLE `answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `author`
--
ALTER TABLE `author`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `forum_image`
--
ALTER TABLE `forum_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `joke`
--
ALTER TABLE `joke`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `answer`
--
ALTER TABLE `answer`
  ADD CONSTRAINT `answer_ibfk_1` FOREIGN KEY (`jokeid`) REFERENCES `joke` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `answer_ibfk_2` FOREIGN KEY (`authorid`) REFERENCES `author` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `joke`
--
ALTER TABLE `joke`
  ADD CONSTRAINT `joke_ibfk_1` FOREIGN KEY (`authorid`) REFERENCES `author` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `joke_ibfk_2` FOREIGN KEY (`categoryid`) REFERENCES `category` (`id`);

--
-- Ràng buộc cho bảng `question_detail`
--
ALTER TABLE `question_detail`
  ADD CONSTRAINT `question_detail_ibfk_1` FOREIGN KEY (`jokeid`) REFERENCES `joke` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `question_detail_ibfk_2` FOREIGN KEY (`image_id`) REFERENCES `forum_image` (`id`) ON DELETE SET NULL;
COMMIT;
