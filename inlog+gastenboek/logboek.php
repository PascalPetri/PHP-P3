<?php
// gemaak door pascal
require 'config.php';
session_start();

// Als de gebruiker op logout klikt, beëindig dan de sessie
if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Controleer of de gebruiker is ingelogd
if (!isset($_SESSION['username']) || !isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

// Bepaal of de gebruiker een admin is
$isAdmin = ($_SESSION['username'] === 'admin');

// Berichten ophalen
$stmt = $pdo->prepare("SELECT * FROM chatlog ORDER BY created_at DESC");
$stmt->execute();
$messages = $stmt->fetchAll();

// Bericht toevoegen
if (isset($_POST['submit_message'])) {
    $message = $_POST['message'];
    $user_id = $_SESSION['id'];

    if ($user_id && $message) {
        $stmt = $pdo->prepare("INSERT INTO chatlog (user_id, message, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$user_id, $message]);
        header('Location: logboek.php');
        exit();
    }
}

// Bericht verwijderen (alleen admin)
if (isset($_POST['delete_message']) && $isAdmin) {
    $message_id = $_POST['message_id'];
    $stmt = $pdo->prepare("DELETE FROM chatlog WHERE id = ?");
    $stmt->execute([$message_id]);
    header('Location: logboek.php');
    exit();
}

// Bericht bewerken (alleen admin)
$editMode = false;
$editMessageId = null;
$editMessageText = '';
if (isset($_POST['edit_mode']) && $isAdmin) {
    $editMessageId = $_POST['message_id'];
    $stmt = $pdo->prepare("SELECT message FROM chatlog WHERE id = ?");
    $stmt->execute([$editMessageId]);
    $editMessageText = $stmt->fetchColumn();
    $editMode = true;
}

if (isset($_POST['edit_message']) && $isAdmin) {
    $message_id = $_POST['message_id'];
    $edited_message = $_POST['edited_message'];

    $stmt = $pdo->prepare("UPDATE chatlog SET message = ? WHERE id = ?");
    $stmt->execute([$edited_message, $message_id]);
    header('Location: logboek.php');
    exit();
}

// Wachtwoord wijzigen (alleen admin)
if (isset($_POST['change_password']) && $isAdmin) {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $username = $_POST['username'];
    $stmt = $pdo->prepare("UPDATE gasten SET password = ? WHERE username = ?");
    $stmt->execute([$new_password, $username]);
}

// Lijst van gebruikers ophalen (alleen voor admin)
if ($isAdmin) {
    $stmt = $pdo->prepare("SELECT * FROM gasten");
    $stmt->execute();
    $users = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logboek</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Logboek</h2>
        <form method="POST">
            <textarea name="message" placeholder="Typ hier je bericht..." required></textarea>
            <button type="submit" name="submit_message">Bericht Versturen</button>
        </form>
        
        <?php foreach ($messages as $message): ?>
            <div class="log-item">
                <strong>Gebruiker <?= htmlspecialchars($message['user_id']) ?>:</strong>
                <p><?= htmlspecialchars($message['message']) ?></p>
                
                <?php if ($isAdmin): ?>
                    <form method="post">
                        <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
                        <button type="submit" name="delete_message">Verwijder Bericht</button>
                    </form>
                    
                    <form method="post">
                        <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
                        <button type="submit" name="edit_mode">Bewerk Bericht</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        
        <?php if ($editMode): ?>
            <div class="edit-container">
                <h3>Bericht Bewerken</h3>
                <form method="post">
                    <input type="hidden" name="message_id" value="<?= $editMessageId ?>">
                    <textarea name="edited_message" required><?= htmlspecialchars($editMessageText) ?></textarea>
                    <button type="submit" name="edit_message">Opslaan</button>
                </form>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <button type="submit" name="logout" class="logout-btn">Uitloggen</button>
        </form>
    </div>
    
    <?php if ($isAdmin): ?>
        <div class="container">
            <h3>Wachtwoord Wijzigen</h3>
            <form method="post">
                <select name="username" required>
                    <option value="" disabled selected>Kies een gebruiker</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['username'] ?>"><?= htmlspecialchars($user['username']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="password" name="new_password" placeholder="Nieuw Wachtwoord" required>
                <button type="submit" name="change_password">Wachtwoord Wijzigen</button>
            </form>
        </div>
    <?php endif; ?>
</body>
</html>
