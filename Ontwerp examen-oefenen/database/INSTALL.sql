-- ============================================================
-- Habibi's Halal Hub - Volledige database installatie
-- 1. Selecteer database "habibi's halal hub" in phpMyAdmin (links)
-- 2. Ga naar tab SQL en plak deze code
-- 3. Klik Uitvoeren
-- Test-wachtwoord: password
-- ============================================================

SET NAMES utf8mb4;

-- Als de database nog niet bestaat, maak deze aan:
CREATE DATABASE IF NOT EXISTS `habibi's halal hub` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `habibi's halal hub`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `audit_log`;
DROP TABLE IF EXISTS `baraka_punten_transacties`;
DROP TABLE IF EXISTS `klant_badges`;
DROP TABLE IF EXISTS `winkelmand`;
DROP TABLE IF EXISTS `product_houdbaarheid`;
DROP TABLE IF EXISTS `bestelregels`;
DROP TABLE IF EXISTS `bestellingen`;
DROP TABLE IF EXISTS `leverancier_product`;
DROP TABLE IF EXISTS `producten`;
DROP TABLE IF EXISTS `bezorgadressen`;
DROP TABLE IF EXISTS `klanten`;
DROP TABLE IF EXISTS `leveranciers`;
DROP TABLE IF EXISTS `categorieen`;
DROP TABLE IF EXISTS `gebruikers`;

