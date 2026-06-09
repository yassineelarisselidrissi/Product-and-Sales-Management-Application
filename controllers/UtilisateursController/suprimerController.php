<?php
require("../connexion.php");

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM login WHERE id = :id");
        $stmt->execute([
            ':id' => $id
        ]);

        header("Location: ../../Dashboard/Utilisateurs/Utilisateurs.php?message=supprime");
        exit();

    } else {
        echo "ID manquant !";
    }
?>