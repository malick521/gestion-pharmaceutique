<?php

require 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $prix = htmlspecialchars($_POST['prix']);
    $quantite = htmlspecialchars($_POST['qte']);
    $date_exp = htmlspecialchars($_POST['date_exp']);
    $description = htmlspecialchars($_POST['description']);

    $sql = "INSERT INTO medicament (nom, prix, quantite_en_stock, date_expiration, description) 
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $connexion->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssiss", $nom, $prix, $quantite, $date_exp, $description);
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Erreur d'insertion.";
        }
    } else {
        echo "Erreur de préparation de la requête.";
    }
}
?>
