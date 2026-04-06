<?php 
session_start();

/************** l'utilisateur ne peut pas accéder à sa page sans se connecter au préalable ***************/
if(!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../../connexion/connexion_user.php';
          </script>"); 
}

// Connexion à la base de données
require_once "../../omg_food_bd/bd_omg_food.php"; 

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupération et sécurisation des données envoyées
    $nom = !empty($_POST['nom']) ? strip_tags(trim($_POST['nom'])) : null;
    $adresse = !empty($_POST['adresse']) ? strip_tags(trim($_POST['adresse'])) : null;
    $telephone = !empty($_POST['telephone']) ? strip_tags(trim($_POST['telephone'])) : null;
    $ouverture = !empty($_POST['horaire_ouverture']) ? strip_tags(trim($_POST['horaire_ouverture'])) : null;
    $fermeture = !empty($_POST['horaire_fermeture']) ? strip_tags(trim($_POST['horaire_fermeture'])) : null;
    $emailAdministrateur = !empty($_POST['administrateur']) ? strip_tags(trim($_POST['administrateur'])) : null; // Récupération de l'email de l'administrateur

    // Vérification des champs obligatoires
    if ($nom && $adresse && $telephone && $ouverture && $fermeture && $emailAdministrateur) {

        // Vérification du format de l'email
        if (!filter_var($emailAdministrateur, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert('L\'adresse email n\'est pas valide.'); window.location.href='gestion_restaurant.php';</script>";
            exit;
        }

        // Vérification si l'email existe dans la table utilisateurs avec le rôle "restaurant"
        $sqlCheckEmail = "SELECT IdUtilisateur FROM utilisateurs WHERE Email = :email AND Role = 'restaurant'";
        $queryCheckEmail = $connexion->prepare($sqlCheckEmail);
        $queryCheckEmail->bindParam(':email', $emailAdministrateur, PDO::PARAM_STR);
        $queryCheckEmail->execute();

        $administrateurId = $queryCheckEmail->fetchColumn();

        if (!$administrateurId) {
            echo "<script>alert('Aucun utilisateur trouvé avec cet email et le rôle restaurant.'); window.location.href='gestion_restaurant.php';</script>";
            exit;
        }

        // Vérification si l'email est déjà associé à un autre restaurant
        $sqlCheckUserRestaurant = "SELECT COUNT(*) FROM users_restaurants WHERE IdUtilisateur = :userId";
        $queryCheckUserRestaurant = $connexion->prepare($sqlCheckUserRestaurant);
        $queryCheckUserRestaurant->bindParam(':userId', $administrateurId, PDO::PARAM_INT);
        $queryCheckUserRestaurant->execute();

        if ($queryCheckUserRestaurant->fetchColumn() > 0) {
            echo "<script>alert('Cet administrateur est déjà associé à un autre restaurant.'); window.location.href='gestion_restaurant.php';</script>";
            exit;
        }

        // Vérification si le restaurant existe déjà (par exemple, même nom et adresse)
        $sqlCheck = "SELECT COUNT(*) FROM restaurants WHERE NomResto = :nom AND Adresse = :adresse";
        $queryCheck = $connexion->prepare($sqlCheck);
        $queryCheck->bindParam(':nom', $nom, PDO::PARAM_STR);
        $queryCheck->bindParam(':adresse', $adresse, PDO::PARAM_STR);
        $queryCheck->execute();

        if ($queryCheck->fetchColumn() == 0) {
            // Insérer un nouveau restaurant
            $sqlInsert = "INSERT INTO restaurants (NomResto, Adresse, Telephone, HoraireOuverture, HoraireFermeture) 
                          VALUES (:nom, :adresse, :telephone, :ouverture, :fermeture)";
            $queryInsert = $connexion->prepare($sqlInsert);
            $queryInsert->bindParam(':nom', $nom, PDO::PARAM_STR);
            $queryInsert->bindParam(':adresse', $adresse, PDO::PARAM_STR);
            $queryInsert->bindParam(':telephone', $telephone, PDO::PARAM_STR);
            $queryInsert->bindParam(':ouverture', $ouverture, PDO::PARAM_STR);
            $queryInsert->bindParam(':fermeture', $fermeture, PDO::PARAM_STR);

            // Exécuter l'insertion
            if ($queryInsert->execute()) {
                // Insérer dans la table users_restaurants
                $RoleEmploye='admin';
                $sqlInsertUserRestaurant = "INSERT INTO users_restaurants (IdUtilisateur, IdRestaurant, RoleEmploye) VALUES (:userId, LAST_INSERT_ID(), :roleemploye)";
                $queryInsertUserRestaurant = $connexion->prepare($sqlInsertUserRestaurant);
                $queryInsertUserRestaurant->bindParam(':userId', $administrateurId, PDO::PARAM_INT);
                $queryInsertUserRestaurant->bindParam(':roleemploye', $RoleEmploye, PDO::PARAM_STR);

                if ($queryInsertUserRestaurant->execute()) {
                    echo "<script>alert('Restaurant ajouté avec succès.'); window.location.href='gestion_restaurant.php';</script>";
                } else {
                    echo "<script>alert('Erreur lors de l\'ajout de l\'administrateur au restaurant.');</script>";
                }
            } else {
                echo "<script>alert('Erreur lors de l\'ajout du restaurant.');</script>";
            }
        } else {
            echo "<script>alert('Un restaurant avec le même nom et adresse existe déjà.'); window.location.href='gestion_restaurant.php';</script>";
        }
    } else {
        echo "<script>alert('Veuillez remplir tous les champs obligatoires.'); window.location.href='gestion_restaurant.php';</script>";
    }
} else {
    echo "<script>alert('Méthode non autorisée.'); window.location.href='gestion_restaurant.php';</script>";
}
?>
