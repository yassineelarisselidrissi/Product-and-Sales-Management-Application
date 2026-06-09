<?php
require("../connexion.php");
try {
if(isset($_POST["nom"]) && isset($_POST["email"]) && isset($_POST["motpass"]) && isset($_POST["role"])){
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $motpass = $_POST["motpass"];
    $role = $_POST["role"];

    $hashedpassword = password_hash($motpass,PASSWORD_DEFAULT);

    
    $stm = $pdo -> prepare("INSERT INTO login (nom, email ,motpasse,role)
                            VALUES (:nom , :email , :motpasse , :role )");
        
    $stm ->execute([
                ":nom"=>$nom,
                ":email" => $email,
                ":motpasse" => $hashedpassword,
                ":role" => $role
            ]);
}
}catch (PDOException $e){
    echo "Error : ".$e->getMessage();
}


header('location: ../../Dashboard/Utilisateurs/Utilisateurs.php');


?>

