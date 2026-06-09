<?php
require("../../controllers/connexion.php");
$data = $pdo->prepare("SELECT * from produit");
$data->execute();
$liste = $data->fetchAll();
?>
<?php require("../../controllers/connexion/authentiquation.php"); ?>



<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste Produits</title>

  <!-- Bootstrap -->
<link rel="stylesheet" href="css/bootstrap.min.css">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
  <style>
    body { 
        background-color: #f1f5f9; /* Fond gris clair pour le contenu */
        overflow-x: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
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

    /* Table Styling */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      background-color: #ffffff;
    }

    .table thead th {
      background-color: #f8fafc;
      color: #475569;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      border-bottom: 2px solid #e2e8f0;
      padding: 1rem;
      white-space: nowrap;
    }

    .table tbody td {
      vertical-align: middle;
      padding: 1rem;
      color: #334155;
      border-bottom: 1px solid #f1f5f9;
    }

    .table-hover tbody tr:hover {
      background-color: #f8fafc;
    }

    /* Search Input */
    .form-control:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
    }

    /* Buttons */
    .btn-primary {
      background-color: #3b82f6;
      border-color: #3b82f6;
      border-radius: 8px;
      padding: 0.5rem 1rem;
    }
    
    .btn-primary:hover {
      background-color: #2563eb;
      border-color: #2563eb;
    }

    .btn-warning {
      background-color: #f59e0b;
      border-color: #f59e0b;
      color: white;
      border-radius: 6px;
    }
    
    .btn-warning:hover {
      background-color: #d97706;
      color: white;
    }

    .btn-danger {
      background-color: #ef4444;
      border-color: #ef4444;
      border-radius: 6px;
      color: white;
    }
    
    .btn-danger:hover {
      background-color: #dc2626;
      color: white;
    }
  </style>
</head>
<body>

<!-- Mobile Navbar -->
<nav class="navbar navbar-dark bg-dark d-md-none">
  <div class="container-fluid">
    <button class="btn btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">☰</button>
    <span class="navbar-brand">Produits</span>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">

             <div class="col-lg-2 col-md-4 p-0">
                <div id="sidebarMenu" class="sidebar h-100 offcanvas-lg offcanvas-start">
                    <!-- Inclure votre fichier sidebar ici -->
                    <?php require("mainDashboard2.php"); ?>
                </div>
            </div>

    <!-- Main Content -->
    <div class="col-12 col-md-9 col-lg-10 p-4">

      <div class="d-flex justify-content-between align-items-center">
        <h3>Liste des Produits</h3>
        <a href="Ajouter.php" class="btn btn-primary">+ Ajouter</a>
      </div>

      <!-- Search -->
      <div class="mt-3 mb-3">
        <input type="text" class="form-control" placeholder="Rechercher un produit...">
      </div>

      <!-- Table -->
      <div class="card">
        <div class="card-body table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prix Achat</th>
                <th>Prix Vente</th>
                <th>Quantité</th>
                <th>Catégorie</th>
                <th>Image</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($liste as $liste): ?>
              <tr>
                <td><?php echo $liste["id"];?></td>
                <td><?php echo $liste["nom"]; ?></td>
                <td><?php echo $liste["prix_achat"]; ?></td>
                <td><?php echo $liste["prix_vente"]; ?></td>
                <td><?php echo $liste["quantite"]; ?></td>
                <td><?php echo $liste["categorie"]; ?></td>
                <td><img src="../../controllers/ProductController/Uploads/<?php echo $liste['image']; ?>"></td>
                <td>
                  <a href="modifier.php?id=<?= $liste["id"] ?>" class="btn btn-sm btn-warning">Modifier</a>
                  <a href="../../controllers/ProductController/supprimerContoller.php?id=<?= $liste["id"] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</a>
                </td>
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