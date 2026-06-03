<?php
/**
 * Fichier : admin/event_form.php
 * Objectif : Formulaire admin de création/modification d'événements.
 * Comportements clés :
 *  - Nécessite une authentification admin
 *  - En édition (GET id), charge les données de l'événement existant
 *  - Valide les champs POSTés et insère/met à jour l'événement via des requêtes préparées
 */
session_start();
require_once __DIR__ . '/../config/connexion.php';

if (!isset($_SESSION['user']) || ($_SESSION['user']['statut'] ?? '') !== 'admin') {
    header('Location: ../connexion.php');
    exit;
}

$ed = isset($_GET['id']) && ctype_digit($_GET['id']);
$v = ['Amphi Ibn Sina', 'Amphi Al Khwarizmi', 'Amphi Ibn Tofail', 'Bat A', 'Bat B', 'Bat C'];
$e = [
    'titre' => '',
    'description' => '',
    'date_event' => '',
    'lieu' => '',
    'prix_etudiant' => '0.00',
    'prix_public' => '0.00',
    'places_disponibles' => '0'
];

if ($ed) {
    $id = (int) $_GET['id'];
    $s = $pdo->prepare('SELECT * FROM event WHERE id_event = ?');
    $s->execute([$id]);
    $f = $s->fetch();
    if (!$f) {
        header('Location: dashboard.php');
        exit;
    }
    $e = $f;
}

if (!in_array($e['lieu'], $v) && $e['lieu'] !== '') {
    $v[] = $e['lieu'];
}

$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = trim($_POST['titre'] ?? '');
    $d = trim($_POST['description'] ?? '');
    $dt = trim($_POST['date_event'] ?? '');
    $l = trim($_POST['lieu'] ?? '');
    $pe = trim($_POST['prix_etudiant'] ?? '0');
    $pp = trim($_POST['prix_public'] ?? '0');
    $pl = trim($_POST['places_disponibles'] ?? '0');

    if ($t === '' || $d === '' || $dt === '' || $l === '') {
        $err[] = 'Tous les champs requis';
    }

    if ($l !== '' && !in_array($l, $v)) {
        $err[] = 'Lieu invalide';
    }

    if (!is_numeric($pe) || !is_numeric($pp) || !ctype_digit((string) $pl)) {
        $err[] = 'Prix/places doivent etre numeriques';
    }

    if (empty($err)) {
        if ($ed) {
            $s = $pdo->prepare(
                'UPDATE event SET titre = ?, description = ?, date_event = ?, lieu = ?, prix_etudiant = ?, prix_public = ?, places_disponibles = ? WHERE id_event = ?'
            );
            $s->execute([$t, $d, $dt, $l, (float) $pe, (float) $pp, (int) $pl, $id]);
        } else {
            $s = $pdo->prepare(
                'INSERT INTO event (titre, description, date_event, lieu, prix_etudiant, prix_public, places_disponibles) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $s->execute([$t, $d, $dt, $l, (float) $pe, (float) $pp, (int) $pl]);
        }
        header('Location: dashboard.php');
        exit;
    }

    $e = ['titre' => $t, 'description' => $d, 'date_event' => $dt, 'lieu' => $l, 'prix_etudiant' => $pe, 'prix_public' => $pp, 'places_disponibles' => $pl];
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h2><?php echo $ed ? 'Modifier' : 'Ajouter'; ?> event</h2>

    <?php if (!empty($err)): ?>
        <div class="alert error">
            <?php foreach ($err as $em): ?>
                <p><?php echo htmlspecialchars($em); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Titre <input type="text" name="titre" value="<?php echo htmlspecialchars($e['titre']); ?>" required></label>
        <label>Description <textarea name="description" rows="3" required><?php echo htmlspecialchars($e['description']); ?></textarea></label>
        <label>Date <input type="datetime-local" name="date_event" value="<?php echo htmlspecialchars(str_replace(' ', 'T', substr($e['date_event'], 0, 16))); ?>" required></label>
        
        <label>Lieu
            <select name="lieu" required>
                <option value="">Choisir</option>
                <?php foreach ($v as $vn): ?>
                    <option value="<?php echo htmlspecialchars($vn); ?>" <?php echo ($e['lieu'] === $vn) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($vn); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Prix Etudiant <input type="number" step="0.01" name="prix_etudiant" value="<?php echo htmlspecialchars((string) $e['prix_etudiant']); ?>" required></label>
        <label>Prix Public <input type="number" step="0.01" name="prix_public" value="<?php echo htmlspecialchars((string) $e['prix_public']); ?>" required></label>
        <label>Places <input type="number" name="places_disponibles" min="0" value="<?php echo htmlspecialchars((string) $e['places_disponibles']); ?>" required></label>

        <button type="submit"><?php echo $ed ? 'Mettre a jour' : 'Creer'; ?></button>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
