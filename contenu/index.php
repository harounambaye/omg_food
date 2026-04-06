<?php
session_start();
// Inclusion des vérifications de session et de CSRF

require_once "../verifications/csrf_erreur.php";

// Initialisation des variables
$Nom = '';
$Prenom = '';
$log = "Connexion";
$url_log = $url_profil = $url_comdI = $cmd = $url_panier = $url_mes_cmd = $url_cmdplus = "../connexion/connexion_user.php";

// Si l'utilisateur est connecté
if (isset($_SESSION['utilisateur']['Id']) && $_SESSION['utilisateur']['Role']==='client') 
{
   
    $Nom = $_SESSION['utilisateur']['Nom'];
    $Prenom = $_SESSION['utilisateur']['Prenom'];
    $log = "Déconnexion";
    $url_log = "../connexion/desauthentification.php";
    $url_profil = "clients/profil_client.php";
    $url_comdI = $cmd = "clients/commander_client_I.php";
    $url_panier = "clients/panier_client.php";
    $url_mes_cmd = "clients/mes_commandes.php";
    $url_cmdplus = "voir_plus.php";
}

// Vérification du token CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) 
    {
        gererErreurCSRF();
    }
} 


?>



<?php

require_once "../omg_food_bd/bd_omg_food.php";

// Fonction pour vérifier si un restaurant est actif
function estRestaurantActif($connexion, $IdRestaurant) {
    $sql = "SELECT ActifRestaurant FROM restaurants WHERE IdRestaurant = ?";
    $query = $connexion->prepare($sql);
    $query->execute([$IdRestaurant]);
    $restaurant = $query->fetch(PDO::FETCH_ASSOC);
    return $restaurant && $restaurant['ActifRestaurant'] == 1;
}

