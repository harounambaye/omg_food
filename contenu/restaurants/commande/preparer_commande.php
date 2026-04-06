<?php 
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification du token CSRF
    $csrfToken = $_POST['csrf_token'] ?? '';
    if ($csrfToken !== $_SESSION['csrf_token']) {
        // Message d'erreur clair
           gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf
    }

    // Récupération et validation de l'ID de la commande
    $IdCmd = intval($_POST['id_commande'] ?? 0);
    if ($IdCmd <= 0) {
        echo('ID de commande invalide !');
    }

require_once "../../../omg_food_bd/bd_omg_food.php";

$IdUtilisateur = $_SESSION['utilisateur']['Id'];
?>

<!---------- Je récupère la commande sélectionnée ------------>
<?php

    $sql = "SELECT c.IdCommande, c.IdRestaurant, p.NomPlat, c.Quantite, u.Prenom, u.Nom, u.Telephone, 
                   c.Cree_le, p.Prix, p.Photo, c.Cout_total, l.Localisation, c.Statut, 
            IF(l.IdLivraison IS NOT NULL, 'OUI', '') AS Livraison 
            FROM commandes c
            JOIN plats p ON c.IdPlat = p.IdPlat
            JOIN utilisateurs u ON c.IdUtilisateur = u.IdUtilisateur
            LEFT JOIN livraisons l ON c.IdCommande = l.IdCommande
            WHERE c.IdCommande = ?";

    $query = $connexion->prepare($sql);
    $query->execute(array($IdCmd));
    $commande = $query->fetch(PDO::FETCH_ASSOC);

    $IdRestaurant = $commande['IdRestaurant'];

    if (!$commande) {
        echo "<tr><td colspan='8'>Aucune commande trouvée pour cet ID</td></tr>";
        exit();
    }

    $sql = "SELECT u.IdUtilisateur, u.Prenom, u.Nom, u.Telephone, 
           CASE 
               WHEN COUNT(CASE WHEN l.Statut = 'en livraison' THEN 1 END) > 0 
                    THEN CONCAT(COUNT(CASE WHEN l.Statut = 'en livraison' THEN 1 END), ' commande(s) en cours de livraison')
               WHEN COUNT(CASE WHEN l.Statut = 'livrée' THEN 1 END) > 0 
                    THEN CONCAT(COUNT(CASE WHEN l.Statut = 'livrée' THEN 1 END), ' commande(s) déjà livrée(s)')
               WHEN COUNT(CASE WHEN l.Statut = 'annulée' THEN 1 END) > 0 
                    THEN 'Livraison annulée'
               ELSE '0 commande(s) assignée(s)'
           END AS InfoCommande
           FROM utilisateurs u
           JOIN users_restaurants ur ON u.IdUtilisateur = ur.IdUtilisateur
           LEFT JOIN livraisons l ON u.IdUtilisateur = l.IdLivreur AND l.IdRestaurant = ?
           AND DATE(l.Cree_le) = CURDATE()
           WHERE ur.IdRestaurant = ? AND u.Role = 'livreur'
           GROUP BY u.IdUtilisateur, u.Prenom, u.Nom, u.Telephone";

$query = $connexion->prepare($sql);
$query->execute(array($IdRestaurant, $IdRestaurant));
$livreurs = $query->fetchAll(PDO::FETCH_ASSOC);

}

