<?php
require_once "connect.php"; // Database verbinding

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['leerling'], $_POST['cijfer'], $_POST['vak'], $_POST['docent'])) {
        addCijfer($_POST['leerling'], $_POST['cijfer'], $_POST['vak'], $_POST['docent']);
    } elseif (isset($_POST['verwijder_id'])) {
        deleteCijfer($_POST['verwijder_id']);
    }
}

echo '<link rel="stylesheet" href="style.css">'; 

function cijfercurd() {
    $orderBy = 'leerling';  // Standaard sorteren op leerling
    $orderDir = 'ASC';      // Standaard oplopend

    if (isset($_GET['sort']) && $_GET['sort'] === 'desc') {
        $orderDir = 'DESC';
    }

    // Zoekfunctionaliteit
    $search = "";
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $_GET['search'];
    }

    // Ophalen van de gesorteerde & gefilterde data
    $result = getCijfersData($orderBy, $orderDir, $search);

    echo '<h1 class="title">📚 Cijferslijst</h1>';

    echo '<div class="button-container">
        <button class="btn btn-primary" onclick="toggleForm()">➕ Cijfer Toevoegen</button>
        <button class="btn btn-secondary" onclick="window.location.href=\'?sort=asc\'">🔀 Sorteer A-Z</button>
        <button class="btn btn-secondary" onclick="window.location.href=\'?sort=desc\'">🔀 Sorteer Z-A</button>

        <form method="GET" action="" style="display:inline; margin-left: 10px;">
            <input type="text" name="search" placeholder="Zoek op leerling of cijfer" class="form-control" value="' . htmlspecialchars($search) . '" style="display:inline-block; width:auto;">
            <button type="submit" class="btn btn-info">🔍 Zoeken</button>
        </form>
    </div>';
    
    // Formulier tonen
    echo '<div id="cijferForm" class="form-container" style="display: none;">
            <form method="POST" action="">
                <input type="text" name="leerling" placeholder="Leerling" required>
                <input type="number" name="cijfer" placeholder="Cijfer" step="0.1" min="1" max="10" required>
                <input type="text" name="vak" placeholder="Vak" required>
                <input type="text" name="docent" placeholder="Docent" required>
                <button type="submit" class="btn btn-success">✅ Opslaan</button>
            </form>
          </div>';

    // Toon de cijfers
    PrintCrudBier($result);
}

echo '<script src="script.js" defer></script>';


cijfercurd();

// Nieuwe functie om cijfers met sortering en zoekfunctie op te halen
function getCijfersData($orderBy, $orderDir, $search) {
    $conn = ConnectDb();
    $query = "SELECT * FROM cijfers WHERE 1";

    if (!empty($search)) {
        $query .= " AND (leerling LIKE :search OR cijfer LIKE :search)";
    }

    $query .= " ORDER BY $orderBy $orderDir";
    $stmt = $conn->prepare($query);

    if (!empty($search)) {
        $stmt->bindValue(":search", "%$search%", PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
