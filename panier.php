<?php
/**
 * Fichier : panier.php
 * Objectif : Afficher et gérer le panier de l'utilisateur et le processus de validation.
 * Comportements clés :
 *  - Nécessite un utilisateur authentifié via $_SESSION['user']
 *  - Permet de retirer un événement du panier ($_SESSION['panier']) via POST remove_event
 *  - Au moment du checkout, vérifie la disponibilité et les inscriptions existantes, insère les inscriptions et décrémente les places disponibles
 *  - Vide le panier en session après une confirmation réussie
 * Remarque : Toutes les opérations BD utilisent des requêtes préparées et les sorties sont échappées.
 */
session_start();
require_once __DIR__ . '/config/connexion.php';

if (!isset($_SESSION['user'])) {
    header('Location: connexion.php');
    exit;
}

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

$u = $_SESSION['user'];
$st = $u['statut'] ?? 'Public';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_event'])) {
    $id = (int) $_POST['event_id'];
    $np = [];
    foreach ($_SESSION['panier'] as $p) {
        if ((int) $p !== $id) {
            $np[] = $p;
        }
    }
    $_SESSION['panier'] = $np;
    header('Location: panier.php');
    exit;
}

$ev = [];
$tot = 0.0;

if (!empty($_SESSION['panier'])) {
    $ph = implode(',', array_fill(0, count($_SESSION['panier']), '?'));
    $s = $pdo->prepare("SELECT * FROM event WHERE id_event IN ($ph)");
    $s->execute($_SESSION['panier']);
    $ev = $s->fetchAll();

    foreach ($ev as &$e) {
        $pr = ($st === 'Etudiant') ? (float) $e['prix_etudiant'] : (float) $e['prix_public'];
        $e['prix_applique'] = $pr;
        $tot += $pr;
    }
}

$msg = '';
$typ = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (empty($ev)) {
        $msg = 'Panier vide';
        $typ = 'error';
    } else {
        $er = false;
        
        foreach ($ev as $e) {
            $chk = $pdo->prepare('SELECT id_inscription FROM inscription WHERE id_utilisateur = ? AND id_evenement = ?');
            $chk->execute([(int) $u['id_user'], (int) $e['id_event']]);
            if ($chk->fetch()) {
                $msg = 'Deja inscrit';
                $typ = 'error';
                $er = true;
                break;
            }

            if ((int) $e['places_disponibles'] <= 0) {
                $msg = 'Pas de place';
                $typ = 'error';
                $er = true;
                break;
            }
        }

        if (!$er) {
            foreach ($ev as $e) {
                $ins = $pdo->prepare(
                    'INSERT INTO inscription (id_utilisateur, id_evenement, date_inscription, prix_applique, statut_inscription)
                     VALUES (?, ?, NOW(), ?, ?)'
                );
                $ins->execute([(int) $u['id_user'], (int) $e['id_event'], (float) $e['prix_applique'], 'confirmee']);
                $upd = $pdo->prepare('UPDATE event SET places_disponibles = places_disponibles - 1 WHERE id_event = ?');
                $upd->execute([(int) $e['id_event']]);
            }

            $_SESSION['panier'] = [];
            header('Location: panier.php?success=1');
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h2>Panier</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert success">Inscription confirmee</div>
    <?php endif; ?>

    <?php if ($msg): ?>
        <div class="alert <?php echo $typ; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <?php if (empty($ev) && !isset($_GET['success'])): ?>
        <p>Panier vide</p>
        <a href="events.php">Parcourir</a>
    <?php elseif (!empty($ev)): ?>
        <p>Tarif: <strong><?php echo htmlspecialchars(ucfirst($st)); ?></strong></p>

        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Lieu</th>
                    <th>Prix</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ev as $e): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($e['titre']); ?></td>
                        <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($e['date_event']))); ?></td>
                        <td><?php echo htmlspecialchars($e['lieu']); ?></td>
                        <td><?php echo number_format((float) $e['prix_applique'], 2); ?> MAD</td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="event_id" value="<?php echo (int) $e['id_event']; ?>">
                                <button type="submit" name="remove_event" class="danger">Retirer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align:right">Total:</td>
                    <td style="font-weight:700"><?php echo number_format($tot, 2); ?> MAD</td>
                </tr>
            </tfoot>
        </table>

        <div>
            <a href="events.php">Continuer</a>
            <form method="POST" style="display:inline">
                <button type="submit" name="checkout">Confirmer</button>
            </form>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
