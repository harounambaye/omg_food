<?php
require_once "../../../verifications/verifier_session.php";

// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

// Connexion à la base de données
require_once "../../../omg_food_bd/bd_omg_food.php";

// Vérification que l'ID utilisateur à modifier a bien été envoyé
if (isset($_POST['id'])) {
    // Conversion en entier et sécurisation
    $idUtilisateur = intval($_POST['id']);

    // Vérification que l'ID est valide
    if ($idUtilisateur > 0) {
        // Vérification que l'utilisateur existe dans la base de données
        $sqlVerification = "SELECT IdUtilisateur, Actif FROM utilisateurs WHERE IdUtilisateur = :id";
        $queryVerification = $connexion->prepare($sqlVerification);
        $queryVerification->bindParam(':id', $idUtilisateur, PDO::PARAM_INT);
        $queryVerification->execute();
        $utilisateur = $queryVerification->fetch();

        if ($utilisateur) {
            // Inverser le statut actif/inactif
            $Actif = $utilisateur['Actif'] == 1 ? 0 : 1;

            // Mise à jour du statut dans la table utilisateurs
            $sqlMiseAJourStatut = "UPDATE utilisateurs SET Actif = :statut WHERE IdUtilisateur = :id";
            $queryMiseAJourStatut = $connexion->prepare($sqlMiseAJourStatut);
            $queryMiseAJourStatut->bindParam(':statut', $Actif, PDO::PARAM_INT);
            $queryMiseAJourStatut->bindParam(':id', $idUtilisateur, PDO::PARAM_INT);

            if ($queryMiseAJourStatut->execute()) {
                echo("<script>
                        alert('Statut de l\'utilisateur mis à jour avec succès.');
                        window.location.href='employe.php';
                      </script>");
            } else {
                echo("<script>
                        alert('Une erreur est survenue lors de la mise à jour du statut.');
                        window.location.href='employe.php';
                      </script>");
            }
        } else {
            // L'utilisateur n'existe pas dans la base de données
            echo("<script>
                    alert('Utilisateur non trouvé.');
                    window.location.href='employe.php';
                  </script>");
        }
    } else {
        // Gestion de l'ID non valide
        echo("<script>
                alert('ID utilisateur non valide.');
                window.location.href='employe.php';
              </script>");
    }
} else {
    // Gestion du cas où l'ID n'est pas envoyé
    echo("<script>
            alert('Aucun ID utilisateur fourni.');
            window.location.href='employe.php';
          </script>");
}
?>
