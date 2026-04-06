<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../../connexion/connexion_user.php';
          </script>");
    exit;
}

// Inclure la connexion à la base de données
require_once "../../omg_food_bd/bd_omg_food.php";

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer et sécuriser les données du formulaire
    $id = !empty(strip_tags(trim($_POST['id']))) ? strip_tags(trim($_POST['id'])) : null;
    $idUtilisateur=(int)$id;
    $nom = !empty(strip_tags(trim($_POST['nom']))) ? strip_tags(trim($_POST['nom'])) : null;
    $prenom = !empty(strip_tags(trim($_POST['prenom']))) ? strip_tags(trim($_POST['prenom'])) : null;
    $email = !empty(strip_tags(trim($_POST['email']))) ? strip_tags(trim($_POST['email'])) : null;
    $telephone = !empty(strip_tags(trim($_POST['telephone']))) ? strip_tags(trim($_POST['telephone'])) : null;
    $role = !empty(strip_tags(trim($_POST['role']))) ? strip_tags(trim($_POST['role'])) : null;
    $password = !empty(strip_tags(trim($_POST['password']))) ? password_hash(strip_tags(trim($_POST['password'])), PASSWORD_DEFAULT) : null;

    // Vérification du numéro de téléphone : doit être numérique et ne pas dépasser 9 chiffres
    if (!is_numeric($telephone) || strlen($telephone) != 9) {
        echo "<script>alert('Le numéro de téléphone incorrect.'); window.history.back();</script>";
        exit;
    }

    // Vérifier si l'email existe déjà pour un autre utilisateur
    $sqlCheckEmail = "SELECT COUNT(*) FROM utilisateurs WHERE Email = :email AND IdUtilisateur != :id";
    $stmtCheckEmail = $connexion->prepare($sqlCheckEmail);
    $stmtCheckEmail->bindParam(':email', $email);
    $stmtCheckEmail->bindParam(':id', $idUtilisateur);
    $stmtCheckEmail->execute();
    $emailExists = $stmtCheckEmail->fetchColumn();

    // Vérifier si le numéro de téléphone existe déjà pour un autre utilisateur
    $sqlCheckPhone = "SELECT COUNT(*) FROM utilisateurs WHERE Telephone = :telephone AND IdUtilisateur != :id";
    $stmtCheckPhone = $connexion->prepare($sqlCheckPhone);
    $stmtCheckPhone->bindParam(':telephone', $telephone);
    $stmtCheckPhone->bindParam(':id', $idUtilisateur);
    $stmtCheckPhone->execute();
    $phoneExists = $stmtCheckPhone->fetchColumn();

    // Gérer les conflits d'email et de numéro de téléphone
    if ($emailExists > 0) {
        echo "<script>alert('Cet email est déjà utilisé par un autre utilisateur.'); window.history.back();</script>";
        exit;
    } elseif ($phoneExists > 0) {
        echo "<script>alert('Ce numéro de téléphone est déjà utilisé par un autre utilisateur.'); window.history.back();</script>";
        exit;
    } else {
        // Préparer la mise à jour de l'utilisateur
        if ($password) {
            // Si le mot de passe est fourni, le mettre à jour également
            $sqlUpdateUser = "UPDATE utilisateurs SET Nom = :nom, Prenom = :prenom, Email = :email, Telephone = :telephone, Role = :role, Password = :password WHERE IdUtilisateur = :id";
        } else {
            // Si pas de mot de passe fourni, ne pas le modifier
            $sqlUpdateUser = "UPDATE utilisateurs SET Nom = :nom, Prenom = :prenom, Email = :email, Telephone = :telephone, Role = :role WHERE IdUtilisateur = :id";
        }

        $stmtUpdate = $connexion->prepare($sqlUpdateUser);

        // Lier les paramètres
        $stmtUpdate->bindParam(':nom', $nom);
        $stmtUpdate->bindParam(':prenom', $prenom);
        $stmtUpdate->bindParam(':email', $email);
        $stmtUpdate->bindParam(':telephone', $telephone);
        $stmtUpdate->bindParam(':role', $role);
        $stmtUpdate->bindParam(':id', $idUtilisateur);

        // Lier le mot de passe uniquement s'il est fourni
        if ($password) {
            $stmtUpdate->bindParam(':password', $password);
        }

        // Exécuter la mise à jour
        if ($stmtUpdate->execute()) {
            echo "<script>alert('Utilisateur modifié avec succès.'); window.location.href='gestion_utilisateur.php';</script>";
        } else {
            echo "<script>alert('Erreur lors de la modification de l'utilisateur.'); window.location.href='gestion_utilisateur.php';</script>";
        }
    }
}
?>
