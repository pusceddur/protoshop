<?php
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) 
    {
        $pdo = new PDO('mysql:host=localhost;dbname=protoshop;charset=utf8mb4', 'root', '1234', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES);
}

function img_url(string $img, string $base = ''): string
{
    if (str_starts_with($img, 'http')){
        return $img;}
    return $base . $img;
}

function prix(float $p):string
{
    return number_format($p, 2, ',', '.'). ' €';
}

function upload_photo(array $file): ?string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $info = getimagesize($file['tmp_name']);
    if ($info === false) {
        return null;
    }
    $nom = bin2hex(random_bytes(8)) . image_type_to_extension($info[2]);
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $nom)) {
        return null;
    }
    return 'uploads/' . $nom;
}