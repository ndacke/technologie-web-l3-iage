-- MiniCampus : la base de données de la séance 2
-- À exécuter dans phpMyAdmin (onglet SQL) ou avec : mysql -u root < minicampus.sql

CREATE DATABASE IF NOT EXISTS minicampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE minicampus;

DROP TABLE IF EXISTS etudiants;

CREATE TABLE etudiants (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    matricule  VARCHAR(20)  NOT NULL UNIQUE,
    prenom     VARCHAR(100) NOT NULL,
    nom        VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    classe     VARCHAR(20)  NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO etudiants (matricule, prenom, nom, email, classe) VALUES
    ('ETU-001', 'Fatou',  'Diop',   'fatou.diop@exemple.sn',   'L3 LGL'),
    ('ETU-002', 'Moussa', 'Sow',    'moussa.sow@exemple.sn',   'L3 LGL'),
    ('ETU-003', 'Awa',    'Ndiaye', 'awa.ndiaye@exemple.sn',   'L3 LRT'),
    ('ETU-004', 'Cheikh', 'Fall',   'cheikh.fall@exemple.sn',  'L3 LRT');
