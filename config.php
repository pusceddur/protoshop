<?php
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) 
    {
        $pdo = new PDO('mysql:host=localhost;dbname=protoshop', 'root', '1234');
    }
    return $pdo;
}