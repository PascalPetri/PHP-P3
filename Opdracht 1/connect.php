<?php
function ConnectDb(){
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "cijfers";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $conn;
    } catch(PDOException $e) {
        echo "Verbinding mislukt: " . $e->getMessage();
    }
}

function getData($tabel){
    $conn = ConnectDb();
    $query = $conn->prepare("SELECT * FROM $tabel ORDER BY id DESC");
    $query->execute();
    return $query->fetchAll();
}

function addCijfer($leerling, $cijfer, $vak, $docent){
    $conn = ConnectDb();
    $query = $conn->prepare("INSERT INTO cijfers (leerling, cijfer, vakken, docenten) VALUES (:leerling, :cijfer, :vak, :docent)");
    $query->bindParam(':leerling', $leerling);
    $query->bindParam(':cijfer', $cijfer);
    $query->bindParam(':vak', $vak);
    $query->bindParam(':docent', $docent);
    $query->execute();
}

function zoekCijfers($searchTerm = '') {
    $conn = ConnectDb();
    // De zoekterm in de query gebruiken, met wildcards voor gedeeltelijke matches
    $query = $conn->prepare("SELECT * FROM cijfers WHERE leerling LIKE :searchTerm OR vakken LIKE :searchTerm OR cijfer LIKE :searchTerm");
    $searchTerm = '%' . $searchTerm . '%';  // Voeg de wildcards toe voor LIKE-zoekopdrachten
    $query->bindParam(':searchTerm', $searchTerm);
    $query->execute();
    return $query->fetchAll();
}

function deleteCijfer($id){
    $conn = ConnectDb();
    $query = $conn->prepare("DELETE FROM cijfers WHERE id = :id");
    $query->bindParam(':id', $id);
    $query->execute();
}




function PrintCrudBier($result) {
    echo '<table border="1px" id="cijferTabel">';
    echo '<tr>
            <th>ID</th>
            <th>Leerling</th>
            <th>Cijfers</th>
            <th>Vakken</th>
            <th>Docenten</th>
            <th>Acties</th>
          </tr>';

    foreach ($result as $row) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
        echo '<td>' . htmlspecialchars($row['leerling']) . '</td>';
        echo '<td>' . htmlspecialchars($row['cijfer']) . '</td>';
        echo '<td>' . htmlspecialchars($row['vakken']) . '</td>';
        echo '<td>' . htmlspecialchars($row['docenten']) . '</td>';
        echo '<td>
                <form id="verwijderForm-' . $row['id'] . '" method="POST" action="">
                    <input type="hidden" name="verwijder_id" value="' . $row['id'] . '">
                    <button type="button" class="btn btn-danger" onclick="verwijder(' . $row['id'] . ')">🗑️ Verwijder</button>
                </form>
              </td>';
        echo '</tr>';
    }
    echo '</table>';
}
