<?php
session_start();
// Vérification de la connexion de l'utilisateur
if (!isset($_SESSION['utilisateur']['Id'])) {
    echo("Not logged in");
    exit();
}

// Connexion à la base de données
require_once "../../omg_food_bd/bd_omg_food.php";

// Récupérer les données
$message = isset($_POST['message']) ? $_POST['message'] : '';
$discussionId = isset($_POST['discussion_id']) ? intval($_POST['discussion_id']) : 0;
$idUtilisateur = $_SESSION['utilisateur']['Id'];

// Insérer le message dans la base de données
$sql = "INSERT INTO message (IdUtilisateur, message, IdDiscussion) VALUES (:idUtilisateur, :message, :discussionId)";
$query = $connexion->prepare($sql);
$query->bindParam(':idUtilisateur', $idUtilisateur);
$query->bindParam(':message', $message);
$query->bindParam(':discussionId', $discussionId);
$query->execute();
?>
