<?php
require("../connexion.php");

try {
if(

isset($_POST["nom"]) && 
isset($_POST["prix_achat"]) && 
isset($_POST["prix_vente"]) && 
isset($_POST["quantite"]) && 
isset($_POST["categorie"])

){
    $id = $_POST["id"];
    $nom = $_POST["nom"];
    $prix_achat = $_POST["prix_achat"];
    $prix_vente = $_POST["prix_vente"];
    $quantite = $_POST["quantite"];
    $categorie = $_POST["categorie"];


    $update = $pdo->prepare("UPDATE produit
        SET nom = :nom,
            prix_achat = :prix_achat,
            prix_vente = :prix_vente,
            quantite = :quantite,
            categorie = :categorie
        WHERE id = :id");

    $update->execute([
        ":nom"=>$nom,
        ":prix_achat"=>$prix_achat,
        ":prix_vente"=>$prix_vente,
        ":quantite"=>$quantite,
        ":categorie"=>$categorie,
        ":id"=>$id
    ]);

    // header('location: ../Dashboard/Produits/Liste_Produits.php');
    // exit();
    

}
}catch (PDOException $e){
    echo "Error : ".$e->getMessage();
}
header('location: ../../Dashboard/Produits/Liste_Produits.php');

?>
