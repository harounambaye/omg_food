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

// Connexion à la base de données
require_once "../../omg_food_bd/bd_omg_food.php";

// Requête pour récupérer la liste des utilisateurs et leurs rôles
$sqlUtilisateurs = ("SELECT IdUtilisateur, Nom, Prenom, Email, Telephone, Actif, Cree_le, Role
                     FROM utilisateurs 
                     ORDER BY CASE WHEN Role = 'administrateur' THEN 1 ELSE 2 END, Cree_le");

$queryUtilisateurs = $connexion->prepare($sqlUtilisateurs);
$queryUtilisateurs->execute();
$utilisateurs = $queryUtilisateurs->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs</title>
    <style>
       /* Styles généraux */
body {
    font-family: 'Arial', sans-serif;
    background-color: #e8f5e9;
    margin: 0;
    padding: 0;
    text-align: center;
    padding-top: 80px; /* Espace pour l'en-tête fixe */
}

.en-tete {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #1e88e5;
    color: white;
    padding: 20px;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.nom-admin {
    font-size: 18px;
    font-weight: bold;
}

.deconnexion img {
    width: 50px;
    height: 50px;
    margin-right:30px;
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
    width: 100%;
    margin-top: 20px;
}

.main-content {
    margin: 20px auto;
    max-width: 1200px;
    padding: 20px;
    box-sizing: border-box;
    text-align: left;
}

.container {
    min-height: calc(100vh - 200px); /* Garde un espace suffisant pour le contenu sans masquer par le footer */
}


        /* Boutons Ajouter un Utilisateur */
        .ajouter-actions {
            text-align: right;
            margin-right: 40px;
            margin-bottom: 20px;
        }

        #btn-ajouter-utilisateur {
            padding: 10px 20px;
            background-color: wheat;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-left: 10px;
        }

        #btn-ajouter-utilisateur:hover {
            background-color: #0056b3;
            color: white;
        }

        /* Styles du tableau */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 15px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: wheat;
            color: #333;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

       /* Styles pour les modals */
.modal {
    display: none; /* Caché par défaut */
    position: fixed;
    z-index: 1; /* Assure que le modal apparaît au-dessus de tout */
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto; /* Ajoute un scroll si nécessaire */
    background-color: rgba(0, 0, 0, 0.5); /* Couleur de fond semi-transparente */
}

.modal-content {
    background-color: #fefefe;
    margin: 10% auto; /* Centrage vertical */
    padding: 20px;
    border: 1px solid #888;
    width: 80%; /* Largeur du modal */
    max-width: 600px; /* Largeur maximale */
    border-radius: 10px; /* Arrondir les coins */
}

/* Bouton de fermeture */
.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover, .close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}

/* Style des formulaires dans les modals */
.modal-content form {
    display: flex;
    flex-direction: column; /* Colonne pour aligner les éléments verticalement */
}

.modal-content label {
    margin-bottom: 5px; /* Espacement entre le label et le champ */
    font-weight: bold; /* Mettre le texte en gras */
}

.modal-content input,
.modal-content select {
    padding: 10px; /* Espacement à l'intérieur du champ */
    margin-bottom: 15px; /* Espacement entre les champs */
    border: 1px solid #ccc; /* Bordure grise */
    border-radius: 5px; /* Coins arrondis */
    font-size: 14px; /* Taille de la police */
}

/* Boutons dans les modals */
.modal-content button[type="submit"] {
    background-color: #1e88e5;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.modal-content button[type="submit"]:hover {
    background-color: #0056b3; /* Couleur au survol */
}

/* Style pour le bouton annuler dans le modal de suppression */
.annuler {
    background-color: #6c757d;
    color: white;
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    margin-top: 10px; /* Marge au-dessus du bouton */
}

.annuler:hover {
    background-color: #5a6268;
}

/* Boutons Modifier et Supprimer */
button.modifier, button.supprimer {
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
}

button.modifier {
    background-color: #28a745;
    color: white;
}

button.modifier:hover {
    background-color: #218838;
}

button.supprimer {
    background-color: ;
    color: white;
}

button.supprimer:hover {
    background-color: #c82333;
}


        /* Styles spécifiques aux sections */
        .tableau-utilisateurs {
            width: 100%;
        }

        h2 {
            color: #333;
        }
    </style>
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
        <h1>Gestion des Utilisateurs</h1>
    </header>

    <section class="section-principale">
        <!-- Boutons Ajouter Utilisateur -->
        <div class="ajouter-actions">
            <button id="btn-ajouter-utilisateur">Ajouter un Utilisateur</button>
        </div>

        <!-- Tableau Utilisateurs -->
        <div class="tableau-utilisateurs">
            <h2>Liste des Utilisateurs</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Rôle</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Date d'Inscription</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($utilisateurs as $utilisateur): 
                        if($utilisateur['Actif']===1)
                        {$Actif='Actif'; $color='green'; $fond='#dc3545'; $decision="Désactiver";}
                        else {$Actif='Inactif'; $color='red'; $fond='#1e88e5'; $decision="Activer";}
                        if($utilisateur['Role']==='administrateur'){$style_admin='none';}
                        else{$style_admin='';}?>
                        <tr>
                            <td><?php echo $utilisateur['Prenom'] . ' ' . $utilisateur['Nom']; ?></td>
                            <td><?php echo $utilisateur['Role']; ?></td>
                            <td><?php echo $utilisateur['Email']; ?></td>
                            <td><?php echo $utilisateur['Telephone']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($utilisateur['Cree_le'])); ?></td>
                            <td style="color:<?php echo $color; ?>"><?php echo $Actif; ?></td>
                            <td>
                                <button class="modifier" data-id="<?php echo $utilisateur['IdUtilisateur']; ?>" data-nom="<?php echo $utilisateur['Nom']; ?>" data-prenom="<?php echo $utilisateur['Prenom']; ?>" data-email="<?php echo $utilisateur['Email']; ?>" data-telephone="<?php echo $utilisateur['Telephone']; ?>" data-role="<?php echo $utilisateur['Role']; ?>">Modifier</button>
                                <button class="supprimer" data-id="<?php echo $utilisateur['IdUtilisateur']; ?>" style="display:<?php echo $style_admin; ?>; background-color:<?php echo $fond; ?>"><?php echo $decision; ?></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 - Application de Commande et de Livraison | Administrateur | HM</p>
    </footer>

   <!-- Modal Ajouter Utilisateur -->
