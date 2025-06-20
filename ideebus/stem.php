<?php
require 'db.php';
session_start();

$id = (int) $_GET['id'];
$type = $_GET['type'];

// voorkom dubbele stemmen in sessie
if (!isset($_SESSION['gestemd'])) {
    $_SESSION['gestemd'] = [];
}
if (in_array($id, $_SESSION['gestemd'])) {
    header("Location: overzicht.php?error=algestemd");
    exit;
}

// stem verwerken
if ($type === 'up') {
    $stmt = $pdo->prepare("UPDATE ideeen SET upvotes = upvotes + 1 WHERE id = ?");
} elseif ($type === 'down') {
    $stmt = $pdo->prepare("UPDATE ideeen SET downvotes = downvotes + 1 WHERE id = ?");
} else {
    die("Ongeldige stemtype.");
}

$stmt->execute([$id]);
$_SESSION['gestemd'][] = $id;

header("Location: overzicht.php");
exit;
?>
