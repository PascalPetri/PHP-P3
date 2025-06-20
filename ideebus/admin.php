
<?php
session_start();

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: login.php');
    exit;
}

require 'db.php';

echo "Welkom admin " . htmlspecialchars($_SESSION['username']) . "<br>";
echo "<a href='logout.php'>Uitloggen</a><br><br>";

// Verwijderen van idee
if (isset($_GET['verwijder'])) {
    $id = (int) $_GET['verwijder'];
    $stmtDel = $pdo->prepare("DELETE FROM ideeen WHERE id = ?");
    $stmtDel->execute([$id]);
    header("Location: admin.php");
    exit;
}

// Ideeën ophalen
$stmt = $pdo->query("SELECT * FROM ideeen ORDER BY datum DESC");
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Admin - Ideeën beheren</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Admin - Ideeën beheren</h1>
    <table>
        <thead>
    <tr>
        <th>ID</th>
        <th>Titel</th>
        <th>Naam</th>
        <th>Datum</th>
        <th>Categorie</th>
        <th>Bericht</th>
        <th>Actie</th>
    </tr>
</thead>
<tbody>
<?php while ($row = $stmt->fetch()): ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['titel']) ?></td>
        <td><?= htmlspecialchars($row['naam']) ?></td>
        <td><?= htmlspecialchars($row['datum']) ?></td>
        <td><?= htmlspecialchars($row['categorie']) ?></td>
        <td><?= htmlspecialchars($row['bericht']) ?></td>
        <td>
            <a href="admin.php?verwijder=<?= $row['id'] ?>" 
               onclick="return confirm('Weet je zeker dat je dit idee wilt verwijderen?');" 
               class="delete">Verwijderen</a>
        </td>
    </tr>
<?php endwhile; ?>
</tbody>

    </table>
</body>
</html>
