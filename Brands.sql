-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Апр 26 2026 г., 14:32
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `gadgets-third`
--

-- --------------------------------------------------------

--
-- Структура таблицы `Brands`
--

CREATE TABLE `Brands` (
  `brand_id` int NOT NULL,
  `brand_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `brand_logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `brand_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `Brands`
--

INSERT INTO `Brands` (`brand_id`, `brand_name`, `brand_logo`, `brand_description`, `created_at`) VALUES
(1, 'Xiaomi', NULL, 'Xiaomi - китайская корпорация, производящая электронику и гаджеты под брендами Xiaomi, Redmi, POCO.', '2026-04-26 14:10:28'),
(2, 'Samsung', 'assets/images/brands/samsung.png', 'Samsung - южнокорейский конгломерат, один из крупнейших производителей смартфонов, телевизоров и электроники.', '2026-04-26 14:10:28'),
(3, 'Apple', 'assets/images/brands/apple.png', 'Apple - американская корпорация, производитель iPhone, iPad, Mac, AirPods, Apple Watch и другого премиального оборудования.', '2026-04-26 14:10:28'),
(4, 'Honor', 'assets/images/brands/honor.png', 'Honor - бренд смартфонов и носимых устройств, ранее подразделение Huawei, теперь самостоятельная компания.', '2026-04-26 14:10:28'),
(5, 'Huawei', 'assets/images/brands/huawei.png', 'Huawei - китайская компания, производитель смартфонов, планшетов, умных часов и аудиотехники.', '2026-04-26 14:10:28'),
(6, 'ASUS', 'assets/images/brands/asus.png', 'ASUS - тайваньская компания, известная своими материнскими платами, ноутбуками и игровыми устройствами ROG.', '2026-04-26 14:10:28'),
(7, 'JBL', 'assets/images/brands/jbl.png', 'JBL - американский бренд, специализирующийся на портативных колонках, наушниках и акустических системах.', '2026-04-26 14:10:28'),
(8, 'SVEN', NULL, 'SVEN - финский бренд, производящий компьютерную акустику, клавиатуры, мыши и другие периферийные устройства.', '2026-04-26 14:10:28');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `Brands`
--
ALTER TABLE `Brands`
  ADD PRIMARY KEY (`brand_id`),
  ADD UNIQUE KEY `brand_name` (`brand_name`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `Brands`
--
ALTER TABLE `Brands`
  MODIFY `brand_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
