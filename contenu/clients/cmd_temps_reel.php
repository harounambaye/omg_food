<?php 
session_start();

//************** l'utilisateur ne peut pas accéder à sa page sans se connecter au préalable ***************/
if (!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>
            window.location.href='../index.php';
          </script>"); 
}

$IdUtilisateur = $_SESSION['utilisateur']['Id'];

require_once "../../omg_food_bd/bd_omg_food.php";

$sql = "SELECT c.IdCommande, c.IdRestaurant, p.IdPlat, p.NomPlat, c.Quantite, 
               u.Prenom AS NomClient, u.Nom AS PrenomClient, 
               u.Telephone, c.Cree_le, p.Prix, p.Photo, 
               c.Cout_total, c.Statut, l.Localisation, 
               lu.Prenom AS NomLivreur, lu.Nom AS PrenomLivreur, 
               lu.Telephone AS TelephoneLivreur, 
               IF(l.IdLivraison IS NOT NULL, 'OUI', '') AS Livraison,
               r.NomResto  -- Ajout de la colonne pour le nom du restaurant
        FROM commandes c
        JOIN plats p ON c.IdPlat = p.IdPlat
        JOIN utilisateurs u ON c.IdUtilisateur = u.IdUtilisateur
        LEFT JOIN livraisons l ON c.IdCommande = l.IdCommande
        LEFT JOIN utilisateurs lu ON l.IdLivreur = lu.IdUtilisateur
        LEFT JOIN restaurants r ON c.IdRestaurant = r.IdRestaurant  -- Jointure avec la table restaurants
        WHERE c.IdUtilisateur = ? AND c.Paiement='effectue'";

$query = $connexion->prepare($sql);
$query->execute(array($IdUtilisateur)); // Assurez-vous que $IdUtilisateur est correctement défini
$commandes = $query->fetchAll(PDO::FETCH_ASSOC);

// Vérifiez si des commandes ont été trouvées
if (empty($commandes)) {
    echo json_encode([]); // Renvoie un tableau vide si aucune commande n'est trouvée
    exit;
}

// Renvoie les commandes au format JSON
header('Content-Type: application/json');
echo json_encode($commandes);
