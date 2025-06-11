<?php
// database.php - database connectie voor XAMPP

$host = 'localhost'; // in XAMPP werkt 'localhost' 
$dbname = 'statistiekensysteem'; // zorg dat deze database bestaat in phpMyAdmin
$user = 'root'; // standaardgebruiker in XAMPP
$pass = '';     // standaard GEEN wachtwoord in XAMPP
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Verbinding gelukt!"; // optioneel voor testen
} catch (PDOException $e) {
    exit("Database connectie mislukt: " . $e->getMessage());
}
?>
