<?php
/**
 * Fichier : connexion.php
 * Objectif : Authentifier les utilisateurs (gestion de la connexion) et créer l'état de session.
 * Comportements clés :
 *  - Traite les identifiants envoyés en POST et vérifie la table `utilisateur`
 *  - En cas de succès, stocke l'identité de l'utilisateur dans $_SESSION['user'] et initialise $_SESSION['panier']
 *  - Redirige vers events.php après une connexion réussie
 * Remarque : Les mots de passe sont comparés en clair pour ce projet pédagogique.
 */
// Start (or resume) the PHP session so authentication state can be stored across requests.
session_start();

// Load the PDO database connection configured for the project.
require_once __DIR__ . '/config/connexion.php';

// If a user is already authenticated, redirect them away from login to avoid redundant authentication.
if (isset($_SESSION['user'])) {
    // Redirect using HTTP Location header (Post/Redirect/Get style navigation control).
    header('Location: events.php');
    // Always stop execution after redirect to prevent any extra output or logic from running.
    exit;
}

// Variable used to store a user-facing authentication error message.
$err = '';

// Process login only when the form is submitted via POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read and sanitize login input (trim removes accidental spaces that cause false login failures).
    $l = trim($_POST['login'] ?? '');
    // Read submitted password (no trim to preserve exact password characters).
    $p = $_POST['mdp'] ?? '';

    // Prepared statement protects against SQL injection by separating SQL structure from user data.
    $s = $pdo->prepare('SELECT * FROM utilisateur WHERE login = ? AND est_actif = 1');
    // Bind and execute with user login parameter.
    $s->execute([$l]);
    // Fetch the matching active user row, if it exists.
    $u = $s->fetch();

    // Validate user existence and password correctness before creating authenticated session.
    if ($u && $p === $u['mdp']) {
        // Store essential user identity in session for authorization checks on other pages.
        $_SESSION['user'] = [
            // (int) cast enforces numeric type for the user id and avoids string/integer comparison issues.
            'id_user' => (int) $u['id_user'],
            'nom' => $u['nom'],
            'prenom' => $u['prenom'],
            'login' => $u['login'],
            'statut' => $u['statut']
        ];

        // Initialize shopping cart session container once; this is the persistent "panier" per logged-in user session.
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }

        // Redirect authenticated user to the events catalog.
        header('Location: events.php');
        // Stop execution immediately after redirect to guarantee clean response behavior.
        exit;
    } else {
        // Generic message avoids disclosing whether login or password was incorrect.
        $err = 'Identifiants invalides';
    }
}

// Load shared HTML header template after backend processing.
require_once __DIR__ . '/includes/header.php';
?>

<section class="card small-card">
    <h2>Connexion</h2>

    <?php if ($err): ?>
        <div class="alert error"><?php echo htmlspecialchars($err); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Login <input type="text" name="login" required autofocus></label>
        <label>Mot de passe <input type="password" name="mdp" required></label>
        <button type="submit">Connecter</button>
        <p style="text-align:center">Pas inscrit ? <a href="inscription.php">S'inscrire</a></p>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
