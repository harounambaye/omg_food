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
    $sql2 = ("SELECT restaurants.NomResto, users_restaurants.RoleEmploye, users_restaurants.IdRestaurant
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
    $sql3 = ("SELECT IdPlat, NomPlat, QuantiteInitiale, QuantiteRestante, Prix, Description, Photo, Menu FROM plats WHERE IdRestaurant=? AND Actif=1");
    $query3 = $connexion->prepare($sql3);
    $query3->execute(array($IdResto));
    $plats = $query3->fetchAll(PDO::FETCH_ASSOC);

    // Fonction pour obtenir la QuantiteRestante d'un plat (pour l'AJAX)
    if(isset($_GET['IdPlat'])) {
        $idPlat = $_GET['IdPlat'];
        $sqlStock = "SELECT QuantiteRestante, QuantiteInitiale FROM plats WHERE IdPlat = ?";
        $queryStock = $connexion->prepare($sqlStock);
        $queryStock->execute(array($idPlat));
        $resultStock = $queryStock->fetch(PDO::FETCH_ASSOC);

        // Calcul des seuils pour déterminer l'état du stock
        $quantiteInitiale = $resultStock['QuantiteInitiale'];
        $quantiteRestante = $resultStock['QuantiteRestante'];

        $quantiteMoyenne = intval($quantiteInitiale / 2);
        $quantiteFaible = intval($quantiteInitiale / 4);
        $statut = '';

        if ($quantiteRestante >= $quantiteMoyenne) {
            $statut = 'Stock suffisant';
            $color = '#17a2b8'; // Bleu clair
        } elseif ($quantiteRestante >= $quantiteFaible) {
            $statut = 'Stock faible';
            $color = 'orange'; // Orange
        } elseif ($quantiteRestante == 0) {
            $statut = 'Épuisé';
            $color = '#dc3545'; // Rouge
        } else {
            $statut = 'Stock faible';
            $color = 'orange';
        }

        echo json_encode(['quantiteRestante' => $quantiteRestante, 'statut' => $statut, 'color' => $color]);
        exit;
    }
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stocks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .blink {
            animation: blink-animation 1.5s steps(5, start) infinite;
            -webkit-animation: blink-animation 1.5s steps(5, start) infinite;
        }
        @keyframes blink-animation {
            to {
                visibility: hidden;
            }
        }
        @-webkit-keyframes blink-animation {
            to {
                visibility: hidden;
            }
        }
    </style>
</head>
<body>
    <a href="../../../connexion/transition_deconnexion.php" class="icone-deconnexion">
        <i class="fas fa-sign-out-alt"></i> 
    </a>

    <a href="../index_restaurant.php?csrf_token=<?php echo $_SESSION['csrf_token']; ?>" class="icone-precedent">
       <i class="fas fa-arrow-left"></i>
       Précédent
    </a>

    <div class="header-info">
        <h1><?php echo $NomResto; ?></h1>
        <h4><?php echo $User; ?></h4>
    </div>

    <h1>Gestion des Stocks</h1>
    <div class="conteneur">
        <!-- Ajout plats - accessible seulement aux ayant droit -->
          <div class="ajouter-stock">
              <a href="plats_inactifs.php"><button>Plats inactifs</button></a>
              <?php if($RoleEmploye != "simple"): ?>
                <button onclick="ouvrirModalAjout()">Ajouter un plat</button>
              <?php endif; ?>
          </div>
        
        <table class="tableau-stock">
            <thead>
                <tr>
                    <th colspan=2 style="text-align:center;">Plat</th>
                    <th>Menu</th>
                    <th>Quantité Init</th>
                    <th>Restant</th>
                    <th>Prix Unitaire</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($plats as $plat):
                if($plat['Menu']==='B')
                     $menu='Breakfast';
                elseif($plat['Menu']==='L')
                     $menu='Lunch';
                else $menu='';?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($plat['Photo']); ?>" alt="Image du plat" class="img_plat"/></td>
                    <td><?php echo htmlspecialchars($plat['NomPlat']); ?></td>
                    <td><?php echo htmlspecialchars($menu); ?></td>
                    <td><?php echo htmlspecialchars($plat['QuantiteInitiale']); ?></td>
                    <td id="stock-<?php echo htmlspecialchars($plat['IdPlat']); ?>">
                        <?php echo htmlspecialchars($plat['QuantiteRestante']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($plat['Prix']); ?></td>
                    <td>
                        <span id="statut-<?php echo htmlspecialchars($plat['IdPlat']); ?>" class="statut">
                            <?php 
                                $quantiteInitiale = $plat['QuantiteInitiale']; 
                                $quantiteRestante = $plat['QuantiteRestante'];
                                $quantiteMoyenne = intval($quantiteInitiale / 2);
                                $quantiteFaible = intval($quantiteInitiale / 4);

                                if ($quantiteRestante >= $quantiteMoyenne) {
                                    $statut = "Stock suffisant";
                                    $color = "#17a2b8"; // Bleu clair
                                } elseif ($quantiteRestante >= $quantiteFaible) {
                                    $statut = "Stock faible";
                                    $color = "orange"; // Orange
                                } else if($quantiteRestante == 0) {
                                    $statut = "Épuisé";
                                    $color = "#dc3545"; // Rouge
                                } else {
                                    $statut = "Stock faible";
                                    $color = "orange";
                                }

                                echo ("<span class='statut' style='background-color:$color;'>$statut</span>");
                            ?>
                        </span>
                    </td> 
                    <td class="action-buttons">
                    <?php if($RoleEmploye != "simple"): ?>
                        <button class="update" onclick="ouvrirModalModifier('<?php echo $plat['IdPlat']; ?>', '<?php echo addslashes($plat['NomPlat']); ?>', '<?php echo addslashes($plat['Menu']); ?>','<?php echo $plat['QuantiteInitiale']; ?>', '<?php echo $plat['Prix']; ?>', '<?php echo addslashes($plat['Description']); ?>')">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <button class="remove" onclick="ouvrirModalSupprimer('<?php echo $plat['IdPlat']; ?>')">
                            <i class="fas fa-trash"></i> Désactiver
                        </button>
                    <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
     function mettreAJourStock(idPlat) {
    $.ajax({
        url: '', // On utilise la même page
        type: 'GET',
        data: { IdPlat: idPlat },
        success: function(data) {
            try {
                var result = JSON.parse(data); // S'assurer que la réponse est bien JSON

                // Vérifie si la quantité restante est un nombre valide
                if (result && typeof result.quantiteRestante !== 'undefined') {
                    $('#stock-' + idPlat).text(result.quantiteRestante); // Affiche la quantité restante
                } else {
                    console.error("Quantité restante non valide", result);
                    $('#stock-' + idPlat).text("Erreur"); // Message d'erreur en cas de problème
                }

                // Met à jour le statut du stock
                $('#statut-' + idPlat).html('<span class="statut" style="background-color:' + result.color + ';">' + result.statut + '</span>');

                // Ajout d'une animation pour le changement de statut
                if (result.statut === 'Épuisé') {
                    $('#statut-' + idPlat).addClass('blink');
                } else {
                    $('#statut-' + idPlat).removeClass('blink');
                }

            } catch (e) {
                console.error("Erreur de parsing JSON", e);
            }
        },
        error: function(xhr, status, error) {
            console.error("Erreur AJAX", status, error);
        }
    });
}

// Mettre à jour le stock toutes les 5 secondes (5000ms)
setInterval(function() {
    <?php foreach ($plats as $plat): ?>
        mettreAJourStock('<?php echo $plat['IdPlat']; ?>');
    <?php endforeach; ?>
}, 1000);

    </script>



    <!-- Ajout plats - accessible seulement aux ayant droit -->
    <?php if($RoleEmploye != "simple"): ?>
    <!-- Modal pour ajouter un produit -->
    <div id="modalAjout" class="modal">
        <div class="contenu-modal">
            <div class="entete-modal">
                <span class="fermer" onclick="fermerModalAjout()">&times;</span>
                <h2>Ajouter un plat</h2>
            </div>
            <div class="corps-modal">
                <form id="formulaireAjout" action="traitement_stock.php" method="POST" enctype="multipart/form-data">
                    
                     <!-- Ajout du jeton CSRF -->
                     <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                     <!-- Liste déroulante pour les plats existants avec option d'ajouter un nouveau plat -->
                    <div class="form-groupe">
                        <label for="nomAjout">Nom :</label>
                        <select id="nomAjout" name="nomAjout" onchange="gererSelectionPlat()">
                            <option value="">Sélectionner un plat</option>
                            <?php foreach ($plats as $plat): ?>
                                <option value="<?php echo htmlspecialchars($plat['NomPlat']); ?>" style="font-weight:bold;"><?php echo htmlspecialchars($plat['NomPlat']); ?></option>
                            <?php endforeach; ?>
                            <option value="ajouter_nouveau">Ajouter un nouveau plat</option>
                        </select>
                    </div>

                    <!-- Champ 'Ajouter un nouveau plat') -->
                    <div class="form-groupe" id="nouveauNomDiv" style="display:none;">
                        <label for="nouveauNomAjout">Nouveau Nom :</label>
                        <input type="text" id="nouveauNomAjout" name="nouveauNomAjout">
                    </div>

                    <!-- Champ pour le menu -->
                    <div class="form-groupe">
                        <label for="menu">Menu :</label>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <input type="radio" id="menu_breakfast" name="menu" value="B" required>
                            <label for="menu_breakfast" style="margin-right: 5px;">Breakfast</label>

                            <input type="radio" id="menu_lunch" name="menu" value="L" required>
                            <label for="menu_lunch" style="margin-right: 5px;">Lunch</label>
                        </div>
                    </div>

                    <!-- Champ pour la quantité -->
                    <div class="form-groupe">
                        <label for="quantiteAjout">Quantité :</label>
                        <input type="number" id="quantiteAjout" name="quantiteAjout" required>
                    </div>

                    <!-- Champ pour le prix unitaire -->
                    <div class="form-groupe">
                        <label for="prixAjout">Prix Unitaire :</label>
                        <input type="text" id="prixAjout" name="prixAjout" required>
                    </div>

                    <!-- Champ pour la description -->
                    <div class="form-groupe">
                        <label for="Description">Description :</label>
                        <textarea name='Description' rows='4' cols='65' id='Description'></textarea>
                    </div>

                    <!-- Champ pour l'image du produit -->
                    <div class="form-groupe">
                        <label for="imageAjout">Image du produit :</label>
                        <input type="file" id="imageAjout" name="imageAjout" accept="image/*" required>
                    </div>

                    <!-- Bouton pour soumettre le formulaire -->
                    <div class="pied-modal">
                        <button type="button" class="sauvegarder" onclick="sauvegarderAjout()">Sauvegarder</button>
                        <button type="button" class="annuler" onclick="fermerModalAjout()">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

   
<!-- Modal pour modifier un plat -->
<div id="modalModifier" class="modal">
    <div class="contenu-modal">
        <div class="entete-modal">
            <span class="fermer" onclick="fermerModalModifier()">&times;</span>
            <h2>Modifier le plat</h2>
        </div>
        <div class="corps-modal">
            <form id="formulaireModifier" action="modifier_plat.php" method="POST" enctype="multipart/form-data">
                
                <!-- Ajout du jeton CSRF -->
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <!-- Champ caché pour l'ID du plat à modifier -->
                <input type="hidden" id="idPlatModifier" name="idPlatModifier">

                <!-- Champ pour le nom du plat -->
                <div class="form-groupe">
                    <label for="nomModifier">Nom :</label>
                    <input type="text" id="nomModifier" name="nomModifier" required>
                </div>
                <!-- Champ pour le menu -->
                <div class="form-groupe">
                    <label for="menu">Menu :</label>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <input type="radio" id="menu_breakfastModifier" name="menuModifier" value="B" required>
                        <label for="menu_breakfastModifier" style="margin-right: 5px;">Breakfast</label>

                        <input type="radio" id="menu_lunchModifier" name="menuModifier" value="L" required>
                        <label for="menu_lunchModifier" style="margin-right: 5px;">Lunch</label>
                    </div>
                </div>
                <!-- Champ pour la quantité -->
                <div class="form-groupe">
                    <label for="quantiteModifier">Quantité :</label>
                    <input type="number" id="quantiteModifier" name="quantiteModifier" required>
                </div>

                <!-- Champ pour le prix unitaire -->
                <div class="form-groupe">
                    <label for="prixModifier">Prix Unitaire :</label>
                    <input type="text" id="prixModifier" name="prixModifier" required>
                </div>

                <!-- Champ pour la description -->
                <div class="form-groupe">
                    <label for="descriptionModifier">Description :</label>
                    <textarea name='descriptionModifier' rows='4' cols='65' id='descriptionModifier'></textarea>
                </div>

                <!-- Champ pour l'image du produit -->
                <div class="form-groupe">
                    <label for="imageModifier">Image du produit :</label>
                    <input type="file" id="imageModifier" name="imageModifier" accept="image/*">
                </div>

                <!-- Boutons pour soumettre ou annuler la modification -->
                <div class="pied-modal">
                    <button type="button" class="sauvegarder" onclick="document.getElementById('formulaireModifier').submit()">Sauvegarder</button>
                    <button type="button" class="annuler" onclick="fermerModalModifier()">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de confirmation pour la suppression -->
<div id="modalSupprimer" class="modal" style="height:auto;">
    <div class="contenu-modal">
        <div class="entete-modal">
            <span class="fermer" onclick="fermerModalSupprimer()">&times;</span>
            <h2>Confirmation de désactivation</h2>
        </div>
        <div class="corps-modal">
            <p>Êtes-vous sûr de vouloir désactiver ce plat ?</p>
            <form id="formulaireSupprimer" action="desactiver_plat.php" method="POST">
                <!-- Ajout du jeton CSRF -->
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <!-- Champ caché pour l'ID du plat à désactiver et son statut -->
                <input type="hidden" id="idPlat" name="idPlat">
                <input type="hidden" id="statutPlat" name="statutPlat">

                <!-- Boutons pour confirmer ou annuler la suppression -->
                <div class="pied-modal">
                    <button type="button" class="supprimer" onclick="document.getElementById('formulaireSupprimer').submit()">Désactiver</button>
                    <button type="button" class="annuler" onclick="fermerModalSupprimer()">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div>


    <script>


        function ouvrirModalAjout() {
            document.getElementById('modalAjout').style.display = 'flex';
        }

        function fermerModalAjout() {
            document.getElementById('modalAjout').style.display = 'none';
        }

        function gererSelectionPlat() {
            var selection = document.getElementById('nomAjout').value;
            var nouveauNomDiv = document.getElementById('nouveauNomDiv');
            
            if (selection === 'ajouter_nouveau') {
                nouveauNomDiv.style.display = 'block';
            } else {
                nouveauNomDiv.style.display = 'none';
            }
        }

        function sauvegarderAjout() {
            // Récupération des valeurs des champs
            var nomSelectionne = document.getElementById('nomAjout').value;
            var nouveauNomAjout = document.getElementById('nouveauNomAjout').value;
            var menu_breakfast = document.getElementById('menu_breakfast');
            var menu_lunch = document.getElementById('menu_lunch');
            var quantiteAjout = document.getElementById('quantiteAjout').value;
            var prixAjout = document.getElementById('prixAjout').value;
            var Description = document.getElementById('Description').value;
            var imageAjout = document.getElementById('imageAjout').files[0];

            // Validation des champs
            var erreurs = [];

            if (nomSelectionne === "") {
                erreurs.push("Veuillez sélectionner ou ajouter un nom de plat.");
            }
            if (nomSelectionne === 'ajouter_nouveau' && nouveauNomAjout === "") {
                erreurs.push("Veuillez saisir un nom pour le nouveau plat.");
            }
            if (!menu_breakfast.checked && !menu_lunch.checked) {
                erreurs.push("Veuillez Choisir un menu.");
            }
            if (quantiteAjout === "" || quantiteAjout <= 0) {
                erreurs.push("Veuillez saisir une quantité valide.");
            }
            if (prixAjout === "" || isNaN(prixAjout)) {
                erreurs.push("Veuillez saisir un prix valide.");
            }
            if (!imageAjout) {
                erreurs.push("Veuillez télécharger une image du produit.");
            }

            if (erreurs.length > 0) {
                alert(erreurs.join("\n"));
            } else {
                document.getElementById('formulaireAjout').submit(); // Soumission du formulaire
            }
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                fermerModalAjout();
            }
        }

        // Fonction pour ouvrir le modal
