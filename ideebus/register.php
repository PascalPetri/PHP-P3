<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $is_admin = isset($_POST['is_admin']) ? 1 : 0; // checkbox admin

    if ($username && $password) {
        // Check if username bestaat
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            echo "Gebruikersnaam bestaat al";
        } else {
            // Hash wachtwoord
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // Insert gebruiker
            $stmt = $pdo->prepare("INSERT INTO admins (username, password, is_admin) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hash, $is_admin]);
            echo "Registratie gelukt, <a href='login.php'>log hier in</a>";
            exit;
        }
    } else {
        echo "Vul alle velden in";
    }
}
?>

<form method="post">
    <label>Gebruikersnaam: <input type="text" name="username" required></label><br>
    <label>Wachtwoord: <input type="password" name="password" required></label><br>
    <label>Admin? <input type="checkbox" name="is_admin"></label><br>
    <button type="submit">Register</button>
</form>
