<?php
require __DIR__ . '/config.php';
$produit = db()->query('SELECT * FROM produit ORDER BY id DESC')->fetchAll();
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="<?= base_url() ?>style.css">
    <title>Protoshop</title>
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
    <h1 class="titre">Les produits</h1>
    <?php if (!$produit): ?>
    <p>Aucun produit</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($produit as $p): ?>
                <a class="prod" href="<?= base_url() ?>produit/<?= e($p['slug']) ?>">
                <?php if ($p['image'] !== ''): ?>
                        <img src="<?= e(img_url($p['image'], base_url())) ?>" alt="<?= e($p['nom']) ?>">
                    <?php endif; ?>
                    <h2><?= e($p['nom']) ?></h2>
                    <p><?= e($p['description']) ?></p>
                    <p><?= prix((float) $p['prix']) ?></p>
                </a>
    <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>