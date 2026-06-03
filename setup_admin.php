<?php
<?php
/**
 * Fichier : setup_admin.php
 * Objectif : Page d'installation/réinitialisation d'un compte admin en un clic.
 * Crée ou met à jour un compte administrateur avec des identifiants connus.
 *
 * Identifiants créés :
 *   login : admin
 *   mot de passe : admin123
 *
 * Remarque :
 * - Ne garder ce fichier que pour une installation locale ou de démonstration.
 * - Supprimez-le ou protégez-le en production.
 */
 *   login: admin
 *   password: admin123
 *
 * NOTE:
 * - Keep this file only for local/demo setup.
 * - Delete or protect it in production.
 */

session_start();
require_once __DIR__ . '/config/connexion.php';

/**
 * SECURITY GUARD:
 * Allow access if:
 * 1. No admin exists yet (first-time setup), OR
 * 2. Current user is already an admin
 */
$stmtAdminExists = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE statut = ?');
$stmtAdminExists->execute(['admin']);
$adminCount = (int) $stmtAdminExists->fetchColumn();

$isAdmin = isset($_SESSION['user']) && ($_SESSION['user']['statut'] ?? '') === 'admin';

if ($adminCount > 0 && !$isAdmin) {
    header('Location: connexion.php');
    exit;
}

$message = '';
$error = '';

if ($adminCount === 0 || $isAdmin) {
    $plainPassword = 'admin123';

    $stmtCheck = $pdo->prepare('SELECT id_user FROM utilisateur WHERE login = ? LIMIT 1');
    $stmtCheck->execute(['admin']);
    $existing = $stmtCheck->fetch();

    if ($existing) {
        $stmtUpdate = $pdo->prepare(
            'UPDATE utilisateur
             SET nom = ?, prenom = ?, email = ?, mdp = ?, statut = ?, code_etudiant = NULL,
                 motivation = ?, justificatif = NULL, centres_interet = ?, est_actif = 1
             WHERE login = ?'
        );

        $stmtUpdate->execute([
            'Admin',
            'PFM',
            'admin@um5r.ac.ma',
            $plainPassword,
            'admin',
            'Neant',
            'Administration, Gestion',
            'admin'
        ]);

        $message = 'Compte admin mis a jour avec succes.';
    } else {
        $stmtInsert = $pdo->prepare(
            'INSERT INTO utilisateur
             (nom, prenom, email, login, mdp, statut, code_etudiant, motivation, justificatif, centres_interet, est_actif)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $stmtInsert->execute([
            'Admin',
            'PFM',
            'admin@um5r.ac.ma',
            'admin',
            $plainPassword,
            'admin',
            null,
            'Neant',
            null,
            'Administration, Gestion',
            1
        ]);

        $message = 'Compte admin cree avec succes.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card small-card">
    <h2>Setup Admin</h2>

    <?php if ($message): ?>
        <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="info-box">
        <p><strong>Configuration admin terminee.</strong></p>
        <p>Identifiants : <code>admin</code> / <code>admin123</code></p>
        <p><a class="btn-inline" href="connexion.php">Aller a la page de connexion</a></p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
