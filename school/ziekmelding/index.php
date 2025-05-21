<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<h2>Welkom, <?= htmlspecialchars($_SESSION['user']['username']) ?></h2>

<?php
// Alleen studenten zien ziekmelding tabel
if ($_SESSION['user']['role'] === 'student') {
    include 'ziek_tabel.php';
}
?>

<?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <a href="admin_panel.php">Ga naar admin paneel</a>
<?php endif; ?>

<a href="logout.php">Uitloggen</a>

</body>
</html>
