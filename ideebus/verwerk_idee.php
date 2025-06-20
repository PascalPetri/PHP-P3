<?php
require 'db.php';

function filterScheldwoorden($tekst) {
    $scheldwoorden = [
    'klootzak', 'eikel', 'lul', 'tyfus', 'tering', 'kanker', 'kankerhoer', 'kankerlul', 'kankermongool',
    'kankerslet', 'kankerlijer', 'kankerhond', 'kankervarken', 'kankerwijf', 'mongool', 'hoer', 'trut',
    'kut', 'godverdomme', 'godver', 'klere', 'kloot', 'lulhannes', 'hoerenlul', 'hoerenzoon', 'lulhomo',
    'kankerkind', 'kankerklootzak', 'teringlijer', 'teringhoer', 'teringmongool', 'teringwijf', 'teringlul',
    'tyfuslijer', 'tyfushoer', 'tyfusmongool', 'tyfuslul', 'tyfuswijf', 'mongooltje', 'klootviool',
    'klootzakker', 'kankerlul', 'kankermoeder', 'kankerstuk', 'kankerklier', 'kankeroverlever',
    'kankerpot', 'kankert', 'kankerlul', 'kankermoeder', 'kankerstuk', 'kankerklier', 'kankeroverlever',
    'kankerpot', 'kankert', 'kankerlijer', 'kankermongool', 'kankerhoer', 'kankerzooi', 'kankergek',
    'kankerklootzak', 'kankermoordenaar'
];
    return str_ireplace($scheldwoorden, '***', $tekst);
}

// Input ophalen en schoonmaken
$titel = htmlspecialchars($_POST['titel']);
$naam = htmlspecialchars($_POST['naam']);
$email = htmlspecialchars($_POST['email']);
$categorie = htmlspecialchars($_POST['categorie']);
$bericht = htmlspecialchars(filterScheldwoorden($_POST['bericht']));

// SQL-query uitvoeren
$sql = "INSERT INTO ideeen (titel, naam, email, categorie, bericht, upvotes, downvotes, datum) 
        VALUES (?, ?, ?, ?, ?, 0, 0, NOW())";
$stmt = $pdo->prepare($sql);
$stmt->execute([$titel, $naam, $email, $categorie, $bericht]);

header("Location: overzicht.php");
exit;
?>
