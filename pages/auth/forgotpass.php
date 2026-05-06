<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

 require 'vendor/autoload.php';

session_start();

$eurreur = "";
require 'connexion.php';

  $emails = "SELECT adresse_mail FROM utilisateurs";
    $result = $connexion->query($emails);

    $tab_des_emails = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $tab_des_emails[] = $row['adresse_mail'];
        }
    }

function test_input($data) {
    $data = trim($data);
    $data = htmlspecialchars($data);
    $data = stripslashes($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = test_input($_POST['email']);

    // Vérifie que l'email est dans la base
    if (in_array($email, $tab_des_emails)) {
        $code = rand(100000, 999999);
        $stmt = $connexion->prepare("UPDATE utilisateurs SET code_reinit = ? WHERE adresse_mail = ?");
        $stmt->bind_param("ss", $code, $email);
        $stmt->execute();

        // Envoi de l'e-mail avec PHPMailer
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'pharma.rim.team@gmail.com'; // Ton email
            $mail->Password   = 'vtgj ween nxiz hfep';      // Mot de passe d'application Gmail
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('pharma.rim.team@gmail.com', 'PharmaRIM');
            $mail->addAddress($email);

            $mail->Subject = 'Code de reinitialisation';
            $mail->Body    = "Votre code : $code\nL'équipe PharmaRIM";

            $mail->send();
            header("Location: reinitialiser.php");
            exit();
        } catch (Exception $e) {
            echo "Erreur lors de l'envoi : {$mail->ErrorInfo}";
        }
    }
    else {
        $eurreur="l'email n'existe pas!";
    }
    }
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
<h2>Récuperer votre mot de passe : </h2>
<input type="email" name="email" placeholder="Entrez votre e-mail" required>
<button type="submit">Envoyer le code</button>
<p class="eurreur"><?php if(!empty($eurreur)) echo $eurreur; ?></p>
</form>


<!--       PHP       -->
