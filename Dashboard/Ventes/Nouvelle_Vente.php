<?php require("../../controllers/connexion/authentiquation.php"); ?>
<?php 
require("../../controllers/connexion.php");

$stm = $pdo->prepare("SELECT * from produit");
$stm->execute();
$ls = $stm->fetchAll();




?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Vente</title>
    <!-- Bootstrap -->
</head>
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
            <span class="navbar-brand">Nouvelle Vente</span>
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
                <h3>Nouvelle Vente</h3>


                <div class="card mt-4">
                    <div class="card-body">

                        <form action="../../controllers/SaleControllerr/ajouter.php" method="post">

                            <div class="mb-3">
                                <label class="form-label">Produit</label>
                                <select class="form-select" name="produit" id="produit">
                                    <?php foreach($ls as $row): ?>
                                        <option value="<?= $row['nom'] ?>" data-prix="<?= $row['prix_vente'] ?>">
                                            <?= $row['nom'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prix de vente</label>
                                    <!-- <input type="number" name="prix_vente" class="form-control" placeholder="0.00"> -->
                                    <input type="number" name="prix_vente" id="prix" class="form-control" placeholder="0.00">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Quantité</label>
                                    <input type="number" name="quantite" class="form-control" placeholder="1">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Client (optionnel)</label>
                                    <input type="text" name="client" class="form-control" placeholder="Nom du client">
                                    
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Statut</label>
                                    <select class="form-select" name="statut">
                                        <option>Payée</option>
                                        <option>En attente</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">Valider la vente</button>
                                <button type="reset" class="btn btn-secondary">Annuler</button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
    
    let select = document.getElementById("produit");
    let prixInput = document.getElementById("prix");

    select.addEventListener("change", function () {

        let option = this.options[this.selectedIndex];
        let prix = option.getAttribute("data-prix");

        prixInput.value = prix;

    });
    
    </script>
<script src="js/bootstrap.bundle.min.js"></script>
</body>