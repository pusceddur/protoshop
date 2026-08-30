<?php
require __DIR__ . '/config.php';

$slug = $_GET['slug'] ?? '';

// ancienne adresse ?id=9 : redirection permanente vers la nouvelle
if ($slug === '' && isset($_GET['id'])) {
    $stmt = db()->prepare('SELECT slug FROM produit WHERE id = ?');
    $stmt->execute([(int) $_GET['id']]);
    if ($ancien = $stmt->fetchColumn()) {
        header('Location: ' . base_url() . 'produit/' . $ancien, true, 301);
        exit;
    }
}

$stmt = db()->prepare('SELECT * FROM produit WHERE slug = ?');
$stmt->execute([$slug]);
$produit = $stmt->fetch();


if (!$produit) {
    http_response_code(404);
    exit('Produit introuvable');
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= e($produit['nom']) ?> - Protoshop</title>
    <link rel="stylesheet" href="<?= base_url() ?>style.css">
</head>
<body>
<div>
    <nav>
        <h1><a href="<?= base_url() ?>index.php">Protoshop</a></h1>
        <ul>
            <li><a href="<?= base_url() ?>index.php">Home</a></li>
            <li><a href="<?= base_url() ?>admin/index.php"><img src="<?= base_url() ?>user-solid.svg" alt="Admin"></a></li>
        </ul>
    </nav>
</div>
<div>
    <div class="detail">
        <?php if ($produit['image'] !== ''): ?>
            <img src="<?= e(img_url($produit['image'], base_url())) ?>" alt="<?= e($produit['nom']) ?>">
        <?php endif; ?>
        <h2><?= e($produit['nom']) ?></h2>
        <p><?= e($produit['description']) ?></p>
        <p><?= prix((float) $produit['prix']) ?></p>
    </div>
</div>
</body>
</html>
