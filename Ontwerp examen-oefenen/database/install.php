<?php
/**
 * Database installatie - voer schema.sql en seed.sql uit via phpMyAdmin,
 * of pas onderstaande config aan en run: php database/install.php
 */
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'habibis_halal_hub';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die('Connect failed: ' . $conn->connect_error);
$conn->query('CREATE DATABASE IF NOT EXISTS `' . $conn->real_escape_string($db) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$conn->select_db($db);

$schema = file_get_contents(__DIR__ . '/schema.sql');
$conn->multi_query($schema);
while ($conn->next_result()) {;}
$seed = file_get_contents(__DIR__ . '/seed.sql');
$conn->multi_query($seed);
while ($conn->next_result()) {;}

echo "Database geinstalleerd. Test-wachtwoord voor alle accounts: password\n";
