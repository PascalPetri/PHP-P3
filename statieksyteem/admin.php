<?php
require 'db.php';

// Filters ophalen uit GET-parameters
$filter_land = $_GET['land'] ?? '';
$filter_maand = $_GET['maand'] ?? '';
$filter_datum = $_GET['datum'] ?? '';
$filter_provider = $_GET['provider'] ?? '';
$filter_browser = $_GET['browser'] ?? '';
$filter_ip = $_GET['ip_adres'] ?? '';

// Basis query en parameters
$sql = "SELECT * FROM bezoekers WHERE 1=1";
$params = [];

if ($filter_land !== '') {
    $sql .= " AND land = :land";
    $params['land'] = $filter_land;
}

if ($filter_maand !== '') {
    $sql .= " AND DATE_FORMAT(datum_tijd, '%Y-%m') = :maand";
    $params['maand'] = $filter_maand;
}

if ($filter_datum !== '') {
    $sql .= " AND DATE(datum_tijd) = :datum";
    $params['datum'] = $filter_datum;
}

if ($filter_provider !== '') {
    $sql .= " AND provider = :provider";
    $params['provider'] = $filter_provider;
}

if ($filter_browser !== '') {
    $sql .= " AND browser = :browser";
    $params['browser'] = $filter_browser;
}

if ($filter_ip !== '') {
    $sql .= " AND ip_adres LIKE :ip_adres";
    $params['ip_adres'] = '%' . $filter_ip . '%';
}

$sql .= " ORDER BY datum_tijd DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bezoekers = $stmt->fetchAll();

$landen_stmt = $pdo->query("SELECT DISTINCT land FROM bezoekers ORDER BY land");
$landen = $landen_stmt->fetchAll(PDO::FETCH_COLUMN);

$providers_stmt = $pdo->query("SELECT DISTINCT provider FROM bezoekers ORDER BY provider");
$providers = $providers_stmt->fetchAll(PDO::FETCH_COLUMN);

$browsers_stmt = $pdo->query("SELECT DISTINCT browser FROM bezoekers ORDER BY browser");
$browsers = $browsers_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Admin - Bezoekers Statistiek</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Bezoekers Statistiek</h1>

<form method="get" action="">
    <div>
        <label for="land">Filter op land:</label>
        <select name="land" id="land">
            <option value="">-- Alle landen --</option>
            <?php foreach ($landen as $land): ?>
                <option value="<?= htmlspecialchars($land) ?>" <?= ($land === $filter_land) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($land) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label for="maand">Filter op maand:</label>
        <input type="month" name="maand" id="maand" value="<?= htmlspecialchars($filter_maand) ?>" />
    </div>

    <div>
        <label for="datum">Filter op datum:</label>
        <input type="date" name="datum" id="datum" value="<?= htmlspecialchars($filter_datum) ?>" />
    </div>

    <div>
        <label for="provider">Filter op provider:</label>
        <select name="provider" id="provider">
            <option value="">-- Alle providers --</option>
            <?php foreach ($providers as $provider): ?>
                <option value="<?= htmlspecialchars($provider) ?>" <?= ($provider === $filter_provider) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($provider) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label for="browser">Filter op browser:</label>
        <select name="browser" id="browser">
            <option value="">-- Alle browsers --</option>
            <?php foreach ($browsers as $browser): ?>
                <option value="<?= htmlspecialchars($browser) ?>" <?= ($browser === $filter_browser) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($browser) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label for="ip_adres">Filter op IP adres:</label>
        <input type="text" name="ip_adres" id="ip_adres" placeholder="IP adres" value="<?= htmlspecialchars($filter_ip) ?>" />
    </div>

    <div>
        <button type="submit">Filter</button>
        <a href="admin.php" style="margin-left:10px;">Reset filters</a>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Land</th>
            <th>IP Adres</th>
            <th>Provider</th>
            <th>Browser</th>
            <th>Datum & Tijd</th>
            <th>Referer</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($bezoekers) === 0): ?>
            <tr><td colspan="7">Geen bezoekers gevonden.</td></tr>
        <?php else: ?>
            <?php foreach ($bezoekers as $bezoeker): ?>
                <tr>
                    <td><?= htmlspecialchars($bezoeker['id']) ?></td>
                    <td><?= htmlspecialchars($bezoeker['land']) ?></td>
                    <td><?= htmlspecialchars($bezoeker['ip_adres']) ?></td>
                    <td><?= htmlspecialchars($bezoeker['provider']) ?></td>
                    <td><?= htmlspecialchars($bezoeker['browser']) ?></td>
                    <td><?= htmlspecialchars($bezoeker['datum_tijd']) ?></td>
                    <td><?= htmlspecialchars($bezoeker['referer']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
