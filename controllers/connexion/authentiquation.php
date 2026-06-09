<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../../Dashboard/login.php");
    exit();
}

// if($_SESSION['role'] != 'Admin'){
//     header("Location: ../../Dashboard/Dashboard.php");
//     exit();
// }

?>