<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Haal de gebruiker uit de database
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        header("Location: dashboard.php"); // Redirect naar dashboard na succesvolle login
        exit();
    } else {
        $_SESSION['error'] = "Ongeldige inloggegevens";
        header("Location: login.php"); // Verwijs terug naar de loginpagina bij fout
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>

    <?php if (isset($_SESSION['error'])): ?>
        <p style="color: red;"> <?= $_SESSION['error']; unset($_SESSION['error']); ?> </p>
    <?php endif; ?>

    <form action="login.php" method="post">
        <label>Gebruikersnaam:</label>
        <input type="text" name="username" required>
        <br>
        <label>Wachtwoord:</label>
        <input type="password" name="password" required>
        <br>
        <button type="submit">Login</button>
    </form>

    <!-- Registratie link -->
    <p>Nog geen account? <a href="register.php">Registreer hier</a></p>

</body>
</html>
