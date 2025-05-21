<?php
$host = 'localhost';
$db = 'school';
$user = 'root';
$pass = ''; // pas aan als je wachtwoord hebt

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Verbinding mislukt: " . $conn->connect_error);
}
?>
