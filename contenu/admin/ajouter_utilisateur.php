<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../../connexion/connexion_user.php';
          </script>");
}

// Inclure la connexion à la base de données
require_once "../../omg_food_bd/bd_omg_food.php";

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer et sécuriser les données du formulaire
    $nom = !empty(strip_tags(trim($_POST['nom']))) ? strip_tags(trim($_POST['nom'])) : null;
    $prenom = !empty(strip_tags(trim($_POST['prenom']))) ? strip_tags(trim($_POST['prenom'])) : null;
    $email = !empty(strip_tags(trim($_POST['email']))) ? strip_tags(trim($_POST['email'])) : null;
    $telephone = !empty(strip_tags(trim($_POST['telephone']))) ? strip_tags(trim($_POST['telephone'])) : null;
    $role = !empty(strip_tags(trim($_POST['role']))) ? strip_tags(trim($_POST['role'])) : null;
    $password = !empty(strip_tags(trim($_POST['password']))) ? password_hash(strip_tags(trim($_POST['password'])), PASSWORD_DEFAULT) : null;

    // Vérification du numéro de téléphone : doit être numérique et ne pas dépasser 9 chiffres
    if (!is_numeric($telephone) || strlen($telephone) != 9) {
        echo "<script>alert('Le numéro de téléphone doit contenir exactement 9 chiffres.'); window.history.back();</script>";
        exit;
    }

    // Vérifier si l'email existe déjà
    $sqlCheckUserEmail = "SELECT COUNT(*) FROM utilisateurs WHERE Email = :email";
    $stmtCheckEmail = $connexion->prepare($sqlCheckUserEmail);
    $stmtCheckEmail->bindParam(':email', $email);
    $stmtCheckEmail->execute();
    $emailExists = $stmtCheckEmail->fetchColumn();

    // Vérifier si le numéro de téléphone existe déjà
    $sqlCheckUserPhone = "SELECT COUNT(*) FROM utilisateurs WHERE Telephone = :telephone";
    $stmtCheckPhone = $connexion->prepare($sqlCheckUserPhone);
    $stmtCheckPhone->bindParam(':telephone', $telephone);
    $stmtCheckPhone->execute();
    $phoneExists = $stmtCheckPhone->fetchColumn();

    // Vérifier si l'utilisateur ou le téléphone existe déjà
    if ($emailExists > 0) {
        echo "<script>alert('Cet email existe déjà.'); window.location.href='gestion_utilisateur.php';</script>";
    } elseif ($phoneExists > 0) {
        echo "<script>alert('Ce numéro de téléphone existe déjà.'); window.location.href='gestion_utilisateur.php';</script>";
    } else {
        // Préparer l'insertion de l'utilisateur
        $sqlInsertUser = "INSERT INTO utilisateurs (Nom, Prenom, Email, Telephone, Role, Password) 
                          VALUES (:nom, :prenom, :email, :telephone, :role, :password)";
        $stmtInsert = $connexion->prepare($sqlInsertUser);
        
        // Lier les paramètres
        $stmtInsert->bindParam(':nom', $nom);
        $stmtInsert->bindParam(':prenom', $prenom);
        $stmtInsert->bindParam(':email', $email);
        $stmtInsert->bindParam(':telephone', $telephone);
        $stmtInsert->bindParam(':role', $role);
        $stmtInsert->bindParam(':password', $password);

        // Exécuter l'insertion
        if ($stmtInsert->execute()) {
            echo "<script>alert('Utilisateur ajouté avec succès.'); window.location.href='gestion_utilisateur.php';</script>";
        } else {
            echo "<script>alert('Erreur lors de l'ajout de l'utilisateur.'); window.location.href='gestion_utilisateur.php';</script>";
        }
    }
}
?>
