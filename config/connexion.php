<?php
require_once __DIR__ . '/config.php';

/**
 * Retourne un objet PDO connecté à la base de données.
 * La connexion est créée une seule fois (variable statique).
 *
 * >>> À COMPLÉTER (Partie 2) <<<
 */
function getConnexion(): PDO
{                       // fonction qui doit retourner un objet PDO

    // TODO 2.1 : construire le DSN
    $dsn = 'mysql:host=' . DB_HOST                   // 'mysql:host=localhost' : driver + serveur
        . ';port=' . DB_PORT                        // ';port=3306' : port de MySQL
        . ';dbname=' . DB_NAME                      // ';dbname=gestion_etudiants' : base à utiliser
        . ';charset=' . DB_CHARSET;                 // ';charset=utf8mb4' : encodage (évite Ã©)

    // TODO 2.2 : options PDO
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // une erreur SQL lève une PDOException
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // les lignes sont des tableaux associatifs
        PDO::ATTR_EMULATE_PREPARES => false,                // vraies requêtes préparées côté MySQL
    ];

    // TODO 2.3 : créer l'objet PDO
    try {                                                   // on tente la connexion
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);   // crée la connexion
    } catch (PDOException $e) {                             // si elle échoue...
        die('Erreur de connexion : ' . $e->getMessage());  // ...on affiche le message et on arrête
    }

    return $pdo;                                            // on retourne l'objet (sinon TypeError !)
}
/** Raccourci pour échapper une valeur avant de l'afficher dans le HTML (protection XSS) — FOURNI */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

?>