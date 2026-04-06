<?php 
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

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

//********************AFFICHER LES LIVRAISONS********** */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        // Message d'erreur clair
        gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf
    }
    // Récupérer l'ID après validation
    $idLivreur = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);

    if($idLivreur==$IdUtilisateur)
    {
        $url_retour="../../livreur/index_livreur.php";
    }
    else
    {
        $url_retour="livraison.php";
    }
    // Préparer la requête SQL pour récupérer les livraisons du livreur
    $sql = "
        SELECT 
            l.IdCommande, 
            l.Statut, 
            l.Localisation, 
            l.Cree_le,  
            u.Nom, 
            u.Prenom, 
            u.Telephone, 
            c.IdPlat, 
            c.Quantite, 
            c.Cout_total, 
            p.Photo 
        FROM 
            livraisons l
        JOIN 
            commandes c ON l.IdCommande = c.IdCommande 
        JOIN 
            plats p ON c.IdPlat = p.IdPlat 
        JOIN 
            utilisateurs u ON c.IdUtilisateur = u.IdUtilisateur 
        WHERE 
            l.IdLivreur = :idLivreur 
            AND l.Statut IN ('livrée', 'livraison annulée')
    ";

    // Préparer la requête
    $query = $connexion->prepare($sql);
    $query->bindParam(':idLivreur', $idLivreur);
    
    // Exécuter la requête
    $query->execute();

    // Récupérer les résultats
    $livraisons = $query->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer le nom du livreur
    $sqlLivreur = "SELECT Prenom, Nom FROM utilisateurs WHERE IdUtilisateur = :idLivreur";
    $queryLivreur = $connexion->prepare($sqlLivreur);
    $queryLivreur->bindParam(':idLivreur', $idLivreur);
    $queryLivreur->execute();
    $livreurInfo = $queryLivreur->fetch();
    $nomLivreur = htmlspecialchars($livreurInfo['Prenom'] . ' ' . $livreurInfo['Nom']);
} else {
    // Rediriger ou afficher un message d'erreur si l'ID est manquant
    die("ID de livreur manquant.");
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livraisons effectuées</title>

</head>
<body>
    <div class="header">
        <h1><?php echo htmlspecialchars($Nom_Resto) . ' - ' . htmlspecialchars($User); ?></h1>
    </div>

    <h2>Livraisons effectuées par le livreur : <?php echo $nomLivreur; ?></h2>

    <?php if (!empty($livraisons)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID Commande</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Plat</th>
                    <th>Quantité</th>
                    <th>Coût total</th>
                    <th>Adresse</th>
                    <th>Statut</th>
                    <th>Date de création</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livraisons as $livraison): 
                    if($livraison['Statut']!='livrée')
                    {$color='red'; $ligne='line-through';}
                    else{$color='green'; $ligne='';}
                ?>
                    <tr style="text-decoration:<?php echo $ligne; ?>">
                        <td><?php echo htmlspecialchars($livraison['IdCommande']); ?></td>
                        <td><?php echo htmlspecialchars($livraison['Prenom'] . ' ' . $livraison['Nom']); ?></td>
                        <td><?php echo htmlspecialchars($livraison['Telephone']); ?></td>
                        <td>
                            <img src="../stock/<?php echo htmlspecialchars($livraison['Photo']); ?>" alt="Plat" class="img_plat">
                        </td>
                        <td><?php echo htmlspecialchars($livraison['Quantite']); ?></td>
                        <td><?php echo htmlspecialchars($livraison['Cout_total']); ?> FCFA</td>
                        <td><?php echo htmlspecialchars($livraison['Localisation']); ?></td>
                        <td style="font-weight:bold; color:<?php echo $color; ?>;"><?php echo htmlspecialchars($livraison['Statut']); ?></td>
                        <td><?php echo htmlspecialchars($livraison['Cree_le']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune livraison trouvée pour ce livreur.</p>
    <?php endif; ?>

    <a href="<?php echo $url_retour; ?>">Retour à la page principale</a>
</body>
</html>

<style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f4f4f4;
        }
        h1 {
            color: #333;
            transition: color 0.3s;
        }
        h1:hover {
            color: #007BFF;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .img_plat
        {
            width: 50px;
            height: 50px;
            object-fit: cover;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background: #ff6b6b;
            color: #fff;
        }
        table tr:hover {
            background: #f1f1f1;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #007BFF;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        a:hover {
            background: #0056b3;
        }
    </style>