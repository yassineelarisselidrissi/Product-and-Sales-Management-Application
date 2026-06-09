<?php
require("../connexion.php");
  
try {
 
if(
 isset($_POST["nom"]) &&
 isset($_POST["prix_achat"]) && 
 isset($_POST["prix_vente"]) && 
 isset($_POST["quantite"]) && 
 isset($_POST["categorie"]) &&
 isset($_FILES['image'])
){
 
    $nom = $_POST["nom"];
    $prix_achat = $_POST["prix_achat"];
    $prix_vente = $_POST["prix_vente"];
    $quantite = $_POST["quantite"];
    $categorie = $_POST["categorie"];
    

    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

    $chemin =__DIR__. "./Uploads/".$imageName;
 
    move_uploaded_file($tmpName, $chemin);

    

    $stm = $pdo->prepare("
        INSERT INTO produit 
        (nom, prix_achat, prix_vente, quantite, categorie, image) 
        VALUES 
        (:nom, :prix_achat, :prix_vente, :quantite, :categorie, :image)
    ");

    $stm->execute([
        ":nom" => $nom,
        ":prix_achat" => $prix_achat,
        ":prix_vente" => $prix_vente,
        ":quantite" => $quantite,
        ":categorie" => $categorie,
        ":image" => $chemin
    ]);
}

} catch (PDOException $e) {
    echo "Error : " . $e->getMessage();
}

header('location: ../../Dashboard/Produits/Ajouter.php');
?>