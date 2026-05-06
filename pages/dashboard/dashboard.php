 <?php 

require 'connexion.php';

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// on recupere le nmbre de medicaments : 
$recupere = "SELECT COUNT(id) AS total FROM medicament";
$resultat_1 = $connexion->query($recupere);

if ($resultat_1) {
    $row_1 = $resultat_1->fetch_assoc(); 
}

// on recupere le nmbre d'employees ici :
$employe = "SELECT COUNT(id) AS total_users FROM utilisateurs";
$resultat_2 = $connexion->query($employe);

$rupture = "SELECT COUNT(id) AS total_rupture FROM medicament WHERE quantite_en_stock < 50";

$resultat_rupture = $connexion->query($rupture);

if ($resultat_2) {
    $row_2 = $resultat_2->fetch_assoc(); 
}

if($resultat_rupture){
  $row_3 = $resultat_rupture->fetch_assoc();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <title>PharmaRIM</title>
  <meta charset="utf-8">
  <link rel="icon" type="image/x-icon" href="medicine_6374207.png">
  <meta name="viewport" content="width=device-width, initial-scale=1">
   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <!-- Dans le <head> -->
   <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->

<!-- Avant </body> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --> -->

<style>
    
.card-icon {
      font-size: 2rem;
    }

 body {
  background-image: url("medicine-blue-background-flat-lay.jpg");
  background-size: cover;
  background-repeat: no-repeat;
  
  background-attachment: fixed;
}




</style>
<!-- Ajout du style moderne et responsive -->
<style>
:root {
    --primary-color: #10b981;
    --primary-dark: #059669;
    --secondary-color: #3b82f6;
    --accent-color: #8b5cf6;
    --text-primary: #1f2937;
    --text-secondary: #6b7280;
    --text-light: #9ca3af;
    --bg-primary: #ffffff;
    --bg-secondary: #f9fafb;
    --bg-tertiary: #f3f4f6;
    --border-color: #e5e7eb;
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --radius-xl: 1rem;
    --radius-2xl: 1.5rem;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(120deg, #e0f7fa 0%, #f8fff8 100%);
    min-height: 100vh;
    color: #1f2937;
    position: relative;
    overflow-x: hidden;
}

/* Particules animées en arrière-plan */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.3) 0%, transparent 50%);
    animation: float 20s ease-in-out infinite;
    z-index: -2;
}

body::after {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: url('medicine-blue-background-flat-lay.jpg') center/cover no-repeat;
    opacity: 0.18;
    z-index: -1;
}

.card {
    border-radius: 1.5rem !important;
    box-shadow: 0 8px 24px rgba(44, 62, 80, 0.10) !important;
    border: none !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: rgba(255,255,255,0.97) !important;
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    position: relative;
    overflow: hidden;
    margin-bottom: 1.5rem;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
    background-size: 200% 100%;
    animation: gradientShift 3s ease infinite;
}

.card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 16px 32px rgba(16,185,129,0.12) !important;
}

.card .card-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: #10b981;
    filter: drop-shadow(0 4px 8px rgba(16,185,129,0.15));
    transition: transform 0.3s ease;
}

.card:hover .card-icon {
    transform: scale(1.1);
}

.navbar, .navbar-dark.bg-dark {
    border-radius: 1.5rem;
    box-shadow: 0 2px 12px rgba(44, 62, 80, 0.10);
    margin-bottom: 2rem;
    background: rgba(31,41,55,0.95) !important;
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(255,255,255,0.1);
    position: relative;
    overflow: hidden;
}

.navbar-brand {
    font-weight: 700;
    font-size: 1.5rem;
    transition: transform 0.3s ease;
}

.navbar-brand:hover {
    transform: scale(1.05);
}

.navbar-brand img {
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
    transition: transform 0.3s ease;
}

.navbar-brand:hover img {
    transform: rotate(5deg);
}

.nav-link {
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 0.5rem;
    margin: 0 0.25rem;
}

.nav-link:hover {
    background: rgba(16,185,129,0.08);
    color: #059669 !important;
    transform: translateY(-2px);
}