// Fonction pour récupérer les plats d'un restaurant spécifique
function recupererPlatsParRestaurant($connexion, $IdRestaurant) {
    $sql = "SELECT IdPlat, IdRestaurant, NomPlat, QuantiteInitiale, QuantiteRestante, Prix, Description, Photo, Actif FROM plats WHERE IdRestaurant = ? AND Actif = 1";
    $query = $connexion->prepare($sql);
    $query->execute([$IdRestaurant]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

// Récupération des plats en fonction de l'ID du restaurant
$plats = [];

if (isset($_POST['IdRestaurant']) && !empty($_POST['IdRestaurant'])) {
    $IdRestaurant_envoye = filter_var($_POST['IdRestaurant'], FILTER_VALIDATE_INT);

    if ($IdRestaurant_envoye !== false && estRestaurantActif($connexion, $IdRestaurant_envoye)) {
        $plats = recupererPlatsParRestaurant($connexion, $IdRestaurant_envoye);
    }
}

// Si aucun plat n'est trouvé, récupérer les plats des restaurants actifs
if (empty($plats)) {
    $sql = "SELECT p.IdPlat, p.IdRestaurant, p.NomPlat, p.QuantiteInitiale, p.QuantiteRestante, p.Prix, p.Description, p.Photo, p.Actif 
            FROM plats p
            JOIN restaurants r ON p.IdRestaurant = r.IdRestaurant
            WHERE r.ActifRestaurant = 1 AND p.Actif = 1
            LIMIT 15";
    $query = $connexion->prepare($sql);
    $query->execute();
    $plats = $query->fetchAll(PDO::FETCH_ASSOC);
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

  <link rel="shortcut icon" href="framework/images/favicon.png" type="">

  <title> HM FOOD </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="framework/css/bootstrap.css" />

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="framework/css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="framework/css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="framework/css/responsive.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">

</head>

<body>
  <div class="hero_area">
    <div class="bg-box">
      <img src="framework/images/hero-bg.jpg" alt="">
    </div>
    <!-- header section strats -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="index.php">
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
                <a class="nav-link" href="index.php">Accueil <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo $url_mes_cmd; ?>">Mes Commandes</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="about.php">À propos</a>
              </li>
             
            </ul>
            <div class="user_option">
              <a href="<?php echo $url_profil; ?>" title="Profil" class="user_link">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span style="color:white; margin-left: 10px; display: inline-block; vertical-align: middle; max-width: 120px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-family: 'Lobster', cursive; text-align: center;">
                    <?php echo htmlspecialchars($Prenom . ' ' . $Nom); ?>
                </span>

              </a>
              <a class="cart_link" href="<?php echo $url_panier; ?>" title="Panier">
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
              
              <a href="<?php echo $url_log; ?>" class="order_online">
                <?php echo $log; ?>
              </a>
            </div>
          </div>
        </nav><h4 style="color:white"><?php echo $Prenom.' '.$Nom;?></h4>
      </div>
    </header>
    <!-- end header section -->
    <!-- slider section -->
    <section class="slider_section ">
      <div id="customCarousel1" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>
                      Fast Food Restaurant
                    </h1>                       
                    <p>
                      Chez HM Fast Food, savourez des burgers juteux, des frites croustillantes, et des boissons rafraîchissantes. Essayez aussi nos spécialités locales, comme le sandwich au poulet rôti et les croquettes de fromage artisanales.
                    </p>
                    <div class="btn-box">
                      <a href="<?php echo $url_cmdplus; ?>" class="btn1">
                         Commander maintenant
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item ">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>
                      Fast Food Restaurant
                    </h1>
                    <p>
                       Notre menu rapide et de qualité vous garantit une expérience gourmande et agréable à chaque bouchée.
                    </p>
                    <div class="btn-box">
                      <a href="<?php echo $cmd;?>" class="btn1">
                        Commander maintenant
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>
                      Fast Food Restaurant
                    </h1>
                    <p>
                       De plus, faites-vous livrer partout pour déguster nos délices sans bouger de chez vous.
                    </p>
                    <div class="btn-box">
                      <a href="<?php echo $cmd;?>" class="btn1">
                       Commander maintenant
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <ol class="carousel-indicators">
            <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
            <li data-target="#customCarousel1" data-slide-to="1"></li>
            <li data-target="#customCarousel1" data-slide-to="2"></li>
          </ol>
        </div>
      </div>

    </section>
    <!-- end slider section -->
  </div>

  <!-- A Afficher pour le user qui s'est connecté -->
<?php if(isset($_SESSION['utilisateur']['Id']) && $_SESSION['utilisateur']['Role']==='client'){?>
  
  <section class="offer_section layout_padding-bottom">
  <div class="offer_container">
    <div class="container">
      <div class="row">
        <div class="col-md-5">
          <div class="box">
            <h2>Vos repas livrés chez vous en un clic !</h2>
          </div>
        </div>
        <div class="col-md-7">
          <div class="box">
            <div class="input-container">
              <input type="hidden" id="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
              <input id="search_input" type="text" placeholder="Nom du restaurant" />
              <i class="fa fa-search"></i>
            </div>
            <!-- Liste des résultats -->
            <ul id="results_list"></ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.getElementById("search_input").addEventListener("input", function () {
    let searchQuery = this.value;
    let resultsList = document.getElementById("results_list");
    let csrfToken = document.getElementById("csrf_token").value;

    // Si la barre de recherche est vide, on efface les résultats
    if (searchQuery.length === 0) {
      resultsList.innerHTML = ''; // Vider la liste des résultats
      return;
    }

    // Requête au serveur si au moins 1 caractère est saisi
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "recherche/search_restaurants.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
      if (xhr.readyState === 4 && xhr.status === 200) {
        let results = JSON.parse(xhr.responseText);
        resultsList.innerHTML = ''; // Réinitialiser la liste avant d'ajouter les résultats

        // Afficher chaque restaurant correspondant
        results.forEach(function (restaurant) {
          let listItem = document.createElement("li");
          listItem.textContent = restaurant.NomResto;
          listItem.classList.add("result-item");

          // Quand on clique sur un restaurant, redirection vers la page avec l'IdRestaurant via POST
          listItem.addEventListener("click", function () {
          let form = document.createElement("form");
          form.method = "POST";
          form.action = "index.php";

          let input = document.createElement("input");
          input.type = "hidden";
          input.name = "IdRestaurant";
          input.value = restaurant.IdRestaurant;

          // Ajouter le token CSRF au formulaire
          let csrfInput = document.createElement("input");
          csrfInput.type = "hidden";
          csrfInput.name = "csrf_token";
          csrfInput.value = csrfToken; // Assure-toi que cette variable contient le token CSRF valide

          form.appendChild(input);
          form.appendChild(csrfInput);

          document.body.appendChild(form);
          form.submit();
        });


                  resultsList.appendChild(listItem);
                });
              }
            };

    // Envoyer le paramètre en POST avec le token CSRF
    xhr.send("query=" + encodeURIComponent(searchQuery) + "&csrf_token=" + encodeURIComponent(csrfToken));
  });
</script>
<!---------DEBUT BREAKFAST ET LUNCH---------->
    <div class="menu-container">
        <form action="menu.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <input type="hidden" name="action" value="choix_menu">
            <input type="hidden" name="choix" value="B">
            <button type="submit" class="menu-button breakfast">
                <i class="fas fa-coffee"></i> Breakfast
            </button>
        </form>

        <form action="menu.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <input type="hidden" name="action" value="choix_menu">
            <input type="hidden" name="choix" value="L">
            <button type="submit" class="menu-button lunch">
                <i class="fas fa-utensils"></i> Lunch
            </button>
        </form>
    </div>
<!---------FIN BREAKFAST ET LUNCH---------->

  <section class="food_section layout_padding-bottom">
      <div class="heading_container heading_center">
        <h2 style="font-family: 'Lobster', cursive;
            font-size: 36px;">
          Nos Menus
        </h2>
      </div></br>
<!------------ DEBUT REQUETE POUR AFFICHER LES PLATS----------->
<?php
// Fonction pour vérifier si le restaurant est ouvert
function estOuvert($HoraireOuverture, $HoraireFermeture) {
  $heureActuelle = date("H:i:s");
  // Cas classique où le restaurant ferme le même jour
  if ($HoraireOuverture < $HoraireFermeture) {
      return ($heureActuelle >= $HoraireOuverture && $heureActuelle <= $HoraireFermeture);
  }
  // Cas où le restaurant ferme après minuit
  return ($heureActuelle >= $HoraireOuverture || $heureActuelle <= $HoraireFermeture);
}

// Récupérer tous les IdRestaurant uniques des plats
$idsRestaurants = array_unique(array_column($plats, 'IdRestaurant'));
$idsRestaurants = array_values($idsRestaurants); // Réindexe le tableau

// Préparer la requête pour récupérer les informations de tous les restaurants actifs concernés
$placeholders = implode(',', array_fill(0, count($idsRestaurants), '?'));
$sql = "SELECT r.IdRestaurant, r.NomResto, r.Adresse, r.HoraireOuverture, r.HoraireFermeture 
        FROM restaurants r
        JOIN users_restaurants ur ON ur.IdRestaurant = r.IdRestaurant
        WHERE r.IdRestaurant IN ($placeholders) AND ActifRestaurant = 1";

$query = $connexion->prepare($sql);
$query->execute($idsRestaurants);
$restaurants = $query->fetchAll(PDO::FETCH_ASSOC);

// Créer un tableau associatif pour un accès rapide aux informations des restaurants
$restaurantsAssoc = [];
foreach ($restaurants as $restaurant) {
    $restaurantsAssoc[$restaurant['IdRestaurant']] = $restaurant;
}
?>
<div class="container">
  <div class="row">
  <?php foreach ($plats as $plat): ?>
      <?php
        $restaurant = $restaurantsAssoc[$plat['IdRestaurant']] ?? null;
        // Si les informations du restaurant sont trouvées
        if ($restaurant) {
          $NomResto = $restaurant['NomResto'];
          $Adresse = $restaurant['Adresse'];
          $HoraireOuverture = $restaurant['HoraireOuverture'];
          $HoraireFermeture = $restaurant['HoraireFermeture'];
          
          $estOuvert = estOuvert($HoraireOuverture, $HoraireFermeture);
          if ($estOuvert) {
              $etatRestaurant = 'OUVERT';
              $couleur_heure = '#08CC0A';
              $url_comdOuvert = $url_comdI;
              $url_panierOuvert = 'clients/ajout_panier.php';
          } else {
              $etatRestaurant = 'FERMÉ';
              $couleur_heure = '#FF0000';
              $url_comdOuvert = '#';
              $url_panierOuvert = '#';
          }

        }
      ?>
      <div class="col-md-4 col-sm-6 mb-4">
        <div class="card plat-card" data-item="<?php echo $plat['NomPlat']; ?>" data-price="<?php echo $plat['Prix']; ?>" data-description="<?php echo $plat['Description']; ?>" data-id="<?php echo $plat['IdPlat']; ?>">
          
          <!-- Image du plat -->
          <img src="restaurants/stock/<?php echo $plat['Photo']; ?>" alt="Image du plat" class="img-fluid img_plat">
          
          <!-- Contenu de la carte -->
          <div class="card-content">
            <h2 class="plat-title"><?php echo $plat['NomPlat']; ?></h2>
            <p class="plat-location"><?php echo htmlspecialchars($NomResto).'-'. htmlspecialchars($Adresse); ?></p> <!-- Affichage de l'adresse -->
            <p class="plat-description"><?php echo $plat['Description']; ?></p>
            <p class="price"><?php echo $plat['Prix']; ?> FCFA</p>

            <button class="cart-btn"><i class="fas fa-shopping-cart"></i></button>

            <!-- Statut Fermé ou Ouvert -->
            <div class="closed-label" style="background-color:<?php echo $couleur_heure; ?>;"><?php echo $etatRestaurant; ?></div> <!-- Affichage du statut ouvert/fermé avec couleur -->
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<!------------------RESTAURANT FERME------------------->
<script>
    document.addEventListener('DOMContentLoaded', function () {
  // Sélectionner tous les éléments de statut des restaurants
  const labels = document.querySelectorAll('.closed-label');

  labels.forEach(function (label) {
    // Vérifier si le restaurant est fermé
    if (label.textContent.trim() === 'FERMÉ') {
      // Désactiver les boutons de la carte associée
      const card = label.closest('.card');
      const cartBtn = card.querySelector('.cart-btn');

      if (cartBtn) {
        // Empêcher le clic sur le bouton d'ajout au panier
        cartBtn.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopImmediatePropagation(); // Empêche la propagation de l'événement
        });

        // Modifier le style pour indiquer que le bouton est désactivé
        cartBtn.style.pointerEvents = 'none';
        cartBtn.style.opacity = '0.5';
        cartBtn.style.cursor = 'not-allowed';
      }
    }
  });
});

</script>


<!-- Modal -->
<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modal-title"></h2>
        <p id="modal-description"></p>
        <p id="modal-price" style="font-weight:bold; font-size:1.5em;"></p>
        <!-- Buttons in Modal -->
        <button class="modal-btn order-btn">Commander directement</button>
        <button class="modal-btn cart-add-btn">Ajouter au panier</button>
    </div>
</div>

      <div class="btn-box">
        <a href="voir_plus.php">
          Voir plus
        </a>
      </div>
    </div>
  </section>
<?php } ?>
  <!-- end food section -->


  <!-- footer section -->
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
                  hmfood@gmail.com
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

