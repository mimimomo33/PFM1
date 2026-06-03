<?php
/**
 * Fichier : config/connexion.php
 * Objectif : Créer et exposer une instance PDO connectée à la base de données MySQL.
 * Comportements clés :
 *  - Construit un objet PDO ($pdo) en UTF-8 avec les attributs recommandés
 *  - En cas d'échec de connexion, termine avec un message d'erreur sécurisé
 * Remarque : Ce fichier doit contenir uniquement la logique de connexion (pas de logique métier).
 */
/**
 * PDO database connection (MySQL)
 * Uses UTF-8 and exceptions for robust error handling.
 */

$host = '127.0.0.1';
$dbname = 'eventmanagement';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()));
}
