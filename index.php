<?php
/**
 * Fichier : index.php
 * Objectif : Page d'entrée qui redirige les utilisateurs authentifiés vers events et les autres vers la page de connexion.
 * Comportements clés :
 *  - Démarre la session et redirige vers events.php si un utilisateur est connecté
 *  - Sinon, redirige vers la page de connexion (connexion.php)
 */
// Start (or resume) session to access authentication state.
session_start();

// Si l'utilisateur est déjà connecté, on l'envoie directement vers le catalogue d'événements.
if (isset($_SESSION['user'])) {
    // Redirection HTTP vers la page principale après connexion.
    header('Location: events.php');
    // Très important : on arrête le script juste après la redirection.
    // Cela évite toute sortie HTML parasite ou exécution de logique non voulue.
    exit;
}

// Si aucun utilisateur n'est connecté, on redirige vers la page de connexion.
header('Location: connexion.php');
// On termine le script pour garantir un flux de redirection propre et prévisible.
exit;
