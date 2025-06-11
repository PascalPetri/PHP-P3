<?php
require '../db.php';
session_start();
if (!isset($_SESSION['admin'])) exit('Toegang geweigerd');
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <div style="display:flex; justify-content: space-between; align-items: center;">
        <h1>Beheer: Nieuwsberichten</h1>
        <a href="../logout.php" style="background:#d9534f; color:white; padding:8px 15px; border-radius:5px; text-decoration:none;">Uitloggen</a>
        <a href="reacties_modereren.php" class="button">Reacties Modereren</a>

        <!-- Plaats dit waar je de knoppen in het dashboard hebt -->
    </div>

    <a href="toevoegen.php" style="display:inline-block; margin: 15px 0; padding: 10px 15px; background:#1a73e8; color:white; border-radius:5px; text-decoration:none;">+ Nieuw bericht toevoegen</a>

    <?php
    $stmt = $pdo->query("SELECT news.id, news.title, categories.name AS cat 
                         FROM news JOIN categories ON news.category_id = categories.id 
                         ORDER BY news.created_at DESC");

    foreach ($stmt as $row) {
        echo "<div class='news-item'>";
        echo "<strong>" . htmlspecialchars($row['title']) . "</strong> (Categorie: " . htmlspecialchars($row['cat']) . ")<br>";
        echo "<a href='bewerken.php?id={$row['id']}'>✏️ Bewerken</a> | ";
        echo "<a href='verwijderen.php?id={$row['id']}' onclick='return confirm(\"Weet je zeker dat je dit bericht wilt verwijderen?\")'>🗑️ Verwijderen</a>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>
