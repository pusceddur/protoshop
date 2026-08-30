# Protoshop

Vitrine e-commerce en PHP natif : catalogue public et back-office protégé par mot de passe.
Réalisé sans framework ni dépendance.

<!-- Captures d'écran à ajouter ici : catalogue, fiche produit, back-office -->

**Stack** — PHP 8 · MySQL (PDO) · Bootstrap 5 · Apache / `mod_rewrite`

---

## Fonctionnalités

- Catalogue public et fiches produit
- URL lisibles : `/produit/clavier-mecanique`
- Back-office : ajout, modification, suppression
- Image par téléversement de fichier ou par URL externe
- Connexion par mot de passe, session expirant par inactivité

---

## Points techniques

- **Routage par slug** via `mod_rewrite`, slugs uniques générés depuis le nom du produit ; les anciennes URL `?id=` renvoient une redirection 301.
- **Portable sans configuration** : le projet tourne à l'identique dans un sous-répertoire ou à la racine d'un domaine, sans rien modifier entre développement et production.
- **Sessions** : régénération de l'identifiant à la connexion, expiration par inactivité, motif POST/Redirect/GET.
- **Secrets hors du dépôt** : `config.php` est versionné et identique partout, les identifiants vivent dans un fichier ignoré par git.
- **Requêtes préparées** PDO et échappement systématique des sorties.

---

## Installation

```bash
git clone https://github.com/pusceddur/protoshop.git
```

1. Importer `protoshop.sql` dans une base MySQL
2. Créer `secrets.php` à la racine :

   ```php
   <?php

   return [
       'db_host'        => 'localhost',
       'db_name'        => 'protoshop',
       'db_user'        => 'utilisateur',
       'db_pass'        => 'mot-de-passe',
       'admin_password' => 'mot-de-passe-admin',
   ];
   ```

3. Servir avec Apache ou LiteSpeed

> `mod_rewrite` est requis. Le serveur intégré de PHP (`php -S`) ne lit pas les `.htaccess` : les URL produit ne fonctionneraient pas.

---

## Améliorations prévues

Protection CSRF · hachage du mot de passe administrateur · remontée explicite des erreurs de téléversement · nettoyage des images orphelines · interface publique amelioré et responsive
