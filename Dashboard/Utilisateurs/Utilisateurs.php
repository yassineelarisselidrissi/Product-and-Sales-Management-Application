<?php require("../../controllers/connexion/authentiquation.php"); ?>

<?php
require("../../controllers/connexion.php");
$data = $pdo->prepare("SELECT * from login");
$data->execute();
$liste = $data->fetchAll();
?>




<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" rel="stylesheet">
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
            <span class="navbar-brand">Utilisateurs</span>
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
                    <h3>👤 Utilisateurs</h3>
                    <a class="btn btn-primary" href="ajouter.php" >+ Ajouter utilisateur</a>
                </div>
                <!-- Search -->
                <div class="mt-3 mb-3">
                    <input type="text" class="form-control" placeholder="Rechercher un utilisateur...">
                </div>

                <!-- Table -->
                <div class="card">
                    <div class="card-body table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach($liste as $liste): ?>
                            <tr>
                                <td><?php echo $liste["id"];?></td>
                                <td><?php echo $liste["nom"]; ?></td>
                                <td><?php echo $liste["email"]; ?></td>
                                <td><?php echo $liste["role"]; ?></td>
                                <td><span class="badge bg-success">Actif</span></td>
                                <td>
                                    <a class="btn btn-sm btn-warning" href="modification_user.php?id=<?= $liste["id"] ?>">Modifier</a>
                                    <a class="btn btn-sm btn-danger" href="../../controllers/UtilisateursController/suprimerController.php?id=<?= $liste["id"] ?>" onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</a>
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