<script>
  <?php if(isset($_SESSION['utilisateur']['Id']) && $_SESSION['utilisateur']['Role']==='client'){?>
    // Get modal elements
    const modal = document.getElementById("myModal");
    const modalTitle = document.getElementById("modal-title");
    const modalDescription = document.getElementById("modal-description");
    const modalPrice = document.getElementById("modal-price");

    // Get close button
    const closeBtn = document.getElementsByClassName("close")[0];

    // Buttons inside modal
    const orderBtn = document.querySelector('.order-btn');
    const cartAddBtn = document.querySelector('.cart-add-btn');

    // Variable to hold the item ID
    let currentItemID = null;

    // Function to open modal with card details
    function openModal(item, description, price, id) {
        modalTitle.innerText = item;
        modalDescription.innerText = description;
        modalPrice.innerText = price + " FCFA";
        currentItemID = id; // Store the ID
        modal.style.display = "block";
        setTimeout(() => {
            modal.classList.add("show");
        }, 10);
    }

    // Close modal
    function closeModal() {
        modal.classList.remove("show");
        modal.classList.add("hide");
        setTimeout(() => {
            modal.style.display = "none";
            modal.classList.remove("hide");
        }, 300);
    }

    closeBtn.onclick = closeModal;

    // Close modal if clicked outside of content
    window.onclick = function (event) {
        if (event.target == modal) {
            closeModal();
        }
    }

    // Add click event to each card button
    document.querySelectorAll('.cart-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const card = this.parentElement.parentElement;
            const item = card.getAttribute('data-item');
            const description = card.getAttribute('data-description');
            const price = card.getAttribute('data-price');
            const id = card.getAttribute('data-id'); // Get the item ID
            openModal(item, description, price, id);
        });
    });

   // ENVOIE VIA POST AVEC CSRF TOKEN
