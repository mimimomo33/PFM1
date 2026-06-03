Objectif de ce document
Ce fichier définit strictement ce qui est autorisé et ce qui est interdit pour le développement du projet de fin de module EventManagement.Toute technique, fonction, ou patron non listé ici est hors périmètre et ne doit pas être utilisé.

1. Langage autorisé
PHP procédural uniquement (pas de POO, pas de classes, pas d'interfaces, pas de traits)
HTML5 pour la structure des pages
CSS3 pour le style (dans des fichiers .css séparés ou dans des balises <style>)
JavaScript est toléré uniquement pour des comportements mineurs côté client (ex: afficher/masquer un champ dynamiquement), mais pas pour la logique métier
SQL pour les requêtes de base de données
2. Environnement de développement
Serveur local : WAMP, XAMPP, ou MAMP
Tous les fichiers .php et .html doivent être placés dans www/ (WAMP) ou htdocs/ (XAMPP)
SGBD : MySQL 8.x
Éditeur : VS Code, Notepad++, ou PHPStorm
Aucun framework PHP (pas de Laravel, Symfony, CodeIgniter, etc.)
Aucun template engine (pas de Twig, Blade, etc.)
Aucun gestionnaire de paquets (pas de Composer)
Aucun système de build (pas de npm, webpack, etc.)
3. Fonctions PHP autorisées
3.1 Variables et types
Fonction	Usage autorisé
isset($var)	Vérifier qu'une variable est définie et non null
empty($var)	Vérifier qu'une variable est vide
gettype($var)	Obtenir le type d'une variable
settype($var, $type)	Forcer le type d'une variable
is_int($var)	Vérifier si c'est un entier
is_string($var)	Vérifier si c'est une chaîne
is_float($var)	Vérifier si c'est un flottant
is_array($var)	Vérifier si c'est un tableau
is_numeric($var)	Vérifier si c'est numérique
is_bool($var)	Vérifier si c'est un booléen
is_null($var)	Vérifier si c'est null
3.2 Chaînes de caractères
Fonction	Usage autorisé
htmlspecialchars($str)	OBLIGATOIRE avant tout affichage de données utilisateur dans le HTML (protection XSS)
explode($sep, $str)	Découper une chaîne (ex: validation email avec @)
implode($glue, $array)	Joindre les éléments d'un tableau en chaîne (ex: construction de placeholders SQL)
strlen($str)	Longueur d'une chaîne
3.3 Tableaux
Fonction	Usage autorisé
count($tab)	Nombre d'éléments d'un tableau
in_array($needle, $haystack)	Vérifier si une valeur existe dans un tableau (ex: vérifier extension fichier, vérifier si événement déjà dans le panier)
array_search($needle, $haystack)	Trouver l'indice/clé d'une valeur (ex: retrouver un événement dans le panier pour le supprimer)
array_values($tab)	Réindexer un tableau après un unset (ex: réindexer le panier)
array_fill($start, $num, $value)	Remplir un tableau (ex: générer des ? pour une requête IN)
unset($tab[$index])	Supprimer un élément d'un tableau (ex: retirer un événement du panier)
3.4 Dates et nombres
Fonction	Usage autorisé
date($format, $timestamp)	Formater une date pour l'affichage
strtotime($str)	Convertir une chaîne date en timestamp
time()	Timestamp actuel (ex: préfixer un nom de fichier uploadé)
number_format($num, $decimals, $dec_point, $thousands_sep)	Formater un prix pour l'affichage (ex: 100.50 → 100,50 DH)
rand($min, $max)	Générer un entier aléatoire (ex: numéro de dossard)
3.5 Fichiers
Fonction	Usage autorisé
move_uploaded_file($tmp, $dest)	Déplacer un fichier uploadé vers sa destination finale
pathinfo($file, PATHINFO_EXTENSION)	Obtenir l'extension d'un fichier
file_exists($path)	Vérifier si un fichier existe sur le serveur
unlink($path)	Supprimer un fichier du serveur
3.6 Sessions et Cookies
Fonction	Usage autorisé
session_start()	Démarrer/restaurer une session — obligatoire en haut de chaque fichier utilisant $_SESSION
session_destroy()	Détruire la session (déconnexion)
setcookie($name, $value, $expires)	Créer un cookie côté client
3.7 Validation
Fonction	Usage autorisé
filter_var($email, FILTER_VALIDATE_EMAIL)	Valider le format d'un email
filter_var($age, FILTER_VALIDATE_INT)	Valider qu'un entier est bien un entier
3.8 En-têtes HTTP
Fonction	Usage autorisé
header("Location: page.php")	Rediriger vers une autre page — toujours suivi de exit()
3.9 Inclusion de fichiers
Fonction	Usage autorisé
require_once("fichier.php")	Inclure le fichier de connexion PDO (une seule fois, arrêt si introuvable)
4. Fonctions PHP INTERDITES
Les fonctions suivantes n'ont pas été vues en cours et ne doivent pas être utilisées :

mysqli_* (toute la famille mysqli — on utilise PDO uniquement)
Toute fonction de hachage : password_hash(), password_verify(), md5(), sha1() — les mots de passe sont stockés en clair dans ce projet (comme dans les TP)
Toute fonction liée à la POO : new class{}, extends, implements, -> (sauf pour PDO : $pdo->prepare())
json_encode(), json_decode() — pas de manipulation JSON
curl_* — pas d'appels d'API externes
mail() — pas d'envoi d'emails
Toute fonction de gestion d'erreurs avancée : try/catch (sauf pour la connexion PDO où c'est dans le cours), throw, set_exception_handler
Fonctions de manipulation avancée de tableaux : array_map(), array_filter(), array_reduce(), array_walk()
Expressions régulières : preg_match(), preg_replace() — utiliser explode(), substr(), strpos() à la place
5. Variables superglobales autorisées
Variable	Contexte d'utilisation
$_POST	Récupérer les données d'un formulaire envoyé en POST
$_GET	Récupérer un paramètre depuis l'URL (ex: ?id=3)
$_SESSION	Stocker les données de session (login, rôle, panier)
$_COOKIE	Lire un cookie côté serveur
$_SERVER["REQUEST_METHOD"]	Vérifier si la requête est POST ou GET
$_FILES	Récupérer les informations d'un fichier uploadé (name, type, size, tmp_name, error)

