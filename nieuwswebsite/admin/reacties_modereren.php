<?php
require '../db.php';
session_start();
if (!isset($_SESSION['admin'])) {
    exit('Toegang geweigerd');
}

// Verwijder reactie als 'delete' is meegegeven via GET
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: reacties_modereren.php');
    exit;
}

// Haal alle reacties op (eventueel met nieuws titel erbij)
$comments = $pdo->query("SELECT comments.id, comments.author_name, comments.comment, comments.created_at, news.title AS news_title FROM comments LEFT JOIN news ON comments.news_id = news.id ORDER BY comments.created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Reacties Modereren</title>
    <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
<div class="container">
    <h1>Reacties Modereren</h1>

    <a href="dashboard.php" class="button">Terug naar dashboard</a>

    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; margin-top:20px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nieuws Titel</th>
                <th>Naam</th>
                <th>Reactie</th>
                <th>Datum</th>
                <th>Actie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comments as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['id']) ?></td>
                    <td><?= htmlspecialchars($c['news_title']) ?></td>
                    <td><?= htmlspecialchars($c['author_name']) ?></td>
                    <td><?= nl2br(htmlspecialchars($c['comment'])) ?></td>
                    <td><?= htmlspecialchars($c['created_at']) ?></td>
                    <td>
                        <a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Weet je zeker dat je deze reactie wilt verwijderen?');" style="color:red;">Verwijderen</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
</body>
</html>
