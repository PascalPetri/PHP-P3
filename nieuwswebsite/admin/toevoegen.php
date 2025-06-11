<?php
require '../db.php';
session_start();
if (!isset($_SESSION['admin'])) exit('Toegang geweigerd');

$message = '';
if ($_POST) {
    $stmt = $pdo->prepare("INSERT INTO news (title, content, category_id) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['title'], $_POST['content'], $_POST['category_id']]);
    $message = "<p class='success-message'>Bericht toegevoegd.</p>";
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <title>Nieuws toevoegen</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>

<div class="container">
  <h2>Nieuws toevoegen</h2>

  <?= $message ?>

  <form method="post" class="news-form">
    <div class="form-group">
      <label for="title">Titel:</label>
      <input id="title" name="title" type="text" class="form-control" required>
    </div>

    <div class="form-group">
      <label for="content">Inhoud:</label>
      <textarea id="content" name="content" rows="6" class="form-control" required></textarea>
    </div>

    <div class="form-group">
      <label for="category_id">Categorie:</label>
      <select id="category_id" name="category_id" class="form-control" required>
        <?php
        $cats = $pdo->query("SELECT * FROM categories");
        foreach ($cats as $cat) {
            echo "<option value='{$cat['id']}'>" . htmlspecialchars($cat['name']) . "</option>";
        }
        ?>
      </select>
    </div>

    <button type="submit" class="btn-submit">Toevoegen</button>
  </form>

  <form action="../admin/dashboard.php" method="get" class="back-button-form">
  <button type="submit" class="btn-back">Terug naar dashboard</button>
</form>

</div>

</body>
</html>
