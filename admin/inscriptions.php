<?php
/**
 * Fichier : admin/inscriptions.php
 * Objectif : Vue admin pour lister et supprimer des inscriptions.
 * Comportements clés :
 *  - Nécessite une authentification admin
 *  - Permet la suppression d'une inscription et restaure la capacité de l'événement
 *  - Affiche les inscriptions récentes avec les données utilisateurs et événements
 */
session_start();
require_once __DIR__ . '/../config/connexion.php';

if (!isset($_SESSION['user']) || ($_SESSION['user']['statut'] ?? '') !== 'admin') {
    header('Location: ../connexion.php');
    exit;
}

if (isset($_GET['delete']) && ctype_digit($_GET['delete'])) {
    $d = (int) $_GET['delete'];
    $r = $pdo->prepare(
        'UPDATE event SET places_disponibles = places_disponibles + 1
         WHERE id_event = (SELECT id_evenement FROM inscription WHERE id_inscription = ?)'
    );
    $r->execute([$d]);
    $del = $pdo->prepare('DELETE FROM inscription WHERE id_inscription = ?');
    $del->execute([$d]);
    header('Location: inscriptions.php?deleted=1');
    exit;
}

$s = $pdo->prepare(
    'SELECT i.*, u.nom, u.prenom, u.login, u.statut AS user_statut, e.titre AS event_titre
     FROM inscription i
     JOIN utilisateur u ON i.id_utilisateur = u.id_user
     JOIN event e ON i.id_evenement = e.id_event
     ORDER BY i.date_inscription DESC'
);
$s->execute();
$in = $s->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div>
        <h2>Inscriptions</h2>
        <a href="dashboard.php">Retour</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert success">Supprimee</div>
    <?php endif; ?>

    <?php if (empty($in)): ?>
        <p>Aucune inscription</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($in as $i): ?>
                    <tr>
                        <td><?php echo (int) $i['id_inscription']; ?></td>
                        <td><?php echo htmlspecialchars($i['prenom'] . ' ' . $i['nom']); ?> (<?php echo htmlspecialchars($i['login']); ?>)</td>
                        <td><?php echo htmlspecialchars($i['event_titre']); ?></td>
                        <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($i['date_inscription']))); ?></td>
                        <td><?php echo number_format((float) $i['prix_applique'], 2); ?> MAD</td>
                        <td><?php echo htmlspecialchars(ucfirst($i['statut_inscription'])); ?></td>
                        <td>
                            <a href="inscriptions.php?delete=<?php echo (int) $i['id_inscription']; ?>" onclick="return confirm('Supprimer?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>Total: <strong><?php echo count($in); ?></strong></p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
