-- ============================================================
-- EventManagement Database Schema (PFM)
-- Engine: InnoDB | Charset: utf8mb4
-- ============================================================

CREATE DATABASE IF NOT EXISTS eventmanagement
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE eventmanagement;

-- ------------------------------------------------------------
-- Table: utilisateur
-- Stores all users (students, teachers, public, admin)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateur (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  login VARCHAR(100) NOT NULL UNIQUE,
  mdp VARCHAR(255) NOT NULL,
  statut ENUM('Etudiant','Enseignant','Public','admin') NOT NULL DEFAULT 'Public',
  code_etudiant VARCHAR(50) DEFAULT NULL,
  motivation TEXT DEFAULT NULL,
  justificatif VARCHAR(255) DEFAULT NULL,
  centres_interet TEXT DEFAULT NULL,
  est_actif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table: event
-- Stores events with dual pricing (student / public)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS event (
  id_event INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  date_event DATETIME NOT NULL,
  lieu VARCHAR(150) NOT NULL,
  prix_etudiant DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  prix_public DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  places_disponibles INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table: inscription
-- Links users to events (shopping cart confirmation target)
-- Records the actual price paid (prix_applique) at checkout
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS inscription (
  id_inscription INT AUTO_INCREMENT PRIMARY KEY,
  id_utilisateur INT NOT NULL,
  id_evenement INT NOT NULL,
  date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  prix_applique DECIMAL(10,2) NOT NULL,
  statut_inscription VARCHAR(50) NOT NULL DEFAULT 'confirmee',
  CONSTRAINT fk_inscription_user FOREIGN KEY (id_utilisateur)
    REFERENCES utilisateur(id_user)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_inscription_event FOREIGN KEY (id_evenement)
    REFERENCES event(id_event)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Admin account (password: admin123 — stored in plaintext as per TP3)
INSERT INTO utilisateur
(nom, prenom, email, login, mdp, statut, code_etudiant, motivation, justificatif, centres_interet, est_actif)
SELECT
  'Admin', 'PFM', 'admin@um5r.ac.ma', 'admin',
  'admin123',
  'admin', NULL, 'Neant', NULL, 'Administration, Gestion', 1
WHERE NOT EXISTS (
  SELECT 1 FROM utilisateur WHERE login = 'admin'
);

-- Sample events for demonstration
INSERT INTO event (titre, description, date_event, lieu, prix_etudiant, prix_public, places_disponibles)
SELECT 'Conference Intelligence Artificielle',
       'Decouvrez les dernieres avancees en IA et machine learning avec des experts du domaine.',
       '2026-07-15 09:00:00', 'Amphi Ibn Sina', 50.00, 150.00, 100
WHERE NOT EXISTS (SELECT 1 FROM event WHERE titre = 'Conference Intelligence Artificielle');

INSERT INTO event (titre, description, date_event, lieu, prix_etudiant, prix_public, places_disponibles)
SELECT 'Hackathon Innovation Digitale',
       'Un hackathon de 48h pour developper des solutions innovantes. Equipes de 3 a 5 personnes.',
       '2026-08-20 08:00:00', 'Bâtiment C', 0.00, 100.00, 50
WHERE NOT EXISTS (SELECT 1 FROM event WHERE titre = 'Hackathon Innovation Digitale');

INSERT INTO event (titre, description, date_event, lieu, prix_etudiant, prix_public, places_disponibles)
SELECT 'Seminaire Cybersecurite',
       'Formation pratique sur la securite informatique, les menaces actuelles et les bonnes pratiques.',
       '2026-09-10 14:00:00', 'Amphi Al Khwarizmi', 30.00, 80.00, 75
WHERE NOT EXISTS (SELECT 1 FROM event WHERE titre = 'Seminaire Cybersecurite');

INSERT INTO event (titre, description, date_event, lieu, prix_etudiant, prix_public, places_disponibles)
SELECT 'Workshop Design Thinking',
       'Apprenez la methodologie du Design Thinking pour resoudre des problemes complexes de maniere creative.',
       '2026-10-05 10:00:00', 'Bâtiment A', 25.00, 60.00, 40
WHERE NOT EXISTS (SELECT 1 FROM event WHERE titre = 'Workshop Design Thinking');

INSERT INTO event (titre, description, date_event, lieu, prix_etudiant, prix_public, places_disponibles)
SELECT 'Forum Entrepreneuriat Universitaire',
       'Rencontrez des entrepreneurs, investisseurs et mentors. Pitchez vos idees de startup.',
       '2026-11-12 09:30:00', 'Amphi Ibn Tofail', 0.00, 50.00, 200
WHERE NOT EXISTS (SELECT 1 FROM event WHERE titre = 'Forum Entrepreneuriat Universitaire');

UPDATE event
SET lieu = CASE titre
    WHEN 'Conference Intelligence Artificielle' THEN 'Amphi Ibn Sina'
    WHEN 'Hackathon Innovation Digitale' THEN 'Bâtiment C'
    WHEN 'Seminaire Cybersecurite' THEN 'Amphi Al Khwarizmi'
    WHEN 'Workshop Design Thinking' THEN 'Bâtiment A'
    WHEN 'Forum Entrepreneuriat Universitaire' THEN 'Amphi Ibn Tofail'
    ELSE lieu
END
WHERE titre IN (
    'Conference Intelligence Artificielle',
    'Hackathon Innovation Digitale',
    'Seminaire Cybersecurite',
    'Workshop Design Thinking',
    'Forum Entrepreneuriat Universitaire'
);