orderBtn.addEventListener('click', function () {
    if (currentItemID) {
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?php echo htmlspecialchars($url_comdOuvert); ?>`;

        let inputID = document.createElement('input');
        inputID.type = 'hidden';
        inputID.name = 'id';
        inputID.value = currentItemID;

        let csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = 'csrf_token';
        csrfToken.value = `<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>`;

        form.appendChild(inputID);
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
});

cartAddBtn.addEventListener('click', function () {
    if (currentItemID) {
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?php echo htmlspecialchars($url_panierOuvert); ?>`;

        let inputID = document.createElement('input');
        inputID.type = 'hidden';
        inputID.name = 'id';
        inputID.value = currentItemID;

        let csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = 'csrf_token';
        csrfToken.value = `<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>`;

        form.appendChild(inputID);
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
});

  <?php } ?>
</script>

</html>

<style>
<?php if(isset($_SESSION['utilisateur']['Id'])){?>

  /*BREAKFAST ET LUNCH*/
  .menu-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .menu-button {
            color: #fff;
            padding: 15px 30px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight:bold;
        }

        .menu-button.breakfast {
            background-color: #FFD700; /* Jaune doré pour Breakfast */
        }

        .menu-button.lunch {
            background-color: #FF8C00; /* Orange pour Lunch */
        }

        .menu-button:hover {
            background-color: #ffbb33; /* Jaune plus clair au survol pour Breakfast */
            transform: scale(1.05);
        }

        .menu-button.lunch:hover {
            background-color: #FF7F00; /* Orange plus foncé au survol pour Lunch */
        }

        .menu-button:active {
            transform: scale(0.95);
        }

        .menu-button i {
            font-size: 24px; /* Taille des icônes */
        }

  /* zone de recherche*/
   /* Style du conteneur d'input */
.input-container {
    position: relative;
    width: 100%;
    margin-top: 0px;
    
}

/*****DEBUT AFFICHAGE DES RESULTATS DE RECHERCHES*** */
.input-container {
  position: relative; /* Relative pour positionner les résultats juste en dessous */
}

#results_list {
  position: absolute; /* Positionner la liste sous l'input */
  top: 100%; /* S'assurer que la liste est juste en dessous du champ */
  left: 0; /* Aligner la liste avec l'input à gauche */
  width: 100%; /* Prendre la largeur de la barre de recherche */
  max-height: 200px; /* Limiter la hauteur */
  overflow-y: auto; /* Ajouter un défilement si trop de résultats */
  background-color: #fff; /* Fond blanc */
  list-style-type: none;
  margin-top: 5px; /* Espace entre la barre et les résultats */
  padding: 0;
  border: 1px solid #ddd; /* Bordure légère */
  z-index: 1000; /* S'assurer que la liste est au-dessus du reste */
  box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); /* Ajouter une ombre légère */
}

