<?php
// Démarrer la session
session_start();

// Fonction pour vérifier l'accès en fonction des rôles
function verifierAcces($rolesAutorises = []) {
    // Vérifie si l'utilisateur est connecté
    if (!isset($_SESSION['utilisateur']['Id'])) {
        // Redirige vers la page de connexion si l'utilisateur n'est pas connecté
        header("Location: ../contenu/connexion_user.php");
        exit();
    }

    // Vérifie si le rôle de l'utilisateur est autorisé
    if (!empty($rolesAutorises) && !in_array($_SESSION['utilisateur']['Role'], $rolesAutorises)) {
        // Redirige vers une page d'accès refusé ou tableau de bord
        header("Location: /omg_food/erreur/acces_refuse.php");
        exit();
    }
}
