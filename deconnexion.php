<?php
/**
 * Fichier : deconnexion.php
 * Objectif : Déconnecter l'utilisateur courant en vidant et détruisant la session.
 * Comportements clés :
 *  - Vide $_SESSION, appelle session_destroy() et redirige vers la page de connexion
 */
// Start (or resume) the session so current authentication data can be cleared safely.
session_start();

// Empty the session array to remove all stored session variables.
$_SESSION = [];

// Destroy the session on the server to fully log out the user.
session_destroy();

// Redirect to login page after logout.
header('Location: connexion.php');
// Stop script execution immediately after redirect.
exit;

