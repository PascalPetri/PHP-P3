<?php
require 'db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = (bool)$user['is_admin'];

        header('Location: admin.php');
        exit;
    } else {
        $error = "Ongeldige gebruikersnaam of wachtwoord";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Login</title>
    <link rel="stylesheet" href="style.css" />
</head>
<div class="login-container">
    <?php if (isset($error)): ?>
        <div class="login-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="login-form" autocomplete="off">
        <label class="login-label" for="username">Gebruikersnaam:</label>
        <input class="login-input" type="text" id="username" name="username" required>

        <label class="login-label" for="password">Wachtwoord:</label>
        <input class="login-input" type="password" id="password" name="password" required>

        <button class="login-button" type="submit">Login</button>
    </form>
</div>
