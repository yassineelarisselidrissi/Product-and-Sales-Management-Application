<?php 

session_start();

require("../connexion.php");

if(isset($_POST['email'])){

    $email = $_POST["email"];
    $password = $_POST["password"];

    $stm = $pdo->prepare("SELECT * FROM login
    WHERE email = :email");

    $stm->execute([
      ":email" => $email
        ]);
    $data = $stm->fetch();

    if($data){

        if(password_verify($password,$data['motpasse'])){

            $_SESSION['id'] = $data['id'];
            $_SESSION['nom'] = $data['nom'];
            $_SESSION['role'] = $data['role'];
            
            header("location: ../../Dashboard/Dashboard.php");
            exit();
            

        }else{

            echo "Le mot de passe est inccorrect";

        }


    }else{
        echo "Email introuvable";
    }

    // echo $data['nom']. "<br>";
    // echo $data['email']. "<br>";
    // echo $data['role']. "<br>";
    // echo $data['motpasse']. "<br>";
}

?>