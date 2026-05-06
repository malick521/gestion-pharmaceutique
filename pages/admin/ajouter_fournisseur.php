<?php

require 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $adresse = htmlspecialchars($_POST['adresse']);
    
   
    $sql = "INSERT INTO fournisseur (nom, telephone, adresse) 
            VALUES (?, ?, ?)";

    $stmt = $connexion->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sis", $nom, $telephone, $adresse);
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
