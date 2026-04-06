<?php 
require_once "../../verifications/verifier_session.php";
require_once "../../verifications/csrf_erreur.php";

// Vérification : uniquement les clients ont accès à cette page
verifierAcces(['client']);

$Nom = $_SESSION['utilisateur']['Nom'];
$Prenom = $_SESSION['utilisateur']['Prenom'];

// Gestion de la commande
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        gererErreurCSRF();
        exit;
    }

    $IdPlat = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    if ($IdPlat === false) {
        header("Location: ../index.php");
        exit;
    }

    require_once "../../omg_food_bd/bd_omg_food.php";

    $sqlStock = "SELECT QuantiteRestante FROM plats WHERE IdPlat = ?";
    $queryStock = $connexion->prepare($sqlStock);
    $queryStock->execute([$IdPlat]);
    $platStock = $queryStock->fetch(PDO::FETCH_ASSOC);

    if ($platStock['QuantiteRestante'] <= 0) {
        echo "<script>alert('Ce plat est épuisé'); window.location.href ='../index.php';</script>";
        exit();
    }

    $sqlPlat = "SELECT IdPlat, NomPlat, Prix, Description, Photo FROM plats WHERE IdPlat = ?";
    $queryPlat = $connexion->prepare($sqlPlat);
    $queryPlat->execute([$IdPlat]);
    $plat1 = $queryPlat->fetch(PDO::FETCH_ASSOC);

    if (!$plat1) {
        echo "Aucun plat à afficher";
        exit();
    }
} 
else 
{
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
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
    <style>
        .menu_head
         {
             background: linear-gradient(to right, #000000, #434343);
         }
         * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
        }
        .commande {
            text-align: center;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 30px auto;
            max-width: 500px;
        }
        .commande img {
            max-width: 100%;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .commande-details {
            text-align: center;
        }
        .commande-prix {
            color: #ff5722;
            font-weight: bold;
        }
        .quantity-controls {
            display: flex;
            justify-content: center;
            margin: 15px 0;
        }
        .quantity-button {
            width: 40px;
            height: 40px;
            font-size: 20px;
            background-color: #ff5722;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .quantity-button:hover {
            background-color: #e64a19;
        }
        #quantity {
            width: 60px;
            text-align: center;
            font-size: 18px;
            margin: 0 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .delivery-option {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 15px 0;
        }
        .delivery-option input {
            display: none;
        }
        .delivery-option label {
            cursor: pointer;
            font-size: 18px;
            color: #555;
            display: flex;
            align-items: center;
        }
        .delivery-option label i {
            font-size: 24px;
            margin-right: 10px;
        }
        .delivery-option input:checked + label i {
            color: #ff5722;
        }
        .btn-commander {
            background-color: #4caf50;
            color: white;
            padding: 10px 20px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-commander:hover {
            background-color: #45a049;
        }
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
    </style>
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
    

    <section class="commande">
      <!--DEBUT BOUTTON PRECEDENT ET EMPECHER LE RENVOI DU FORMULAIRE-->
<div class="return-container">
  <a href="../index.php" class="return-link">
    <i class="fas fa-home"></i>
  </a>
</div>
<!--FIN BOUTTON PRECEDENT ET EMPECHER LE RENVOI DU FORMULAIRE-->
        <img src="../restaurants/stock/<?php echo $plat1['Photo']; ?>" alt="Image du plat">
        <div class="commande-details">
            <h3><?php echo $plat1['NomPlat']; ?></h3>
            <p><?php echo $plat1['Description']; ?></p>
            <p class="commande-prix">Prix : <?php echo $plat1['Prix']; ?> FCFA</p>

            <form method="POST" action="traitement_commande.php">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="id" value="<?php echo $plat1['IdPlat']; ?>">

                <div class="delivery-option">
                    <input type="checkbox" name="livraison" id="deliveryCheckbox">
                    <label for="deliveryCheckbox">
                        <i class="fas fa-motorcycle"></i> Livraison <span style="font-size:90%; font-weight:bold; color:#ff6b6b; font-style=italic;"> (cliquer ici)</span>
                    </label>
                </div>

                <div class="quantity-controls">
                    <button type="button" class="quantity-button" onclick="decreaseQuantity()">-</button>
                    <input type="number" id="quantity" name="quantite" value="1" min="1" readonly>
                    <button type="button" class="quantity-button" onclick="increaseQuantity()">+</button>
                </div>

                <button type="submit" class="btn-commander">Commander</button>
            </form>
        </div>
    </section>

    <script>
        function increaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            quantityInput.value = parseInt(quantityInput.value) + 1;
        }

        function decreaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            if (quantityInput.value > 1) {
                quantityInput.value = parseInt(quantityInput.value) - 1;
            }
        }


     
  
    </script>
</body>
</html>
