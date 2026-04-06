<?php 
session_start();

// Vérification de connexion
if(!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>window.location.href='../index.php';</script>");
    exit();
}
?>

<?php 

if ($_SERVER['REQUEST_METHOD'] == 'POST')
 {
    // Vérification des paramètres
    if (isset($_POST['id'], $_POST['quantite'], $_POST['idPlat'], $_POST['montant'], $_POST['moyen_paiement'], $_POST['frais']))
     {
        // Récupération des données F(FinalesF)
        $IdCmdF = filter_var(strip_tags($_POST['id']), FILTER_VALIDATE_INT);
        $quantite = filter_var(strip_tags($_POST['quantite']), FILTER_VALIDATE_INT);
        $idPlat = filter_var(strip_tags($_POST['idPlat']), FILTER_VALIDATE_INT);
        $montantF = filter_var(strip_tags($_POST['montant']), FILTER_VALIDATE_FLOAT);
        $fraisF = filter_var(strip_tags($_POST['frais']), FILTER_VALIDATE_FLOAT);
        $moyen_paiement_verifF = strip_tags($_POST['moyen_paiement']);

        $valeurs_acceptablesF = ['orange_money', 'wave'];

        if (in_array($moyen_paiement_verifF, $valeurs_acceptablesF)) 
        {
            $moyen_paiementF = $moyen_paiement_verifF;
            $IdUtilisateur = $_SESSION['utilisateur']['Id'];
            if (isset($_POST['telephone'])) {
                $Telephone = filter_var(strip_tags($_POST['telephone']), FILTER_VALIDATE_INT);
                
                // Vérifie que le numéro est un entier valide et comporte exactement 9 chiffres
                if ($Telephone !== false && strlen((string)$Telephone) === 9) {
                    $Tel=$Telephone;
                } else {
                    // Numéro invalide
                    echo "Le numéro de téléphone doit comporter exactement 9 chiffres.";
                    exit();
                }
            } else {
                $Telephone = $_SESSION['utilisateur']['Telephone'];
            }
            


            //J'INSERE DANS PAIEMENT MAINTENANT
            require_once "../../omg_food_bd/bd_omg_food.php"; // Connexion à la base de données

             $sql = "INSERT INTO paiements (IdCommande, IdUtilisateur, Telephone, Montant, Frais, Moyen_paiement) 
                     VALUES (:IdCommande, :IdUtilisateur, :Telephone, :Montant, :Frais, :Moyen_paiement)";
             $query = $connexion->prepare($sql);

             $query->bindParam(':IdCommande', $IdCmdF);
             $query->bindParam(':IdUtilisateur', $IdUtilisateur);
             $query->bindParam(':Telephone', $Telephone);
             $query->bindParam(':Montant', $montantF);
             $query->bindParam(':Frais', $fraisF);
             $query->bindParam(':Moyen_paiement', $moyen_paiementF);

             if($query->execute())
             {
                // Requête pour mettre à jour la QuantiteRestante dans la table plats
                $sqlUpdate = "UPDATE plats SET QuantiteRestante = QuantiteRestante - ? WHERE IdPlat = ?";
                $queryUpdate = $connexion->prepare($sqlUpdate);
                $queryUpdate->execute(array($quantite, $idPlat));

                // Vérifier si la QuantiteRestante ne devient pas négative (au cas où)
                $sqlCheck = "UPDATE plats SET QuantiteRestante = 0 WHERE IdPlat = ? AND QuantiteRestante < 0";
                $queryCheck = $connexion->prepare($sqlCheck);
                $queryCheck->execute(array($idPlat));

                // Requête pour mettre à jour le Statut de la commande à 'effectue'
                $Statut_Paiement="effectue";
                $sqlUpdateCmd = "UPDATE commandes SET Paiement = ?";
                $queryUpdateCmd = $connexion->prepare($sqlUpdateCmd);
                $queryUpdateCmd->execute(array($Statut_Paiement));
                
                echo ("<script>
                          alert('Votre paiement de $montantF à OMG_HAROUNA a été éffectué avec succès');
                          window.location.href = 'mes_commandes.php'/*?id=/$IdCmdF*/;
                       </script>
                      ");
             }
        }     
        else 
        {
            echo("Moyen de paiement invalide");
            exit();
        }

   
     } 
    else 
     {
        echo "Requête invalide.";
        exit();
     }
 }
 

?>