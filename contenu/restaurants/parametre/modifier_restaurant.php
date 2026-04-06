<?php 
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions


// Vérification que les données sont envoyées par POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification du token CSRF
    $csrfToken = $_POST['csrf_token'] ?? '';
    if ($csrfToken !== $_SESSION['csrf_token']) {
        // Message d'erreur clair
        gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf
    }
    // Récupération des données du formulaire
    $IdRestaurant = $_POST['IdRestaurant'];
    $NomResto = $_POST['NomResto'];
    $Adresse = $_POST['Adresse'];
    $HoraireOuverture = $_POST['HoraireOuverture'];
    $HoraireFermeture = $_POST['HoraireFermeture'];
    $Telephone = $_POST['Telephone'];

    // Vérification du numéro de téléphone
    if (!preg_match('/^[0-9]{9}$/', $Telephone)) {
        echo("<script>
                alert('Le numéro de téléphone doit comporter exactement 9 chiffres.');
                window.history.back();
              </script>");
        exit();
    }

    require_once "../../../omg_food_bd/bd_omg_food.php";

    // Préparation de la requête SQL pour la mise à jour
    $sql = "UPDATE restaurants SET NomResto = :NomResto, Adresse = :Adresse, 
            HoraireOuverture = :HoraireOuverture, HoraireFermeture = :HoraireFermeture, 
            Telephone = :Telephone WHERE IdRestaurant = :IdRestaurant";

    $query = $connexion->prepare($sql);
    
    // Liaison des paramètres
    $query->bindParam(':NomResto', $NomResto);
    $query->bindParam(':Adresse', $Adresse);
    $query->bindParam(':HoraireOuverture', $HoraireOuverture);
    $query->bindParam(':HoraireFermeture', $HoraireFermeture);
    $query->bindParam(':Telephone', $Telephone);
    $query->bindParam(':IdRestaurant', $IdRestaurant);

    // Exécution de la requête
    if ($query->execute()) {
        // Redirection vers la page de gestion avec un message de succès
        echo("<script>
                alert('Informations du restaurant mises à jour avec succès !');
                window.location.href='gestion_restaurant.php'; // Changez le nom de votre page de gestion si nécessaire
              </script>");
    } else {
        // Redirection vers la page de gestion avec un message d'erreur
        echo("<script>
                alert('Erreur lors de la mise à jour des informations du restaurant.');
                window.location.href='gestion_restaurant.php'; // Changez le nom de votre page de gestion si nécessaire
              </script>");
    }
} else {
    // Redirection si la méthode n'est pas POST
    header('Location: ../../../connexion/connexion_user.php');
    exit();
}
?>
