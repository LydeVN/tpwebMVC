<?php
// Connexion à la base de données
try {
    $user = "root";
    $pass = "";

    $pdo = new PDO("mysql:host=localhost;dbname=tpclients;charset=utf8", $user, $pass);

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}

$sqlQuery = "SELECT * FROM commandes WHERE client_id = " . $_GET['id'];
$commandsStatement = $pdo->prepare($sqlQuery);
$commandsStatement->execute();

$commands = $commandsStatement->fetchAll();

echo "<table border='1'>";
echo "<tr>
        <th>DB_ID</th>
        <th>client_ID</th>
        <th>command_client_id</th>
        <th>Num_Command</th>
        </tr>";


foreach ($commands as $command) {
    echo "<tr>";
    echo "<td>" . $command['ID'] . "</td>";
    echo "<td>" . $_GET['id'] . "</td>";
    echo "<td>" . $command['client_id'] . "</td>";
    echo "<td>" . $command['numero_command'] . "</td>";
    echo "<td><a href='../Model/modify.php?id=" . $command['ID'] . "'>Modify</a></td>";
    echo "<td><a href='../Model/delete.php?id=" . $command['ID'] . "'>Delete</a></td>";
    echo "</tr>";
}
echo "</table>";
?>