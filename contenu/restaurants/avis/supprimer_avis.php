<?php
require_once "../../../verifications/verifier_session.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions


require_once "../../../omg_food_bd/bd_omg_food.php";


// Vérifier si l'ID de l'avis est passé dans l'URL
if (isset($_GET['id'])) {
    $idAvis = filter_var(strip_tags($_GET['id']), FILTER_VALIDATE_INT);

    // Vérifier si l'ID est valide
    if ($idAvis !== false) {
        // Requête de suppression de l'avis
        $sql = "DELETE FROM avis WHERE IdAvis = :idAvis";
        $query = $connexion->prepare($sql);
        $query->bindParam(':idAvis', $idAvis);

        // Exécuter la requête
        if ($query->execute()) {
            // Rediriger après la suppression
            header("Location:consulter_avis.php");
            exit();
        } else {
            echo "Erreur lors de la suppression de l'avis.";
        }
    } else {
        echo "ID d'avis invalide.";
    }
} else {
    echo "Aucun ID d'avis fourni.";
}
?>
