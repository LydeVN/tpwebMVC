<?php

    try {
        $user = "root";
        $pass = "";

        $pdo = new PDO('mysql:host=localhost;dbname=tpclients', $user, $pass);

    } catch (PDOException $e) {
        echo "Erreur de connexion : " . $e->getMessage(). "<br/>";
        die();
    }

    // Vérifier si le formulaire a été soumis
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        var_dump($_POST); // 👈 Debug
        // Récupération et sécurisation des données
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $age = $_POST['age'];
        

        // Préparation de la requête
        $sql = "INSERT INTO clients (nom, prenom, age) VALUES (:nom, :prenom, :age)";
        $stmt = $pdo->prepare($sql);

        // Exécution avec les valeurs
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':age' => $age
        ]);

        echo "✅ Données insérées avec succès !";
    }

    

?>