<?php

$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=tpclients;charset=utf8", $user, $pass);
}
catch (PDOException $e) 
{
    echo "Erreur de connexion : " . $e->getMessage() . "<br/>";
    die();
}

// Préparation et exécution de la requête
$sqlQuery = "SELECT * FROM clients";
$clientStatement = $pdo->prepare($sqlQuery);
$clientStatement->execute();

$clients = $clientStatement->fetchAll();

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nom</th><th>Prénom</th><th>age</th></tr>";

foreach ($clients as $client) {
    echo "<tr>";
    echo "<td>" . $client['ID'] . "</td>";
    echo "<td>" . $client['NOM'] . "</td>";
    echo "<td>" . $client['PRENOM'] . "</td>";
    echo "<td>" . $client['AGE'] . "</td>";
    echo "<td><a href='display_commands.php?id=" . $client['ID'] . "'>commandes</a></td>";
            echo "<td><a href='../Model/add_commande.php?id=" . $client['ID'] . "'>Add</a></td>";
    echo "</tr>";
}

echo "</table>";

$pdo = null;

?>
