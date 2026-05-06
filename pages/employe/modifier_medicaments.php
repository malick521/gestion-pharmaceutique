<?php
require 'connexion.php';

if (
    isset($_POST['id'], $_POST['nom'], $_POST['prix'], $_POST['quantite_en_stock'], $_POST['date_expiration'], $_POST['description'])
) {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite_en_stock'];
    $date_exp = $_POST['date_expiration'];
    $description = $_POST['description'];

    $sql = "UPDATE medicament SET nom=?, prix=?, quantite_en_stock=?, date_expiration=?, description=? WHERE id=?";
    $stmt = $connexion->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sdissi", $nom, $prix, $quantite, $date_exp, $description, $id);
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
