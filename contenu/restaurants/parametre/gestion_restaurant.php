<?php 
require_once "../../../verifications/verifier_session.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions


require_once "../../../omg_food_bd/bd_omg_food.php";

$IdUtilisateur = $_SESSION['utilisateur']['Id'];
$User = $_SESSION['utilisateur']['Prenom'] . ' ' . $_SESSION['utilisateur']['Nom'];

/********* Récupération des informations du restaurant *********/
$sql = "SELECT r.IdRestaurant, r.NomResto, r.Adresse, r.HoraireOuverture, r.HoraireFermeture, r.Telephone FROM restaurants r 
        JOIN users_restaurants ur ON ur.IdRestaurant = r.IdRestaurant 
        WHERE ur.IdUtilisateur = :IdUtilisateur";
$query = $connexion->prepare($sql);
$query->bindParam(':IdUtilisateur', $IdUtilisateur);
$query->execute();
$restaurant = $query->fetch(PDO::FETCH_ASSOC);

if (!$restaurant) {
    echo "<p>Aucune information sur le restaurant trouvée.</p>";
    exit();
}

$IdResto = $restaurant['IdRestaurant'];
$NomResto = $restaurant['NomResto'];
$Adresse = $restaurant['Adresse'];
$HoraireOuverture = $restaurant['HoraireOuverture'];
$HoraireFermeture = $restaurant['HoraireFermeture'];
$Telephone = $restaurant['Telephone'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f6fa;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #2f3640;
            color: white;
        }
        .header .user-info {
            font-size: 18px;
        }
        .header .logout {
            font-size: 18px;
            color: #fbc531;
            text-decoration: none;
            transition: color 0.3s;
        }
        .header .logout:hover {
            color: #ffdd59;
        }
        .container {
            margin-top: 20px;
        }
        .card {
            padding: 20px;
            border: none;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            transition: transform 0.3s ease-in-out, background-color 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            background-color: #f1f2f6;
        }
        .btn-primary {
            background-color: #0097e6;
            border: none;
            transition: background-color 0.3s ease-in-out;
        }
        .btn-primary:hover {
            background-color: #00a8ff;
        }
        .modal.fade .modal-dialog {
            transform: translateY(-50%);
            transition: transform 0.3s ease-in-out;
        }
        .modal.show .modal-dialog {
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <!-- Header avec le nom du restaurant, du user et icône déconnexion -->
    <div class="header">
        <div class="user-info">
            <strong><?php echo $NomResto; ?></strong> - Géré par : <?php echo $User; ?>
        </div>
        <a href="../../../connexion/deconnexion.php" class="logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>

    <!-- Contenu principal -->
    <div class="container">
        <div class="card">
            <h3 class="card-title">Détails du Restaurant</h3>
            <p><strong>Nom :</strong> <?php echo htmlspecialchars($NomResto); ?></p>
            <p><strong>Adresse :</strong> <?php echo htmlspecialchars($Adresse); ?></p>
            <p><strong>Ouverture :</strong> <?php echo htmlspecialchars($HoraireOuverture); ?></p>
            <p><strong>Fermeture :</strong> <?php echo htmlspecialchars($HoraireFermeture); ?></p>
            <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($Telephone); ?></p>
            <button class="btn btn-primary" data-toggle="modal" data-target="#modifierModal">Modifier les informations</button>
        </div>
    </div>

    <!-- Modal pour modifier les informations du restaurant -->
    <div class="modal fade" id="modifierModal" tabindex="-1" role="dialog" aria-labelledby="modifierModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modifierModalLabel">Modifier les informations du Restaurant</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="modifier_restaurant.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="form-group">
                            <label for="NomResto">Nom du Restaurant</label>
                            <input type="text" class="form-control" id="NomResto" name="NomResto" value="<?php echo htmlspecialchars($NomResto); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="Adresse">Adresse</label>
                            <input type="text" class="form-control" id="Adresse" name="Adresse" value="<?php echo htmlspecialchars($Adresse); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="HoraireOuverture">Ouverture</label>
                            <input type="time" step="30" class="form-control" id="HoraireOuverture" name="HoraireOuverture" value="<?php echo htmlspecialchars($HoraireOuverture); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="HoraireFermeture">Fermeture</label>
                            <input type="time" step="30" class="form-control" id="HoraireFermeture" name="HoraireFermeture" value="<?php echo htmlspecialchars($HoraireFermeture); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="Telephone">Téléphone</label>
                            <input type="text" class="form-control" id="Telephone" name="Telephone" value="<?php echo htmlspecialchars($Telephone); ?>" required>
                        </div>
                        <input type="hidden" name="IdRestaurant" value="<?php echo $IdResto; ?>">
                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
