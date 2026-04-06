<?php 
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les clients ont accès à cette page
verifierAcces(['client']);

// Vérifier si un ID de plat est fourni et qu'il n'est pas vide
if (isset($_GET['id']) && !empty($_GET['id'])) {
    // Récupérer l'ID du plat depuis l'URL
    $IdPlat = filter_var($_GET['id'], FILTER_VALIDATE_INT); // Convertir et valider l'ID
    $IdUtilisateur = $_SESSION['utilisateur']['Id']; // Récupérer l'ID de l'utilisateur connecté

    if ($IdPlat === false) {
        // Dans le cas où l'ID n'est pas valide
        gererErreurCSRF();
        exit;
    }

    require_once "../../omg_food_bd/bd_omg_food.php";

    // Vérifier que le plat appartient bien à l'utilisateur connecté
    $sqlCheck = ("SELECT IdPlat FROM panier WHERE IdPlat = :IdPlat AND IdUtilisateur = :IdUtilisateur");
    $queryCheck = $connexion->prepare($sqlCheck);
    $queryCheck->bindParam(':IdPlat', $IdPlat, PDO::PARAM_INT);
    $queryCheck->bindParam(':IdUtilisateur', $IdUtilisateur, PDO::PARAM_INT);
    $queryCheck->execute();

    // Si le plat appartient à l'utilisateur, procéder à la suppression
    if ($queryCheck->rowCount() > 0) {
        $sqlDelete = ("DELETE FROM panier WHERE IdPlat = :IdPlat AND IdUtilisateur = :IdUtilisateur"); 
        $queryDelete = $connexion->prepare($sqlDelete);
        $queryDelete->bindParam(':IdPlat', $IdPlat, PDO::PARAM_INT);
        $queryDelete->bindParam(':IdUtilisateur', $IdUtilisateur, PDO::PARAM_INT);

        if ($queryDelete->execute()) {
            // Redirection avec un message de succès si la suppression a été effectuée
            $_SESSION['message'] = "Le plat a été supprimé du panier avec succès.";
            header("Location: panier_client.php");
            exit;
        } else {
            // Message d'erreur si la suppression a échoué
            $_SESSION['message'] = "Erreur : le plat n'a pas pu être supprimé du panier.";
            header("Location: panier_client.php");
            exit;
        }
    } else {
        // Message d'erreur si le plat n'appartient pas à l'utilisateur
        $_SESSION['message'] = "Erreur : vous ne pouvez pas supprimer ce plat du panier.";
        header("Location: panier_client.php");
        exit;
    }
} else {
    // Redirige vers la page panier si l'ID du plat n'est pas fourni
    header("Location: panier_client.php");
    exit;
}
?>
