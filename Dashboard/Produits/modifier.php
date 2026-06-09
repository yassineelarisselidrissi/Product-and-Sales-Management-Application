<?php require("../../controllers/connexion/authentiquation.php"); ?>

<?php
require("../../controllers/connexion.php");
$id = $_GET["id"];

$stm = $pdo->prepare("SELECT * from produit
        where id =:id");
$stm-> execute([":id"=>$id]);
$data = $stm->fetch();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Produit</title>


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
            <span class="navbar-brand">Modifier Produit</span>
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
                <h3>Modifier un Produit</h3>
                <div class="card mt-4">
                    <div class="card-body">

                        <form action="../../controllers/ProductController/modifierController.php" method="POST">
                            <input type="hidden" name="id" value="<?php echo $data["id"];?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Nom du produit</label>
                                <input type="text" name="nom" class="form-control" value="<?php echo $data["nom"];?>" />
                                </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prix d'achat</label>
                                    <input type="number" name="prix_achat" class="form-control" value="<?php echo $data["prix_achat"];?>" />
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prix de vente</label>
                                    <input type="number" name="prix_vente" class="form-control" value="<?php echo $data["prix_vente"];?>" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Quantité</label>
                                    <input type="number" name="quantite" class="form-control" value="<?php echo $data["quantite"];?>" />
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Catégorie</label>
                                    <select class="form-select" name="categorie" value="<?php echo $data["categorie"];?>">
                                        <option>Électronique</option>
                                        <option selected>Ordinateur</option>
                                        <option>Vêtements</option>
                                        <option>Alimentaire</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="liste.html" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-warning">Modifier</button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>