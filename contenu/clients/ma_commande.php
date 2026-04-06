<?php 
    session_start();
   
   //************** l'utilisateur ne peut pas accéder à sa page sans se connecter au préalable ***************/
   if(!isset($_SESSION['utilisateur']['Id']))
   {
       echo("<script>
               window.location.href='../index.php';
             </script>"); 
   }

    $Nom=$_SESSION['utilisateur']['Nom'];
    $Prenom=$_SESSION['utilisateur']['Prenom'];    
  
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
  <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">

  <link rel="shortcut icon" href="../framework/images/favicon.png" type="">

  <title> OMG FOOD </title>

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

</head>

<body>
  <div class="menu_head">
    
    <!-- header section strats -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="index.php">
            <span style="font-family: 'Lobster', cursive;">
               OMG FOOD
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
                <a class="nav-link" href="about.php">À propos</a>
              </li>
             
            </ul>
            <div class="user_option">
              <a href="profil_client.php" title="Profil" class="user_link">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span style="color:white; margin-left: 10px; display: inline-block; vertical-align: middle; max-width: 120px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-family: 'Lobster', cursive;">
                    <?php echo $Prenom . ' ' . $Nom; ?>
                </span>
              </a>
              <a class="cart_link" href="panier_client.php" title="Panier">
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
              
              <a href="../../connexion/transition_deconnexion.php" class="order_online">
                Déconnexion
              </a>
            </div>
          </div>
        </nav>
      </div>
    </header>
   
  </div>

 <!----------SECTION COMMANDE------------>
 <?php 
if (isset($_GET['id']) && !empty($_GET['id'])) 
{
    // Je récupère l'ID du plat depuis l'URL
    $IdCmd = filter_var($_GET['id'], FILTER_VALIDATE_INT); // Convertir et valider l'ID

    if ($IdCmd === false) {
        // Dans le cas où l'ID n'est pas valide
        header("Location: ../index.php"); // Je redirige vers la page d'accueil
        exit;   
    }

    require_once "../../omg_food_bd/bd_omg_food.php";

    // Requête pour récupérer les informations de la commande et du livreur
    $sql = "SELECT c.IdCommande, c.IdRestaurant, p.NomPlat, c.Quantite, u.Prenom AS NomClient, u.Nom AS PrenomClient, 
                   u.Telephone, c.Cree_le, p.Prix, p.Photo, c.Cout_total, c.Statut, l.Localisation, 
                   lu.Prenom AS NomLivreur, lu.Nom AS PrenomLivreur, lu.Telephone AS TelephoneLivreur, 
                   IF(l.IdLivraison IS NOT NULL, 'OUI', '') AS Livraison 
            FROM commandes c
            JOIN plats p ON c.IdPlat = p.IdPlat
            JOIN utilisateurs u ON c.IdUtilisateur = u.IdUtilisateur
            LEFT JOIN livraisons l ON c.IdCommande = l.IdCommande
            LEFT JOIN utilisateurs lu ON l.IdLivreur = lu.IdUtilisateur
            WHERE c.IdCommande = ?";

    $query = $connexion->prepare($sql);
    $query->execute(array($IdCmd));
    $commande = $query->fetch(PDO::FETCH_ASSOC);

    $IdResto=$commande['IdRestaurant'];

    //REQUETE POUR RECUPERER LE NOM DU RESTO
    $sql_resto = "SELECT NomResto FROM restaurants WHERE IdRestaurant=?";
    $query_resto = $connexion->prepare($sql_resto);
    $query_resto->execute(array($IdResto));
    $resto = $query_resto->fetch(PDO::FETCH_ASSOC);


?>

<section class="offer_section layout_padding-bottom">
    <div class="offer_container">
        <div class="container">
            <h1><a href="mes_commandes.php"> Voir la liste de mes commandes éffectuées</a></h1>
            <?php if ($commande): 
                $statut = htmlspecialchars($commande['Statut']);
                if ($statut === 'en attente') {
                    $statut = 'en préparation';
                }?>
                <div class="commande-details">
                    <h2>Détails de la commande #<?= htmlspecialchars($commande['IdCommande']).' - '. htmlspecialchars($resto['NomResto']) ?></h2>
                    <div class="item">
                        <img src="../restaurants/stock/<?= htmlspecialchars($commande['Photo']) ?>" alt="<?= htmlspecialchars($commande['NomPlat']) ?>" class="plat-image">
                        <div class="item-info">
                            <h3><?= htmlspecialchars($commande['NomPlat']) ?></h3>
                            <p>Quantité : <?= htmlspecialchars($commande['Quantite']) ?></p>
                            <p>Prix : <?= htmlspecialchars($commande['Prix']) ?> FCFA</p>
                            <p>Cout total : <?= htmlspecialchars($commande['Cout_total']) ?> FCFA</p>
                            <p style="color:green; font-weight:bold;">Statut : <?php echo $statut; ?></p>
                            <p>Livraison : <?= htmlspecialchars($commande['Livraison']) ?></p>
                            <p>Adresse : <?= isset($commande['Localisation']) ? htmlspecialchars($commande['Localisation']) : 'Non spécifiée' ?></p>
                        </div>
                    </div>
                    <div class="livreur-info">
                        <h4>Informations sur le livreur :</h4>
                        <p>
                            Nom : 
                            <?= isset($commande['PrenomLivreur']) && $commande['PrenomLivreur'] !== null ? htmlspecialchars($commande['PrenomLivreur']) : 'Prénom non attribué' ?> 
                            <?= isset($commande['NomLivreur']) && $commande['NomLivreur'] !== null ? htmlspecialchars($commande['NomLivreur']) : 'Nom non attribué' ?>
                        </p>                    
                        <p>
                            Téléphone : 
                            <?= isset($commande['TelephoneLivreur']) && $commande['TelephoneLivreur'] !== null ? htmlspecialchars($commande['TelephoneLivreur']) : 'Téléphone non attribué' ?>
                        </p>
                   
                    </div>
                </div>
            <?php else: ?>
                <p>Aucune commande trouvée.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php } ?>

  
  <!-- end food section -->

  <!-- about section -->

  <section class="about_section layout_padding">
    <div class="container  ">

      <div class="row">
        <div class="col-md-6 ">
          <div class="img-box">
            <img src="images/about-img.png" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
                Découvrir
              </h2>
            </div>
            <p>
              Pour en savoir plus sur nos délices et découvrir toutes nos spécialités, 
              plongez dans notre menu et laissez-vous séduire par des saveurs exceptionnelles !
            </p>
            <a href="">
              En savoir plus
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="footer_section">
    <div class="container">
      <div class="row">
        <div class="col-md-4 footer-col">
          <div class="footer_contact">
            <h4>
              Contactez-nous
            </h4>
            <div class="contact_link_box">
              <a href="">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>
                  Tambacounda
                </span>
              </a>
              <a href="">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>
                  774733990
                </span>
              </a>
              <a href="">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span>
                  omgfood@gmail.com
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <div class="footer_detail">
            <a href="" class="footer-logo">
              Social  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-hand-thumbs-up" viewBox="0 0 16 16">
                       <path d="M8.864.046C7.908-.193 7.02.53 6.956 1.466c-.072 1.051-.23 2.016-.428 2.59-.125.36-.479 1.013-1.04 1.639-.557.623-1.282 1.178-2.131 1.41C2.685 7.288 2 7.87 2 8.72v4.001c0 .845.682 1.464 1.448 1.545 1.07.114 1.564.415 2.068.723l.048.03c.272.165.578.348.97.484.397.136.861.217 1.466.217h3.5c.937 0 1.599-.477 1.934-1.064a1.86 1.86 0 0 0 .254-.912c0-.152-.023-.312-.077-.464.201-.263.38-.578.488-.901.11-.33.172-.762.004-1.149.069-.13.12-.269.159-.403.077-.27.113-.568.113-.857 0-.288-.036-.585-.113-.856a2 2 0 0 0-.138-.362 1.9 1.9 0 0 0 .234-1.734c-.206-.592-.682-1.1-1.2-1.272-.847-.282-1.803-.276-2.516-.211a10 10 0 0 0-.443.05 9.4 9.4 0 0 0-.062-4.509A1.38 1.38 0 0 0 9.125.111zM11.5 14.721H8c-.51 0-.863-.069-1.14-.164-.281-.097-.506-.228-.776-.393l-.04-.024c-.555-.339-1.198-.731-2.49-.868-.333-.036-.554-.29-.554-.55V8.72c0-.254.226-.543.62-.65 1.095-.3 1.977-.996 2.614-1.708.635-.71 1.064-1.475 1.238-1.978.243-.7.407-1.768.482-2.85.025-.362.36-.594.667-.518l.262.066c.16.04.258.143.288.255a8.34 8.34 0 0 1-.145 4.725.5.5 0 0 0 .595.644l.003-.001.014-.003.058-.014a9 9 0 0 1 1.036-.157c.663-.06 1.457-.054 2.11.164.175.058.45.3.57.65.107.308.087.67-.266 1.022l-.353.353.353.354c.043.043.105.141.154.315.048.167.075.37.075.581 0 .212-.027.414-.075.582-.05.174-.111.272-.154.315l-.353.353.353.354c.047.047.109.177.005.488a2.2 2.2 0 0 1-.505.805l-.353.353.353.354c.006.005.041.05.041.17a.9.9 0 0 1-.121.416c-.165.288-.503.56-1.066.56z"/>
                     </svg>  Restez Connecté avec Nous !
            </a>
            <p>
              Suivez-nous sur les réseaux sociaux pour ne rien manquer de nos dernières offres exclusives et nouveautés !
            </p>
            <div class="footer_social">
              <a href="">
                <i class="fa fa-facebook" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-twitter" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-linkedin" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-instagram" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-pinterest" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <h4>
            Horaires
          </h4>
          <p>
            Tous les jours
          </p>
          <p>
            08H - 00H
          </p>
        </div>
      </div>
      <div class="footer-info">
        <p>
          &copy; <span id="displayYear"></span> Tous droits réservés à
          <a href="">OMG FOOD</a><br><br>
          &copy; <span id="displayYear"></span> Distribué par
          <a href="" target="_blank">OMG</a>
        </p>
      </div>
    </div>
  </footer>
  <!-- footer section -->

  <!-- jQery -->
  <script src="framework/js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script src="framework/js/bootstrap.js"></script>
  <!-- owl slider -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!-- isotope js -->
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  <!-- nice select -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <!-- custom js -->
  <script src="framework/js/custom.js"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->

</body>


</html>

<style>

.menu_head
{
    background: linear-gradient(to right, #000000, #434343);
}

.offer_section {
    padding: 40px 0;
    background-color: #f8f8f8; /* Couleur de fond proche du blanc */
}

.commande-details {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin-top: 20px;
    transition: transform 0.3s ease;
}

.commande-details:hover {
    transform: translateY(-5px);
}

.item {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.plat-image {
    width: 200px; /* Ajustez la taille de l'image selon vos besoins */
    height: auto;
    margin-right: 20px;
    border-radius: 8px;
}

.item-info h3 {
    margin: 0;
    font-size: 1.5rem;
}

.livreur-info {
    margin-top: 20px;
}


</style>
