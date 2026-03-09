# Habibi's Halal Hub - Online supermarkt

Webapplicatie voor Habibi's Halal Hub volgens de casus. PHP + MySQL.

## Installatie

### 1. Database (phpMyAdmin)

1. Open phpMyAdmin (bijv. http://localhost/phpmyadmin)
2. Maak een nieuwe database aan: **habibi's halal hub**
3. Klik links op de database "habibi's halal hub"
4. Ga naar het tabblad **SQL**
5. Kopieer de volledige inhoud van `database/INSTALL.sql` en plak deze in het SQL-venster
6. Klik op **Uitvoeren**

### 2. Configuratie (XAMPP, map: Ontwerp examen-oefenen)

De configuratie is ingesteld voor:
- Database: `habibi's halal hub`
- Projectmap: `C:\xampp\htdocs\Ontwerp examen-oefenen`
- URL: `http://localhost/Ontwerp%20examen-oefenen/`

Pas eventueel `config/database.php` aan (gebruiker, wachtwoord):

```php
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 3. Testaccounts

- **Directie:** directie@habibishalalhub.nl / password
- **Medewerker:** medewerker@habibishalalhub.nl / password
- **Klant:** klant@voorbeeld.nl / password

**Wachtwoord wijzigen:** Na inloggen via "Wachtwoord" in het menu.

## Componenten

- **Leveranciers:** Beheer (directie) - invoeren, wijzigen, verwijderen. Types: importeur, groothandel, halal-slachterij, merk/distributeur.
- **Producten:** Beheer (medewerker/directie) - categorie, regio, prijs, voorraad, halal, allergenen.
- **Bestellingen:** Beheer (medewerker/directie) - status, annuleren. Klant: bestellingen plaatsen, bekijken, annuleren.
- **Winkelmand:** Klant stelt winkelmand samen, kiest bezorgadres en datum.
- **Klantenbeheer:** Directie keurt klanten goed/geblokkeerd. Klant beheert profiel, adressen, voorkeuren.
- **Baraka Rewards:** Directie beheert achievements. Klant ziet punten en badges.

## Toegangsrechten

- **Directie:** Volledige toegang, medewerkers, rapportages, Baraka Rewards.
- **Medewerker:** Producten, bestellingen, klanten, leveranciers.
- **Klant:** Winkel, winkelmand, bestellingen, profiel, Baraka Rewards (na goedkeuring).

## Rapportages (directie)

- Maandoverzicht per categorie
- Populairste producten
- Leveranciersoverzicht
- Dagoverzicht bestellingen
- Voorraad
- Terugkerende klanten
- Baraka Rewards rapportage

## Technische vereisten

- PHP 7.4+ met PDO MySQL
- MySQL 5.7+ of MariaDB
- Responsive design (desktop, tablet, mobile)
- AVG-proof: persoonsgegevens, toegangsrechten, audit_log
