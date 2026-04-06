<?php
      require_once "../omg_food_bd/bd_omg_food.php";

$response = ["success" => false, "message" => ""];

// Vérifier si tous les champs sont remplis
if (isset($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['telephone'], $_POST['password'])) {

    // Nettoyer les données reçues
    $nom = strip_tags(trim($_POST['nom']));
    $prenom = strip_tags(trim($_POST['prenom']));
    $email = strip_tags(trim($_POST['email']));
    $telephone = strip_tags(trim($_POST['telephone']));
    $password = trim($_POST['password']);

    // Vérification du format de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response["message"] = "Adresse email invalide.";
    }
    // Vérification du numéro de téléphone (9 chiffres)
    elseif (!preg_match('/^\d{9}$/', $telephone)) {
        $response["message"] = "Le numéro de téléphone doit comporter 9 chiffres.";
    }
    // Vérification si l'utilisateur existe déjà (email ou téléphone)
    else {
        $sql = "SELECT * FROM utilisateurs WHERE email = :email OR telephone = :telephone";
        $query = $connexion->prepare($sql);
        $query->bindParam(':email', $email);
        $query->bindParam(':telephone', $telephone);
        $query->execute();

        if ($query->rowCount() > 0) {
            $response["message"] = "Un compte avec cet email ou téléphone existe déjà.";
        } else {
            // Hasher le mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insérer l'utilisateur dans la base de données
            $sql = "INSERT INTO utilisateurs (nom, prenom, email, telephone, password, role) 
                    VALUES (:nom, :prenom, :email, :telephone, :password, 'client')";
            $query = $connexion->prepare($sql);
            $query->bindParam(':nom', $nom);
            $query->bindParam(':prenom', $prenom);
            $query->bindParam(':email', $email);
            $query->bindParam(':telephone', $telephone);
            $query->bindParam(':password', $hashedPassword);

            if ($query->execute()) {
                $response["success"] = true;
                $response["message"] = "Compte créé avec succès.";
            } else {
                $response["message"] = "Erreur lors de la création du compte.";
            }
        }
    }
} else {
    $response["message"] = "Tous les champs sont obligatoires.";
}

// Envoyer la réponse au format JSON
echo json_encode($response);
