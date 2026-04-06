<?php 
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions


require_once "../../../omg_food_bd/bd_omg_food.php";

$IdUtilisateur = $_SESSION['utilisateur']['Id'];
?>

<?php
//---------- Je récupère la commande sélectionnée ------------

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


    // Vérification si la requête est AJAX
    if (isset($_GET['rechercher']) && !empty($_GET['rechercher'])) {
        $requete = htmlspecialchars($_GET['rechercher']); // Protection contre les XSS

        // Rechercher les commandes par numéro de téléphone ou ID de commande appartenant à ce restaurant
        $sql = "SELECT c.IdCommande, p.NomPlat, c.Quantite, u.Telephone, u.Prenom, u.Nom, c.Cree_le, p.Prix, p.Photo, c.Statut 
                FROM commandes c
                JOIN plats p ON c.IdPlat = p.IdPlat
                JOIN utilisateurs u ON c.IdUtilisateur = u.IdUtilisateur
                WHERE c.IdRestaurant = ? AND (u.Telephone LIKE ? OR c.IdCommande LIKE ?)";
        $query = $connexion->prepare($sql);
        $query->execute([$IdRestaurant, "%$requete%", "%$requete%"]);
        $commandes = $query->fetchAll(PDO::FETCH_ASSOC);

        if ($commandes) {
            foreach ($commandes as $commande) {
                echo '<div class="carte-commande" id="commande-' . htmlspecialchars($commande['IdCommande']) . '">';
                echo '<img src="../stock/'.htmlspecialchars($commande['Photo']).'" alt="' . htmlspecialchars($commande['NomPlat']) . '">';
                echo '<div class="details-commande">';
                echo '<p><strong>Commande :</strong> #' . htmlspecialchars($commande['IdCommande']).htmlspecialchars($commande['Prenom'])[0].htmlspecialchars($commande['Nom'])[0] . '</p>';
                echo '<p><strong>Client :</strong> ' . htmlspecialchars($commande['Prenom']).' '.htmlspecialchars($commande['Nom']) . '</p>';
                echo '<p><strong>Plat :</strong> ' . htmlspecialchars($commande['NomPlat']) . '</p>';
                echo '<p><strong>Quantité :</strong> ' . htmlspecialchars($commande['Quantite']) . '</p>';
                echo '<p><strong>Téléphone :</strong> ' . htmlspecialchars($commande['Telephone']) . '</p>';
                echo '<p><strong>Date :</strong> ' . htmlspecialchars($commande['Cree_le']) . '</p>';
                echo '<p><strong>Statut :</strong><span style=background-color:wheat;border-radius:3px;> ' . htmlspecialchars($commande['Statut']) . '</span></p>';
                echo '</div>';
                if ($commande['Statut'] == 'prête') {
                    echo '<button class="btn-recuperee" onclick="marquerCommeRecuperee(' . htmlspecialchars($commande['IdCommande']) . ')">Récupérée</button>';
                }
                echo '</div>';
            }
        } else {
            echo "<p>Aucune commande trouvée</p>";
        }
        
        // Ne renvoie que les résultats pour une requête AJAX
        if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
            exit(); // Arrête l'exécution pour éviter le rendu HTML complet
        }
    }

    // Mise à jour du statut à "récupérée"
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['idCommande']) && isset($_POST['nouveauStatut'])) {
        $idCommande = filter_var($_POST['idCommande'], FILTER_VALIDATE_INT);
        $nouveauStatut = filter_var($_POST['nouveauStatut'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if ($idCommande && $nouveauStatut) {
            // Mise à jour du statut de la commande
            $sql = "UPDATE commandes SET Statut = ? WHERE IdCommande = ? AND IdRestaurant = ?";
            $query = $connexion->prepare($sql);
            if ($query->execute([$nouveauStatut, $idCommande, $IdRestaurant])) {
                echo "success"; // Envoie une réponse simple
            } else {
                echo "error"; // Envoie une réponse d'erreur
            }
        } else {
            echo "Paramètres invalides.";
        }
        exit(); // Arrête l'exécution pour que la page ne soit pas rechargée
    }

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes du Restaurant</title> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>
    <a href="commande.php" class="icone-precedent">
       <i class="fas fa-arrow-left"></i>
       Précédent
    </a>
    <div class="conteneur">
        <div class="barre-recherche">
            <input type="text" id="recherche-commande" placeholder="Rechercher par téléphone ou numéro de commande...">
        </div>
        <div class="liste-commandes" id="liste-commandes">
            <!-- Les commandes apparaîtront ici dynamiquement -->
        </div>
    </div>

    <script>
        // Recherche en temps réel
        document.getElementById('recherche-commande').addEventListener('input', function() {
            let requete = this.value;

            // Vérification si la requête est vide ou contient des caractères invalides
            if (requete.trim() === "" || /[^\w\s]/.test(requete)) {
                document.getElementById('liste-commandes').innerHTML = ""; // Efface la liste des commandes affichées
                return; // Ne pas continuer si la requête est vide ou invalide
            }

            let xhr = new XMLHttpRequest();
            xhr.open('GET', '?rechercher=' + encodeURIComponent(requete) + '&id=<?php echo $IdRestaurant; ?>&ajax=1', true);
            xhr.onload = function() {
                if (this.status === 200) {
                    // Remplace le contenu de la liste des commandes par la réponse AJAX
                    document.getElementById('liste-commandes').innerHTML = this.responseText;
                }
            };
            xhr.send();
        });

        // Fonction pour marquer une commande comme récupérée
        function marquerCommeRecuperee(idCommande) {
            let xhr = new XMLHttpRequest();
            xhr.open('POST', '', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (this.status === 200) {
                    // Vérifie si la mise à jour a réussi
                    if (this.responseText.trim() === "success") {
                        // Masque l'élément après la mise à jour réussie
                        document.getElementById('commande-' + idCommande).style.display = 'none';
                    } else {
                        alert("Erreur lors de la mise à jour : " + this.responseText);
                    }
                }
            };
            xhr.send('idCommande=' + idCommande + '&nouveauStatut=recuperee');
        }
    </script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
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
}

.icone-precedent i {
    margin-right: 8px;
    font-size: 18px;
}

.icone-precedent:hover {
    background: #2980b9;
}
        .conteneur {
            width: 80%;
            margin: auto;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .barre-recherche {
            margin-bottom: 20px;
        }
        #recherche-commande {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .liste-commandes {
            display: flex;
            flex-direction: column;
        }
        .carte-commande {
            background: #f9f9f9;
            margin: 10px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }
        .carte-commande img {
            width: 100px;
            height: auto;
            margin-right: 15px;
        }
        .details-commande {
            flex-grow: 1;
        }
        .btn-recuperee {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-recuperee:hover {
            background: #45a049;
        }
    </style>
</body>
</html>
        