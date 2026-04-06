<?php
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les livreurs ont accès à cette page
verifierAcces(['livreur']); //Fonction que j'ai créée pour vérifier les sessions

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

require_once "../../omg_food_bd/bd_omg_food.php";
$IdUtilisateur = $_SESSION['utilisateur']['Id'];

// Récupération du nom du livreur
$sql1 = "SELECT * FROM utilisateurs WHERE IdUtilisateur=?";
$query1 = $connexion->prepare($sql1);
$query1->execute(array($IdUtilisateur));
$result1 = $query1->fetch();
$User = $result1['Prenom'] . ' ' . $result1['Nom'];

// Récupération du nom du restaurant
$sql2 = "SELECT * FROM users_restaurants 
         JOIN restaurants ON users_restaurants.IdRestaurant=restaurants.IdRestaurant
         WHERE users_restaurants.IdUtilisateur=?";
$query2 = $connexion->prepare($sql2);
$query2->execute(array($IdUtilisateur));
$result2 = $query2->fetch();
$Nom_Resto = $result2['NomResto'] ?? 'Nom du Restaurant';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interface Livreur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    
    <div class="header">
        <h1 class="resto-nom"><?php echo $Nom_Resto . ' - ' . $User; ?></h1>
        <a href="../../connexion/transition_deconnexion.php" title="Déconnexion" class="logout-icon">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>

    <a href="../restaurants/livraison/consulter_livraison.php?id=<?php echo $IdUtilisateur;?>" class="styled-link">Consulter mes Livraisons</a>

    <h2>Commandes à Livrer</h2>

    <div class="container" id="orders-container">
        <!-- Les commandes seront chargées ici -->
        <h1 style="text-align:center">Chargement des commandes...</h1>
    </div>

    <script>
        // Fonction pour actualiser les commandes sans recharger la page
        function actualiserCommandes() {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'actualiser_livraisons.php', true);  // Appel de la page 'actualiser_livraisons.php'

            xhr.onload = function() {
                if (xhr.status === 200) {
                    const livraisons = JSON.parse(xhr.responseText);
                    const container = document.getElementById('orders-container');
                    container.innerHTML = ''; // Effacer les anciennes commandes

                    if (livraisons.length === 0) {
                        container.innerHTML = '<h1 style="text-align:center">Aucune commande à livrer</h1>';
                    } else {
                        livraisons.forEach(livraison => {
                            const orderCard = document.createElement('div');
                            orderCard.classList.add('order-card');
                            orderCard.id = 'commande-' + livraison.IdCommande;

                            orderCard.innerHTML = `
                                <div class="order-details">
                                    <div>
                                        <h3>Commande #${livraison.IdCommande}</h3>
                                        <h5>Plat: ${livraison.NomPlat}</h5>
                                        <p>Client : ${livraison.Prenom} ${livraison.Nom}</p>
                                        <p>Adresse : ${livraison.Localisation}</p>
                                        <p>Téléphone : ${livraison.Telephone}</p>
                                        <p>Montant : ${livraison.Cout_total} FCFA</p>
                                    </div>
                                    <div>
                                        <p>Date : ${livraison.Cree_le}</p>
                                        <p class="status" style="background-color: ${(livraison.Statut === 'en livraison') ? '#f39c12' : '#2ecc71'};">
                                            Statut : ${livraison.Statut}
                                        </p>
                                    </div>
                                    <div class="order-image">
                                        <img src="../restaurants/stock/${livraison.Photo}" alt="Image du plat">
                                    </div>
                                </div>
                                <div class="order-actions">
                                    <button class="complete" data-id="${livraison.IdCommande}">Marquer comme Livrée</button>
                                    <button class="cancel" data-id="${livraison.IdCommande}" style="float:right;">Annuler Livraison</button>
                                </div>
                            `;

                            container.appendChild(orderCard);

                            // Ajouter des gestionnaires d'événements pour chaque bouton
                            orderCard.querySelector('.complete').addEventListener('click', function() {
                                if (confirm('Confirmer la livraison ?')) {
                                    updateLivraisonStatus(livraison.IdCommande, 'livrée');
                                }
                            });

                            orderCard.querySelector('.cancel').addEventListener('click', function() {
                                if (confirm('Annuler cette livraison ?')) {
                                    updateLivraisonStatus(livraison.IdCommande, 'livraison annulée');
                                }
                            });
                        });
                    }
                }
            };

            xhr.send();
        }

        // Fonction pour mettre à jour le statut des livraisons
        function updateLivraisonStatus(idCommande, status) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'mise_a_jour_livraison.php', true);  // Appel de la page 'mise_a_jour_livraison.php'
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.send('idCommande=' + idCommande + '&status=' + status);

            xhr.onload = function() {
                const response = JSON.parse(xhr.responseText);

                if (xhr.status === 200 && response.success) {
                    alert(response.success);
                    document.getElementById('commande-' + idCommande).remove();  // Supprime la commande livrée/annulée de l'interface
                } else if (response.error) {
                    alert(response.error);  // Afficher le message d'erreur
                }
            };
        }

        // Actualiser les commandes toutes les 5 secondes
        setInterval(actualiserCommandes, 5000);

        // Charger les commandes dès le chargement de la page
        actualiserCommandes();
    </script>
