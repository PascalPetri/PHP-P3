<?php
include 'db.php';

$result = $conn->query("SELECT * FROM sick_teachers ORDER BY date_reported DESC");

echo "<h3>Zieke docenten</h3>";
echo "<table border='1'>
<tr><th>Naam</th><th>Reden</th><th>Datum</th>";

// Alleen tonen als admin ingelogd is
if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
    echo "<th>Actie</th>";
}
echo "</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>" . htmlspecialchars($row['name']) . "</td>
        <td>" . htmlspecialchars($row['reason']) . "</td>
        <td>" . htmlspecialchars($row['date_reported']) . "</td>";

    // Verwijderknop voor admin
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
        echo "<td>
            <form method='post' style='display:inline;' onsubmit='return confirm(\"Weet je zeker dat je deze melding wilt verwijderen?\");'>
                <input type='hidden' name='delete_id' value='" . $row['id'] . "'>
                <input type='submit' value='Verwijder'>
            </form>
        </td>";
    }

    echo "</tr>";
}
echo "</table>";
?>
