<?php
/**
 * Fichier : inscription.php
 * Objectif : Gérer l'inscription des utilisateurs (formulaire d'enregistrement) et le téléchargement de justificatif.
 * Comportements clés :
 *  - Valide les champs du formulaire (domaine de l'email, code étudiant si nécessaire, nombre de centres sélectionnés)
 *  - Valide le fichier uploadé (extension, taille, erreur) et le déplace dans /uploads/
 *  - Insère un nouvel enregistrement dans la table `utilisateur` avec des requêtes préparées
 * Remarque : Utilise htmlspecialchars() pour l'affichage des messages et suit les règles de validation d'upload.
 */
// Start (or resume) the session for consistent request context.
session_start();
// Load PDO database connection.
require_once __DIR__ . '/config/connexion.php';

// Collect validation errors to display in the UI.
$err = [];
// Success message shown after successful registration.
$ok = '';

// Handle registration only when the form is submitted via POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['nom'] ?? '');
    $p = trim($_POST['prenom'] ?? '');
    $e = trim($_POST['email'] ?? '');
    $l = trim($_POST['login'] ?? '');
    $m = $_POST['mdp'] ?? '';
    $s = $_POST['statut'] ?? 'Public';
    $c = trim($_POST['code_etudiant'] ?? '');
    $mot = trim($_POST['motivation'] ?? '');
    $int = $_POST['centres_interet'] ?? [];

    $pt = explode('@', $e);
    if (count($pt) !== 2 || $pt[1] !== 'um5r.ac.ma') {
        $err[] = 'Email doit etre @um5r.ac.ma';
    }

    if ($s === 'Etudiant' && $c === '') {
        $err[] = 'Code etudiant requis';
    }

    if (!is_array($int) || count($int) < 2) {
        $err[] = 'Selectionnez 2 centres';
    }

    if (!isset($_FILES['justificatif']) || $_FILES['justificatif']['error'] !== UPLOAD_ERR_OK) {
        $err[] = 'Fichier requis';
    } else {
        $ext = strtolower(pathinfo($_FILES['justificatif']['name'], PATHINFO_EXTENSION));
        $sz = (int) $_FILES['justificatif']['size'];
        
        if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'])) {
            $err[] = 'Format invalide';
        }
        if ($sz > 2097152) {
            $err[] = 'Fichier trop grand';
        }
    }

    if (empty($err)) {
        $chk = $pdo->prepare('SELECT id_user FROM utilisateur WHERE email = ? OR login = ?');
        $chk->execute([$e, $l]);
        
        if ($chk->fetch()) {
            $err[] = 'Utilisateur existe';
        } else {
            $dir = __DIR__ . '/uploads/';
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $fname = time() . '_' . $ext;
            $dest = $dir . $fname;
            $rel = 'uploads/' . $fname;

            if (!move_uploaded_file($_FILES['justificatif']['tmp_name'], $dest)) {
                $err[] = 'Erreur upload';
            } else {
                $int_str = implode(', ', $int);
                
                $ins = $pdo->prepare(
                    'INSERT INTO utilisateur 
                    (nom, prenom, email, login, mdp, statut, code_etudiant, motivation, justificatif, centres_interet, est_actif)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
                );

                $ins->execute([
                    $n, $p, $e, $l, $m, $s,
                    $c ?: null,
                    $mot ?: 'Neant',
                    $rel,
                    $int_str
                ]);

                $ok = 'Inscription reussie';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h2>Inscription</h2>

    <?php if (!empty($err)): ?>
        <div class="alert error">
            <?php foreach ($err as $e): ?>
                <p><?php echo htmlspecialchars($e); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($ok): ?>
        <div class="alert success"><?php echo htmlspecialchars($ok); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Nom <input type="text" name="nom" required></label>
        <label>Prenom <input type="text" name="prenom" required></label>
        <label>Email <input type="email" name="email" required></label>
        <label>Login <input type="text" name="login" required></label>
        <label>Mot de passe <input type="password" name="mdp" required></label>
        
        <label>Statut
            <select name="statut" required>
                <option>Etudiant</option>
                <option>Enseignant</option>
                <option>Public</option>
            </select>
        </label>

        <label>Code etudiant <input type="text" name="code_etudiant"></label>
        <label>Motivation <textarea name="motivation" rows="2"></textarea></label>

        <fieldset>
            <legend>Centres (2 min)</legend>
            <label><input type="checkbox" name="centres_interet[]" value="Tech"> Tech</label>
            <label><input type="checkbox" name="centres_interet[]" value="Innov"> Innovation</label>
            <label><input type="checkbox" name="centres_interet[]" value="Startup"> Startup</label>
            <label><input type="checkbox" name="centres_interet[]" value="Culture"> Culture</label>
            <label><input type="checkbox" name="centres_interet[]" value="Sport"> Sport</label>
        </fieldset>

        <label>Fichier (pdf/jpg/png) <input type="file" name="justificatif" required></label>
        
        <button type="submit">S'inscrire</button>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
