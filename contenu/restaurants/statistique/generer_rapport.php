<?php
require_once "../../../verifications/verifier_session.php";
// Vérification : uniquement les restaurateurs ont accès à cette page
verifierAcces(['restaurant']); //Fonction que j'ai créée pour vérifier les sessions

$IdUtilisateur = $_SESSION['utilisateur']['Id'];
$Prenom = $_SESSION['utilisateur']['Prenom'];
$Nom = $_SESSION['utilisateur']['Nom'];

// Connexion à la base de données
require_once "../../../omg_food_bd/bd_omg_food.php";
require('fpdf186/fpdf.php');

/********* Récupération des infos du restaurant *********/
$sql = ("SELECT restaurants.IdRestaurant, NomResto 
FROM users_restaurants 
JOIN restaurants ON users_restaurants.IdRestaurant=restaurants.IdRestaurant
WHERE users_restaurants.IdUtilisateur=?");
$query = $connexion->prepare($sql);
$query->execute(array($IdUtilisateur));
$result = $query->fetch();
if($result) {
    $Nom_Resto = $result['NomResto'];
    $IdResto = $result['IdRestaurant'];
}

// Récupérer les statistiques
$sqlCommandes = "SELECT COUNT(*) as totalCommandes FROM commandes WHERE IdRestaurant = :idRestaurant";
$queryCommandes = $connexion->prepare($sqlCommandes);
$queryCommandes->bindParam(':idRestaurant', $IdResto);
$queryCommandes->execute();
$totalCommandes = $queryCommandes->fetchColumn();

$sqlLivraisons = "SELECT COUNT(*) as totalLivraisons FROM livraisons WHERE IdRestaurant = :idRestaurant";
$queryLivraisons = $connexion->prepare($sqlLivraisons);
$queryLivraisons->bindParam(':idRestaurant', $IdResto);
$queryLivraisons->execute();
$totalLivraisons = $queryLivraisons->fetchColumn();

$sqlPaiements = "SELECT SUM(p.Montant) as totalPaiements 
                 FROM paiements p
                 JOIN commandes c ON p.IdCommande = c.IdCommande
                 WHERE c.IdRestaurant = :idRestaurant";
$queryPaiements = $connexion->prepare($sqlPaiements);
$queryPaiements->bindParam(':idRestaurant', $IdResto);
$queryPaiements->execute();
$totalPaiements = $queryPaiements->fetchColumn();

$sqlPlats = "SELECT plats.NomPlat, COUNT(*) as totalVentes 
             FROM commandes 
             JOIN plats ON commandes.IdPlat = plats.IdPlat
             WHERE commandes.IdRestaurant = :idRestaurant
             GROUP BY plats.NomPlat";
$queryPlats = $connexion->prepare($sqlPlats);
$queryPlats->bindParam(':idRestaurant', $IdResto);
$queryPlats->execute();
$plats = $queryPlats->fetchAll(PDO::FETCH_ASSOC);

// Génération du PDF avec FPDF
$pdf = new FPDF();
$pdf->AddPage();

// Titre
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode('Rapport du Restaurant - '.$Nom_Resto), 0, 1, 'C');
$pdf->Ln(10); // Saut de ligne

// Nom de l'utilisateur
$pdf->SetFont('Arial', 'I', 12);
$pdf->Cell(0, 10, utf8_decode('Généré par : '.$Prenom.' '.$Nom), 0, 1, 'L');
$pdf->Ln(10);

// Statistiques des Commandes
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Statistiques'), 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, utf8_decode('Total des Commandes : '.$totalCommandes), 0, 1, 'L');
$pdf->Cell(0, 10, utf8_decode('Total des Livraisons : '.$totalLivraisons), 0, 1, 'L');
$pdf->Cell(0, 10, utf8_decode('Total des Paiements : '.$totalPaiements.' FCFA'), 0, 1, 'L');
$pdf->Ln(10); // Saut de ligne

// Statistiques des Plats
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Ventes par Plat'), 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);
foreach ($plats as $plat) {
    $pdf->Cell(0, 10, utf8_decode($plat['NomPlat'].' : '.$plat['totalVentes'].' ventes'), 0, 1, 'L');
}

$pdf->Ln(10); // Saut de ligne

// Date de génération du rapport
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 10, utf8_decode('Rapport généré le : '.date('d/m/Y')), 0, 1, 'R');

// Récupérer la position Y actuelle après avoir écrit la date
$currentY = $pdf->GetY();

// Ajout du cachet juste en dessous de la date
$cachetPath = 'cachet_harouna.png'; // Assure-toi que ce chemin est correct
$pdf->Image($cachetPath, 150, $currentY + 2, 40); // Ajustement de Y en fonction de la position actuelle (X=150, Y=currentY+2)


// Sortie du fichier PDF
$pdf->Output('D', 'rapport_'.$Nom_Resto.'_'.date('d_m_Y').'.pdf');

?>
