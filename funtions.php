<?php

function cijfercurd(){
    // Menu item insert
    echo "<h1>Cijfer lijst</h1>";

    // Haal de gegevens op van de tabel 'cijfer'
    $result = getData("cijfers");

    // Roep de PrintCrudBier functie aan om de tabel weer te geven
    PrintCrudBier($result);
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

function PrintCrudBier($result) {
    // Begin de tabel
    echo '<table border="1px">';
    
    // Kopteksten van de tabel
    echo '<tr>';
    echo '<th style="width: 150px;">ID</th>';
    echo '<th style="width: 150px;">Leerling</th>';
    echo '<th style="width: 150px;">Cijfers</th>';
    echo '</tr>';

    foreach ($result as $row) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
        echo '<td>' . htmlspecialchars($row['leerling']) . '</td>';
        echo '<td>' . htmlspecialchars($row['cijfer']) . '</td>';  
        echo '</tr>';
    }
    
    echo '</table>';
}

?>
