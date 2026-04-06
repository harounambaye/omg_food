<?php 
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

require_once "../../../omg_food_bd/bd_omg_food.php";

$IdUtilisateur = $_SESSION['utilisateur']['Id'];
?>

<?php
//---------- Je récupère l'ID du restaurant et les commandes associées ------------

    // Préparation de la requête SQL
    $sql = "SELECT IdRestaurant FROM users_restaurants WHERE IdUtilisateur = ?";
    $query = $connexion->prepare($sql);
    $query->execute(array($IdUtilisateur));
    $result = $query->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $IdRestaurant = $result['IdRestaurant'];
        // Utilisez $IdRestaurant ici
    } else {
        echo "Aucun restaurant trouvé pour cet utilisateur.";
    }

    // Récupération de la date sélectionnée (s'il y en a une)
    // Valider le token CSRF lors de la soumission du formulaire
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['csrf_token']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
        // Le token est valide, continuer le traitement du formulaire
        $dateSelectionnee = isset($_POST['date']) ? htmlspecialchars($_POST['date']) : '';  // Récupérer la date de commande
        // Votre logique pour afficher les commandes en fonction de l'id et de la date
    } else {
        // Le token n'est pas valide, cela peut signifier une attaque CSRF
        // Message d'erreur clair
        gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf

    }
}

    //$dateSelectionnee = isset($_GET['date']) ? htmlspecialchars($_GET['date']) : '';

    // Récupérer les commandes en fonction de la date
    $sql = "SELECT c.IdCommande, p.NomPlat, c.Quantite, c.Cout_total, u.Telephone, u.Prenom, u.Nom, c.Cree_le, p.Prix, c.Statut, c.IdAgentValidation 
            FROM commandes c
            JOIN plats p ON c.IdPlat = p.IdPlat
            JOIN utilisateurs u ON c.IdUtilisateur = u.IdUtilisateur
            WHERE c.IdRestaurant = ?";

    // Si une date est sélectionnée, ajouter à la requête
    if (!empty($dateSelectionnee)) {
        $sql .= " AND DATE(c.Cree_le) = ?";
    }

    $query = $connexion->prepare($sql);

    // Exécuter la requête avec la date si sélectionnée
    if (!empty($dateSelectionnee)) {
        $query->execute([$IdRestaurant, $dateSelectionnee]);
    } else {
        $query->execute([$IdRestaurant]);
    }

    $commandes = $query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes du Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css"> <!-- Assurez-vous que le chemin du fichier CSS est correct -->
</head>
<body>
    <a href="commande.php" class="icone-precedent" style="display: inline-block; margin: 10px;">
        <i class="fas fa-arrow-left"></i>
        Précédent
    </a>
    <div class="conteneur">
        <div class="barre-recherche">
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"> <!-- Token CSRF -->
            <input type="date" name="date" id="date-commande" value="<?php echo $dateSelectionnee; ?>">
            <button type="submit">Afficher</button>
        </form>

        </div>

        <!-- Tableau des commandes -->
        <?php if (!empty($commandes)): ?>
            <table>
                <thead>
                    <tr>
                        <th>#Commande</th>
                        <th>Client</th>
                        <th>Plat</th>
                        <th>Quantité</th>
                        <th>Cout Total (FCFA)</th>
                        <th>Téléphone</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Agent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $commande): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($commande['IdCommande']).htmlspecialchars($commande['Prenom'])[0].htmlspecialchars($commande['Nom'])[0]; ?></td>
                            <td><?php echo htmlspecialchars($commande['Prenom']).' '.htmlspecialchars($commande['Nom']); ?></td>
                            <td><?php echo htmlspecialchars($commande['NomPlat']); ?></td>
                            <td><?php echo htmlspecialchars($commande['Quantite']); ?></td>
                            <td><?php echo htmlspecialchars($commande['Cout_total']); ?> FCFA</td>
                            <td><?php echo htmlspecialchars($commande['Telephone']); ?></td>
                            <td><?php echo htmlspecialchars($commande['Cree_le']); ?></td>
                            <td>
                                <span class="statut 
                                    <?php echo strtolower(str_replace(' ', '-', htmlspecialchars($commande['Statut']))); ?>">
                                    <?php echo htmlspecialchars($commande['Statut']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($commande['IdAgentValidation']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucune commande trouvée</p>
        <?php endif; ?>
    </div>
</body>
</html>


<style>
    /* Style global de la page */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f1f3f6;
    margin: 0;
    padding: 0;
    color: #333;
}

/* Style du bouton "Précédent" */
.icone-precedent {
    display: inline-flex;
    align-items: center;
    background: #3498db;
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 16px;
    text-decoration: none;
    transition: background 0.3s;
    cursor: pointer;
    margin: 15px;
}

.icone-precedent i {
    margin-right: 8px;
}

.icone-precedent:hover {
    background: #2980b9;
}

/* Conteneur principal */
.conteneur {
    width: 95%;
    max-width: 1200px;
    margin: auto;
    padding: 30px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    margin-top: 20px;
}

/* Barre de recherche */
.barre-recherche {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    margin-bottom: 20px;
    gap: 15px;
}

#date-commande {
    padding: 12px 15px;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 6px;
    width: 220px;
    transition: border-color 0.3s;
}

#date-commande:focus {
    border-color: #3498db;
    outline: none;
}

button {
    padding: 12px 20px;
    background-color: #28a745;
    color: white;
    border-radius: 6px;
    font-size: 16px;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.3s;
}

button:hover {
    background-color: #218838;
    transform: scale(1.05);
}

/* Table Design */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 18px 25px;
    text-align: left;
    font-size: 16px;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #3498db;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

td {
    background-color: #f9f9f9;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

tr:hover {
    background-color: #e3f2fd;
    cursor: pointer;
}

/* Statut des commandes */
.statut {
    display: inline-block;
    padding: 8px 15px;
    font-weight: bold;
    border-radius: 4px;
    text-transform: capitalize;
}

.statut-en-attente {
    background-color: #f39c12;
    color: white;
}

.statut-livree {
    background-color: #27ae60;
    color: white;
}

.statut-annulee {
    background-color: #e74c3c;
    color: white;
}

/* Style pour mobile (responsive) */
@media (max-width: 768px) {
    .conteneur {
        width: 100%;
        padding: 20px;
    }

    table {
        font-size: 14px;
    }

    th, td {
        padding: 12px 15px;
    }

    #date-commande {
        width: 100%;
    }

    button {
        width: 100%;
        margin-top: 10px;
    }
}


</style>