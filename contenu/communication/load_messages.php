<?php
session_start();
// Vérification de la connexion de l'utilisateur
if (!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../../connexion/connexion_user.php';
          </script>");
    exit();
}

// Connexion à la base de données
require_once "../../omg_food_bd/bd_omg_food.php";

// Récupérer l'ID de la discussion depuis la requête
$discussionId = isset($_GET['discussion_id']) ? intval($_GET['discussion_id']) : 0;

// Récupérer les messages de la discussion
$sql = "SELECT m.message, u.Prenom FROM message m 
        JOIN utilisateurs u ON m.IdUtilisateur = u.IdUtilisateur
        JOIN discussions d ON d.IdDiscussion = m.IdDiscussion
        WHERE d.IdDiscussion = :discussionId
        ORDER BY m.Cree_le ASC"; // Tri par date
$query = $connexion->prepare($sql);
$query->bindParam(':discussionId', $discussionId);
$query->execute();
$messages = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($messages as $msg) {
    $message = htmlspecialchars($msg['message']);
    $prenom = htmlspecialchars($msg['Prenom']);
    $class = ($msg['Prenom'] === $_SESSION['utilisateur']['Prenom']) ? 'message sent' : 'message';
    
    echo "<div class='$class'><strong>$prenom: </strong>$message</div>";
}
?>
