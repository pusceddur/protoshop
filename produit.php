<?php
require __DIR__ . '/config.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = db()->prepare('SELECT * FROM produit WHERE id = ?');
$stmt->execute([$id]);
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
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div>
    <nav>
        <h1><a href="index.php">Protoshop</a></h1>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="admin/index.php"><img src="user-solid.svg" alt="Admin"></a></li>
        </ul>
    </nav>
</div>
<div>
    <div class="detail">
        <img src="<?= e(img_url($produit['image'])) ?>" alt="<?= e($produit['nom']) ?>">
        <h2><?= e($produit['nom']) ?></h2>
        <p><?= e($produit['description']) ?></p>
        <p><?= prix((float) $produit['prix']) ?></p>
    </div>
</div>
</body>
</html>