6. PDO — Méthodes autorisées
Uniquement les méthodes vues dans le cours et les TP :

new PDO($dsn, $user, $pass)                    // Instanciation de la connexion $pdo->setAttribute($attr, $value)              // Configurer le mode d'erreur $pdo->query($sql)                              // Exécuter une requête sans paramètre $pdo->prepare($sql)                            // Préparer une requête avec paramètres $stmt->execute([$param1, $param2, ...])        // Exécuter une requête préparée $stmt->fetch()                                 // Récupérer une seule ligne (tableau associatif ou false) $stmt->fetchAll()                              // Récupérer toutes les lignes (tableau de tableaux associatifs)
Requêtes SQL autorisées

SELECT        -- avec WHERE, ORDER BY, LIMIT, INNER JOIN, IN(?)
INSERT INTO   -- avec VALUES(?, ?, ...)
UPDATE        -- avec SET et WHERE
DELETE        -- avec WHERE
NOW()         -- fonction SQL pour la date courante
CURDATE()     -- fonction SQL pour la date courante (sans heure)

Requêtes SQL INTERDITES
CREATE TABLE, ALTER TABLE, DROP TABLE dans le code PHP (la structure se fait dans database.sql)
Procédures stockées, triggers, vues
Sous-requêtes imbriquées complexes (pas vues en cours)
GROUP BY, HAVING (pas nécessaires pour ce projet et pas centrés en cours)

7. Structures de contrôle autorisées

if / else / elseif
switch / case / default / break
for
while
do...while
foreach ($tab as $valeur)
foreach ($tab as $cle => $valeur)
break       // sortir d'une boucle ou d'un switch
continue    // passer à l'itération suivante
INTERDIT : match (PHP 8+, pas vu en cours), goto.

