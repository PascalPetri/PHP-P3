<?php
require '../db.php';  // pas het pad aan als nodig

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $news_id = $_POST['news_id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $comment = $_POST['comment'] ?? '';

    if ($news_id && $name && $comment) {
        // Insert de reactie zonder 'approved' kolom
        $stmt = $pdo->prepare("INSERT INTO comments (news_id, author_name, comment, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$news_id, $name, $comment]);

        // Redirect terug naar het artikel
        header("Location: ../artikel.php?id=$news_id&msg=bedankt");
        exit;
    } else {
        echo "Vul alle velden in.";
    }
} else {
    echo "Ongeldige toegang";
}
?>
