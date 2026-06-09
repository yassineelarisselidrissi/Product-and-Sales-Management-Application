<?php require("../controllers/connexion/authentiquation.php"); ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres</title>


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
            <span class="navbar-brand">Paramètres</span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
             <div class="col-lg-2 col-md-4 p-0">
                <div id="sidebarMenu" class="sidebar h-100 offcanvas-lg offcanvas-start">
                    <!-- Inclure votre fichier sidebar ici -->
                    <?php require("mainDashboard.php"); ?>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-12 col-md-9 col-lg-10 p-4">

                <h3>⚙️ Paramètres</h3>

                <div class="card mt-4">
                    <div class="card-body">

                        <form>

                            <div class="mb-3">
                                <label class="form-label">Nom de l'entreprise</label>
                                <input type="text" class="form-control" value="Mon Entreprise">
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="contact@entreprise.com">
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Téléphone</label>
                                <input type="text" class="form-control" value="0600000000">
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Devise</label>
                                <select class="form-select">
                                    <option selected>DH (Maroc)</option>
                                    <option>EUR (€)</option>
                                    <option>USD ($)</option>
                                </select>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Mode thème</label>
                                <select class="form-select">
                                    <option selected>Clair</option>
                                    <option>Sombre</option>
                                </select>
                            </div>


                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                                <button type="reset" class="btn btn-secondary">Annuler</button>
                            </div>

                        </form>


                    </div>
                </div>

            </div>
        </div>
    </div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>