<?php
require("../connexion.php");

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM produit WHERE id = :id");
        $stmt->execute([
            ':id' => $id
        ]);

        header("Location: ../../Dashboard/Produits/Liste_Produits.php?message=supprime");
        exit();

    } else {
        echo "ID manquant !";
    }
?>