-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0:3306
-- Время создания: Фев 22 2026 г., 22:55
-- Версия сервера: 8.0.43
-- Версия PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `Pawsy`
--

-- --------------------------------------------------------

--
-- Структура таблицы `admin_Info`
--

CREATE TABLE `admin_Info` (
  `id` int NOT NULL,
  `user_login` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `role_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `admin_Info`
--

INSERT INTO `admin_Info` (`id`, `user_login`, `password`, `role_id`) VALUES
(4, 'PawsyAdmin', '$2y$10$aG93ydnbymhHkLAVSojeT.OPvk5L5vH2ers4ec9RxxBBUCqQ5aTgW', 1),
(5, 'PawsyAdmin', '$2y$10$62H9IVSVTTTNmc8pRMJljOcecDJ5hTZZJWhmX8L1iwtaIEXuN2Lgm', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `application_Info`
--

CREATE TABLE `application_Info` (
  `id` int NOT NULL,
  `user_surname` text NOT NULL,
  `user_name` text NOT NULL,
  `user_phonenumber` text NOT NULL,
  `user_e-mail` text NOT NULL,
  `photographer_id` int NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `service_id` int NOT NULL,
  `status_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `application_Info`
--

INSERT INTO `application_Info` (`id`, `user_surname`, `user_name`, `user_phonenumber`, `user_e-mail`, `photographer_id`, `date`, `time`, `service_id`, `status_id`) VALUES
(1, 'Казанцева', 'Вика', '89538043192', 'marina.kazsntseva@gmail.com', 2, '2026-01-11', '12:00:00', 2, 4),
(2, 'Беляков', 'Арсений', '89138684595', 'belykov90@gmail.com', 4, '2026-01-18', '08:00:00', 4, 3),
(3, 'Феденева', 'Лилия', '89532833154', 'panin.12li@gmail.com', 3, '2026-01-30', '19:00:00', 1, 4),
(4, 'Маркова', 'Анастасия', '89234523876', 'markova90@gmail.com', 1, '2026-02-22', '15:00:00', 1, 2),
(5, 'Якушева', 'Виолета', '89236451285', 'aykusheva.v@gmail.com', 2, '2026-02-18', '15:00:00', 4, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `gallery_images`
--

CREATE TABLE `gallery_images` (
  `id` int NOT NULL,
  `file_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `gallery_images`
--

INSERT INTO `gallery_images` (`id`, `file_name`) VALUES
(120, 'src/img/gallery/gal_1771063212_33f881.jpg'),
(121, 'src/img/gallery/gal_1771063224_b22ee1.jpg'),
(122, 'src/img/gallery/gal_1771063292_f5421e.jpg'),
(132, 'src/img/gallery/gal_1771405478_8287e9.jpg'),
(146, 'src/img/gallery/gal_1771650573_cc751d.jpg'),
(150, 'src/img/gallery/gal_1771651333_8c8635.jpg'),
(151, 'src/img/gallery/gal_1771651402_63eff0.jpg'),
(154, 'src/img/gallery/gal_1771651635_c6971e.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `photographer_info`
--

CREATE TABLE `photographer_info` (
  `id` int NOT NULL,
  `photographer_surname` text NOT NULL,
  `photographer_name` text NOT NULL,
  `role_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `photographer_info`
--

INSERT INTO `photographer_info` (`id`, `photographer_surname`, `photographer_name`, `role_id`) VALUES
(1, 'Панкратова', 'мария', 2),
(2, 'Каплина', 'София', 2),
(3, 'Смольников', 'Иван', 2),
(4, 'Сулимова', 'Алина', 2);

-- --------------------------------------------------------

--
-- Структура таблицы `role_info`
--

CREATE TABLE `role_info` (
  `id` int NOT NULL,
  `role_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `role_info`
--

INSERT INTO `role_info` (`id`, `role_name`) VALUES
(1, 'Администратор'),
(2, 'Фотограф');

-- --------------------------------------------------------

--
-- Структура таблицы `service_info`
--

CREATE TABLE `service_info` (
  `id` int NOT NULL,
  `image_url` text NOT NULL,
  `service_name` text NOT NULL,
  `time` text NOT NULL,
  `description` text NOT NULL,
  `quantity` text NOT NULL,
  `price` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `service_info`
--

INSERT INTO `service_info` (`id`, `image_url`, `service_name`, `time`, `description`, `quantity`, `price`) VALUES
(1, 'src/img/service1.png', 'Общая съемка с питомцем', '40 мин', 'Естественные и живые кадры вашего питомца в студии. Подходит для любых пород и характеров, помогает показать уникальность каждого пушистика.', '15 обработанных фото в цифровом формате.', 3000),
(2, 'src/img/service3.png', 'Портретная съёмка в студии', '1 час', 'Студийные портреты с использованием профессионального освещения и фонов. Идеально для создания выразительных и эмоциональных снимков.', '20 обработанных фото  в цифровом формате.', 4500),
(3, 'src/img/service2.png', 'Тематические и праздничные сессии', '1,5 часа', 'Съемки, приуроченные к праздникам и особым событиям \r\n(Новый год, День рождения питомца, Хэллоуин и др.) с реквизитом и декорациями.', '30 обработанных фото в цифровом формате.', 5000),
(4, 'src/img/699056703f276.jpg', 'Выездные локации и пикниковые съемки', '2 часа', 'Фотосессии на свежем воздухе в парках или на природе, включающие динамичные и уютные кадры с элементами пикника, чтобы передать естественные эмоции и атмосферу.', '30 обработанных фото в цифровом формате.', 6000);

-- --------------------------------------------------------

--
-- Структура таблицы `status_info`
--

CREATE TABLE `status_info` (
  `id` int NOT NULL,
  `status_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `status_info`
--

INSERT INTO `status_info` (`id`, `status_name`) VALUES
(1, 'Новая'),
(2, 'Подтверждена'),
(3, 'Отменена'),
(4, 'Выполнена');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `admin_Info`
--
ALTER TABLE `admin_Info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`);

--
-- Индексы таблицы `application_Info`
--
ALTER TABLE `application_Info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `photographer_id` (`photographer_id`),
  ADD KEY `application_info_ibfk_2` (`status_id`);

--
-- Индексы таблицы `gallery_images`
--
ALTER TABLE `gallery_images`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `photographer_info`
--
ALTER TABLE `photographer_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`);

--
-- Индексы таблицы `role_info`
--
ALTER TABLE `role_info`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `service_info`
--
ALTER TABLE `service_info`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `status_info`
--
ALTER TABLE `status_info`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `admin_Info`
--
ALTER TABLE `admin_Info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `application_Info`
--
ALTER TABLE `application_Info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT для таблицы `gallery_images`
--
ALTER TABLE `gallery_images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=174;

--
-- AUTO_INCREMENT для таблицы `photographer_info`
--
ALTER TABLE `photographer_info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `role_info`
--
ALTER TABLE `role_info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `service_info`
--
ALTER TABLE `service_info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT для таблицы `status_info`
--
ALTER TABLE `status_info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `admin_Info`
--
ALTER TABLE `admin_Info`
  ADD CONSTRAINT `admin_info_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role_info` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `application_Info`
--
ALTER TABLE `application_Info`
  ADD CONSTRAINT `application_info_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `service_info` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `application_info_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `status_info` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `application_info_ibfk_3` FOREIGN KEY (`photographer_id`) REFERENCES `photographer_info` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `photographer_info`
--
ALTER TABLE `photographer_info`
  ADD CONSTRAINT `photographer_info_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role_info` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
