<?php
require __DIR__ . '/config.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = db()->prepare('SELECT * FROM produit WHERE id = ?');
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) echo 'Produit introuvable';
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
            <li><a href="1">Home</a></li>
            <li><a href="2">Produit</a></li>
            <li><a href="3"><img src="user-solid.svg" alt=""></a></li>
        </ul>
    </nav>
</div>
<div>
    <div class="detail">
        <img src="<?= e(img_url($produit['image'])) ?>" alt="<?= e($produit['nom']) ?>">
        
    </div>
</div>
</body>
</html>
