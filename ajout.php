<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $stmt = db()->prepare(
            'INSERT INTO produit (nom, image, description, prix) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $_POST['nom'],
            $_POST['image'],
            $_POST['description'],
            $_POST['prix'],
        ]);
        header('Location: index.php');
        exit;
    }