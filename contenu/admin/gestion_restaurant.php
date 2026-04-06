<?php 
session_start();

/************** l'utilisateur ne peut pas accéder à sa page sans se connecter au préalable ***************/
if(!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../../connexion/connexion_user.php';
          </script>"); 
}

$IdUtilisateur = $_SESSION['utilisateur']['Id'];
$Prenom = $_SESSION['utilisateur']['Prenom'];
$Nom = $_SESSION['utilisateur']['Nom'];

require_once "../../omg_food_bd/bd_omg_food.php"; // Connexion à la base de données

// Récupérer la liste des restaurants avec l'email de l'administrateur
$sqlRestaurants = ("SELECT r.*, u.Email AS AdministrateurEmail
                    FROM restaurants r
                    LEFT JOIN users_restaurants ur ON r.IdRestaurant = ur.IdRestaurant AND ur.RoleEmploye = 'admin'
                    LEFT JOIN utilisateurs u ON ur.IdUtilisateur = u.IdUtilisateur");

$queryRestaurants = $connexion->prepare($sqlRestaurants);
$queryRestaurants->execute();
$restaurants = $queryRestaurants->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Restaurants</title>
    <link rel="stylesheet" href="gestion-restaurants-style.css">
</head>
<body>
    <header>
        <div class="en-tete">
            <div class="nom-admin">Administrateur: <strong><?php echo $Prenom.' '.$Nom; ?></strong></div>
            <div class="deconnexion">
                <a href="../../connexion/transition_deconnexion.php">
                    <img src="https://img.icons8.com/ios-filled/50/logout-rounded.png" alt="Déconnexion">
                </a>
            </div>
        </div>
        <h1>Gestion des Restaurants</h1>
    </header>

    <section class="section-principale">
        <!-- Bouton Ajouter Restaurant -->
        <div class="ajouter-actions">
            <button id="btn-ajouter-restaurant">Ajouter un Restaurant</button>
        </div>

        <!-- Tableau Restaurants -->
        <div class="tableau-restaurants">
            <h2>Liste des Restaurants</h2>
            <table>
                <thead>
                    <tr>
                        <th>Restaurant</th>
                        <th>Administrateur</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Horaires</th>
                        <th>Date d'Ajout</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($restaurants as $restaurant): 
                        if($restaurant['ActifRestaurant']===1){$Actif='Actif'; $color='green';$decision="Désactiver";}
                        else{$Actif='Inactif'; $color='red';$decision="Activer";}?>
                    <tr>
                        <td><?php echo $restaurant['NomResto']; ?></td>
                        <td><?php echo $restaurant['AdministrateurEmail']; ?></td>
                        <td><?php echo $restaurant['Adresse']; ?></td>
                        <td><?php echo $restaurant['Telephone']; ?></td>
                        <td style="text-align:center;"><?php echo $restaurant['HoraireOuverture'].'-'.$restaurant['HoraireFermeture']; ?></td>
                        <td><?php echo $restaurant['Cree_le']; ?></td>
                        <td style="color:<?php echo $color; ?>"><?php echo $Actif; ?></td>
                        <td>
                            <button class="modifier" data-id="<?php echo $restaurant['IdRestaurant']; ?>">Modifier</button>
                            <button class="supprimer" data-id="<?php echo $restaurant['IdRestaurant']; ?>" style="display:<?php echo $style_admin; ?>"><?php echo $decision; ?></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 - Application de Commande et de Livraison | Administrateur</p>
    </footer>

   <!-- Modal Ajouter Restaurant -->
<div id="modal-ajouter" class="modal">
    <div class="modal-content">
        <span class="close" id="close-ajouter">&times;</span>
        <h2>Ajouter un Restaurant</h2>
        <form action="ajouter_restaurants.php" method="POST">
            <input type="text" name="nom" placeholder="Nom du Restaurant" required>
            <input type="text" name="adresse" placeholder="Adresse" required>
            <input type="text" name="telephone" placeholder="Téléphone" required>
            <input type="time" step="1" name="horaire_ouverture" placeholder="Ouverture" required>
            <input type="time" step="1" name="horaire_fermeture" placeholder="Fermeture" required>
            <input type="email" name="administrateur" placeholder="Email de l'Administrateur" required>
            <button type="submit">Ajouter</button>
        </form>
    </div>
</div>

<!-- Modal Modifier Restaurant -->
<div id="modal-modifier" class="modal">
    <div class="modal-content">
        <span class="close" id="close-modifier">&times;</span>
        <h2>Modifier un Restaurant</h2>
        <form action="modifier_restaurants.php" method="POST">
            <input type="hidden" name="id" id="modifier-id">
            <input type="text" name="nom" id="modifier-nom" placeholder="Nom du Restaurant" required>
            <!--input type="email" name="administrateur" id="modifier-administrateur" placeholder="Email de l'Administrateur" required-->

            <input type="text" name="adresse" id="modifier-adresse" placeholder="Adresse" required>
            <input type="text" name="telephone" id="modifier-telephone" placeholder="Téléphone" required>
            <!--input type="text" name="horaire_ouverture" id="modifier-horaire" placeholder="Horaire d'Ouverture" required-->
            <button type="submit">Modifier</button>
        </form>
    </div>
</div>


    <!-- Modal Confirmation Suppression -->
    <div id="modal-supprimer" class="modal">
        <div class="modal-content">
            <span class="close" id="close-supprimer">&times;</span>
            <h2>Confirmation de la Désactivation / Activation</h2>
            <p>Êtes-vous sûr de vouloir éffectuer cette opération' ?</p>
            <form action="supprimer_restaurants.php" method="POST">
                <input type="hidden" name="id" id="supprimer-id">
                <button type="submit">Oui, Confirmer</button>
                <button type="button" id="cancel-supprimer">Annuler</button>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Modals
        const modalAjouter = document.getElementById('modal-ajouter');
        const modalModifier = document.getElementById('modal-modifier');
        const modalSupprimer = document.getElementById('modal-supprimer');
        const btnAjouter = document.getElementById('btn-ajouter-restaurant');
        const closeAjouter = document.getElementById('close-ajouter');
        const closeModifier = document.getElementById('close-modifier');
        const closeSupprimer = document.getElementById('close-supprimer');
        const cancelSupprimer = document.getElementById('cancel-supprimer');

        // Ouvrir le modal pour ajouter un restaurant
        btnAjouter.onclick = function() {
            modalAjouter.style.display = "block";
        }

        // Fermer le modal pour ajouter un restaurant
        closeAjouter.onclick = function() {
            modalAjouter.style.display = "none";
        }

        // Fermer le modal pour modifier un restaurant
        closeModifier.onclick = function() {
            modalModifier.style.display = "none";
        }

        // Fermer le modal pour supprimer un restaurant
        closeSupprimer.onclick = function() {
            modalSupprimer.style.display = "none";
        }
        
        // Annuler la suppression
        cancelSupprimer.onclick = function() {
            modalSupprimer.style.display = "none";
        }

       // Modifier un restaurant
document.querySelectorAll('.modifier').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.getAttribute('data-id');
        const row = button.parentElement.parentElement;
        const nom = row.children[0].innerText; // Nom du restaurant
        //const administrateurEmail = row.children[1].innerText; // Email de l'administrateur
        const adresse = row.children[2].innerText; // Adresse
        const telephone = row.children[3].innerText; // Téléphone
        //const horaireOuverture = row.children[4].innerText; // Horaire d'ouverture

        // Assigner les valeurs aux champs de modification
        document.getElementById('modifier-id').value = id;
        document.getElementById('modifier-nom').value = nom;
        //document.getElementById('modifier-administrateur').value = administrateurEmail;
        document.getElementById('modifier-adresse').value = adresse;
        document.getElementById('modifier-telephone').value = telephone;
        //document.getElementById('modifier-horaire').value = horaireOuverture;

        modalModifier.style.display = "block";
    });
});



        // Supprimer un restaurant
        document.querySelectorAll('.supprimer').forEach(button => {
            button.addEventListener('click', () => {
                const id = button.getAttribute('data-id');
                document.getElementById('supprimer-id').value = id;

                modalSupprimer.style.display = "block";
            });
        });

        // Fermer tous les modals lorsque l'on clique à l'extérieur
        window.onclick = function(event) {
            if (event.target == modalAjouter) {
                modalAjouter.style.display = "none";
            }
            if (event.target == modalModifier) {
                modalModifier.style.display = "none";
            }
            if (event.target == modalSupprimer) {
                modalSupprimer.style.display = "none";
            }
        }
    </script>
