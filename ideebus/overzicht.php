<?php
require 'db.php';

// Tekstopmaakfunctie
function formatOpmaak($tekst) {
  $zoek = [
    '[b]', '[/b]', 
    '[i]', '[/i]',
    '[color=red]', '[/color]',
    '[size=18]', '[/size]',
    ':)', ':(', ':o'
  ];

  $vervang = [
    '<strong>', '</strong>',
    '<em>', '</em>',
    '<span style="color:red;">', '</span>',
    '<span style="font-size:18px;">', '</span>',
    '<img src="smile.png" alt=\":)\">', 
    '<img src="sad.png" alt=\":(\">', 
    '<img src="surprised.png" alt=\":o\">'
  ];

  return str_replace($zoek, $vervang, nl2br(htmlspecialchars($tekst)));
}

// Categorie filter ophalen
$categorieFilter = $_GET['categorie'] ?? '';

echo "<h2>Ingediende ideeën</h2>";
echo "<p><a href='formulier.html'>➕ Nieuw idee indienen</a> | <a href='login.php'> 🔒Inloggen</a></p>";


// Categorie selectie formulier
echo "<form method='get' style='margin-bottom: 20px;'>
  <label>Categorie: 
    <select name='categorie' onchange='this.form.submit()'>
      <option value=''>-- Alles --</option>
      <option value='milieu'" . ($categorieFilter == 'milieu' ? ' selected' : '') . ">Milieu</option>
      <option value='onderwijs'" . ($categorieFilter == 'onderwijs' ? ' selected' : '') . ">Onderwijs</option>
      <option value='techniek'" . ($categorieFilter == 'techniek' ? ' selected' : '') . ">Techniek</option>
      <option value='overig'" . ($categorieFilter == 'overig' ? ' selected' : '') . ">Overig</option>
    </select>
  </label>
</form>";

// SQL-query bouwen
if ($categorieFilter) {
  $stmt = $pdo->prepare("SELECT * FROM ideeen WHERE categorie = ? ORDER BY datum DESC");
  $stmt->execute([$categorieFilter]);
} else {
  $stmt = $pdo->query("SELECT * FROM ideeen ORDER BY datum DESC");
}

// Ideeën weergeven
while ($row = $stmt->fetch()) {
  echo "<div style='margin-bottom: 25px; padding: 10px; border: 1px solid #ccc; border-radius: 8px;'>";

  echo "<h3>" . htmlspecialchars($row['titel']) . "</h3>";
  echo "<small><strong>Door:</strong> " . htmlspecialchars($row['naam']) . " op " . $row['datum'] . "</small>";
  echo "<p><strong>Categorie:</strong> " . htmlspecialchars($row['categorie']) . "</p>";
  echo "<p>" . formatOpmaak($row['bericht']) . "</p>";

  echo "<p>
    <a href='stem.php?id={$row['id']}&type=up'>👍</a> {$row['upvotes']}
    <a href='stem.php?id={$row['id']}&type=down'>👎</a> {$row['downvotes']}
  </p>";

  echo "</div>";
}
?>
