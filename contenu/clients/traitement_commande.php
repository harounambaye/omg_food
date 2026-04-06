<?php 
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les clients ont accès à cette page
verifierAcces(['client']);

 $Nom=$_SESSION['utilisateur']['Nom'];
 $Prenom=$_SESSION['utilisateur']['Prenom'];    

 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Vérification du token CSRF
  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
      gererErreurCSRF();
      exit();
  }

  // Validation des données
  $idPlat = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
  $quantity = filter_input(INPUT_POST, 'quantite', FILTER_VALIDATE_INT);
  $livraison = filter_input(INPUT_POST, 'livraison', FILTER_VALIDATE_BOOLEAN);

  if (!$idPlat || !$quantity) {
      echo("Données invalides.");
      exit();
  }

    require_once "../../omg_food_bd/bd_omg_food.php"; // Connexion à la base de données

    //REQUETE POUR VERIFIER SI LE PLAT EST EN STOCK
    $sqlStock = ("SELECT QuantiteRestante FROM plats WHERE IdPlat=?");
    $queryStock = $connexion->prepare($sqlStock);
    $queryStock->execute(array($idPlat));
    $platStock = $queryStock->fetch(PDO::FETCH_ASSOC);
    if($platStock['QuantiteRestante']<=0)
    { 
      echo("
            <script>
                alert('Ce plat est épuisé');
                    window.location.href ='../index.php'; 
            </script>
       ");
    }

    //INFORMATIONS DU PLAT ET DU RESTO 
    $sql0 = ("SELECT * FROM plats WHERE IdPlat=?");
    $query0 = $connexion->prepare($sql0);
    $query0->execute(array($idPlat));
    $result0 = $query0->fetch();

    //INFORMATIONS RESTO A PARTIR DU PLAT 
    $sql1 = ("SELECT * FROM restaurants 
              JOIN plats WHERE IdPlat=?");
    $query1 = $connexion->prepare($sql1);
    $query1->execute(array($idPlat));
    $result1 = $query1->fetch();

    $NomResto=$result1['NomResto'];

    $Frais=100;
    $Tot_Frais=$quantity*$Frais;
    $Tot_Prix=$quantity*$result0['Prix'];
    $Montant=$Tot_Prix+$Tot_Frais;
    
} 
else 
{
  header("Location: commander_client_I.php");
  exit;
}


     
?>



<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

  <link rel="shortcut icon" href="../framework/images/favicon.png" type="">

  <title> HM FOOD </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="../framework/css/bootstrap.css" />

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="../framework/css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="../framework/css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="../framework/css/responsive.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">
 
</head>

<body>
  <div class="menu_head">
    
    <!-- header section strats -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="../index.php">
            <span style="font-family: 'Lobster', cursive;">
               HM FOOD
            </span>
          </a>


          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""> </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  mx-auto ">
              <li class="nav-item active">
                <a class="nav-link" href="../index.php">Accueil <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="mes_commandes.php">Mes Commandes</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../about.php">À propos</a>
              </li>
             
            </ul>
            <div class="user_option">
              <a href="profil_client.php" title="Profil" class="user_link">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span style="color:white; margin-left: 10px; display: inline-block; vertical-align: middle; max-width: 120px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-family: 'Lobster', cursive;">
                    <?php echo $Prenom . ' ' . $Nom; ?>
                </span>
              </a>
              <a class="cart_link" href="clients/panier_client.php" title="Panier">
                <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 456.029 456.029" style="enable-background:new 0 0 456.029 456.029;" xml:space="preserve">
                  <g>
                    <g>
                      <path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248
                   c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" />
                    </g>
                  </g>
                  <g>
                    <g>
                      <path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48
                   C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064
                   c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4
                   C457.728,97.71,450.56,86.958,439.296,84.91z" />
                    </g>
                  </g>
                  <g>
                    <g>
                      <path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296
                   c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" />
                    </g>
                  </g>
                </svg>
              </a>
              
              <a href="../../connexion/desauthentification.php" class="order_online">
                Déconnexion
              </a>
            </div>
          </div>
        </nav>
      </div>
    </header>
  </div>
  <div class="conteneur">
<!--DEBUT BOUTTON PRECEDENT ET EMPECHER LE RENVOI DU FORMULAIRE-->
<div class="return-container">
  <a href="../index.php" class="return-link">
    <i class="fas fa-home"></i>
  </a>
</div>
<!--FIN BOUTTON PRECEDENT ET EMPECHER LE RENVOI DU FORMULAIRE-->

    <!-- Récapitulatif de la commande -->
    <div class="resume-commande">
        <img src="../restaurants/stock/<?php echo $result0['Photo']; ?>" alt="Image de la commande">
        <h2><?php echo $result0['NomPlat']; ?></h2>
        <p><?php echo $result0['Description']; ?></p>
        <p class="prix"><?php echo $result0['Prix']; ?> FCFA</p>
    </div>

    <!-- Résumé des frais -->
    <div class="total-frais">
        <p><strong><?php echo $NomResto; ?> </strong></p>
        <p>Nombre:<?php echo $quantity; ?></p>
        <p>Total : <?php echo $Tot_Prix; ?> FCFA</p>
        <p>Frais : <?php echo $Tot_Frais; ?> FCFA</p>
        <p><strong>Vous allez être débité de <span style="color:#ff6b6b;"> <?php echo $Montant; ?> FCFA</span> pour cette commande.</strong></p>
        <p>Merci de vous assurer que ce montant est disponible sur votre compte.</p>
        <p>Vous recevrez la confirmation de vos commandes après le paiement.</p>
    </div>
    


    <!-- ADRESSE DE LIVRAISON ET Choix du moyen de paiement -->
  <div class="moyens-paiement">
    <form action="commande_confirmer.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        <input type="hidden" value=<?php echo $idPlat ?> name="id">
        <input type="hidden" value=<?php echo $quantity ?> name="quantite">
        <input type="hidden" value=<?php echo $Montant ?> name="montant">
        <input type="hidden" value=<?php echo $Tot_Frais ?> name="frais">
        <?php if($livraison!=false){?>
        <h3 style="font-style:italic; font-weight:bold; color:#ff6b6b;">Vous avez opter pour une de livraison, saisir l'adresse</h3>
                <input type="text" name="adresse_livraison" placeholder="Adresse de livraison" required style="width:100%; margin-bottom:3%; border-top:none; border-right:none; border-left:none; font-style:italic;">
        <?php } ?>
        <h3>Merci de choisir un moyen de paiement</h3>
            <label>
                <input type="radio" name="moyen_paiement" value="wave" required>
                Wave <img src="images/wave.png" alt="Wave" class="opm">
            </label>
            <label>
                <input type="radio" name="moyen_paiement" value="orange_money" required>
                Orange Money <img src="images/om.png" alt="Orange Money" class="opm">
            </label>
            <button type="submit" class="btn-soumettre">Payer</button>
        </form>
    </div>
</div>

</body>

</html>

    <style>

      /*DEBUT SYLE BOUTTON PRECEDENT*/
         .return-container {
           text-align: center;
           margin-top: 20px;
         }

         .return-link {
           display: inline-flex;
           align-items: center;
           padding: 8px 8px;
           background-color: #ff5722;
           color: white;
           text-decoration: none;
           border-radius: 30px;
           transition: background-color 0.3s, transform 0.3s;
         }

         .return-link i {
           font-size:120%;
         }

         .return-link:hover {
           background-color: #e64a19;
           transform: scale(1.05);
         }

         @media (max-width: 600px) {
           .return-link {
             font-size: 14px;
             padding: 8px 8px;
           }
           .return-link i {
             font-size: 18px;
           }
         }

      /*FIN STYLE BOUTTON PRECEDENT*/

        .menu_head
         {
             background: linear-gradient(to right, #000000, #434343);
         }

    /*RECAPITULATIF CMD*/
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f9f9f9;
           
        }

        .conteneur {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .resume-commande {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }

        .resume-commande img {
            width: 100%;
            max-width: 300px;
            height: auto;
            margin-bottom: 15px;
            border-radius: 10px;
        }

        .resume-commande h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .resume-commande p {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .prix {
            font-weight: bold;
            font-size: 18px;
            color: #333;
        }

        .total-frais {
            background-color: #f1f1f1;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .total-frais p {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .moyens-paiement {
            margin-bottom: 20px;
        }

        .moyens-paiement h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .moyens-paiement label {
            display: block;
            margin-bottom: 10px;
            cursor: pointer;
            font-size: 16px;
        }

        .moyens-paiement img {
            width: 40px;
            height: auto;
            border-radius:5px;
            margin-left: 10px;
        }

        .btn-soumettre {
            display: block;
            width: 100%;
            background-color: #2ecc71;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        label
        {
            background-color:wheat;
        }
       
        .btn-soumettre:hover {
            background-color: #27ae60;
        }

        @media (max-width: 600px) {
            .conteneur {
                padding: 15px;
            }

            .resume-commande img {
                max-width: 100%;
            }

            .btn-soumettre {
                padding: 12px;
            }
        }
 /*FIN RECAPITULATIF CMD*/

    </style>
