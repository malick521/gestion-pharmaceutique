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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Employes</title>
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
    .swal2-input {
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
      <a class="nav-item nav-link active" href="gestion_employe.php">Employés</a>
      <a class="nav-item nav-link" href="gestion_medicaments.php">Médicaments</a>
      <a class="nav-item nav-link" href="vente.php">Vente</a>
      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>
     <a class="nav-item nav-link" href="gestion_vente.php">Vendre</a>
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
      <a class="nav-item nav-link" href="fournisseur.php">Fournisseur</a>
      <a class="nav-item nav-link" href="gestion_vente.php">Vendre</a>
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
      <a class="nav-item nav-link active" href="dashboard.php">Accueil</a>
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


<div class="container my-4">
    <div class="d-flex justify-content-between mb-4">
        <h4 class="text-primary">Liste des Employés</h4>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal2">
            <i class="bi bi-plus-circle"></i> Ajouter un Employé
        </button>
    </div>

</div>

<!-- MODAL Employe -->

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
            <input type="number" class="form-control" id="numero" name="telephone" required placeholder="Numero">
          </div>
            <div class="mb-3">
            <label for="qte" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required placeholder="Username">
          </div>
        
          <div class="mb-3">
            <label for="qte" class="form-label">Adresse mail</label>
            <input type="email" class="form-control" id="email" name="email" required placeholder="E-mail">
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



<?php 
$sql = "SELECT * FROM utilisateurs";
$employees = $connexion->query($sql);

if ($employees->num_rows > 0) {
    echo "<div class='container my-4'>";
    echo "<table class='table table-bordered table-hover table-striped'>";
    echo "<thead class='table-dark'>
            <tr>
                <th scope='col'>ID</th>
                <th scope='col'>Nom</th>
                <th scope='col'>Prénom</th>
                <th scope='col'>Username</th>
                <th scope='col'>Date d'ajout</th>
                <th scope='col'>Numero</th>
                <th scope='col'>E-mail</th>
                <th scope='col'>Fonction</th>
                <th scope='col' colspan='2' class='text-center'>Actions</th>
            </tr>
          </thead>
          <tbody>";

    while ($row = $employees->fetch_assoc()) {

        $id = $row["id"];
        $nom = $row["nom"];
        $prenom = $row["prenom"];
        $username = $row["username"];
        $mot_de_passe = $row["telephone"];
        $adresse_mail = $row["adresse_mail"];
        $fonction = $row["fonction"];


        echo '<tr>
                <td>'.htmlspecialchars($row['id']).'</td>
                <td>'.htmlspecialchars($row['nom']).'</td>
                <td>'.htmlspecialchars($row['prenom']).'</td>
                <td>'.htmlspecialchars($row['username']).'</td>
                <td>'.htmlspecialchars($row['date_ajout']).'</td>
                <td>'.htmlspecialchars($row['telephone']).'</td>
                <td>'.htmlspecialchars($row['adresse_mail']).'</td>
                <td>'.htmlspecialchars($row['fonction']).'</td>
    <td class="text-center action-icons">
  <a href="#" onclick="modifierEmploye(
    '.$row['id'].',
    \''.htmlspecialchars($row['nom'], ENT_QUOTES).'\',
    \''.htmlspecialchars($row['prenom'], ENT_QUOTES).'\',
    \''.htmlspecialchars($row['username'], ENT_QUOTES).'\',
    \''.htmlspecialchars($row['adresse_mail'], ENT_QUOTES).'\',
    \''.$row['telephone'].'\',
    \''.htmlspecialchars($row['fonction'], ENT_QUOTES).'\'
  )" class="text-warning" title="Modifier">
    <i class="bi bi-pencil-square"></i>
  </a>
  <a href="#" onclick="confirmerSuppression('.$row['id'].')" class="text-danger" title="Supprimer">
    <i class="bi bi-trash3"></i>
  </a>
</td>;       
</tr>';
    }

    echo '</tbody></table></div>';
} else {
    echo "<div class='alert alert-warning text-center'>Aucun employé trouvé.</div>";
}
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="process2.js"></script>

<script>
  
function confirmerSuppression(id) {
    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous Vraiment Supprimer Cet Employé ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'supprimer_employe.php?id=' + id;
        }
    });
}
</script>


<script>

function modifierEmploye(id, nom, prenom, username, adresse_mail, telephone, fonction ) {
    Swal.fire({
        title: 'Modifier un employe',
        html:
            `<input id="swal-nom" class="swal2-input" placeholder="Nom" type="text" value="${nom}">
             <input id="swal-prenom" class="swal2-input" placeholder="Prenom" type="text" value="${prenom}">
             <input id="swal-username" class="swal2-input" placeholder="Username" type="text" value="${username}">
             <input id="swal-adresse_mail" class="swal2-input" placeholder="Adresse Mail" type="text" value="${adresse_mail}">
             <input id="swal-telephone" class="swal2-input" placeholder="Telephone" type="number" value="${telephone}">
             <input id="swal-fonction" class="swal2-input" placeholder="Fonction" type="number" value="${fonction}">`,
        focusConfirm: false,
        confirmButtonText: 'Enregistrer',
        showCancelButton: true,
        cancelButtonText: 'Annuler',
        preConfirm: () => {

            const nom = document.getElementById('swal-nom').value;
            const prenom = document.getElementById('swal-prenom').value;
            const username = document.getElementById('swal-username').value;
            const email = document.getElementById('swal-adresse_mail').value;
            const tel = document.getElementById('swal-telephone').value;
            const fonction = document.getElementById('swal-fonction').value;

            if (!nom || !prenom || !username || !email || !tel || !fonction) {
                Swal.showValidationMessage('Veuillez remplir tous les champs requis.');
                return false;
            }

            // Envoi des données en AJAX
            return $.post('modifier_employe.php', {
                id,
                nom,
                prenom:prenom,
                username:username,
                adresse_mail:email,
                telephone:tel,
                fonction,

            }).then(response => {
                if (response.trim() === "success") {
                    Swal.fire('Succès', 'Employé modifié avec succès.', 'success');
                    setTimeout(() => location.reload(), 3000);
                } else {
                    Swal.showValidationMessage(response);
                }
            }).catch(() => {
                Swal.fire('Erreur', 'Une erreur est survenue.', 'error');
            });
        }
    });
}
</script>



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