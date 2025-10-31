--
-- DROP SCHEMA `db_paccperu`;
--

CREATE SCHEMA `db_paccperu` DEFAULT CHARACTER SET latin1 COLLATE latin1_spanish_ci;

--
ALTER TABLE `db_paccperu`.`noticias` RENAME TO  `db_paccperu`.`tnoticias`;
ALTER TABLE `db_paccperu`.`publicaciones` RENAME TO  `db_paccperu`.`tpublicaciones`;
ALTER TABLE `db_paccperu`.`biblioteca_virtual` RENAME TO  `db_paccperu`.`tbiblioteca_virtual`;
--

USE `db_paccperu`;

--
-- Dumping data for table `usuarios`
--
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `nombres_apellidos` varchar(500) COLLATE utf8_spanish_ci NOT NULL,
  `correo_electronico` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `contraseña` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `activo` tinyint(1) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

INSERT INTO `usuarios` VALUES 
(1,'Luis Amos','luisamos7@gmail.com','5b6fdf3ec6e9a9984fd330f46aa30958',1,'2015-01-01'),
(2,'Carol Silva','carol.silva@helvetas.org','c93ccd78b2076528346216b3b2f701e6',1,'2016-02-03');

--
-- Table structure for table `noticias`
--

DROP TABLE IF EXISTS `noticias`;
CREATE TABLE `noticias` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(500) NOT NULL,
  `descripcion` text,
  `url_caratula` varchar(500) NOT NULL,
  `idioma` varchar(10) DEFAULT 'Español',
  `tipo` varchar(10) NOT NULL,  
  `fecha` date NOT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8;

INSERT INTO noticias (titulo,descripcion,url_caratula,tipo,idioma,fecha)
SELECT titulo,descripcion,url_caratula,tipo,idioma,fecha from tnoticias;


--
-- Table structure for table `publicaciones`
--

DROP TABLE IF EXISTS `publicaciones`;
CREATE TABLE `publicaciones` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(500) NOT NULL,
  `descripcion` text NOT NULL,
  `url_caratula` varchar(500) NOT NULL,
  `url_pdf` varchar(500) NOT NULL,  
  `tipo` int(3) NOT NULL,
  `idioma` varchar(10) DEFAULT 'Español',
  `fecha` date NOT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8;

INSERT INTO publicaciones (titulo,descripcion,url_caratula, url_pdf,tipo,idioma,fecha)
SELECT titulo,descripcion,url_caratula, url_pdf,tipo,idioma,fecha from tpublicaciones;

--
-- Table structure for table `diplomados_cursos`
--

DROP TABLE IF EXISTS `diplomados_cursos`;
CREATE TABLE `diplomados_cursos` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(500) NOT NULL,
  `descripcion` text NOT NULL,  
  `url_caratula` varchar(500) NOT NULL,  
  `url_pdf` varchar(500) NOT NULL,  
  `modulo` int(2) NOT NULL,
  `sesion` int(2) NOT NULL,
  `tipo` int(1) NOT NULL,
  `idioma` varchar(10) DEFAULT 'Español',
  `fecha` date NOT NULL,
  `padre` int(11) DEFAULT NULL,
  PRIMARY KEY (`codigo`),
  FOREIGN KEY (`padre`) REFERENCES galeria_imagenes(codigo) ON DELETE CASCADE
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8;

--
-- Table structure for table `biblioteca_virtual`
--

