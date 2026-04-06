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

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avis des plats</title>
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
        
        .content {
    max-width: 800px;
    margin: auto;
    padding: 20px;
}

.avis-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.avis-card {
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    width: 300px;
    position: relative;
    transition: transform 0.3s;
}

.avis-card:hover {
    transform: translateY(-5px);
}

.plat-photo {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 10px;
}

.avis-card p {
    margin: 5px 0;
    font-size: 14px;
    color: #333;
}

.delete-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #dc3545;
    color: white;
    padding: 8px;
    border-radius: 50%;
    cursor: pointer;
    transition: background 0.3s;
    text-decoration: none;
}

.delete-btn:hover {
    background: #a71d2a;
}

.delete-btn i {
    font-size: 16px;
}




        
    </style>
</head>
<body>

<div class="header">
    <div class="resto-info">
        <strong><?php echo $Nom_Resto; ?></strong> - <?php echo $Prenom . ' ' . $Nom; ?>
    </div>
    
    <div class="logout" onclick="location.href='../../../connexion/deconnexion.php';">
        <i class="fas fa-sign-out-alt"></i>
    </div>
</div>

<div class="content">
    <h1>AVIS POUR NOS PLATS</h1>

    <?php
   

    // Requête pour récupérer les avis du restaurant concerné avec les informations du client et du plat
    $sql = "SELECT avis.IdAvis, avis.Note, avis.Commentaire, utilisateurs.Nom, utilisateurs.Prenom, utilisateurs.Telephone, 
                   plats.Photo, plats.NomPlat, plats.Prix
            FROM avis 
            JOIN utilisateurs ON avis.IdUtilisateur = utilisateurs.IdUtilisateur 
            JOIN plats ON avis.IdPlat = plats.IdPlat 
            WHERE plats.IdRestaurant = :IdRestaurant";
    
    $query = $connexion->prepare($sql);
    $query->bindParam(':IdRestaurant', $IdResto);
    $query->execute();
    $avisList = $query->fetchAll();

    // Vérifier si des avis existent
    if (count($avisList) > 0) {
        echo '<div class="avis-container">';
        foreach ($avisList as $avis) {
            echo '<div class="avis-card">';
            echo '<img src="../stock/'. htmlspecialchars($avis['Photo']) . '" alt="Photo du plat" class="plat-photo">';
            echo '<p><strong>Plat :</strong> ' . htmlspecialchars($avis['NomPlat']) . ' - ' . number_format($avis['Prix'], 2) . ' FCFA</p>';
            echo '<p><strong>Client :</strong> ' . htmlspecialchars($avis['Prenom']) . ' ' . htmlspecialchars($avis['Nom']) . '</p>';
            echo '<p><strong>Téléphone :</strong> ' . htmlspecialchars($avis['Telephone']) . '</p>';
            echo '<p><strong>Note :</strong> ' . htmlspecialchars($avis['Note']) . '/5</p>';
            echo '<p><strong>Commentaire :</strong> ' . htmlspecialchars($avis['Commentaire']) . '</p>';
            echo '<a href="supprimer_avis.php?id=' . $avis['IdAvis'] . '" class="delete-btn" title="Supprimer l\'avis"><i class="fas fa-trash-alt"></i></a>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<p>Aucun avis pour le moment.</p>';
    }
    ?>
</div>




</body>
</html>
