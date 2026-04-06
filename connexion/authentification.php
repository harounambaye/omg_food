<?php 
    session_start(); 

    // Générer un token CSRF si inexistant
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // Crée un token aléatoire
    }


       /************** l'utilisateur ne peux pas accéder à sa page sans se connecter au préalable même après une  déconnexion pour revenir en arrière ***************/

   if(!isset($_SESSION['utilisateur']['Id']))
   {
          echo("<script>                
                  window.location.href='connexion_user.php';                                         
               </script>"); 
   }

   /***********VERIFIE LE STATUT DE L'UTILISATEUR QUI SE CONNECTE ET L'AFFECTER A SA PAGE****************/

   require_once "../omg_food_bd/bd_omg_food.php";


   $Id=intval($_SESSION['utilisateur']['Id']);

         $sql=("SELECT Role FROM utilisateurs WHERE IdUtilisateur=:IdUtilisateur");

         $query=$connexion->prepare($sql);

         $query->bindParam(":IdUtilisateur",$Id);

         $query->execute();

         $utilisateur=$query->fetch();

         if($utilisateur)
         {
            /************** JE RECUPERE LE ROLE DE L'UTILSATEUR ET JE LE BASCULE SUR SON PROFIL **************/
                            
            $Role=$utilisateur['Role'];

            switch ($Role) 
            {
                case "client":
                    $url = "../contenu/index.php";
                    break;
        
                case "restaurant":
                    $url = "../contenu/restaurants/index_restaurant.php";
                    break;
        
                case "livreur":
                    $url = "../contenu/livreur/index_livreur.php";
                    break;
        
                case "administrateur":
                    $url = "../contenu/admin/index_admin.php";
                    break;
        
                default:
                    // Si le rôle n'est pas reconnu, je redirige vers la page de connexion
                    $url = "connexion_user.php";
                    break;
            }

         

           


   
      
   
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chargement</title>

</head>
<body>

    <h1>Nous vous connectons</h1>
    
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

    <script>
        // Redirection après 3 secondes
        setTimeout(() => {
            // Création d'un formulaire pour envoi par POST
            const form = document.createElement("form");
            form.method = "POST";
            form.action = "<?php echo $url; ?>"; // URL de redirection

            // Ajout d'un champ caché pour l'ID utilisateur
            const idInput = document.createElement("input");
            idInput.type = "hidden";
            idInput.name = "Id";
            idInput.value = "<?php echo $_SESSION['utilisateur']['Id']; ?>";
            form.appendChild(idInput);

            // Ajout du token CSRF
            const csrfInput = document.createElement("input");
            csrfInput.type = "hidden";
            csrfInput.name = "csrf_token";
            csrfInput.value = "<?php echo $_SESSION['csrf_token']; ?>"; // Le token CSRF
            form.appendChild(csrfInput);

            // Ajout du formulaire à la page et soumission
            document.body.appendChild(form);
            form.submit();
        }, 3000); // 3 secondes avant redirection
    </script>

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

<?php }?> 