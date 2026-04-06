<?php 
session_start();

// Vérification de connexion
if(!isset($_SESSION['utilisateur']['Id'])) {
    echo("<script>window.location.href='../index.php';</script>");
    exit();
}
?>

<?php
 if ($_SERVER['REQUEST_METHOD'] == 'POST')
 {
  // Vérification des paramètres
  if (isset($_POST['id'], $_POST['quantite'], $_POST['idPlat'], $_POST['montant'], $_POST['moyen_paiement'], $_POST['frais'])) 
  {
    // Récupération des données
    $IdCmd = filter_var(strip_tags($_POST['id']), FILTER_VALIDATE_INT);
    $quantite = filter_var(strip_tags($_POST['quantite']), FILTER_VALIDATE_INT);
    $idPlat = filter_var(strip_tags($_POST['idPlat']), FILTER_VALIDATE_INT);
    $montant = filter_var(strip_tags($_POST['montant']), FILTER_VALIDATE_FLOAT);
    $frais = filter_var(strip_tags($_POST['frais']), FILTER_VALIDATE_FLOAT);
    $moyen_paiement_verif = strip_tags($_POST['moyen_paiement']);

    $valeurs_acceptables = ['orange_money', 'wave'];

    if (in_array($moyen_paiement_verif, $valeurs_acceptables)) {
        $moyen_paiement = $moyen_paiement_verif;
    } else {
        echo("Moyen de paiement invalide");
        exit();
    }

    $IdUtilisateur = $_SESSION['utilisateur']['Id'];
    $Telephone = $_SESSION['utilisateur']['Telephone'];

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation du paiement</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="phone-frame">
        <!-- Point pour la caméra -->
        <div class="camera-point"></div>
        <!-- Contenu de l'application -->
        <div class="container">
            <header>
                <div class="top-bar">
                    <span class="time">10:42</span>
                    <span class="battery">90%</span>
                </div>
                <div class="balance">
                    <h1>150.500F</h1>
                    <i class="fa fa-eye-slash"></i>
                </div>
            </header>

            <section class="qr-section">
                <div class="qr-code">
                    <img src="images/qr_code.png" alt="QR Code">
                    <span>Scanner</span>
                </div>
                <img src="images/penguin_icon.png" alt="Penguin Icon" class="penguin-icon">
            </section>

            <section class="actions">
                <div class="action-item">
                    <i class="fas fa-user"></i>
                    <span>Transfert</span>
                </div>
                <div class="action-item">
                    <i class="fas fa-file-invoice"></i>
                    <span>Factures</span>
                </div>
                <div class="action-item">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Crédit</span>
                </div>
            </section>

            <section class="transaction-list">
                <div class="transaction">
                    <span>Retrait</span>
                    <span>-1.600F</span>
                    <span>Oct 18, 2024</span>
                </div>
                <div class="transaction">
                    <span>Dépôt</span>
                    <span>8.000F</span>
                    <span>Dec 17, 2024</span>
                </div>
                <div class="transaction">
                    <span>Retrait</span>
                    <span>-1.600F</span>
                    <span>Nov 17, 2024</span>
                </div>
                <div class="transaction">
                    <span>À Harouna MBAYE</span>
                    <span>-8.000F</span>
                    <span>Oct 16, 2024</span>
                </div>
            </section>
        </div>
        <!-- Barre horizontale en bas -->
        <div class="bottom-bar"></div>
    </div>

    <!-- Modal de confirmation -->
    <div id="payment-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Confirmer le paiement</h2>
            <p><strong>Marchand</strong>: HM_HAROUNA.Com</p>
            <p><strong>Total</strong>: <?php echo $montant; ?>F</p>
            <!-- Bouton pour confirmer le paiement -->
            <button class="confirm-btn">Confirmer</button>
        </div>
    </div>
    

    <!-- Formulaire caché qui sera soumis lorsque l'utilisateur confirme -->
    <form id="payment-form" action="paiement_confirmer.php" method="POST" style="display: none;">
        <input type="hidden" name="id" value="<?php echo $IdCmd; ?>">
        <input type="hidden" name="quantite" value="<?php echo $quantite; ?>">
        <input type="hidden" name="idPlat" value="<?php echo $idPlat; ?>">
        <input type="hidden" name="montant" value="<?php echo $montant; ?>">
        <input type="hidden" name="frais" value="<?php echo $frais; ?>">
        <input type="hidden" name="moyen_paiement" value="<?php echo $moyen_paiement; ?>">
    </form>

    <script>
        // Affichage du modal après 0,5 secondes
        window.onload = function() {
            setTimeout(function() {
                document.getElementById('payment-modal').style.display = 'flex';
            }, 500);
        };

        // Fermeture du modal
        const closeModal = document.querySelector('.close-btn');
        const modal = document.getElementById('payment-modal');

        closeModal.addEventListener('click', function() {
            modal.querySelector('.modal-content').style.animation = 'slideDown 0.5s forwards';
            setTimeout(function() {
                modal.style.display = 'none';
            }, 700);
        });

        // Lors du clic sur le bouton de confirmation, on soumet le formulaire caché
        const confirmBtn = document.querySelector('.confirm-btn');
        confirmBtn.addEventListener('click', function() {
            document.getElementById('payment-form').submit();
        });
    </script>

<?php 
   } 
   else 
   {
       echo "Requête invalide.";
       exit();
   }
 }