8. Opérateurs autorisés
Catégorie
Opérateurs
Affectation	=, .=, +=, -=, *=, /=, %=
Comparaison	==, ===, !=, !==, <, >, <=, >=
Logique	&& (ou and), || (ou or), !
Concaténation	.
Null coalescent	?? (ex: $_POST['login'] ?? '')
Ternaire	? : (ex: $x = isset($y) ? $y : 'defaut')

9. HTML — Éléments autorisés
Formulaires
<form> avec attributs : action, method, enctype="multipart/form-data"
<input> avec types : text, password, submit, reset, radio, checkbox, file, date, number, hidden
<select>, <option>, <textarea>
Attribut required pour les champs obligatoires
Attribut name (obligatoire pour récupérer en PHP)
Attribut accept sur <input type="file"> pour limiter les extensions
Tableaux
<table>, <thead>, <tbody>, <tfoot>
<tr>, <th>, <td>
Autres
<div>, <span>, <p>, <h1> à <h6>, <a>, <img>, <br>, <hr>
<ul>, <ol>, <li>
Attributs : class, id, href, src, alt, style (en ligne si nécessaire)
10. CSS — Propriétés autorisées
Toute propriété CSS3 standard est autorisée pour l'ergonomie :

Mise en page : display (flex, block, inline), margin, padding, width, max-width
Texte : font-family, font-size, font-weight, color, text-align, text-decoration
Fond et bordures : background-color, border, border-radius, box-shadow
Modèle de boîte : box-sizing: border-box
INTERDIT : CSS Grid avancé (pas vu), animations CSS complexes, media queries avancées (si non vues).

dossier_projet/
├── admin/
│   ├── admin_evenements.php            # CRUD admin - liste
│   ├── ajouter_evenement.php           # CRUD admin - formulaire ajout
│   ├── modifier_evenement.php          # CRUD admin - formulaire pré-rempli
│   ├── supprimer_evenement.php         # CRUD admin - DELETE
│   ├── traiter_ajout_evenement.php     # CRUD admin - INSERT
│   └── traiter_modification_evenement.php # CRUD admin - UPDATE
├── assets/
│   └── css/
│       └── style.css                   # Feuille de style globale
├── auth/
│   ├── connecter_utilisateur.php       # Traitement POST + SELECT + session
│   ├── connexion.php                   # Instanciation PDO (require_once dans les autres fichiers)
│   ├── deconnexion.php                 # session_destroy()
│   ├── inscription.html                # Formulaire HTML d'inscription
│   ├── inscrire_utilisateur.php        # Traitement POST + validation + INSERT + upload
│   └── login.html                      # Formulaire HTML de connexion
├── cart/
│   ├── ajouter_au_panier.php           # GET + manipulation $_SESSION['panier']
│   ├── confirmer_inscription.php       # INSERT inscription + vidage panier
│   ├── panier.php                      # Affichage du panier (session)
│   └── retirer_du_panier.php           # GET + suppression dans $_SESSION['panier']
├── database/
│   └── database.sql                    # Script SQL de création des tables et données initiales
├── includes/
│   ├── footer.php                      # Pied de page HTML commun
│   └── header.php                      # En-tête HTML commun (avec session_start et nav)
├── pages/
│   ├── afficher_evenements.php         # SELECT événements + affichage
│   └── historique.php                  # SELECT JOIN + affichage
└── uploads/                            # Dossier pour les fichiers uploadés (doit exister)

