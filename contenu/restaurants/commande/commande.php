<?php
require_once "../../../verifications/verifier_session.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

$IdUtilisateur = $_SESSION['utilisateur']['Id'];
require_once "../../../omg_food_bd/bd_omg_food.php";

// Récupérer l'IdRestaurant
$sql = "SELECT IdRestaurant FROM users_restaurants WHERE IdUtilisateur=?";
$query = $connexion->prepare($sql);
$query->execute(array($IdUtilisateur));
$result = $query->fetch(PDO::FETCH_ASSOC);

$IdResto = $result['IdRestaurant'];
$Paiement = "effectue";
$Statut="en attente";

// Requête pour récupérer les commandes valides avec statut de livraison
$sql0 = "SELECT c.IdCommande, p.NomPlat, c.Quantite, u.Prenom, u.Telephone, c.Cree_le, p.Prix, p.Photo, c.Statut,
        IF(l.IdLivraison IS NOT NULL, 'OUI', '') AS Livraison 
        FROM commandes c
        JOIN plats p ON c.IdPlat = p.IdPlat
        JOIN utilisateurs u ON c.IdUtilisateur = u.IdUtilisateur
        LEFT JOIN livraisons l ON c.IdCommande = l.IdCommande
        WHERE c.IdRestaurant = ? AND c.Paiement = ? AND c.Statut=? 
        ORDER BY c.Cree_le";

$query0 = $connexion->prepare($sql0);
$query0->execute(array($IdResto, $Paiement, $Statut));
$cmd = $query0->fetchAll(PDO::FETCH_ASSOC);

// Vérification si des commandes existent
if (count($cmd) === 0) {
    echo "<tr><td colspan='8'>Aucune commande trouvée</td></tr>";
    //exit();
}

// Si la requête est AJAX, renvoie le contenu HTML des lignes du tableau
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($cmd as $commande) { ?>
        <tr>
            <td><img src="../stock/<?php echo $commande['Photo']; ?>" class="img_plat"></td>
            <td><?php echo htmlspecialchars($commande['NomPlat']); ?></td>
            <td>#<?php echo htmlspecialchars($commande['IdCommande'].htmlspecialchars($commande['Prenom'][0])); ?></td>
            <td><?php echo htmlspecialchars($commande['Quantite']); ?></td>
            <td><?php echo htmlspecialchars($commande['Prenom']); ?></td>
            <td><?php echo htmlspecialchars($commande['Telephone']); ?></td>
            <td><?php echo htmlspecialchars($commande['Cree_le']); ?></td>
            <td><?php echo htmlspecialchars($commande['Prix']); ?> FCFA</td>
            
            <!-- Colonne livraison avec couleur d'alerte si "OUI" -->
            <td style="color:white; font-weight:bold; text-align:center; border-radius:5px; background-color: <?php echo ($commande['Livraison'] === 'OUI') ? '#283747' : 'transparent'; ?>;">
                <?php echo $commande['Livraison']; ?>
            </td>
            <td class='action-buttons'>
                <form action="preparer_commande.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id_commande" value="<?php echo htmlspecialchars($commande['IdCommande']); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <button type="submit" class="validate">Préparer</button>
                </form>
                <!--button class='cancel'>Annuler</button-->
            </td>

        </tr>
    <?php }
    exit();
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>

