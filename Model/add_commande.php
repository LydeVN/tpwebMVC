<?php
try {
    $user = "root";
    $pass = "";

    $dbh = new PDO("mysql:host=localhost;dbname=tpclients", $user, $pass);

} catch (PDOException $e) {
    die("Erreur ! : " . $e->getMessage() . "<br/>");
}

// Vérifie qu’on a bien un client_id
if (isset($_GET["id"])) {
    $client_id = intval($_GET["id"]); // sécurisation

    // Si on a soumis le formulaire
    if (isset($_POST["numero"])) {
        $sqlQuery = "INSERT INTO commandes (client_id, numero_command) 
                     VALUES (:client_id, :numero)";
        $commandStatement = $dbh->prepare($sqlQuery);
        $commandStatement->bindValue(':client_id', $client_id, PDO::PARAM_INT);
        $commandStatement->bindValue(':numero', $_POST["numero"], PDO::PARAM_STR);
        $commandStatement->execute();

        echo "<p>La commande a bien été ajoutée pour le client #" . $client_id . ".</p>";
        echo "<a href='../Controller/display_commands.php?client_id=$client_id'>Retour aux commandes</a>";
    } else {
        echo "<p>Entrez le numéro de la nouvelle commande pour le client #" . $client_id . "</p>";
        echo "<form method='post'>";
        echo "<label for='numero'>Numéro de la commande</label>";
        echo "<input type='text' name='numero' />";
        echo "<input type='submit' value='OK' />";
        echo "</form>";
        echo "<a href='../Controller/display_clients.php?client_id=$client_id'>Retour</a>";
    }
} else {
    echo "Aucun client spécifié.";
}
?>
