<?php
require_once "../../../verifications/verifier_session.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions


$IdUtilisateur = $_SESSION['utilisateur']['Id'];
$Prenom = $_SESSION['utilisateur']['Prenom'];
$Nom = $_SESSION['utilisateur']['Nom'];

// Connexion à la base de données
require_once "../../../omg_food_bd/bd_omg_food.php";

/********* Récupération des infos du restaurant *********/
$sql = ("SELECT restaurants.IdRestaurant, NomResto 
FROM users_restaurants 
JOIN restaurants ON users_restaurants.IdRestaurant=restaurants.IdRestaurant
WHERE users_restaurants.IdUtilisateur=?");
$query = $connexion->prepare($sql);
$query->execute(array($IdUtilisateur));
$result = $query->fetch();
if($result) {
    $Nom_Resto = $result['NomResto'];
    $IdResto = $result['IdRestaurant'];
}

// Récupérer les statistiques
$sqlCommandes = "SELECT COUNT(*) as totalCommandes FROM commandes WHERE IdRestaurant = :idRestaurant";
$queryCommandes = $connexion->prepare($sqlCommandes);
$queryCommandes->bindParam(':idRestaurant', $IdResto);
$queryCommandes->execute();
$totalCommandes = $queryCommandes->fetchColumn();

$sqlLivraisons = "SELECT COUNT(*) as totalLivraisons FROM livraisons WHERE IdRestaurant = :idRestaurant";
$queryLivraisons = $connexion->prepare($sqlLivraisons);
$queryLivraisons->bindParam(':idRestaurant', $IdResto);
$queryLivraisons->execute();
$totalLivraisons = $queryLivraisons->fetchColumn();

$sqlPaiements = "SELECT SUM(p.Montant) as totalPaiements 
                 FROM paiements p
                 JOIN commandes c ON p.IdCommande = c.IdCommande
                 WHERE c.IdRestaurant = :idRestaurant";
$queryPaiements = $connexion->prepare($sqlPaiements);
$queryPaiements->bindParam(':idRestaurant', $IdResto);
$queryPaiements->execute();
$totalPaiements = $queryPaiements->fetchColumn();

$sqlPlats = "SELECT plats.NomPlat, COUNT(*) as totalVentes 
             FROM commandes 
             JOIN plats ON commandes.IdPlat = plats.IdPlat
             WHERE commandes.IdRestaurant = :idRestaurant
             GROUP BY plats.NomPlat";
$queryPlats = $connexion->prepare($sqlPlats);
$queryPlats->bindParam(':idRestaurant', $IdResto);
$queryPlats->execute();
$plats = $queryPlats->fetchAll(PDO::FETCH_ASSOC);

// Transformation des données pour les graphiques
$nomPlats = array_column($plats, 'NomPlat');
$totalVentes = array_column($plats, 'totalVentes');

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques du Restaurant</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #3c8dbc;
            color: white;
            padding: 10px 20px;
        }
        .header .resto-info {
            font-size: 18px;
        }
        .header .logout {
            font-size: 24px;
            cursor: pointer;
        }
        .header .generate-report {
            font-size: 24px;
            cursor: pointer;
            margin-right: 20px;
        }
        .generate-report:hover
        {
            cursor:pointer;
        }
        .content {
            margin: 20px;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        .content h1 {
            color: #333;
        }
        .content h2 {
            color: #555;
            margin-bottom: 20px;
        }
        .content canvas {
            margin-top: 30px;
        }
        /* Transitions */
        .content {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .content.loaded {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

<div class="header">
    <div class="resto-info">
        <strong><?php echo $Nom_Resto; ?></strong> - <?php echo $Prenom . ' ' . $Nom; ?>
    </div>
    <div class="generate-report" onclick="generateReport();">
        <i class="fas fa-file-download"></i>
    </div>
    <div class="logout" onclick="location.href='../../../connexion/deconnexion.php';">
        <i class="fas fa-sign-out-alt"></i>
    </div>
</div>

<div class="content">
    <h1>Statistiques du Restaurant</h1>
    <h2>Commandes Effectuées : <?php echo $totalCommandes; ?></h2>
    <h2>Livraisons : <?php echo $totalLivraisons; ?></h2>
    <h2>Paiements Total : <?php echo $totalPaiements; ?> FCFA</h2>

    <canvas id="platChart" width="400" height="200"></canvas>
</div>

<script>
    // Transition after page load
    window.addEventListener('load', () => {
        document.querySelector('.content').classList.add('loaded');
    });

    const ctx = document.getElementById('platChart').getContext('2d');
    const platChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($nomPlats); ?>,
            datasets: [{
                label: 'Ventes par Plat',
                data: <?php echo json_encode($totalVentes); ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Fonction pour générer le rapport
    function generateReport() {
        window.location.href = 'generer_rapport.php'; // Lien vers le script PHP qui génère le PDF
    }
</script>

</body>
</html>
