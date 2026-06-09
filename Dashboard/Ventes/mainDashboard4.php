<!-- Sidebar Content -->
<div class="d-flex flex-column p-3" style="background-color: #0f172a; min-height: 100vh;">
    <h4 class="mb-4 text-center fw-bold text-white">Dashboard</h4>

    <a href="../Dashboard.php" class="nav-link text-white">
        Dashboard
    </a>

    <!-- Produits Dropdown -->
    <a class="nav-link text-white collapsed" data-bs-toggle="collapse" href="#produits" role="button" aria-expanded="false" aria-controls="produits">
        Produits <span class="float-end">▼</span>
    </a>
    <div class="collapse" id="produits">
        <div class="submenu" style="background-color: #1e293b;">
            <a href="../Produits/Ajouter.php" class="nav-link text-white">Ajouter</a>
            <a href="../Produits/Liste_Produits.php" class="nav-link text-white">Liste Produits</a>
        </div>
    </div>

    <!-- Ventes Dropdown -->
    <a class="nav-link text-white collapsed" data-bs-toggle="collapse" href="#ventes" role="button" aria-expanded="false" aria-controls="ventes">
        Ventes <span class="float-end">▼</span>
    </a>
    <div class="collapse" id="ventes">
        <div class="submenu" style="background-color: #1e293b;">
            <a href="../Ventes/Nouvelle_Vente.php" class="nav-link text-white">Nouvelle Vente</a>
            <a href="../Ventes/Historique.php" class="nav-link text-white">Historique</a>
        </div>
    </div>

    <!-- Rapports Dropdown -->
    <a class="nav-link text-white collapsed" data-bs-toggle="collapse" href="#rapports" role="button" aria-expanded="false" aria-controls="rapports">
        Rapports <span class="float-end">▼</span>
    </a>
    <div class="collapse" id="rapports">
        <div class="submenu" style="background-color: #1e293b;">
            <a href="../Rapports/Journalier.php" class="nav-link text-white">Journalier</a>

        </div>
    </div>
<?php if($_SESSION['role'] == 'Admin'){ ?>
    <!-- Utilisateurs -->
    <a href="../Utilisateurs/Utilisateurs.php" class="nav-link text-white">
        Utilisateurs
    </a>
    <?php } ?>

<?php if($_SESSION['role'] == 'Admin'){ ?>
    <!-- Paramètres -->
    <a href="../Parametres.php" class="nav-link text-white">
        Paramètres
    </a>
<?php } ?>

    <!-- Déconnexion -->
    <a href="../Deconnexion.php" class="nav-link text-danger mt-auto">
        Déconnexion
    </a>
</div>