</body>
</html>

<style>
/* Styles généraux */
body {
    font-family: 'Arial', sans-serif;
    background-color: #e3f2fd;
    margin: 0;
    padding: 0;
    text-align: center;
}

.en-tete {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #1e88e5;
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

header h1 {
    color: white;
    margin: 0;
    padding: 20px;
    font-size: 24px;
    font-weight: bold;
    background-color: #1e88e5;
}

footer {
    background-color: #1e88e5;
    color: white;
    padding: 10px;
    position: relative; /* Supprime la fixation du footer */
    width: 100%;
}

/* Bouton Ajouter Restaurant */
.ajouter-actions {
    text-align: right;
    margin-right: 40px;
    margin-bottom: 20px;
}

#btn-ajouter-restaurant {
    padding: 10px 20px;
    background-color: black;
    font-weight: bold;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

#btn-ajouter-restaurant:hover {
    background-color: #0056b3;
}

/* Styles du tableau */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    table-layout: auto; /* Permet d'adapter la taille des colonnes au contenu */
}

th, td {
    padding: 15px;
    border: 1px solid #ddd;
    text-align: left;
    overflow: visible; /* Permet le contenu visible */
    word-wrap: break-word; /* Permet aux mots de se diviser si nécessaire */
}

th {
    background-color: #0056b3; /* Couleur de fond des entêtes */
    color: white;
}

