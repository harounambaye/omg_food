<?php
session_start();

if(!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../../../connexion/connexion_user.php';
          </script>");
}

require_once "../../../omg_food_bd/bd_omg_food.php";

if (isset($_GET['id'])) {
    $IdLivreur = $_GET['id'];

    // Vérification si l'ID du livreur est bien fourni
    if (!empty($IdLivreur)) {
        // Vérifier si des enregistrements existent dans users_restaurants
        $sqlCheck = "SELECT COUNT(*) FROM users_restaurants WHERE IdUtilisateur = ?";
        $queryCheck = $connexion->prepare($sqlCheck);
        $queryCheck->execute([$IdLivreur]);
        $count = $queryCheck->fetchColumn();

        if ($count > 0) {
            echo "<script>alert('Impossible de supprimer ce livreur. Il est encore lié à des restaurants.');
                  window.location.href = 'livraison.php';
                  </script>";
        } else {
            // Si aucun lien, on supprime le livreur
            $sqlDeleteLivreur = "DELETE FROM utilisateurs WHERE IdUtilisateur = ? AND Role = 'livreur'";
            $queryDeleteLivreur = $connexion->prepare($sqlDeleteLivreur);
            $queryDeleteLivreur->execute([$IdLivreur]);

            echo "<script>alert('Le livreur a été supprimé avec succès.');
                  window.location.href = 'livraison.php';
                  </script>";
        }
    } else {
        echo "<script>alert('ID du livreur invalide.');
              window.location.href = 'livraison.php';
              </script>";
    }
} else {
    echo "<script>alert('Requête invalide.');
          window.location.href = 'livraison.php';
          </script>";
}
?>
