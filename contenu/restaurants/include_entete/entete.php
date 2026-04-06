<div class="entete-container">
    <style>
        .entete-container {
            width: 100%; /* Assurez-vous que l'entête occupe toute la largeur */
        }

        .entete {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #2f3640;
            color: white;
            margin: 0 auto;
            height: 45px;
            border-radius: 7px 7px 0 0;
            font-family: Arial, sans-serif;
        }

        .user-info {
            font-size: 18px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .logout img {
            width: 40px;
            height: 40px;
            filter: invert(1);
            transition: filter 0.3s;
        }

        .logout img:hover {
            filter: invert(0.8) sepia(1) hue-rotate(50deg);
        }
    </style>
    <?php
       // Paramètres dynamiques
       $nomResto = isset($nomResto) ? $nomResto : "RESTO_INVITE"; // Valeur par défaut
       $nomGerant = isset($nomGerant) ? $nomGerant : "USER_INVITE"; // Valeur par défaut
    ?>

    <div class="entete">
        <div class="user-info">
            <strong><?php echo htmlspecialchars($nomResto); ?></strong> - Agent : <?php echo htmlspecialchars($nomGerant); ?>
        </div>
        <a href="../../../connexion/deconnexion.php" class="logout">
            <img src="https://img.icons8.com/ios-filled/50/logout-rounded.png" alt="Déconnexion">
        </a>
    </div>
</div>
