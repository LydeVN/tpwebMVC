<?php
try {
    $user = "root";
    $pass = "";
    $pdo = new PDO("mysql:host=localhost;dbname=tpclients;charset=utf8", $user, $pass);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    die();
}

// Vérifie si un ID de commande est passé en GET
if (isset($_GET['id'])) {
    $id_commande = intval($_GET['id']); // sécurisation

    // Si on a confirmé
    if (isset($_POST['confirm']) && $_POST['confirm'] === "oui") {
        $sql = "DELETE FROM commandes WHERE id = :id";
        $delete = $pdo->prepare($sql);

        //id -> $id_commande en INT
        $delete->bindValue(':id', $id_commande, PDO::PARAM_INT);
        $delete->execute();

        echo "<p>La commande a bien été supprimée.</p>";
        echo "<a href='/formulaire.html'>retour</a>";

        exit;
    }
    // Si on a annulé
    elseif (isset($_POST['confirm']) && $_POST['confirm'] === "non") {
        header("Location: components/commandes.php?message=Suppression+annulée");
        exit;
    }
    // Sinon affiche confirmation
    else {
        ?>
        <h2>Voulez-vous vraiment supprimer la commande #<?php echo $id_commande; ?> ?</h2>
        <form method="post">
            <button type="submit" name="confirm" value="oui">Oui</button>
            <button type="submit" name="confirm" value="non">Non</button>
        </form>
        <?php
    }
} else {
    echo "Aucune commande spécifiée.";
}
?>
