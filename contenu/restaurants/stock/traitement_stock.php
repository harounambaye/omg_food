<?php
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifier le jeton CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        // Message d'erreur clair
        gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf
    }
    

    // Vérification si tous les champs requis ne sont pas vides
    if (!empty($_POST['nomAjout']) && !empty($_POST['menu']) && !empty($_POST['quantiteAjout']) && !empty($_POST['prixAjout']) && isset($_FILES['imageAjout'])) {
        
        // Récupérer le nom du plat, et si c'est un nouveau plat, récupérer le nom saisi
        if ($_POST['nomAjout'] == 'ajouter_nouveau' && !empty($_POST['nouveauNomAjout'])) {
            $NomPlat = htmlspecialchars(strip_tags($_POST['nouveauNomAjout']));
        } else {
            $NomPlat = htmlspecialchars(strip_tags($_POST['nomAjout']));
        }

        // Récupérer et sécuriser le menu : BreakFast et Lunch
        $Menu = htmlspecialchars(strip_tags($_POST['menu']));
        // Récupérer et sécuriser la description
        $Description = !empty($_POST['Description']) ? htmlspecialchars(strip_tags($_POST['Description'])) : NULL;

        // Valider la quantité et le prix
        $Quantite = filter_var($_POST['quantiteAjout'], FILTER_VALIDATE_INT);
        $Prix = filter_var($_POST['prixAjout'], FILTER_VALIDATE_FLOAT);

        if ($Quantite === false || $Prix === false) {
            echo "Quantité ou prix invalide.";
            exit;
        }

        require_once "../../../omg_food_bd/bd_omg_food.php"; // Connexion à la base de données

        //IDENTIFIANT DU USER ET DU RESTO 
        $IdUtilisateur=$_SESSION['utilisateur']['Id'];
        $sql0 = ("SELECT * FROM users_restaurants WHERE IdUtilisateur=?");
        $query0 = $connexion->prepare($sql0);
        $query0->execute(array($IdUtilisateur));
        $result0 = $query0->fetch();
        if($result0)
            $IdResto = $result0['IdRestaurant'];

        // Validation de l'image
        $image = $_FILES['imageAjout'];
        $imageNom = $image['name'];
        $imageTmpNom = $image['tmp_name'];
        $imageSize = $image['size'];
        $imageErreur = $image['error'];
        $imageType = $image['type'];

        // Types autorisés
        $typesAutorises = ['image/jpeg', 'image/png', 'image/gif'];
        $tailleMax = 1 * 1024 * 1024; // Taille max de 1MB

        // Vérifier les erreurs d'upload, le type et la taille de l'image
        if ($imageErreur === 0) {
            if (in_array($imageType, $typesAutorises)) {
                if ($imageSize <= $tailleMax) {
                    // Générer un nom unique pour l'image
                    $extension = pathinfo($imageNom, PATHINFO_EXTENSION);
                    $nouveauNomImage = uniqid('image_', true) . '.' . $extension;

                    // Dossier de destination
                    $dossierCible = 'image_chargee/';
                    
                    // Créer le dossier s'il n'existe pas
                    if (!is_dir($dossierCible)) {
                        mkdir($dossierCible, 0755, true);
                    }

                    $cheminImage = $dossierCible . $nouveauNomImage;

                    // Déplacer l'image dans le dossier cible
                    if (move_uploaded_file($imageTmpNom, $cheminImage)) {
                        // Insertion sécurisée dans la base de données
                        $sql = "INSERT INTO plats (IdRestaurant, IdUtilisateur, NomPlat, QuantiteInitiale, QuantiteRestante, Prix, Description, Photo, Menu) 
                                VALUES (:IdRestaurant, :IdUtilisateur, :NomPlat, :QuantiteInitiale, :QuantiteRestante, :Prix, :Description, :Photo, :Menu)";
                        $query = $connexion->prepare($sql);

                        // Lier les paramètres pour éviter les injections SQL
                        $query->bindParam(':IdRestaurant', $IdResto);
                        $query->bindParam(':IdUtilisateur', $IdUtilisateur);
                        $query->bindParam(':NomPlat', $NomPlat);
                        $query->bindParam(':QuantiteInitiale', $Quantite);
                        $query->bindParam(':QuantiteRestante', $Quantite);
                        $query->bindParam(':Prix', $Prix);
                        $query->bindParam(':Description', $Description);
                        $query->bindParam(':Photo', $cheminImage);
                        $query->bindParam(':Menu', $Menu);

                        if ($query->execute()) {
                            echo "<script>alert('Plat ajouté avec succès !'); window.location.href='stock.php';</script>";
                        } else {
                            echo "Erreur lors de l'insertion du plat dans la base de données.";
                        }
                    } else {
                        echo "Erreur lors du téléchargement de l'image.";
                    }
                } else {
                    echo "L'image est trop volumineuse. Taille maximale autorisée : 1MB.";
                }
            } else {
                echo "Format d'image non autorisé. Seuls les formats JPEG, PNG, et GIF sont acceptés.";
            }
        } else {
            echo "Erreur lors du téléchargement de l'image.";
        }
    } else {
        echo "Veuillez remplir tous les champs obligatoires.";
    }
} else {
    echo "Requête invalide.";
}
?>
