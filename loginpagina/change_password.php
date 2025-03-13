<?php
session_start();
require 'db.php';

// Controleer of de gebruiker ingelogd is en of deze een admin is
if (!isset($_SESSION['user']) || $_SESSION['user'] != 'admin') {
    header("Location: dashboard.php"); // Redirect naar het dashboard als de gebruiker geen admin is
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $username = $_POST['username'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT); // Wachtwoord hashen

    // Update het wachtwoord in de database
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$new_password, $username]);

    $_SESSION['success'] = "Wachtwoord is succesvol bijgewerkt!";
    header("Location: change_password.php"); // Redirect naar dezelfde pagina om succesmelding te tonen
    exit();
}

// Haal de lijst van gebruikers op voor de admin
$stmt = $conn->prepare("SELECT username FROM users");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Wachtwoord Wijzigen</title>
</head>
<body>
    <h2>Wachtwoord Wijzigen</h2>
    <p>Voer de gebruikersnaam en het nieuwe wachtwoord in om het wachtwoord van een gebruiker te wijzigen.</p>

    <?php if (isset($_SESSION['success'])): ?>
        <p style="color: green;"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>

    <form action="change_password.php" method="post">
        <label>Gebruikersnaam:</label>
        <select name="username" required>
            <?php foreach ($users as $user): ?>
                <option value="<?= $user['username']; ?>"><?= $user['username']; ?></option>
            <?php endforeach; ?>
        </select>
        <br>
        <label>Nieuw Wachtwoord:</label>
        <input type="password" name="new_password" required>
        <br>
        <button type="submit" name="change_password">Wachtwoord Wijzigen</button>
    </form>

    <p><a href="dashboard.php">Terug naar Dashboard</a></p>
</body>
</html>
