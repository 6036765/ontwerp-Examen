-- ============================================================
-- Habibi's Halal Hub - Database Schema
-- Voor gebruik in phpMyAdmin (MySQL/MariaDB)
-- AVG-proof: persoonsgegevens, toegangsrechten, audit
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- Gebruikers (inloggen: directie, medewerker, klant)
-- Klanten moeten door directie goedgekeurd worden (actief=1)
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Klanten (persoonlijke gegevens, voorkeuren, Baraka)
-- AVG: alleen noodzakelijke velden; voorkeuren voor filtering
-- ------------------------------------------------------------
CREATE TABLE `klanten` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED NOT NULL,
  `voornaam` varchar(100) NOT NULL,
  `achternaam` varchar(100) NOT NULL,
  `telefoon` varchar(20) DEFAULT NULL,
  `dieetwensen` varchar(255) DEFAULT NULL COMMENT 'bijv. vegetarisch, halal',
  `allergenen` varchar(255) DEFAULT NULL COMMENT 'bijv. noten, gluten',
  `religie` varchar(50) DEFAULT NULL COMMENT 'islam, jodendom, anders - voor halal/kosjer',
  `voorkeur_categorieen` varchar(255) DEFAULT NULL COMMENT 'favoriete categorieën',
  `baraka_punten` int(11) NOT NULL DEFAULT 0,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `gewijzigd_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `klanten_user_fk` FOREIGN KEY (`user_id`) REFERENCES `gebruikers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Bezorgadressen (meerdere per klant)
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Leveranciers (importeurs, groothandels, halal-slachterijen, merken)
-- ------------------------------------------------------------
CREATE TABLE `leveranciers` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` enum('importeur','groothandel','halal_slachterij','merk_distributeur') NOT NULL,
  `bedrijfsnaam` varchar(200) NOT NULL,
  `contactpersoon` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `telefoon` varchar(20) DEFAULT NULL,
  `locatie` varchar(150) DEFAULT NULL COMMENT 'stad/land',
  `actief` tinyint(1) NOT NULL DEFAULT 1,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `gewijzigd_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Productcategorieën (kruiden, rijst, sauzen, snacks, vlees, etc.)
-- ------------------------------------------------------------
CREATE TABLE `categorieen` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `naam` varchar(100) NOT NULL,
  `beschrijving` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `naam` (`naam`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Producten (assortiment)
-- ------------------------------------------------------------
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
  KEY `herkomst_regio` (`herkomst_regio`),
  KEY `productstatus` (`productstatus`),
  CONSTRAINT `producten_categorie_fk` FOREIGN KEY (`categorie_id`) REFERENCES `categorieen` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Leverancier-Product (koppeling: inkoopprijs, levertijd, halal per partij)
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Bestellingen
-- ------------------------------------------------------------
CREATE TABLE `bestellingen` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `bestelnummer` varchar(50) NOT NULL,
  `klant_id` int(11) UNSIGNED NOT NULL,
  `bezorgadres_id` int(11) UNSIGNED DEFAULT NULL,
  `besteldatum` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `bezorgdatum` date DEFAULT NULL,
  `bezorgtijdvak` varchar(50) DEFAULT NULL COMMENT 'bijv. 09:00-12:00',
  `totaalprijs` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('nieuw','in_behandeling','verzonden','geleverd','geannuleerd') NOT NULL DEFAULT 'nieuw',
  `korting_baraka` decimal(10,2) NOT NULL DEFAULT 0.00,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `gewijzigd_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bestelnummer` (`bestelnummer`),
  KEY `klant_id` (`klant_id`),
  KEY `status` (`status`),
  KEY `besteldatum` (`besteldatum`),
  CONSTRAINT `bestellingen_klant_fk` FOREIGN KEY (`klant_id`) REFERENCES `klanten` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bestellingen_adres_fk` FOREIGN KEY (`bezorgadres_id`) REFERENCES `bezorgadressen` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Bestelregels (producten per bestelling)
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Baraka Achievements (door directie beheerd: badges, beloningen)
-- ------------------------------------------------------------
CREATE TABLE `baraka_achievements` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `naam` varchar(100) NOT NULL,
  `beschrijving` text,
  `type` enum('badge','korting','gratis_product','bonusbundel') NOT NULL,
  `mijlpaal_type` varchar(50) DEFAULT NULL COMMENT 'bijv. aantal_bestellingen, eerste_bestelling, categorieen',
  `mijlpaal_waarde` int(11) DEFAULT NULL,
  `beloning_waarde` decimal(10,2) DEFAULT NULL COMMENT 'bijv. 10 voor 10% korting',
  `beloning_omschrijving` varchar(255) DEFAULT NULL,
  `actief` tinyint(1) NOT NULL DEFAULT 1,
  `aangemaakt_op` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Klant-badges (behaalde achievements per klant)
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Punten-transacties (verdiend bij bestelling, gebruikt bij beloning)
-- ------------------------------------------------------------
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
  KEY `bestelling_id` (`bestelling_id`),
  CONSTRAINT `punten_klant_fk` FOREIGN KEY (`klant_id`) REFERENCES `klanten` (`id`) ON DELETE CASCADE,
  CONSTRAINT `punten_bestelling_fk` FOREIGN KEY (`bestelling_id`) REFERENCES `bestellingen` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Houdbaarheid (medewerker registreert bij binnenkomst voorraad)
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Winkelmand (sessie/cookie of user; hier per klant voor ingelogde gebruikers)
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Audit log (AVG/security: wie heeft wat wanneer gewijzigd)
-- ------------------------------------------------------------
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
