<?php

require 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $numero = htmlspecialchars($_POST['numero']);
    $username = htmlspecialchars($_POST['username']);
    //$date_ajout = htmlspecialchars($_POST['date_ajout']);
    $password = htmlspecialchars($_POST['password']);
    $email = htmlspecialchars($_POST['email']);
    $fonction = htmlspecialchars($_POST['fonction']);
    $password = md5($password);

    $sql = "INSERT INTO utilisateurs (nom, prenom, telephone, username, adresse_mail, mot_de_passe, fonction) 
            VALUES (?, ?, ?, ?, ?, ?, ?)"; 

    $stmt = $connexion->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssisssi", $nom,  $prenom, $numero, $username, $email , $password, $fonction);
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
