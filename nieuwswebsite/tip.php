<?php
require 'db.php';
$id = $_GET['id'];

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Geen mail versturen, alleen melding tonen
    $message = "Sorry, het is op dit moment niet mogelijk om een tip te versturen.";
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <title>Tip een vriend</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="container">
    <?php if ($message): ?>
      <p class="error-message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post" class="tip-form">
      <label for="name">Jouw naam:</label><br>
      <input id="name" name="name" required><br>

      <label for="email">E-mail vriend:</label><br>
      <input id="email" name="email" type="email" required><br>

      <button type="submit">Verstuur tip</button>
    </form>

    <br>
    <a href="index.php" class="btn-back">Terug naar homepage</a>
  </div>
</body>
</html>
