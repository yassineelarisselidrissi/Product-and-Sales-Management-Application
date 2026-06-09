<?php
require("../connexion.php");

$date = $_POST["date"];

try{

    $stm = $pdo->prepare("SELECT * from Vente 
    where date = :date");

    $stm->execute([
            ":date" => $date
        ]);
    $listte = $stm->fetchAll();

}catch (PDOException $e){

    echo "Error : ".$e->getMessage();

}

?>