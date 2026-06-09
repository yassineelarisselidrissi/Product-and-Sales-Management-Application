<?php require("../../controllers/connexion/authentiquation.php"); ?>
<?php
require("../../controllers/connexion.php");
$data = $pdo->prepare("SELECT * from Vente");
$data->execute();
$liste = $data->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Historique des Ventes</title>


  <!-- Bootstrap -->
<link rel="stylesheet" href="css/bootstrap.min.css">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      overflow-x: hidden;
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
      <span class="navbar-brand">Historique</span>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">

             <div class="col-lg-2 col-md-4 p-0">
                <div id="sidebarMenu" class="sidebar h-100 offcanvas-lg offcanvas-start">
                    <!-- Inclure votre fichier sidebar ici -->
                     <?php require("mainDashboard4.php"); ?>
                </div>
            </div>
      <!-- Main Content -->
      <div class="col-12 col-md-9 col-lg-10 p-4">

        <div class="d-flex justify-content-between align-items-center">
          <h3>Historique des Ventes</h3>
        </div>
        <!-- Filters -->
        <div class="row mt-3">
          <div class="col-md-4 mb-2">
            <input type="date" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <input type="text" class="form-control" placeholder="Client">
          </div>
        </div>
        <!-- Table -->
        <div class="card mt-3">
          <div class="card-body table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Date</th>
                  <th>Produit</th>
                  <th>Client</th>
                  <th>Quantité</th>
                  <th>Total</th>
                  <th>Statut</th>
                </tr>
              </thead>
              <tbody>
            <?php foreach($liste as $liste): ?>
              <tr>
                <td><?php echo $liste["id"];?></td>
                <td><?php echo $liste["date"]; ?></td>
                <td><?php echo $liste["produit"]; ?></td>
                <td><?php echo $liste["client"]; ?></td>
                <td id="quantite" ><?php echo $liste["quantite"]; ?></td>
                <td id="total"><?php echo  $liste["quantite"]*$liste["prix_vente"] ; ?></td>
                <td><span <?php if($liste["statut"] == 'En attente'){
                  $color = "badge bg-warning text-dark" ;
                  } else {
                    $color = "badge bg-success text-dark";
                  }
                  ?> 
                  class="<?php echo $color; ?>"><?php echo $liste["statut"]; ?></span></td>
              </tr>
              
                <!-- <tr>
                  <td>2</td>
                  <td>2026-05-19</td>
                  <td>T-shirt</td>
                  <td>---</td>
                  <td>2</td>
                  <td>200 DH</td>
                  <td><span class="badge bg-warning text-dark">En attente</span></td>
                </tr> -->
            <?php endforeach; ?>

              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script>
  let total = document.getElementById("total");
  let prix = do;


  
  </script>
</body>
</html>