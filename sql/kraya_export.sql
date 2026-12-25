
CREATE DATABASE  `kraya` 

USE `kraya`;


DROP TABLE IF EXISTS `client`;

CREATE TABLE `client` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(40) NOT NULL,
  `prenom` varchar(40) NOT NULL,
  `telephone` char(10) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `ville` varchar(60) NOT NULL,
  `date_permis` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `telephone` (`telephone`),
  CONSTRAINT `ck_client_tel` CHECK (`telephone` regexp '^06[0-9]{8}$')
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `client` WRITE;

INSERT INTO `client` VALUES
(1,'El Amrani','Karim','0612345601','karim.elamrani@exemple.ma','Nador','2015-06-12'),
(2,'Benali','Sara','0623456702','sara.benali@exemple.ma','Nador','2019-03-04'),
(3,'Ouazzani','Mehdi','0634567803','mehdi.ouazzani@exemple.ma','Selouane','2012-11-20'),
(4,'Haddou','Nadia','0645678904','nadia.haddou@exemple.ma','Nador','2020-09-15'),
(5,'Martin','Julien','0656789005','julien.martin@exemple.fr','Lyon','2010-01-08'),
(6,'Ait Brahim','Youssra','0667890106','youssra.aitbrahim@exemple.ma','Zaio','2018-07-30'),
(7,'Tahiri','Omar','0678901207','omar.tahiri@exemple.ma','Nador','2016-05-22'),
(8,'Rahmouni','Imane','0689012308','imane.rahmouni@exemple.ma','Al Hoceima','2021-02-11'),
(9,'Garcia','Lucia','0690123409','lucia.garcia@exemple.es','Malaga','2014-10-03'),
(10,'Bouzid','Anas','0601234510','anas.bouzid@exemple.ma','Nador','2022-12-01');

UNLOCK TABLES;


DROP TABLE IF EXISTS `entretien`;

