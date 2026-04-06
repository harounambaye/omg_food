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

// Récupérer l'ID de l'utilisateur connecté
$idUtilisateur = $_SESSION['utilisateur']['Id'];

// Récupérer les discussions de l'utilisateur
$sqlDiscussions = "SELECT d.IdDiscussion, r.NomResto 
                   FROM discussions d 
                   JOIN restaurants r ON d.IdRestaurant = r.IdRestaurant 
                   WHERE d.IdUtilisateur = :idUtilisateur";
$queryDiscussions = $connexion->prepare($sqlDiscussions);
$queryDiscussions->bindParam(':idUtilisateur', $idUtilisateur);
$queryDiscussions->execute();
$discussions = $queryDiscussions->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <link rel="stylesheet" href="style.css"> <!-- Ajoute ton fichier CSS ici -->
</head>
<body>

<div class="sidebar">
    <h2>Restaurants</h2>
    <ul>
        <?php foreach ($discussions as $discussion): ?>
            <li onclick="loadMessages(<?php echo $discussion['IdDiscussion']; ?>)">
                <?php echo htmlspecialchars($discussion['NomResto']); ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="chat">
    <h2>Messages</h2>
    <div id="messages"></div>
    <input type="text" id="messageInput" placeholder="Votre message...">
    <button onclick="sendMessage()">Envoyer</button>
</div>

<script>
function loadMessages(discussionId) {
    // Charger les messages pour la discussion choisie
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "load_messages.php?discussion_id=" + discussionId, true);
    xhr.onload = function() {
        document.getElementById("messages").innerHTML = this.responseText;
    }
    xhr.send();
}

function sendMessage() {
    const message = document.getElementById("messageInput").value;
    const discussionId = /* ID de la discussion actuelle, à définir dans le contexte */;
    
    // Envoyer le message via AJAX
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "send_message.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        loadMessages(discussionId); // Recharger les messages après l'envoi
    }
    xhr.send("message=" + encodeURIComponent(message) + "&discussion_id=" + discussionId);
}
</script>

</body>
</html>
