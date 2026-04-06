<?php 
 require_once "../../verifications/verifier_session.php";
 
 // Vérification : uniquement les clients ont accès à cette page
 verifierAcces(['client']);

    $Nom=$_SESSION['utilisateur']['Nom'];
    $Prenom=$_SESSION['utilisateur']['Prenom'];    
    $IdUtilisateur=$_SESSION['utilisateur']['Id'];
  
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
              <li class="nav-item">
                <a class="nav-link" href="../index.php">Accueil <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item active">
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
              
              <a href="../../connexion/desauthentification.php" class="order_online">
                Déconnexion
              </a>
            </div>
          </div>
        </nav>
      </div>
    </header>
   
  </div>
<!--DEBUT BOUTTON PRECEDENT ET EMPECHER LE RENVOI DU FORMULAIRE-->
          <div class="return-container">
            <a href="../index.php" class="return-link">
            <i class="fas fa-home"></i>
            </a>
          </div>
<!--FIN BOUTTON PRECEDENT ET EMPECHER LE RENVOI DU FORMULAIRE-->

 <!----------SECTION COMMANDE------------>
 <!--// Requête pour récupérer toutes les commandes d'un  -->
 <?php 
require_once "../../omg_food_bd/bd_omg_food.php";

// Initialisation de la variable commandes
$commandes = [];

// Récupérer l'ID de l'utilisateur depuis la session
$IdUtilisateur = $_SESSION['utilisateur']['Id'];

$sql = "SELECT c.IdCommande, c.IdRestaurant, p.IdPlat, p.NomPlat, c.Quantite, 
               u.Prenom AS NomClient, u.Nom AS PrenomClient, 
               u.Telephone, c.Cree_le, p.Prix, p.Photo, 
               c.Cout_total, c.Statut, l.Localisation, 
               lu.Prenom AS NomLivreur, lu.Nom AS PrenomLivreur, 
               lu.Telephone AS TelephoneLivreur, 
               IF(l.IdLivraison IS NOT NULL, 'OUI', '') AS Livraison,
               r.NomResto  -- Ajout du nom du restaurant
        FROM commandes c 
        JOIN plats p ON c.IdPlat = p.IdPlat
        JOIN utilisateurs u ON c.IdUtilisateur = u.IdUtilisateur
        LEFT JOIN livraisons l ON c.IdCommande = l.IdCommande
        LEFT JOIN utilisateurs lu ON l.IdLivreur = lu.IdUtilisateur
        LEFT JOIN restaurants r ON c.IdRestaurant = r.IdRestaurant  -- Ajout de la jointure avec la table restaurants
        WHERE c.IdUtilisateur = ? AND c.Paiement='effectue' ORDER BY c.Modifie_le DESC";

