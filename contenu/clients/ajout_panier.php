<?php 
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les clients ont accès à cette page
verifierAcces(['client']);

//************** l'utilisateur ne peut pas accéder à sa page sans se connecter au préalable ***************/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
      gererErreurCSRF();
      exit;
  }

  $IdPlat = filter_var($_POST['id'], FILTER_VALIDATE_INT);
  if ($IdPlat === false) {
      header("Location: ../index.php");
      exit;
  }

    require_once "../../omg_food_bd/bd_omg_food.php";

    $IdUtilisateur = $_SESSION['utilisateur']['Id'];
    $Nom=$_SESSION['utilisateur']['Nom'];
    $Prenom=$_SESSION['utilisateur']['Prenom']; 
    
    // Vérification si le plat est déjà dans le panier
    $sql_check = "SELECT COUNT(*) FROM panier WHERE IdUtilisateur = :IdUtilisateur AND IdPlat = :IdPlat";
    $query_check = $connexion->prepare($sql_check);
    $query_check->bindParam(':IdUtilisateur', $IdUtilisateur);
    $query_check->bindParam(':IdPlat', $IdPlat);
    $query_check->execute();
    $platExiste = $query_check->fetchColumn();

    if ($platExiste > 0) {
        // Le plat est déjà dans le panier, afficher une alerte et rediriger
        echo "<script>alert('Le plat est déjà dans le panier.'); window.location.href = '../index.php';</script>";
        exit;
    }

    // Ajouter le plat au panier
    $sql = "INSERT INTO panier (IdUtilisateur, IdPlat) VALUES (:IdUtilisateur, :IdPlat)";
    $query = $connexion->prepare($sql);
    $query->bindParam(':IdUtilisateur', $IdUtilisateur);
    $query->bindParam(':IdPlat', $IdPlat);

    if ($query->execute()) { ?>
      <!DOCTYPE html>
      <html lang="fr">
      <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Confirmation d'Ajout au Panier</title>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
          <style>
              /* Style global */
              body {
                  font-family: Arial, sans-serif;
                  margin: 0;
                  padding: 0;
                  background-color: #e6f7e6; /* Fond vert clair */
                  display: flex;
                  justify-content: center;
                  align-items: center;
                  height: 100vh;
              }
  
              /* Style du message de confirmation */
              .confirmation-message {
                  position: fixed;
                  top: 50%;
                  left: 50%;
                  transform: translate(-50%, -50%);
                  background-color: #28a745; /* Vert vif */
                  color: #fff; /* Texte blanc */
                  width: 150px;
                  height: 150px;
                  border-radius: 50%; /* Cercle */
                  display: flex;
                  flex-direction: column;
                  justify-content: center;
                  align-items: center;
                  font-size: 24px;
                  font-weight: bold;
                  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                  text-align: center;
                  opacity: 0;
                  animation: fadeIn 2s forwards; /* Animation de fondu */
              }
  
              .confirmation-text {
                  margin-top: 10px;
                  font-size: 18px;
              }
  
              /* Animation de fondu */
              @keyframes fadeIn {
                  from {
                      opacity: 0;
                  }
                  to {
                      opacity: 1;
                  }
              }
          </style>
      </head>
      <body>
          <div class="confirmation-message">
              <div>&#10003;</div>
              <div class="confirmation-text">Ajouté au panier !</div>
          </div>
  
          <script>
              // Redirection après 3 secondes
              setTimeout(() => {
                  window.location.href = '../index.php';
              }, 2000);
          </script>
      </body>
      </html>
  <?php
  } else {
      // En cas d'erreur
      echo "Erreur lors de l'ajout au panier.";
  }
  
}
?>
