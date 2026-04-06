<?php
session_start();

if(!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../../../connexion/connexion_user.php';
          </script>");
}

require_once "../../../omg_food_bd/bd_omg_food.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $IdLivreur = $_POST['IdLivreur'];
    $Nom = $_POST['Nom'];
    $Telephone = $_POST['Telephone'];
    $Email = $_POST['Email'];
    $Password = $_POST['Password'];

    // Vérifier si tous les champs sont bien remplis
    if (!empty($IdLivreur) && !empty($Nom) && !empty($Telephone) && !empty($Email)) {
        
        // Si un nouveau mot de passe est fourni, on le met à jour
        if (!empty($Password)) {
            $PasswordHash = password_hash($Password, PASSWORD_DEFAULT); // Hachage du mot de passe
            $sql = "UPDATE utilisateurs SET Nom = ?, Telephone = ?, Email = ?, Password = ? WHERE IdUtilisateur = ?";
            $query = $connexion->prepare($sql);
            $query->execute([$Nom, $Telephone, $Email, $PasswordHash, $IdLivreur]);
        } else {
            $sql = "UPDATE utilisateurs SET Nom = ?, Telephone = ?, Email = ? WHERE IdUtilisateur = ?";
            $query = $connexion->prepare($sql);
            $query->execute([$Nom, $Telephone, $Email, $IdLivreur]);
        }
        
        echo "<script>alert('Les informations du livreur ont été mises à jour avec succès.');
              window.location.href = 'livraison.php';
              </script>";
    } else {
        echo "<script>alert('Veuillez remplir tous les champs.');
              window.location.href = 'livraison.php';
              </script>";
    }
} else {
    echo "<script>alert('Requête invalide.');
          window.location.href = 'livraison.php';
          </script>";
}
?>
