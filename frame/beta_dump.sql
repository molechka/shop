-- Valentina Studio --
-- MySQL dump --
-- ---------------------------------------------------------


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
-- ---------------------------------------------------------


-- CREATE TABLE "__auth__helper" -------------------------------
CREATE TABLE `__auth__helper` ( 
	`id_auth` Int( 11 ) AUTO_INCREMENT NOT NULL,
	`type` VarChar( 20 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`remote_ip` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`key_access` VarChar( 400 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`object` Blob NULL,
	PRIMARY KEY ( `id_auth` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 24;
-- -------------------------------------------------------------


-- CREATE TABLE "__object__" -----------------------------------
CREATE TABLE `__object__` ( 
	`key` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
	`object` Blob NULL,
	PRIMARY KEY ( `key` ),
	CONSTRAINT `key_UNIQUE` UNIQUE( `key` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB;
-- -------------------------------------------------------------


-- CREATE TABLE "categorys" ------------------------------------
CREATE TABLE `categorys` ( 
	`last_id` Int( 11 ) AUTO_INCREMENT NOT NULL,
	`title` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`sort` Int( 11 ) NULL,
	`_lng` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`action` Blob NULL,
	`enable` Int( 11 ) NULL DEFAULT 0,
	PRIMARY KEY ( `last_id` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 5;
-- -------------------------------------------------------------


-- CREATE TABLE "colors" ---------------------------------------
CREATE TABLE `colors` ( 
	`last_id` Int( 11 ) AUTO_INCREMENT NOT NULL,
	`title` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`color` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`sort` Int( 11 ) NULL,
	`_lng` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`action` Blob NULL,
	`enable` Int( 11 ) NULL DEFAULT 0,
	PRIMARY KEY ( `last_id` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 4;
-- -------------------------------------------------------------


-- CREATE TABLE "elfinder_files" -------------------------------
CREATE TABLE `elfinder_files` ( 
	`id_file` Int( 255 ) AUTO_INCREMENT NOT NULL,
	`type` VarChar( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
	`file` VarChar( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
	`min_image` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
	PRIMARY KEY ( `id_file` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 7;
-- -------------------------------------------------------------


-- CREATE TABLE "items" ----------------------------------------
CREATE TABLE `items` ( 
	`last_id` Int( 11 ) AUTO_INCREMENT NOT NULL,
	`sizes` Int( 11 ) NULL,
	`colors` Int( 11 ) NULL,
	`title` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`price` Float( 10, 0 ) NULL,
	`image` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`photos` Int( 11 ) NULL,
	`category` Int( 11 ) NULL,
	`description` Text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`sort` Int( 11 ) NULL,
	`_lng` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`action` Blob NULL,
	`enable` Int( 11 ) NULL DEFAULT 0,
	`params` Text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	PRIMARY KEY ( `last_id` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 13;
-- -------------------------------------------------------------


-- CREATE TABLE "multiselect" ----------------------------------
CREATE TABLE `multiselect` ( 
	`last_id` Int( 11 ) AUTO_INCREMENT NOT NULL,
	`from_table` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`data_table` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`value` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`row_id` Int( 11 ) NULL,
	PRIMARY KEY ( `last_id` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 25;
-- -------------------------------------------------------------


-- CREATE TABLE "order_items" ----------------------------------
CREATE TABLE `order_items` ( 
	`last_id` Int( 255 ) AUTO_INCREMENT NULL,
	`order_id` Int( 255 ) NOT NULL,
	`item_id` Int( 255 ) NOT NULL,
	`price` Int( 255 ) NOT NULL,
	`count` Int( 255 ) NOT NULL,
	`subprice` Int( 255 ) NOT NULL,
	CONSTRAINT `unique_last_id` UNIQUE( `last_id` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 1;
-- -------------------------------------------------------------


-- CREATE TABLE "orders" ---------------------------------------
CREATE TABLE `orders` ( 
	`last_id` Int( 11 ) AUTO_INCREMENT NOT NULL,
	`price` Int( 11 ) NULL,
	`phone` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`addr` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`sort` Int( 11 ) NULL,
	`_lng` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`action` Blob NULL,
	`enable` Int( 11 ) NULL DEFAULT 0,
	`user_id` Int( 255 ) NULL,
	PRIMARY KEY ( `last_id` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 2;
-- -------------------------------------------------------------


-- CREATE TABLE "sizes" ----------------------------------------
CREATE TABLE `sizes` ( 
	`last_id` Int( 11 ) AUTO_INCREMENT NOT NULL,
	`title` Int( 11 ) NULL,
	`sort` Int( 11 ) NULL,
	`_lng` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`action` Blob NULL,
	`enable` Int( 11 ) NULL DEFAULT 0,
	PRIMARY KEY ( `last_id` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 7;
-- -------------------------------------------------------------


-- CREATE TABLE "user_addrs" -----------------------------------
CREATE TABLE `user_addrs` ( 
	`last_id` Int( 11 ) AUTO_INCREMENT NOT NULL,
	`phone` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`addr` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`user` Int( 11 ) NULL,
	`isdefault` Int( 11 ) NULL DEFAULT 0,
	`sort` Int( 11 ) NULL,
	`_lng` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`action` Blob NULL,
	`enable` Int( 11 ) NULL DEFAULT 0,
	PRIMARY KEY ( `last_id` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 4;
-- -------------------------------------------------------------


-- CREATE TABLE "users" ----------------------------------------
CREATE TABLE `users` ( 
	`last_id` Int( 11 ) AUTO_INCREMENT NOT NULL,
	`name` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`email` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`sort` Int( 11 ) NULL,
	`_lng` VarChar( 200 ) CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
	`action` Blob NULL,
	`enable` Int( 11 ) NULL DEFAULT 0,
	`password` VarChar( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
	PRIMARY KEY ( `last_id` ) )
CHARACTER SET = utf8
COLLATE = utf8_general_ci
ENGINE = InnoDB
AUTO_INCREMENT = 5;
-- -------------------------------------------------------------


-- Dump data of "__auth__helper" ---------------------------
INSERT INTO `__auth__helper`(`id_auth`,`type`,`remote_ip`,`key_access`,`object`) VALUES 
( '23', 'backend', '::1', 'change-me', 0x7B2261646D696E5F69735F726F6F74223A747275652C2261646D696E5F69735F6C6F67696E223A747275652C2261646D696E5F6C6F67696E223A2261646D696E222C2261646D696E5F70617373776F7264223A2261646D696E227D );
-- ---------------------------------------------------------


-- Dump data of "__object__" -------------------------------
-- ---------------------------------------------------------


-- Dump data of "categorys" --------------------------------
INSERT INTO `categorys`(`last_id`,`title`,`sort`,`_lng`,`action`,`enable`) VALUES 
( '1', 'Категория 1', '1', NULL, '', '1' ),
( '2', 'Категория 2', '2', NULL, '', '1' ),
( '3', 'Категория 3', '3', NULL, '', '1' ),
( '4', 'Категория 4', '4', NULL, '', '1' );
-- ---------------------------------------------------------


-- Dump data of "colors" -----------------------------------
INSERT INTO `colors`(`last_id`,`title`,`color`,`sort`,`_lng`,`action`,`enable`) VALUES 
( '1', 'Черный', '#000000', '1', NULL, '', '1' ),
( '2', 'Красный', '#fe0808', '2', NULL, '', '1' ),
( '3', 'Синий', '#0e52f7', '3', NULL, '', '1' );
-- ---------------------------------------------------------


-- Dump data of "elfinder_files" ---------------------------
INSERT INTO `elfinder_files`(`id_file`,`type`,`file`,`min_image`) VALUES 
( '8', 'items_2', '/files/tmpfiles/38ddfe1c7a8e56ef4bbf777ee39f40f8.jpg', '' ),
( '9', 'items_1', '/files/tmpfiles/new.jpg', '' ),
( '10', 'items_1', '/files/tmpfiles/avatar_big.jpg', '' ),
( '11', 'items_1', '/files/tmpfiles/new.jpg', '' ),
( '12', 'items_1', '/files/tmpfiles/82b2aadbd3428d8f99806d9f93e85906.jpg', '' );
-- ---------------------------------------------------------


-- Dump data of "items" ------------------------------------
INSERT INTO `items`(`last_id`,`params`,`sizes`,`colors`,`title`,`price`,`image`,`photos`,`category`,`description`,`sort`,`_lng`,`action`,`enable`) VALUES 
( '1', 'параметр1,параметр2,параметр3,параметр4', NULL, NULL, 'Товар 1', '2000', '/files/tmpfiles/avatar_big.jpg', NULL, '1', '<p>Идейные соображения высшего порядка, а также реализация намеченных плановых заданий обеспечивает широкому кругу (специалистов) участие в формировании форм развития. Идейные соображения высшего порядка, а также постоянное информационно-пропагандистское обеспечение нашей деятельности в значительной степени обуславливает создание существенных финансовых и административных условий. Разнообразный и богатый опыт постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития.</p>

<p>Значимость этих проблем настолько очевидна, что укрепление и развитие структуры позволяет оценить значение позиций, занимаемых участниками в отношении поставленных задач. Разнообразный и богатый опыт постоянное информационно-пропагандистское обеспечение нашей деятельности требуют от нас анализа новых предложений.</p>', '1', NULL, '', '1' ),
( '2', NULL, NULL, NULL, 'Товар 2', '1000', '/files/tmpfiles/avatar_big.jpg', NULL, '1', '<p>Идейные соображения высшего порядка, а также реализация намеченных плановых заданий обеспечивает широкому кругу (специалистов) участие в формировании форм развития. Идейные соображения высшего порядка, а также постоянное информационно-пропагандистское обеспечение нашей деятельности в значительной степени обуславливает создание существенных финансовых и административных условий. Разнообразный и богатый опыт постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития.</p>

<p>Значимость этих проблем настолько очевидна, что укрепление и развитие структуры позволяет оценить значение позиций, занимаемых участниками в отношении поставленных задач. Разнообразный и богатый опыт постоянное информационно-пропагандистское обеспечение нашей деятельности требуют от нас анализа новых предложений.</p>', '2', NULL, '', '1' ),
( '3', NULL, NULL, NULL, 'Товар 3', '2000', '/files/tmpfiles/avatar_big.jpg', NULL, '1', '<p>Идейные соображения высшего порядка, а также реализация намеченных плановых заданий обеспечивает широкому кругу (специалистов) участие в формировании форм развития. Идейные соображения высшего порядка, а также постоянное информационно-пропагандистское обеспечение нашей деятельности в значительной степени обуславливает создание существенных финансовых и административных условий. Разнообразный и богатый опыт постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития.</p>

<p>Значимость этих проблем настолько очевидна, что укрепление и развитие структуры позволяет оценить значение позиций, занимаемых участниками в отношении поставленных задач. Разнообразный и богатый опыт постоянное информационно-пропагандистское обеспечение нашей деятельности требуют от нас анализа новых предложений.</p>', '3', NULL, '', '1' ),
( '4', NULL, NULL, NULL, 'Товар 4', '1000', '/files/tmpfiles/avatar_big.jpg', NULL, '1', '<p>Идейные соображения высшего порядка, а также реализация намеченных плановых заданий обеспечивает широкому кругу (специалистов) участие в формировании форм развития. Идейные соображения высшего порядка, а также постоянное информационно-пропагандистское обеспечение нашей деятельности в значительной степени обуславливает создание существенных финансовых и административных условий. Разнообразный и богатый опыт постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития.</p>

<p>Значимость этих проблем настолько очевидна, что укрепление и развитие структуры позволяет оценить значение позиций, занимаемых участниками в отношении поставленных задач. Разнообразный и богатый опыт постоянное информационно-пропагандистское обеспечение нашей деятельности требуют от нас анализа новых предложений.</p>', '4', NULL, '', '1' ),
( '5', NULL, NULL, NULL, 'Товар 5', '1500', '/files/tmpfiles/avatar_big.jpg', NULL, '1', '<p>Идейные соображения высшего порядка, а также реализация намеченных плановых заданий обеспечивает широкому кругу (специалистов) участие в формировании форм развития. Идейные соображения высшего порядка, а также постоянное информационно-пропагандистское обеспечение нашей деятельности в значительной степени обуславливает создание существенных финансовых и административных условий. Разнообразный и богатый опыт постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития.</p>

<p>Значимость этих проблем настолько очевидна, что укрепление и развитие структуры позволяет оценить значение позиций, занимаемых участниками в отношении поставленных задач. Разнообразный и богатый опыт постоянное информационно-пропагандистское обеспечение нашей деятельности требуют от нас анализа новых предложений.</p>', '5', NULL, '', '1' ),
( '6', NULL, NULL, NULL, 'Товар 6', '1500', '/files/tmpfiles/avatar_big.jpg', NULL, '1', '<p>Идейные соображения высшего порядка, а также реализация намеченных плановых заданий обеспечивает широкому кругу (специалистов) участие в формировании форм развития. Идейные соображения высшего порядка, а также постоянное информационно-пропагандистское обеспечение нашей деятельности в значительной степени обуславливает создание существенных финансовых и административных условий. Разнообразный и богатый опыт постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития.</p>

<p>Значимость этих проблем настолько очевидна, что укрепление и развитие структуры позволяет оценить значение позиций, занимаемых участниками в отношении поставленных задач. Разнообразный и богатый опыт постоянное информационно-пропагандистское обеспечение нашей деятельности требуют от нас анализа новых предложений.</p>', '6', NULL, '', '1' ),
( '7', NULL, NULL, NULL, 'Товар из API', NULL, NULL, NULL, '1', 'здесь описание ЛЯЛЯ', NULL, NULL, NULL, '1' ),
( '8', NULL, NULL, NULL, 'Товар из API', NULL, NULL, NULL, '1', 'здесь описание ЛЯЛЯ', NULL, NULL, NULL, '1' ),
( '9', NULL, NULL, NULL, 'Товар с фото из АПИ', NULL, '/files/tmpfiles/5ce64462ea2da.jpg', NULL, '1', 'здесь опилка', NULL, NULL, NULL, '1' ),
( '10', NULL, NULL, NULL, 'Товар с фото из АПИ 3', '1000', '/files/tmpfiles/5ce645019f0f7.jpg', NULL, '1', 'здесь опилка', NULL, NULL, NULL, '1' ),
( '11', NULL, NULL, NULL, 'Товар с фото из АПИ 55', '1000', '/files/tmpfiles/5ce64554cf8a4.jpg', NULL, '1', 'здесь опилка', NULL, NULL, NULL, '1' );
-- ---------------------------------------------------------


-- Dump data of "multiselect" ------------------------------
INSERT INTO `multiselect`(`last_id`,`from_table`,`data_table`,`value`,`row_id`) VALUES 
( '5', 'items', 'colors', '1', '2' ),
( '6', 'items', 'sizes', '1', '2' ),
( '9', 'items', 'colors', '3', '3' ),
( '10', 'items', 'sizes', '2', '3' ),
( '11', 'items', 'colors', '2', '4' ),
( '12', 'items', 'sizes', '3', '4' ),
( '13', 'items', 'colors', '2', '5' ),
( '14', 'items', 'sizes', '4', '5' ),
( '15', 'items', 'colors', '2', '6' ),
( '16', 'items', 'sizes', '6', '6' ),
( '25', 'insert', 'colors', '2', '10' ),
( '26', 'insert', 'sizes', '1', '10' ),
( '27', 'insert', 'sizes', '2', '10' ),
( '28', 'insert', 'sizes', '4', '10' ),
( '29', 'insert', 'colors', '2', '11' ),
( '30', 'insert', 'sizes', '1', '11' ),
( '31', 'insert', 'sizes', '2', '11' ),
( '32', 'insert', 'sizes', '4', '11' ),
( '45', 'items', 'colors', '1', '12' ),
( '46', 'items', 'sizes', '1', '12' ),
( '47', 'items', 'sizes', '3', '12' ),
( '48', 'items', 'sizes', '4', '12' ),
( '49', 'items', 'colors', '1', '1' ),
( '50', 'items', 'colors', '3', '1' ),
( '51', 'items', 'sizes', '1', '1' ),
( '52', 'items', 'sizes', '3', '1' );
-- ---------------------------------------------------------


-- Dump data of "order_items" ------------------------------
INSERT INTO `order_items`(`last_id`,`order_id`,`item_id`,`price`,`count`,`subprice`) VALUES 
( NULL, '1', '1', '2000', '5', '10000' ),
( NULL, '1', '2', '1000', '8', '8000' );
-- ---------------------------------------------------------


-- Dump data of "orders" -----------------------------------
INSERT INTO `orders`(`last_id`,`price`,`phone`,`addr`,`sort`,`_lng`,`action`,`enable`,`user_id`) VALUES 
( '1', '18000', '123123213', 'г.СПБ, бла бла бла', NULL, NULL, NULL, '1', '4' );
-- ---------------------------------------------------------


-- Dump data of "sizes" ------------------------------------
INSERT INTO `sizes`(`last_id`,`title`,`sort`,`_lng`,`action`,`enable`) VALUES 
( '1', '10', '1', NULL, '', '1' ),
( '2', '20', '2', NULL, '', '1' ),
( '3', '30', '3', NULL, '', '1' ),
( '4', '40', '4', NULL, '', '1' ),
( '5', '50', '5', NULL, '', '1' ),
( '6', '60', '6', NULL, '', '1' );
-- ---------------------------------------------------------


-- Dump data of "user_addrs" -------------------------------
INSERT INTO `user_addrs`(`last_id`,`phone`,`addr`,`user`,`isdefault`,`sort`,`_lng`,`action`,`enable`) VALUES 
( '1', '123123213', 'г.Москва , ул. Московская 15', '4', '0', NULL, NULL, NULL, '1' ),
( '2', '123123213', 'г.Саратов, бла бла бла', '4', '1', NULL, NULL, NULL, '1' ),
( '3', '123123213', 'г.СПБ, бла бла бла', '4', '0', NULL, NULL, NULL, '1' );
-- ---------------------------------------------------------


-- Dump data of "users" ------------------------------------
INSERT INTO `users`(`last_id`,`name`,`email`,`sort`,`_lng`,`action`,`enable`,`password`) VALUES 
( '4', 'artem', 'artem@noibiz.com', NULL, NULL, NULL, '1', 'ba3253876aed6bc22d4a6ff53d8406c6ad864195ed144ab5c87621b6c233b548baeae6956df346ec8c17f5ea10f35ee3cbc514797ed7ddd3145464e2a0bab413' );
-- ---------------------------------------------------------


/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
-- ---------------------------------------------------------