CREATE TABLE `entretien` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vehicule_id` int(11) NOT NULL,
  `type_entretien` varchar(60) NOT NULL,
  `date_prevue` date NOT NULL,
  `date_realisee` date DEFAULT NULL,
  `cout` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_entretien_vehicule` (`vehicule_id`),
  CONSTRAINT `fk_entretien_vehicule` FOREIGN KEY (`vehicule_id`) REFERENCES `vehicule` (`id`),
  CONSTRAINT `ck_entretien_cout` CHECK (`cout` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



LOCK TABLES `entretien` WRITE;

INSERT INTO `entretien` VALUES
(1,1,'vidange','2026-09-20','2026-09-20',45000),
(2,4,'pneus','2026-10-05','2026-10-06',180000),
(3,6,'revision','2026-10-28','2026-10-29',120000),
(4,5,'freins','2026-11-05','2026-11-05',65000),
(5,2,'vidange','2026-11-18','2026-11-18',40000),
(6,3,'controle technique','2026-12-28',NULL,30000),
(7,4,'courroie distribution','2027-01-08',NULL,250000),
(8,1,'vidange','2027-01-02',NULL,45000),
(9,6,'revision','2027-03-15',NULL,120000);

UNLOCK TABLES;


DROP TABLE IF EXISTS `paiement`;

CREATE TABLE `paiement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reservation_id` int(11) NOT NULL,
  `date_paiement` date NOT NULL,
  `montant` int(11) NOT NULL,
  `mode` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_paiement_resa` (`reservation_id`),
  CONSTRAINT `fk_paiement_resa` FOREIGN KEY (`reservation_id`) REFERENCES `reservation` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ck_paiement_montant` CHECK (`montant` > 0),
  CONSTRAINT `ck_paiement_mode` CHECK (`mode` in ('especes','carte','virement'))
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




LOCK TABLES `paiement` WRITE;

INSERT INTO `paiement` VALUES
(1,1,'2026-09-08',75000,'especes'),
(2,2,'2026-09-10',300000,'carte'),
(3,2,'2026-09-20',300000,'carte'),
(4,3,'2026-09-14',60000,'especes'),
(5,4,'2026-09-25',315000,'virement'),
(6,5,'2026-10-01',84000,'especes'),
(7,6,'2026-10-12',350000,'carte'),
(8,7,'2026-10-12',60000,'especes'),
(9,9,'2026-10-23',180000,'carte'),
(10,10,'2026-11-02',225000,'virement'),
(11,11,'2026-11-07',70000,'especes'),
(12,12,'2026-11-15',100000,'especes'),
(13,13,'2026-11-16',50000,'especes'),
(14,14,'2026-11-24',240000,'carte'),
(15,16,'2026-12-10',140000,'especes'),
(16,17,'2026-12-12',100000,'especes'),
(17,19,'2026-12-01',200000,'virement'),
(18,12,'2026-11-30',40000,'especes');

UNLOCK TABLES;



DROP TABLE IF EXISTS `reservation`;

CREATE TABLE `reservation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `vehicule_id` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `prix_jour_applique` int(11) NOT NULL,
  `caution` int(11) NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'enattente',
  `date_creation` date NOT NULL DEFAULT curdate(),
  PRIMARY KEY (`id`),
  KEY `fk_resa_client` (`client_id`),
  KEY `fk_resa_vehicule` (`vehicule_id`),
  CONSTRAINT `fk_resa_client` FOREIGN KEY (`client_id`) REFERENCES `client` (`id`),
  CONSTRAINT `fk_resa_vehicule` FOREIGN KEY (`vehicule_id`) REFERENCES `vehicule` (`id`),
  CONSTRAINT `ck_resa_prix` CHECK (`prix_jour_applique` between 20000 and 80000),
  CONSTRAINT `ck_resa_caut` CHECK (`caution` between 0 and 500000),
  CONSTRAINT `ck_resa_statut` CHECK (`statut` in ('enattente','confirmee','encours','terminee','annulee')),
  CONSTRAINT `ck_resa_dates` CHECK (`date_fin` > `date_debut`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `reservation` WRITE;

INSERT INTO `reservation` VALUES
(1,1,1,'2026-09-05','2026-09-08',25000,200000,'terminee','2026-09-01'),
(2,5,6,'2026-09-10','2026-09-20',60000,500000,'terminee','2026-09-05'),
(3,2,2,'2026-09-12','2026-09-14',30000,150000,'terminee','2026-09-09'),
(4,7,5,'2026-09-18','2026-09-25',45000,300000,'terminee','2026-09-14'),
(5,3,4,'2026-09-28','2026-10-01',28000,0,'terminee','2026-09-25'),
(6,9,3,'2026-10-02','2026-10-12',35000,250000,'terminee','2026-09-28'),
(7,1,2,'2026-10-10','2026-10-12',30000,150000,'terminee','2026-10-06'),
(8,4,1,'2026-10-15','2026-10-18',25000,200000,'annulee','2026-10-10'),
(9,7,6,'2026-10-20','2026-10-23',60000,400000,'terminee','2026-10-16'),
(10,6,5,'2026-10-28','2026-11-02',45000,300000,'terminee','2026-10-24'),
(11,8,3,'2026-11-05','2026-11-07',35000,200000,'terminee','2026-11-01'),
(12,2,4,'2026-11-10','2026-11-15',28000,150000,'terminee','2026-11-06'),
(13,7,1,'2026-11-14','2026-11-16',25000,200000,'terminee','2026-11-11'),
(14,1,6,'2026-11-20','2026-11-24',60000,400000,'terminee','2026-11-15'),
(15,5,5,'2026-12-01','2026-12-05',45000,300000,'annulee','2026-11-25'),
(16,3,3,'2026-12-10','2026-12-18',35000,200000,'encours','2026-12-05'),
(17,4,1,'2026-12-12','2026-12-20',25000,200000,'encours','2026-12-08'),
(18,6,2,'2026-12-19','2026-12-22',30000,150000,'confirmee','2026-12-10'),
(19,9,6,'2026-12-23','2027-01-03',60000,500000,'confirmee','2026-12-01'),
(20,8,4,'2026-12-26','2026-12-28',28000,150000,'enattente','2026-12-12'),
(21,7,5,'2027-01-05','2027-01-09',45000,300000,'confirmee','2026-12-13'),
(22,2,1,'2027-01-15','2027-01-17',25000,200000,'enattente','2026-12-14'),
(23,6,3,'2026-12-15','2026-12-17',35000,200000,'encours','2026-12-11');

UNLOCK TABLES;



DROP TABLE IF EXISTS `vehicule`;

CREATE TABLE `vehicule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `immatriculation` varchar(10) NOT NULL,
  `marque` varchar(40) NOT NULL,
  `modele` varchar(40) NOT NULL,
  `annee` smallint(6) NOT NULL,
  `carburant` varchar(20) NOT NULL,
  `couleur` varchar(30) NOT NULL,
  `prix_jour` int(11) NOT NULL,
  `kilometrage` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `immatriculation` (`immatriculation`),
  CONSTRAINT `ck_vehicule_immat` CHECK (cast(`immatriculation` as char charset binary) regexp '^[0-9]{5}-[A-Z]-[0-9]$'),
  CONSTRAINT `ck_vehicule_annee` CHECK (`annee` between 1990 and 2026),
  CONSTRAINT `ck_vehicule_prix` CHECK (`prix_jour` between 20000 and 80000),
  CONSTRAINT `ck_vehicule_km` CHECK (`kilometrage` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `vehicule` WRITE;

INSERT INTO `vehicule` VALUES
(1,'48213-A-6','Dacia','Logan',2021,'diesel','blanc',25000,45200),
(2,'51877-B-6','Renault','Clio 5',2022,'essence','gris',30000,31800),
(3,'60342-A-6','Peugeot','208',2023,'essence','rouge',35000,18900),
(4,'37129-D-6','Hyundai','Accent',2020,'diesel','noir',28000,78400),
(5,'55901-B-6','Dacia','Duster',2022,'diesel','bleu',45000,40150),
(6,'62458-A-6','Toyota','Corolla Hybride',2024,'hybride','blanc',60000,9600);

UNLOCK TABLES;
