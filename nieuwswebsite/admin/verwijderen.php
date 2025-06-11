<?php
require '../db.php';
session_start();
if (!isset($_SESSION['admin'])) exit('Toegang geweigerd');

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
$stmt->execute([$id]);

header("Location: dashboard.php");
exit;
?>
