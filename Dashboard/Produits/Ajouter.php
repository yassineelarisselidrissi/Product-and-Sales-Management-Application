
<?php require("../../controllers/connexion/authentiquation.php"); ?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Produit</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9; /* Gris très clair pour le fond de page */
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

        /* Main Content */
        .main-content {
            padding: 2rem;
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            background-color: #ffffff;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            color: #1e293b;
        }

        /* Form Controls */
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }

        .btn-primary {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }
        
        .btn-primary:hover {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .btn-secondary {
            background-color: #64748b;
            border-color: #64748b;
        }
    </style>
</head>

<body>

    <!-- Mobile Navbar Toggle -->
    <nav class="navbar navbar-dark bg-dark d-md-none sticky-top">
        <div class="container-fluid">
            <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-4"></i>
            </button>
            <span class="navbar-brand mb-0 h1">Ajouter Produit</span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (Offcanvas on mobile, Static on Desktop) -->
            <div class="col-lg-2 col-md-4 p-0">
                <div id="sidebarMenu" class="sidebar h-100 offcanvas-lg offcanvas-start">
                    <!-- Inclure votre fichier sidebar ici -->
                    <?php require("mainDashboard2.php"); ?>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-12 col-md-9 col-lg-10 main-content">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam me-2"></i>Ajouter un Produit</h3>
                    <a href="Liste_Produits.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>

                <div class="card">
                    <div class="card-body p-4">
                        <form action="../../controllers/ProductController/ProductController.php" method="post" enctype="multipart/form-data">
                            
                            <div class="row g-3">
                                <!-- Nom et Image -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary">Nom du produit</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                                        <input type="text" class="form-control" placeholder="Ex: iPhone 15" name="nom" required>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary">Image (URL ou Fichier)</label>
                                    <!-- Option 1: Si c'est un lien URL -->
                                    <!-- <input type="text" class="form-control" placeholder="https://..." name="image"> -->
                                    
                                    <!-- Option 2: Si c'est un upload de fichier (Recommandé) -->
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                </div>

                                <!-- Prix -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary">Prix d'achat</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">DH</span>
                                        <input type="number" step="0.01" class="form-control" placeholder="0.00" name="prix_achat" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary">Prix de vente</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">DH</span>
                                        <input type="number" step="0.01" class="form-control" placeholder="0.00" name="prix_vente" required>
                                    </div>
                                </div>

                                <!-- Quantité et Catégorie -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary">Quantité en stock</label>
                                    <input type="number" class="form-control" placeholder="0" name="quantite" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary">Catégorie</label>
                                    <select class="form-select" name="categorie" required>
                                        <option value="" selected disabled>Choisir une catégorie...</option>
                                        <option value="Électronique">Électronique</option>
                                        <option value="Vêtements">Vêtements</option>
                                        <option value="Alimentaire">Alimentaire</option>
                                        <option value="Cosmétique">Cosmétique</option>
                                        <option value="Informatique">Informatique</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-5 d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-secondary px-4">Annuler</button>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-1"></i> Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>