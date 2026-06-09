<?php
require("../connexion.php");

try {
if(isset($_POST["produit"]) && isset($_POST["prix_vente"]) && isset($_POST["quantite"]) && isset($_POST["client"]) && isset($_POST["statut"])){
    $produit = $_POST["produit"];
    $prix_vente = $_POST["prix_vente"];
    $quantite = $_POST["quantite"];
    $client = $_POST["client"];
    $statut = $_POST["statut"];


    $stm = $pdo -> prepare("INSERT INTO Vente (produit, prix_vente, quantite, client,statut
) 
                            VALUES (:produit  ,:prix_vente , :quantite , :client, :statut)");
        
    $stm ->execute([
                ":produit" => $produit,
                ":prix_vente" => $prix_vente,
                ":quantite" => $quantite,
                ":client" => $client,
                ":statut" => $statut
            ]);
}
}catch (PDOException $e){
    echo "Error : ".$e->getMessage();
}
header('location: ../../Dashboard/Ventes/Nouvelle_Vente.php')
?>
