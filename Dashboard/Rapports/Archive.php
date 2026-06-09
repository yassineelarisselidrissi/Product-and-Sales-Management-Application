<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archive Rapports</title>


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
            <span class="navbar-brand">Archive Rapports</span>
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

                <h3>📊 Archive des Rapports</h3>


                <!-- Filters -->
                <div class="row mt-3">
                    <div class="col-md-4 mb-2">
                        <input type="month" class="form-control">
                    </div>
                    <div class="col-md-4 mb-2">
                        <input type="text" class="form-control" placeholder="Rechercher...">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Filtrer</button>
                    </div>
                </div>

                <!-- Table -->
                <div class="card mt-4">
                    <div class="card-body table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Période</th>
                                    <th>Total Ventes</th>
                                    <th>Chiffre d'affaires</th>
                                    <th>Bénéfice</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Mai 2026</td>
                                    <td>120</td>
                                    <td>45000 DH</td>
                                    <td>15000 DH</td>
                                    <td>
                                        <button class="btn btn-sm btn-info">Voir</button>
                                        <button class="btn btn-sm btn-success">Télécharger</button>
                                    </td>
                                </tr>


                                <tr>
                                    <td>2</td>
                                    <td>Avril 2026</td>
                                    <td>98</td>
                                    <td>38000 DH</td>
                                    <td>12000 DH</td>
                                    <td>
                                        <button class="btn btn-sm btn-info">Voir</button>
                                        <button class="btn btn-sm btn-success">Télécharger</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>