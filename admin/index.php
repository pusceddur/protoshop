<?php
require __DIR__ . '/../config.php';

$errore = '';

if (isset($_POST['password'])) {
    if ($_POST['password'] === secrets()['admin_password']) {
        $_SESSION['admin'] = true;
        $_SESSION['admin_last'] = time();
        session_regenerate_id(true);
        // on redirige pour que F5 ne renvoie pas le mot de passe
        header('Location: ' . base_url() . 'admin/index.php');
        exit;
    } else {
        $errore = "C'est pas le bon mot de passe.";
    }
}

if (!empty($_SESSION['admin'])) {
    if (time() - ($_SESSION['admin_last'] ?? 0) > ADMIN_TIMEOUT) {
        unset($_SESSION['admin'], $_SESSION['admin_last']);
        $errore = 'Session expirée, reconnecte-toi.';
    } else {
        $_SESSION['admin_last'] = time();
    }
}

if (empty($_SESSION['admin'])) {
    ?>

    <!doctype html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="../style.css">
        <title>Admin - Login</title>
    </head>
    <body>
    <div>
        <nav>
            <h1><a href="../index.php">Protoshop</a></h1>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="index.php"><img src="../user-solid.svg" alt="Admin"></a></li>
            </ul>
        </nav>
    </div>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow p-4 login-card">
            <h3 class="text-center mb-4">Admin Login</h3>
            <?php if ($errore): ?>
                <div class="alert alert-danger" role="alert"><?= e($errore) ?></div>
            <?php endif; ?>
            <form method="post" action="index.php">
                <div class="mb-3">
                    <label for="adminPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" id="adminPassword" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Sign In</button>
            </form>
        </div>
    </div>
    </body>
    </html>
    <?php
    exit;
}


$action = $_POST['action'] ?? '';

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: ../index.php');
    exit;
}

if ($action === 'ajouter' || $action === 'modifier') {
    $image = upload_photo($_FILES['photo'] ?? ['error' => UPLOAD_ERR_NO_FILE]) ?? $_POST['image'];
}

if ($action === 'ajouter') {
    db()->prepare('INSERT INTO produit (nom, slug, image, description, prix) VALUES (?, ?, ?, ?, ?)')
        ->execute([$_POST['nom'], slug_unique($_POST['nom']), $image, $_POST['description'], $_POST['prix']]);
    header('Location: index.php');
    exit;
}

if ($action === 'modifier') {
    $id = (int) $_POST['id'];
    db()->prepare('UPDATE produit SET nom = ?, slug = ?, image = ?, description = ?, prix = ? WHERE id = ?')
        ->execute([$_POST['nom'], slug_unique($_POST['nom'], $id), $image, $_POST['description'], $_POST['prix'], $id]);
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Protoshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="admin">
<h1>Admin</h1>

<div class="mb-3">
    <a href="../index.php" class="btn btn-secondary">&larr; Retour au site</a>
    <form method="post" action="index.php" class="d-inline">
        <input type="hidden" name="action" value="logout">
        <button class="btn btn-danger">Se déconnecter</button>
    </form>
</div>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Nom</th>
            <th scope="col">Prix</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($produits as $p): ?>
        <tr>
            <th scope="row"><?= (int) $p['id'] ?></th>
            <td><?= e($p['nom']) ?></td>
            <td><?= prix((float) $p['prix']) ?></td>
            <td>
                <a href="?edit=<?= (int) $p['id'] ?>" class="btn btn-sm btn-secondary">Modifier</a>
                <form class="d-inline" method="post" onsubmit="return confirm('Supprimer ce produit ?')">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <button class="btn btn-sm btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2><?= $edit ? 'Modifier le produit #' . (int) $edit['id'] : 'Ajouter un produit' ?></h2>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?= $edit ? 'modifier' : 'ajouter' ?>">
    <?php if ($edit): ?>
        <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" value="<?= e($edit['nom'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label for="photo" class="form-label">Charger une photo</label>
        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">ou tapez l'URL de l'image</label>
        <input type="text" class="form-control" id="image" name="image" value="<?= e($edit['image'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3" required><?= e($edit['description'] ?? '') ?></textarea>
    </div>
    <div class="mb-3">
        <label for="prix" class="form-label">Prix</label>
        <input type="number" class="form-control" id="prix" name="prix" step="0.01" min="0" value="<?= e($edit['prix'] ?? '') ?>" required>
    </div>
    <button class="btn btn-primary">Enregistrer</button>
    <?php if ($edit): ?><a href="index.php" class="btn btn-secondary">Annuler</a><?php endif; ?>
</form>
</body>
</html>
