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

// Vérification que l'ID utilisateur à modifier a bien été envoyé
if (isset($_POST['id'])) {
    // Conversion en entier et sécurisation
    $idUtilisateur = intval($_POST['id']);

    // Vérification que l'ID est valide
    if ($idUtilisateur > 0) {
        // Vérification que l'utilisateur existe dans la base de données
        $sqlVerification = "SELECT IdUtilisateur, Role, Actif FROM utilisateurs WHERE IdUtilisateur = :id";
        $queryVerification = $connexion->prepare($sqlVerification);
        $queryVerification->bindParam(':id', $idUtilisateur, PDO::PARAM_INT);
        $queryVerification->execute();
        $utilisateur = $queryVerification->fetch();

        if ($utilisateur) {
            // Si l'utilisateur est un "client"
            if ($utilisateur['Role'] == 'client') {
                // Vérification si l'utilisateur a des commandes associées
                $sqlVerificationCommandes = "SELECT COUNT(*) FROM commandes WHERE IdUtilisateur = :id";
                $queryVerificationCommandes = $connexion->prepare($sqlVerificationCommandes);
                $queryVerificationCommandes->bindParam(':id', $idUtilisateur, PDO::PARAM_INT);
                $queryVerificationCommandes->execute();
                $commandesExistantes = $queryVerificationCommandes->fetchColumn();

                // Vérification si l'utilisateur a des articles dans son panier
                $sqlVerificationPanier = "SELECT COUNT(*) FROM panier WHERE IdUtilisateur = :id";
                $queryVerificationPanier = $connexion->prepare($sqlVerificationPanier);
                $queryVerificationPanier->bindParam(':id', $idUtilisateur, PDO::PARAM_INT);
                $queryVerificationPanier->execute();
                $panierExistants = $queryVerificationPanier->fetchColumn();

                if ($commandesExistantes == 0 && $panierExistants == 0) {
                    // L'utilisateur est un client sans commandes ni articles dans le panier, on le supprime
                    $sqlSuppression = "DELETE FROM utilisateurs WHERE IdUtilisateur = :id";
                    $querySuppression = $connexion->prepare($sqlSuppression);
                    $querySuppression->bindParam(':id', $idUtilisateur, PDO::PARAM_INT);

                    if ($querySuppression->execute()) {
                        echo("<script>
                                alert('Client supprimé avec succès car il n\'a pas passé de commande ni d\'articles dans son panier.');
                                window.location.href='gestion_utilisateur.php';
                              </script>");
                    } else {
                        echo("<script>
                                alert('Une erreur est survenue lors de la suppression.');
                                window.location.href='gestion_utilisateur.php';
                              </script>");
                    }
                } else {
                    // L'utilisateur a des commandes ou des articles dans son panier, on met simplement à jour son statut
                    $Actif = $utilisateur['Actif'] == 1 ? 0 : 1; // Inverser le statut

                    $sqlMiseAJourStatut = "UPDATE utilisateurs SET Actif = :statut WHERE IdUtilisateur = :id";
                    $queryMiseAJourStatut = $connexion->prepare($sqlMiseAJourStatut);
                    $queryMiseAJourStatut->bindParam(':statut', $Actif, PDO::PARAM_INT);
                    $queryMiseAJourStatut->bindParam(':id', $idUtilisateur, PDO::PARAM_INT);

                    if ($queryMiseAJourStatut->execute()) {
                        echo("<script>
                                alert('Statut du client mis à jour avec succès.');
                                window.location.href='gestion_utilisateur.php';
                              </script>");
                    } else {
                        echo("<script>
                                alert('Une erreur est survenue lors de la mise à jour du statut.');
                                window.location.href='gestion_utilisateur.php';
                              </script>");
                    }
                }
            } else {
                // Pour les autres rôles (administrateurs, livreurs, etc.), on met à jour leur statut
                $Actif = $utilisateur['Actif'] == 1 ? 0 : 1; // Inverser le statut

                $sqlMiseAJourStatut = "UPDATE utilisateurs SET Actif = :statut WHERE IdUtilisateur = :id";
                $queryMiseAJourStatut = $connexion->prepare($sqlMiseAJourStatut);
                $queryMiseAJourStatut->bindParam(':statut', $Actif, PDO::PARAM_INT);
                $queryMiseAJourStatut->bindParam(':id', $idUtilisateur, PDO::PARAM_INT);

                if ($queryMiseAJourStatut->execute()) {
                    echo("<script>
                            alert('Statut de l\'utilisateur mis à jour avec succès.');
                            window.location.href='gestion_utilisateur.php';
                          </script>");
                } else {
                    echo("<script>
                            alert('Une erreur est survenue lors de la mise à jour du statut.');
                            window.location.href='gestion_utilisateur.php';
                          </script>");
                }
            }
        } else {
            // L'utilisateur n'existe pas dans la base de données
            echo("<script>
                    alert('Utilisateur non trouvé.');
                    window.location.href='gestion_utilisateur.php';
                  </script>");
        }
    } else {
        // Gestion de l'ID non valide
        echo("<script>
                alert('ID utilisateur non valide.');
                window.location.href='gestion_utilisateur.php';
              </script>");
    }
} else {
    // Gestion du cas où l'ID n'est pas envoyé
    echo("<script>
            alert('Aucun ID utilisateur fourni.');
            window.location.href='gestion_utilisateur.php';
          </script>");
}
?>
