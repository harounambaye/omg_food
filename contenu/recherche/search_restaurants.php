<?php
require_once "../../verifications/verifier_session.php"; // Gestion des erreurs CSRF
require_once "../../verifications/csrf_erreur.php"; // Gestion des erreurs CSRF
verifierAcces(['client']); //Fonction que j'ai créée pour vérifier les sessions

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
    // Vérification du token CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        gererErreurCSRF();
        exit;
    }
    require_once "../../omg_food_bd/bd_omg_food.php"; // Connexion à la base de données

    $searchQuery = "%" . $_POST['query'] . "%";

    $sql = "SELECT IdRestaurant, NomResto FROM restaurants WHERE NomResto LIKE :query AND ActifRestaurant=1";
    $query = $connexion->prepare($sql);
    $query->bindParam(':query', $searchQuery);
    $query->execute();

    $results = $query->fetchAll(PDO::FETCH_ASSOC);

    // Envoyer les résultats au format JSON
    echo json_encode($results);
}
?>



