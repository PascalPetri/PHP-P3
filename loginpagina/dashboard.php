<?php
session_start();
require 'db.php';

// Controleer of de gebruiker is ingelogd, anders redirect naar loginpagina
if (!isset($_SESSION['user'])) {
    header("Location: login.php"); // Verwijs naar de loginpagina als gebruiker niet ingelogd is
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Dashboard</h2>
    <p>Welkom, <?= $_SESSION['user']; ?>!</p>
    <p>Dit is je dashboard.</p>

    <?php if ($_SESSION['user'] == 'admin'): ?>
        <h3>Admin Dashboard</h3>
        <p><a href="change_password.php">Wijzig wachtwoord van gebruikers</a></p>
    <?php endif; ?>

    <p><a href="logout.php">Uitloggen</a></p>
</body>
</html>
