<?php
require '../db.php';
session_start();
if (!isset($_SESSION['admin'])) exit('Toegang geweigerd');

$id = $_GET['id'] ?? 0;

// Ophalen bestaand nieuwsbericht
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

// Bewerking opslaan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE news SET title = ?, content = ?, category_id = ? WHERE id = ?");
    $stmt->execute([$_POST['title'], $_POST['content'], $_POST['category_id'], $id]);
    echo "Bericht bijgewerkt.";
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Nieuwsbericht bewerken</title>
    <link rel="stylesheet" href="../css/style.css" />
</head>
<body>

<form method="post" class="edit-news-form">
  <h2>Nieuwsbericht bewerken</h2>
  Titel: <input name="title" value="<?= htmlspecialchars($news['title']) ?>"><br>
  Inhoud:<br><textarea name="content"><?= htmlspecialchars($news['content']) ?></textarea><br>
  Categorie:
  <select name="category_id">
    <?php
    $cats = $pdo->query("SELECT * FROM categories");
    foreach ($cats as $cat) {
        $selected = $cat['id'] == $news['category_id'] ? "selected" : "";
        echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
    }
    ?>
  </select><br>
  <button type="submit">Opslaan</button>
</form>

</body>
</html>
