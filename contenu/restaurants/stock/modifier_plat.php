<?php
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifier le jeton CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf

    }
    
    // Vérification si tous les champs requis ne sont pas vides
    if (!empty($_POST['nomModifier']) && !empty($_POST['menuModifier']) && !empty($_POST['quantiteModifier']) && !empty($_POST['prixModifier']) && isset($_POST['idPlatModifier'])) {
        // Sécuriser les données
        $NomPlat = htmlspecialchars(strip_tags($_POST['nomModifier']));
        $Menu = htmlspecialchars(strip_tags($_POST['menuModifier']));
        $Description = !empty($_POST['descriptionModifier']) ? htmlspecialchars(strip_tags($_POST['descriptionModifier'])) : NULL;
        $Quantite = filter_var($_POST['quantiteModifier'], FILTER_VALIDATE_INT);
        $Prix = filter_var($_POST['prixModifier'], FILTER_VALIDATE_FLOAT);

        if ($Quantite === false || $Prix === false) {
            echo "Quantité ou prix invalide.";
            exit;
        }

        // Identifiants
        $IdPlat = htmlspecialchars(strip_tags($_POST['idPlatModifier']));
        $IdUtilisateur = $_SESSION['utilisateur']['Id'];

        // Validation de l'image (si l'utilisateur souhaite changer l'image)
        $nouveauNomImage = '';
        if (isset($_FILES['imageModifier']) && $_FILES['imageModifier']['error'] === 0) {
            $image = $_FILES['imageModifier'];
            $imageNom = basename($image['name']);
            $imageTmpNom = $image['tmp_name'];
            $imageSize = $image['size'];
            $imageErreur = $image['error'];
            $imageType = $image['type'];

            // Types autorisés
            $typesAutorises = ['image/jpeg', 'image/png', 'image/gif'];
            $tailleMax = 1 * 1024 * 1024; // Taille max de 1MB

            if ($imageErreur === 0 && in_array($imageType, $typesAutorises) && $imageSize <= $tailleMax) {
                $extension = pathinfo($imageNom, PATHINFO_EXTENSION);
                $nouveauNomImage = uniqid('image_', true) . '.' . $extension;

                $dossierCible = 'image_chargee/';
                if (!is_dir($dossierCible)) {
                    mkdir($dossierCible, 0755, true);
                }

                $cheminImage = $dossierCible . $nouveauNomImage;

                if (!move_uploaded_file($imageTmpNom, $cheminImage)) {
                    echo "Erreur lors du téléchargement de l'image.";
                    exit;
                }
            } else {
                echo "Erreur avec le fichier image.";
                exit;
            }
        }
    require_once "../../../omg_food_bd/bd_omg_food.php"; // Connexion à la base de données

        // Récupérer les valeurs actuelles de QuantiteInitiale et QuantiteRestante
$sqlFetch = "SELECT QuantiteInitiale, QuantiteRestante FROM plats WHERE IdPlat = :IdPlat AND IdUtilisateur = :IdUtilisateur";
$queryFetch = $connexion->prepare($sqlFetch);
$queryFetch->bindParam(':IdPlat', $IdPlat);
$queryFetch->bindParam(':IdUtilisateur', $IdUtilisateur);
$queryFetch->execute();
$result = $queryFetch->fetch();

$ancienneQuantite = $result['QuantiteInitiale'];
$ancienneQuantiteRestante = $result['QuantiteRestante'];

// Calculer la nouvelle QuantiteRestante
if ($ancienneQuantite === $ancienneQuantiteRestante) {
    // Aucun plat n'a été consommé, QuantiteRestante doit être égale à la nouvelle QuantiteInitiale
    $QuantiteRestante = $Quantite;
} else {
    // Calculer la quantité consommée et ajuster QuantiteRestante en fonction de la nouvelle QuantiteInitiale
    $quantiteConsommee = $ancienneQuantite - $ancienneQuantiteRestante;
    $QuantiteRestante = max(0, $Quantite - $quantiteConsommee);
}

// Requête SQL pour la modification avec mise à jour de QuantiteRestante
$sql = "UPDATE plats SET NomPlat = :NomPlat, QuantiteInitiale = :Quantite, QuantiteRestante = :QuantiteRestante, Prix = :Prix, Description = :Description, Menu = :Menu";
if (!empty($nouveauNomImage)) {
    $sql .= ", Photo = :Photo";
}   
$sql .= " WHERE IdPlat = :IdPlat AND IdUtilisateur = :IdUtilisateur";

$query = $connexion->prepare($sql);

// Liaison des paramètres
$query->bindParam(':NomPlat', $NomPlat);
$query->bindParam(':Menu', $Menu);
$query->bindParam(':Quantite', $Quantite);
$query->bindParam(':QuantiteRestante', $QuantiteRestante); // Nouvelle QuantiteRestante calculée
$query->bindParam(':Prix', $Prix);
$query->bindParam(':Description', $Description);
$query->bindParam(':IdPlat', $IdPlat);
$query->bindParam(':IdUtilisateur', $IdUtilisateur);
if (!empty($nouveauNomImage)) {
    $query->bindParam(':Photo', $cheminImage);
}


        // Exécution de la requête
        if ($query->execute()) {
            echo "<script>alert('Plat modifié avec succès !'); window.location.href='stock.php';</script>";
        } else {
            echo "Erreur lors de la modification du plat.";
        }
    } else {
        echo "Veuillez remplir tous les champs obligatoires.";
    }
} else {
    echo "Requête invalide.";
}
?>
