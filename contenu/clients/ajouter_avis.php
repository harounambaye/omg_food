<?php 
  require_once "../../verifications/verifier_session.php";
  require_once "../../verifications/csrf_erreur.php";
  
  // Vérification : uniquement les clients ont accès à cette page
  verifierAcces(['client']);
    
    $IdUtilisateur=$_SESSION['utilisateur']['Id'];
  
?>

<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        gererErreurCSRF();
        exit;
    }
    $IdPlat = filter_var(strip_tags($_POST['id_plat']), FILTER_VALIDATE_INT);
    if ($IdPlat === false) {
        header("Location: ../index.php");
        exit;
    }
    require_once "../../omg_food_bd/bd_omg_food.php";

    $IdUtilisateur = $_SESSION['utilisateur']['Id']; 
    $Note = filter_var(strip_tags($_POST['note']), FILTER_VALIDATE_INT);
    $Commentaire = filter_var(strip_tags($_POST['commentaire']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    $sql = "INSERT INTO avis (IdPlat, IdUtilisateur, Note, Commentaire) VALUES (?, ?, ?, ?)";
    $query = $connexion->prepare($sql);
    $result = $query->execute([$IdPlat, $IdUtilisateur, $Note, $Commentaire]);

    if ($result) {
        echo ("<script>
                alert('Avis bien noté, merci pour votre fidélité.');
                 window.location.href='../index.php';
              </script>
            ");
    } else {
        echo "Erreur lors de l'ajout de l'avis.";
    }
}
?>
