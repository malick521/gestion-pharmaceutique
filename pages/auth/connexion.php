
 <?php

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'pharma_rim';

$connexion = new mysqli($servername,$username,$password,$dbname);

if($connexion->connect_error) {
    die("Une eurreur s'est produite " . $connexion->connect_error);
}



?> 
