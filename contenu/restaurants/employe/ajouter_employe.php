<?php
require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

$IdUtilisateur=$_SESSION['utilisateur']['Id'];


// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Vérification du token CSRF
    $csrfToken = $_POST['csrf_token'] ?? '';
    if ($csrfToken !== $_SESSION['csrf_token']) {
        // Message d'erreur clair
        gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf
    }   
    // Récupérer et sécuriser les données du formulaire
    $nom = !empty(strip_tags(trim($_POST['nom']))) ? strip_tags(trim($_POST['nom'])) : null;
    $prenom = !empty(strip_tags(trim($_POST['prenom']))) ? strip_tags(trim($_POST['prenom'])) : null;
    $email = !empty(strip_tags(trim($_POST['email']))) ? strip_tags(trim($_POST['email'])) : null;
    $telephone = !empty(strip_tags(trim($_POST['telephone']))) ? strip_tags(trim($_POST['telephone'])) : null;
    $role = !empty(strip_tags(trim($_POST['role']))) ? strip_tags(trim($_POST['role'])) : null;
    $password = !empty(strip_tags(trim($_POST['password']))) ? password_hash(strip_tags(trim($_POST['password'])), PASSWORD_DEFAULT) : null;

    // Connexion à la base de données
    require_once "../../../omg_food_bd/bd_omg_food.php";
    
    /********* JE RECUPERE LES INFOS DU RESTO AU QUEL LE USER APPARTIENT *********/
    $sql = ("SELECT restaurants.IdRestaurant
    FROM users_restaurants 
    JOIN restaurants ON users_restaurants.IdRestaurant=restaurants.IdRestaurant
    WHERE users_restaurants.IdUtilisateur=?");
    $query = $connexion->prepare($sql);
    $query->execute(array($IdUtilisateur));
    $result = $query->fetch();
    if($result)
    {
        $IdResto=$result['IdRestaurant'];
    }

    if($role==='simple')
    {
        $RoleUser='restaurant'; //ROLE DANS LA TABLE utilisateurs
    }
    else
    {
        $RoleUser=$role; //ROLE DANS LA TABLE utilisateurs
    }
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
        echo "<script>alert('Cet email existe déjà.'); window.location.href='employe.php';</script>";
    } elseif ($phoneExists > 0) {
        echo "<script>alert('Ce numéro de téléphone existe déjà.'); window.location.href='employe.php';</script>";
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
        $stmtInsert->bindParam(':role', $RoleUser);
        $stmtInsert->bindParam(':password', $password);

        // Exécuter l'insertion
        if ($stmtInsert->execute()) {
            // Récupérer l'ID de l'utilisateur nouvellement ajouté
            $idUser= $connexion->lastInsertId();

            // Préparer l'insertion dans la table users_restaurants
            $sqlInsertUserRestaurant = "INSERT INTO users_restaurants (IdUtilisateur, IdRestaurant, RoleEmploye) 
                                        VALUES (:idUtilisateur, :idRestaurant, :roleEmploye)";
            $stmtInsertUserRestaurant = $connexion->prepare($sqlInsertUserRestaurant);

            // Lier les paramètres
            $stmtInsertUserRestaurant->bindParam(':idUtilisateur', $idUser, PDO::PARAM_INT);
            $stmtInsertUserRestaurant->bindParam(':idRestaurant', $IdResto, PDO::PARAM_INT);
            $stmtInsertUserRestaurant->bindParam(':roleEmploye', $role, PDO::PARAM_STR);

            // Exécuter l'insertion dans users_restaurants
            if ($stmtInsertUserRestaurant->execute()) {
                echo "<script>alert('Utilisateur et son rôle ajoutés avec succès.'); window.location.href='employe.php';</script>";
            } else {
                echo "<script>alert('Erreur lors de l\'ajout dans users_restaurants.'); window.location.href='employe.php';</script>";
            }
        } else {
            echo "<script>alert('Erreur lors de l'ajout de l'utilisateur.'); window.location.href='employe.php';</script>";
        }
    }
}
?>
