<?php
$host = 'localhost'; // Dit is meestal 'localhost', tenzij je een externe server gebruikt
$dbname = 'login_db'; // De naam van je nieuwe database (login_db)
$username = 'root'; // De gebruikersnaam voor je MySQL-database (meestal 'root')
$password = ''; // Het wachtwoord voor je MySQL-database (leeg als je geen wachtwoord hebt ingesteld voor 'root')

// Maak verbinding met de database
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Succesvolle verbinding
} catch (PDOException $e) {
    die("Verbinding mislukt: " . $e->getMessage());
}
?>
