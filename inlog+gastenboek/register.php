<?php
// gemaak door pascal
require 'config.php';


// Start de sessie voor gebruikersinformatie
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Controleer of de gebruikersnaam al bestaat
    $stmt = $pdo->prepare("SELECT * FROM gasten WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
        // Voeg de gebruiker toe aan de database als de gebruikersnaam niet bestaat
        $stmt = $pdo->prepare("INSERT INTO gasten (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);

        // Sla de gebruikersnaam op in de sessie
        $_SESSION['username'] = $username;

        // Redirect naar loginpagina na succesvolle registratie
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Registreren</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Gebruikersnaam" required>
            <input type="password" name="password" placeholder="Wachtwoord" required>
            <button type="submit">Registreren</button>
        </form>

        <!-- De 'Al een account?' link binnen de container -->
        <p>Al een account? <a href="login.php">Inloggen</a></p>
    </div>
</body>
</html>
