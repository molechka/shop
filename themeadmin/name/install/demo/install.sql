-- phpMyAdmin SQL Dump
-- version 4.6.4
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Фев 06 2018 г., 21:54
-- Версия сервера: 5.6.37
-- Версия PHP: 5.6.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `admin_contento`
--

-- --------------------------------------------------------

--
-- Структура таблицы `elfinder_files`
--

CREATE TABLE `elfinder_files` (
  `id_file` int(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `min_image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `forms14`
--

CREATE TABLE `forms14` (
  `last_id` int(11) NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `message` text,
  `date_create` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `forms14`
--

INSERT INTO `forms14` (`last_id`, `name`, `email`, `message`, `date_create`) VALUES
(1, 'фывыфв', 'asdad@asdasdasd.com', 'asdasdasd', '2018-02-05'),
(2, 'Осмаков', 'osmakov2009@yandex.ru', 'dewfefefge', '2018-02-05'),
(3, 'gfdb', 'dhbg@fghf.ty', 'bfbng', '2018-02-05');

-- --------------------------------------------------------

--
-- Структура таблицы `pages`
--

CREATE TABLE `pages` (
  `last_id` int(11) NOT NULL,
  `titlepage` varchar(200) DEFAULT NULL,
  `kontentpage` text,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `pages`
--

INSERT INTO `pages` (`last_id`, `titlepage`, `kontentpage`, `sort`, `action`, `enable`) VALUES
(1, 'О ContentO', '<p>ContentO - это современная функциональная система автоматизированной разработки сайтов которая разрабатывалась для работы с контентом любой сложности. Не путайте с CMS. За подробной информацией обращайтесь к официальному сайту, раздел "Документация" <a href="http://contento-cap.ru" target="_blank">contento-cap.ru</a></p>', 1, '', 1),
(2, 'Инструменты', '<ul>\r\n<li><strong>Конструктор</strong> - используйте этот инструмент если Вы не имеете начальных знаний html и css, или если Вам необходимо быстро наполнить сайт эффектным контентом.</li>\r\n<li><strong>Формы</strong> - инструмент позволяет создавать формы связи с необходимыми полями и невероятно просто подключать их к необходимым страницам.</li>\r\n<li><strong>Контент</strong> - создавайте таблицы базы данных для контента необходимой архитектуры. </li>\r\n<li><strong>Блоки</strong> - выводите любой контент в любом месте вашего сайта путем вставки в текст или верстку простой код вида [blok1].</li>\r\n<li><strong>Меню</strong>- создание навигации по сайту.</li>\r\n<li><strong>Настройки сайта</strong> - Работа с основными настройками сайта и вывод блоков главной страницы.</li>\r\n<li><strong>Файловый менеджер</strong> - функциональный файловый менеджер.</li>\r\n<li><strong>SEO</strong> - Инструмент для внутренней оптимизации сайта: ЧПУ, title, description, keywords.</li>\r\n<li><strong>Настройка email</strong> - почтовые настойки.</li>\r\n<li><strong>Администраторы</strong> - назначение дополнительных администраторов и разграничение прав.</li>\r\n<li><strong>Тех. поддержка</strong> - форма быстрой связи с тех. поддержкой.</li>\r\n</ul>', 2, '', 1),
(3, 'Работа с темами', '<p>Одно из преимуществ ContentO заключается в том что вы можете установить и подключить верстку темы оформления без специальной подготовки верстки.</p><p></p><p>Для этого:</p> \r\n<ul>\r\n\r\n<li>Загрузите верстку темы оформления в папку /public_html/themefrontend/template/ и пропишите актуальные пути к стилям и скриптам в файле main.php (/public_html/themefrontend/main.php). При этом файл main.php должен содержать html код Вашей верстки.\r\n</li>\r\n<li>Подключите вывод контента кодом:\r\n<code>&lt;?php echo $this->plugin;?&gt;</code></li>\r\n<li>Подключите вывод тегов: <br></li>\r\n<li>Для создания шаблонов вывода контента и блоков воспользуйтесь подсказками в админ панели</li>\r\n<li><strong>Внимание:</strong> Если вы собираетесь использовать только (или преимущественно) конструктор файл main.php должен содержать только код вывода контента <code>&lt;?php echo $this->plugin;?&gt;</code></li>\r\n</ul>', 3, '', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `slider`
--

CREATE TABLE `slider` (
  `last_id` int(11) NOT NULL,
  `slidertitle` varchar(200) DEFAULT NULL,
  `imgslider` varchar(200) DEFAULT NULL,
  `sliderpromokontent` text,
  `sliderlink` varchar(200) DEFAULT NULL,
  `active` varchar(200) DEFAULT NULL,
  `dataslide` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `slider`
--

INSERT INTO `slider` (`last_id`, `slidertitle`, `imgslider`, `sliderpromokontent`, `sliderlink`, `active`, `dataslide`, `sort`, `action`, `enable`) VALUES
(1, 'Спасибо что выбрали ContentO', '/files/tmpfiles/slider/sl1.jpg', 'Этот слайдер пример того как с помощью ContentO создавать контент любой архитектуры. Можете использовать его в качестве шпаргалки.', '/', 'active', '0', 1, '', 1),
(2, 'От Визитки до Портала с высокой нагрузкой', '/files/tmpfiles/slider/sl2.jpg', 'С ContentO Вы можете начать покорение интернета с сайта визитки и развить его до крупного интернет портала. Главное - Вам не потребуется для этого менять систему управления сайтом!', '/', '', '1', 2, '', 1),
(3, 'Формы, Контент, Блоки, Меню', '/files/tmpfiles/slider/sl3.jpg', 'Используйте эти разделы для создания архитектуры таблиц базы данных для будущего контента прямо из админ-панели и создайте свой уникальный сайт', '/', '', '2', 3, '', 1),
(4, 'Bootstrap 3', '/files/tmpfiles/slider/sl4.jpg', 'Этот демо-шаблон создан на Bootstrap 3. Вы можете легко переопределить стандартные стили. Для этого просто запишите свои в файл style.css. Или установите свою верстку в два простых шага.', '/', '', '3', 4, '', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `__auth__helper`
--

CREATE TABLE `__auth__helper` (
  `id_auth` int(11) NOT NULL,
  `type` varchar(20) DEFAULT NULL,
  `remote_ip` varchar(200) DEFAULT NULL,
  `key_access` varchar(400) DEFAULT NULL,
  `object` blob
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `__auth__helper`
--

INSERT INTO `__auth__helper` (`id_auth`, `type`, `remote_ip`, `key_access`, `object`) VALUES
(21, 'backend', '::1', 'change-me', 0x7b2261646d696e5f69735f726f6f74223a747275652c2261646d696e5f69735f6c6f67696e223a747275652c2261646d696e5f6c6f67696e223a2261646d696e222c2261646d696e5f70617373776f7264223a2261646d696e227d),
(22, 'backend', '93.176.133.176', 'T5sxi03t_ER4f0cAkEdjcRPbE8FilX9Q', 0x7b2261646d696e5f69735f726f6f74223a747275652c2261646d696e5f69735f6c6f67696e223a747275652c2261646d696e5f6c6f67696e223a22636f6e74656e746f61646d696e222c2261646d696e5f70617373776f7264223a22636f6e74656e746f32303138227d),
(23, 'backend', '5.18.241.151', 'GZb2aNiNk-_wyfH0Ouk6wBqudmKcU1La', 0x7b2261646d696e5f69735f726f6f74223a747275652c2261646d696e5f69735f6c6f67696e223a747275652c2261646d696e5f6c6f67696e223a22636f6e74656e746f61646d696e222c2261646d696e5f70617373776f7264223a22636f6e74656e746f32303138227d);

-- --------------------------------------------------------

--
-- Структура таблицы `__object__`
--

CREATE TABLE `__object__` (
  `key` varchar(200) NOT NULL,
  `object` blob
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `elfinder_files`
--
ALTER TABLE `elfinder_files`
  ADD PRIMARY KEY (`id_file`);

--
-- Индексы таблицы `forms14`
--
ALTER TABLE `forms14`
  ADD PRIMARY KEY (`last_id`);

--
-- Индексы таблицы `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`last_id`);

--
-- Индексы таблицы `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`last_id`);

--
-- Индексы таблицы `__auth__helper`
--
ALTER TABLE `__auth__helper`
  ADD PRIMARY KEY (`id_auth`);

--
-- Индексы таблицы `__object__`
--
ALTER TABLE `__object__`
  ADD PRIMARY KEY (`key`),
  ADD UNIQUE KEY `key_UNIQUE` (`key`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `elfinder_files`
--
ALTER TABLE `elfinder_files`
  MODIFY `id_file` int(255) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT для таблицы `forms14`
--
ALTER TABLE `forms14`
  MODIFY `last_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT для таблицы `pages`
--
ALTER TABLE `pages`
  MODIFY `last_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT для таблицы `slider`
--
ALTER TABLE `slider`
  MODIFY `last_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT для таблицы `__auth__helper`
--
ALTER TABLE `__auth__helper`
  MODIFY `id_auth` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
