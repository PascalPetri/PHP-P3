<?php
session_start();

// Fouten tonen voor debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connectie (pas aan indien nodig)
$pdo = new PDO('mysql:host=localhost;dbname=rekenmachine;charset=utf8', 'root', '');

// Huidige display ophalen
$display = $_SESSION['display'] ?? '';

// Functie fmod (voor de zekerheid)
if (!function_exists('fmod')) {
    function fmod($a, $b) {
        return $a % $b;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST['input'];

    if ($input === 'C') {
        $display = '';
    } elseif ($input === '=') {
        // ^ naar pow()
        $display = preg_replace('/(\d+(?:\.\d+)?)\^(\d+(?:\.\d+)?)/', 'pow($1,$2)', $display);

        // √getal naar sqrt(getal)
        $display = preg_replace_callback('/√(\d+(\.\d+)?)/', function($matches) {
            return 'sqrt(' . $matches[1] . ')';
        }, $display);

        // % naar fmod()
        $display = preg_replace_callback('/(\d+(?:\.\d+)?)%(\d+(?:\.\d+)?)/', function($m) {
            return "fmod({$m[1]},{$m[2]})";
        }, $display);

        // Alleen veilige tekens toelaten
        $safe = preg_replace('#[^0-9+\-*/().,%a-zA-Z]#', '', $display);

        try {
            eval("\$result = $safe;");
            $display = $result;

            // Opslaan in database
            $stmt = $pdo->prepare("INSERT INTO berekeningen (invoer, resultaat) VALUES (?, ?)");
            $stmt->execute([$safe, $result]);

        } catch (Throwable $e) {
            $display = 'FOUT';
        }
    } else {
        $display .= $input;
    }

    $_SESSION['display'] = $display;
}

// Laatste 5 berekeningen ophalen
$geschiedenis = $pdo->query("SELECT * FROM berekeningen ORDER BY id DESC LIMIT 5")->fetchAll();

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Uitgebreide Rekenmachine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="calculator">
    <form method="post">
        <input type="text" name="display" value="<?= htmlspecialchars($display) ?>" readonly>
        <div class="buttons">
            <?php
            $buttons = [
                ['7', '8', '9', '/'],
                ['4', '5', '6', '*'],
                ['1', '2', '3', '-'],
                ['0', '.', '=', '+'],
                ['C', '^', '%', '√']
            ];
            foreach ($buttons as $row) {
                echo '<div class="row">';
                foreach ($row as $btn) {
                    $value = htmlspecialchars($btn, ENT_QUOTES);
                    // Mooier symbool voor vermenigvuldigen
                    $label = $btn === '*' ? '&times;' : $btn;
                    echo '<button type="submit" name="input" value="' . $value . '">' . $label . '</button>';
                }
                echo '</div>';
            }
            ?>
        </div>
    </form>

    <div class="history">
        <h3>Laatst opgeslagen berekeningen</h3>
        <ul>
            <?php foreach ($geschiedenis as $b): ?>
                <li><?= htmlspecialchars($b['invoer']) ?> = <?= htmlspecialchars($b['resultaat']) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
</body>
</html>
