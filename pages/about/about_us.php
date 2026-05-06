<?php
require 'connexion.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A propos</title>
     <link rel="icon" type="image/x-icon" href="medicine_6374207.png">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
   <!-- MDBootstrap CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet" />

<!-- Font Awesome (pour les icônes) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
     <style>
    body {
      background-color: #f8f9fa;
    }
    .card-icon {
      font-size: 2rem;
    }
  </style>
</head>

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
      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>
      <a class="nav-item nav-link" href="commande.php">Commande</a>
      <a class="nav-item nav-link" href="commande_medoc.php">Commande Medicament</a>
      <a class="nav-item nav-link active" href="about_us.php">A propos</a>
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
      <a class="nav-item nav-link" href="commande.php">Commande</a>
      <a class="nav-item nav-link" href="commande_medoc.php">Commande Medicament</a>
      <a class="nav-item nav-link active" href="about_us.php">A propos</a>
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
      <a class="nav-item nav-link " href="vente.php">Vente</a>
      
      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>
      <a class="nav-item nav-link" href="commande.php">Commande</a>
      <a class="nav-item nav-link" href="commande_medoc.php">Commande Medicament</a>
      <a class="nav-item nav-link active" href="about_us.php">A propos</a>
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




<body>
<section class="container my-5">
  <div class="card shadow p-4">
    <h3 class="mb-3 text-primary">À propos de PharmaRIM</h3>
    <p>
      <strong>PharmaRIM</strong> est une pharmacie basée à <strong>Nouakchott</strong>, engagée à fournir des médicaments de qualité tout en assurant la sécurité et le respect des normes pharmaceutiques.
    </p>
    <h5 class="mt-4 text-danger">Politique interne et règles de confidentialité</h5>
    <ul class="list-group list-group-flush mb-3">
      <li class="list-group-item">Chaque employé doit utiliser <strong>son propre compte</strong> pour effectuer les ventes. L’usage d’un autre compte est strictement interdit.</li>
      <li class="list-group-item">La <strong>vente de médicaments périmés</strong> est formellement interdite. Le système alerte automatiquement lorsqu’un produit approche de sa date de péremption.</li>
      <li class="list-group-item">Certains médicaments nécessitent <strong>une ordonnance valide</strong>. Toute vente sans justificatif pourra entraîner des sanctions.</li>
      <li class="list-group-item">Chaque opération est enregistrée pour garantir la <strong>traçabilité</strong> et la responsabilité des actions.</li>
    </ul>
    <p>
      Toute infraction à ces règles peut entraîner des <strong>sanctions disciplinaires</strong> ou une suspension d'accès au système. PharmaRIM se réserve le droit de contrôler et auditer les actions des utilisateurs.
    </p>
    <p class="text-muted">
      Pour toute question, veuillez contacter l'administration ou consulter le règlement complet disponible en interne.
    </p>
  </div>
</section>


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
              <li><i class="bi bi-envelope-fill"></i> contact@pharmarim.mr</li>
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
</html>