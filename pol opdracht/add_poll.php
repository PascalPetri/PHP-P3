<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "poll_db";
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Verbinding mislukt: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["question"])) {
    $question = $conn->real_escape_string($_POST["question"]);
    $conn->query("INSERT INTO polls (question) VALUES ('$question')");
    $poll_id = $conn->insert_id;
    
    for ($i = 1; $i <= 4; $i++) {
        if (!empty($_POST["option$i"])) {
            $option = $conn->real_escape_string($_POST["option$i"]);
            $conn->query("INSERT INTO poll_options (poll_id, option_text) VALUES ($poll_id, '$option')");
        }
    }
    header("Location: poll.php");
    exit();
}
?>