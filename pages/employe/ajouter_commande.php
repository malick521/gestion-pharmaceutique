<?php

require 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $fournisseur_id = htmlspecialchars($_POST['fournisseur_id']);
    $date_commande = htmlspecialchars($_POST['date_commande']);
    $montant_total = htmlspecialchars($_POST['montant_total']);
    
   
    $sql = "INSERT INTO commande (fournisseur_id, date_commande, montant_total) 
            VALUES (?, ?, ?)";

    $stmt = $connexion->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("isd",  $fournisseur_id, $date_commande, $montant_total);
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
