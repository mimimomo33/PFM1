<?php
/**
 * Fichier : events.php
 * Objectif : Afficher la liste des événements et gérer l'ajout au panier.
 * Comportements clés :
 *  - Nécessite un utilisateur authentifié via $_SESSION['user']
 *  - Initialise et maintient $_SESSION['panier'] contenant les ID d'événements
 *  - Traite les requêtes POST (add_event) pour ajouter un événement au panier en session
 *  - Utilise des requêtes PDO préparées pour récupérer les événements et les inscriptions
 * Remarque : Les sorties HTML sont échappées avec htmlspecialchars() lors de l'affichage.
 */
// Démarre (ou reprend) la session PHP pour accéder à l'utilisateur connecté et au panier.
session_start();

// Charge la connexion PDO afin d'exécuter les requêtes SQL de façon fiable et sécurisée.
require_once __DIR__ . '/config/connexion.php';

// Protège la page : seuls les utilisateurs connectés peuvent consulter/ajouter des événements.
if (!isset($_SESSION['user'])) {
    // Redirige vers la page de connexion si aucun utilisateur n'est authentifié.
    header('Location: connexion.php');
    // Interrompt immédiatement le script après redirection pour éviter toute exécution supplémentaire.
    exit;
}

// Initialise le panier en session s'il n'existe pas encore.
// Le panier stocke des identifiants d'événements pour la session courante.
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Raccourci local vers les informations utilisateur en session.
$u = $_SESSION['user'];
// Le statut (Etudiant/Public) détermine le tarif appliqué plus bas.
$st = $u['statut'];
// Message d'information affiché à l'utilisateur.
$m = '';
// Type de message (classe CSS : success/error).
$t = '';

// Traite l'action "Ajouter au panier" envoyée via formulaire POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_event'])) {
    // Le cast (int) force un type entier pour sécuriser comparaisons et paramètres SQL.
    $id = (int) $_POST['event_id'];
    
    // Requête préparée PDO : protège contre l'injection SQL en séparant SQL et données.
    $c = $pdo->prepare('SELECT id_inscription FROM inscription WHERE id_utilisateur = ? AND id_evenement = ?');
    // Exécute avec paramètres typés (id_user casté en int pour cohérence de type).
    $c->execute([(int) $u['id_user'], $id]);
    
    // Si déjà inscrit à l'événement, on bloque l'ajout au panier.
    if ($c->fetch()) {
        $m = 'Deja inscrit';
        $t = 'error';
    // Si déjà présent dans le panier session, on évite les doublons.
    } elseif (in_array($id, $_SESSION['panier'])) {
        $m = 'Deja au panier';
        $t = 'error';
    } else {
        // Ajoute l'id événement au panier en session (persistance durant la navigation).
        $_SESSION['panier'][] = $id;
        $m = 'Ajoute';
        $t = 'success';
    }
}

// Requête préparée pour récupérer tous les événements triés par date croissante.
$s = $pdo->prepare('SELECT * FROM event ORDER BY date_event ASC');
$s->execute();
$ev = $s->fetchAll();

// Récupère les événements déjà réservés par l'utilisateur pour adapter l'affichage des boutons.
$r = $pdo->prepare('SELECT id_evenement FROM inscription WHERE id_utilisateur = ?');
$r->execute([(int) $u['id_user']]);
$reg = [];
foreach ($r->fetchAll() as $x) {
    $reg[] = $x['id_evenement'];
}

// Inclut l'en-tête partagé du site après le traitement backend.
require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h2>Events</h2>

    <?php if ($m): ?>
        <div class="alert <?php echo $t; ?>"><?php echo htmlspecialchars($m); ?></div>
    <?php endif; ?>

    <?php if (empty($ev)): ?>
        <p>Pas d'events</p>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($ev as $e):
                $ic = in_array((int) $e['id_event'], $_SESSION['panier']);
                $ir = in_array((int) $e['id_event'], $reg);
                $p = ($st === 'Etudiant') ? (float) $e['prix_etudiant'] : (float) $e['prix_public'];
                $f = (int) $e['places_disponibles'] <= 0;
            ?>
                <div class="event-card <?php echo $ir ? 'registered' : ''; ?>">
                    <h3><?php echo htmlspecialchars($e['titre']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($e['description'], 0, 80)); ?></p>
                    <p><?php echo htmlspecialchars(date('d/m/Y', strtotime($e['date_event']))); ?></p>
                    <p><?php echo htmlspecialchars($e['lieu']); ?></p>
                    <p><?php echo number_format($p, 2); ?> MAD</p>
                    <p><?php echo (int) $e['places_disponibles']; ?> places</p>
                    
                    <?php if ($ir): ?>
                        <button disabled>Inscrit</button>
                    <?php elseif ($ic): ?>
                        <button disabled>Panier</button>
                    <?php elseif ($f): ?>
                        <button disabled>Complet</button>
                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="event_id" value="<?php echo (int) $e['id_event']; ?>">
                            <button name="add_event">Ajouter</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
