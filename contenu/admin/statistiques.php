<?php 
session_start();

/************** l'utilisateur ne peut pas accéder à sa page sans se connecter au préalable ***************/
if(!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../../connexion/connexion_user.php';
          </script>"); 
}

$IdUtilisateur = $_SESSION['utilisateur']['Id'];
$Prenom = $_SESSION['utilisateur']['Prenom'];
$Nom = $_SESSION['utilisateur']['Nom'];

require_once "../../omg_food_bd/bd_omg_food.php";

// Récupérer le nombre total de commandes
$sqlTotalCommandes = ("SELECT COUNT(*) AS total_commandes FROM commandes"); 
$queryTotalCommandes = $connexion->prepare($sqlTotalCommandes); 
$queryTotalCommandes->execute(); 
$totalCommandes = $queryTotalCommandes->fetch();
$totalCommandes['total_commandes'] = $totalCommandes['total_commandes'] ?? 0; // le cas où il n'y a pas de résultats

// Récupérer le nombre total de restaurants
$sqlTotalResto = ("SELECT COUNT(*) AS total_restos FROM restaurants"); 
$queryTotalResto = $connexion->prepare($sqlTotalResto); 
$queryTotalResto->execute(); 
$totalResto = $queryTotalResto->fetch();
$totalResto['total_restos'] = $totalResto['total_restos'] ?? 0; //  le cas où il n'y a pas de résultats

// Récupérer le nombre total d'utilisateurs (clients et restaurateurs)
$sqlTotalUsers = ("SELECT COUNT(*) AS total_users FROM utilisateurs"); 
$queryTotalUsers = $connexion->prepare($sqlTotalUsers); 
$queryTotalUsers->execute(); 
$totalUsers = $queryTotalUsers->fetch();
$totalUsers['total_users'] = $totalUsers['total_users'] ?? 0; //  le cas où il n'y a pas de résultats

// Récupérer le nombre moyen de commandes par restaurant
$sqlAvgCommandesResto = ("SELECT AVG(commande_count) AS avg_commandes FROM (SELECT COUNT(*) AS commande_count FROM commandes GROUP BY IdRestaurant) AS commandes_par_resto"); 
$queryAvgCommandesResto = $connexion->prepare($sqlAvgCommandesResto); 
$queryAvgCommandesResto->execute(); 
$avgCommandesResto = $queryAvgCommandesResto->fetch();
$avgCommandesResto['avg_commandes'] = $avgCommandesResto['avg_commandes'] ?? 0; // le cas où il n'y a pas de résultats

// Récupérer le nombre de restaurants actifs (ayant reçu des commandes récemment)
$sqlRestoActifs = ("SELECT COUNT(DISTINCT IdRestaurant) AS restos_actifs FROM commandes WHERE Cree_le > (CURRENT_DATE() - INTERVAL 30 DAY)"); 
$queryRestoActifs = $connexion->prepare($sqlRestoActifs); 
$queryRestoActifs->execute(); 
$restosActifs = $queryRestoActifs->fetch();
$restosActifs['restos_actifs'] = $restosActifs['restos_actifs'] ?? 0; //  le cas où il n'y a pas de résultats

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports - Administration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Chart.js -->
    
</head>
<body>
    <header>
        <div class="en-tete">
            <div class="nom-admin">Administrateur: <strong><?php echo $Prenom.' '.$Nom; ?></strong></div>
            <div class="deconnexion">
                <a href="../../connexion/transition_deconnexion.php">
                    <img src="https://img.icons8.com/ios-filled/50/logout-rounded.png" alt="Déconnexion">
                </a>
            </div>
        </div>
        <h1>Statistiques - Gestion des Utilisateurs et Restaurants</h1>
    </header>

    <section class="section-rapports">
        <table class="rapport-table">
            <thead>
                <tr>
                    <th><i class="fas fa-shopping-cart"></i> Commandes</th>
                    <th><i class="fas fa-utensils"></i> Restaurants</th>
                    <th><i class="fas fa-users"></i> Utilisateurs</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Nombre total de commandes: <strong><?php echo $totalCommandes['total_commandes']; ?></strong></td>
                    <td>Nombre total de restaurants: <strong><?php echo $totalResto['total_restos']; ?></strong></td>
                    <td>Nombre total d'utilisateurs: <strong><?php echo $totalUsers['total_users']; ?></strong></td>
                </tr>
                <tr>
                    <td>Nombre moyen de commandes par restaurant: <strong><?php echo round($avgCommandesResto['avg_commandes'], 2); ?></strong></td>
                    <td>Nombre de restaurants actifs: <strong><?php echo $restosActifs['restos_actifs']; ?></strong></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <!-- Graphique -->
        <div class="chart-container">
            <canvas id="myChart"></canvas>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 - Application de Commande et de Livraison | Administrateur | HM</p>
    </footer>

    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Commandes', 'Restaurants', 'Utilisateurs'],
                datasets: [{
                    label: 'Total',
                    data: [
                        <?php echo $totalCommandes['total_commandes']; ?>, 
                        <?php echo $totalResto['total_restos']; ?>, 
                        <?php echo $totalUsers['total_users']; ?>
                    ],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)', 
                        'rgba(54, 162, 235, 0.8)', 
                        'rgba(75, 192, 192, 0.8)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(75, 192, 192, 1)'
                    ],
                    borderWidth: 2,
                    hoverBackgroundColor: [
                        'rgba(255, 99, 132, 0.5)',
                        'rgba(54, 162, 235, 0.5)',
                        'rgba(75, 192, 192, 0.5)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Nombre'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Catégories'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.dataset.label + ': ' + tooltipItem.raw;
                            }
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeInOutBounce'
                }
            }
        });
    </script>
</body>
</html>

<style>
        /* Styles pour la page des rapports */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e3f2fd;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .en-tete {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #1e88e5;
            color: white;
            padding: 20px;
        }

        .nom-admin {
            font-size: 18px;
            font-weight: bold;
        }

        .deconnexion img {
            width: 50px;
            height: 50px;
            cursor: pointer;
        }

        header h1 {
            color: white;
            margin: 0;
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
            background-color: #1e88e5;
        }

        footer {
            background-color: #1e88e5;
            color: white;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .section-rapports {
            padding: 50px 20px;
        }

        .rapport-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
        }

        .rapport-table th, .rapport-table td {
            padding: 15px;
            border: 1px solid #ddd;
            text-align: left;
            transition: background-color 0.3s;
        }

        .rapport-table th {
            background-color: wheat;
            color: ;
            font-weight:bold;
        }

        .rapport-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .rapport-table tr:hover {
            background-color: #e1f5fe;
        }

        .chart-container {
            width: 80%;
            height: 400px;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            background-color: #ffffff;
            padding: 20px;
        }
    </style>