?>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .phone-frame {
            position: relative;
            width: 360px;
            height: 640px;
            background-color: white;
            border-radius: 40px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .camera-point {
            position: absolute;
            top: 10px;
            left: 50%;
            width: 40px;
            height: 40px;
            background-color: black;
            border-radius: 50%;
            transform: translateX(-50%);
        }

        .bottom-bar {
            position: absolute;
            bottom: 10px;
            left: 50%;
            width: 200px;
            height: 10px;
            background-color: black;
            border-radius: 10px;
            transform: translateX(-50%);
        }

        .container {
            padding: 20px;
            height: 100%;
            overflow-y: auto;
        }

        header {
            text-align: center;
            margin-bottom: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            padding: 10px;
        }

        .balance h1 {
            font-size: 2.5rem;
            color: #fff;
        }

        .balance {
            background-color: #4a57d4;
            border-radius: 15px;
            padding: 20px;
            position: relative;
        }

        .fa-eye-slash {
            position: absolute;
            top: 10px;
            right: 10px;
            color: #fff;
            cursor: pointer;
        }

        .qr-section {
            position: relative;
            text-align: center;
        }

        .qr-code img {
            width: 150px;
            height: 150px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .qr-code span {
            display: block;
            margin-top: 10px;
            color: #333;
            font-size: 1rem;
        }

        .penguin-icon {
            width: 40px;
            height: 40px;
            position: absolute;
            bottom: 0;
            right: 50px;
            animation: bounce 2s infinite;
        }

        .actions {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
        }

        .action-item {
            text-align: center;
        }

        .action-item i {
            font-size: 2rem;
            color: #4a57d4;
        }

        .action-item span {
            display: block;
            margin-top: 5px;
            font-size: 0.9rem;
            color: #333;
        }

        .transaction-list {
            padding: 10px;
            border-top: 1px solid #ddd;
        }

        .transaction {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: 10px;
            color: #333;
            border-bottom: 1px solid #ddd;
        }

        /* Styles pour le modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.5s;
        }

        .modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 300px;
            text-align: center;
            transform: translateY(100%);
            animation: slideUp 0.5s forwards;
        }

        .modal-content h2 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .modal-content p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .confirm-btn {
            padding: 10px 20px;
            background-color: #00bfff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        .confirm-btn:hover {
            background-color: #0099cc;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 1.2rem;
            cursor: pointer;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes slideUp {
            0% {
                transform: translateY(100%);
            }
            100% {
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            0% {
                transform: translateY(0);
            }
            100% {
                transform: translateY(100%);
            }
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }
    </style>
</body>
</html>
