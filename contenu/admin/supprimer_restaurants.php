<?php 
session_start();

/************** l'utilisateur ne peut pas accéder à sa page sans se connecter au préalable ***************/
if(!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../../connexion/connexion_user.php';
          </script>"); 
}

// Connexion à la base de données
require_once "../../omg_food_bd/bd_omg_food.php"; 

// Vérifier si l'ID du restaurant est passé en paramètre
if(isset($_POST['id'])) {
    $idRestaurant = (int)$_POST['id']; // Convertir en entier pour éviter les injections

    // Vérifier si le restaurant existe
    $sqlCheck = "SELECT ActifRestaurant FROM restaurants WHERE IdRestaurant = :id";
    $queryCheck = $connexion->prepare($sqlCheck);
    $queryCheck->bindParam(':id', $idRestaurant, PDO::PARAM_INT);
    $queryCheck->execute();
    
    // Récupérer le statut Actif du restaurant
    $statutRestaurant = $queryCheck->fetchColumn();
    
    if ($statutRestaurant !== false) {
        // Inverser le statut Actif
        $nouveauStatut = $statutRestaurant == 1 ? 0 : 1;
        
        // Mise à jour du statut du restaurant
        $sqlUpdateRestaurant = "UPDATE restaurants SET ActifRestaurant = :nouveauStatut WHERE IdRestaurant = :id";
        $queryUpdateRestaurant = $connexion->prepare($sqlUpdateRestaurant);
        $queryUpdateRestaurant->bindParam(':nouveauStatut', $nouveauStatut, PDO::PARAM_INT);
        $queryUpdateRestaurant->bindParam(':id', $idRestaurant, PDO::PARAM_INT);
        
        if ($queryUpdateRestaurant->execute()) {
            // Mise à jour du statut des utilisateurs associés au restaurant
            $sqlUpdateUtilisateurs = "
                UPDATE utilisateurs u
                INNER JOIN users_restaurants ur ON u.IdUtilisateur = ur.IdUtilisateur
                SET u.Actif = :nouveauStatut
                WHERE ur.IdRestaurant = :idRestaurant
            ";
            $queryUpdateUtilisateurs = $connexion->prepare($sqlUpdateUtilisateurs);
            $queryUpdateUtilisateurs->bindParam(':nouveauStatut', $nouveauStatut, PDO::PARAM_INT);
            $queryUpdateUtilisateurs->bindParam(':idRestaurant', $idRestaurant, PDO::PARAM_INT);

            if ($queryUpdateUtilisateurs->execute()) {
                // Mise à jour du statut des plats associés au restaurant
                   $sqlUpdatePlats = "
                       UPDATE plats
                       SET Actif = :nouveauStatut
                       WHERE IdRestaurant = :idRestaurant
                   ";
                   $queryUpdatePlats = $connexion->prepare($sqlUpdatePlats);
                   $queryUpdatePlats->bindParam(':nouveauStatut', $nouveauStatut, PDO::PARAM_INT);
                   $queryUpdatePlats->bindParam(':idRestaurant', $idRestaurant, PDO::PARAM_INT);
                   if ($queryUpdatePlats->execute()) {
                echo "<script>alert('Le statut du restaurant, de ses utilisateurs et de ses plats a été mis à jour avec succès.'); window.location.href='gestion_restaurant.php';</script>";
            } 
            else {
                echo "<script>alert('Erreur lors de la mise à jour du statut des plats.');</script>";
            } 
          }
            else {
                echo "<script>alert('Erreur lors de la mise à jour du statut des utilisateurs associés.'); window.location.href='gestion_restaurant.php';</script>";
            }
        } else {
            echo "<script>alert('Erreur lors de la mise à jour du restaurant.');window.location.href='gestion_restaurant.php';</script>";
        }
    } else {
        echo "<script>alert('Le restaurant n’existe pas.');window.location.href='gestion_restaurant.php';</script>";
    }
} else {
    echo "<script>alert('ID du restaurant manquant.'); window.location.href='gestion_restaurant.php';</script>";
}
?>