.nav-link.active {
    background: linear-gradient(135deg, #10b981, #3b82f6);
    color: white !important;
    box-shadow: 0 4px 12px rgba(16,185,129,0.08);
}

.btn, .btn-primary, .btn-success, .btn-warning, .btn-secondary {
    border-radius: 1rem !important;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(16,185,129,0.08);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    border: none;
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn:hover::before {
    left: 100%;
}

.btn:hover, .btn:focus {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 8px 24px rgba(16,185,129,0.12);
}

.btn:active {
    transform: translateY(-1px);
}

.list-group-item {
    border-radius: 0.75rem !important;
    margin-bottom: 0.5rem;
    font-weight: 500;
    transition: background 0.2s, color 0.2s;
}
.list-group-item.active, .list-group-item.bg-primary {
    background: linear-gradient(90deg, #10b981, #3b82f6) !important;
    color: #fff !important;
    border: none !important;
}

footer, .bg-dark.text-white {
    border-radius: 1.5rem 1.5rem 0 0;
    box-shadow: 0 -2px 12px rgba(0,0,0,0.08);
    background: rgba(31,41,55,0.98) !important;
    color: #fff;
    margin-top: 2rem;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes gradientShift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(1deg); }
    66% { transform: translateY(10px) rotate(-1deg); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Animations d'entrée */
.container, .container-fluid {
    padding-left: 1.5rem !important;
    padding-right: 1.5rem !important;
}

.card {
    animation: fadeInUp 0.6s ease-out;
    animation-fill-mode: both;
}

.card:nth-child(1) { animation-delay: 0.1s; }
.card:nth-child(2) { animation-delay: 0.2s; }
.card:nth-child(3) { animation-delay: 0.3s; }
.card:nth-child(4) { animation-delay: 0.4s; }

/* Responsive Design */
@media (max-width: 1200px) {
    .card {
        margin-bottom: 1.5rem;
    }
}

@media (max-width: 991px) {
    .card {
        margin-bottom: 1.5rem;
    }
    .navbar {
        font-size: 0.9rem;
    }
    .navbar-brand {
        font-size: 1.25rem;
    }
}

@media (max-width: 768px) {
    .container, .container-fluid {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
    .card {
        padding: 1rem;
    }
    .navbar {
        font-size: 0.9rem;
    }
    h2 {
        font-size: 1.5rem !important;
    }
    h5 {
        font-size: 1.1rem !important;
    }
    .card-icon {
        font-size: 2.5rem !important;
    }
}

@media (max-width: 576px) {
    .container, .container-fluid {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }
    .card {
        padding: 0.75rem;
        margin-bottom: 1rem;
    }
    .navbar {
        font-size: 0.85rem;
        margin: 0.25rem;
    }
    .navbar-brand {
        font-size: 1.1rem;
    }
    h2 {
        font-size: 1.25rem !important;
    }
    h5 {
        font-size: 1rem !important;
    }
    .card-icon {
        font-size: 2rem !important;
    }
    .btn {
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
    }
}

@media (max-width: 480px) {
    .container, .container-fluid {
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
    }
    .card {
        padding: 0.5rem;
    }
    .navbar {
        font-size: 0.8rem;
    }
    h2, h5 {
        font-size: 1rem !important;
    }
    .card-icon {
        font-size: 1.75rem !important;
    }
}

/* Mode sombre automatique */
@media (prefers-color-scheme: dark) {
    :root {
        --text-primary: #f9fafb;
        --text-secondary: #d1d5db;
        --text-light: #9ca3af;
        --bg-primary: #1f2937;
        --bg-secondary: #111827;
        --bg-tertiary: #374151;
        --border-color: #374151;
    }
    
    body {
        background: linear-gradient(135deg, #232526 0%, #414345 100%);
        color: var(--text-primary);
    }
    
    .card {
        background: rgba(31,41,55,0.95) !important;
        color: var(--text-primary) !important;
        border: 1px solid rgba(255,255,255,0.1);
    }
    
    .navbar, footer {
        background: rgba(17,24,39,0.98) !important;
        color: #fff;
        border: 1px solid rgba(255,255,255,0.1);
    }
    
    .list-group-item {
        background: rgba(31,41,55,0.8) !important;
        color: var(--text-primary) !important;
        border: 1px solid rgba(255,255,255,0.1);
    }
    
    .list-group-item.active, .list-group-item.bg-primary {
        background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)) !important;
        color: #fff !important;
    }
    
    .modal-content {
        background: rgba(31,41,55,0.95) !important;
        color: var(--text-primary) !important;
        border: 1px solid rgba(255,255,255,0.1);
    }
    
    .form-control {
        background: rgba(17,24,39,0.8) !important;
        color: var(--text-primary) !important;
        border: 1px solid rgba(255,255,255,0.2) !important;
    }
    
    .form-control:focus {
        background: rgba(17,24,39,0.9) !important;
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25) !important;
    }
}

/* Amélioration de l'accessibilité */
@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* Focus visible pour l'accessibilité */
.btn:focus-visible,
.nav-link:focus-visible,
.form-control:focus-visible {
    outline: 2px solid var(--primary-color);
    outline-offset: 2px;
}

/* Amélioration du contraste */
.card-title {
    font-weight: 700;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

/* Effet de brillance sur les cards */
.card::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        45deg,
        transparent 30%,
        rgba(255, 255, 255, 0.05) 50%,
        transparent 70%
    );
    transform: rotate(45deg);
    animation: shine 8s ease-in-out infinite;
    pointer-events: none;
}

@keyframes shine {
    0%, 100% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    50% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}
</style>
   

</head>

<body>
<?php if ($_SESSION['fonction'] == 1): // ADMIN ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="medicine_6374207.png" width="30" height="30" alt="logo">
      <b class="ms-2">PharmaRIM</b>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="gestion_employe.php">Employés</a></li>
        <li class="nav-item"><a class="nav-link" href="gestion_medicaments.php">Médicaments</a></li>
        <li class="nav-item"><a class="nav-link" href="vente.php">Les Ventes</a></li>
        <li class="nav-item"><a class="nav-link" href="gestion_vente.php">Vendre</a></li>
        <li class="nav-item"><a class="nav-link" href="fournisseur.php">Fournisseur</a></li>
        <li class="nav-item"><a class="nav-link" href="commande.php">Commande</a></li>
        <li class="nav-item"><a class="nav-link" href="commande_medoc.php">Commande Médicament</a></li>
      </ul>

      <div class="d-flex">
        <a class="nav-link text-danger" href="logout.php">
          <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
        <span class="nav-link text-white">
          <i class="bi bi-person-circle"></i>
          <b><?= $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></b>
        </span>
      </div>
    </div>
  </div>
</nav>
<?php endif; ?>

<?php if ($_SESSION['fonction'] == 2): // VENDEUR ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="medicine_6374207.png" width="30" height="30" alt="logo">
      <b class="ms-2">PharmaRIM</b>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="gestion_medicaments.php">Médicaments</a></li>
        <li class="nav-item"><a class="nav-link" href="gestion_vente.php">Vendre</a></li>
        <li class="nav-item"><a class="nav-link" href="fournisseur.php">Fournisseur</a></li>
        <li class="nav-item"><a class="nav-link" href="commande.php">Commande</a></li>
        <li class="nav-item"><a class="nav-link" href="commande_medoc.php">Commande Médicament</a></li>
        <li class="nav-item"><a class="nav-link" href="about_us.php">À propos</a></li>
      </ul>

      <div class="d-flex">
        <a class="nav-link text-danger" href="logout.php">
          <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
        <span class="nav-link text-white">
          <i class="bi bi-person-circle"></i>
          <b><?= $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></b>
        </span>
      </div>
    </div>
  </div>
</nav>
<?php endif; ?>

<?php if ($_SESSION['fonction'] == 3): // COMPTABLE ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="medicine_6374207.png" width="30" height="30" alt="logo">
      <b class="ms-2">PharmaRIM</b>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="vente.php">Vente</a></li>
        <li class="nav-item"><a class="nav-link" href="fournisseur.php">Fournisseur</a></li>
        <li class="nav-item"><a class="nav-link" href="commande.php">Commande</a></li>
        <li class="nav-item"><a class="nav-link" href="commande_medoc.php">Commande Médicament</a></li>
        <li class="nav-item"><a class="nav-link" href="about_us.php">À propos</a></li>
      </ul>

      <div class="d-flex">
        <a class="nav-link text-danger" href="logout.php">
          <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
        <span class="nav-link text-white">
          <i class="bi bi-person-circle"></i>
          <b><?= $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></b>
        </span>
      </div>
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
      <a class="nav-item nav-link active" href="dashboard.php">Accueil</a>
      <a class="nav-item nav-link" href="gestion_medicaments.php">Médicaments</a>
      <a class="nav-item nav-link" href="gestion_vente.php">Vendre</a>
      
      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>
      <a class="nav-item nav-link" href="commande.php">Commande</a>
      <a class="nav-item nav-link" href="commande_medoc.php">Commande Medicament</a>
      <a class="nav-item nav-link" href="about_us.php">A propos</a>
    </div>


    <div class="ms-auto d-flex align-items-center me-4">
      <a class="nav-item nav-link me-3" href="logout.php" style="color:red;">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
      </a>
      <a class="nav-item nav-link" style="color:white;">
        <i class="bi bi-person-circle"></i>
        <b><?= $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></b>
      </a>
    </div>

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
      <a class="nav-item nav-link active" href="dashboard.php">Accueil</a>
      <a class="nav-item nav-link" href="vente.php">Vente</a> 
      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>
      <a class="nav-item nav-link" href="commande.php">Commande</a>
      <a class="nav-item nav-link" href="commande_medoc.php">Commande Medicament</a>
      <a class="nav-item nav-link" href="about_us.php">A propos</a>
    </div>


    <div class="ms-auto d-flex align-items-center me-4">
      <a class="nav-item nav-link me-3" href="logout.php" style="color:red;">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
      </a>
      <a class="nav-item nav-link" style="color:white;">
        <i class="bi bi-person-circle"></i>
        <b><?= $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></b>
      </a>
    </div>

  </div>
</div>

</nav>

<?php endif; ?>

  <!-- Contenu principal -->
  <div class="container py-4">
    <h2 class="mb-4" style="color:#fff;">Bienvenue sur le tableau de bord, <b><?= $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></b></h2>


    <!-- Statistiques -->
  <?php if ($_SESSION['fonction'] == 1): ?>
    <div class="row g-4">
     
      <div class="col-md-3">
      <div class="card text-white bg-primary h-100">
        <div class="card-body">
            <i class="bi bi-person-fill card-icon"></i>
            <?php

            ?>
           <a href="gestion_employe.php" style="color:white;"><h5 class="card-title mt-2"><?= $row_2['total_users']?> Employés</h5></a>
          </div>
        </div> 
      </div>
      
      <div class="col-md-3">
        <div class="card text-white bg-success h-100">
          <div class="card-body">
            <i class="bi bi-capsule-pill card-icon"></i>
            <a href="gestion_medicaments.php" style="color:white;"><h5 class="card-title mt-2"><?= $row_1['total'] ?> Médicaments</h5></a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-danger h-100">
          <div class="card-body">
            <i class="bi bi-exclamation-triangle-fill card-icon"></i>
            <a href ="#rupture.php"  style="color:white;"><h5 class="card-title mt-2"><?=  $row_3['total_rupture'] ?> en rupture</h5></a>
          </div>
        </div>
      </div>
 <div class="col-md-3">
        <div class="card text-white bg-warning h-100">
          <div class="card-body">
            <i class="bi bi-cash-coin card-icon"></i>
            <a href ="vente.php"  style="color:white;"><h5 class="card-title mt-2">Ventes : 0 MRU</h5></a>
          </div>
        </div>
      </div> 
    </div>

    
    <?php endif; ?>

<!-- Vendeur -->

  <?php if ($_SESSION['fonction'] == 2): ?>
    <div class="row g-4">
     
      <!-- <div class="col-md-3">
      <div class="card text-white bg-primary h-100">
        <div class="card-body">
            <i class="bi bi-person-fill card-icon"></i>
            <?php

            ?>
           <a href="gestion_employe.php" style="color:white;"><h5 class="card-title mt-2"><?= $row_2['total_users']?> Employés</h5></a>
          </div>
        </div> 
      </div> -->
      
      <div class="col-md-3">
        <div class="card text-white bg-success h-100">
          <div class="card-body">
            <i class="bi bi-capsule-pill card-icon"></i>
            <a href="gestion_medicaments.php" style="color:white;"><h5 class="card-title mt-2"><?= $row_1['total'] ?> Médicaments</h5></a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-danger h-100">
          <div class="card-body">
            <i class="bi bi-exclamation-triangle-fill card-icon"></i>
            <a href ="#rupture.php"  style="color:white;"><h5 class="card-title mt-2"><?=  $row_3['total_rupture'] ?> en rupture</h5></a>
          </div>
        </div>
      </div>

 <!--<div class="col-md-3">
        <div class="card text-white bg-warning h-100">
          <div class="card-body">
            <i class="bi bi-cash-coin card-icon"></i>
            <a href ="vente.php"  style="color:white;"><h5 class="card-title mt-2">Ventes : 0 MRU</h5></a>
          </div>
        </div>
      </div> -->
    </div>

    <?php endif; ?>


     <?php if ($_SESSION['fonction'] == 3): ?>

    <div class="row g-4">
     
   <!-- <div class="col-md-3">
      <div class="card text-white bg-primary h-100">
        <div class="card-body">
            <i class="bi bi-person-fill card-icon"></i>
            <?php

            ?>
           <a href="gestion_employe.php" style="color:white;"><h5 class="card-title mt-2"><?= $row_2['total_users']?> Employés</h5></a>
          </div>
        </div> 
      </div> -->
      
     <!--<div class="col-md-3">
        <div class="card text-white bg-success h-100">
          <div class="card-body">
            <i class="bi bi-capsule-pill card-icon"></i>
            <a href="gestion_medicaments.php" style="color:white;"><h5 class="card-title mt-2"><?= $row_1['total'] ?> Médicaments</h5></a>
          </div>
        </div>
      </div>-->


     <!-- <div class="col-md-3">
        <div class="card text-white bg-danger h-100">
          <div class="card-body">
            <i class="bi bi-exclamation-triangle-fill card-icon"></i>
            <a href ="#rupture.php"  style="color:white;"><h5 class="card-title mt-2"><?=  $row_3['total_rupture'] ?> en rupture</h5></a>
          </div>
        </div>
      </div> -->


    <div class="col-md-3">
        <div class="card text-white bg-warning h-100">
          <div class="card-body">
            <i class="bi bi-cash-coin card-icon"></i>
            <a href ="vente.php"  style="color:white;"><h5 class="card-title mt-2">Ventes : 0 MRU</h5></a>
          </div>
     </div>
      </div>

    </div>

    <?php endif; ?>



    <!-- Carrousel -->

<div class="container-fluid my-4">
  <div class="mx-auto" style="max-width: 1500px;">
     <div style="background-color: rgba(24, 39, 166, 0.2); border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); padding: 20px;">
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="young-handsome-physician-medical-robe-with-stethoscope.jpg" class="d-block w-100" style="height: 400px; object-fit: cover;" alt="PharmaRIM">
        </div>
        <div class="carousel-item">
          <img src="pexels-pixabay-356040.jpg" class="d-block w-100" style="height: 400px; object-fit: cover;" alt="...">
        </div>
        <div class="carousel-item">
          <img src="pexels-pixabay-139398.jpg" class="d-block w-100" style="height: 400px; object-fit: cover;" alt="...">
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Précédent</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Suivant</span>
      </button>
    </div>
    </div>
  </div>
</div>


<?php if ($_SESSION['fonction'] == 1): ?>
<div class="container py-4">
<h2 class="mb-4" style="color:white;">En tant qu'Administrateur, vous disposer de tous les droits sur la plateforme !</h2>
</div>

<div class="list-group">
  <a href="#" class="list-group-item list-group-item-action bg-primary text-white active disabled">
    Ce que vous pouvez consulter : 
  </a>
  <a href="gestion_medicaments.php" class="list-group-item list-group-item-action">Les Médicaments</a>
  <a href="gestion_employe.php" class="list-group-item list-group-item-action">Les Employé(e)s</a>
  <a href="vente.php" class="list-group-item list-group-item-action">Les Ventes</a>
  <a href="about_us.php" class="list-group-item list-group-item-action">A propos de PharmaRIM</a>
</div>
<br><br>

<div>
<h2 class="mb-4" style="color:white;">Ajouter un Médicament : </h2>
   <div class="d-flex justify-content-between mb-4">
        <button class="btn btn-success  bg-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="bi bi-plus-circle"></i> Ajouter Medicament
        </button>
    </div>
</div>

<div class="modal fade" id="createModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formModif">
        <div class="modal-body">
          <div class="mb-3">
            <label for="nom" class="form-label">Nom du médicament</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
          </div>
          <div class="mb-3">
            <label for="prix" class="form-label">Prix (en MRU)</label>
            <input type="number" class="form-control" id="prix" name="prix" required>
          </div>
          <div class="mb-3">
            <label for="qte" class="form-label">Quantité en stock</label>
            <input type="number" class="form-control" id="qte" name="qte" required>
          </div>
          <div class="mb-3">
            <label for="date_exp" class="form-label">Date d'expiration</label>
            <input type="text" class="form-control" id="date_exp" name="date_exp" placeholder="23/03/2026" required>
          </div>
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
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

<div>
<h2 class="mb-4" style="color:white;">Ajouter Employé : </h2>
   <div class="d-flex justify-content-between mb-4">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal2">
          <i class="bi bi-plus-circle"></i> Ajouter un Employé
        </button>
    </div>
</div>


<div class="modal fade" id="createModal2" tabindex="-1">

  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formModif2">
        <div class="modal-body">
          <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required placeholder="Nom">
          </div>
          <div class="mb-3">
            <label for="prix" class="form-label">Prenom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required placeholder="Prenom">
          </div>
          <div class="mb-3">
            <label for="qte" class="form-label">Numero</label>
            <input type="number" class="form-control" id="numero" name="numero" required placeholder="Numero">
          </div>
            <div class="mb-3">
            <label for="qte" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required placeholder="Username">
          </div>
             <div class="mb-3">
            <label for="qte" class="form-label">Mot de passe</label>
            <input type="text" class="form-control" id="password" name="password" required placeholder="Mot de passe">
          </div>
            <div class="mb-3">
            <label for="qte" class="form-label">Fonction</label>
            <input type="number" class="form-control" id="fonction" name="fonction" required placeholder="Fonction (ex : 1,2 ou 3)">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="button" class="btn btn-primary" id="create2"><i class="fas fa-plus"></i> Ajouter</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div>
<h2 class="mb-4" style="color:white;">Effectuer une vente : </h2>
   <div class="d-flex justify-content-between mb-4">
        <button class="btn btn-success  bg-warning">
            <a href="gestion_vente.php" style="color:white;"><i class="bi bi-cash-coin"></i> Faire une vente</a>
        </button>
    </div>
</div>

<?php endif ?>






<?php if ($_SESSION['fonction'] == 2): ?>
<div class="container py-4">
<h2 class="mb-4" style="color:white;">En tant que Vendeur, vous pouvez : Consulter  les Medicaments disponible et effectuer des ventes </h2>
</div>

<div class="list-group">
  <a href="#" class="list-group-item list-group-item-action bg-primary text-white active disabled">
    Ce que vous pouvez consulter : 
  </a>
  <a href="gestion_medicaments.php" class="list-group-item list-group-item-action">Les Médicaments</a>
  <a href="gestion_vente.php" class="list-group-item list-group-item-action">Faire Des Ventes</a>
  <a href="about_us.php" class="list-group-item list-group-item-action">A propos de PharmaRIM</a>
</div>

<?php endif ?>

<?php if ($_SESSION['fonction'] == 3): ?>
<div class="container py-4">
<h2 class="mb-4" style="color:white;">En tant que Comptable, vous pouvez : Consulter les ventes et les Statistiques !</h2>
</div>

<div class="list-group">
  <a href="#" class="list-group-item list-group-item-action bg-primary text-white active disabled">
    Ce que vous pouvez consulter : 
  </a>
  <a href="#" class="list-group-item list-group-item-action">Les Statistiques</a>
  <a href="vente.php" class="list-group-item list-group-item-action">Les Ventes</a>
  <a href="about_us.php" class="list-group-item list-group-item-action">A propos de PharmaRIM</a>
</div>
<?php endif ?>



</div>




    <!-- Ton footer ici (identique à ce que tu avais) -->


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
        © 2025 - Dashboard développé par Mokhtar Ahmed
      </div>
</footer>

 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</body>


</html>