<body>
    <h1>Gestion des Commandes</h1>
    <a href="../index_restaurant.php?csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="icone-precedent">
       <i class="fas fa-arrow-left"></i>
       Précédent
    </a></br>
    <div class="container">
    <div class="add-order">
        <a href="commande_surplace.php"><button class="btn_cmd">Ajouter une nouvelle commande</button></a>
        <a href="consulter_commande.php"><button class="btn_cmd"><!--Consulter des commandes-->Rechercher des commandes</button></a>
        <a href="historique_commande.php"><button class="btn_cmd">Historique des commandes</button></a>
    </div></br>
    <h2 style="text-align:center; color:#0056b3;">LISTE DES COMMANDES EN ATTENTE DE PREPARATION</h2>

        <table class="order-table">
            <thead>
                <tr>
                    <th colspan=2 style="text-align:center;">Plat</th>
                    <th>RefCmd</th>
                    <th>Quantité</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th style="text-align:center;">Date</th>
                    <th>Montant</th>
                    <th>Livraison</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="order-tbody">
                <!-- Les commandes seront affichées ici -->
            </tbody>
        </table>
    </div>

    
   
    <script>
        function loadCommandes() {
            var formData = {
                'IdResto': <?php echo $IdResto; ?>
            };

            $.ajax({
                async: false,
                type: "POST",
                url: "", // On fait la requête vers la même page
                data: formData,
                success: function (response) {
                    console.log("Réponse reçue:", response); // Ajoute un log pour déboguer
                    $("#order-tbody").html(response); // Insertion du contenu récupéré dans le tbody
                },
                error: function (xhr, status, error) {
                    console.log("Erreur AJAX:", error); // Log d'erreur si quelque chose ne va pas
                }
            });
        }

        $(function() {
            loadCommandes(); // Appel initial pour charger les commandes
            setInterval(loadCommandes, 5000); // Rafraîchir les commandes toutes les 5 secondes
        });
    </script>

</body>


</html>


<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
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
    border-radius: 5px;
    font-size: 16px;
    text-decoration: none;
    transition: background 0.5s;
    cursor: pointer;
    margin-left:-80%;
    margin-top:-5%;
}

.icone-precedent i {
    margin-right: 8px;
    font-size: 18px;
}

.icone-precedent:hover {
    background: #2980b9;
}

    h1 {
        color: #0056b3;
        text-align: center;
        margin: 20px 0;
        font-size: 36px;
        
    }

    .container {
        width: 100%;
        max-width: 1200px;
        padding: 20px;
        border-radius: 10px;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
        background-color: rgba(255, 255, 255, 0.85);
        border-radius: 10px;
        overflow: hidden;
        table-layout: fixed; /* Important pour éviter le débordement */
    }

    .order-table th, .order-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
        word-wrap: break-word; /* Permet de couper les mots longs */
    }

    .order-table th {
        background-color: #283747 ;
        color: white;
    }

    .order-table tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    .order-table tr:hover {
        background-color: #ddd;
    }

    .order-table td {
        max-width: 100px; /* Limite la largeur des cellules pour éviter les débordements */
        overflow: hidden;
        text-overflow: ellipsis; /* Tronque le texte s'il est trop long */
        white-space: nowrap; /* Evite les sauts de ligne automatiques */
    }

    .img_plat {
        width: 50px;
        height: 50px;
        object-fit: cover;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 10px;
    }

    .action-buttons button {
        padding: 8px 15px;
        font-size: 14px;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .action-buttons .validate {
        background-color: #007bff;
    }

    .action-buttons .validate:hover {
        background-color: black;
    }

    .action-buttons .cancel {
        background-color: #dc3545;
    }

    .action-buttons .cancel:hover {
        background-color: #c82333;
    }

    .add-order {
        display: flex;
        justify-content: space-between;
        margin: 15px;
    }

    .add-order button {
        padding: 10px 20px;
        font-size: 16px;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
    }

    .add-order button:hover {
        background-color: #0056b3;
    }

    .add-order button a {
        text-decoration: none;
        color: white;
    }

    .btn_cmd 
    {
        background-color:#283747 ;
        font-weight:bold;
    }
    /* Responsive pour les petits écrans */
    @media screen and (max-width: 768px) {
        .order-table {
            font-size: 12px; /* Réduit la taille du texte sur mobile */
        }

        .order-table th, .order-table td {
            padding: 10px;
        }

        .container {
            padding: 10px;
        }

        .add-order {
            flex-direction: column;
            align-items: center;
        }

        .add-order button {
            margin-bottom: 10px;
            width: 100%;
        }
    }
</style>
