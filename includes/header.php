<?php
/**
 * Fichier : includes/header.php
 * Objectif : En-tête global inclus sur la plupart des pages. Démarre la session et prépare les données de navigation.
 * Comportements clés :
 *  - S'assure que la session PHP est démarrée
 *  - Expose $user (depuis $_SESSION['user']) et $cartCount pour les templates
 *  - Calcule un chemin de base ($baseUrl) pour que les liens fonctionnent depuis des sous-dossiers (ex. /admin)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;

// Determine base path dynamically
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$baseUrl = ($scriptDir === '/' || $scriptDir === '\\') ? '' : $scriptDir;

// If we are inside /admin, go one level up
if (basename($scriptDir) === 'admin') {
    $baseUrl = dirname($scriptDir);
    if ($baseUrl === '/' || $baseUrl === '\\') {
        $baseUrl = '';
    }
}

$cartCount = isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration Platform (PFM)</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo htmlspecialchars($baseUrl); ?>/assets/style.css">
</head>
<body>
<header class="main-header">
    <div class="header-top">
        <h1>Event Registration Platform</h1>
        <?php if ($user): ?>
            <span class="user-badge">
                <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?>
                <span class="status-tag <?php echo htmlspecialchars(strtolower($user['statut'])); ?>">
                    <?php echo htmlspecialchars(ucfirst($user['statut'])); ?>
                </span>
            </span>
        <?php endif; ?>
    </div>
    <nav class="navbar">
        <?php if (!$user): ?>
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/inscription.php">Inscription</a>
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/connexion.php">Connexion</a>
        <?php else: ?>
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/events.php">Evenements</a>
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/panier.php">Panier<?php if ($cartCount > 0): ?> <span class="cart-badge"><?php echo $cartCount; ?></span><?php endif; ?></a>
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/mes_inscriptions.php">Mes Inscriptions</a>
            <?php if (($user['statut'] ?? '') === 'admin'): ?>
                <a href="<?php echo htmlspecialchars($baseUrl); ?>/admin/dashboard.php">Admin</a>
            <?php endif; ?>
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/deconnexion.php">Deconnexion</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
