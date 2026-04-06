<?php 
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions


require_once "../../../omg_food_bd/bd_omg_food.php";

$IdUtilisateur = $_SESSION['utilisateur']['Id'];

/********* JE RECUPERE LES INFOS DU RESTO AU QUEL LE USER APPARTIENT *********/
$sql = ("SELECT IdRestaurant FROM users_restaurants WHERE IdUtilisateur=?");
$query = $connexion->prepare($sql);
$query->execute(array($IdUtilisateur));
$result = $query->fetch();
if($result) {
    $IdResto = $result['IdRestaurant']; // Je récupère l'ID du restaurant
}

/********* JE RECUPERE LES NOMS DES PLATS EXISTANTS **********/
$sql0 = ("SELECT * FROM plats WHERE IdRestaurant=? AND Actif=1");
$query0 = $connexion->prepare($sql0);
$query0->execute(array($IdResto));
$plats = $query0->fetchAll(PDO::FETCH_ASSOC);
?>

<!----------JE RECUPERE LE PLAT SELECTIONNE ET JE L'INSERE DANS LA BASE------------>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification du token CSRF
    $csrfToken = $_POST['csrf_token'] ?? '';
    if ($csrfToken !== $_SESSION['csrf_token']) {
        // Message d'erreur clair
        gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf
    }
