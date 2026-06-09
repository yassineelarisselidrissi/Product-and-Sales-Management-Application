<?php require("../../controllers/connexion/authentiquation.php"); ?>
<?php

require("../../controllers/connexion.php");

    
$date = $_POST["date"];
    
try{
    
    $stm = $pdo->prepare("SELECT * from Vente

    where date = :date");

    $stm->execute([
            ":date" => $date
        ]);
    $listte = $stm->fetchAll();

// pour selectionner le tout les vent 
    $stm1 = $pdo->prepare("SELECT * from Vente");

    $stm1->execute();

    $listte1 = $stm1->fetchAll();

// 

}catch (PDOException $e){

    echo "Error : ".$e->getMessage();

}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rapport Journalier</title>

  <!-- Bootstrap -->
<link rel="stylesheet" href="css/bootstrap.min.css">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { overflow-x: hidden; }
    .sidebar {
      background-color: #1e293b;
      color: white;
      min-height: 100vh;
    }
 /* Sidebar Styles */
        .sidebar {
            min-height: 100vh;
            background-color: #1e293b;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #334155;
            color: white;
            border-left-color: #3b82f6;
        }

        .submenu {
            padding-left: 20px;
            font-size: 0.9rem;
            background-color: #0f172a;
        }

        .submenu a {
            padding: 8px 20px;
            border-left: none;
        }

    .submenu a:hover {
      color: white;
      background-color: transparent;
      border-left: none;
    }
  </style>
</head>
<body>

<!-- Mobile Navbar -->
<nav class="navbar navbar-dark bg-dark d-md-none">
  <div class="container-fluid">
    <button class="btn btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">☰</button>
    <span class="navbar-brand">Rapport Journalier</span>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">


             <div class="col-lg-2 col-md-4 p-0">
                <div id="sidebarMenu" class="sidebar h-100 offcanvas-lg offcanvas-start">
                    <!-- Inclure votre fichier sidebar ici -->
                    <?php require("mainDashboard3.php"); ?>
                </div>
            </div>
    <!-- Main Content -->
    <div class="col-12 col-md-9 col-lg-10 p-4">

      <div class="d-flex justify-content-between align-items-center">
        <h3>📊 Rapport Journalier</h3>
      </div>

      <!-- Date Filter -->
      <!-- <div class="row mt-3"> -->
        <form action="" method="post" class="row mt-3">
            <div class="col-md-4 mb-2">
                <input type="date" class="form-control" name="date">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">Filtrer</button>
            </div>
        </form>
      <!-- </div> -->

      <!-- Summary Cards -->
      <div class="row mt-4">
        <div class="col-12 col-sm-6 col-lg-3 mb-3">
          <div class="card shadow-sm">
            <div class="card-body">
              <h6>Total Ventes</h6>
              <h3><?php echo count($listte); ?></h3>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3 mb-3">
          <div class="card shadow-sm">
            <div class="card-body">
              <h6>Chiffre d'affaires</h6>
              <h3><?php 
            $count = 0;
            foreach($listte as $liste){
              $count = $count + $liste["prix_vente"]*$liste["quantite"];
            }
            echo $count;
            ?></h3>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3 mb-3">
          <div class="card shadow-sm">
            <div class="card-body">
              <h6>Produits vendus</h6>
              <h3><?php echo count($listte1); ?></h3>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3 mb-3">
          <div class="card shadow-sm">
            <div class="card-body">
              <h6>Bénéfice</h6>
              <h3><?php echo array_sum(array_column($listte,'prix_vente'));?> DH</h3>
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="card mt-4">
        <div class="card-body table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach($listte as $liste): ?>
              <tr>
                <td><?php echo $liste["id"];?></td>
                <td><?php echo $liste["produit"]; ?></td>
                <td><?php echo $liste["quantite"]; ?></td>
                <td><?php echo $liste["prix_vente"]; ?></td>
                <td><?php echo $liste["prix_vente"]*$liste["quantite"]; ?></td>
                <td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>