<?php

require_once 'config.php';
require_once 'src/plante.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        if (plantHasOrders($pdo, $id)) {
            echo "Impossible de supprimer cette plante car elle est utilisée dans une commande.";
            exit;
        }

        if (deletePlant($pdo, $id)) {
            header('Location: index.php');
            exit;
        }
    }

header('Location: index.php');
exit;