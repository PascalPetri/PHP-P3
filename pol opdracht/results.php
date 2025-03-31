<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "poll_db";
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Verbinding mislukt: " . $conn->connect_error);
}

$poll_query = "SELECT * FROM polls ORDER BY id DESC";
$poll_result = $conn->query($poll_query);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poll Resultaten</title>
</head>
<body>
    <h2>Stemresultaten</h2>
    <?php while ($poll = $poll_result->fetch_assoc()) { ?>
        <h3><?php echo htmlspecialchars($poll["question"]); ?></h3>
        <ul>
            <?php
            $sql = "SELECT * FROM poll_options WHERE poll_id = " . $poll["id"];
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) { ?>
                <li><?php echo htmlspecialchars($row["option_text"]); ?>: <?php echo $row["votes"]; ?> stemmen</li>
            <?php } ?>
        </ul>
    <?php } ?>
    <a href="poll.php">Terug naar poll</a>
</body>
</html>