Règles d'architecture
Un fichier = un rôle clair (pas de fichiers fourre-tout)
Pas de routing : chaque fichier est appelé directement par son URL
Pas de contrôleur frontal (pas de index.php?action=xxx)
Pas de séparation MVC stricte : le HTML et le PHP sont mélangés dans le même fichier (comme dans les TP)
connexion.php est le seul fichier contenant l'instanciation PDO
header.php contient le session_start() et la navigation
footer.php ferme les balises HTML
12. Règles de sécurité obligatoires
htmlspecialchars() doit être appliqué à toute donnée provenant de l'utilisateur ou de la base de données avant de l'afficher dans le HTML
Les requêtes SQL doivent utiliser exclusivement des requêtes préparées avec prepare() + execute() — jamais de concaténation directe de variables SQL
Le fichier connexion.php contient les identifiants de la base — il ne doit pas contenir de logique métier
Les fichiers uploadés doivent être validés : extension (pathinfo + in_array), taille ($_FILES['size']), absence d'erreur ($_FILES['error'] == 0), puis déplacés avec move_uploaded_file()
Chaque page protégée doit vérifier isset($_SESSION['login']) en haut du fichier et rediriger vers login.html si ce n'est pas le cas
Les pages admin doivent vérifier $_SESSION['role'] == 'admin' en plus de la connexion
13. Règles de validation des formulaires
Conformément au TP3, toute soumission de formulaire doit suivre ce processus :

Présence : vérifier avec empty() ou isset() que les champs obligatoires sont remplis
Nettoyage : appliquer htmlspecialchars() sur toutes les données textuelles
Format : vérifier le type et le format (ex: explode("@", $email), is_numeric(), filter_var())
Règles de gestion : appliquer les règles métier spécifiées dans l'énoncé
Collecte des erreurs : utiliser un tableau $messages = [] pour stocker tous les messages d'erreur
Affichage conditionnel : si $messages est vide → traitement succès ; sinon → afficher les erreurs

14. Gestion du panier avec les sessions
Le panier doit être implémenté avec $_SESSION['panier'] :
// Initialisation (dans connecter_utilisateur.php)
 $_SESSION['panier'] = [];

// Ajouter un événement
 $_SESSION['panier'][] = $id_event;

// Vérifier si un événement est déjà dans le panier
in_array($id_event, $_SESSION['panier'])

// Retirer un événement
 $cle = array_search($id_event, $_SESSION['panier']);
unset($_SESSION['panier'][$cle]);
 $_SESSION['panier'] = array_values($_SESSION['panier']);  // réindexer

// Vider le panier (après confirmation)
 $_SESSION['panier'] = [];

// Compter les éléments
count($_SESSION['panier'])

15. Ce qui sera évalué
D'après l'énoncé du projet, les critères sont :

Fonctionnement : l'application fait ce qui est demandé (inscription, connexion, événements, panier, confirmation, historique, admin CRUD)
Ergonomie : CSS soigné, menus de navigation, navigation cohérente entre les pages
PHP / PDO / Sessions : utilisation correcte des requêtes préparées, des sessions pour le panier et l'authentification
Schéma de base de données : tables correctes avec clés primaires, clés étrangères, moteur InnoDB
Compréhension du code : l'étudiant doit pouvoir expliquer chaque ligne de son code et répondre aux questions
⚠️ Un projet fonctionnel mais dont le code est mal compris par l'étudiant sera lourdement pénalisé.

16. Checklist de conformité
Avant de soumettre le projet, vérifier que :

 Pas une seule classe ou méthode -> (sauf $pdo->prepare(), $stmt->execute(), $stmt->fetch(), $stmt->fetchAll(), $pdo->query(), $pdo->setAttribute())
 Pas une seule fonction mysqli_*
 Pas de password_hash() ou password_verify()
 Pas de try/catch (sauf éventuellement dans connexion.php)
 Pas de preg_match() ou expressions régulières
 Pas de framework, pas de Composer, pas de npm
 Chaque fichier PHP commence par session_start() si il utilise $_SESSION
 Chaque affichage de donnée utilisateur est entouré de htmlspecialchars()
 Chaque requête SQL utilise prepare() + execute() (jamais de concaténation)
 Le panier utilise $_SESSION['panier'] (pas de table SQL pour le panier)
 Le fichier uploadé est validé et déplacé avec move_uploaded_file()
 La base utilise le moteur InnoDB avec des clés étrangères
 L'admin est protégé par la vérification du role
