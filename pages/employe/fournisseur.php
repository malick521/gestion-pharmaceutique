<?php
require 'connexion.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-'.$_SESSION['message']['type'].'">'.$_SESSION['message']['text'].'</div>';
    unset($_SESSION['message']);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Médicaments</title>
    <link rel="icon" type="image/x-icon" href="medicine_6374207.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <!-- DataTables JS -->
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
      <a class="nav-item nav-link" href="vente.php">Vente</a>
      <a class="nav-item nav-link" href="gestion_vente.php">Vendre</a>
      <a class="nav-item nav-link active" href="fournisseur.php">Fournisseur</a>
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
      <a class="nav-item nav-link active" href="fournisseur.php">Fournisseur</a>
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
      <a class="nav-item nav-link" href="vente.php">Vente</a>
      <a class="nav-item nav-link active" href="fournisseur.php">Fournisseur</a>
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


  <div class="container my-4">
    <div class="d-flex justify-content-between mb-4">
        <h4 class="text-primary">Les Fournisseurs </h4>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal_fourn">
            <i class="bi bi-plus-circle"></i> Ajouter Fournisseur
        </button>
  </div>


    <?php
    $sql = "SELECT * FROM fournisseur";
    $result = $connexion->query($sql);
    

    if ($result->num_rows > 0) {
        echo '<table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Telephone</th>
                        <th>Adresse</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>';

        while ($row = $result->fetch_assoc()) {

        $id = $row["id"];
        $nom = $row["nom"];
        $prenom = $row["telephone"];
        $adresse = $row["adresse"];

            echo '<tr>
                    <td>'.htmlspecialchars($row['id']).'</td>
                    <td>'.htmlspecialchars($row['nom']).'</td>
                    <td>'.htmlspecialchars($row['telephone']).'</td>
                    <td>'.htmlspecialchars($row['adresse']).'</td>
                    <td class="text-center action-icons">
                        <a href="#" onclick="confirmerSuppression('.$row['id'].')" class="text-danger" title="Supprimer">
                            <i class="bi bi-trash3"></i>
                        </a>
                       
                    </td>
                  </tr>';
        }

        echo '</tbody></table>';
    } else {
        echo '<div class="alert alert-warning text-center">Aucun fournisseur trouvé</div>';
    }
    
  ?>



</div>

  </div>

<!-- La modoal  --->

<div class="modal fade" id="createModal_fourn" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formModif">
        <div class="modal-body">
          <div class="mb-3">
            <label for="nom" class="form-label">Nom du Fournisseur </label>
            <input type="text" class="form-control" id="nom" name="nom" required>
          </div>
          <div class="mb-3">
            <label for="prix" class="form-label">Telephone</label>
            <input type="number" class="form-control" id="telephone" name="telephone" required>
          </div>
          <div class="mb-3">
            <label for="qte" class="form-label">Adresse</label>
            <input type="text" class="form-control" id="adresse" name="adresse" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="button" class="btn btn-primary" id="create"><i class="fas fa-plus"></i> Ajouter</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
  
function confirmerSuppression(id) {
    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer ce fournisseur ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'supprimer_fournisseur.php?id=' + id;
        }
    });
}
</script>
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
               <?php if ($_SESSION['fonction'] == 1): ?>
              <li><a href="gestion_employe.php" class="text-white">Utilisateurs</a></li>
              <?php endif; ?>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="process3.js"></script>