</body>
</html>
<style>
    body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 100vh;
}

.header {
    display: flex; /* Utiliser flexbox pour le conteneur de l'en-tête */
    justify-content: space-between; /* Espacement entre les éléments */
    align-items: center; /* Centrer verticalement */
    width: 100%; /* Prendre toute la largeur */
    padding: 0 20px; /* Espacement horizontal */
}

.resto-nom {
    font-size: 24px; /* Taille de police pour le nom du restaurant */
    color: #333; /* Couleur du texte */
    margin: 0; /* Supprimer la marge par défaut */
}

.logout-icon {
    font-size: 20px; /* Taille de l'icône */
    color: #333; /* Couleur de l'icône */
    padding: 10px; /* Espacement autour de l'icône */
    border-radius: 50%; /* Pour un effet circulaire */
}

@media (max-width: 768px) {
    .resto-nom {
        font-size: 20px; /* Réduire la taille sur petits écrans */
    }

    .logout-icon {
        font-size: 18px; /* Réduire la taille de l'icône sur petits écrans */
    }
}




.styled-link {
    text-decoration: none; /* Enlève le soulignement */
    color: #fff; /* Couleur du texte en blanc */
    background-color: #3498db; /* Couleur de fond */
    padding: 10px 15px; /* Ajoute de l'espace autour du texte */
    border-radius: 5px; /* Arrondit les coins */
    font-weight: bold; /* Met le texte en gras */
    transition: background-color 0.3s, transform 0.3s; /* Transition pour la couleur de fond et la transformation */
}

.styled-link:hover {
    background-color: #2980b9; /* Couleur de fond au survol */
    transform: scale(1.05); /* Légère augmentation de la taille au survol */
}




.container {
    width: 80%;
    max-width: 1000px;
    margin-top: 20px;
}

.order-card {
    background: #fff;
    margin-bottom: 20px;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.order-details {
    display: flex;
    justify-content: space-between;
    width: 70%;
}

.order-image img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 10px;
}

.order-actions {
    display: flex;
    flex-direction: column;
}

.order-actions button {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-bottom: 10px;
}

.complete {
    background-color: #28a745;
    color: white;
}

.complete:hover {
    background: #3498db;
    transition: 0.5s;
    opacity: 0.8;
}

.cancel:hover {
    background: #3498db;
    transition: 0.5s;
    opacity: 0.8;
}

.cancel {
    background-color: #dc3545;
    color: white;
    margin-top: 20%;
}

.status {
    padding: 5px 10px;
    border-radius: 5px;
    color: white;
    font-weight: bold;
}

/* Styles responsive */
@media (max-width: 768px) {
    .container {
        width: 95%;
    }

    .order-card {
        flex-direction: column;
        align-items: flex-start;
    }

    .order-details {
        flex-direction: column;
        width: 100%;
    }

    .order-actions {
        flex-direction: row;
        justify-content: space-between;
        width: 100%;
        margin-top: 10px;
    }

    .order-actions button {
        width: 48%;
        margin-bottom: 0;
    }

    .logout-icon {
        top: 10px;
        right: 10px;
    }

    .user-nom {
        top: 10px;
        right: 60px;
    }
}

@media (max-width: 480px) {
    .icone-precedent {
        margin-left: 0;
        padding: 5px 10px;
    }

    .order-image img {
        width: 80px;
        height: 80px;
    }

    .order-actions button {
        width: 100%;
        margin-bottom: 5px;
    }

    .logout-icon {
        font-size: 18px;
        top: 5px;
        right: 5px;
    }

    .user-nom {
        top: 5px;
        right: 40px;
    }
}

</style>
