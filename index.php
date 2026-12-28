<?php

require_once 'config.php';
require_once 'src/plante.php';
require_once 'src/categorie.php';

$search = '';
$categoryId = '';

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

if (isset($_GET['category'])) {
    $categoryId = $_GET['category'];
}

$plants = getAllPlants($pdo, $search, $categoryId);
$categories = getAllCategories($pdo);

require_once 'includes/header.php';
?>

<h2>Liste des plantes</h2>

<section>
    <h3>Statistiques</h3>
    <p>Nombre de plantes : <?php echo count($plants); ?></p>
</section>

<section>
    <h3>Rechercher une plante</h3>

    <form method="GET" action="index.php">
        <input
            type="text"
            name="search"
            placeholder="Nom de la plante"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="category">
            <option value="">Toutes les catégories</option>

            <?php foreach ($categories as $category) { ?>
                <option
                    value="<?php echo $category['id']; ?>"
                    <?php if ($categoryId == $category['id']) { echo 'selected'; } ?>
                >
                    <?php echo htmlspecialchars($category['nom']); ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Rechercher</button>
        <a href="index.php">Réinitialiser</a>
    </form>
</section>

<section>
    <h3>Gestion des plantes</h3>

    <a href="add.php">Ajouter une plante</a>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Seuil d'alerte</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($plants as $plant) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($plant['nom']); ?></td>

                    <td><?php echo htmlspecialchars($plant['categorie_nom']); ?></td>

                    <td><?php echo htmlspecialchars($plant['prix_vente']); ?></td>

                    <td><?php echo htmlspecialchars($plant['stock']); ?></td>

                    <td><?php echo htmlspecialchars($plant['seuil_alerte']); ?></td>

                    <td>
                        <?php
                        if ($plant['stock'] <= $plant['seuil_alerte']) {
                            echo 'Stock critique';
                        } else {
                            echo 'Disponible';
                        }
                        ?>
                    </td>

                    <td>
    <a href="edit.php?id=<?php echo $plant['id']; ?>">Modifier</a>

    <form method="POST" action="delete.php" onsubmit="return confirm('Voulez-vous vraiment supprimer cette plante ?');">
        <input type="hidden" name="id" value="<?php echo $plant['id']; ?>">
        <button type="submit">Supprimer</button>
    </form>
</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</section>

<?php require_once 'includes/footer.php'; ?>