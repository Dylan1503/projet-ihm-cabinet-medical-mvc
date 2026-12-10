-- =========================================================================
-- Projet d'IHM : Gestion d'un Cabinet Médical
-- Auteur : Étudiant en Licence Informatique
-- Script de création de la base de données MySQL
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `gestion_patients` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gestion_patients`;

-- 1. Table des Utilisateurs (Administrateurs & Secrétaires)
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `login` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nom` VARCHAR(50) NOT NULL,
  `prenom` VARCHAR(50) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Table des Patients
CREATE TABLE IF NOT EXISTS `patient` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `numero_patient` VARCHAR(20) NOT NULL UNIQUE,
  `nom` VARCHAR(50) NOT NULL,
  `prenom` VARCHAR(50) NOT NULL,
  `sexe` ENUM('M', 'F') NOT NULL,
  `date_naissance` DATE NOT NULL,
  `adresse` VARCHAR(255) NOT NULL,
  `telephone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Table des Rendez-vous
CREATE TABLE IF NOT EXISTS `rendez_vous` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `date_rdv` DATE NOT NULL,
  `heure_rdv` TIME NOT NULL,
  `motif` VARCHAR(255) NOT NULL,
  `statut` ENUM('Confirmé', 'En attente', 'Annulé') NOT NULL DEFAULT 'En attente',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `patient`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Table des Consultations
CREATE TABLE IF NOT EXISTS `consultation` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `rendez_vous_id` INT NOT NULL,
  `patient_id` INT NOT NULL,
  `date_consultation` DATE NOT NULL,
  `symptomes` TEXT NOT NULL,
  `diagnostic` TEXT NOT NULL,
  `prescription` TEXT NOT NULL,
  `notes` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`rendez_vous_id`) REFERENCES `rendez_vous`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`patient_id`) REFERENCES `patient`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Table des Paiements
CREATE TABLE IF NOT EXISTS `paiement` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `consultation_id` INT NULL,
  `montant` DECIMAL(10, 2) NOT NULL,
  `date_paiement` DATE NOT NULL,
  `mode_paiement` ENUM('Espèces', 'Carte Bancaire', 'Chèque', 'Virement') NOT NULL,
  `statut` ENUM('Payé', 'En attente', 'Impayé') NOT NULL DEFAULT 'En attente',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `patient`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`consultation_id`) REFERENCES `consultation`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =========================================================================
-- INSERTS DE JEU D'ESSAI (Données par défaut)
-- =========================================================================

-- Mot de passe par défaut : "admin" haché avec l'algorithme PASSWORD_BCRYPT de PHP
INSERT INTO `utilisateur` (`id`, `login`, `password`, `nom`, `prenom`, `role`) VALUES
(1, 'admin', '$2y$10$twsbCBAS/TvBlxXt9UR4DukrcXNTU1IBUA1a9qwiH6uDbR42te0zm', 'Martenot', 'Jean', 'Administrateur')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- Patients par défaut
INSERT INTO `patient` (`id`, `numero_patient`, `nom`, `prenom`, `sexe`, `date_naissance`, `adresse`, `telephone`, `email`) VALUES
(1, 'PAT-2026-0001', 'Dupont', 'Alice', 'F', '1992-04-12', '12 Rue de la Paix, Paris', '0612345678', 'alice.dupont@email.com'),
(2, 'PAT-2026-0002', 'Martin', 'Thomas', 'M', '1985-11-23', '45 Avenue de la République, Lyon', '0687654321', 'thomas.martin@email.com'),
(3, 'PAT-2026-0003', 'Lefebvre', 'Sophie', 'F', '1960-07-02', '8 Villa des Roses, Lille', '0722334455', 'sophie.lef@email.com')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- Rendez-vous par défaut
INSERT INTO `rendez_vous` (`id`, `patient_id`, `date_rdv`, `heure_rdv`, `motif`, `statut`) VALUES
(1, 1, CURRENT_DATE(), '10:00:00', 'Checkup Annuel', 'Confirmé'),
(2, 2, CURRENT_DATE(), '14:30:00', 'Douleur thoracique', 'Confirmé'),
(3, 3, DATE_ADD(CURRENT_DATE(), INTERVAL 1 DAY), '09:15:00', 'Renouvellement ordonnance', 'En attente')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- Consultations par défaut
INSERT INTO `consultation` (`id`, `rendez_vous_id`, `patient_id`, `date_consultation`, `symptomes`, `diagnostic`, `prescription`, `notes`) VALUES
(1, 1, 1, CURRENT_DATE(), 'Tension normale, fatigue passagère.', 'Fatigue saisonnière', 'Magnésium 300mg pendant 30 jours, repos.', 'Patient à revoir si la fatigue persiste.'),
(2, 2, 2, CURRENT_DATE(), 'Point de douleur au milieu de la poitrine d''intensité 4/10.', 'Angine de poitrine légère à surveiller', 'Cardiocalm 1 comp le matin, ECG de contrôle requis.', 'Envoyé chez le cardiologue pour un test d''effort.')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- Paiements par défaut
INSERT INTO `paiement` (`id`, `patient_id`, `consultation_id`, `montant`, `date_paiement`, `mode_paiement`, `statut`) VALUES
(1, 1, 1, 25.00, CURRENT_DATE(), 'Carte Bancaire', 'Payé'),
(2, 2, 2, 50.00, CURRENT_DATE(), 'Espèces', 'Payé'),
(3, 3, NULL, 25.00, DATE_ADD(CURRENT_DATE(), INTERVAL 1 DAY), 'Chèque', 'En attente')
ON DUPLICATE KEY UPDATE `id`=`id`;
