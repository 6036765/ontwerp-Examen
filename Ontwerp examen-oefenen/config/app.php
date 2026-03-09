<?php
/**
 * Algemene app-configuratie
 */
define('APP_NAME', "Habibi's Halal Hub");
define('APP_URL', 'http://localhost');
define('BASE_PATH', '/Ontwerp%20examen-oefenen');
define('PUNTEN_PER_EURO', 1); // Baraka-punten per bestede euro
define('SESSION_LIFETIME', 3600); // seconden

// Rollen
define('ROL_DIRECTIE', 'directie');
define('ROL_MEDEWERKER', 'medewerker');
define('ROL_KLANT', 'klant');

// Bestelstatussen
const BESTELSTATUS = ['nieuw', 'in_behandeling', 'verzonden', 'geleverd', 'geannuleerd'];

// Leveranciertypen
const LEVERANCIER_TYPEN = [
    'importeur' => 'Importeur',
    'groothandel' => 'Groothandel',
    'halal_slachterij' => 'Halal-slachterij',
    'merk_distributeur' => 'Merk / distributeur',
];