DROP TABLE IF EXISTS `biblioteca_virtual`;
CREATE TABLE `biblioteca_virtual` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(500) NOT NULL,
  `autor` varchar(500) NOT NULL,  
  `descripcion` text,
  `fecha_edicion` date NOT NULL,
  `url_caratula` varchar(500) NOT NULL,
  `url_pdf` varchar(500) NOT NULL,
  `tipo` int(1) NOT NULL,
  `idioma` varchar(10) DEFAULT 'Español',
  PRIMARY KEY (`codigo`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8;

INSERT INTO biblioteca_virtual (titulo,autor,descripcion,fecha_edicion,url_pdf,url_caratula,tipo,idioma)
SELECT titulo,autor,descripcion,fecha_edicion,url_pdf,url_caratula,tipo,idioma from tbiblioteca_virtual;

--
-- Table structure for table `galeria_imagenes`
--

DROP TABLE IF EXISTS `galeria_imagenes`;
CREATE TABLE `galeria_imagenes` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(500) NOT NULL,  
  `url_caratula` varchar(500) NOT NULL,
  `fase` varchar(3) NOT NULL,
  `idioma` varchar(10) DEFAULT 'Español',
  `fecha` date NOT NULL,
  `padre` int(11) DEFAULT NULL,
  PRIMARY KEY (`codigo`),
  FOREIGN KEY (`padre`) REFERENCES galeria_imagenes(codigo) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8;

INSERT INTO `galeria_imagenes` (codigo,titulo,fecha,url_caratula,fase,padre) VALUES 
(1,'Concurso campesino','2012-04-12','imagenes/galerias/portada1.png','1',null),
(2,'Concurso de instituciones educativas','2014-04-12','imagenes/galerias/portada2.png','1',null),
(3,'Concurso Huacrahuacho','2014-04-12','imagenes/galerias/portada3.png','1',null),
(4,'Concurso Mollebamba','2014-04-12','imagenes/galerias/portada4.png','1',null),
(5,'Concurso Unanchista Uywasun','2014-04-12','imagenes/galerias/portada5.png','1',null),
(6,'Cursos de Capacitación','2014-04-12','imagenes/galerias/portada6.png','1',null),
(7,'Elaboración de planes de desarrollo locales','2014-04-12','imagenes/galerias/portada7.png','1',null),
(8,'Estrategia Regional de Cambio Climático Región Apurímac','2014-04-12','imagenes/galerias/portada8.png','1',null),
(9,'Estrateria Regional de Cambio Climático Región Cusco','2014-04-12','imagenes/galerias/portada9.png','1',null),
(10,'Estrategias Regionales','2014-04-12','imagenes/galerias/portada10.png','1',null),
(11,'Interclimas Regionales','2014-04-12','imagenes/galerias/portada11.png','1',null),
(12,'Programa de formación de líderes comunicatarios','2014-04-12','imagenes/galerias/portada12.png','1',null),
(13,'Programa de formación de videastas','2014-04-12','imagenes/galerias/portada13.png','1',null),
(14,'Proyectos de inversión','2014-04-12','imagenes/galerias/portada14.png','1',null),
(15,'Concurso buenas prácticas frente al cambio climático en el medio rural','2014-09-10','imagenes/galerias/portada15.jpg','2',null),
(16,'Construcción de la Agenda de Investigación Regional','2014-09-10','imagenes/galerias/portada16.jpg','2',null),
(17,'Curso de capacitación con Yachachips FONCODES','2014-09-10','imagenes/galerias/portada17.jpg','2',null),
(18,'Diálogo Ambiental Cusco','2014-09-10','imagenes/galerias/portada18.jpg','2',null),
(19,'Diálogo intergubernamental','2014-09-10','imagenes/galerias/portada19.jpg','2',null),
(20,'Entrega de manuales técnicos FONCODES','2014-09-10','imagenes/galerias/portada20.jpg','2',null),
(21,'Instalación del CORECC Cusco','2014-09-10','imagenes/galerias/portada21.jpg','2',null),
(22,'Monitoreo Hidrologico Microcuenca Mollebamba','2014-09-10','imagenes/galerias/portada22.jpg','2',null),
(23,'Presentación de ruta de trabajo hacia un Acuerdo por el Cusco 2015 -2018','2014-09-10','imagenes/galerias/portada23.jpeg','2',null),
(24,'Presentacion de la segunda fase del PACC','2014-09-10','imagenes/galerias/portada24.jpg','2',null),
(25,'Segundo Congreso Internacional de terrazas','2014-09-10','imagenes/galerias/portada25.jpg','2',null),
(26,'Taller de capacitación MEF','2014-09-10','imagenes/galerias/portada26.jpg','2',null);

INSERT INTO `galeria_imagenes` (fase,padre,titulo,fecha,url_caratula) VALUES (1,1,'','2014-01-06','imagenes/galerias/106.jpg'),(2,1,'','2014-01-06','imagenes/galerias/107.jpg'),(3,1,'','2014-01-06','imagenes/galerias/108.jpg'),(4,1,'','2014-01-06','imagenes/galerias/109.jpg'),(5,1,'','2014-01-06','imagenes/galerias/110.jpg'),(6,1,'','2014-01-06','imagenes/galerias/111.jpg'),(7,2,'','2014-01-06','imagenes/galerias/1.jpg'),(8,2,'','2014-01-06','imagenes/galerias/2.jpg'),(9,2,'','2014-01-06','imagenes/galerias/3.jpg'),(10,2,'','2014-01-06','imagenes/galerias/4.jpg'),(11,3,'','2014-01-06','imagenes/galerias/12.jpg'),(12,3,'','2014-01-06','imagenes/galerias/13.jpg'),(13,3,'','2014-01-06','imagenes/galerias/14.jpg'),(14,3,'','2014-01-06','imagenes/galerias/15.jpg'),(15,3,'','2014-01-06','imagenes/galerias/16.jpg'),(16,3,'','2014-01-06','imagenes/galerias/17.jpg'),(17,3,'','2014-01-06','imagenes/galerias/18.jpg'),(18,3,'','2014-01-06','imagenes/galerias/19.jpg'),(19,3,'','2014-01-06','imagenes/galerias/20.jpg'),(20,3,'','2014-01-06','imagenes/galerias/21.jpg'),(21,3,'','2014-01-06','imagenes/galerias/22.jpg'),(22,3,'','2014-01-06','imagenes/galerias/23.jpg'),(23,3,'','2014-01-06','imagenes/galerias/24.jpg'),(24,3,'','2014-01-06','imagenes/galerias/25.jpg'),(25,3,'','2014-01-06','imagenes/galerias/26.jpg'),(26,3,'','2014-01-06','imagenes/galerias/27.jpg'),(27,3,'','2014-01-06','imagenes/galerias/28.jpg'),(28,3,'','2014-01-06','imagenes/galerias/29.jpg'),(29,3,'','2014-01-06','imagenes/galerias/30.jpg'),(30,3,'','2014-01-06','imagenes/galerias/31.jpg'),(31,3,'','2014-01-06','imagenes/galerias/32.jpg'),(32,3,'','2014-01-06','imagenes/galerias/33.jpg'),(33,3,'','2014-01-06','imagenes/galerias/34.jpg'),(34,3,'','2014-01-06','imagenes/galerias/35.jpg'),(37,3,'','2014-01-06','imagenes/galerias/38.jpg'),(38,3,'','2014-01-06','imagenes/galerias/39.jpg'),(39,3,'','2014-01-06','imagenes/galerias/40.jpg'),(40,3,'','2014-01-06','imagenes/galerias/41.jpg'),(41,3,'','2014-01-06','imagenes/galerias/42.jpg'),(42,3,'','2014-01-06','imagenes/galerias/43.jpg'),(43,3,'','2014-01-06','imagenes/galerias/44.jpg'),(44,3,'','2014-01-06','imagenes/galerias/45.jpg'),(45,3,'','2014-01-06','imagenes/galerias/46.jpg'),(47,3,'','2014-01-06','imagenes/galerias/48.jpg'),(49,4,'','2014-01-06','imagenes/galerias/50.jpg'),(50,4,'','2014-01-06','imagenes/galerias/51.jpg'),(51,4,'','2014-01-06','imagenes/galerias/52.jpg'),(52,4,'','2014-01-06','imagenes/galerias/53.jpg'),(53,4,'','2014-01-06','imagenes/galerias/54.jpg'),(54,4,'','2014-01-06','imagenes/galerias/55.jpg'),(55,4,'','2014-01-06','imagenes/galerias/56.jpg'),(56,4,'','2014-01-06','imagenes/galerias/57.jpg'),(57,4,'','2014-01-06','imagenes/galerias/58.jpg'),(58,4,'','2014-01-06','imagenes/galerias/59.jpg'),(59,4,'','2014-01-06','imagenes/galerias/60.jpg'),(60,4,'','2014-01-06','imagenes/galerias/61.jpg'),(61,4,'','2014-01-06','imagenes/galerias/62.jpg'),(62,4,'','2014-01-06','imagenes/galerias/63.jpg'),(63,4,'','2014-01-06','imagenes/galerias/64.jpg'),(64,4,'','2014-01-06','imagenes/galerias/65.jpg'),(65,4,'','2014-01-06','imagenes/galerias/66.jpg'),(66,4,'','2014-01-06','imagenes/galerias/67.jpg'),(67,4,'','2014-01-06','imagenes/galerias/68.jpg'),(68,4,'','2014-01-06','imagenes/galerias/69.jpg'),(69,4,'','2014-01-06','imagenes/galerias/70.jpg'),(70,4,'','2014-01-06','imagenes/galerias/71.jpg'),(71,4,'','2014-01-06','imagenes/galerias/72.jpg'),(72,4,'','2014-01-06','imagenes/galerias/73.jpg'),(73,4,'','2014-01-06','imagenes/galerias/74.jpg'),(74,4,'','2014-01-06','imagenes/galerias/75.jpg'),(75,4,'','2014-01-06','imagenes/galerias/76.jpg'),(76,4,'','2014-01-06','imagenes/galerias/77.jpg'),(77,4,'','2014-01-06','imagenes/galerias/78.jpg'),(78,4,'','2014-01-06','imagenes/galerias/79.jpg'),(79,4,'','2014-01-06','imagenes/galerias/80.jpg'),(81,4,'','2014-01-06','imagenes/galerias/82.jpg'),(82,4,'','2014-01-06','imagenes/galerias/83.jpg'),(83,4,'','2014-01-06','imagenes/galerias/84.jpg'),(84,4,'','2014-01-06','imagenes/galerias/85.jpg'),(85,4,'','2014-01-06','imagenes/galerias/86.jpg'),(86,4,'','2014-01-06','imagenes/galerias/87.jpg'),(87,4,'','2014-01-06','imagenes/galerias/88.jpg'),(88,4,'','2014-01-06','imagenes/galerias/89.jpg'),(89,4,'','2014-01-06','imagenes/galerias/90.jpg'),(90,4,'','2014-01-06','imagenes/galerias/91.jpg'),(91,4,'','2014-01-06','imagenes/galerias/92.jpg'),(92,4,'','2014-01-06','imagenes/galerias/93.jpg'),(93,4,'','2014-01-06','imagenes/galerias/94.jpg'),(94,4,'','2014-01-06','imagenes/galerias/95.jpg'),(95,4,'','2014-01-06','imagenes/galerias/96.jpg'),(96,4,'','2014-01-06','imagenes/galerias/97.jpg'),(97,4,'','2014-01-06','imagenes/galerias/98.jpg'),(98,4,'','2014-01-06','imagenes/galerias/99.jpg'),(99,4,'','2014-01-06','imagenes/galerias/100.jpg'),(100,4,'','2014-01-06','imagenes/galerias/101.jpg'),(101,4,'','2014-01-06','imagenes/galerias/102.jpg'),(102,4,'','2014-01-06','imagenes/galerias/103.jpg'),(103,4,'','2014-01-06','imagenes/galerias/104.jpg'),(104,4,'','2014-01-06','imagenes/galerias/105.jpg'),(105,5,'','2014-01-06','imagenes/galerias/5.jpg'),(106,5,'','2014-01-06','imagenes/galerias/6.jpg'),(107,5,'','2014-01-06','imagenes/galerias/7.jpg'),(108,5,'','2014-01-06','imagenes/galerias/8.jpg'),(109,5,'','2014-01-06','imagenes/galerias/9.jpg'),(110,6,'','2014-01-06','imagenes/galerias/112.jpg'),(111,6,'','2014-01-06','imagenes/galerias/113.jpg'),(112,6,'','2014-01-06','imagenes/galerias/114.jpg'),(113,6,'','2014-01-06','imagenes/galerias/115.jpg'),(114,6,'','2014-01-06','imagenes/galerias/116.jpg'),(115,6,'','2014-01-06','imagenes/galerias/117.jpg'),(116,6,'','2014-01-06','imagenes/galerias/118.jpg'),(117,6,'','2014-01-06','imagenes/galerias/119.jpg'),(118,7,'','2014-01-06','imagenes/galerias/120.jpg'),(119,8,'','2014-01-06','imagenes/galerias/121.jpg'),(120,8,'','2014-01-06','imagenes/galerias/122.jpg'),(122,8,'','2014-01-06','imagenes/galerias/124.jpg'),(123,8,'','2014-01-06','imagenes/galerias/125.jpg'),(124,8,'','2014-01-06','imagenes/galerias/126.jpg'),(125,8,'','2014-01-06','imagenes/galerias/127.jpg'),(126,9,'','2014-01-06','imagenes/galerias/128.jpg'),(127,9,'','2014-01-06','imagenes/galerias/129.jpg'),(128,9,'','2014-01-06','imagenes/galerias/130.jpg'),(129,9,'','2014-01-06','imagenes/galerias/131.jpg'),(130,9,'','2014-01-06','imagenes/galerias/132.jpg'),(131,9,'','2014-01-06','imagenes/galerias/133.jpg'),(132,9,'','2014-01-06','imagenes/galerias/134.jpg'),(133,9,'','2014-01-06','imagenes/galerias/135.jpg'),(134,9,'','2014-01-06','imagenes/galerias/136.jpg'),(135,10,'','2014-01-06','imagenes/galerias/137.jpg'),(136,10,'','2014-01-06','imagenes/galerias/138.jpg'),(137,10,'','2014-01-06','imagenes/galerias/139.jpg'),(138,10,'','2014-01-06','imagenes/galerias/140.jpg'),(139,10,'','2014-01-06','imagenes/galerias/141.jpg'),(140,10,'','2014-01-06','imagenes/galerias/142.jpg'),(141,10,'','2014-01-06','imagenes/galerias/143.jpg'),(142,10,'','2014-01-06','imagenes/galerias/144.jpg'),(144,10,'','2014-01-06','imagenes/galerias/146.jpg'),(145,10,'','2014-01-06','imagenes/galerias/147.jpg'),(146,10,'','2014-01-06','imagenes/galerias/148.jpg'),(147,10,'','2014-01-06','imagenes/galerias/149.jpg'),(148,10,'','2014-01-06','imagenes/galerias/150.jpg'),(149,10,'','2014-01-06','imagenes/galerias/151.jpg'),(150,10,'','2014-01-06','imagenes/galerias/152.jpg'),(151,10,'','2014-01-06','imagenes/galerias/153.jpg'),(152,10,'','2014-01-06','imagenes/galerias/154.jpg'),(153,10,'','2014-01-06','imagenes/galerias/155.jpg'),(154,10,'','2014-01-06','imagenes/galerias/156.jpg'),(168,12,'','2014-01-06','imagenes/galerias/170.jpg'),(169,12,'','2014-01-06','imagenes/galerias/171.jpg'),(170,12,'','2014-01-06','imagenes/galerias/172.jpg'),(171,12,'','2014-01-06','imagenes/galerias/173.jpg'),(172,12,'','2014-01-06','imagenes/galerias/174.jpg'),(173,12,'','2014-01-06','imagenes/galerias/175.jpg'),(174,12,'','2014-01-06','imagenes/galerias/176.jpg'),(175,12,'','2014-01-06','imagenes/galerias/177.jpg'),(176,12,'','2014-01-06','imagenes/galerias/178.jpg'),(177,12,'','2014-01-06','imagenes/galerias/179.jpg'),(178,12,'','2014-01-06','imagenes/galerias/180.jpg'),(179,12,'','2014-01-06','imagenes/galerias/181.jpg'),(180,12,'','2014-01-06','imagenes/galerias/182.jpg'),(181,12,'','2014-01-06','imagenes/galerias/183.jpg'),(182,12,'','2014-01-06','imagenes/galerias/184.jpg'),(183,12,'','2014-01-06','imagenes/galerias/185.jpg'),(184,12,'','2014-01-06','imagenes/galerias/186.jpg'),(185,13,'','2014-01-06','imagenes/galerias/187.jpg'),(186,13,'','2014-01-06','imagenes/galerias/188.jpg'),(187,13,'','2014-01-06','imagenes/galerias/189.jpg'),(188,13,'','2014-01-06','imagenes/galerias/190.jpg'),(189,13,'','2014-01-06','imagenes/galerias/191.jpg'),(190,15,'','2014-11-06','imagenes/galerias/373.jpg'),(191,15,'','2014-11-06','imagenes/galerias/374.jpg'),(192,15,'','2014-11-06','imagenes/galerias/375.jpg'),(193,15,'','2014-11-06','imagenes/galerias/376.jpg'),(194,15,'','2014-11-06','imagenes/galerias/377.jpg'),(195,15,'','2014-11-06','imagenes/galerias/378.jpg'),(196,15,'','2014-11-06','imagenes/galerias/379.jpg'),(197,16,'','2014-11-06','imagenes/galerias/380.jpg'),(198,16,'','2014-11-06','imagenes/galerias/381.jpg'),(199,16,'','2014-11-06','imagenes/galerias/382.jpg'),(200,16,'','2014-11-06','imagenes/galerias/383.jpg'),(201,16,'','2014-11-06','imagenes/galerias/384.jpg'),(202,16,'','2014-11-06','imagenes/galerias/385.jpg'),(203,17,'','2014-11-06','imagenes/galerias/386.jpg'),(204,17,'','2014-11-06','imagenes/galerias/206.jpg'),(205,17,'','2014-11-06','imagenes/galerias/207.jpg'),(206,17,'','2014-11-06','imagenes/galerias/208.jpg'),(207,17,'','2014-11-06','imagenes/galerias/209.jpg'),(208,17,'','2014-11-06','imagenes/galerias/210.jpg'),(209,17,'','2014-11-06','/209.jpg'),(210,17,'','2014-11-06','imagenes/galerias/212.jpg'),(211,17,'','2014-11-06','imagenes/galerias/213.jpg'),(212,17,'','2014-11-06','imagenes/galerias/214.jpg'),(213,17,'','2014-11-06','imagenes/galerias/215.jpg'),(214,17,'','2014-11-06','imagenes/galerias/216.jpg'),(215,17,'','2014-11-06','imagenes/galerias/217.jpg'),(216,17,'','2014-11-06','imagenes/galerias/218.jpg'),(217,17,'','2014-11-06','imagenes/galerias/219.jpg'),(218,17,'','2014-11-06','imagenes/galerias/220.jpg'),(219,17,'','2014-11-06','imagenes/galerias/221.jpg'),(220,17,'','2014-11-06','imagenes/galerias/222.jpg'),(221,17,'','2014-11-06','imagenes/galerias/223.jpg'),(222,17,'','2014-11-06','imagenes/galerias/224.jpg'),(223,17,'','2014-11-06','imagenes/galerias/225.jpg'),(224,17,'','2014-11-06','imagenes/galerias/226.jpg'),(225,17,'','2014-11-06','imagenes/galerias/227.jpg'),(226,17,'','2014-11-06','imagenes/galerias/228.jpg'),(227,17,'','2014-11-06','imagenes/galerias/229.jpg'),(228,17,'','2014-11-06','imagenes/galerias/230.jpg'),(229,17,'','2014-11-06','imagenes/galerias/231.jpg'),(230,17,'','2014-11-06','imagenes/galerias/232.jpg'),(231,17,'','2014-11-06','imagenes/galerias/233.jpg'),(232,17,'','2014-11-06','imagenes/galerias/234.jpg'),(233,17,'','2014-11-06','imagenes/galerias/235.jpg'),(234,17,'','2014-11-06','imagenes/galerias/236.jpg'),(235,17,'','2014-11-06','imagenes/galerias/237.jpg'),(236,18,'','2014-11-06','imagenes/galerias/238.jpg'),(237,18,'','2014-11-06','imagenes/galerias/239.jpg'),(238,18,'','2014-11-06','imagenes/galerias/240.jpg'),(239,18,'','2014-11-06','imagenes/galerias/241.jpg'),(240,18,'','2014-11-06','imagenes/galerias/242.jpg'),(241,18,'','2014-11-06','imagenes/galerias/243.jpg'),(242,18,'','2014-11-06','imagenes/galerias/244.jpg'),(243,18,'','2014-11-06','imagenes/galerias/245.jpg'),(244,18,'','2014-11-06','imagenes/galerias/246.jpg'),(245,18,'','2014-11-06','imagenes/galerias/247.jpg'),(246,18,'','2014-11-06','imagenes/galerias/248.jpg'),(247,18,'','2014-11-06','imagenes/galerias/249.jpg'),(248,18,'','2014-11-06','imagenes/galerias/250.jpg'),(249,18,'','2014-11-06','imagenes/galerias/251.jpg'),(250,19,'','2014-11-06','imagenes/galerias/252.jpg'),(251,19,'','2014-11-06','imagenes/galerias/253.jpg'),(252,19,'','2014-11-06','imagenes/galerias/254.jpg'),(253,19,'','2014-11-06','imagenes/galerias/255.jpg'),(254,19,'','2014-11-06','imagenes/galerias/256.jpg'),(255,19,'','2014-11-06','imagenes/galerias/257.jpg'),(256,20,'','2014-11-06','imagenes/galerias/258.jpg'),(257,20,'','2014-11-06','imagenes/galerias/259.jpg'),(258,20,'','2014-11-06','imagenes/galerias/260.jpg'),(259,20,'','2014-11-06','imagenes/galerias/261.jpg'),(260,20,'','2014-11-06','imagenes/galerias/262.jpg'),(261,20,'','2014-11-06','imagenes/galerias/263.jpg'),(262,20,'','2014-11-06','imagenes/galerias/264.jpg'),(263,20,'','2014-11-06','imagenes/galerias/265.jpg'),(264,21,'','2014-11-06','imagenes/galerias/266.jpg'),(265,21,'','2014-11-06','imagenes/galerias/267.jpg'),(266,21,'','2014-11-06','imagenes/galerias/268.jpg'),(267,21,'','2014-11-06','imagenes/galerias/269.jpg'),(268,21,'','2014-11-06','imagenes/galerias/270.jpg'),(269,21,'','2014-11-06','imagenes/galerias/271.jpg'),(270,21,'','2014-11-06','imagenes/galerias/272.jpg'),(271,21,'','2014-11-06','imagenes/galerias/273.jpg'),(272,21,'','2014-11-06','imagenes/galerias/274.jpg'),(273,21,'','2014-11-06','imagenes/galerias/275.jpg'),(274,21,'','2014-11-06','imagenes/galerias/276.jpg'),(275,21,'','2014-11-06','imagenes/galerias/277.jpg'),(276,22,'','2014-11-06','imagenes/galerias/278.jpg'),(277,22,'','2014-11-06','imagenes/galerias/279.jpg'),(278,22,'','2014-11-06','imagenes/galerias/280.jpg'),(279,22,'','2014-11-06','imagenes/galerias/281.jpg'),(280,22,'','2014-11-06','imagenes/galerias/282.jpg'),(281,22,'','2014-11-06','imagenes/galerias/283.jpg'),(282,22,'','2014-11-06','imagenes/galerias/284.jpg'),(283,22,'','2014-11-06','imagenes/galerias/285.jpg'),(284,22,'','2014-11-06','imagenes/galerias/286.jpg'),(285,22,'','2014-11-06','imagenes/galerias/287.jpg'),(286,22,'','2014-11-06','imagenes/galerias/288.jpg'),(287,22,'','2014-11-06','imagenes/galerias/289.jpg'),(288,22,'','2014-11-06','imagenes/galerias/290.jpg'),(289,23,'','2014-11-06','imagenes/galerias/291.jepg'),(290,23,'','2014-11-06','imagenes/galerias/292.jepg'),(291,23,'','2014-11-06','imagenes/galerias/293.jepg'),(292,23,'','2014-11-06','imagenes/galerias/294.jepg'),(293,23,'','2014-11-06','imagenes/galerias/295.jepg'),(294,24,'','2014-11-06','imagenes/galerias/296.jpg'),(295,24,'','2014-11-06','imagenes/galerias/297.jpg'),(296,24,'','2014-11-06','imagenes/galerias/298.jpg'),(297,24,'','2014-11-06','imagenes/galerias/299.jpg'),(298,24,'','2014-11-06','imagenes/galerias/300.jpg'),(299,24,'','2014-11-06','imagenes/galerias/301.jpg'),(300,24,'','2014-11-06','imagenes/galerias/302.jpg'),(301,24,'','2014-11-06','imagenes/galerias/303.jpg'),(302,24,'','2014-11-06','imagenes/galerias/304.jpg'),(303,24,'','2014-11-06','imagenes/galerias/305.jpg'),(304,24,'','2014-11-06','imagenes/galerias/306.jpg'),(305,24,'','2014-11-06','imagenes/galerias/307.jpg'),(306,24,'','2014-11-06','imagenes/galerias/308.jpg'),(307,24,'','2014-11-06','imagenes/galerias/309.jpg'),(308,24,'','2014-11-06','imagenes/galerias/310.jpg'),(309,25,'','2014-11-06','imagenes/galerias/311.jpg'),(310,25,'','2014-11-06','imagenes/galerias/312.jpg'),(311,25,'','2014-11-06','imagenes/galerias/313.jpg'),(312,25,'','2014-11-06','imagenes/galerias/314.jpg'),(313,25,'','2014-11-06','imagenes/galerias/315.jpg'),(314,25,'','2014-11-06','imagenes/galerias/316.jpg'),(315,25,'','2014-11-06','imagenes/galerias/317.jpg'),(316,25,'','2014-11-06','imagenes/galerias/318.jpg'),(317,25,'','2014-11-06','imagenes/galerias/319.jpg'),(318,25,'','2014-11-06','imagenes/galerias/320.jpg'),(319,25,'','2014-11-06','imagenes/galerias/321.jpg'),(320,25,'','2014-11-06','imagenes/galerias/322.jpg'),(321,25,'','2014-11-06','imagenes/galerias/323.jpg'),(322,25,'','2014-11-06','imagenes/galerias/324.jpg'),(323,25,'','2014-11-06','imagenes/galerias/325.jpg'),(324,25,'','2014-11-06','imagenes/galerias/326.jpg'),(325,25,'','2014-11-06','imagenes/galerias/327.jpg'),(326,25,'','2014-11-06','imagenes/galerias/328.jpg'),(327,25,'','2014-11-06','imagenes/galerias/329.jpg'),(328,25,'','2014-11-06','imagenes/galerias/330.jpg'),(329,25,'','2014-11-06','imagenes/galerias/331.jpg'),(330,25,'','2014-11-06','imagenes/galerias/332.jpg'),(331,25,'','2014-11-06','imagenes/galerias/333.jpg'),(332,25,'','2014-11-06','imagenes/galerias/334.jpg'),(333,25,'','2014-11-06','imagenes/galerias/335.jpg'),(334,25,'','2014-11-06','imagenes/galerias/336.jpg'),(335,25,'','2014-11-06','imagenes/galerias/337.jpg'),(336,25,'','2014-11-06','imagenes/galerias/338.jpg'),(337,25,'','2014-11-06','imagenes/galerias/339.jpg'),(338,25,'','2014-11-06','imagenes/galerias/340.jpg'),(339,25,'','2014-11-06','imagenes/galerias/341.jpg'),(340,25,'','2014-11-06','imagenes/galerias/342.jpg'),(341,25,'','2014-11-06','imagenes/galerias/343.jpg'),(342,25,'','2014-11-06','imagenes/galerias/344.jpg'),(343,25,'','2014-11-06','imagenes/galerias/345.jpg'),(344,25,'','2014-11-06','imagenes/galerias/346.jpg'),(345,25,'','2014-11-06','imagenes/galerias/347.jpg'),(346,25,'','2014-11-06','imagenes/galerias/348.jpg'),(347,25,'','2014-11-06','imagenes/galerias/349.jpg'),(348,25,'','2014-11-06','imagenes/galerias/350.jpg'),(349,25,'','2014-11-06','imagenes/galerias/351.jpg'),(350,25,'','2014-11-06','imagenes/galerias/352.jpg'),(351,25,'','2014-11-06','imagenes/galerias/353.jpg'),(352,25,'','2014-11-06','imagenes/galerias/354.jpg'),(353,25,'','2014-11-06','imagenes/galerias/355.jpg'),(354,25,'','2014-11-06','imagenes/galerias/356.jpg'),(355,25,'','2014-11-06','imagenes/galerias/357.jpg'),(356,25,'','2014-11-06','imagenes/galerias/358.jpg'),(357,25,'','2014-11-06','imagenes/galerias/359.jpg'),(358,25,'','2014-11-06','imagenes/galerias/360.jpg'),(359,25,'','2014-11-06','imagenes/galerias/361.jpg'),(360,26,'','2014-11-06','imagenes/galerias/362.jpg'),(361,26,'','2014-11-06','imagenes/galerias/363.jpg'),(362,26,'','2014-11-06','imagenes/galerias/364.jpg'),(363,26,'','2014-11-06','imagenes/galerias/365.jpg'),(364,26,'','2014-11-06','imagenes/galerias/366.jpg'),(365,26,'','2014-11-06','imagenes/galerias/367.jpg'),(366,26,'','2014-11-06','imagenes/galerias/368.jpg'),(367,26,'','2014-11-06','imagenes/galerias/369.jpg'),(368,26,'','2014-11-06','imagenes/galerias/370.jpg'),(369,26,'','2014-11-06','imagenes/galerias/371.jpg'),(370,26,'','2014-11-06','imagenes/galerias/372.jpg');

UPDATE db_paccperu.galeria_imagenes SET fase = '' WHERE padre IS NOT NULL;

--
-- Table structure for table `videos`
--

DROP TABLE IF EXISTS `videos`;
CREATE TABLE `videos` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(500) NOT NULL,
  `url` varchar(500) NOT NULL,  
  `idioma` varchar(10) DEFAULT 'Español',
  `fecha` date NOT NULL DEFAULT '2015-01-01',
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO videos (titulo,url,idioma) VALUES
('InterClima Cusco 2013: Cambio Climático y sus impactos en el agua','https://www.youtube.com/embed/V3n-33hBwnE','Español'),
('Interclima Región Cusco 2013: Cambio Climático y sus impactos en los sistemas productivos','https://www.youtube.com/embed/VOdViUOCpD0','Español'),
('InterClima Región Cusco 2013: Riesgo de desastres en un contexto de cambio climático','https://www.youtube.com/embed/mmFqx-xgKfs','Español'),
('Interclima Apurímac 2013: Cambio Climático y Agua','https://www.youtube.com/embed/HnSWFUw1j-8','Español'),
('InterClima Región Apurímac 2013:Cambio Climático y sus impactos en los sistemas productivos','https://www.youtube.com/embed/-Yvi5V1Va4k','Español'),
('InterClima Región Apurímac 2013: Riesgo de desastres en un contexto de cambio climático','https://www.youtube.com/embed/4iGxoXuennE','Español'),
('Chacrita de mi tierra dulce 1 de 2','https://www.youtube.com/embed/qZCdUw3-VeQ','Español'),
('Chacrita de mi Tierra Dulce 2 de 2','https://www.youtube.com/embed/2sn19HsCE1Y','Español'),
('Adaptación al cambio climático en ecosistemas de montaña. Caso: Los Andes del Perú','https://www.youtube.com/embed/wITrnv2019Y','Español'),
('El clima ya no es como antes en castellano','https://www.youtube.com/embed/28iL0ySxh7Y','Español'),
('El clima ya no es como antes en ingles','https://www.youtube.com/embed/pXrkVxTJRK8','Ingles'),
('Concurso campesino Apu Ritti Raymi - Microcuenca Mollebamba Apurímac','https://www.youtube.com/embed/8gO2AG-So9s','Español'),
('Experiencia en adaptación al cambio climático en el distrito de Checca y Kunturkanki','https://www.youtube.com/embed/oPNj0cNzsbw','Español'),
('Conociendo la Microcuenca Mollebamba','https://www.youtube.com/embed/2uctE1xYvVk','Español'),
('Nuestra vivencia en la microcuenca Huacrahuacho','https://www.youtube.com/embed/4aU_OUeZYa0','Español'),
('Revalorando nuestros productos andinos ante el cambio climático','https://www.youtube.com/embed/riNKDM9Cg9E','Español'),
('Yachaykusun','https://www.youtube.com/embed/47b9Q_46ht0','Español'),
('Video Buenas Prácticas','https://www.youtube.com/embed/pEXKQbV__3g','Español');

--
-- Table structure for table `enlace`
--

DROP TABLE IF EXISTS `enlace`;
CREATE TABLE `enlace` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(500) NOT NULL,
  `url_caratula` varchar(500) NOT NULL,
  `url` varchar(500) NOT NULL,
  `idioma` varchar(10) DEFAULT 'Español',
  `activo` tinyint(1) NOT NULL,  
  `fecha` date NOT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO enlace (titulo,url_caratula,url,activo,fecha) VALUES
('Pon de tu parte','imagenes/enlaces/1.png','http://pondetuparte.com/',1,'2015-05-01'),
('Infobrief PACC Perú','imagenes/enlaces/2.jpg','http://www.paccperu.org.pe/publicaciones/tipo/13/',1,'2015-04-01');
--
-- Table structure for table `alerta`
--

DROP TABLE IF EXISTS `alerta`;
CREATE TABLE `alerta` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(500) NOT NULL,
  `url_caratula` varchar(500) NOT NULL,
  `url` varchar(500) NOT NULL,
  `idioma` varchar(10) DEFAULT 'Español',
  `activo` tinyint(1) NOT NULL,  
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO alerta (titulo,url_caratula,url,activo) VALUES
('Trabaja con conostros','imagenes/alertas/1.jpg','http://www.paccperu.org.pe',0),
('Premio Nacional del Ambiente - Antonio Brack Egg','imagenes/alertas/2.jpg','http://www.paccperu.org.pe',0),
('Feliz navidad 2015','imagenes/alertas/3.jpg','http://www.paccperu.org.pe',0),
('Seminario Nacional de Siembra y Cosecha de Agua','imagenes/alertas/4.jpg','http://www.paccperu.org.pe',0);


--
DROP TABLE `db_paccperu`.`tnoticias`;
DROP TABLE `db_paccperu`.`tpublicaciones`;
DROP TABLE `db_paccperu`.`tbiblioteca_virtual`;
--

DROP TABLE `db_paccperu`.`noticias`;
DROP TABLE `db_paccperu`.`publicaciones`;
DROP TABLE `db_paccperu`.`biblioteca_virtual`;
DROP TABLE `db_paccperu`.`alerta`;
DROP TABLE `db_paccperu`.`diplomados_cursos`;
DROP TABLE `db_paccperu`.`enlace`;
DROP TABLE `db_paccperu`.`galeria_imagenes`;
DROP TABLE `db_paccperu`.`usuarios`;
DROP TABLE `db_paccperu`.`videos`;