<?php 
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les clients ont accès à cette page
verifierAcces(['client']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chargement</title>

</head>
 <body>

    <div class="loader">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   // Je Verifie si les parametres id, quantity et livraison sont présents et non vides dans l'URL

   if (isset($_POST['id'], $_POST['montant'], $_POST['quantite'], $_POST['frais'], $_POST['moyen_paiement']) && !empty($_POST['id']) && !empty($_POST['montant']) && !empty($_POST['quantite']) && !empty($_POST['frais']) && !empty($_POST['moyen_paiement'])) {
    
    // Je Recupere les donnees depuis l'URL
    $idPlat = filter_var(strip_tags($_POST['id']), FILTER_VALIDATE_INT); // Valider l'ID du plat
    $quantite = filter_var(strip_tags($_POST['quantite']), FILTER_VALIDATE_INT); // Valider la quantité
    $montant = filter_var(strip_tags($_POST['montant']), FILTER_VALIDATE_FLOAT); // Valider le montant
    $frais = filter_var(strip_tags($_POST['frais']), FILTER_VALIDATE_FLOAT); // Valider les frais
    $moyen_paiement_verif = strip_tags($_POST['moyen_paiement']); // Valider le moyen de paiement
    // Je Valide que le moyen de paiement parmi les valeurs acceptées
    $valeurs_acceptables = ['orange_money', 'wave']; // Liste valeurs acceptables

    if (in_array($moyen_paiement_verif, $valeurs_acceptables)) 
    {
        $moyen_paiement=$moyen_paiement_verif;
    } 
    else 
    {
        echo("Moyen de paiement invalide");
        exit();
    }
    
    $IdUtilisateur=$_SESSION['utilisateur']['Id'];
    
    
    // Vérifier si les données sont valides
    if ($idPlat === false || $quantite === false) {
        echo "Données invalides.";
        exit;
    }

    // Traitement de la commande

    require_once "../../omg_food_bd/bd_omg_food.php"; // Connexion à la base de données

    //IDENTIFIANT DU USER
    $IdUtilisateur=$_SESSION['utilisateur']['Id'];
    //IDENTIFIANT DU RESTO 
    $sql0 = ("SELECT IdRestaurant FROM plats WHERE IdPlat=?");
    $query0 = $connexion->prepare($sql0);
    $query0->execute(array($idPlat));
    $result0 = $query0->fetch();
    if($result0)
        $IdResto = $result0['IdRestaurant'];

//INSERTIONS DANS LA BASE DE DONNEES DES COMMANDES
     $sql = "INSERT INTO commandes (IdUtilisateur, IdRestaurant, IdPlat, Quantite, Cout_total) 
             VALUES (:IdUtilisateur, :IdRestaurant, :IdPlat, :Quantite, :Cout_total)";
     $query = $connexion->prepare($sql);

     $query->bindParam(':IdUtilisateur', $IdUtilisateur);
     $query->bindParam(':IdRestaurant', $IdResto);
     $query->bindParam(':IdPlat', $idPlat);
     $query->bindParam(':Quantite', $quantite);
     $query->bindParam(':Cout_total', $montant);

     $query->execute();
     if($query)
     {
        $IdCmd=$connexion->lastInsertId();
     }

//INSERTIONS DANS LA BASE DE DONNEES DES LIVRAISONS
if(isset($_POST['adresse_livraison']) && !empty($_POST['adresse_livraison']))
    {
     $adresse_livraison = strip_tags($_POST['adresse_livraison']); // Valider la livraison
    
     $sql1 = "INSERT INTO livraisons (IdRestaurant, IdCommande, Localisation) 
              VALUES (:IdRestaurant, :IdCommande, :Localisation)";
     $query1 = $connexion->prepare($sql1);

     $query1->bindParam(':IdRestaurant', $IdResto);
     $query1->bindParam(':IdCommande', $IdCmd);
     $query1->bindParam(':Localisation', $adresse_livraison);

     $query1->execute();
    }
     if($query) 
       {
            //PASSER AU PAIEMENT
            echo ("
               <form id='paymentForm' method='POST' action='traitement_paiement.php' style='display:none;'>
                   <input type='hidden' name='id' value='$IdCmd'>
                   <input type='hidden' name='quantite' value='$quantite'>
                   <input type='hidden' name='idPlat' value='$idPlat'>
                   <input type='hidden' name='montant' value='$montant'>
                   <input type='hidden' name='frais' value='$frais'>
                   <input type='hidden' name='moyen_paiement' value='$moyen_paiement'>
               </form>

               <script>
                   // Soumission automatique du formulaire caché après 2,5 secondes
                   setTimeout(() => {
                       document.getElementById('paymentForm').submit();
                   }, 2500);
               </script>
           ");
       } 
       else 
       {
           echo "Erreur lors de l'insertion du plat dans la base de données.";
       }


  }
  else 
  {
    echo "Veuillez remplir tous les champs obligatoires.";
  }
}
else {
    echo "Requête invalide.";
}


     
?>

<h1>Traitement en cours...</h1>
  </body>
</html>

<style>
        body 
        {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
            margin: 0;
            background-color: #f4f4f9;
        }

        .loader {
            width: 80px;
            height: 80px;
            position: relative;
            margin-bottom: 20px;
        }

        .loader div {
            transform-origin: 40px 40px;
            animation: rotate 1.2s linear infinite;
        }

        .loader div:after {
            content: " ";
            display: block;
            position: absolute;
            top: 3px;
            left: 37px;
            width: 6px;
            height: 18px;
            border-radius: 20%;
            background: #2c3e50;
        }

        .loader div:nth-child(1) { transform: rotate(0deg); animation-delay: -1.1s; }
        .loader div:nth-child(2) { transform: rotate(30deg); animation-delay: -1s; }
        .loader div:nth-child(3) { transform: rotate(60deg); animation-delay: -0.9s; }
        .loader div:nth-child(4) { transform: rotate(90deg); animation-delay: -0.8s; }
        .loader div:nth-child(5) { transform: rotate(120deg); animation-delay: -0.7s; }
        .loader div:nth-child(6) { transform: rotate(150deg); animation-delay: -0.6s; }
        .loader div:nth-child(7) { transform: rotate(180deg); animation-delay: -0.5s; }
        .loader div:nth-child(8) { transform: rotate(210deg); animation-delay: -0.4s; }
        .loader div:nth-child(9) { transform: rotate(240deg); animation-delay: -0.3s; }
        .loader div:nth-child(10) { transform: rotate(270deg); animation-delay: -0.2s; }
        .loader div:nth-child(11) { transform: rotate(300deg); animation-delay: -0.1s; }
        .loader div:nth-child(12) { transform: rotate(330deg); animation-delay: 0s; }

        @keyframes rotate {
            0% { opacity: 1; }
            100% { opacity: 0; }
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.5rem;
            font-weight: 600;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
