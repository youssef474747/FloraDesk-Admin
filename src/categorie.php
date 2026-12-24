<?php

function getAllCategories(PDO $pdo): array
{
    $sql = "SELECT id, nom FROM categorie ORDER BY nom ASC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}