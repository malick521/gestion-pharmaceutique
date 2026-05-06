<?php
require 'connexion.php';

if (
    isset($_POST['id'], $_POST['nom'], $_POST['prenom'], $_POST['username'], $_POST['adresse_mail'], $_POST['telephone'],$_POST['fonction'])
) {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $username =  $_POST['username'];
    $email = $_POST['adresse_mail'];
    $tel = $_POST['telephone'];
    $fonction = $_POST['fonction'];

    $sql = "UPDATE utilisateurs SET nom=?, prenom=?, username=?, telephone=?, adresse_mail=?,fonction=? WHERE id=?";
    $stmt = $connexion->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssisii", $nom, $prenom, $username, $tel, $email, $fonction, $id);
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Erreur lors de l'exécution.";
        }
    } else {
        echo "Erreur lors de la préparation.";
    }
} else {
    echo "Champs manquants.";
}
?>
