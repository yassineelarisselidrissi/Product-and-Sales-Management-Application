<?php
require("../connexion.php");

try {
if(

isset($_POST["nom"]) && 
isset($_POST["email"]) && 
isset($_POST["motpasse"]) && 
isset($_POST["role"]) &&
isset($_POST["id"])

){
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $motpass = $_POST["motpass"];
    $role = $_POST["role"];
    $id = $_POST["id"];

    $hashedpassword = password_hash($motpass,PASSWORD_DEFAULT);


    $update = $pdo->prepare("UPDATE login
        SET nom = :nom,
            email = :email,
            motpasse = :motpass,
            role = :role
        WHERE id = :id");

    $update->execute([
        ":nom"=>$nom,
        ":email"=>$email,
        ":role"=>$role,
        ":motpass"=>$hashedpassword,
        ":id"=>$id
    ]);

    // header('location: ../Dashboard/Produits/Liste_Produits.php');
    // exit();
    

}
}catch (PDOException $e){
    echo "Error : ".$e->getMessage();
}
header('location: ../../Dashboard/Utilisateurs/Utilisateurs.php');

?>
