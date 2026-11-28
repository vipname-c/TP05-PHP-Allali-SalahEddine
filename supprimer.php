<?php
/**
 * BONUS 5.2 : suppression d'un étudiant.
 * Reçoit l'id en POST, exécute un DELETE préparé, puis redirige vers la liste.
 *
 * >>> À COMPLÉTER <<<
 */
require_once __DIR__ . '/config/connexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: liste.php');
    exit;
}

// (fourni) récupération et validation de l'id : entier ou false
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $pdo = getConnexion();

    $stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = :id');  // 5.2.a : DELETE préparé

    $stmt->bindValue(':id', $id, PDO::PARAM_INT);                   // 5.2.b : id lié comme entier
    $stmt->execute();                                               // exécute la suppression

    if ($stmt->rowCount() === 1) {                                  // 5.2.c : une ligne supprimée ?
        header('Location: liste.php?supprime=1');                   // oui : retour à la liste + message
        exit;                                                       // arrête le script
    }
}

header('Location: liste.php');
exit;
