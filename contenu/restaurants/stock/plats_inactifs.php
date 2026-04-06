<?php 
 require_once "../../../verifications/verifier_session.php";
 require_once "../../../verifications/csrf_erreur.php";
 
   // Vérification : uniquement les restaurateurs ont accès à cette page
    verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

    require_once "../../../omg_food_bd/bd_omg_food.php";

    $IdUtilisateur=$_SESSION['utilisateur']['Id'];

    /********* JE RECUPERE LE NOM DU USER CONNECTE *********/

    $User = $_SESSION['utilisateur']['Prenom'].' '.$_SESSION['utilisateur']['Nom'];

    /********* JE RECUPERE LES INFOS DU RESTO AU QUEL LE USER APPARTIENT *********/
    $sql2 = ("SELECT * 
              FROM users_restaurants 
              JOIN restaurants ON users_restaurants.IdRestaurant=restaurants.IdRestaurant
              WHERE users_restaurants.IdUtilisateur=?");
    $query2 = $connexion->prepare($sql2);
    $query2->execute(array($IdUtilisateur));
    $result2 = $query2->fetch();
    if($result2)
        {
            $NomResto = $result2['NomResto'];
            $RoleEmploye = $result2['RoleEmploye']; // Je récupère le rôle de l'employé
            $IdResto = $result2['IdRestaurant']; // Je récupère l'ID du restaurant
        }

    /********* JE RECUPERE LES NOMS DES PLATS EXISTANTS **********/
    $sql3 = ("SELECT * FROM plats WHERE IdRestaurant=? AND Actif=0");
    $query3 = $connexion->prepare($sql3);
    $query3->execute(array($IdResto));
    $plats = $query3->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stocks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
</head>
<body>
    <a href="../../../connexion/transition_deconnexion.php" class="icone-deconnexion">
        <i class="fas fa-sign-out-alt"></i> 
    </a>

    <a href="stock.php" class="icone-precedent">
       <i class="fas fa-arrow-left"></i>
       Précédent
    </a>

    <div class="header-info">
        <h1><?php echo $NomResto; ?></h1>
        <h4><?php echo $User; ?></h4>
    </div>

    <h1>Gestion des Stocks</h1>
    <h3>Liste des plats inactifs</h3>
    <div class="conteneur">
        <table class="tableau-stock">
            <thead>
                <tr>
                    <th colspan=2 style="text-align:center;">Plat</th>
                    <th>Quantité</th>
                    <th>Restant</th>
                    <th>Prix Unitaire</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($plats as $plat):?>
                <tr>
                    <td><img src="<?php echo $plat['Photo']; ?>" alt="Image du plat" class="img_plat"/></td>
                    <td><?php echo $plat['NomPlat']; ?></td>
                    <td><?php echo $plat['QuantiteInitiale']; ?></td>
                    <td id="stock-<?php echo $plat['IdPlat']; ?>">
                        <?php echo $plat['QuantiteRestante']; ?>
                    </td>
                    <td><?php echo $plat['Prix']; ?></td>
                    <td style="color:red;">Inactif</td> 
                    <td class="action-buttons">
                    <?php if($RoleEmploye != "simple"): ?>
                        <button class="remove" onclick="ouvrirModalActiver('<?php echo $plat['IdPlat']; ?>')">
                            <i class="fas fa-trash"></i> Activer
                        </button>
                    <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>


<!-- Modal de confirmation pour l'activation -->
<div id="modalActiver" class="modal">
    <div class="contenu-modal">
        <div class="entete-modal">
            <span class="fermer" onclick="fermerModalActiver()">&times;</span>
            <h2>Confirmation de la réactivation</h2>
        </div>
        <div class="corps-modal">
            <p>Êtes-vous sûr de vouloir réactiver ce plat ?</p>
            <form id="formulaireActiver" action="desactiver_plat.php" method="POST">
                <!-- Ajout du jeton CSRF -->
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <!-- Champ caché pour l'ID du plat à désactiver et son statut -->
                <input type="hidden" id="idPlat" name="idPlat">
                <input type="hidden" id="statutPlat" name="statutPlat">

                <!-- Boutons pour confirmer ou annuler la suppression -->
                <div class="pied-modal">
                    <button type="button" class="activer" onclick="document.getElementById('formulaireActiver').submit()">Activer</button>
                    <button type="button" class="annuler" onclick="fermerModalActiver()">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div>


    <script>



function ouvrirModalActiver(idPlat) {
    // Affecter l'ID du plat à l'input caché dans le formulaire de suppression
    document.getElementById('idPlat').value = idPlat;
    document.getElementById('statutPlat').value =1;
    // Afficher le modal
    document.getElementById('modalActiver').style.display = "block";
}


// Fonction pour fermer le modal de activation
function fermerModalActiver() {
        document.getElementById('modalActiver').style.display = "none";
    }

window.onclick = function(event) {
    // Fermer le modal de suppression si on clique en dehors
    if (event.target.id === 'modalActiver') {
        fermerModalActiver();
    }
}

    </script>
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

.icone-deconnexion {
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

.icone-deconnexion:hover {
    background-color: rgba(0, 0, 0, 0.7);
    transform: translateY(-3px);
}

h1 {
    color: #ffffff;
    text-align: center;
    margin: 20px 0;
    font-size: 36px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
}

.header-info {
    position: absolute;
    top: 20px;
    left: 20px;
    margin-top:2%;
}

.header-info h1 {
    margin: 0;
    font-size: 36px;
    color: #0056b3;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
}

.header-info h4 {
    margin: 5px 0 0;
    font-size: 18px;
}

.img_plat
{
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
            display: flex;
            align-items: center;
            gap: 5px;
        }

        
        .action-buttons .remove {
            background-color: green;
        }

        .action-buttons .remove:hover {
            background-color: blue;;
        }

        .action-buttons i {
            font-size: 14px;
        }


/* Conteneur parent avec flexbox pour l'alignement */

.icone-precedent {
    display: inline-flex;
    align-items: center;
    background: #3498db;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 16px;margin-left:-85.5%;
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

@media (max-width: 768px) {
    .icone-precedent {
        font-size: 14px;
        padding: 8px 15px;
    }
}


/* Effet au survol */
.icone-precedent:hover {
    background-color: #2980b9; /* Couleur au survol */
}

/* Responsive: pour les petits écrans */
@media (max-width: 768px) {
    .icone-precedent {
        font-size: 14px; /* Réduire la taille du texte sur les petits écrans */
        padding: 8px 15px; /* Ajuster le padding */
    }
}




.conteneur {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    max-width: 1200px;
    padding: 20px;
    border-radius: 10px;
}

.tableau-stock {
    width: 100%;
    border-collapse: collapse;
    background-color: rgba(255, 255, 255, 0.85);
    border-radius: 10px;
    overflow: hidden;
}

.tableau-stock th, .tableau-stock td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.tableau-stock th {
    background-color: #ff6b6b;
    color: white;
}

.tableau-stock tr:nth-child(even) {
    background-color: #f2f2f2;
}

.tableau-stock tr:hover {
    background-color: #ddd;
}

.tableau-stock .statut {
    text-transform: capitalize;
}

.tableau-stock .en-stock {
    color: green;
}

.tableau-stock .hors-stock {
    color: red;
}

/* Styles pour les modals */
/* Style pour centrer le modal */
.modal {
    display: none; /* Cacher par défaut */
    position: fixed;
    z-index: 1000;
    left: 0;
    top: -10%;
    width: 100%;
    height: 120%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.5); /* Fond semi-transparent */
}

.contenu-modal {
    background-color: #fff;
    margin: 10% auto; /* Centré verticalement */
    padding: 20px;
    border-radius: 8px;
    width: 80%; /* Largeur du modal */
    max-width: 500px; /* Largeur maximale */
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.entete-modal {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #ddd;
    padding-bottom: 10px;
}

.entete-modal h2 {
    margin: 0;
    font-size: 24px;
}

.fermer {
    font-size: 28px;
    cursor: pointer;
}

.corps-modal {
    margin: 20px 0;
}

/* Réorganisation des boutons du pied de modal */
.pied-modal {
    text-align: right;
}

.pied-modal button {
    padding: 10px 20px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-left: 10px;
}


.pied-modal .annuler {
    background-color: #6c757d;
    color: #fff;
}
</style>
