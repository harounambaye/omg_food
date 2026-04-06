<?php 
require_once "../../../verifications/verifier_session.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

require_once "../../../omg_food_bd/bd_omg_food.php";

$IdUtilisateur = $_SESSION['utilisateur']['Id'];

/********* JE RECUPERE LE NOM DU USER CONNECTE *********/

$User = $_SESSION['utilisateur']['Prenom'] . ' ' . $_SESSION['utilisateur']['Nom'];

/********* JE RECUPERE LES INFOS DU RESTO AU QUEL LE USER APPARTIENT *********/
$sql2 = "SELECT NomResto, restaurants.IdRestaurant, RoleEmploye
          FROM users_restaurants 
          JOIN restaurants ON users_restaurants.IdRestaurant = restaurants.IdRestaurant
          WHERE users_restaurants.IdUtilisateur=?";
$query2 = $connexion->prepare($sql2);
$query2->execute(array($IdUtilisateur));
$result2 = $query2->fetch();
if ($result2) {
    $Nom_Resto = $result2['NomResto'];
}

$RoleEmploye = $result2['RoleEmploye']; // Je récupère le rôle de l'employé
$IdResto = $result2['IdRestaurant']; // Je récupère le rôle de l'employé

/********* RECUPERATION DES LIVREURS *********/
$sql3 = "SELECT u.IdUtilisateur, u.Prenom, u.Nom, u.Email, u.Telephone, u.Password, COUNT(l.IdLivraison) AS NbreLivraisons 
         FROM utilisateurs u
         LEFT JOIN livraisons l ON u.IdUtilisateur = l.IdLivreur
         INNER JOIN users_restaurants ur ON u.IdUtilisateur = ur.IdUtilisateur
         WHERE u.Role = 'livreur' AND ur.IdRestaurant = :idResto
         GROUP BY u.IdUtilisateur";

$query3 = $connexion->prepare($sql3);
$query3->bindParam(':idResto', $IdResto, PDO::PARAM_INT);
$query3->execute();
$livreurs = $query3->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Livreurs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
</head>
<body>
    <a href="../index_restaurant.php?csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="icone-precedent">
       <i class="fas fa-arrow-left"></i>
       Précédent
    </a>
    <a href="../../../connexion/transition_deconnexion.php" class="logout-icon">
        <i class="fas fa-sign-out-alt"></i> 
    </a>

    <div style="margin-left:-75%;" class="header-info">
        <h1><?php echo $Nom_Resto; ?></h1>
        <h4><?php echo $User; ?></h4>
    </div>

    <h1>Gestion des Livreurs</h1>
    <div class="container">
        <table class="driver-table">
            <thead>
                <tr>
                    <th>ID Livreur</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>NbreLivraisons</th>
                    <?php if($RoleEmploye != "simple"): ?>
                    <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach($livreurs as $livreur): ?>
                <tr>
                    <td><?php echo htmlspecialchars($livreur['IdUtilisateur']); ?></td>
                    <td><?php echo htmlspecialchars($livreur['Prenom']) . ' ' . htmlspecialchars($livreur['Nom']); ?></td>
                    <td><?php echo htmlspecialchars($livreur['Email']); ?></td>
                    <td><?php echo htmlspecialchars($livreur['Telephone']); ?></td>
                    <td><?php echo htmlspecialchars($livreur['NbreLivraisons']); ?></td>
                    <?php if ($RoleEmploye != "simple"): ?>
                    <td class="action-buttons">
                        <form method="POST" action="consulter_livraison.php" style="display: inline;">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($livreur['IdUtilisateur']); ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                            <button type="submit" class="update" style="border: none; background: none; cursor: pointer;">
                                <i class="fas fa-eye"></i> Consulter les Livraisons
                            </button>
                        </form>
                    </td>
                <?php endif; ?>

                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>


</body>
</html>
<style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('https://source.unsplash.com/1600x900/?restaurant,background') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

 .icone-precedent {
    display: inline-flex;
    align-items: center;
    background: #3498db;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;margin-left:-85%;
    font-size: 16px;
    text-decoration: none;
    transition: background 0.5s;
    cursor: pointer;
}

.icone-precedent i {
    margin-right: 8px;
    font-size: 18px;
}

.icone-precedent:hover {
    background: #2980b9;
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

        .header-info h1 {
            font-size: 36px;
            color: #0056b3;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            padding: 20px;
        }

        .driver-table {
            width: 100%;
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 10px;
        }

        .driver-table th, .driver-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .driver-table th {
            background-color: black;
            color: white;
        }

        .update {
    text-decoration: none; /* Enlève le soulignement */
    color: #007bff; /* Couleur du texte */
    font-weight: bold; /* Met le texte en gras */
    transition: color 0.3s, transform 0.3s; /* Ajoute une transition sur la couleur et la transformation */
}

.update:hover {
    color: #0056b3; /* Couleur du texte au survol */
    transform: scale(1.05); /* Agrandit légèrement au survol */
}

.update i {
    margin-right: 5px; /* Espace entre l'icône et le texte */
}

    </style>