<?php
/**
 * Fichier : admin/dashboard.php
 * Objectif : Tableau de bord admin — lister et gérer les événements (liens créer/modifier/supprimer).
 * Comportements clés :
 *  - Nécessite une authentification admin via $_SESSION['user']['statut'] === 'admin'
 *  - Récupère les événements triés par date pour gestion
 */
session_start();
require_once __DIR__ . '/../config/connexion.php';

if (!isset($_SESSION['user']) || ($_SESSION['user']['statut'] ?? '') !== 'admin') {
    header('Location: ../connexion.php');
    exit;
}

$s = $pdo->prepare('SELECT * FROM event ORDER BY date_event DESC');
$s->execute();
$ev = $s->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div>
        <h2>Events</h2>
        <a href="event_form.php">+ Ajouter</a>
    </div>

    <?php if (empty($ev)): ?>
        <p>Aucun event</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date</th>
                    <th>Lieu</th>
                    <th>Etudiant</th>
                    <th>Public</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ev as $e): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($e['titre']); ?></td>
                        <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($e['date_event']))); ?></td>
                        <td><?php echo htmlspecialchars($e['lieu']); ?></td>
                        <td><?php echo (float) $e['prix_etudiant'] > 0 ? number_format((float) $e['prix_etudiant'], 0) . ' MAD' : 'Gratuit'; ?></td>
                        <td><?php echo (float) $e['prix_public'] > 0 ? number_format((float) $e['prix_public'], 0) . ' MAD' : 'Gratuit'; ?></td>
                        <td>
                            <a href="event_form.php?id=<?php echo (int) $e['id_event']; ?>">Edit</a>
                            <a href="event_delete.php?id=<?php echo (int) $e['id_event']; ?>" onclick="return confirm('Supprimer?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
