<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "Gebruikersnaam bestaat al";
        header("Location: register.php");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);

    // Verwijder de automatische login na registratie
    $_SESSION['success'] = "Registratie succesvol! Je kunt nu inloggen.";
    header("Location: login.php"); // Verwijs de gebruiker naar de loginpagina
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registreren</title>
</head>
<body>
    <h2>Registreren</h2>
    <?php if (isset($_SESSION['error'])): ?>
        <p style="color: red;"> <?= $_SESSION['error']; unset($_SESSION['error']); ?> </p>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <p style="color: green;"> <?= $_SESSION['success']; unset($_SESSION['success']); ?> </p>
    <?php endif; ?>
    <form action="register.php" method="post">
        <label>Gebruikersnaam:</label>
        <input type="text" name="username" required>
        <br>
        <label>Wachtwoord:</label>
        <input type="password" name="password" required>
        <br>
        <button type="submit">Registreren</button>
    </form>
    <p>Al een account? <a href="login.php">Login hier</a></p> <!-- Link naar de loginpagina -->
</body>
</html>