CREATE TABLE `gebruikers` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `wachtwoord_hash` varchar(255) NOT NULL,
  `rol` enum('directie','medewerker','klant') NOT NULL,
  `klant_id` int(11) UNSIGNED DEFAULT NULL,
  `actief` tinyint(1) NOT NULL DEFAULT 1,
  `laatste_login` datetime DEFAULT NULL,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `rol` (`rol`),
  KEY `klant_id` (`klant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `klanten` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED NOT NULL,
  `voornaam` varchar(100) NOT NULL,
  `achternaam` varchar(100) NOT NULL,
  `telefoon` varchar(20) DEFAULT NULL,
  `dieetwensen` varchar(255) DEFAULT NULL,
  `allergenen` varchar(255) DEFAULT NULL,
  `religie` varchar(50) DEFAULT NULL,
  `voorkeur_categorieen` varchar(255) DEFAULT NULL,
  `baraka_punten` int(11) NOT NULL DEFAULT 0,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `gewijzigd_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `klanten_user_fk` FOREIGN KEY (`user_id`) REFERENCES `gebruikers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bezorgadressen` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `klant_id` int(11) UNSIGNED NOT NULL,
  `straat` varchar(100) NOT NULL,
  `huisnummer` varchar(20) NOT NULL,
  `toevoeging` varchar(20) DEFAULT NULL,
  `postcode` varchar(20) NOT NULL,
  `plaats` varchar(100) NOT NULL,
  `land` varchar(100) NOT NULL DEFAULT 'Nederland',
  `is_standaard` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `klant_id` (`klant_id`),
  CONSTRAINT `bezorgadressen_klant_fk` FOREIGN KEY (`klant_id`) REFERENCES `klanten` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `leveranciers` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` enum('importeur','groothandel','halal_slachterij','merk_distributeur') NOT NULL,
  `bedrijfsnaam` varchar(200) NOT NULL,
  `contactpersoon` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `telefoon` varchar(20) DEFAULT NULL,
  `locatie` varchar(150) DEFAULT NULL,
  `actief` tinyint(1) NOT NULL DEFAULT 1,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `gewijzigd_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categorieen` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `naam` varchar(100) NOT NULL,
  `beschrijving` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `naam` (`naam`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `producten` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `productnummer` varchar(50) NOT NULL,
  `productnaam` varchar(200) NOT NULL,
  `categorie_id` int(11) UNSIGNED NOT NULL,
  `herkomst_regio` enum('Afrika','Azie') NOT NULL,
  `prijs` decimal(10,2) NOT NULL,
  `voorraad` int(11) NOT NULL DEFAULT 0,
  `halal_gecertificeerd` tinyint(1) NOT NULL DEFAULT 0,
  `productstatus` enum('beschikbaar','uitverkocht','tijdelijk_niet_leverbaar') NOT NULL DEFAULT 'beschikbaar',
  `allergenen_info` varchar(255) DEFAULT NULL,
  `beschrijving` text,
  `afbeelding_url` varchar(500) DEFAULT NULL,
  `is_aanbieding` tinyint(1) NOT NULL DEFAULT 0,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `gewijzigd_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `productnummer` (`productnummer`),
  KEY `categorie_id` (`categorie_id`),
  CONSTRAINT `producten_categorie_fk` FOREIGN KEY (`categorie_id`) REFERENCES `categorieen` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `leverancier_product` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `leverancier_id` int(11) UNSIGNED NOT NULL,
  `product_id` int(11) UNSIGNED NOT NULL,
  `inkoopprijs` decimal(10,2) DEFAULT NULL,
  `levertijd_dagen` int(11) DEFAULT NULL,
  `halal_certificering_opt` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `leverancier_product` (`leverancier_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `lp_leverancier_fk` FOREIGN KEY (`leverancier_id`) REFERENCES `leveranciers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lp_product_fk` FOREIGN KEY (`product_id`) REFERENCES `producten` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bestellingen` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `bestelnummer` varchar(50) NOT NULL,
  `klant_id` int(11) UNSIGNED NOT NULL,
  `bezorgadres_id` int(11) UNSIGNED DEFAULT NULL,
  `besteldatum` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `bezorgdatum` date DEFAULT NULL,
  `bezorgtijdvak` varchar(50) DEFAULT NULL,
  `totaalprijs` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('nieuw','in_behandeling','verzonden','geleverd','geannuleerd') NOT NULL DEFAULT 'nieuw',
  `korting_baraka` decimal(10,2) NOT NULL DEFAULT 0.00,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `gewijzigd_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bestelnummer` (`bestelnummer`),
  KEY `klant_id` (`klant_id`),
  KEY `status` (`status`),
  CONSTRAINT `bestellingen_klant_fk` FOREIGN KEY (`klant_id`) REFERENCES `klanten` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bestellingen_adres_fk` FOREIGN KEY (`bezorgadres_id`) REFERENCES `bezorgadressen` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bestelregels` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `bestelling_id` int(11) UNSIGNED NOT NULL,
  `product_id` int(11) UNSIGNED NOT NULL,
  `aantal` int(11) NOT NULL,
  `eenheidsprijs` decimal(10,2) NOT NULL,
  `totaalregel` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `bestelling_id` (`bestelling_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `bestelregels_bestelling_fk` FOREIGN KEY (`bestelling_id`) REFERENCES `bestellingen` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bestelregels_product_fk` FOREIGN KEY (`product_id`) REFERENCES `producten` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `baraka_achievements` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `naam` varchar(100) NOT NULL,
  `beschrijving` text,
  `type` enum('badge','korting','gratis_product','bonusbundel') NOT NULL,
  `mijlpaal_type` varchar(50) DEFAULT NULL,
  `mijlpaal_waarde` int(11) DEFAULT NULL,
  `beloning_waarde` decimal(10,2) DEFAULT NULL,
  `beloning_omschrijving` varchar(255) DEFAULT NULL,
  `actief` tinyint(1) NOT NULL DEFAULT 1,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `klant_badges` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `klant_id` int(11) UNSIGNED NOT NULL,
  `achievement_id` int(11) UNSIGNED NOT NULL,
  `behaald_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `klant_achievement` (`klant_id`,`achievement_id`),
  KEY `achievement_id` (`achievement_id`),
  CONSTRAINT `klant_badges_klant_fk` FOREIGN KEY (`klant_id`) REFERENCES `klanten` (`id`) ON DELETE CASCADE,
  CONSTRAINT `klant_badges_achievement_fk` FOREIGN KEY (`achievement_id`) REFERENCES `baraka_achievements` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `baraka_punten_transacties` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `klant_id` int(11) UNSIGNED NOT NULL,
  `punten` int(11) NOT NULL,
  `type` enum('verdiend','gebruikt','bonus','correctie') NOT NULL,
  `bestelling_id` int(11) UNSIGNED DEFAULT NULL,
  `beschrijving` varchar(255) DEFAULT NULL,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `klant_id` (`klant_id`),
  CONSTRAINT `punten_klant_fk` FOREIGN KEY (`klant_id`) REFERENCES `klanten` (`id`) ON DELETE CASCADE,
  CONSTRAINT `punten_bestelling_fk` FOREIGN KEY (`bestelling_id`) REFERENCES `bestellingen` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_houdbaarheid` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` int(11) UNSIGNED NOT NULL,
  `batch_code` varchar(50) DEFAULT NULL,
  `houdbaar_tot` date NOT NULL,
  `aantal` int(11) NOT NULL DEFAULT 0,
  `geregistreerd_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `houdbaarheid_product_fk` FOREIGN KEY (`product_id`) REFERENCES `producten` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `winkelmand` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `klant_id` int(11) UNSIGNED NOT NULL,
  `product_id` int(11) UNSIGNED NOT NULL,
  `aantal` int(11) NOT NULL DEFAULT 1,
  `toegevoegd_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `klant_product` (`klant_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `winkelmand_klant_fk` FOREIGN KEY (`klant_id`) REFERENCES `klanten` (`id`) ON DELETE CASCADE,
  CONSTRAINT `winkelmand_product_fk` FOREIGN KEY (`product_id`) REFERENCES `producten` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_log` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `gebruiker_id` int(11) UNSIGNED DEFAULT NULL,
  `actie` varchar(100) NOT NULL,
  `tabel` varchar(50) DEFAULT NULL,
  `record_id` int(11) UNSIGNED DEFAULT NULL,
  `oude_waarde` text,
  `nieuwe_waarde` text,
  `ip_adres` varchar(45) DEFAULT NULL,
  `tijdstip` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `gebruiker_id` (`gebruiker_id`),
  KEY `tijdstip` (`tijdstip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `categorieen` (`naam`, `beschrijving`) VALUES
('Kruiden', 'Specerijen en kruiden'),
('Rijst', 'Rijstsoorten'),
('Sauzen', 'Sauzen en pastes'),
('Snacks', 'Halal snacks'),
('Vlees', 'Halal vleesproducten'),
('Traditioneel', 'Traditionele ingrediënten');

INSERT INTO `gebruikers` (`email`, `wachtwoord_hash`, `rol`, `klant_id`, `actief`) VALUES
('directie@habibishalalhub.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'directie', NULL, 1),
('medewerker@habibishalalhub.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'medewerker', NULL, 1),
('klant@voorbeeld.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'klant', NULL, 1);

SET @user_klant_id = LAST_INSERT_ID();
INSERT INTO `klanten` (`user_id`, `voornaam`, `achternaam`, `telefoon`, `dieetwensen`, `allergenen`, `religie`, `voorkeur_categorieen`, `baraka_punten`) VALUES
(@user_klant_id, 'Ahmed', 'Hassan', '0612345678', 'halal', 'noten', 'islam', 'Kruiden,Rijst', 0);
SET @klant_id = LAST_INSERT_ID();
UPDATE `gebruikers` SET `klant_id` = @klant_id WHERE `id` = @user_klant_id;

INSERT INTO `bezorgadressen` (`klant_id`, `straat`, `huisnummer`, `postcode`, `plaats`, `land`, `is_standaard`) VALUES
(@klant_id, 'Halalstraat', '42', '1234 AB', 'Amsterdam', 'Nederland', 1);

INSERT INTO `leveranciers` (`type`, `bedrijfsnaam`, `contactpersoon`, `email`, `telefoon`, `locatie`) VALUES
('importeur', 'Afrikaanse Specerijen Import B.V.', 'Fatima Okonkwo', 'info@afrikaspecerijen.nl', '020-1234567', 'Amsterdam, Nederland'),
('groothandel', 'Halal Groothandel Noord', 'Yusuf Demir', 'verkoop@halalnoord.nl', '050-7654321', 'Groningen, Nederland'),
('halal_slachterij', 'Halal Slagerij Al Rahman', 'Omar Al Rahman', 'contact@alrahman.nl', '010-9876543', 'Rotterdam, Nederland'),
('merk_distributeur', 'Asian Flavours Distribution', 'Lin Chen', 'sales@asianflavours.nl', '030-5551234', 'Utrecht, Nederland');

INSERT INTO `producten` (`productnummer`, `productnaam`, `categorie_id`, `herkomst_regio`, `prijs`, `voorraad`, `halal_gecertificeerd`, `productstatus`, `allergenen_info`, `beschrijving`, `is_aanbieding`) VALUES
('KR-001', 'Berbere kruidenmix', 1, 'Afrika', 4.99, 120, 1, 'beschikbaar', NULL, 'Ethiopische kruidenmix', 0),
('KR-002', 'Ras el Hanout', 1, 'Afrika', 5.49, 80, 1, 'beschikbaar', NULL, 'Marokkaanse specerijenmix', 1),
('RJ-001', 'Jasmijn rijst 1kg', 2, 'Azie', 3.29, 200, 1, 'beschikbaar', NULL, 'Fragante jasmijnrijst', 0),
('RJ-002', 'Basmati rijst 2kg', 2, 'Azie', 4.99, 150, 1, 'beschikbaar', NULL, 'Lange korrel basmati', 0),
('SZ-001', 'Sambal Oelek', 3, 'Azie', 2.99, 100, 1, 'beschikbaar', 'peper', 'Pittige sambal', 0),
('SZ-002', 'Harissa paste', 3, 'Afrika', 3.49, 90, 1, 'beschikbaar', NULL, 'Tunisische harissa', 0),
('SN-001', 'Halal bitterballen', 4, 'Afrika', 5.99, 60, 1, 'beschikbaar', 'gluten', 'Kruidige bitterballen', 0),
('VL-001', 'Halal kipfilet 500g', 5, 'Afrika', 6.99, 40, 1, 'beschikbaar', NULL, 'Verse halal kipfilet', 0);

INSERT INTO `leverancier_product` (`leverancier_id`, `product_id`, `inkoopprijs`, `levertijd_dagen`, `halal_certificering_opt`) VALUES
(1, 1, 2.50, 7, 'HALAL certified'),
(1, 2, 2.80, 7, 'HALAL certified'),
(4, 3, 1.80, 5, 'HALAL certified'),
(4, 4, 2.50, 5, 'HALAL certified'),
(4, 5, 1.20, 5, NULL),
(1, 6, 1.50, 7, NULL),
(2, 7, 3.00, 3, 'HALAL certified'),
(2, 8, 4.00, 2, 'HALAL certified');

INSERT INTO `baraka_achievements` (`naam`, `beschrijving`, `type`, `mijlpaal_type`, `mijlpaal_waarde`, `beloning_waarde`, `beloning_omschrijving`) VALUES
('Eerste bestelling', 'Plaats je eerste bestelling', 'badge', 'eerste_bestelling', 1, NULL, NULL),
('10 bestellingen', '10 bestellingen geplaatst', 'badge', 'aantal_bestellingen', 10, NULL, NULL),
('Ontdekkingsreiziger', 'Producten uit 3 categorieën besteld', 'badge', 'categorieen', 3, NULL, NULL),
('5% korting', '5% korting op volgende bestelling', 'korting', NULL, NULL, 5.00, '5% korting'),
('10% korting', '10% korting na 5 bestellingen', 'korting', 'aantal_bestellingen', 5, 10.00, '10% korting'),
('Gratis product', 'Gratis product bij 10 bestellingen', 'gratis_product', 'aantal_bestellingen', 10, NULL, 'Kies een gratis product t.w.v. max €5');
