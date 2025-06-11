<?php
session_start();
require 'db.php'; // PDO databaseverbinding

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    // Hardcoded admin check
    $hardcodedUser = 'admin';
    $hardcodedPass = 'wachtwoord123';

    if ($user === $hardcodedUser && $pass === $hardcodedPass) {
        // Direct admin login zonder DB check
        $_SESSION['admin'] = true;
        $_SESSION['username'] = $hardcodedUser;
        $_SESSION['role'] = 'admin';

        header('Location: admin/dashboard.php');
        exit;
    }

    // Anders normale DB check (optioneel)
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username AND role = 'admin' LIMIT 1");
    $stmt->execute(['username' => $user]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        if (password_verify($pass, $admin['password_hash'])) {
            $_SESSION['admin'] = true;
            $_SESSION['username'] = $admin['username'];
            $_SESSION['role'] = $admin['role'];

            header('Location: admin/dashboard.php');
            exit;
        } else {
            $error = "Wachtwoord is onjuist";
        }
    } else {
        $error = "Gebruikersnaam bestaat niet of je hebt geen admin rechten";
    }
}
?>



<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<div class="container">

<h2>Login</h2>

<?php if (!empty($error)) : ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post" class="login-form">
    <div class="form-group">
        <label for="username">Gebruikersnaam:</label>
        <input id="username" name="username" type="text" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="password">Wachtwoord:</label>
        <input id="password" type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn-submit">Inloggen</button>
</form>

</div>
</body>
</html>
