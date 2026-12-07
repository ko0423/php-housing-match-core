-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主機： localhost
-- 產生時間： 2026 年 11 月 29 日 13:21
-- 伺服器版本： 10.4.28-MariaDB
-- PHP 版本： 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `rental_system`
--

-- --------------------------------------------------------

--
-- 資料表結構 `rental_applications`
--

CREATE TABLE `rental_applications` (
  `application_id` int(11) NOT NULL,
  `house_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `id_number` varchar(20) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `job` varchar(50) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `income` varchar(20) DEFAULT NULL,
  `guarantor` varchar(20) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `rent_period` varchar(20) DEFAULT NULL,
  `people` int(11) DEFAULT 1,
  `pet` varchar(10) DEFAULT NULL,
  `cook` varchar(10) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `apply_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `rental_applications`
--

INSERT INTO `rental_applications` (`application_id`, `house_id`, `name`, `gender`, `birthday`, `id_number`, `phone`, `email`, `job`, `company`, `income`, `guarantor`, `start_date`, `rent_period`, `people`, `pet`, `cook`, `note`, `apply_date`) VALUES
(1, 1, '王小美', '女', '2003-06-05', 'A223456781', '0912-345-001', 'user1@example.com', '服務員', '範例餐廳', '2-4萬', '不需要', '2026-09-15', '一年', 1, '否', '否', '', '2026-09-15 03:08:17'),
(2, 1, '李小明', '男', '2005-03-10', 'A123456782', '0912-345-002', 'user2@example.com', '學生', '', '2萬以下', '不需要', '2026-09-17', '一年', 1, '否', '否', '', '2026-09-16 04:49:53'),
(3, 1, '林小華', '女', '2005-09-09', 'A223456783', '0912-345-003', 'user3@example.com', '學生', '', '2萬以下', '不需要', '2026-09-25', '一年', 1, '否', '否', '', '2026-09-16 04:56:44'),
(4, 1, '張大同', '男', '2004-12-01', 'A123456784', '0912-345-004', 'user4@example.com', '學生', '', '2萬以下', '不需要', '2026-09-10', '一年', 1, '否', '否', '', '2026-09-16 05:02:31'),
(5, 1, '陳志明', '男', '2004-07-21', 'A123456785', '0912-345-005', 'user5@example.com', '學生', '', '2萬以下', '不需要', '2026-09-10', '一年', 1, '否', '否', '', '2026-09-16 05:22:45'),
(6, 1, '黃建宏', '男', '2005-01-15', 'A123456786', '0912-345-006', 'user6@example.com', '學生', '', '2萬以下', '不需要', '2026-09-10', '一年', 1, '否', '否', '', '2026-09-16 05:44:30'),
(7, 1, '吳家豪', '男', '2004-10-30', 'A123456787', '0912-345-007', 'user7@example.com', '學生', '', '2萬以下', '不需要', '2026-09-10', '一年', 1, '否', '否', '', '2026-11-29 11:36:45');

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `rental_applications`
--
ALTER TABLE `rental_applications`
  ADD PRIMARY KEY (`application_id`);

--
-- 在傾印的資料表使用自動遞增(AUTO_INCREMENT)
--

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `rental_applications`
--
ALTER TABLE `rental_applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
