-- ============================================================
-- Habibi's Halal Hub - Seed data (uitvoeren na schema.sql)
-- Wachtwoord voor testgebruikers: Wachtwoord123!
-- ============================================================

-- Categorieën
INSERT INTO `categorieen` (`naam`, `beschrijving`) VALUES
('Kruiden', 'Specerijen en kruiden uit Afrika en Azië'),
('Rijst', 'Rijstsoorten en graanproducten'),
('Sauzen', 'Sauzen en pastes'),
('Snacks', 'Halal snacks en hapjes'),
('Vlees', 'Halal vleesproducten'),
('Traditioneel', 'Traditionele ingrediënten uit wereldkeukens');

-- Directie-account (wachtwoord: Wachtwoord123!)
INSERT INTO `gebruikers` (`email`, `wachtwoord_hash`, `rol`, `klant_id`, `actief`) VALUES
('directie@habibishalalhub.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'directie', NULL, 1);

-- Medewerker-account (wachtwoord: Wachtwoord123!)
INSERT INTO `gebruikers` (`email`, `wachtwoord_hash`, `rol`, `klant_id`, `actief`) VALUES
('medewerker@habibishalalhub.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'medewerker', NULL, 1);

-- Test-klant (eerst gebruiker, dan klant vanwege FK)
INSERT INTO `gebruikers` (`email`, `wachtwoord_hash`, `rol`, `klant_id`, `actief`) VALUES
('klant@voorbeeld.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'klant', NULL, 1);

SET @user_klant_id = LAST_INSERT_ID();

INSERT INTO `klanten` (`user_id`, `voornaam`, `achternaam`, `telefoon`, `dieetwensen`, `allergenen`, `religie`, `voorkeur_categorieen`, `baraka_punten`) VALUES
(@user_klant_id, 'Ahmed', 'Hassan', '0612345678', 'halal', 'noten', 'islam', 'Kruiden,Rijst', 0);

SET @klant_id = LAST_INSERT_ID();

UPDATE `gebruikers` SET `klant_id` = @klant_id WHERE `id` = @user_klant_id;

INSERT INTO `bezorgadressen` (`klant_id`, `straat`, `huisnummer`, `postcode`, `plaats`, `land`, `is_standaard`) VALUES
(@klant_id, 'Halalstraat', '42', '1234 AB', 'Amsterdam', 'Nederland', 1);

-- Leveranciers
INSERT INTO `leveranciers` (`type`, `bedrijfsnaam`, `contactpersoon`, `email`, `telefoon`, `locatie`) VALUES
('importeur', 'Afrikaanse Specerijen Import B.V.', 'Fatima Okonkwo', 'info@afrikaspecerijen.nl', '020-1234567', 'Amsterdam, Nederland'),
('groothandel', 'Halal Groothandel Noord', 'Yusuf Demir', 'verkoop@halalnoord.nl', '050-7654321', 'Groningen, Nederland'),
('halal_slachterij', 'Halal Slagerij Al Rahman', 'Omar Al Rahman', 'contact@alrahman.nl', '010-9876543', 'Rotterdam, Nederland'),
('merk_distributeur', 'Asian Flavours Distribution', 'Lin Chen', 'sales@asianflavours.nl', '030-5551234', 'Utrecht, Nederland');

-- Producten (na categorieën en leveranciers)
SET @cat_kruiden = (SELECT id FROM categorieen WHERE naam = 'Kruiden' LIMIT 1);
SET @cat_rijst = (SELECT id FROM categorieen WHERE naam = 'Rijst' LIMIT 1);
SET @cat_sauzen = (SELECT id FROM categorieen WHERE naam = 'Sauzen' LIMIT 1);
SET @cat_snacks = (SELECT id FROM categorieen WHERE naam = 'Snacks' LIMIT 1);
SET @cat_vlees = (SELECT id FROM categorieen WHERE naam = 'Vlees' LIMIT 1);

INSERT INTO `producten` (`productnummer`, `productnaam`, `categorie_id`, `herkomst_regio`, `prijs`, `voorraad`, `halal_gecertificeerd`, `productstatus`, `allergenen_info`, `beschrijving`, `is_aanbieding`) VALUES
('KR-001', 'Berbere kruidenmix', @cat_kruiden, 'Afrika', 4.99, 120, 1, 'beschikbaar', NULL, 'Ethiopische kruidenmix', 0),
('KR-002', 'Ras el Hanout', @cat_kruiden, 'Afrika', 5.49, 80, 1, 'beschikbaar', NULL, 'Marokkaanse specerijenmix', 1),
('RJ-001', 'Jasmijn rijst 1kg', @cat_rijst, 'Azie', 3.29, 200, 1, 'beschikbaar', NULL, 'Fragante jasmijnrijst', 0),
('RJ-002', 'Basmati rijst 2kg', @cat_rijst, 'Azie', 4.99, 150, 1, 'beschikbaar', NULL, 'Lange korrel basmati', 0),
('SZ-001', 'Sambal Oelek', @cat_sauzen, 'Azie', 2.99, 100, 1, 'beschikbaar', 'peper', 'Pittige sambal', 0),
('SZ-002', 'Harissa paste', @cat_sauzen, 'Afrika', 3.49, 90, 1, 'beschikbaar', NULL, 'Tunisische harissa', 0),
('SN-001', 'Halal bitterballen', @cat_snacks, 'Afrika', 5.99, 60, 1, 'beschikbaar', 'gluten', 'Kruidige bitterballen', 0),
('VL-001', 'Halal kipfilet 500g', @cat_vlees, 'Afrika', 6.99, 40, 1, 'beschikbaar', NULL, 'Verse halal kipfilet', 0);

-- Koppel producten aan leveranciers
SET @lev1 = (SELECT id FROM leveranciers WHERE bedrijfsnaam LIKE 'Afrikaanse%' LIMIT 1);
SET @lev2 = (SELECT id FROM leveranciers WHERE bedrijfsnaam LIKE 'Halal Groothandel%' LIMIT 1);
SET @lev4 = (SELECT id FROM leveranciers WHERE bedrijfsnaam LIKE 'Asian Flavours%' LIMIT 1);

INSERT INTO `leverancier_product` (`leverancier_id`, `product_id`, `inkoopprijs`, `levertijd_dagen`, `halal_certificering_opt`) VALUES
(@lev1, 1, 2.50, 7, 'HALAL certified'),
(@lev1, 2, 2.80, 7, 'HALAL certified'),
(@lev4, 3, 1.80, 5, 'HALAL certified'),
(@lev4, 4, 2.50, 5, 'HALAL certified'),
(@lev4, 5, 1.20, 5, NULL),
(@lev1, 6, 1.50, 7, NULL),
(@lev2, 7, 3.00, 3, 'HALAL certified'),
(@lev2, 8, 4.00, 2, 'HALAL certified');

-- Baraka achievements (door directie beheerd)
INSERT INTO `baraka_achievements` (`naam`, `beschrijving`, `type`, `mijlpaal_type`, `mijlpaal_waarde`, `beloning_waarde`, `beloning_omschrijving`) VALUES
('Eerste bestelling', 'Plaats je eerste bestelling', 'badge', 'eerste_bestelling', 1, NULL, NULL),
('10 bestellingen', '10 bestellingen geplaatst', 'badge', 'aantal_bestellingen', 10, NULL, NULL),
('Ontdekkingsreiziger', 'Producten uit 3 categorieën besteld', 'badge', 'categorieen', 3, NULL, NULL),
('5% korting', '5% korting op volgende bestelling', 'korting', NULL, NULL, 5.00, '5% korting'),
('10% korting', '10% korting na 5 bestellingen', 'korting', 'aantal_bestellingen', 5, 10.00, '10% korting'),
('Gratis product', 'Gratis product bij 10 bestellingen', 'gratis_product', 'aantal_bestellingen', 10, NULL, 'Kies een gratis product t.w.v. max €5');

-- Puntenregel: bij elke bestelling punten (bijv. 1 punt per euro)
-- Wordt in applicatie berekend; hier alleen structuur.
