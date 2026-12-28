<?php
ob_start();

require_once 'config.php';
require_once 'src/plante.php';
require_once 'src/categorie.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    echo "Identifiant manquant.";
    exit;
}

$plant = getPlantById($pdo, $id);

if ($plant == false) {
    echo "Plante introuvable.";
    exit;
}

$categories = getAllCategories($pdo);

$errors = [];

$nom = $plant['nom'];
$prix = $plant['prix_vente'];
$stock = $plant['stock'];
$seuil = $plant['seuil_alerte'];
$categorieId = $plant['categorie_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['nom'])) {
        $nom = trim($_POST['nom']);
    }

    if (isset($_POST['prix_vente'])) {
        $prix = $_POST['prix_vente'];
    }

    if (isset($_POST['stock'])) {
        $stock = $_POST['stock'];
    }

    if (isset($_POST['seuil_alerte'])) {
        $seuil = $_POST['seuil_alerte'];
    }

    if (isset($_POST['categorie_id'])) {
        $categorieId = $_POST['categorie_id'];
    }

    if ($nom == '') {
        $errors[] = "Le nom est obligatoire.";
    }

    if ($prix == '' || !is_numeric($prix) || $prix <= 0) {
        $errors[] = "Le prix doit être supérieur à 0.";
    }

    if ($stock == '' || !is_numeric($stock) || $stock < 0 || $stock != (int)$stock) {
        $errors[] = "Le stock doit être un nombre entier positif ou égal à 0.";
    }

    if ($seuil == '' || !is_numeric($seuil) || $seuil < 0 || $seuil != (int)$seuil) {
        $errors[] = "Le seuil doit être un nombre entier positif ou égal à 0.";
    }

    $categoryExists = false;

    foreach ($categories as $category) {
        if ($category['id'] == $categorieId) {
            $categoryExists = true;
        }
    }

    if ($categoryExists == false) {
        $errors[] = "Veuillez choisir une catégorie valide.";
    }

    if (empty($errors)) {

        $data = [];

        $data['nom'] = $nom;
        $data['prix_vente'] = $prix;
        $data['stock'] = $stock;
        $data['seuil_alerte'] = $seuil;
        $data['categorie_id'] = $categorieId;

        if (updatePlant($pdo, $id, $data)) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Erreur lors de la modification de la plante.";
        }
    }
}

require_once 'includes/header.php';
?>

<h2>Modifier une plante</h2>

<?php
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo '<p class="error">' . htmlspecialchars($error) . '</p>';
    }
}
?>

<form method="POST" action="edit.php?id=<?php echo htmlspecialchars($id); ?>">

    <label>Nom de la plante</label>
    <input type="text" name="nom" value="<?php echo htmlspecialchars($nom); ?>">

    <label>Prix de vente</label>
    <input type="number" step="0.01" name="prix_vente" value="<?php echo htmlspecialchars($prix); ?>">

    <label>Stock</label>
    <input type="number" name="stock" value="<?php echo htmlspecialchars($stock); ?>">

    <label>Seuil d'alerte</label>
    <input type="number" name="seuil_alerte" value="<?php echo htmlspecialchars($seuil); ?>">

    <label>Catégorie</label>
    <select name="categorie_id">
        <option value="">Choisir une catégorie</option>

        <?php foreach ($categories as $category) { ?>
            <option value="<?php echo $category['id']; ?>"
                <?php if ($categorieId == $category['id']) { echo 'selected'; } ?>>
                <?php echo htmlspecialchars($category['nom']); ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Enregistrer les modifications</button>
    <a href="index.php">Annuler</a>

</form>

<?php require_once 'includes/footer.php'; ?>
