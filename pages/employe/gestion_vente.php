<?php

require 'connexion.php';


session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

?>

<!-- Dediee a l'affichage des ventes -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Ventes</title>
    <link rel="icon" type="image/x-icon" href="medicine_6374207.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  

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
        .container.my-4, .container.mt-5 {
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
          .container.my-4, .container.mt-5 {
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
       <a class="nav-item nav-link active" href="gestion_vente.php">Vendre</a>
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
       <a class="nav-item nav-link active" href="gestion_vente.php">Vendre</a>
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
      <a class="nav-item nav-link" href="vente.php">Vente</a>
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


 

<div class="container mt-5">

  <h2 class="mb-4 text-primary">Nouvelle Vente</h2>

  <form action="vente.php" method="POST" id="venteForm">

    <div class="mb-3">
      <label for="id_medicament" class="form-label">Médicament</label>
      <select name="id_medicament" id="id_medicament" class="form-select" required>
        <option value="">-- Choisissez un médicament --</option>
        <?php
          // Connexion a la base et recuperation des medicaments
          require 'connexion.php';
          $sql = "SELECT id, nom, prix FROM medicament";
          $result = $connexion->query($sql);
          while ($row = $result->fetch_assoc()) {
              echo "<option value='{$row['id']}' data-prix='{$row['prix']}'>{$row['nom']}</option>";
          }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="prix_unitaire" class="form-label">Prix unitaire (UM)</label>
      <input type="text" id="prix_unitaire" class="form-control" readonly>
    </div>

    <div class="mb-3">
      <label for="quantite" class="form-label">Quantité</label>
      <input type="number" name="quantite" id="quantite" class="form-control" min="1" required>
    </div>

    <div class="mb-3">
      <label for="total" class="form-label">Total (UM)</label>
      <input type="text" id="total" name="total" class="form-control" readonly>
    </div>

    <button type="submit" class="btn btn-success">Enregistrer la vente</button>
  </form>

  <script>
    $(document).ready(function () {
      // Quand on sélectionne un médicament
      $('#id_medicament').on('change', function () {
        let prix = $('option:selected', this).data('prix');
        $('#prix_unitaire').val(prix);
        calculerTotal();
      });

      // Quand la quantite change
      $('#quantite').on('input', function () {
        calculerTotal();
      });

      function calculerTotal() {
        let prix = parseFloat($('#prix_unitaire').val());
        let qte = parseInt($('#quantite').val());
        if (!isNaN(prix) && !isNaN(qte)) { // si prix et qte sont des reels c-a-d pas 
          $('#total').val(prix * qte);
        } else {
          $('#total').val('');
        }
      }
    });
  </script>



</div>

<br><br>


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
              <li><a href="vente.php" class="text-white">Vente</a></li>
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