function ouvrirModalModifier(idPlat, nom, menu, quantite, prix, description) {
    document.getElementById('idPlatModifier').value = idPlat;
    document.getElementById('nomModifier').value = nom;
    // Sélection du bouton radio en fonction de la valeur de menu
    if (menu === 'B') 
    {
       document.getElementById('menu_breakfastModifier').checked = true;
    } 
    else if (menu === 'L') 
    {
       document.getElementById('menu_lunchModifier').checked = true;
    }     
    document.getElementById('quantiteModifier').value = quantite;
    document.getElementById('prixModifier').value = prix;
    document.getElementById('descriptionModifier').value = description;
    document.getElementById('modalModifier').style.display = 'block';
}

function ouvrirModalSupprimer(idPlat) {
    // Affecter l'ID du plat à l'input caché dans le formulaire de suppression
    document.getElementById('idPlat').value = idPlat;
    document.getElementById('statutPlat').value =0;
    // Afficher le modal
    document.getElementById('modalSupprimer').style.display = "block";
}



// Fonction pour fermer le modal de modification
function fermerModalModifier() {
    document.getElementById('modalModifier').style.display = 'none';
}

function fermerModalSupprimer() {
        document.getElementById('modalSupprimer').style.display = "none";
    }

window.onclick = function(event) {
    // Fermer le modal de modification si on clique en dehors
    if (event.target.id === 'modalModifier') {
        fermerModalModifier();
    }
    // Fermer le modal d'ajout si on clique en dehors
    if (event.target.id === 'modalAjout') {
        fermerModalAjout();
    }
    // Fermer le modal de suppression si on clique en dehors
    if (event.target.id === 'modalSupprimer') {
        fermerModalSupprimer();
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
    color: #0056b3;
    text-align: center;
    margin: 20px 0;
    font-size: 36px;
}

.header-info {
    position: absolute;
    top: 20px;
    left: 20px;
}

.header-info h1 {
    margin: 0;
    font-size: 36px;
    margin-top:15%;
    color: #0056b3;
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

        .action-buttons .update {
            background-color: #17a2b8;
        }

        .action-buttons .update:hover {
            background-color: #138496;
        }

        .action-buttons .remove {
            background-color: #dc3545;
        }

        .action-buttons .remove:hover {
            background-color: #c82333;
        }

        .action-buttons i {
            font-size: 14px;
        }
/* Statut stock */
.statut {
    color: white;
    font-weight: bold;
    padding: 5px;
    border-radius: 5px;
    text-align: center;
    display: block;
    width: 100%;
    height: 100%;
    box-sizing: border-box;
}

/* Conteneur parent avec flexbox pour l'alignement */

.icone-precedent {
    display: inline-flex;
    align-items: center;
    background: #3498db;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 16px;
    text-decoration: none;margin-left:-85.5%;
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


/* Animation uniquement pour "Stock faible" */
.blink {
    animation: blink-animation 1.5s infinite;
}

@keyframes blink-animation {
    0% {
        opacity: 1;
    }
    50% {
        opacity: 0.3;
        color:black;
    }
    100% {
        opacity: 1;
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

.ajouter-stock {
    margin: 20px 0;
}

.ajouter-stock button {
    padding: 10px 20px;
    font-size: 16px;
    color: #fff;
    background-color: #283747;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.ajouter-stock button:hover {
    background-color: #0056b3;
}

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
    height:80%;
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

/* Style pour mieux organiser les champs du formulaire */
.form-groupe {
    margin-bottom: 15px;
}

.form-groupe label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-groupe input[type="text"],
.form-groupe input[type="number"],
.form-groupe input[type="file"] {
    width: 100%;
    padding: 8px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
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

.pied-modal .sauvegarder {
    background-color: #28a745;
    color: #fff;
}

.pied-modal .annuler {
    background-color: #6c757d;
    color: #fff;
}
</style>
