<?php
if (isset($_GET['id'])) {
    try {
        $user = "root";
        $pass = "";

        $dbh = new PDO("mysql:host=localhost;dbname=tpclients", $user, $pass);
        
    } catch (PDOException $e) {
        die("Erreur ! : " . $e->getMessage() . "<br/>");
    }

    if (isset($_POST["numero"])) {
        $sqlQuery = "UPDATE commandes SET numero_command=" . $_POST["numero"] . " WHERE id=" . $_GET["id"];
        $commandStatement = $dbh->prepare($sqlQuery);
        $commandStatement->execute();

        echo "<p>La commande a bien été modifiée.</p>";
        echo "<a href='formulaire.html'>retour</a>";
    } else {
        echo "<p>Entrez ici le nouveau numéro de la commande</p>";
        echo "<form method='post'>";
        echo "<label for='numero'>Numéro de la commande</label>";
        echo "<input type='text' name='numero' />";
        echo "<input type='submit' value='OK' />";
        echo "</form>";
        echo "<a href='tp1.php'>retour</a>";
    }
}
?>
