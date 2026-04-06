<?php 
session_start();

require_once "../../../verifications/verifier_session.php";
require_once "../../../verifications/csrf_erreur.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

$IdUtilisateur = $_SESSION['utilisateur']['Id'];
?>

<?php 

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    // Vérification du token CSRF
    $csrfToken = $_POST['csrf_token'] ?? '';
    if ($csrfToken !== $_SESSION['csrf_token']) {
        // Message d'erreur clair
           gererErreurCSRF(); //Fonction que j'ai créée pour gérer les erreurs csrf
    }
    // Vérification des paramètres
    if (isset($_POST['id'], $_POST['livreur']) && !empty($_POST['id']) && !empty($_POST['livreur']))
    {
        // Récupération des données
        $IdCmd = filter_var(strip_tags($_POST['id']), FILTER_VALIDATE_INT);
        $IdLivreur = filter_var(strip_tags($_POST['livreur']));
        if ($IdCmd === false || $IdLivreur === false) 
        {
            // Si l'ID n'est pas valide
            header("Location: commande.php");
            exit;   
        }
        
        require_once "../../../omg_food_bd/bd_omg_food.php";

        // Vérification si la commande est déjà assignée à un livreur avec le statut "en livraison"
        $sqlCheck = "SELECT Statut FROM livraisons WHERE IdCommande = ?";
        $queryCheck = $connexion->prepare($sqlCheck);
        $queryCheck->execute(array($IdCmd));
        $livraison = $queryCheck->fetch(PDO::FETCH_ASSOC);

        if ($livraison && $livraison['Statut'] === 'en livraison') {
            // Si la commande est déjà en cours de livraison, rediriger avec un message d'alerte
            echo ("<script>
                        alert('Cette commande est déjà en cours de livraison.');
                        window.location.href = 'commande.php';
                  </script>");
            exit();
        }

        // Si la commande n'est pas en livraison, mise à jour de la livraison
        $StatutLivraison = "en livraison";
        $sqlMajLivraison = "UPDATE livraisons SET IdLivreur = ? , Statut = ? WHERE IdCommande = ?";
        $queryMajLivraison = $connexion->prepare($sqlMajLivraison);

        if ($queryMajLivraison->execute(array($IdLivreur, $StatutLivraison, $IdCmd))) 
        {
            // Mise à jour du statut de la commande à "en livraison" dans la table commandes
            $StatutCommande = "en livraison";
            $sqlMajCommande = "UPDATE commandes SET Statut = ? WHERE IdCommande = ?";
            $queryMajCommande = $connexion->prepare($sqlMajCommande);

            if ($queryMajCommande->execute(array($StatutCommande, $IdCmd))) 
            {
                echo ("<script>
                            alert('La commande #$IdCmd a bien été assignée au livreur #$IdLivreur.');
                            window.location.href = 'commande.php';
                      </script>");
            } 
            else 
            {
                echo "Erreur lors de la mise à jour du statut de la commande.";
            }
        } 
        else 
        {
            echo "Erreur lors de la mise à jour de la livraison.";
        }
    }
    else
    {
        echo("<h1><a href='commande.php' style='text-decoration:none; color:black;'>Erreur revenir en arrière</a></h1>");
    }
}
?>
