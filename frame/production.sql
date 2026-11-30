-- MySQL dump 10.16  Distrib 10.1.22-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: 127.0.0.1    Database: cms
-- ------------------------------------------------------
-- Server version	10.1.22-MariaDB-

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `__auth__helper`
--

DROP TABLE IF EXISTS `__auth__helper`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `__auth__helper` (
  `id_auth` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(20) DEFAULT NULL,
  `remote_ip` varchar(200) DEFAULT NULL,
  `key_access` varchar(400) DEFAULT NULL,
  `object` blob,
  PRIMARY KEY (`id_auth`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `__auth__helper`
--

LOCK TABLES `__auth__helper` WRITE;
/*!40000 ALTER TABLE `__auth__helper` DISABLE KEYS */;
INSERT INTO `__auth__helper` VALUES (21,'backend','::1','change-me','{\"admin_is_root\":true,\"admin_is_login\":true,\"admin_login\":\"admin\",\"admin_password\":\"admin\"}');
/*!40000 ALTER TABLE `__auth__helper` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `__object__`
--

DROP TABLE IF EXISTS `__object__`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `__object__` (
  `key` varchar(200) NOT NULL,
  `object` blob,
  PRIMARY KEY (`key`),
  UNIQUE KEY `key_UNIQUE` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `__object__`
--

LOCK TABLES `__object__` WRITE;
/*!40000 ALTER TABLE `__object__` DISABLE KEYS */;
INSERT INTO `__object__` VALUES ('admins','[{\"login\":\"client1\",\"salt\":\"change-me\",\"password\":\"change-me\",\"access\":[\"block_3\",\"block_4\",\"block_5\",\"block_6\",\"block_7\",\"block_8\",\"block_9\",\"block_10\",\"block_11\",\"block_12\",\"block_13\",\"block_14\",\"block_15\",\"block_16\",\"block_17\",\"block_18\",\"block_19\",\"block_20\",\"block_21\",\"block_22\",\"block_23\",\"block_24\",\"block_25\",\"block_26\",\"block_27\",\"block_28\",\"block_29\",\"block_30\",\"allcontent\",\"files\",\"forms_see\",\"mailer\",\"menu_see\",\"routes_all\",\"setup_all\"]}]');
/*!40000 ALTER TABLE `__object__` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blocks`
--

DROP TABLE IF EXISTS `blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blocks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(45) DEFAULT NULL,
  `content` text,
  `onlytext` int(255) NOT NULL DEFAULT '0',
  `visible` int(255) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blocks`
--

LOCK TABLES `blocks` WRITE;
/*!40000 ALTER TABLE `blocks` DISABLE KEYS */;
/*!40000 ALTER TABLE `blocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cases`
--

DROP TABLE IF EXISTS `cases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cases` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `links` varchar(200) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `category` int(11) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cases`
--

LOCK TABLES `cases` WRITE;
/*!40000 ALTER TABLE `cases` DISABLE KEYS */;
INSERT INTO `cases` VALUES (1,'#','Название кейса 1','/files/tmpfiles/case_item.jpg',2,1,'',1),(2,'#','Кейс 2','/files/tmpfiles/case_item.jpg',1,2,'',1),(3,'#','Кейс 3','/files/tmpfiles/case_item.jpg',1,3,'',1),(4,'#','Кейс 4','/files/tmpfiles/case_item.jpg',1,4,'',1),(5,'#','Кейс 5','/files/tmpfiles/case_item.jpg',1,5,'',1),(6,'#','Кейс 6','/files/tmpfiles/case_item.jpg',1,6,'',1),(7,'#','Кейс 7','/files/tmpfiles/case_item.jpg',1,7,'',1),(8,'#','Кейс 8','/files/tmpfiles/case_item.jpg',1,8,'',1),(9,'#','Кейс 9','/files/tmpfiles/case_item.jpg',1,9,'',1);
/*!40000 ALTER TABLE `cases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `catnews`
--

DROP TABLE IF EXISTS `catnews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `catnews` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `catnews`
--

LOCK TABLES `catnews` WRITE;
/*!40000 ALTER TABLE `catnews` DISABLE KEYS */;
INSERT INTO `catnews` VALUES (1,'Категория 1',1,'',1),(2,'Категория 2',2,'',1),(3,'Категория 3',3,'',1),(4,'Категория 4',4,'',0);
/*!40000 ALTER TABLE `catnews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `catpartners`
--

DROP TABLE IF EXISTS `catpartners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `catpartners` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `catpartners`
--

LOCK TABLES `catpartners` WRITE;
/*!40000 ALTER TABLE `catpartners` DISABLE KEYS */;
INSERT INTO `catpartners` VALUES (1,'Категория 1',1,'',1),(2,'Категория 2',2,'',1),(3,'Категория 3',3,'',1),(4,'Категория 4',4,'',1),(5,'Категория 5',5,'',1),(6,'Категория 6',6,'',1);
/*!40000 ALTER TABLE `catpartners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cooperations`
--

DROP TABLE IF EXISTS `cooperations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cooperations` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `content2` text,
  `title` varchar(200) DEFAULT NULL,
  `subtitle` varchar(200) DEFAULT NULL,
  `content` text,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cooperations`
--

LOCK TABLES `cooperations` WRITE;
/*!40000 ALTER TABLE `cooperations` DISABLE KEYS */;
INSERT INTO `cooperations` VALUES (1,' <div class=\"title fadeInRight wow\">\r\n            <h2>наши принципы сотрудничества</h2>\r\n        </div><!-- //.title -->\r\n        <div class=\"text fadeInRight wow\">\r\n            <p>Задача организации, в особенности же новая модель организационной деятельности способствует подготовки и реализации систем массового участия. Не следует, однако забывать, что укрепление и развитие структуры влечет за собой процесс внедрения и модернизации позиций, занимаемых участниками в отношении поставленных задач. Задача организации, в особенности же дальнейшее </p>\r\n            <p>Не следует, однако забывать, что дальнейшее развитие различных форм деятельности играет важную роль в формировании форм развития. Не следует, однако забывать, что дальнейшее развитие различных форм деятельности позволяет выполнять важные задания по разработке позиций, занимаемых участниками в </p>\r\n            <p>Равным образом постоянное информационно-пропагандистское обеспечение нашей деятельности позволяет выполнять важные задания по разработке модели развития. Разнообразный и богатый опыт начало повседневной работы по формированию позиции требуют определения и уточнения соответствующий условий активизации. Повседневная практика показывает, что постоянное</p>\r\n            <ul class=\"article-list\">\r\n                <li>Полное ведение бизнеса</li>\r\n                <li>Самостоятельный бизнес</li>\r\n                <li>Тут еще что то так как надо расписать это более подробно</li>\r\n                <li>Тут еще что то так как надо расписать это более подробно</li>\r\n                <li>Тут еще что то так как надо расписать это более подробно</li>\r\n                <li>Тут еще что то так как надо расписать это более подробно</li>\r\n                <li>Тут еще что то так как надо расписать это более подробно</li>\r\n                <li>Тут еще что то так как надо расписать это более подробно</li>\r\n            </ul>\r\n            <p>Равным образом постоянное информационно-пропагандистское обеспечение нашей деятельности позволяет выполнять важные задания по разработке модели развития. Разнообразный и богатый опыт начало повседневной работы по формированию позиции требуют определения и уточнения соответствующий условий активизации. Повседневная практика показывает, что постоянное</p>\r\n            <p>Задача организации, в особенности же начало повседневной работы по формированию позиции обеспечивает широкому кругу (специалистов) участие в формировании системы обучения кадров, соответствует насущным потребностям.</p>\r\n        </div><!-- //.text -->','Сотрудничество','КОМПАНИЯ “ЛИБЕРТИ ХОЛДИНГ”','          <img src=\"/themefrontend/template//assets/img/cooperation/article_img.jpg\" alt=\"\" class=\"img-responsive zoomIn wow\">\r\n          <h3>Первая компания на рынке чего то там</h3>\r\n          <p>Тут ьексь о компании и какая она хорошая и так далее ниже текст рыба Повседневная практика показывает, что сложившаяся структура организации требуют определения и уточнения систем массового участия. Повседневная практика показывает, что укрепление и развитие структуры играет важную роль в формировании модели развития. Повседневная практика показывает, что постоянный количественный рост и сфера нашей активности обеспечивает широкому кругу (специалистов) участие в формировании соответствующий условий активизации. Задача организации, в особенности же рамки и место обучения кадров играет важную роль в формировании дальнейших направлений развития. Идейные и, в особенности же рамки и место обучения кадров играет</p>\r\n          <p>Повседневная практика показывает, что сложившаяся структура организации требуют определения и уточнения систем массового участия. Повседневная практика показывает, что укрепление и развитие структуры играет важную роль в формировании модели развития. Повседневная практика показывает, что постоянный количественный рост и сфера нашей активности обеспечивает широкому кругу (специалистов) участие в формировании соответствующий условий активизации. Задача организации, в особенности же рамки и место обучения кадров играет важную роль в формировании дальнейших направлений развития. Идейные соображения высшего порядка, а также сложившаяся структура организации требуют определения и уточнения существенных финансовых и административных условий. Не следует, однако забывать, что рамки и место обучения кадров требуют от нас анализа форм развития.</p>\r\n          <p>Не следует, однако забывать, что дальнейшее развитие различных форм деятельности играет важную роль в формировании форм развития. Не следует, однако забывать, что дальнейшее развитие различных форм деятельности позволяет выполнять важные задания по разработке позиций, занимаемых участниками в отношении поставленных задач. Равным образом постоянное информационно-пропагандистское обеспечение нашей деятельности позволяет выполнять важные задания по разработке модели развития. Разнообразный и богатый опыт начало повседневной работы по формированию позиции требуют определения и уточнения соответствующий условий активизации. Повседневная практика показывает, что постоянное информационно-пропагандистское обеспечение нашей деятельности влечет за собой процесс внедрения и модернизации соответствующий условий активизации. Не следует, однако забывать, что реализация намеченных плановых заданий в значительной степени обуславливает создание позиций, занимаемых участниками в отношении поставленных задач.</p>',1,'{\"namespace\":\"\\\\forms\\\\models\\\\FormModel\",\"static_method\":\"load\",\"title\":\"\\u041f\\u043e\\u043a\\u0430\\u0437\\u044b\\u0432\\u0430\\u0442\\u044c \\u0444\\u043e\\u0440\\u043c\\u0443 \\u041e\\u0431\\u0440\\u0430\\u0442\\u043d\\u044b\\u0439 \\u0437\\u0432\\u043e\\u043d\\u043e\\u043a\",\"id\":10,\"value\":\"form10\"}',1);
/*!40000 ALTER TABLE `cooperations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `elfinder_files`
--

DROP TABLE IF EXISTS `elfinder_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `elfinder_files` (
  `id_file` int(255) NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `min_image` varchar(200) NOT NULL,
  PRIMARY KEY (`id_file`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `elfinder_files`
--

LOCK TABLES `elfinder_files` WRITE;
/*!40000 ALTER TABLE `elfinder_files` DISABLE KEYS */;
/*!40000 ALTER TABLE `elfinder_files` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fbiz`
--

DROP TABLE IF EXISTS `fbiz`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fbiz` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `content` text,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fbiz`
--

LOCK TABLES `fbiz` WRITE;
/*!40000 ALTER TABLE `fbiz` DISABLE KEYS */;
INSERT INTO `fbiz` VALUES (1,'Заголовок','\r\n              <img src=\"/themefrontend/template/assets/img/cooperation/img1.jpg\" alt=\"\">\r\n              <p>Задача организации, в особенности же новая модель организационной деятельности способствует подготовки и реализации систем массового участия. Не следует, однако забывать, что укрепление и развитие структуры влечет за собой процесс внедрения и модернизации позиций, занимаемых участниками в отношении поставленных задач. Задача организации, в особенности же дальнейшее развитие различных форм </p>\r\n              <p>Не следует, однако забывать, что дальнейшее развитие различных форм деятельности играет важную роль в формировании форм развития. Не следует, однако забывать, что дальнейшее развитие различных форм деятельности позволяет выполнять важные задания по разработке позиций, занимаемых участниками в отношении поставленных задач. Равным образом постоянное информационно-пропагандистское обеспечение нашей деятельности позволяет выполнять важные задания по разработке модели развития. Разнообразный и богатый опыт</p>',1,'',1),(2,'Параграф 2','\r\n              <img src=\"/themefrontend/template/assets/img/cooperation/img1.jpg\" alt=\"\">\r\n              <p>Задача организации, в особенности же новая модель организационной деятельности способствует подготовки и реализации систем массового участия. Не следует, однако забывать, что укрепление и развитие структуры влечет за собой процесс внедрения и модернизации позиций, занимаемых участниками в отношении поставленных задач. Задача организации, в особенности же дальнейшее развитие различных форм </p>\r\n              <p>Не следует, однако забывать, что дальнейшее развитие различных форм деятельности играет важную роль в формировании форм развития. Не следует, однако забывать, что дальнейшее развитие различных форм деятельности позволяет выполнять важные задания по разработке позиций, занимаемых участниками в отношении поставленных задач. Равным образом постоянное информационно-пропагандистское обеспечение нашей деятельности позволяет выполнять важные задания по разработке модели развития. Разнообразный и богатый опыт</p>',2,'',1),(3,'Параграф 3','\r\n              <img src=\"/themefrontend/template/assets/img/cooperation/img1.jpg\" alt=\"\">\r\n              <p>Задача организации, в особенности же новая модель организационной деятельности способствует подготовки и реализации систем массового участия. Не следует, однако забывать, что укрепление и развитие структуры влечет за собой процесс внедрения и модернизации позиций, занимаемых участниками в отношении поставленных задач. Задача организации, в особенности же дальнейшее развитие различных форм </p>\r\n              <p>Не следует, однако забывать, что дальнейшее развитие различных форм деятельности играет важную роль в формировании форм развития. Не следует, однако забывать, что дальнейшее развитие различных форм деятельности позволяет выполнять важные задания по разработке позиций, занимаемых участниками в отношении поставленных задач. Равным образом постоянное информационно-пропагандистское обеспечение нашей деятельности позволяет выполнять важные задания по разработке модели развития. Разнообразный и богатый опыт</p>',3,'',0);
/*!40000 ALTER TABLE `fbiz` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forforms`
--

DROP TABLE IF EXISTS `forforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forforms` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `content` text,
  `title` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forforms`
--

LOCK TABLES `forforms` WRITE;
/*!40000 ALTER TABLE `forforms` DISABLE KEYS */;
INSERT INTO `forforms` VALUES (1,'<div class=\"callback\">\r\n                    <div class=\"container\">\r\n                        <div class=\"row\">\r\n                            <div class=\"col-lg-8 col-md-7 col-sm-7 col-xs-12 zoomIn wow\">\r\n                                <h2>хотите больше информации?</h2>\r\n                                <p>Закажите обратный звонок. В форме справа введите номер телефона и наш специалист позвонит вам и будет вам счастье. Или воспользуйтесь формой запроса ниже.</p>\r\n                            </div><!-- //.col-* -->\r\n                            <div class=\"col-lg-4 col-md-5 col-sm-5 col-xs-12 zoomIn wow\">\r\n                               {action}\r\n                            </div><!-- //.col-*-->\r\n                        </div><!-- //.row -->\r\n                    </div><!-- //.container -->\r\n                </div>','Форма обратной связи',1,'{\"namespace\":\"\\\\forms\\\\models\\\\FormModel\",\"static_method\":\"load\",\"title\":\"\\u041f\\u043e\\u043a\\u0430\\u0437\\u044b\\u0432\\u0430\\u0442\\u044c \\u0444\\u043e\\u0440\\u043c\\u0443 \\u041e\\u0431\\u0440\\u0430\\u0442\\u043d\\u044b\\u0439 \\u0437\\u0432\\u043e\\u043d\\u043e\\u043a\",\"id\":10,\"value\":\"form10\"}',1),(2,'     <h3>Подписаться на новости</h3>\r\n                    <div class=\"subscribe\">\r\n                        <div class=\"box\">\r\n                            <h4>Новый подписчик</h4>\r\n                            {action}\r\n                        </div><!-- //.box -->\r\n                    </div><!-- //.subscribe -->','Форма подписки',2,'{\"namespace\":\"\\\\forms\\\\models\\\\FormModel\",\"static_method\":\"load\",\"title\":\"\\u041f\\u043e\\u043a\\u0430\\u0437\\u044b\\u0432\\u0430\\u0442\\u044c \\u0444\\u043e\\u0440\\u043c\\u0443 \\u041f\\u043e\\u0434\\u043f\\u0438\\u0441\\u0430\\u0442\\u044c\\u0441\\u044f \\u043d\\u0430 \\u043d\\u043e\\u0432\\u043e\\u0441\\u0442\\u0438\",\"id\":11,\"value\":\"form11\"}',1),(3,' <div class=\"subscribe-wrap\">\r\n      <div class=\"container\">\r\n        <div class=\"col-lg-6 col-md-6 col-sm-12 col-xs-12\">\r\n          <div class=\"zoomIn wow\">\r\n            <h2>Хотите больше узнавать?</h2>\r\n            <p>Подпишитесь на нашу ежедневную рассылку новостей и вы всегда будете в курсе происходящего и бла бла бла.</p>\r\n          </div><!-- //. zoomIn wow -->\r\n        </div><!-- //.col-* -->\r\n        <div class=\"col-lg-5 col-lg-offset-1 col-md-5 col-md-offset-1 col-sm-12 col-xs-12\">\r\n          {action}\r\n        </div><!-- //.col-* -->\r\n      </div><!-- //.container -->\r\n    </div><!-- //.subscribe -->','Форма подписки на главной',3,'{\"namespace\":\"\\\\forms\\\\models\\\\FormModel\",\"static_method\":\"load\",\"title\":\"\\u041f\\u043e\\u043a\\u0430\\u0437\\u044b\\u0432\\u0430\\u0442\\u044c \\u0444\\u043e\\u0440\\u043c\\u0443 \\u041f\\u043e\\u0434\\u043f\\u0438\\u0441\\u0430\\u0442\\u044c\\u0441\\u044f \\u043d\\u0430 \\u043d\\u043e\\u0432\\u043e\\u0441\\u0442\\u0438\",\"id\":11,\"value\":\"form11\"}',1);
/*!40000 ALTER TABLE `forforms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forms1`
--

DROP TABLE IF EXISTS `forms1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forms1` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `tarif` varchar(200) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `name` varchar(200) DEFAULT NULL,
  `phone` varchar(200) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text,
  `date_create` date DEFAULT NULL,
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forms1`
--

LOCK TABLES `forms1` WRITE;
/*!40000 ALTER TABLE `forms1` DISABLE KEYS */;
INSERT INTO `forms1` VALUES (8,NULL,NULL,'dfgdfg dfg df g','123213213 ','123213213','123123123123','2018-01-07'),(9,NULL,NULL,'asdasdd','123123213','123123','123123123 12 3213 ','2018-01-07'),(10,'','','','','','','2018-01-12'),(11,'','','','','','','2018-01-12'),(12,'базовый','asdad@asdasdasd.com','asdasd','123123','12312','3123213','2018-01-12');
/*!40000 ALTER TABLE `forms1` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forms10`
--

DROP TABLE IF EXISTS `forms10`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forms10` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `phone` varchar(200) DEFAULT NULL,
  `date_create` date DEFAULT NULL,
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forms10`
--

LOCK TABLES `forms10` WRITE;
/*!40000 ALTER TABLE `forms10` DISABLE KEYS */;
INSERT INTO `forms10` VALUES (1,'+7 (123) 123-12-31','2018-01-09'),(2,'1231231231231','2018-01-09');
/*!40000 ALTER TABLE `forms10` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forms11`
--

DROP TABLE IF EXISTS `forms11`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forms11` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(200) DEFAULT NULL,
  `date_create` date DEFAULT NULL,
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forms11`
--

LOCK TABLES `forms11` WRITE;
/*!40000 ALTER TABLE `forms11` DISABLE KEYS */;
INSERT INTO `forms11` VALUES (1,'artem@noibiz.com','2018-01-09'),(2,'asdad@asdasdasd.com','2018-01-11'),(3,'test@test.com','2018-01-11'),(4,'dsfdsf@asdasd.com','2018-01-12');
/*!40000 ALTER TABLE `forms11` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `listtables`
--

DROP TABLE IF EXISTS `listtables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `listtables` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `title` varchar(45) DEFAULT NULL,
  `is_change_url` tinyint(255) NOT NULL DEFAULT '0',
  `old_url` varchar(400) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_UNIQUE` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `listtables`
--

LOCK TABLES `listtables` WRITE;
/*!40000 ALTER TABLE `listtables` DISABLE KEYS */;
/*!40000 ALTER TABLE `listtables` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marketings`
--

DROP TABLE IF EXISTS `marketings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `marketings` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `cases` text,
  `features` text,
  `title` varchar(200) DEFAULT NULL,
  `quote` varchar(200) DEFAULT NULL,
  `anonce` text,
  `content` text,
  `isnew` int(11) DEFAULT '0',
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marketings`
--

LOCK TABLES `marketings` WRITE;
/*!40000 ALTER TABLE `marketings` DISABLE KEYS */;
INSERT INTO `marketings` VALUES (1,'\r\n','<div class=\"features zoomIn wow\">\r\n          <div class=\"container\">\r\n            <h2>Преимущества</h2>\r\n            <div class=\"row\">\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_1.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_2.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_3.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n            </div><!-- //.row -->\r\n            <div class=\"row\">\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_4.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_5.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_6.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n            </div><!-- //.row -->\r\n          </div><!-- //.container -->\r\n        </div><!-- //.features -->','Разработка','Умная цитата','                    <p>Открытый аккордеон, тут типа ответ на интеоресующий вопрос. Что еще пишу  но это бред. В общем рыба, копировать в лом и подставлять поэтому бла бла бла и так далее...</p>\r\n',' <p>С другой стороны постоянный количественный рост и сфера нашей активности в значительной степени обуславливает создание систем массового участия. Таким образом начало повседневной работы по формированию позиции позволяет оценить значение новых предложений. Идейные соображения высшего порядка, а также укрепление и развитие структуры позволяет оценить значение новых предложений.</p>\r\n                  <p>Не следует, однако забывать, что новая модель организационной деятельности в значительной степени обуславливает создание систем массового участия. Таким образом сложившаяся структура организации в значительной степени обуславливает создание новых предложений.</p>\r\n                  <p>Не следует, однак забывать, что новая модель организационной деятельности в значительной степени обуславливает создание систем массового участия. Таким образом сложившаяся структура организации в значительной степени обуславливает создание новых предложений. Идейные соображения высшего порядка, а также укрепление и развитие структуры позволяет оценить значение новых предложений. С другой стороны постоянный количественный рост и сфера нашей активности в значительной степени обуславливает.</p>',1,1,'',1),(2,NULL,'<div class=\"features zoomIn wow\">\r\n          <div class=\"container\">\r\n            <h2>Преимущества</h2>\r\n            <div class=\"row\">\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_1.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_2.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_3.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n            </div><!-- //.row -->\r\n            <div class=\"row\">\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_4.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_5.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_6.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n            </div><!-- //.row -->\r\n          </div><!-- //.container -->\r\n        </div><!-- //.features -->','Разработка сайта 3','Умная цитата замри!','Тестиоввап вап авп авпав п авп вапав пав павпав павп авп авпав пав пав па впав пав п',' <p>С другой стороны постоянный количественный рост и сфера нашей активности в значительной степени обуславливает создание систем массового участия. Таким образом начало повседневной работы по формированию позиции позволяет оценить значение новых предложений. Идейные соображения высшего порядка, а также укрепление и развитие структуры позволяет оценить значение новых предложений.</p>\r\n                  <p>Не следует, однако забывать, что новая модель организационной деятельности в значительной степени обуславливает создание систем массового участия. Таким образом сложившаяся структура организации в значительной степени обуславливает создание новых предложений.</p>\r\n                  <p>Не следует, однак забывать, что новая модель организационной деятельности в значительной степени обуславливает создание систем массового участия. Таким образом сложившаяся структура организации в значительной степени обуславливает создание новых предложений. Идейные соображения высшего порядка, а также укрепление и развитие структуры позволяет оценить значение новых предложений. С другой стороны постоянный количественный рост и сфера нашей активности в значительной степени обуславливает.</p>',0,2,'',1),(3,NULL,'<div class=\"features zoomIn wow\">\r\n          <div class=\"container\">\r\n            <h2>Преимущества</h2>\r\n            <div class=\"row\">\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_1.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_2.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_3.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n            </div><!-- //.row -->\r\n            <div class=\"row\">\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_4.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_5.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n              <div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n                <div class=\"features-item\">\r\n                  <img src=\"/themefrontend/template/assets/img/features_icon_6.png\" alt=\"\">\r\n                  <h3>Преимущество</h3>\r\n                  <p>Тут текст преимущества на три строчки или более в общем надо думать, как вообще кратко и нормально!</p>\r\n                </div><!-- //.features-item -->\r\n              </div><!-- //.col-* -->\r\n            </div><!-- //.row -->\r\n          </div><!-- //.container -->\r\n        </div><!-- //.features -->','Носильщик кофе','Умная цитата запрыгни','<p>sdfdsf sdf dsf dsf dsf dsfsd fds fds fdsf dsfds fdsf ds fds fds f</p>',' <p>С другой стороны постоянный количественный рост и сфера нашей активности в значительной степени обуславливает создание систем массового участия. Таким образом начало повседневной работы по формированию позиции позволяет оценить значение новых предложений. Идейные соображения высшего порядка, а также укрепление и развитие структуры позволяет оценить значение новых предложений.</p>\r\n                  <p>Не следует, однако забывать, что новая модель организационной деятельности в значительной степени обуславливает создание систем массового участия. Таким образом сложившаяся структура организации в значительной степени обуславливает создание новых предложений.</p>\r\n                  <p>Не следует, однак забывать, что новая модель организационной деятельности в значительной степени обуславливает создание систем массового участия. Таким образом сложившаяся структура организации в значительной степени обуславливает создание новых предложений. Идейные соображения высшего порядка, а также укрепление и развитие структуры позволяет оценить значение новых предложений. С другой стороны постоянный количественный рост и сфера нашей активности в значительной степени обуславливает.</p>',0,3,'',1);
/*!40000 ALTER TABLE `marketings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `news` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `tags` varchar(200) DEFAULT NULL,
  `category` int(11) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `author` varchar(200) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `anonce` text,
  `content` text,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES (1,'тэг1,тэг2',1,'Заголовок новость 1','Артем прекрасный','2018-01-10','/files/tmpfiles/news1.jpg','<p>Это превью новости, на несколько строк!!!  Далее будут текст рыба. Задача организации, в особенности же дальнейшее развитие различных форм деятельности позволяет оценить значение соответствующий условий активизации. Равным образом рамки и место обучения кадров представляет собой интересный эксперимент проверки новых предложений. Идейные соображения высшего порядка, а также дальнейшее развитие различных форм деятельности играет ...</p>','   <p>Значимость этих проблем настолько очевидна, что дальнейшее развитие различных форм деятельности требуют от нас анализа модели развития. Равным образом реализация намеченных плановых заданий требуют от нас анализа позиций, занимаемых участниками в отношении поставленных задач. Равным образом рамки и место обучения кадров обеспечивает широкому кругу (специалистов) участие в формировании соответствующий условий активизации. Товарищи! консультация с широким активом позволяет оценить значение новых предложений.</p>\r\n              <p>Равным образом укрепление и развитие структуры в значительной степени обуславливает создание существенных финансовых и административных условий. Разнообразный и богатый опыт реализация намеченных плановых заданий способствует подготовки и реализации существенных финансовых и административных условий.</p>\r\n              <p>Таким образом постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития.</p>\r\n              <p>Товарищи! консультация с широким активом способствует подготовки и реализации систем массового участия. Не следует, однако забывать, что консультация с широким активом требуют от нас анализа форм развития.Идейные со/</p>\r\n              <p>Значимость этих проблем настолько очевидна, что постоянный количественный рост и сфера нашей активности требуют определения и уточнения новых предложений. Равным образом реализация намеченных плановых заданий играет важную роль в формировании новых предложений.</p>\r\n              <p>Задача организации, в особенности же дальнейшее развитие различных форм деятельности влечет за собой процесс внедрения и модернизации направлений прогрессивного развития. Идейные соображения высшего порядка, а также начало повседневной работы по </p>\r\n              <img src=\"/themefrontend/template/assets/img/blog/inside.jpg\" alt=\"\" class=\"img-responsive blog-inside-img\">\r\n              <p>С другой стороны дальнейшее развитие различных форм деятельности требуют определения в сфере бла бла экономик и порядком надоедлевого текста. </p>\r\n              <p>Значимость этих проблем настолько очевидна, что дальнейшее развитие различных форм деятельности требуют от нас анализа модели развития.</p>\r\n              <p>Значимость этих проблем настолько очевидна, что дальнейшее развитие различных форм деятельности требуют от нас анализа модели развития.</p>\r\n              <p>Таким образом постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития. Товарищи! консультация с широким активом способствует подготовки и реализации систем массового участия. Не следует, однако забывать, что консультация.</p>\r\n              <p>Идейные соображения высшего порядка, а также укрепление и развитие структуры позволяет выполнять важные задания по разработке дальнейших направлений развития. Значимость этих проблем настолько очевидна, что постоянный количественный рост и сфера нашей активности требуют определения и уточнения новых предложений.</p>',1,'',1),(2,'тэг1',1,'sdfdsfdsfds','dsfsdfsdf','2018-01-10','/files/tmpfiles/news1.jpg','   <p>Значимость этих проблем настолько очевидна, что дальнейшее развитие различных форм деятельности требуют от нас анализа модели развития. Равным образом реализация намеченных плановых заданий требуют от нас анализа позиций, занимаемых участниками в отношении поставленных задач. Равным образом рамки и место обучения кадров обеспечивает широкому кругу (специалистов) участие в формировании соответствующий условий активизации. Товарищи! консультация с широким активом позволяет оценить значение новых предложений.</p>\r\n            ','   <p>Значимость этих проблем настолько очевидна, что дальнейшее развитие различных форм деятельности требуют от нас анализа модели развития. Равным образом реализация намеченных плановых заданий требуют от нас анализа позиций, занимаемых участниками в отношении поставленных задач. Равным образом рамки и место обучения кадров обеспечивает широкому кругу (специалистов) участие в формировании соответствующий условий активизации. Товарищи! консультация с широким активом позволяет оценить значение новых предложений.</p>\r\n              <p>Равным образом укрепление и развитие структуры в значительной степени обуславливает создание существенных финансовых и административных условий. Разнообразный и богатый опыт реализация намеченных плановых заданий способствует подготовки и реализации существенных финансовых и административных условий.</p>\r\n              <p>Таким образом постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития.</p>\r\n              <p>Товарищи! консультация с широким активом способствует подготовки и реализации систем массового участия. Не следует, однако забывать, что консультация с широким активом требуют от нас анализа форм развития.Идейные со/</p>\r\n              <p>Значимость этих проблем настолько очевидна, что постоянный количественный рост и сфера нашей активности требуют определения и уточнения новых предложений. Равным образом реализация намеченных плановых заданий играет важную роль в формировании новых предложений.</p>\r\n              <p>Задача организации, в особенности же дальнейшее развитие различных форм деятельности влечет за собой процесс внедрения и модернизации направлений прогрессивного развития. Идейные соображения высшего порядка, а также начало повседневной работы по </p>\r\n              <img src=\"/themefrontend/template/assets/img/blog/inside.jpg\" alt=\"\" class=\"img-responsive blog-inside-img\">\r\n              <p>С другой стороны дальнейшее развитие различных форм деятельности требуют определения в сфере бла бла экономик и порядком надоедлевого текста. </p>\r\n              <p>Значимость этих проблем настолько очевидна, что дальнейшее развитие различных форм деятельности требуют от нас анализа модели развития.</p>\r\n              <p>Значимость этих проблем настолько очевидна, что дальнейшее развитие различных форм деятельности требуют от нас анализа модели развития.</p>\r\n              <p>Таким образом постоянный количественный рост и сфера нашей активности представляет собой интересный эксперимент проверки модели развития. Товарищи! консультация с широким активом способствует подготовки и реализации систем массового участия. Не следует, однако забывать, что консультация.</p>\r\n              <p>Идейные соображения высшего порядка, а также укрепление и развитие структуры позволяет выполнять важные задания по разработке дальнейших направлений развития. Значимость этих проблем настолько очевидна, что постоянный количественный рост и сфера нашей активности требуют определения и уточнения новых предложений.</p>',2,'',1);
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `others`
--

DROP TABLE IF EXISTS `others`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `others` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `content2` text,
  `title` varchar(200) DEFAULT NULL,
  `subtitle` varchar(200) DEFAULT NULL,
  `anonce` text,
  `content` text,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `others`
--

LOCK TABLES `others` WRITE;
/*!40000 ALTER TABLE `others` DISABLE KEYS */;
INSERT INTO `others` VALUES (1,NULL,'О проекте','Тут какая-то цитата','   <p class=\"text-red\">Тут должно быть краткое и самое важное описание проекта, хотят подробнее пусть жмут кнопку. Пойдет переход на страницу. На ту страницу которая в верхнем меню. Далее снизу будет просто бред написан, так как рыба.</p>\r\n          <p>Равным образом рамки и место обучения кадров представляет собой интересный эксперимент проверки модели развития. Повседневная практика показывает, что консультация с широким активом позволяет выполнять важные задания по разработке дальнейших направлений развития. Идейные соображения высшего порядка, а также укрепление и развитие структуры обеспечивает широкому кругу (специалистов) участие в формировании модели развития. Не следует, однако забывать, что рамки и место обучения кадров в значительной степени обуславливает создание модели развития. Не следует, однако забывать, что начало повседневной работы по формированию позиции требуют определения и уточнения существенных финансовых и административных условий. Разнообразный и богатый опыт начало повседневной работы по формированию позиции позволяет оценить значение новых предложений.</p>\r\n          <p>Значимость этих проблем настолько очевидна, что начало повседневной работы по формированию позиции позволяет оценить значение модели развития. Таким образом постоянный количественный рост и сфера нашей активности позволяет выполнять важные задания по разработке форм развития. Задача организации, в особенности же укрепление и развитие структуры требуют от нас анализа направлений прогрессивного развития.</p>','          <img src=\"/themefrontend/template/assets/img/cooperation/article_img.jpg\" alt=\"\" class=\"img-responsive zoomIn wow\">\r\n\r\n          <h3>Первая компания на рынке чего то там</h3>\r\n          <p>Тут ьексь о компании и какая она хорошая и так далее ниже текст рыба Повседневная практика показывает, что сложившаяся структура организации требуют определения и уточнения систем массового участия. Повседневная практика показывает, что укрепление и развитие структуры играет важную роль в формировании модели развития. Повседневная практика показывает, что постоянный количественный рост и сфера нашей активности обеспечивает широкому кругу (специалистов) участие в формировании соответствующий условий активизации. Задача организации, в особенности же рамки и место обучения кадров играет важную роль в формировании дальнейших направлений развития. Идейные и, в особенности же рамки и место обучения кадров играет</p>\r\n          <p>Повседневная практика показывает, что сложившаяся структура организации требуют определения и уточнения систем массового участия. Повседневная практика показывает, что укрепление и развитие структуры играет важную роль в формировании модели развития. Повседневная практика показывает, что постоянный количественный рост и сфера нашей активности обеспечивает широкому кругу (специалистов) участие в формировании соответствующий условий активизации. Задача организации, в особенности же рамки и место обучения кадров играет важную роль в формировании дальнейших направлений развития. Идейные соображения высшего порядка, а также сложившаяся структура организации требуют определения и уточнения существенных финансовых и административных условий. Не следует, однако забывать, что рамки и место обучения кадров требуют от нас анализа форм развития.</p>\r\n          <p>Не следует, однако забывать, что дальнейшее развитие различных форм деятельности играет важную роль в формировании форм развития. Не следует, однако забывать, что дальнейшее развитие различных форм деятельности позволяет выполнять важные задания по разработке позиций, занимаемых участниками в отношении поставленных задач. Равным образом постоянное информационно-пропагандистское обеспечение нашей деятельности позволяет выполнять важные задания по разработке модели развития. Разнообразный и богатый опыт начало повседневной работы по формированию позиции требуют определения и уточнения соответствующий условий активизации. Повседневная практика показывает, что постоянное информационно-пропагандистское обеспечение нашей деятельности влечет за собой процесс внедрения и модернизации соответствующий условий активизации. Не следует, однако забывать, что реализация намеченных плановых заданий в значительной степени обуславливает создание позиций, занимаемых участниками в отношении поставленных задач.</p>',1,'',1);
/*!40000 ALTER TABLE `others` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `social` text,
  `phone2` varchar(200) DEFAULT NULL,
  `phone1` varchar(200) DEFAULT NULL,
  `email2` varchar(200) DEFAULT NULL,
  `email1` varchar(200) DEFAULT NULL,
  `adress` varchar(200) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (2,'        <a href=\"#\" target=\"_blank\"><img src=\"/themefrontend/template/assets/img/telegram.png\" alt=\"telegram\"></a>\r\n                                <a href=\"#\" target=\"_blank\"><img src=\"/themefrontend/template/assets/img/viber.png\" alt=\"viber\"></a>\r\n                                <a href=\"#\" target=\"_blank\"><img src=\"/themefrontend/template/assets/img/facebook.png\" alt=\"facebook\"></a>','123123','123','asdasd@asdasd.com','asdasd@asdasd.com','Москва, метро Кукушкина, дом Колотушкина, переулок Пушкина','Контактная страница',2,'{\"namespace\":\"\\\\forms\\\\models\\\\FormModel\",\"static_method\":\"load\",\"title\":\"\\u041f\\u043e\\u043a\\u0430\\u0437\\u044b\\u0432\\u0430\\u0442\\u044c \\u0444\\u043e\\u0440\\u043c\\u0443 \\u041a\\u043e\\u043d\\u0442\\u0430\\u043a\\u0442\\u043d\\u0430\\u044f \\u0444\\u043e\\u0440\\u043c\\u0430\",\"id\":1,\"value\":\"form1\"}',1);
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partners`
--

DROP TABLE IF EXISTS `partners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `partners` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `link` varchar(200) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `category` int(11) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partners`
--

LOCK TABLES `partners` WRITE;
/*!40000 ALTER TABLE `partners` DISABLE KEYS */;
INSERT INTO `partners` VALUES (1,'Партнер 1','#','/files/tmpfiles/irisk.png',1,1,'',1),(2,'Партнер 2','#','/files/tmpfiles/irisk.png',1,2,'',1),(3,'Партнер 3','#','/files/tmpfiles/irisk.png',1,3,'',1),(4,'Партнер 4','#','/files/tmpfiles/irisk.png',1,4,'',1),(5,'Партнер 5','#','/files/tmpfiles/irisk.png',1,5,'',1),(6,'Партнер 6','#','/files/tmpfiles/irisk.png',1,6,'',1),(7,'Партнер 7','#','/files/tmpfiles/irisk.png',1,7,'',1),(8,'Партнер 8','#1','/files/tmpfiles/irisk.png',1,8,'',1),(9,'Партнер 9','#','/files/tmpfiles/irisk.png',1,9,'',1),(10,'Партнер 10','#','/files/tmpfiles/irisk.png',1,10,'',1);
/*!40000 ALTER TABLE `partners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `review` text,
  `name` varchar(200) DEFAULT NULL,
  `job` varchar(200) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,'Превосходная компания! Отличный сервис и ништяк работники, я доволен.','Antonio Buharetti','Менеджер по развитию LTD “Вишня лаботомийшен”','2018-01-09','/files/tmpfiles/user1.jpg',1,'',1),(2,'Превосходная компания! Отличный сервис и ништяк работники, я доволен.','Имя','Должность','2018-01-05','/files/tmpfiles/user1.jpg',2,'',1);
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `routes`
--

DROP TABLE IF EXISTS `routes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `routes` (
  `id_route` int(255) NOT NULL AUTO_INCREMENT,
  `old_url` varchar(255) NOT NULL,
  `new_url` varchar(255) NOT NULL,
  `meta_title` varchar(300) NOT NULL,
  `meta_keywords` varchar(255) NOT NULL,
  `meta_description` varchar(255) NOT NULL,
  PRIMARY KEY (`id_route`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `routes`
--

LOCK TABLES `routes` WRITE;
/*!40000 ALTER TABLE `routes` DISABLE KEYS */;
/*!40000 ALTER TABLE `routes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sliders`
--

DROP TABLE IF EXISTS `sliders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sliders` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `subtitle` varchar(200) DEFAULT NULL,
  `content` text,
  `link` varchar(200) DEFAULT NULL,
  `namelink` varchar(200) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sliders`
--

LOCK TABLES `sliders` WRITE;
/*!40000 ALTER TABLE `sliders` DISABLE KEYS */;
INSERT INTO `sliders` VALUES (1,'ДОБРО ПОЖАЛОВАТЬ НА ПРОЕКТ','BEAUTY LIBERTY','<p>Социальная сеть бьюти-индустрии обьеденяющая и там труляля и так далее.</p>','/','Войти в сеть','/files/tmpfiles/slide1.jpg',1,'',1),(2,'ДОБРО ПОЖАЛОВАТЬ НА ПРОЕКТ','BEAUTY LIBERTY','<p>Социальная сеть бьюти-индустрии обьеденяющая и там труляля и так далее.</p>','/','Войти в сеть','/files/tmpfiles/slide1.jpg',2,'',0);
/*!40000 ALTER TABLE `sliders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tags` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `tag` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
INSERT INTO `tags` VALUES (1,'тэг1',NULL,NULL,1),(2,'тэг2',NULL,NULL,1);
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team`
--

DROP TABLE IF EXISTS `team`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `team` (
  `last_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) DEFAULT NULL,
  `fullname` varchar(200) DEFAULT NULL,
  `job` varchar(200) DEFAULT NULL,
  `specialist` varchar(200) DEFAULT NULL,
  `xperience` varchar(200) DEFAULT NULL,
  `photo` varchar(200) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `expert` varchar(200) DEFAULT NULL,
  `skills` varchar(200) DEFAULT NULL,
  `about` text,
  `adress` varchar(200) DEFAULT NULL,
  `email1` varchar(200) DEFAULT NULL,
  `email2` varchar(200) DEFAULT NULL,
  `phone1` varchar(200) DEFAULT NULL,
  `phone2` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `action` blob,
  `enable` int(11) DEFAULT '0',
  `content` text,
  PRIMARY KEY (`last_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team`
--

LOCK TABLES `team` WRITE;
/*!40000 ALTER TABLE `team` DISABLE KEYS */;
INSERT INTO `team` VALUES (1,'Евлампия Грун','Евлампия Грун 123123','Администратор','Редактор','3+ года','/files/tmpfiles/team1.jpg',28,' Косметика, мода, крема','Администратирование и редактирование порталов','<p>Добро пожаловать! Я Евлампия и чем то там занимаюсь на портале и так далее. Мне нравится банить ваши странички.</p>\r\n<p>И тут какой то еще текст, ну типа вкратце на три строчки и бла бла бла. И тут какой то еще текст, ну типа вкратце на три строчки и бла бла бла. И тут какой то еще текст, ну типа вкратце на три строчки и бла бла бла.</p>','Россия , г.Москва  Мясницкая ул., 24','email@noibiz.com','email@noibiz.com','123123123','666666',1,'',1,'<div class=\"row user-description\">\r\n<div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n<h3>Квалификация</h3>\r\n<ul class=\"list-custom\">\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация Квалификация Квалификация</li>\r\n</ul>\r\n</div>\r\n<!-- //.col-* -->\r\n<div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n<h3>Специализация</h3>\r\n<ul class=\"list-custom\">\r\n<li>Специализация Специализация</li>\r\n<li>Специализация Специализация Специализация</li>\r\n<li>Специализация Специализация</li>\r\n<li>Специализация Специализация Специализация Специализация</li>\r\n</ul>\r\n</div>\r\n<!-- //.col-* -->\r\n<div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n<h3>Достижения</h3>\r\n<ul class=\"list-custom\">\r\n<li>Достижения Достижения</li>\r\n<li>Достижения Достижения Достижения</li>\r\n<li>Достижения Достижения Достижения</li>\r\n<li>Достижения Достижения</li>\r\n<li>Достижения Достижения Достижения Достижения</li>\r\n</ul>\r\n</div>\r\n<!-- //.col-* --></div>\r\n<!-- //.row.user-description -->\r\n<blockquote>Тут у нас цитата или изречение, на три строчки, просто так красивее! или на 2 пофиг)) ну в общем как то так, дальше рыба текст. По своей сути рыбатекст является альтернативой традиционному lorem ipsum, который вызывает у некторых клиентов недоумение при попытках прочитать рыбу.</blockquote>'),(2,'Евлампия 12','Евлампия 12  5555','Программист','Редактор','3+ года','/files/tmpfiles/team1.jpg',28,' Косметика, мода, крема','Администратирование и редактирование порталов','<p>Добро пожаловать! Я Евлампия и чем то там занимаюсь на портале и так далее. Мне нравится банить ваши странички.</p>\r\n<p>И тут какой то еще текст, ну типа вкратце на три строчки и бла бла бла. И тут какой то еще текст, ну типа вкратце на три строчки и бла бла бла. И тут какой то еще текст, ну типа вкратце на три строчки и бла бла бла.</p>','Россия , г.Москва  Мясницкая ул., 24','email@noibiz.com','email@noibiz.com','123123123','666666',2,'',1,'<div class=\"row user-description\">\r\n<div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n<h3>Квалификация</h3>\r\n<ul class=\"list-custom\">\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация</li>\r\n<li>Квалификация Квалификация Квалификация Квалификация</li>\r\n</ul>\r\n</div>\r\n<!-- //.col-* -->\r\n<div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n<h3>Специализация</h3>\r\n<ul class=\"list-custom\">\r\n<li>Специализация Специализация</li>\r\n<li>Специализация Специализация Специализация</li>\r\n<li>Специализация Специализация</li>\r\n<li>Специализация Специализация Специализация Специализация</li>\r\n</ul>\r\n</div>\r\n<!-- //.col-* -->\r\n<div class=\"col-lg-4 col-md-4 col-sm-4 col-xs-12\">\r\n<h3>Достижения</h3>\r\n<ul class=\"list-custom\">\r\n<li>Достижения Достижения</li>\r\n<li>Достижения Достижения Достижения</li>\r\n<li>Достижения Достижения Достижения</li>\r\n<li>Достижения Достижения</li>\r\n<li>Достижения Достижения Достижения Достижения</li>\r\n</ul>\r\n</div>\r\n<!-- //.col-* --></div>\r\n<!-- //.row.user-description -->\r\n<blockquote>Тут у нас цитата или изречение, на три строчки, просто так красивее! или на 2 пофиг)) ну в общем как то так, дальше рыба текст. По своей сути рыбатекст является альтернативой традиционному lorem ipsum, который вызывает у некторых клиентов недоумение при попытках прочитать рыбу.</blockquote>'),(3,'sdfsdfdsfs d','sdfsdf ','sdf sdf ','sdfsd f','sdfdsf ','/files/tmpfiles/team1.jpg',11,'sdfdsf','sdfsdf','sdfdsfdsf','sdfdsf','asda@asdasd.com','asda@asdasd.com','123123','123123',3,'',1,'sdfsdfs'),(4,'sdfsdf','sdfsdfdsfsdf','sdfsdfsdf','sdfsdfsdf','sdfsdfds','/files/tmpfiles/team1.jpg',12,'dfsdfsdf','sdfsdfsdf','sdfsdfdsfdsf','asdasdasd','asda@asdasd.com','asda@asdasd.com','123123','123123',4,'',1,'sdfsdfdsfdsfdsfdsfdsfdsf'),(5,'sdfsdfsdf','sdfsdfsdf','sdf sdf ','sdfsdfsdf','sdfsdfdsf','/files/tmpfiles/team1.jpg',12,'sdfsdfsdf','sdfsdfdsf','sdfsdfsdfdsf','sdfsdf','email@noibiz.com','email@noibiz.com','123123','123123',5,'',1,'sdfdsfsdfsdfsdf'),(6,'asdasdasd','asdasd','asdasd','asdasd','asdasd','/files/tmpfiles/team1.jpg',12,'asdasdasdasd','asdasdasda','asdasdasdasd','asdasdasd','email@noibiz.com','email@noibiz.com','32131231','123123123',6,'',1,'sdadsasdasdasd'),(7,'asdasdasdasd','asdasdas','adasdasdasd','asdasdad','asdasdasd','/files/tmpfiles/team1.jpg',12,'1213123','asdasdasd','asdasd','email@noibiz.com','email@noibiz.com','email@noibiz.com','email@noibiz.com','email@noibiz.com',7,'',1,'asdasdasdas'),(8,'adasdasdasdasd','asdasdasdasdd','asasdasdasdasdad','aasdasdasdasdasd','asdasdasdasdasdasdasd','/files/tmpfiles/team1.jpg',12,'adasdsadasd','asdasdasd','asdasdasd','asdasd','email@noibiz.com','email@noibiz.com','email@noibiz.com','email@noibiz.com',8,'',1,'asdasd');
/*!40000 ALTER TABLE `team` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(45) DEFAULT NULL,
  `name` varchar(45) DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  `hash_enable` int(11) DEFAULT '0',
  `hash_type` varchar(45) DEFAULT NULL,
  `hash_check` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_UNIQUE` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2018-01-12  2:07:37
