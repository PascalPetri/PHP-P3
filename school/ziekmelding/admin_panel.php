<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Melding verwijderen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM sick_teachers WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    echo "<div class='message success'>🗑️ Melding verwijderd!</div>";
}

// Nieuwe melding toevoegen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name']) && isset($_POST['reason'])) {
    $name = trim($_POST['name']);
    $reason = trim($_POST['reason']);
    $date = date('Y-m-d');

    $stmt = $conn->prepare("INSERT INTO sick_teachers (name, reason, date_reported) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $reason, $date);
    $stmt->execute();

    echo "<div class='message success'>✅ Ziekmelding toegevoegd!</div>";
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Admin paneel</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<h2>Docent ziekmelden (Admin)</h2>

<form method="post">
    Naam docent: <input type="text" name="name" required><br>
    Reden: <input type="text" name="reason" required><br>
    <input type="submit" value="Toevoegen">
</form>

<br><a href="index.php">Terug naar dashboard</a>

<hr>

<?php include 'ziek_tabel.php'; ?>

</body>
</html>
