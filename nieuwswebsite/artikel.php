<?php
require 'db.php';
$id = $_GET['id'] ?? 0;

$pdo->prepare("UPDATE news SET views = views + 1 WHERE id = ?")->execute([$id]);
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($news['title']) ?></title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<div class="container">

    <h1><?= htmlspecialchars($news['title']) ?></h1>
    <p><?= nl2br(htmlspecialchars($news['content'])) ?></p>
    <p><strong>Gelezen:</strong> <?= $news['views'] ?></p>

    <a href="tip.php?id=<?= $id ?>">Tip een vriend</a> | <a href="index.php?id=<?= $id ?>">home</a>

    <hr>
    <h3>Reacties</h3>
    <?php
    $comments = $pdo->prepare("SELECT * FROM comments WHERE news_id = ? ORDER BY created_at DESC");
    $comments->execute([$id]);
    foreach ($comments as $c) {
        echo '<div class="comment">';
        echo '<p><strong>' . htmlspecialchars($c['author_name']) . ':</strong></p>';
        echo '<p>' . nl2br(htmlspecialchars($c['comment'])) . '</p>';
        echo '</div>';
    }
    ?>

    <h3>Laat een reactie achter</h3>
    <form action="reacties/toevoegen.php" method="post" class="comment-form">
        <input type="hidden" name="news_id" value="<?= $id ?>">
        <label for="name">Naam:</label><br>
        <input id="name" name="name" required><br>

        <label for="comment">Reactie:</label><br>
        <textarea id="comment" name="comment" rows="5" required></textarea><br>

        <button type="submit">Plaats reactie</button>
    </form>

</div>
</body>
</html>
