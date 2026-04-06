<!DOCTYPE html>
<?php 
    session_start();
    
    if(isset($_SESSION['utilisateur']['Id']))  //S'il ya une session ouverte, on pourras se déconnecter
      {
          // 1. Supprimer toutes les données spécifiques de l'utilisateur dans la session
          unset($_SESSION['utilisateur']);  // Suppression de l'utilisateur
          unset($_SESSION['csrf_token']);   // Suppression du token CSRF ou autres tokens
          // 2. Supprimer toutes les variables de session
          session_unset();  // Supprime toutes les variables de session

          // 3. Détruire la session
          session_destroy();  // Détruit la session
         
          // 4. Rediriger l'utilisateur vers la page de connexion ou une autre page après la déconnexion
          header('location:../contenu/index.php');

          exit();  // Terminer le script après la redirection
      }
    else
      {
          header('location:../contenu/index.php'); // il n'y a pas de session, on retourne à la page de connexion
          exit;
      }

?>