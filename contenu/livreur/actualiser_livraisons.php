<?php
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les livreurs ont accès à cette page
verifierAcces(['livreur']); //Fonction que j'ai créée pour vérifier les sessions

?>

<?php
require_once "../../omg_food_bd/bd_omg_food.php";

$IdUtilisateur = $_SESSION['utilisateur']['Id'];

// Récupération des commandes assignées "en livraison"
$sql = "SELECT l.*, c.*, u.Prenom, u.Nom, u.Telephone, p.NomPlat, p.Photo
        FROM livraisons l
        JOIN commandes c ON l.IdCommande = c.IdCommande
        JOIN utilisateurs u ON c.IdUtilisateur = u.IdUtilisateur
        JOIN plats p ON c.IdPlat = p.IdPlat
        WHERE l.IdLivreur = ? AND l.Statut = 'en livraison'";
$query = $connexion->prepare($sql);
$query->execute(array($IdUtilisateur));
$livraisons = $query->fetchAll(PDO::FETCH_ASSOC);

// Renvoie les commandes sous forme de JSON
echo json_encode($livraisons);
?>
