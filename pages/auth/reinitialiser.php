<?php
session_start();
require 'connexion.php';



?>


<style>

body{
    min-height: 100vh;
    background: linear-gradient(120deg, #e0f7fa 0%, #f8fff8 100%);
    font-family: 'Segoe UI', Arial, sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
}

form{
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(44, 62, 80, 0.10);
    padding: 2rem 1.5rem;
    max-width: 400px;
    width: 100%;
    margin: 2rem auto;
    text-align: center;
}
input[type="password"] {
     margin: 5px 0;
}
input {
    border: solid 1px #ccc;
    border-radius: 8px;
    padding: 12px;
    width: 100%;
    box-sizing: border-box;
    margin: 10px 0;
    font-size: 1rem;
}

button {
    border: none;
    border-radius: 25px;
    padding: 12px;
    background-color: #219150;
    color: white;
    width: 100%;
    cursor: pointer;
    margin: 10px 0;
    font-size: 1.1rem;
    font-weight: 500;
    box-shadow: 0 2px 8px rgba(33,145,80,0.08);
    transition: background 0.2s;
}

button:hover{
    background-color: #17643a;
}

.eurreur {
    color:red;
    margin-top: 10px;
}
h2 {
    color: #219150;
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
}
@media (max-width: 500px) {
    form {
        padding: 1rem 0.5rem;
        max-width: 98vw;
    }
    h2 {
        font-size: 1.1rem;
    }
}
</style>

<form method="POST">
<h2>Réinitialiser votre mot de passe : </h2>
<input type="number" name="code" placeholder="Saisir le code" required id="pwd">
<input type="password" name="nouveau" placeholder="Saisir votre nouveau mot de passe" required id="pwd">
<input type="password" name="confirmation" placeholder="Confirmez votre mot de passe" required>
<button type="submit">Confirmer</button>
<p class="eurreur"><?php if(!empty($eurreur)) echo $eurreur;?></p>
</form>


<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = $_POST['code'];
    $nouveau = $_POST['nouveau'];
    $confirmation = $_POST['confirmation'];

    if ($nouveau !== $confirmation) {
        $eurreur="Les mots de passe ne correspondent pas.";
        exit();
    }

    // Rechercher l'utilisateur par code
    $stmt = $connexion->prepare("SELECT id FROM utilisateurs WHERE code_reinit = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Mise à jour du mot de passe
        $mdp_hash = md5($nouveau);
        $stmt_update = $connexion->prepare("UPDATE utilisateurs SET mot_de_passe = ?, code_reinit = NULL WHERE id = ?");
        $stmt_update->bind_param("si", $mdp_hash, $user['id']);
        $stmt_update->execute();

       'alert("Mot de passe mis à jour avec succès.")';
        header("Location: login.php");
        exit();
    } else {
       $eurreur="Code invalide.";
    }
}


?>