<?php
require __DIR__ . '/../config.php';

$action = $_POST['action'] ?? '';

if ($action === 'ajouter' || $action === 'modifier') {
    $image = upload_photo($_FILES['photo'] ?? ['error' => UPLOAD_ERR_NO_FILE]) ?? $_POST['image'];
}

if ($action === 'ajouter') {
    db()->prepare('INSERT INTO produit (nom, image, description, prix) VALUES (?, ?, ?, ?)')
        ->execute([$_POST['nom'], $image, $_POST['description'], $_POST['prix']]);
    header('Location: index.php');
    exit;
}

if ($action === 'modifier') {
    db()->prepare('UPDATE produit SET nom = ?, image = ?, description = ?, prix = ? WHERE id = ?')
        ->execute([$_POST['nom'], $image, $_POST['description'], $_POST['prix'], (int) $_POST['id']]);
    header('Location: index.php');
    exit;
}

if ($action === 'supprimer') {
    db()->prepare('DELETE FROM produit WHERE id = ?')->execute([(int) $_POST['id']]);
    header('Location: index.php');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM produit WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}

$produits = db()->query('SELECT * FROM produit ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Protoshop</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin-bottom: 20px; }
        td, th { border: 1px solid #999; padding: 5px 10px; }
        form.ligne { display: inline; }
        label { display: block; margin-top: 5px; }
    </style>
</head>
<body>
<h1>Admin</h1>
<p><a href="../index.php">&larr; Retour au site</a></p>

<table>
    <tr><th>ID</th><th>Nom</th><th>Prix</th><th>Actions</th></tr>
    <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= (int) $p['id'] ?></td>
            <td><?= e($p['nom']) ?></td>
            <td><?= prix((float) $p['prix']) ?></td>
            <td>
                <a href="?edit=<?= (int) $p['id'] ?>">Modifier</a>
                <form class="ligne" method="post" onsubmit="return confirm('Supprimer ce produit ?')">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <button>Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2><?= $edit ? 'Modifier le produit #' . (int) $edit['id'] : 'Ajouter un produit' ?></h2>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?= $edit ? 'modifier' : 'ajouter' ?>">
    <?php if ($edit): ?>
        <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
    <?php endif; ?>
    <label>Nom <input type="text" name="nom" value="<?= e($edit['nom'] ?? '') ?>" required></label>
    <label>Charger une photo<input type="file" name="photo" accept="image/*"></label>
    <label>ou tapez l'URL de l'image <input type="text" name="image" value="<?= e($edit['image'] ?? '') ?>"></label>
    <label>Description <textarea name="description" required><?= e($edit['description'] ?? '') ?></textarea></label>
    <label>Prix <input type="number" name="prix" step="0.01" min="0" value="<?= e($edit['prix'] ?? '') ?>" required></label>
    <button>Enregistrer</button>
    <?php if ($edit): ?><a href="index.php">Annuler</a><?php endif; ?>
</form>
</body>
</html>
