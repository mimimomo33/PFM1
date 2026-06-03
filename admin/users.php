<?php
/**
 * Fichier : admin/users.php
 * Objectif : Interface admin pour lister les utilisateurs et basculer leur état actif.
 * Comportements clés :
 *  - Nécessite une authentification admin
 *  - Bascule la colonne `est_actif` pour un utilisateur donné (via GET `toggle`)
 *  - Affiche la liste des utilisateurs en échappant les sorties avec htmlspecialchars()
 */
session_start();
require_once __DIR__ . '/../config/connexion.php';

if (!isset($_SESSION['user']) || ($_SESSION['user']['statut'] ?? '') !== 'admin') {
    header('Location: ../connexion.php');
    exit;
}

if (isset($_GET['toggle']) && ctype_digit($_GET['toggle'])) {
    $t = (int) $_GET['toggle'];
    if ($t !== (int) $_SESSION['user']['id_user']) {
        $pdo->prepare('UPDATE utilisateur SET est_actif = NOT est_actif WHERE id_user = ?')->execute([$t]);
    }
    header('Location: users.php');
    exit;
}

$s = $pdo->prepare('SELECT * FROM utilisateur ORDER BY id_user DESC');
$s->execute();
$us = $s->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div>
        <h2>Users</h2>
        <a href="dashboard.php">Retour</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Login</th>
                <th>Type</th>
                <th>Actif</th>
                <th>Justif</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($us as $u): ?>
                <tr>
                    <td><?php echo (int) $u['id_user']; ?></td>
                    <td><?php echo htmlspecialchars($u['prenom'] . ' ' . $u['nom']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo htmlspecialchars($u['login']); ?></td>
                    <td><?php echo htmlspecialchars(ucfirst($u['statut'])); ?></td>
                    <td><?php echo $u['est_actif'] ? 'Oui' : 'Non'; ?></td>
                    <td>
                        <?php if ($u['justificatif']): ?>
                            <a href="../<?php echo htmlspecialchars($u['justificatif']); ?>" target="_blank">Voir</a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ((int) $u['id_user'] !== (int) $_SESSION['user']['id_user']): ?>
                            <a href="users.php?toggle=<?php echo (int) $u['id_user']; ?>" onclick="return confirm('<?php echo $u['est_actif'] ? 'Desactiver' : 'Activer'; ?>?')">
                                <?php echo $u['est_actif'] ? 'Desactiver' : 'Activer'; ?>
                            </a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
