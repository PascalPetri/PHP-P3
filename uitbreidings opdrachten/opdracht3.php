<?php
$browserCountsFile = "browsers.txt";

// Haal de user-agent op
$userAgent = $_SERVER['HTTP_USER_AGENT'];

// Detecteer de browser (juiste volgorde!)
if (strpos($userAgent, 'OPR') !== false || strpos($userAgent, 'Opera') !== false) {
    $browser = "Opera";
} elseif (strpos($userAgent, 'Edg') !== false) {
    $browser = "Microsoft Edge";
} elseif (strpos($userAgent, 'Firefox') !== false) {
    $browser = "Mozilla Firefox";
} elseif (strpos($userAgent, 'Safari') !== false && strpos($userAgent, 'Chrome') === false) {
    $browser = "Safari";
} elseif (strpos($userAgent, 'Chrome') !== false && strpos($userAgent, 'Chromium') === false) {
    $browser = "Google Chrome";
} elseif (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
    $browser = "Internet Explorer";
} elseif (strpos($userAgent, 'Chromium') !== false) {
    $browser = "Chromium";
} else {
    $browser = "Onbekend";
}

// Lees de bestaande gegevens
$browserCounts = [];
if (file_exists($browserCountsFile)) {
    $browserCounts = json_decode(file_get_contents($browserCountsFile), true) ?? [];
}

// Update de teller
$browserCounts[$browser] = ($browserCounts[$browser] ?? 0) + 1;

// Sla de gegevens op
file_put_contents($browserCountsFile, json_encode($browserCounts));

// Toon de tabel
echo "<h2>Browserstatistieken</h2>";
echo "<table border='1'>";
echo "<tr><th>Browser</th><th>Aantal gebruikers</th></tr>";

foreach ($browserCounts as $browserName => $count) {
    echo "<tr><td>$browserName</td><td>$count</td></tr>";
}

echo "</table>";
?>
