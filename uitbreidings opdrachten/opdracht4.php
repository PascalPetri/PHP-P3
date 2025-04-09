<?php
 
function cijfercurd(){
    // Menu item insert
    echo "<h1>Cijfer lijst</h1>";

    // Haal de gegevens op van de tabel 'cijfer'
    $result = getData("cijfers");

    // Roep de PrintCrudCijfer functie aan om de tabel weer te geven
    PrintCrudCijfer($result);

    // Bereken en toon statistieken
    PrintCijferStatistieken($result);
}

function getData($tabel){
    $conn = ConnectDb();

    // Query om data uit de database op te halen
    $query = $conn->prepare("SELECT * FROM $tabel");
    $query->execute();
    $result = $query->fetchAll();

    return $result;
}

function ConnectDb(){
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "cijfers"; // Correcte database naam

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $conn;
        
    } catch(PDOException $e) {
        echo "Verbinding mislukt: " . $e->getMessage();
    }
}

function PrintCrudCijfer($result) {
    // Begin de tabel
    echo '<table border="1px">';
    
    // Kopteksten van de tabel
    echo '<tr>';
    echo '<th style="width: 150px;">ID</th>';
    echo '<th style="width: 150px;">Leerling</th>';
    echo '<th style="width: 150px;">Cijfers</th>';
    echo '<th style="width: 150px;">Vakken</th>';
    echo '<th style="width: 150px;">Docenten</th>';
    echo '</tr>';

    foreach ($result as $row) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
        echo '<td>' . htmlspecialchars($row['leerling']) . '</td>';
        echo '<td>' . htmlspecialchars($row['cijfer']) . '</td>';  
        echo '<td>' . htmlspecialchars($row['vakken']) . '</td>'; 
        echo '<td>' . htmlspecialchars($row['docenten']) . '</td>';  
        echo '</tr>';
    }
    
    echo '</table>';
}

function PrintCijferStatistieken($result) {
    $cijfers = array_column($result, 'cijfer');
    if (count($cijfers) > 0) {
        $hoogste = max($cijfers);
        $laagste = min($cijfers);
        $gemiddelde = array_sum($cijfers) / count($cijfers);

        echo "<h2>Statistieken</h2>";
        echo "<p>Hoogste cijfer: " . htmlspecialchars($hoogste) . "</p>";
        echo "<p>Laagste cijfer: " . htmlspecialchars($laagste) . "</p>";
        echo "<p>Gemiddeld cijfer: " . htmlspecialchars(number_format($gemiddelde, 2)) . "</p>";
    } else {
        echo "<p>Geen cijfers beschikbaar.</p>";
    }
}

?>
<?php
cijfercurd();
?>