tbody tr:nth-child(even) {
    background-color: #e7f1ff; /* Couleur pour les lignes paires */
}

tbody tr:nth-child(odd) {
    background-color: #f2f2f2; /* Couleur pour les lignes impaires */
}


/* Boutons Modifier et Supprimer */
button.modifier, button.supprimer {
    padding: 5px 10px;
    margin-top:2px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.3s ease;
    width: 100%; /* Prend toute la largeur de la cellule */
    box-sizing: border-box; /* Inclut le padding dans la largeur totale */
}

button.modifier {
    background-color: #0056b3; /* Couleur de fond pour le bouton Modifier */
    color: white;
}

button.modifier:hover {
    background-color: green; /* Couleur de survol pour Modifier */
}

button.supprimer {
    background-color: orange; /* Couleur de fond pour le bouton Supprimer */
    color: white;
}

button.supprimer:hover {
    background-color: #c82333; /* Couleur de survol pour Supprimer */
}


/* Modals */
.modal {
    display: none; 
    position: fixed; 
    z-index: 1; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    overflow: auto; 
    background-color: rgba(0,0,0,0.4); 
    padding-top: 60px; 
}

.modal-content {
    background-color: #fefefe;
    margin: 5% auto; 
    padding: 20px;
    border: 1px solid #888;
    width: 80%; 
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}

/* Styles spécifiques aux sections */
.tableau-restaurants {
    width: 100%;
}

h2 {
    color: #333;
}

/* Rendre la section principale scrollable */
.section-principale {
    margin-top:; /* Espace pour que le contenu ne soit pas masqué par l'en-tête */
    margin-bottom: 60px; /* Espace pour que le contenu ne soit pas masqué par le footer */
    padding: 20px;
}

/* Fixer la hauteur du tableau pour qu'il soit scrollable si trop long */
.tableau-restaurants table {
    width: 100%;
    border-collapse: collapse;
}

.tableau-restaurants thead,
.tableau-restaurants tbody tr {
    display: table;
    width: 100%;
    table-layout: fixed; /* Fixe la largeur des colonnes */
}


</style>
