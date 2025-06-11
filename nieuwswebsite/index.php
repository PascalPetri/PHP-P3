<?php
session_start();
require 'db.php';
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Nieuws Website</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>



<div class="container">

<?php if (isset($_SESSION['admin'])): ?>
    <p>Welkom, beheerder! <a href="logout.php">Uitloggen</a></p>
<?php else: ?>
    <p><a href="login.php">Inloggen</a></p>
<?php endif; ?>

<h1>Nieuwsberichten</h1>

<?php
$stmt = $pdo->query("SELECT news.id, news.title, categories.name AS category 
                     FROM news 
                     JOIN categories ON news.category_id = categories.id 
                     ORDER BY news.created_at DESC");

foreach ($stmt as $nieuws) {
    echo "<div class='news-item'>";
    echo "<h2><a href='artikel.php?id=" . $nieuws['id'] . "'>" . htmlspecialchars($nieuws['title']) . "</a></h2>";
    echo "<span class='category-label'>" . htmlspecialchars($nieuws['category']) . "</span>";
    echo "</div>";
}
?>

</div>


</body>
</html>