<div id="modal-ajouter-utilisateur" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Ajouter un Utilisateur</h2>
        <form action="ajouter_utilisateur.php" method="POST">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" required>
            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" required>
            <label for="email">Email :</label>
            <input type="email" name="email" required>
            <label for="telephone">Téléphone :</label>
            <input type="text" name="telephone" required>
            <label for="password">Mot de passe :</label>
            <input type="password" name="password" required>
            <label for="role">Rôle :</label>
            <select name="role" required>
                <option value="restaurant">Restaurant(Agent du Resto)</option>
                <option value="client">Client</option>
                <option value="livreur">Livreur</option>
            </select>
            
            <button type="submit">Ajouter</button>
        </form>
    </div>
</div>

<!-- Modal Modifier Utilisateur -->
<div id="modal-modifier-utilisateur" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Modifier un Utilisateur</h2>
        <form action="modifier_utilisateur.php" method="POST">
            <input type="hidden" id="id-utilisateur" name="id">
            <label for="nom-utilisateur">Nom :</label>
            <input type="text" id="nom-utilisateur" name="nom" required>
            <label for="prenom-utilisateur">Prénom :</label>
            <input type="text" id="prenom-utilisateur" name="prenom" required>
            <label for="email-utilisateur">Email :</label>
            <input type="email" id="email-utilisateur" name="email" required>
            <label for="telephone-utilisateur">Téléphone :</label>
            <input type="text" id="telephone-utilisateur" name="telephone" required>
            <label for="password-utilisateur">Mot de passe :</label>
            <input type="password" id="password-utilisateur" name="password">
            <label for="role-utilisateur">Rôle :</label>
            <select id="role-utilisateur" name="role" required>
                <option value="restaurant">Restaurant(Agent du Resto)</option>
                <option value="client">Client</option>
                <option value="livreur">Livreur</option>
            </select>
            <button type="submit">Modifier</button>
        </form>
    </div>
</div>


    <!-- Modal Supprimer Utilisateur -->
<div id="modal-supprimer-utilisateur" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Confirmation de la Désactivation / Activation</h2>
        <p>Êtes-vous sûr de vouloir éffectuer cette opération ?</p>
        <input type="hidden" id="id-supprimer-utilisateur" name="id">
        <form id="form-supprimer-utilisateur" action="supprimer_utilisateur.php" method="POST">
            <input type="hidden" name="id" id="id-utilisateur-supprimer">
            <button id="btn-confirmer-suppression" type="submit">Confirmer</button>
            <button type="button" class="annuler">Annuler</button>
        </form>
    </div>
</div>

    <script>
    // Sélectionner les éléments du DOM
    const modalAjouter = document.getElementById('modal-ajouter-utilisateur');
    const modalModifier = document.getElementById('modal-modifier-utilisateur');
    const modalSupprimer = document.getElementById('modal-supprimer-utilisateur');
    const btnAjouter = document.getElementById('btn-ajouter-utilisateur');
    const spanClose = document.querySelectorAll('.close');
    const annulerSupprimer = document.querySelector('.annuler');

    // Ouvrir le modal Ajouter Utilisateur
    btnAjouter.onclick = function() {
        modalAjouter.style.display = 'block';
    }

    // Fermer les modals quand on clique sur le bouton de fermeture
    spanClose.forEach(span => {
        span.onclick = function() {
            span.closest('.modal').style.display = 'none';
        }
    });

    // Fermer les modals en cliquant à l'extérieur du contenu du modal
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }

    // Remplir le modal Modifier Utilisateur avec les données
    document.querySelectorAll('.modifier').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('id-utilisateur').value = this.dataset.id;
            document.getElementById('nom-utilisateur').value = this.dataset.nom;
            document.getElementById('prenom-utilisateur').value = this.dataset.prenom;
            document.getElementById('email-utilisateur').value = this.dataset.email;
            document.getElementById('telephone-utilisateur').value = this.dataset.telephone;
            document.getElementById('role-utilisateur').value = this.dataset.role;

            // Optionnel : Si tu souhaites pré-remplir le mot de passe, tu peux le faire ici
            // document.getElementById('password-utilisateur').value = ""; // vide le champ pour le mot de passe
            
            modalModifier.style.display = 'block';
        });
    });

    // Remplir le modal Supprimer Utilisateur avec l'ID de l'utilisateur
    document.querySelectorAll('.supprimer').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('id-utilisateur-supprimer').value = this.dataset.id;
            modalSupprimer.style.display = 'block';
        });
    });

    // Annuler la suppression en cliquant sur le bouton "Annuler"
    annulerSupprimer.onclick = function() {
        modalSupprimer.style.display = 'none';
    }
</script>

</body>
</html>
