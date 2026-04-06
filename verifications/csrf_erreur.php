<?php
// Gestion des erreurs CSRF
function gererErreurCSRF() {
    // Message d'erreur clair
    echo '<p style="color:red;">Erreur CSRF détectée. Votre session a peut-être expiré ou l\'action est non autorisée.</p>';
    
    // Lien pour revenir à la page de connexion
    echo '<a href="' . htmlspecialchars('/omg_food/connexion/connexion_user.php') . '">Retour à la connexion</a>';
    
    // Détruire toutes les variables de session et la session elle-même
    session_unset();
    session_destroy();
    setcookie(session_name(), '', time() - 3600, '/');
    
    // Terminer le script
    exit();
}
