<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Controleer of de gebruikersnaam al bestaat
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->rowCount() > 0) {
        // Gebruikersnaam bestaat al
        $_SESSION['error'] = "Dit account bestaat al. Probeer in te loggen.";
        header("Location: login.php"); // Verwijs naar de loginpagina
        exit();
    }

    // Voeg de nieuwe gebruiker toe
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);

    $_SESSION['user'] = $username;
    header("Location: dashboard.php");
    exit();
}
?>
