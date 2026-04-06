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


// Traitement des données envoyées via le formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifier que toutes les données nécessaires sont présentes
    if (!empty($_POST['id']) && !empty($_POST['nom']) && !empty($_POST['adresse']) && 
        !empty($_POST['telephone'])) {
        
        $id = (int)$_POST['id']; // Convertir en entier pour éviter les injections
        $nom = strip_tags(trim($_POST['nom']));
        $adresse = strip_tags(trim($_POST['adresse']));
        $telephone = strip_tags(trim($_POST['telephone']));
        //$horaireOuverture = strip_tags(trim($_POST['horaire_ouverture']));

        // Vérifier si le restaurant existe toujours
        $sqlCheck = "SELECT COUNT(*) FROM restaurants WHERE IdRestaurant = :id";
        $queryCheck = $connexion->prepare($sqlCheck);
        $queryCheck->bindParam(':id', $id, PDO::PARAM_INT);
        $queryCheck->execute();

        if ($queryCheck->fetchColumn() > 0) {
            // Mise à jour du restaurant
            $sqlUpdate = "UPDATE restaurants SET NomResto = :nom, Adresse = :adresse, Telephone = :telephone WHERE IdRestaurant = :id";
            $queryUpdate = $connexion->prepare($sqlUpdate);
            $queryUpdate->bindParam(':nom', $nom, PDO::PARAM_STR);
            $queryUpdate->bindParam(':adresse', $adresse, PDO::PARAM_STR);
            $queryUpdate->bindParam(':telephone', $telephone, PDO::PARAM_STR);
            //$queryUpdate->bindParam(':horaireOuverture', $horaireOuverture, PDO::PARAM_STR);
            $queryUpdate->bindParam(':id', $id, PDO::PARAM_INT);

            // Exécuter la mise à jour
            if ($queryUpdate->execute()) {
                echo "<script>alert('Restaurant modifié avec succès.'); window.location.href='gestion_restaurant.php';</script>";
            } else {
                echo "<script>alert('Erreur lors de la modification du restaurant.');</script>";
            }
        } else {
            echo "<script>alert('Le restaurant à modifier n’existe pas.');</script>";
        }
    } else {
        echo "<script>alert('Données manquantes ou invalides.');</script>";
    }
}
?>
