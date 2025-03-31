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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["option"])) {
    $option_id = intval($_POST["option"]);
    $conn->query("UPDATE poll_options SET votes = votes + 1 WHERE id = $option_id");
    header("Location: results.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poll</title>
</head>
<body>
    <h2>Nieuwe poll toevoegen</h2>
    <form method="POST" action="add_poll.php">
        <input type="text" name="question" required placeholder="Voer een vraag in">
        <input type="text" name="option1" required placeholder="vraag 1">
        <input type="text" name="option2" required placeholder="vraag 2">
        <input type="text" name="option3" placeholder="vraag 3">
        <input type="text" name="option4" placeholder="vraag 4">
        <button type="submit">Toevoegen</button>
    </form>
    
    <h2>Alle Polls</h2>
    <?php while ($poll = $poll_result->fetch_assoc()) { ?>
        <h3><?php echo htmlspecialchars($poll["question"]); ?></h3>
        <form method="POST">
            <?php
            $options_query = "SELECT * FROM poll_options WHERE poll_id = " . $poll["id"];
            $options_result = $conn->query($options_query);
            while ($row = $options_result->fetch_assoc()) { ?>
                <label>
                    <input type="radio" name="option" value="<?php echo $row["id"]; ?>">
                    <?php echo htmlspecialchars($row["option_text"]); ?>
                </label><br>
            <?php } ?>
            <button type="submit">Stem</button>
        </form>
    <?php } ?>
    <a href="results.php">Bekijk resultaten</a>
</body>
</html>
