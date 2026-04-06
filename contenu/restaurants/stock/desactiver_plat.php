<?php
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions


// Vérifier la méthode de requête
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifier le jeton CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf
    }

    // Vérification si l'ID du plat est fourni
    if (!empty($_POST['idPlat'])) {
        // Récupérer l'ID du plat
        $IdPlat = htmlspecialchars(strip_tags($_POST['idPlat']));
        $statutPlat = htmlspecialchars(strip_tags($_POST['statutPlat']));
        
        $statutPlat=intval($statutPlat);
        if($statutPlat==0)
        {
            $statut=0;
        }
        else
        {
            $statut=1;
        }


        $IdUtilisateur = $_SESSION['utilisateur']['Id'];
        
        require_once "../../../omg_food_bd/bd_omg_food.php"; // Connexion à la base de données

        // Requête SQL pour la suppression
        $sql = "UPDATE plats SET Actif =:Actif WHERE IdPlat = :IdPlat AND IdUtilisateur = :IdUtilisateur";
        $query = $connexion->prepare($sql);

        // Liaison des paramètres
        $query->bindParam(':IdPlat', $IdPlat);
        $query->bindParam(':IdUtilisateur', $IdUtilisateur);
        $query->bindParam(':Actif', $statut);

        // Exécution de la requête
        if ($query->execute()) {
            echo "<script>alert('Plat mise à jour avec succès !'); window.location.href='stock.php';</script>";
        } else {
            echo "Erreur lors de la désactivation ou de l'activation du plat.";
        }
    } else {
        // Si l'ID du plat n'est pas reçu, afficher un message d'erreur
        echo "ID du plat manquant.";
    }
} else {
    echo "Requête invalide.";
}

?>