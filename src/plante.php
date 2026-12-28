<?php

function getAllPlants(PDO $pdo, string $search = '', string $categoryId = ''): array
{
    $sql = "SELECT plante.*, categorie.nom AS categorie_nom
            FROM plante
            JOIN categorie ON plante.categorie_id = categorie.id
            WHERE 1 = 1";

    $params = [];

    if ($search !== '') {
        $sql .= " AND plante.nom LIKE :search";
        $params['search'] = "%$search%";
    }

    if ($categoryId !== '') {
        $sql .= " AND plante.categorie_id = :category";
        $params['category'] = $categoryId;
    }

    $sql .= " ORDER BY plante.nom ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function getPlantById(PDO $pdo, int $id): array|false
{
    $sql = "SELECT * FROM plante WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetch();
}
function addPlant(PDO $pdo, array $data): bool
{
    $sql = "INSERT INTO plante
            (nom, prix_vente, stock, seuil_alerte, categorie_id)
            VALUES
            (:nom, :prix, :stock, :seuil, :categorie)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'nom' => $data['nom'],
        'prix' => $data['prix_vente'],
        'stock' => $data['stock'],
        'seuil' => $data['seuil_alerte'],
        'categorie' => $data['categorie_id']
    ]);
}
function updatePlant(PDO $pdo, int $id, array $data): bool
{
    $sql = "UPDATE plante
            SET nom = :nom,
                prix_vente = :prix,
                stock = :stock,
                seuil_alerte = :seuil,
                categorie_id = :categorie
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'nom' => $data['nom'],
        'prix' => $data['prix_vente'],
        'stock' => $data['stock'],
        'seuil' => $data['seuil_alerte'],
        'categorie' => $data['categorie_id'],
        'id' => $id
    ]);
}
function deletePlant(PDO $pdo, int $id): bool
{
    $sql = "DELETE FROM plante WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute(['id' => $id]);
}
function plantHasOrders(PDO $pdo, int $id): bool
{
    $sql = "SELECT COUNT(*) FROM ligne_commande WHERE plante_id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetchColumn() > 0;
}