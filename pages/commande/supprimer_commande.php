<?php
require 'connexion.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['message'] = [
        'type' => 'danger',
        'text' => 'ID invalide'
    ];
    header("Location: commande.php");
    exit();
}

$id = (int)$_GET['id'];
$sql = "DELETE FROM commande WHERE id = $id";

if ($connexion->query($sql)) {
    $_SESSION['message'] = [
        'type' => 'success',
        'text' => 'Commande supprimé avec succès'
    ];
} else {
    $_SESSION['message'] = [
        'type' => 'danger',
        'text' => 'Erreur lors de la suppression: '.$connexion->error
    ];
}

header("Location: commande.php");
exit();
?>