#results_list li {
  padding: 10px;
  background-color: #f9f9f9; /* Couleur de fond plus claire */
  border-bottom: 1px solid #ddd;
  cursor: pointer;
  color: #333; /* Couleur du texte pour plus de lisibilité */
  font-weight: 500; /* Rendre le texte légèrement plus épais */
}

#results_list li:hover {
  background-color: #e0e0e0;
  color: #000; /* Assurer une bonne lisibilité au survol */
}

#search_input {
  padding-right: 30px; /* Espace pour l'icône */
  width: 100%; /* S'assurer que l'input prend toute la largeur */
  box-sizing: border-box; /* Pour que la largeur inclut padding et bordures */
  border: 1px solid #ddd;
  padding: 10px;
  border-radius: 4px;
}

.fa-search {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%); /* Centrer verticalement l'icône */
  color: #888;
}

/*****FIN AFFICHAGE DES RESULTATS DE RECHERCHES*** */


/* Style de l'input */
#search_input {
    width: 100%;
    padding: 11px 11px;
    padding-right: 45px; /* Espace pour l'icône */
    font-size: 16px;
    border: none;
    border-radius: 3px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: border-color 0.3s ease;
    outline: none;
}

/* Focus sur l'input */
#search_input:focus {
    border-color: #666;
    box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
}