if (isset($_POST['id'], $_POST['quantite']) && !empty($_POST['id']) && !empty($_POST['quantite'])) {
    // Je Récupére l'ID du plat depuis l'URL
    $IdPlat = filter_var($_POST['id'], FILTER_VALIDATE_INT); // Convertir et valider l'ID
    $Quantite = filter_var($_POST['quantite'], FILTER_VALIDATE_INT); // Convertir et valider l'ID

    if ($IdPlat === false && $Quantite===false) {
        // Dans le cas où l'ID n'est pas valide
        header("Location: commande_surplace.php"); // Je Redirige vers la même page
        exit;   
    }

    /********* JE RECUPERE LE PLAT CLIQUé **********/
    $sql1 = ("SELECT Prix FROM plats WHERE IdPlat=?");
    $query1 = $connexion->prepare($sql1);
    $query1->execute(array($IdPlat));
    $plat1 = $query1->fetch(PDO::FETCH_ASSOC);
    if(!$plat1) {
        echo("Aucun prix à afficher");
        exit();
    }

    $Cout_total=$Quantite*$plat1['Prix']; //SANS FRAIS (COMMANDE SUR PLACE)
    $Paiement="effectue";  //DIRECTEMENT PAYER (COMMANDE SUR PLACE)
    $Statut="récupérée";  //DIRECTEMENT ACCEPTE (COMMANDE SUR PLACE)

    // INSERTION DANS LA BASE DE DONNÉES DES COMMANDES
    $sql = "INSERT INTO commandes (IdUtilisateur, IdRestaurant, IdPlat, Quantite, Statut, Cout_total, Paiement, IdAgentValidation) 
            VALUES (:IdUtilisateur, :IdRestaurant, :IdPlat, :Quantite, :Statut, :Cout_total, :Paiement, :IdAgentValidation)";
    $query = $connexion->prepare($sql);

    $query->bindParam(':IdUtilisateur', $IdUtilisateur);
    $query->bindParam(':IdRestaurant', $IdResto);
    $query->bindParam(':IdPlat', $IdPlat);
    $query->bindParam(':Quantite', $Quantite);
    $query->bindParam(':Statut', $Statut);
    $query->bindParam(':Cout_total', $Cout_total);
    $query->bindParam(':Paiement', $Paiement);
    $query->bindParam(':IdAgentValidation', $IdUtilisateur);

    $query->execute();

    if ($query) {
    // Mise à jour de la QuantiteRestante dans la table plats
    $sql_update = "UPDATE plats SET QuantiteRestante = QuantiteRestante - :Quantite 
                   WHERE IdPlat = :IdPlat";
    $query_update = $connexion->prepare($sql_update);
    $query_update->bindParam(':Quantite', $Quantite);
    $query_update->bindParam(':IdPlat', $IdPlat);

    // Exécution de la mise à jour et vérification du succès
    if ($query_update->execute()) {
    // Affichage du message de succès si l'insertion et la mise à jour réussissent
    echo '<div id="success-message" class="alert alert-success">La commande a bien été validée</div>';
    echo '<script>
            setTimeout(function() {
                document.getElementById("success-message").style.display = "none";
                window.location.href = "commande_surplace.php";
            }, 2000); // Disparition après 5 secondes
          </script>';
    } else {
    // Affichage d'un message d'erreur en cas d'échec de la mise à jour
    echo '<div class="alert alert-danger">Erreur lors de la mise à jour de la quantité du plat.</div>';
    }
    } else {
    // Affichage d'un message d'erreur en cas d'échec de l'insertion
    echo '<div class="alert alert-danger">Erreur lors de la validation de la commande.</div>';
    }
}
else
{
    header("Location: commande.php");
}
}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Plats</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <a href="commande.php" class="icone-precedent">
       <i class="fas fa-arrow-left"></i>
       Précédent
    </a>
    <div class="container">

        <h1 class="my-4">Menu des Plats</h1>

        <!-- Barre de recherche -->
        <input type="text" id="recherche" class="form-control" placeholder="Rechercher un plat..."></br>

        <div class="row" id="container-plats">
            <!-- LISTE DES PLATS -->
            <?php foreach ($plats as $plat): 
                if($plat['QuantiteRestante'] == 0) 
                {
                    $stock = "Épuisé";
                    $classStock = "epuise"; // Classe pour épuisé
                    $confirm="commande_surplace.php";
                } 
                else 
                {
                    $stock = "En Stock";
                    $classStock = "en-stock"; // Classe pour en stock
                    $confirm="#";
                }
            ?>
            <div class="col-md-3">
                <div class="carte">
                    <a href="<?php echo $confirm; ?>" onclick="addToOrder(<?php echo $plat['IdPlat']; ?>)">
                        <img src="../stock/<?php echo $plat['Photo']; ?>" class="carte-img-top" alt="Plat 1">
                    </a>

                    <div class="carte-body">
                        <h5 class="carte-title"><?php echo $plat['NomPlat']; ?></h5>
                        <p class="carte-text"><?php echo $plat['Prix']; ?> FCFA</p>
                        <span class="indicateur-stock <?php echo $classStock; ?>"><?php echo $stock; ?></span>
                        <div class="quantity-selector">
                            <button class="btn btn-primary" onclick="updateQuantity(-1, <?php echo $plat['IdPlat']; ?>)">-</button>
                            <input type="text" id="quantity-<?php echo $plat['IdPlat']; ?>" value="1" readonly style="width: 30px; text-align: center;">
                            <button class="btn btn-primary" onclick="updateQuantity(1, <?php echo $plat['IdPlat']; ?>)">+</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Formulaire caché pour envoi POST -->
    <form id="addToOrderForm" action="commande_surplace.php" method="POST" style="display: none;">
        <input type="hidden" name="id" id="hiddenId">
        <input type="hidden" name="quantite" id="hiddenQuantity">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    </form>

    <!-- Modal de Confirmation -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body text-center">
                    Êtes-vous sûr de vouloir ajouter ce plat à votre commande ?
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="confirmAdd">Confirmer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        let selectedId;
        let selectedQuantity;

        // Fonction de recherche
        document.getElementById('recherche').addEventListener('input', function() {
            const requete = this.value.toLowerCase();
            const plats = document.querySelectorAll('.carte');
            plats.forEach(plat => {
                const titre = plat.querySelector('.carte-title').textContent.toLowerCase();
                plat.style.display = titre.includes(requete) ? 'block' : 'none';
            });
        });

        // Mise à jour de la quantité
        function updateQuantity(change, id) {
            const quantityInput = document.getElementById('quantity-' + id);
            let currentValue = parseInt(quantityInput.value);
            currentValue += change;
            if (currentValue < 1) currentValue = 1; // Ne pas descendre en dessous de 1
            quantityInput.value = currentValue;
        }
        
        // Fonction pour afficher le modal de confirmation
        function addToOrder(id) {
            const quantityInput = document.getElementById('quantity-' + id);
            selectedId = id; // Stocker l'ID sélectionné
            selectedQuantity = quantityInput.value; // Stocker la quantité sélectionnée

            // Afficher le modal
            $('#confirmationModal').modal('show');
        }

        // Fonction pour exécuter l'ajout de commande via POST
        document.getElementById('confirmAdd').onclick = function() {
            // Remplir le formulaire caché
            document.getElementById('hiddenId').value = selectedId;
            document.getElementById('hiddenQuantity').value = selectedQuantity;

            // Soumettre le formulaire
            document.getElementById('addToOrderForm').submit();
        };
    </script>
</body>
</html>


<style>
    .indicateur-stock {
        display: inline-block;
        padding: 3px 5px;
        border-radius: 5px;
        color: white;
        font-weight: bold;
        margin-left: 70%;
        font-size: 15px;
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
    .en-stock {
        background-color: green;
    }
    .epuise {
        background-color: red;
    }
    .carte {
        margin: 5px; /* Diminuer l'espace entre les plats */
        border:solid 2px wheat;
        border-radius: 5px; 
    }
    img {
        width: 100%;
        height: 90px;
        object-fit: cover;
        border-radius: 5px;
    }
    .quantity-selector {
        margin-top: 10px;
        padding:15px;
    }

    
</style>

<style>
    /* Style pour le message de succès */
    #success-message {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000; /* S'assurer que le message soit au-dessus d'autres éléments */
        padding: 10px 20px;
        border-radius: 5px;
        background-color: #28a745; /* Couleur verte */
        color: white;
        font-weight: bold;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }
</style>
