<?php 
session_start();

 //************** l'utilisateur ne peut pas accéder à sa page sans se connecter au préalable ***************/
 if(!isset($_SESSION['utilisateur']['Id']))
 {
     echo("<script>
             window.location.href='../index.php';
           </script>"); 
 }
?>

<?php 

     // Je Verifie si les parametres id, quantity et livraison sont présents et non vides dans l'URL
 if ($_SERVER['REQUEST_METHOD'] == 'POST')
  {
   if (isset($_POST['id'], $_POST['quantite'], $_POST['idPlat'], $_POST['montant'], $_POST['moyen_paiement'], $_POST['frais'])) 
   {
    // Je Recupere les donnees depuis l'URL
    $IdCmd = filter_var(strip_tags($_POST['id']), FILTER_VALIDATE_INT); // Valider l'ID du plat
    $quantite = filter_var(strip_tags($_POST['quantite']), FILTER_VALIDATE_INT); // Valider l'ID du plat
    $idPlat = filter_var(strip_tags($_POST['idPlat']), FILTER_VALIDATE_INT); // Valider l'ID du plat
    $montant = filter_var(strip_tags($_POST['montant']), FILTER_VALIDATE_FLOAT); // Valider le montant
    $frais = filter_var(strip_tags($_POST['frais']), FILTER_VALIDATE_FLOAT); // Valider les frais
    $moyen_paiement_verif = strip_tags($_POST['moyen_paiement']); // Valider le moyen de paiement
    
    $valeurs_acceptables = ['orange_money', 'wave']; // Liste valeurs acceptables

    if (in_array($moyen_paiement_verif, $valeurs_acceptables)) 
    {
        $moyen_paiement=$moyen_paiement_verif;
    } 
    else 
    {
        echo("Moyen de paiement invalide");
        exit();
    }
    
    $IdUtilisateur=$_SESSION['utilisateur']['Id'];
    $Telephone=$_SESSION['utilisateur']['Telephone'];
   }
   else 
   {
       echo "Requête invalide.";
   }
  }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
if ($moyen_paiement === "wave") {
    echo ("
        <form id='wavePaymentForm' method='POST' action='page_wave.php' style='display:none;'>
            <input type='hidden' name='id' value='$IdCmd'>
            <input type='hidden' name='quantite' value='$quantite'>
            <input type='hidden' name='idPlat' value='$idPlat'>
            <input type='hidden' name='montant' value='$montant'>
            <input type='hidden' name='frais' value='$frais'>
            <input type='hidden' name='moyen_paiement' value='$moyen_paiement'>
        </form>

        <script>
            let conf = confirm('Vous allez être redirigé(e) vers l\\'application Wave. Pour annuler la commande, cliquez sur Annuler');
            if (conf) 
            {
                // Soumission automatique du formulaire si l'utilisateur confirme
                document.getElementById('wavePaymentForm').submit();
            } 
            else 
            {
                alert('Votre commande a été annulée');
                window.location.href = '../index.php'; // Redirection en cas d'annulation
            }
        </script>
    ");
}
?>


    <div class="container">
        <div class="header">
            <h1>Paiement</h1>
            <div class="merchant-info">
                <span>HM</span>
                <img src="images/favicon.png" id="Logo" alt="Logo">
            </div>
        </div>

        <div class="order-info">
            <p><strong>Site marchand</strong>: HM_HAROUNA</p>
            <p><strong>Référence commande</strong>: #<span><?php echo $IdCmd; ?></span></p>
            <!--p><strong>Commande</strong>: Réservation #8697429</p-->
            <div class="total">
                <p>Total de votre commande</p>
                <p class="amount"><?php echo $montant; ?> F.CFA</p>
            </div>
        </div>

        <div class="payment-section">
            <h2>Paiement sécurisé avec Orange Money</h2>
            <img src="images/om_image.png" alt="Orange Money">
            <form action="paiement_confirmer.php" method="post">
                <label for="phone">Numéro de téléphone</label>
                <input type="tel" id="phone" name="telephone" placeholder="Téléphone" required>

                <label for="code">Code d'autorisation temporaire</label>
                <input type="text" id="code" name="code" placeholder="Code" required>

                <input type="hidden" name="id" value="<?php echo $IdCmd; ?>">
                <input type="hidden" name="quantite" value="<?php echo $quantite; ?>">
                <input type="hidden" name="idPlat" value="<?php echo $idPlat; ?>">
                <input type="hidden" name="montant" value="<?php echo $montant; ?>">
                <input type="hidden" name="frais" value="<?php echo $frais; ?>">
                <input type="hidden" name="moyen_paiement" value="<?php echo $moyen_paiement; ?>">

                <p>Pour obtenir un code d'autorisation faites le numéro #144*391#</p>

                <div class="buttons">
                    <button type="button" class="btn cancel">Annuler</button>
                    <button type="submit" class="btn submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<style>
    * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Roboto', sans-serif;
    background-color: #f8f8f8;
    color: #333;
}

#Logo
{
    width:25%;
    height:20px;
}

.container {
    width: 100%;
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    background-color: white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header h1 {
    font-size: 2rem;
    font-weight: 700;
}

.merchant-info {
    display: flex;
    align-items: center;
}

.merchant-info img {
    margin-left: 10px;
    border-radius: 5px;
}

.order-info p {
    font-size: 1.1rem;
    margin: 10px 0;
}

.total {
    background-color: #e0f4e0;
    padding: 10px;
    margin-top: 15px;
    display: flex;
    justify-content: space-between;
}

.total .amount {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c812c;
}

.payment-section h2 {
    margin-top: 30px;
    font-size: 1.5rem;
    text-align: center;
}

.payment-section img {
    display: block;
    margin: 20px auto;
}

form {
    margin-top: 20px;
}

label {
    font-size: 1rem;
    display: block;
    margin-bottom: 5px;
}

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.buttons {
    display: flex;
    justify-content: space-between;
}

.btn {
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
}

.submit {
    background-color: #4fc3f7;
    color: white;
    border: none;
}

.cancel {
    background-color: #ffb74d;
    color: white;
    border: none;
}

.submit:hover {
    background-color: #039be5;
}

.cancel:hover {
    background-color: #ff9800;
}

</style>