<?php
$host = 'localhost';
$db   = 'nieuwswebsite';
$user = 'root';
$pass = ''; // Bij XAMPP is het wachtwoord voor root meestal leeg

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass);
    // Zet PDO in foutopsporingsmodus
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Optioneel: fetch standaard als associatief array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Toon nette foutmelding bij verbindingsfout
    die("Databaseverbinding mislukt: " . $e->getMessage());
}
?>