/* Style de l'icône */
.input-container i {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 20px;
    color: #888;
    cursor: pointer;
    transition: color 0.3s ease;
}

/* Changement de couleur de l'icône au survol */
.input-container i:hover {
    color: #333;
}

/* fin zone de recherche*/
/* Conteneur des plats */
.plat-card {
  position: relative;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
}

.plat-card:hover {
  transform: scale(1.05);
}

/* Image du plat */
.img_plat {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-bottom: 1px solid #ddd;
}

/* Contenu de la carte */
.card-content {
  padding: 15px;
  background-color: #fff;
  text-align: center;
}

/* Titre du plat */
.plat-title {
  font-family: 'Lobster', cursive;
  font-size: 22px;
  font-weight: bold;
  margin-bottom: 10px;
}

/* Description du plat */
.plat-description {
  font-size: 14px;
  color: #555;
  margin-bottom: 10px;
}

/* Localisation */
.plat-location {
  font-size: 13px;
  color: #999;
  margin-bottom: 10px;
}

/* Prix */
.price {
  font-size: 18px;
  font-weight: bold;
  color: #000;
  margin-bottom: 10px;
}

/* Étiquette "FERMÉ" */
.closed-label {
  position: absolute;
  top: 10px;
  right: 10px;
  color: white;
  padding: 5px 10px;
  font-size: 14px;
  font-weight: bold;
  border-radius: 3px;
}

/* Bouton du panier (optionnel) */
.cart-btn {
  background-color: #007bff;
  color: #fff;
  border: none;
  padding: 10px;
  border-radius: 5px;
  cursor: pointer;
}

.cart-btn i {
  margin-right: 5px;
}

.cart-btn:hover {
  background-color: #0056b3;
}


        /* Modal styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal.show {
            display: block;
            opacity: 1;
        }

        .modal.hide {
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 600px;
            text-align: center;
            position: relative;
            transform: translateY(-50px);
            transition: transform 0.3s ease; /* Transition pour l'ouverture */
        }

        .modal.show .modal-content {
            transform: translateY(0);
        }

        .close {
            color: #aaa;
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: #000;
            cursor: pointer;
        }

        /* Button styles in modal */
        .modal-btn {
            display: inline-block;
            padding: 12px 25px;
            margin: 15px 10px;
            font-size: 1em;
            border-radius: 25px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .order-btn {
            background-color: #2ECC71;
            color: #fff;
        }

        .order-btn:hover {
            background-color: #27ae60;
        }

        .cart-add-btn {
            background-color: #ffcd00;
            color: #fff;
        }

        .cart-add-btn:hover {
            background-color: #e6b800;
        }
 
       /* Cacher le texte qui déborde */
       .card-content p {
    overflow: hidden;             /* Cacher le texte qui déborde */
    text-overflow: ellipsis;     /* Ajouter des points de suspension (...) */
    white-space: nowrap;          /* Empêcher le texte de passer à la ligne */
    max-width: 100%;             /* Limiter la largeur */

}

@media screen and (max-width: 768px) {
  .modal p {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 100%;
}

}

<?php } ?>

       

</style>
