<?php
session_start();
include 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = 'student'; // standaard rol

    // Controleer of gebruikersnaam al bestaat
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $message = "Gebruikersnaam bestaat al.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hash, $role);
        if ($stmt->execute()) {
            $_SESSION['user'] = ['username' => $username, 'role' => $role];
            header("Location: index.php");
            exit;
        } else {
            $message = "Registratie mislukt, probeer opnieuw.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Registreren</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<h2>Account aanmaken</h2>

<?php if ($message): ?>
    <div class="message error"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post">
    Gebruikersnaam: <input type="text" name="username" required><br>
    Wachtwoord: <input type="password" name="password" required><br>
    <input type="submit" value="Registreren">
</form>

<a href="login.php">Terug naar login</a>

</body>
</html>
