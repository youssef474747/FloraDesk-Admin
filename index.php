<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/plante.php';
require_once __DIR__ . '/src/categorie.php';

$plants = getAllPlants($pdo);
$categories = getAllCategories($pdo);

$search = $_GET['search'] ?? '';
$categoryId = $_GET['category'] ?? '';

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FloraDesk Admin</title>

    <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body class="bg-gray-100 text-gray-800">

    <!-- Header -->
    <header class="bg-green-800 text-white">
        <nav class="max-w-7xl mx-auto px-4 py-5">

            <h1 class="text-2xl font-bold">
                FloraDesk Admin
            </h1>

            <p class="text-sm mt-2">
                Gestion de pépinière
            </p>

        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">

        <!-- Dashboard -->
        <section class="mb-10">

            <h2 class="text-2xl font-bold mb-6">
                Tableau de bord
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <article class="bg-white p-6 rounded-xl shadow">

                    <h3 class="text-gray-500 font-medium">
                        Nombre de références
                    </h3>

                    <p class="text-3xl font-bold text-green-700 mt-3">
                        <?= count($plants) ?>
                    </p>

                </article>

            </div>

        </section>

        <!-- Inventory -->
        <section id="inventory" class="mb-10">

            <h2 class="text-2xl font-bold mb-6">
                Inventaire des plantes
            </h2>

            <div class="bg-white p-6 rounded-xl shadow overflow-x-auto">

                <table class="w-full text-left">

                    <thead>

                        <tr class="border-b">

                            <th class="p-3">Nom</th>

                            <th class="p-3">Catégorie</th>

                            <th class="p-3">Prix</th>

                            <th class="p-3">Stock</th>

                            <th class="p-3">Seuil d'alerte</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($plants)): ?>

                            <tr>
                                <td colspan="5" class="p-4 text-center">
                                    Aucune plante disponible.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($plants as $plant): ?>

                                <tr class="border-b">

                                    <td class="p-3">
                                        <?= htmlspecialchars($plant['nom']) ?>
                                    </td>

                                    <td class="p-3">
                                        <?= htmlspecialchars($plant['categorie_nom']) ?>
                                    </td>

                                    <td class="p-3">
                                        <?= number_format((float) $plant['prix_vente'], 2) ?> DH
                                    </td>

                                    <td class="p-3">

                                        <?php if ($plant['stock'] <= $plant['seuil_alerte']): ?>

                                            <span class="text-red-600 font-bold">
                                                <?= (int) $plant['stock'] ?>
                                                - Stock critique
                                            </span>

                                        <?php else: ?>

                                            <?= (int) $plant['stock'] ?>

                                        <?php endif; ?>

                                    </td>

                                    <td class="p-3">
                                        <?= (int) $plant['seuil_alerte'] ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-green-800 text-white text-center py-5">

        <p>
            FloraDesk Admin &copy; 2026
        </p>

    </footer>

</body>

</html>
