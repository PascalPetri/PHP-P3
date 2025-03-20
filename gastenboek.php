<?php
// Databaseverbinding
$host = 'localhost';
$db = 'chatdb';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Berichten verzenden
    if (isset($_POST['message']) && isset($_POST['username'])) {
        $message = htmlspecialchars($_POST['message']);
        $username = htmlspecialchars($_POST['username']);

        // Voeg het bericht toe aan de database
        $stmt = $pdo->prepare("INSERT INTO messages (username, message) VALUES (:username, :message)");
        $stmt->execute(['username' => $username, 'message' => $message]);

        // Redirect na het versturen van een bericht
        header("Location: chatlog.php");
        exit;
    }

    // Haal berichten op
    $stmt = $pdo->query("SELECT * FROM messages ORDER BY timestamp ASC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Fout: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gastenboek</title>
</head>
<body>
    <h2>Gastenboek</h2>

    <!-- Formulier voor het versturen van berichten -->
    <form action="chatlog.php" method="POST">
        <input type="text" name="username" placeholder="Je naam" required>
        <input type="text" name="message" placeholder="Typ een bericht..." required>
        <button type="submit">Verstuur</button>
    </form>

    <h3>Berichten:</h3>
    <div>
        <?php foreach ($messages as $message): ?>
            <div>
                <strong><?php echo htmlspecialchars($message['username']); ?> (<?php echo htmlspecialchars($message['timestamp']); ?>):</strong>
                <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
