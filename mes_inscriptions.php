<?php
/**
 * Fichier : mes_inscriptions.php
 * Objectif : Afficher les inscriptions de l'utilisateur connecté et permettre l'annulation.
 * Comportements clés :
 *  - Nécessite un utilisateur authentifié via $_SESSION['user']
 *  - Traite le POST cancel_inscription pour marquer une inscription comme annulée et restaurer les places de l'événement
 *  - Liste toutes les inscriptions de l'utilisateur avec les détails des événements
 */
// Start (or resume) session to identify the authenticated user.
session_start();
// Load PDO connection for inscription and event queries.
require_once __DIR__ . '/config/connexion.php';

// Protect page: only logged-in users can access their registrations.
if (!isset($_SESSION['user'])) {
    header('Location: connexion.php');
    exit;
}

// Shortcut to current user session payload.
$u = $_SESSION['user'];

// Handle cancellation action submitted via POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_inscription'])) {
    $i = (int) $_POST['inscription_id'];
    
    if ($i > 0) {
        $c = $pdo->prepare('SELECT id_evenement FROM inscription WHERE id_inscription = ? AND id_utilisateur = ?');
        $c->execute([$i, (int) $u['id_user']]);
        $f = $c->fetch();

        if ($f) {
            $pdo->prepare('UPDATE event SET places_disponibles = places_disponibles + 1 WHERE id_event = ?')
                ->execute([(int) $f['id_evenement']]);
            $pdo->prepare('UPDATE inscription SET statut_inscription = ? WHERE id_inscription = ?')
                ->execute(['annulee', $i]);
        }
    }
    header('Location: mes_inscriptions.php');
    exit;
}

// Fetch all registrations for this user with event details.
$s = $pdo->prepare(
    'SELECT i.*, e.titre, e.date_event, e.lieu
     FROM inscription i
     JOIN event e ON i.id_evenement = e.id_event
     WHERE i.id_utilisateur = ?
     ORDER BY i.date_inscription DESC'
);
$s->execute([(int) $u['id_user']]);
$in = $s->fetchAll();

// Compute total confirmed spending and active registrations count.
$t = 0;
$a = 0;
foreach ($in as $x) {
    if ($x['statut_inscription'] === 'confirmee') {
        $t += (float) $x['prix_applique'];
        $a++;
    }
}

// Render shared header after backend logic is complete.
require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h2>Mes Inscriptions</h2>

    <?php if (empty($in)): ?>
        <p>Aucune inscription</p>
        <a href="events.php">Decouvrir</a>
    <?php else: ?>
        <p>Total: <strong><?php echo number_format($t, 2); ?> MAD</strong> | Actif: <strong><?php echo $a; ?></strong></p>

        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Lieu</th>
                    <th>Inscrit</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($in as $x): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($x['titre']); ?></td>
                        <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($x['date_event']))); ?></td>
                        <td><?php echo htmlspecialchars($x['lieu']); ?></td>
                        <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($x['date_inscription']))); ?></td>
                        <td><?php echo number_format((float) $x['prix_applique'], 2); ?> MAD</td>
                        <td><?php echo htmlspecialchars(ucfirst($x['statut_inscription'])); ?></td>
                        <td>
                            <?php if ($x['statut_inscription'] === 'confirmee'): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="inscription_id" value="<?php echo (int) $x['id_inscription']; ?>">
                                    <button type="submit" name="cancel_inscription" class="danger">Annuler</button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
