<div class="back-container">
    <style>
        /* Bouton précédent */
        .back-button {
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            padding: 8px 16px;
            top: 60px; /* Ajustement pour placer le bouton légèrement sous l'entête */
            left: 8px;  /* Placer le bouton à gauche */
            background-color: #2f3640;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-family: Arial, sans-serif;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            z-index: 10;
        }

        .back-button img {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            filter: invert(1);
            transition: filter 0.3s;
        }

        .back-button:hover {
            background-color: #353b48;
        }

        .back-button img:hover {
            filter: invert(0.8) sepia(1) hue-rotate(50deg);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .back-button {
                top: 90px; /* Ajusté pour s'adapter à l'entête multi-lignes */
                font-size: 12px;
                padding: 6px 12px;
            }

            .back-button img {
                width: 18px;
                height: 18px;
            }
        }

        @media (max-width: 480px) {
            .back-button {
                font-size: 11px;
                padding: 4px 10px;
            }

            .back-button img {
                width: 16px;
                height: 16px;
            }
        }
    </style>

    <?php
        // Paramètres dynamiques
        $backLink = isset($backLink) ? $backLink : "#"; // Lien pour revenir en arrière
    ?>

    <!-- Bouton précédent -->
    <a href="<?php echo htmlspecialchars($backLink); ?>" class="back-button">
        <img src="https://img.icons8.com/ios-filled/50/back.png" alt="Retour">
        Précédent
    </a>
</div>
