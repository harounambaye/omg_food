<?php 

     /************** Je vérifie si le formulaire est envoyé **************/

      if($_POST)
        {

      /************** Je vérifie si tout les champs requis sont remplis **************/

          if(!empty($_POST['acces']) && !empty($_POST['password']))
            {
                /************** Là tout est remplis, je filtre les entrées en vérifiant qu'il n'y ai pas d'injection de codes HTML **************/
                // Validation de l'email
                $acces = filter_var($_POST['acces'], FILTER_SANITIZE_EMAIL);
                if (!filter_var($acces, FILTER_VALIDATE_EMAIL)) {
                    $msg="Email ou Mot de passe incorrect";
                }
                $password=$_POST['password'];
                $Actif=1; //VERIFIER SI LE USER EST ACTIF OU PAS
               
                /************** On se connecte à la BD **************/

                require_once "../omg_food_bd/bd_omg_food.php";

          /******************** DEBUT CONNEXION UTILISATEUR ********************/

                $sql=("SELECT IdUtilisateur, Email, Telephone, Password, Prenom, Nom, Role, Actif FROM utilisateurs WHERE Email=:Email");

                $query=$connexion->prepare($sql);

                $query->bindParam(':Email',$acces);

                $query->execute();

                $utilisateur=$query->fetch();

                if($utilisateur)
                {                 
                    if(password_verify($password,$utilisateur['Password']))
                        {
                               /************** On stocke dans $_SESSION les informations de l'utilisateur **************/
                           if($utilisateur['Actif']===$Actif)
                            {
                               session_start();

                                 $_SESSION['utilisateur']=[
                                'Id'=>$utilisateur['IdUtilisateur'],
                                'Nom'=>$utilisateur['Nom'],
                                'Prenom'=>$utilisateur['Prenom'],
                                'Role'=>$utilisateur['Role'],
                                'Email'=>$utilisateur['Email'],
                                'Telephone'=>$utilisateur['Telephone']
                                 ];

                                header("location:authentification.php");
                            }
                            else
                            {
                                $msg="Votre compte est inactif. Contactez l'administration.";
                            }
                        }
                    else
                        {
                          $msg="Nous n'avons trouvé aucun compte pour ce nom d'utilisateur et ce mot de passe";
                        }
                }
                            

                else
                {
                    $msg="Nous n'avons trouvé aucun compte pour ce nom d'utilisateur ou ce mot de passe";
                }
                    
         /***********************FIN CONNEXION UTILISATEUR***********************/


            }
            else
            {
                $msg='Tous les champs doivent être remplis';
            }
         
         }
   
    /**--------------------AFFICHAGE DES MESSAGES D'ERREURS GENERES---------------------*/

         if(isset($msg))
            echo("<h4 style='color:red;text-align:center;'>$msg</h4>");
       
?>

<!-----------------------PARTIE FORMULAIRE DE CONNEXION ET D'INSCRIPTION----------------------------->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="title">
        <h1>Bienvenue dans notre Application de Restauration -Harun-</h1>
    </div>
    <div class="container">
        <div class="left-section">
            <img src="image_connexion.png" alt="Image de restaurant" class="food-img">
        </div>
        <div class="right-section">
            <div class="login-box">
                <h2>Connexion</h2>
                <form action="" method="POST">
                    <div class="input-group">
                        <div class="icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <input type="email" name="acces" placeholder="Email" required>
                    </div>
                    <div class="input-group">
                        <div class="icon">
                            <i class="fas fa-key"></i>
                        </div>
                        <input type="password" name="password" placeholder="Mot de passe" required>
                    </div>
                    <div class="retour">
                        <a href="../contenu/index.php">Page d'accueil</a>
                    </div></br>
                    <button type="submit" class="btn">Se connecter</button>
                </form>
                <div class="register-link">
                    Vous n'avez pas de compte ? <a href="inscription_client.php">Inscription</a> <i class="fas fa-user-plus"></i>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #fdfdfd; /* Couleur proche du blanc */
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .title {
        text-align: center;
        margin-bottom: 20px;
    }

    .title h1 {
        font-family: 'Great Vibes', cursive;
        font-size: 2.5rem;
        color: #2c3e50;
    }

    .container {
        display: flex;
        max-width: 1000px;
        width: 100%;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .left-section {
        flex: 1;
        background-color: #2c3e50;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .food-img {
        width: 100%;
        height: auto;
        object-fit: cover;
    }

    .right-section {
        flex: 1;
        padding: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-box {
        width: 100%;
        max-width: 300px;
        text-align: center;
    }

    .login-box h2 {
        font-family: 'Great Vibes', cursive;
        font-size: 2.5rem;
        margin-bottom: 20px;
        color: #2c3e50;
    }

    .input-group {
        position: relative;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px;
        background-color: #f9f9f9;
    }

    .input-group .icon {
        background-color: #fff;
        padding: 8px;
        border-right: 1px solid #ddd;
        border-radius: 8px 0 0 8px;
    }

    .input-group i {
        color: #2c3e50;
    }

    .input-group input {
        width: 100%;
        padding: 10px;
        border: none;
        outline: none;
        font-size: 1rem;
        background-color: transparent;
    }

    .retour a {
       text-decoration:none;
       color:black 
    }

    

    .btn {
        background-color: #2c3e50;
        color: #fff;
        padding: 10px 20px;
        font-size: 1rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn:hover {
        background-color: #1a242f;
    }

    .register-link {
    margin-top: 20px;
}

.register-link a {
    color: #3498db; /* Couleur du lien */
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease, transform 0.3s ease; /* Transition pour la couleur et l'échelle */
}

.register-link a:hover {
    color: #2980b9; /* Couleur du lien au survol */
    transform: scale(1.1); /* Lien légèrement agrandi au survol */
}

.register-link i {
    margin-left: 5px;
    color: #3498db; /* Couleur de l'icône */
    transition: color 0.3s ease; /* Transition pour la couleur de l'icône */
}

.register-link a:hover i {
    color: #2980b9; /* Couleur de l'icône au survol */
}


    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            flex-direction: column;
        }

        .left-section {
            height: 200px;
        }

        .right-section {
            padding: 20px;
        }

        .login-box h2 {
            font-size: 2rem;
        }

        .btn {
            font-size: 0.9rem;
            padding: 8px 16px;
        }
    }
</style>
