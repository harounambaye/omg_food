<?php
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les livreurs ont accès à cette page
verifierAcces(['livreur']); //Fonction que j'ai créée pour vérifier les sessions

?>

<?php
require_once "../../omg_food_bd/bd_omg_food.php";

if (isset($_POST['idCommande']) && isset($_POST['status'])) {
    $idCommande = filter_var(strip_tags($_POST['idCommande']));
    $status = filter_var(strip_tags($_POST['status']));

    // Mise à jour du statut dans la table `livraisons`
    $sqlUpdateLivraisons = "UPDATE livraisons SET Statut = ? WHERE IdCommande = ?";
    $queryUpdateLivraisons = $connexion->prepare($sqlUpdateLivraisons);
    $queryUpdateLivraisons->execute(array($status, $idCommande));

    // Mise à jour du statut dans la table `commandes` uniquement si le statut est "livrée" ou "livraison annulée"
    $sqlUpdateCommandes = "UPDATE commandes SET Statut = ? WHERE IdCommande = ?";
    $queryUpdateCommandes = $connexion->prepare($sqlUpdateCommandes);
    $queryUpdateCommandes->execute(array($status, $idCommande));
    

    // Vérification de la mise à jour des statuts
    if ($queryUpdateLivraisons && $queryUpdateCommandes) 
    {
        if($status==="livrée")
           echo json_encode(['success' => 'Commande marquée comme livrée avec succès.']);
        else
           echo json_encode(['success' => 'Livraison annulée avec succès.']);

    } 
    else 
    {
        echo json_encode(['error' => 'Échec de la mise à jour du statut.']);
    }
}
?>

