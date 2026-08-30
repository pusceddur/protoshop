<?php

session_start();

const ADMIN_TIMEOUT = 900;

/**
 * Identifiants. Jamais dans ce fichier : il est suivi par git.
 * En production : /home/identifiant/secrets.php, hors de public_html.
 * En local      : secrets.php a la racine du projet, ignore par git.
 */
function secrets(): array
{
    static $secrets = null;
    if ($secrets !== null) {
        return $secrets;
    }
    foreach ([dirname(__DIR__) . '/secrets.php', __DIR__ . '/secrets.php'] as $fichier) {
        if (is_file($fichier)) {
            return $secrets = require $fichier;
        }
    }
    http_response_code(500);
    exit('Configuration manquante : secrets.php introuvable.');
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null)
    {
        $s = secrets();
        $dsn = "mysql:host={$s['db_host']};dbname={$s['db_name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $s['db_user'], $s['db_pass'], [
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

function slugify(string $texte): string
{
    $accents = [
        'à'=>'a','á'=>'a','â'=>'a','ã'=>'a','ä'=>'a','å'=>'a','æ'=>'ae','ç'=>'c',
        'è'=>'e','é'=>'e','ê'=>'e','ë'=>'e','ì'=>'i','í'=>'i','î'=>'i','ï'=>'i',
        'ñ'=>'n','ò'=>'o','ó'=>'o','ô'=>'o','õ'=>'o','ö'=>'o','ø'=>'o','œ'=>'oe',
        'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u','ý'=>'y','ÿ'=>'y','ß'=>'ss',
    ];
    $s = mb_strtolower($texte, 'UTF-8');
    $s = strtr($s, $accents);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    $s = trim($s, '-');
    return $s !== '' ? $s : 'produit';
}

function slug_unique(string $nom, ?int $ignorer = null): string
{
    $base = slugify($nom);
    $slug = $base;
    $n = 2;
    while (true) {
        $sql = 'SELECT COUNT(*) FROM produit WHERE slug = ?';
        $params = [$slug];
        if ($ignorer !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignorer;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        if (!$stmt->fetchColumn()) {
            return $slug;
        }
        $slug = $base . '-' . $n++;
    }
}

/**
 * Chemin de base du site, slash final compris.
 * Rend '/protoshop/' en local et '/' sur o2switch, tout seul.
 */
function base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $racine = strtr(__DIR__, DIRECTORY_SEPARATOR, '/');
    $script = strtr(dirname($_SERVER['SCRIPT_FILENAME']), DIRECTORY_SEPARATOR, '/');

    // combien de dossiers separent le script courant de la racine du projet
    $niveaux = 0;
    if (stripos($script, $racine) === 0) {
        $reste = trim(substr($script, strlen($racine)), '/');
        $niveaux = $reste === '' ? 0 : substr_count($reste, '/') + 1;
    }

    // on decoupe l'URL a la main : dirname() ne rend pas la meme chose
    // sous Windows et sous Linux quand le chemin est court ('/admin')
    $morceaux = array_values(array_filter(explode('/', $_SERVER['SCRIPT_NAME']), 'strlen'));
    array_pop($morceaux);
    for ($i = 0; $i < $niveaux; $i++) {
        array_pop($morceaux);
    }

    return $base = '/' . ($morceaux ? implode('/', $morceaux) . '/' : '');
}
