<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}
?>

<!-- Chart pour les produits -->
<?php 
require("../controllers/connexion.php");

 $stm = $pdo->prepare("
 SELECT categorie,COUNT(*) as total from produit
 GROUP BY categorie");
 $stm->execute();
 $data = $stm->fetchAll(PDO::FETCH_ASSOC);

 
//count the number of all product
 $stm1 = $pdo->prepare("
 SELECT * from produit
 ");
 $stm1->execute();
 $data1 = $stm1->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- Chart pour Ventes -->
<?php



$stm2 = $pdo->prepare("
    SELECT 
        DATE_FORMAT(date, '%b') AS mois,
        SUM(quantite) AS total
    FROM Vente
    GROUP BY DATE_FORMAT(date, '%Y-%m')
    ORDER BY DATE_FORMAT(date, '%Y-%m')
");

$stm2->execute();
$stats2 = $stm2->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$values = [];

foreach ($stats2 as $row) {
    $labels[] = $row['mois'];
    $values[] = (int)$row['total'];
}





// count number de Vente
$stm6 = $pdo->prepare("
    SELECT  COUNT(*) as total
    FROM Vente
");

$stm6->execute();

$stats6 = $stm6->fetch()['total'];

?>



<!-- Chart pour Utilisateur -->


<?php 
$stm3 = $pdo->prepare("
    SELECT role, COUNT(*) AS total
    FROM login
    GROUP BY role
");

$stm3->execute();

$stats3 = $stm3->fetchAll(PDO::FETCH_ASSOC);

$admins = 0;
$utilisateurs = 0;

foreach ($stats3 as $row) {

    if ($row['role'] == 'Admin') {
        $admins = $row['total'];
    }

    if ($row['role'] == 'Utilisateur') {
        $utilisateurs = $row['total'];
    }
}



// count number de utilisateur
$stm4 = $pdo->prepare("
    SELECT  COUNT(*) as total
    FROM login
");

$stm4->execute();

$stats4 = $stm4->fetch()['total'];


?>

<?php
$labels = [];
$values = [];

foreach ($stats as $row) {
    $labels[] = $row['mois'];
    $values[] = (float)$row['total'];
}
?>


<!-- pour le revenus -->
<?php

$stm5 = $pdo->prepare("
    SELECT 
        DATE_FORMAT(date, '%b') AS mois,
        SUM(quantite * prix_vente) AS total
    FROM Vente
    GROUP BY DATE_FORMAT(date, '%Y-%m')
    ORDER BY DATE_FORMAT(date, '%Y-%m')
");

$stm5->execute();

$stats5 = $stm5->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$values = [];

foreach ($stats5 as $row) {
    $labels[] = $row['mois'];
    $values[] = (float) $row['total'];
}

// Compter le Revenu

$stm6 = $pdo->prepare("
    SELECT SUM(quantite * prix_vente) AS total_revenu
    FROM Vente
");

$stm6->execute();

$total = $stm6->fetch(PDO::FETCH_ASSOC)['total_revenu'];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Scripts Chart -->
    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body {
            background-color: #f8f9fa;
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

        /* Main Content Adjustment */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }

        /* Responsive Adjustments */
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .mobile-toggle {
                display: block;
            }
        }
        
        @media (min-width: 992px) {
            .mobile-toggle {
                display: none;
            }
        }

        .card {
            border: none;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <!-- Mobile Toggle Button -->
    <button class="btn btn-dark mobile-toggle fixed-top m-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
        ☰ Menu
    </button>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (Included from mainDashboard.php) -->
            <!-- Note: On mobile, we wrap it in an offcanvas for better UX, but keep the class for desktop -->
            <div class="col-lg-2 col-md-4 p-0">
                <div id="sidebarMenu" class="sidebar h-100 offcanvas-lg offcanvas-start">
                    <?php require("mainDashboard.php"); ?>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-10 col-md-8 col-12 main-content pt-5 pt-md-4">
                <h2 class="mb-4">Dashboard Overview</h2>
                
                <!-- Top Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title text-muted">Total Produits</h5>
                                <h3 class="fw-bold"><?php echo  count($data1);?></h3>
                                <div id="myChart" style="width:100%; height:250px;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title text-muted">Ventes (par mois)</h5>
                                <h3 class="fw-bold"><?php echo $stats6; ?></h3>
                                <canvas id="salesChart" style="max-height: 250px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title text-muted">Utilisateurs</h5>
                                <h3 class="fw-bold"><?php echo $stats4; ?></h3>
                                <canvas id="userChart" style="max-height: 250px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title text-muted">Revenus</h5>
                                <h3 class="fw-bold text-success">  <?= number_format($total, 2, ',', ' ') ?> DH</h3>
                                <!-- Ajout d'un graphique vide pour l'exemple ou suppression si inutile -->
                                <canvas id="revenuChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Table -->
                <!-- <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">Activité Récente</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Action</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2026-05-20</td>
                                        <td>Nouveau produit ajouté</td>
                                        <td><span class="badge bg-success">Succès</span></td>
                                    </tr>
                                    <tr>
                                        <td>2026-05-19</td>
                                        <td>Vente effectuée</td>
                                        <td><span class="badge bg-primary">OK</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>


<?php
$chartData = [['categorie','Nomber']];

foreach($data as $row){
    $chartData[]=[$row['categorie'],(int)
    $row['total']];
}


?>
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Initialisation des charts pour Produits
        google.charts.load('current', { 'packages': ['corechart'] });
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
        const data = google.visualization.arrayToDataTable(
            <?= json_encode($chartData) ?>
        )

            const options = {
                title: 'Tout les categorie des produits',
                pieHole: 0.4,
                height: 250
            };

            const chart = new google.visualization.PieChart(document.getElementById('myChart'));
            chart.draw(data, options);
        }

        // pour Chart des ventes
        
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Quantité vendue',
                data: <?= json_encode($values) ?>,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

        // Chart Utilisateurs
        const ctx = document.getElementById('userChart');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Admins', 'Utilisateurs'],
                datasets: [{
                    data: [<?= $admins ?>, <?= $utilisateurs ?>],
                    backgroundColor: [
                        '#3b82f6',
                        '#94a3b8'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

    //    Chart Revenus

    new Chart(document.getElementById('revenuChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Revenus (DH)',
                data: <?= json_encode($values) ?>,
                fill: false,
                tension: 0.4,
                borderColor: '#22c55e'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
    </script>

</body>
</html>