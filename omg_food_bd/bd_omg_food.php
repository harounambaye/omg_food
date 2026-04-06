<?php
// on va creer une connexion a la base de donnees

$serveur="localhost";
$login="root";
$mpass="";
$dbname = "omg_food";



try
{
        $connexion=new PDO("mysql:host=$serveur;dbname=$dbname",$login,$mpass);
        $connexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        //echo "La connexion a ete etablie avec success";
}

catch(PDOException $e)
{
        echo "Echec de la connexion a la base de donnees" . $e->getMessage();
}

?>