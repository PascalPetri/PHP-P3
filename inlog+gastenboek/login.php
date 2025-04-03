<?php
// gemaak door pascal
require 'config.php';
session_start();

// Als het formulier is ingediend, verwerk de login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Controleer of de gebruiker bestaat
    $stmt = $pdo->prepare("SELECT * FROM gasten WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Als de gebruiker bestaat en het wachtwoord klopt, zet de sessie
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['id'] = $user['id'];
        header('Location: logboek.php');
        exit();
    } else {
        $error_message = "Ongeldige gebruikersnaam of wachtwoord";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Inloggen</h2>

        <!-- Login formulier -->
        <form method="POST">
            <input type="text" name="username" placeholder="Gebruikersnaam" required>
            <input type="password" name="password" placeholder="Wachtwoord" required>
            <button type="submit" name="login">Inloggen</button>
        </form>

        <!-- Foutmelding -->
        <?php if (isset($error_message)): ?>
            <p class="error"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>

        <!-- Registratie link -->
        <p>Heb je nog geen account? <a href="register.php">Registreer je hier</a></p>
    </div>
</body>
</html>
