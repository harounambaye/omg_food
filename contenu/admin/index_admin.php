<?php 
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['administrateur']); //Fonction que j'ai créée pour vérifier les sessions 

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
    $Prenom=$_SESSION['utilisateur']['Prenom'];
    $Nom=$_SESSION['utilisateur']['Nom'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'Accueil - Administration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <!-- Nom de l'Administrateur -->
        <div class="en-tete">
            <div class="nom-admin">Administrateur: <strong><?php echo $Prenom.' '.$Nom; ?></strong></div>

            <!-- Bouton Déconnexion -->
            <div class="deconnexion">
                <a href="../../connexion/transition_deconnexion.php">
                    <img src="https://img.icons8.com/ios-filled/50/logout-rounded.png" alt="Déconnexion">
                </a>
            </div>
        </div>

        <h1>Administration - Application de Commande et de Livraison</h1>
    </header>

    <section class="section-principale">
        <div class="conteneur-icones">

            <!-- Gestion des Utilisateurs -->
            <div class="carte">
                <a href="gestion_utilisateur.php?csrf_token=<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="icone">
                        <img src="https://img.icons8.com/ios-filled/100/user-group-man-man.png" alt="Gestion des Utilisateurs">
                    </div>
                    <h2>Gestion des Utilisateurs</h2>
                </a>
            </div>

            <!-- Gestion des Restaurants -->
            <div class="carte">
                <a href="gestion_restaurant.php">
                    <div class="icone">
                        <img src="https://img.icons8.com/ios-filled/100/restaurant.png" alt="Gestion des Restaurants">
                    </div>
                    <h2>Gestion des Restaurants</h2>
                </a>
            </div>

            <!-- Rapports -->
            <div class="carte">
                <a href="statistiques.php">
                    <div class="icone">
                        <img src="https://img.icons8.com/ios-filled/100/bar-chart.png" alt="Rapports">
                    </div>
                    <h2>Statistiques</h2>
                </a>
            </div>

            <!-- Messagerie --
            <div class="carte">
                <a href="#">
                    <div class="icone">
                        <img src="https://img.icons8.com/ios-filled/100/feedback.png" alt="Messagerie">
                    </div>
                    <h2>Messagerie</h2>
                </a>
            </div>-->

        </div>
    </section>

    <footer>
        <p>&copy; 2024 - Application de Commande et de Livraison | Administrateur | HM</p>
    </footer>

</body>
</html>

<style>
  /* Styles généraux */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f0f2f5;
    margin: 0;
    padding: 0;
    text-align: center;
}

/* Styles de l'en-tête avec le nom de l'admin et le bouton de déconnexion */
.en-tete {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #343a40;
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

.deconnexion a {
    text-decoration: none;
}

/* Style pour le titre principal */
header h1 {
    color: white;
    margin: 0;
    padding: 20px;
    font-size: 24px;
    font-weight: bold;
    background-color: #343a40;
}

footer {
    background-color: #343a40;
    color: white;
    padding: 10px;
    position: fixed;
    bottom: 0;
    width: 100%;
}

.section-principale {
    padding: 50px 20px;
}

/* Styles des icônes et des cartes */
.conteneur-icones {
    display: flex;
    justify-content: center;
    gap: 50px;
    flex-wrap: wrap;
    padding: 20px;
}

.carte {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: 200px;
    padding: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.carte:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.icone img {
    width: 100px;
    height: 100px;
}

h2 {
    font-size: 20px;
    margin-top: 15px;
    color: #333;
}

a {
    text-decoration: none;
    color: inherit;
}

a:hover h2 {
    color: #007bff;
}
</style>