$query = $connexion->prepare($sql);
$query->execute(array($IdUtilisateur)); // Remplace $IdUtilisateur par l'ID du client
$commandes = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="offer_section layout_padding-bottom">
    <div class="offer_container">
        <div class="container">
            <h1 style="text-align:center; font-weight:bold;">MES COMMANDES</h1>
            <div class="row" id="commandesRow">
                <?php foreach ($commandes as $commande): 
                    $statut = htmlspecialchars($commande['Statut']);
                    if ($statut === 'en attente') {
                        $statut = 'en préparation';
                    }
                    ?>
                    <div class="col-md-4">
                        <div class="order_card" style="border: 1px solid #ccc; border-radius: 10px; padding: 15px; margin: 10px; transition: transform 0.2s;">
                            <h2><?php echo htmlspecialchars($commande['NomPlat']); ?></h2>
                            <img src="../restaurants/stock/<?php echo htmlspecialchars($commande['Photo']); ?>" alt="<?php echo htmlspecialchars($commande['NomPlat']); ?>" style="width: 100%; border-radius: 10px; height: 200px; object-fit: cover;">
                            <p><strong>Commande: #<?php echo htmlspecialchars($commande['IdCommande']); ?></strong></p>
                            <p>Quantité: <?php echo htmlspecialchars($commande['Quantite']); ?></p>
                            <p>Prix: <?php echo htmlspecialchars($commande['Prix']); ?> FCFA</p>
                            <p>Coût total: <?php echo htmlspecialchars($commande['Cout_total']); ?> FCFA</p>
                            <p style="font-weight:bold; color:green;">Statut: <?php echo $statut; ?></p>
                            <p>Livraison: <?php echo htmlspecialchars($commande['Livraison']); ?></p>
                            <p><strong>Commande effectuée le :</strong> <?php echo htmlspecialchars($commande['Cree_le']); ?></p>
                            <p><strong>Resto :</strong> <?php echo htmlspecialchars($commande['NomResto']); ?></p>
                            <p><strong>Livré par :</strong> <?php echo htmlspecialchars($commande['NomLivreur'] . ' ' . $commande['PrenomLivreur']); ?></p>
                            <p>
                                <form action="avis.php" method="POST" style="text-align:center; font-weight:bold;">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($commande['IdPlat']); ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <button type="submit" style="background: none; border: none; color: inherit; font: inherit; cursor: pointer;">
                                        <i class="far fa-star"></i> Laisser un avis
                                    </button>
                                </form>
                            </p>


                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function actualiserCommandes() {
        $.ajax({
            url: 'cmd_temps_reel.php', // Remplacez par le chemin vers le fichier PHP qui renvoie les commandes
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                console.log(data); // Afficher les données dans la console pour le débogage
                var row = $('#commandesRow');
                row.empty(); // Vider le contenu actuel
                
                if (data.length === 0) {
                    row.html('<p>Aucune commande trouvée.</p>');
                    return;
                }

                data.forEach(function(commande) {
                    var statut = commande.Statut === 'en attente' ? 'en préparation' : commande.Statut;
                    var html = `
                        <div class="col-md-4">
                            <div class="order_card" style="border: 1px solid #ccc; border-radius: 10px; padding: 15px; margin: 10px; transition: transform 0.2s;">
                                <h2>${commande.NomPlat || 'Plat inconnu'}</h2>
                                <img src="../restaurants/stock/${commande.Photo || 'placeholder.jpg'}" alt="${commande.NomPlat || 'Plat inconnu'}" style="width: 100%; border-radius: 10px; height: 200px; object-fit: cover;">
                                <p><strong>Commande: #${commande.IdCommande || 'Inconnue'}</strong></p>
                                <p>Quantité: ${commande.Quantite || 0}</p>
                                <p>Prix: ${commande.Prix || 0} FCFA</p>
                                <p>Coût total: ${commande.Cout_total || 0} FCFA</p>
                                <p style="font-weight:bold; color:green;">Statut: ${statut}</p>
                                <p>Livraison: ${commande.Livraison || 'Non spécifié'}</p>
                                <p><strong>Commande effectuée le :</strong> ${commande.Cree_le || 'Inconnu'}</p>
                                <p><strong>Resto :</strong> ${commande.NomResto || 'Inconnu'}</p>
                                <p><strong>Livré par :</strong> ${commande.NomLivreur || 'Inconnu'} ${commande.PrenomLivreur || ''}</p>
                                <p>
                                    <form action="avis.php" method="POST" style="text-align:center; font-weight:bold;">
                                        <input type="hidden" name="id" value="${commande.IdPlat}">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <button type="submit" style="background:none; border:none; color:#007BFF; cursor:pointer;">
                                            <i class="far fa-star"></i> Laisser un avis
                                        </button>
                                    </form>
                                </p>

                            </div>
                        </div>
                    `;
                    row.append(html);
                });
            },
            error: function(xhr, status, error) {
                console.error("Erreur lors de la récupération des commandes:", error);
            }
        });
    }

    $(document).ready(function() {
        setInterval(actualiserCommandes, 5000); // Appel toutes les 5 secondes
    });
</script>
    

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
                  hm@gmail.com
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
          <a href="">HM FOOD</a><br><br>
          &copy; <span id="displayYear"></span> Distribué par
          <a href="" target="_blank">HM</a>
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

.order_card:hover 
{
    transform: scale(1.05);
}


</style>
