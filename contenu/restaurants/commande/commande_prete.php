<?php 
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Vérification du token CSRF
  $csrfToken = $_POST['csrf_token'] ?? '';
  if ($csrfToken !== $_SESSION['csrf_token']) {
      // Message d'erreur clair
      gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf
  }

  // Récupération et validation de l'ID de la commande
  $IdCmd = intval($_POST['id_commande'] ?? 0);
  if ($IdCmd <= 0) {
      die('ID de commande invalide !');
  }

require_once "../../../omg_food_bd/bd_omg_food.php";

$IdUtilisateur = $_SESSION['utilisateur']['Id'];

    // JE MET A JOUR LE STATUT DE LA COMMANDE A PRÊTE
    $Statut="prête";
    $sqlMaj = "UPDATE commandes SET Statut = ?, IdAgentValidation = ? WHERE IdCommande = ?";
    $queryMaj = $connexion->prepare($sqlMaj);
    
    if ($queryMaj->execute(array($Statut, $IdUtilisateur, $IdCmd))) 
    {
        echo ("<script>
                    alert('La commande est maintenant prête pour la collecte');
                    window.location.href = 'commande.php';
              </script>");
    } 
    else 
    {
        echo "Erreur lors de la mise à jour de la commande.";
    }
}

else
{
    header("Location: commande.php");
}

?>