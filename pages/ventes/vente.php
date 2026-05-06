<?php

require 'connexion.php';


session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
// Pour traiter le formulaire si POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $utilisateur_id = $_SESSION['id'];
    $montant_total = $_POST['total'];
    $medicament_id = $_POST['id_medicament'];

      $sql = "UPDATE vente
         JOIN medicament ON vente.medicament_id = medicament.id
         SET vente.medicament_vendu = medicament.nom";


    $stmt = $connexion->prepare("INSERT INTO vente (utilisateur_id, montant_total, medicament_id) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $utilisateur_id, $montant_total, $medicament_id);

    if ($stmt->execute()) {
      echo "<div class='alert alert-success'>Vente enregistrée avec succès.</div>";
       header("Location:gestion_vente.php");
        exit();
       
    } else {
        echo "<div class='alert alert-danger'>Erreur lors de l'enregistrement.</div>";
    }
}

?>



<!-- Dediee a l'affichage des ventes -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les Ventes</title>
    <link rel="icon" type="image/x-icon" href="medicine_6374207.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <style>
        body { 
          background: linear-gradient(120deg, #e0f7fa 0%, #f8fff8 100%);
          font-family: 'Segoe UI', Arial, sans-serif;
          min-height: 100vh;
        }
        .navbar-brand b {
          color: #219150;
          font-size: 1.5rem;
          letter-spacing: 1px;
        }
        .navbar {
          box-shadow: 0 2px 8px rgba(44, 62, 80, 0.07);
        }
        .container.my-4 {
          background: #fff;
          border-radius: 16px;
          box-shadow: 0 2px 12px rgba(44, 62, 80, 0.08);
          padding: 2rem 1rem;
        }
        .table-responsive, .table {
          border-radius: 12px;
          overflow-x: auto;
          background: #fff;
          box-shadow: 0 2px 12px rgba(44, 62, 80, 0.08);
        }
        .table thead {
          background: #219150;
          color: #fff;
        }
        .table td, .table th {
          vertical-align: middle;
          font-size: 1rem;
        }
        .action-icons a {
          font-size: 1.3rem;
          margin: 0 0.5rem;
          transition: color 0.2s;
        }
        .action-icons a.text-warning:hover {
          color: #388e3c !important;
        }
        .action-icons a.text-danger:hover {
          color: #c62828 !important;
        }
        .btn-success, .btn-primary {
          border-radius: 25px;
          font-weight: 500;
          letter-spacing: 0.5px;
          box-shadow: 0 2px 8px rgba(33,145,80,0.08);
        }
        .modal-content {
          border-radius: 18px;
        }
        .swal2-input, .swal2-textarea {
          border-radius: 8px !important;
          font-size: 1rem !important;
        }
        @media (max-width: 768px) {
          .container.my-4 {
            padding: 1rem 0.2rem;
          }
          .table-responsive, .table {
            font-size: 0.95rem;
          }
          .navbar-brand b {
            font-size: 1.1rem;
          }
          .modal-dialog {
            margin: 1.5rem auto;
          }
          .table th, .table td {
            padding: 0.5rem 0.3rem;
          }
        }
        .footer {
          background: #219150;
          color: #fff;
          border-top-left-radius: 18px;
          border-top-right-radius: 18px;
          box-shadow: 0 -2px 8px rgba(44, 62, 80, 0.07);
        }
        .footer a {
          color: #b2dfdb;
          text-decoration: underline;
        }
        .footer a:hover {
          color: #fff;
        }
    </style>
</head>

<body>
    
<header>
<!-- Page Admin : -->
 
<?php if ($_SESSION['fonction'] == 1): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#"><img src="medicine_6374207.png" width="30px" height="30px"><b>PharmaRIM</b></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
<div class="collapse navbar-collapse d-flex w-100" id="navbarNavAltMarkup">
 
  <div class="navbar-nav d-flex w-100">


    <div class="d-flex">
      <a class="nav-item nav-link" href="dashboard.php">Accueil</a>
      <a class="nav-item nav-link" href="gestion_employe.php">Employés</a>
      <a class="nav-item nav-link" href="gestion_medicaments.php">Médicaments</a>
      <a class="nav-item nav-link active" href="vente.php">Vente</a>
      <a class="nav-item nav-link" href="gestion_vente.php">Vendre</a>
      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>
      <a class="nav-item nav-link" href="commande.php">Commande</a>
      <a class="nav-item nav-link" href="commande_medoc.php">Commande Medicament</a>
      <a class="nav-item nav-link" href="about_us.php">A propos</a>
    </div>


    <!-- <div class="ms-auto d-flex align-items-center me-4">
      <a class="nav-item nav-link me-3" href="logout.php" style="color:red;">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
      </a>
      <a class="nav-item nav-link" style="color:white;">
        <i class="bi bi-person-circle"></i>
        <b><?= $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></b>
      </a>
    </div> -->

  </div>
</div>

</nav>
<?php endif; ?>

<!--              Page Vendeur :                 -->

<?php if ($_SESSION['fonction'] == 2): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#"><img src="medicine_6374207.png" width="30px" height="30px"><b>PharmaRIM</b></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
<div class="collapse navbar-collapse d-flex w-100" id="navbarNavAltMarkup">
 
  <div class="navbar-nav d-flex w-100">


    <div class="d-flex">
      <a class="nav-item nav-link" href="dashboard.php">Accueil</a>
      <a class="nav-item nav-link" href="gestion_medicaments.php">Médicaments</a>
      <a class="nav-item nav-link" href="gestion_vente.php">Vendre</a>
      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>

      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>
      <a class="nav-item nav-link" href="commande.php">Commande</a>
      <a class="nav-item nav-link" href="commande_medoc.php">Commande Medicament</a>
      <a class="nav-item nav-link" href="about_us.php">A propos</a>
    </div>


    <!-- <div class="ms-auto d-flex align-items-center me-4">
      <a class="nav-item nav-link me-3" href="logout.php" style="color:red;">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
      </a>
      <a class="nav-item nav-link" style="color:white;">
        <i class="bi bi-person-circle"></i>
        <b><?= $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></b>
      </a>
    </div> -->
    
  </div>
</div>

</nav>
<?php endif; ?>

<!--     Page Comptable          -->

<?php if ($_SESSION['fonction'] == 3): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#"><img src="medicine_6374207.png" width="30px" height="30px"><b>PharmaRIM</b></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
<div class="collapse navbar-collapse d-flex w-100" id="navbarNavAltMarkup">
 
  <div class="navbar-nav d-flex w-100">


    <div class="d-flex">
      <a class="nav-item nav-link" href="dashboard.php">Accueil</a>
      <a class="nav-item nav-link active" href="vente.php">Vente</a>
      
      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>
      <a class="nav-item nav-link" href="commande.php">Commande</a>
      <a class="nav-item nav-link" href="commande_medoc.php">Commande Medicament</a>
      <a class="nav-item nav-link" href="about_us.php">A propos</a>
    </div>


    
   <!-- <div class="ms-auto d-flex align-items-center me-4">
      <a class="nav-item nav-link me-3" href="logout.php" style="color:red;">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
      </a>
      <a class="nav-item nav-link" style="color:white;">
        <i class="bi bi-person-circle"></i>
        <b><?= $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></b>
      </a>
    </div> -->

  </div>
</div>

</nav>
<?php endif; ?>

</header>


  <div class="container my-4">

    <?php
    $sql = "SELECT * FROM vente";
    $result = $connexion->query($sql);
    
     //	id 	utilisateur_id 	date_vente 	montant_total 	remise medicament_vendu 	medicament_id 	

    if ($result->num_rows > 0) {
        echo '<table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID Vente</th>
                        <th>ID utilisateur</th>
                        <th>Date Vente</th>
                        <th>Montant</th>
                        <th>Medicament ID</th>
                        <th>Medicament Vendu</th>
                    </tr>
                </thead>
                <tbody>';

        while ($row = $result->fetch_assoc()) {

        $id_vente = $row["id"];
        $user_id = $row["utilisateur_id"];
        $la_date_vente = $row["date_vente"];
        $le_montant = $row["montant_total"];
        $id_medoc = $row["medicament_id"];
        $medoc_vendu = $row["medicament_vendu"];
            echo '<tr>
                    <td>'. $id_vente .'</td>
                    <td>'. $user_id .'</td>
                    <td>'. $la_date_vente .'</td>
                    <td>'. $le_montant .'</td>
                    <td>'. $id_medoc .'</td>
                    <td>'. $medoc_vendu .'</td> 
                  </tr>';
        }

        echo '</tbody></table>';
    } else {
        echo '<div class="alert alert-warning text-center">Aucune vente trouvé</div>';
    }
    

  ?>

</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="process.js"></script>



 <footer class="bg-dark text-white text-center text-lg-start">
      <div class="container p-4">
        <div class="row">
          <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
            <h5 class="text-uppercase">À propos</h5>
            <p>
              Ce tableau de bord a été conçu pour gérer facilement vos données
              et accéder rapidement aux fonctionnalités importantes.
            </p>
          </div>
          <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
            <h5 class="text-uppercase">Liens utiles</h5>
            <ul class="list-unstyled mb-0">
              <li><a href="dashboard.php" class="text-white">Accueil</a></li>
              <li><a href="gestion_medicaments.php" class="text-white">Produits</a></li>
              <li><a href="gestion_employe.php" class="text-white">Utilisateurs</a></li>
              <li><a href="#" class="text-white">Contact</a></li>
            </ul>
          </div>
          <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
            <h5 class="text-uppercase">Contact</h5>
            <ul class="list-unstyled">
              <li><i class="bi bi-envelope-fill"></i>contact@pharmarim.mr</li>
              <li><i class="bi bi-phone-fill"></i> +222 44 44 44 44</li>
              <li><i class="bi bi-geo-alt-fill"></i> Nouakchott, Mauritanie</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="text-center p-3" style="background-color: rgba(0,0,0,0.2);">
        © 2025 - Dashboard développé par Malick Thiam
      </div>
</footer>


</body>