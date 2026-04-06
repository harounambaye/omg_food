<?php 
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions 

// Vérification du token CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        gererErreurCSRF();
       
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['csrf_token']) || $_GET['csrf_token'] !== $_SESSION['csrf_token']) {
        gererErreurCSRF();
       
    }
}

// Récupération des données utilisateur
require_once "../../omg_food_bd/bd_omg_food.php";
$IdUtilisateur = $_SESSION['utilisateur']['Id'];
$User = $_SESSION['utilisateur']['Prenom'] . ' ' . $_SESSION['utilisateur']['Nom'];

// Récupération des informations du restaurant
$sql2 = "SELECT  restaurants.IdRestaurant, restaurants.NomResto, users_restaurants.RoleEmploye
          FROM users_restaurants 
          JOIN restaurants ON users_restaurants.IdRestaurant = restaurants.IdRestaurant
          WHERE users_restaurants.IdUtilisateur = ?";
$query2 = $connexion->prepare($sql2);
$query2->execute([$IdUtilisateur]);
$result2 = $query2->fetch();

if ($result2) {
    $Nom_Resto = $result2['NomResto'];
    $RoleEmploye = $result2['RoleEmploye'];
    $IdResto = $result2['IdRestaurant'];
} else {
    echo("Erreur : Impossible de récupérer les informations du restaurant.");
}

// Logique après validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $IdRecu = intval($_POST['Id'] ?? 0);
    if ($IdRecu !== $IdUtilisateur) {
        //echo("Erreur : ID utilisateur non valide.");
        header("Location: ../../connexion/connexion_user.php");
        exit();
    }

    // Redirection après traitement POST
    header("Location: index_restaurant.php?csrf_token=" . $_SESSION['csrf_token']);
    exit();
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
    <?php 
      // J'inclu l'entête
       $nomResto = $Nom_Resto;
       $nomGerant = $User;
       include('include_entete/entete.php');
       include('include_entete/back.php');
    ?>
<body>

    <div class="container">
        <!-- Commande -->
        <div class="card">
            <a href="commande/commande.php">
                <i class="fas fa-box"></i>
                <h3>Gestion des commandes</h3>
                <p>Commande</p>
            </a>
        </div>

        <!-- Stock -->
        <div class="card">
            <a href="stock/stock.php">
                <i class="fas fa-warehouse"></i>
                <h3>Gestion des stocks</h3>
                <p>Stock</p>
            </a>
        </div>

        <!-- Livreur -->
        <div class="card">
            <a href="livraison/livraison.php">
                <i class="fas fa-truck"></i>
                <h3>Gestion des livreurs</h3>
                <p>Livreur</p>
            </a>
        </div>

        <div class="card">
            <a href="avis/consulter_avis.php" class="avis-link">
                <i class="fas fa-star"></i>
                <h3>Avis</h3>
            </a>
        </div>


        <!-- Statistique et Gestion employe- accessible seulement aux ayant droit -->
        <?php if($RoleEmploye != "simple"): ?>
            <!-- Employé -->
        <div class="card">
            <a href="employe/employe.php">
                <i class="fas fa-user-friends"></i>
                <h3>Gestion des employés</h3>
                <p>Employé</p>
            </a>
        </div>
        <!-- Statistique -->
        <div class="card">
            <a href="statistique/statistique.php">
                <i class="fas fa-chart-line"></i>
                <h3>Gestion des statistiques</h3>
                <p>Statistique</p>
            </a>
        </div>
        <!-- Parametre Resto -->
        <div class="card">
            <a href="parametre/gestion_restaurant.php">
                <i class="fas fa-cog"></i> <!-- Icône de paramètres -->
                <h3>Gestion du Restaurant</h3>
                <p>Paramétrer et gérer les détails du restaurant</p>
            </a>
        </div>

        <?php endif; ?>
    </div>
</body>
</html>


<style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9; /* Couleur de fond unie */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    /*min-height: 100vh;*/
}



.card i {
    color: #ff6b6b; /* Nouvelle couleur pour les icônes dans les cartes */
    margin-bottom: 15px;
    font-size: 50px;
}


    .logout-icon {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 20px;
        color: #ffffff;
        text-decoration: none;
        background-color: rgba(0, 0, 0, 0.5);
        padding: 10px 15px;
        border-radius: 50px;
        transition: background-color 0.3s, transform 0.3s;
    }

    .logout-icon:hover {
        background-color: rgba(0, 0, 0, 0.7);
        transform: translateY(-3px);
    }

    .logout-icon i {
        margin-right: 8px;
    }

  

    .container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        padding: 20px;
        max-width: 1200px;
        width: 100%;
        background-color: rgba(0, 0, 0, 0);
        border-radius: 10px;
    }

    .card {
        background-color: rgba(255, 255, 255, 0.85);
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        text-align: center;
        padding: 30px 20px;
        transition: transform 0.3s;
    }

    .card:hover {
        transform: translateY(-10px);
        background-color: rgba(255, 255, 255, 0.95);
    }

    .card a {
        text-decoration: none;
        color: #333;
    }

    

    .card h3 {
        margin: 10px 0;
        font-size: 20px;
    }

    .card p {
        font-size: 14px;
        color: #666;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .container {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }

        .card {
            padding: 20px;
        }

        .card i {
            font-size: 40px;
        }

        .card h3 {
            font-size: 18px;
        }
    }

    @media (max-width: 480px) {

        .card i {
            font-size: 30px;
        }

        .card h3 {
            font-size: 16px;
        }

        .card p {
            font-size: 12px;
        }
    }

</style>
