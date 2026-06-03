<?php
/**
 * Fichier : admin/event_delete.php
 * Objectif : Action admin pour supprimer un événement par son identifiant.
 * Comportements clés :
 *  - Nécessite une authentification admin
 *  - Supprime l'enregistrement d'événement (et effectue le nettoyage associé selon l'implémentation)
 */
session_start();
require_once __DIR__ . '/../config/connexion.php';

if (!isset($_SESSION['user']) || ($_SESSION['user']['statut'] ?? '') !== 'admin') {
    header('Location: ../connexion.php');
    exit;
}

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = (int) $_GET['id'];
$s = $pdo->prepare('DELETE FROM event WHERE id_event = ?');
$s->execute([$id]);

header('Location: dashboard.php');
exit;
?>