else
{
    header("Location: commande.php");
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la commande</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <script>
        
    </script>
</head>
<body>
    <a href="commande.php" class="icone-precedent">
       <i class="fas fa-arrow-left"></i>
       Précédent
    </a>
    <div class="container">
        <div class="commande-details">
            <h2>Détails de la commande #<?php echo htmlspecialchars($commande['IdCommande']).htmlspecialchars($commande['Prenom'][0]).htmlspecialchars($commande['Nom'][0]); ?></h2>

            <!-- Informations du client -->
            <div class="client-info">
                <h3>Client:</h3>
                <p>Prénom Nom: <?php echo htmlspecialchars($commande['Prenom']) . " " . htmlspecialchars($commande['Nom']); ?></p>
                <p>Téléphone: <?php echo htmlspecialchars($commande['Telephone']); ?></p>
                <p style="background-color:#2ecc71; color:white; font-weight:bold;">Adresse: <?php echo !empty($commande['Localisation']) ? htmlspecialchars($commande['Localisation']) : ''; ?></p>
                <p>Créé le: <?php echo htmlspecialchars($commande['Cree_le']); ?></p>
            </div>

            <!-- Image et informations de la commande -->
            <div class="commande-image">
                <img src="../stock/<?php echo htmlspecialchars($commande['Photo']); ?>" alt="Image de la commande">
            </div>
            <div class="commande-info">
                <h3>Nom du plat: <?php echo htmlspecialchars($commande['NomPlat']); ?></h3>
                <p>Quantité: <?php echo htmlspecialchars($commande['Quantite']); ?></p>
                <p>Prix total: <?php echo htmlspecialchars($commande['Cout_total']); ?> FCFA</p>
            </div><br>
            <div class="command-actions" style="display: flex; align-items: center; gap: 10px;">
    <!-- Formulaire d'annulation -->
    <div class="annuler_cmd">
        <form action="annuler_cmd.php" method="POST" style="display:inline;">
            <input type="hidden" name="id_commande" value="<?php echo htmlspecialchars($commande['IdCommande']); ?>">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <button type="submit" class="btn" style="background:red;">Annuler la commande</button>
        </form>
    </div>

    <!-- Formulaire pour "Prête à être récupérée" -->
    <?php if ($commande['Livraison'] != "OUI") { ?>
        <div class="preparer_cmd">
            <form action="commande_prete.php" method="POST" style="display:inline;">
                <input type="hidden" name="id_commande" value="<?php echo htmlspecialchars($commande['IdCommande']); ?>">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <button type="submit" class="btn" style="background:green;">Prête à être récupérée</button>
            </form>
        </div>
    <?php } ?>
</div>


        </div>

        <div class="livreur-dispo">
        <?php if($commande['Livraison']=="OUI") { ?>
            <h3>Staut du jour des livreurs</h3></br>

            <!-- Formulaire pour sélectionner un livreur -->
            <form action="traiter_livraison.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <label for="select-livreur">Sélectionnez un livreur :</label>
                <select id="select-livreur" name="livreur" required onchange="checkDisponibilite()">
                    <option value="">-- Sélectionnez un livreur --</option>
                    <?php if (count($livreurs) > 0) {
                        foreach ($livreurs as $livreur) { ?>
                            <option value="<?php echo $livreur['IdUtilisateur']; ?>">
                                <?php echo '#'.$livreur['IdUtilisateur'].' '.$livreur['Prenom'].' '.$livreur['Nom']; ?>
                            </option>
                    <?php } } else {
                        echo "<li>Aucun livreur trouvé pour ce restaurant.</li>";
                    } ?>
                </select>

                <!-- Champ caché pour envoyer l'ID de la commande -->
                <input type="hidden" name="id" value="<?php echo $commande['IdCommande']; ?>">

                <!-- Bouton pour soumettre le formulaire -->
                <button type="submit" id="submit-btn" class="btn">Valider</button>
            </form>

            <!-- Liste des livreurs avec scroller -->
            <div class="livreurs-list">
                <ul>
                    <?php if (count($livreurs) > 0) {
                        foreach ($livreurs as $livreur) {
                            ?>
                            <li><?php echo $livreur['Prenom'].' '.$livreur['Nom']; ?>: 
                                <span style="color:green;"><?php echo ($livreur['InfoCommande']); ?></span>
                            </li>
                    <?php } } else {
                        echo "<li>Aucun livreur trouvé pour ce restaurant.</li>";
                    } ?>
                </ul>
            </div>
        <?php } else {
            echo("<h1>A Récupérer sur place</h1>");
        } ?>
        </div>
    </div>
</body>
</html>



<style>
/* Global style */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Arial', sans-serif;
}

body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: #f4f4f4;
}

.icone-precedent {
    display: inline-flex;
    align-items: center;
    background: #3498db;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 16px;
    text-decoration: none;
    transition: background 0.5s;
    cursor: pointer;
    margin-top:-43%;
}

.icone-precedent i {
    margin-right: 8px;
    font-size: 18px;
}

.icone-precedent:hover {
    background: #2980b9;
}

.container {
    display: flex;
    width: 90%;
    max-width: 1200px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    background: white;
    transition: transform 0.3s ease;
}

.container:hover {
   /* transform: scale(1.02);*/
}

.commande-details {
    width: 60%;
    padding: 20px;
    border-right: 1px solid #ddd;
}

.client-info {
    margin-bottom: 20px;
    font-style: italic;
}

.commande-image img {
    width: 40%;
    border-radius: 10px;
    margin-bottom: 20px;
    transition: opacity 0.3s ease;
}

.commande-image img:hover {
    opacity: 0.8;
}

.commande-info h3, .client-info h3 {
    margin-bottom: 10px;
}

.commande-info p, .client-info p {
    margin-bottom: 8px;
    color: #555;
}

.livreur-dispo {
    width: 40%;
    padding: 20px;
}

/* Style du bouton */

.btn {
    background-color: #007bff;
    color: white;
    padding: 10px 15px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #0056b3;
}

/* Style de la liste déroulante et du scroller */
select {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    margin-bottom: 20px;
    border-radius: 5px;
    border: 1px solid #ccc;
    transition: border-color 0.3s ease;
}

select:focus {
    border-color: #007bff;
    outline: none;
}

.livreurs-list {
    max-height: 200px;
    overflow-y: auto;
    margin-top: 20px;
    padding-right: 10px;
}

.livreurs-list ul {
    list-style: none;
    padding: 0;
}

.livreurs-list li {
    margin-bottom: 10px;
    font-weight: bold;
    color: #333;
}

.dispo {
    color: green;
}

.non-dispo {
    color: red;
}
</style>
