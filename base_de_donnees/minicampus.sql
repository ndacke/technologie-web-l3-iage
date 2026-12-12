-- MiniCampus : la base de données
-- À exécuter dans phpMyAdmin (onglet SQL) ou avec : mysql -u root < minicampus.sql

CREATE DATABASE IF NOT EXISTS minicampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE minicampus;

DROP TABLE IF EXISTS etudiants;

CREATE TABLE etudiants (
    idEtudiant     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomEtudiant    VARCHAR(100) NOT NULL,
    prenomEtudiant VARCHAR(100) NOT NULL,
    matricule      VARCHAR(20)  NOT NULL UNIQUE,
    classe         VARCHAR(20)  NOT NULL
);

INSERT INTO etudiants (nomEtudiant, prenomEtudiant, matricule, classe) VALUES
    ('Diop',   'Fatou',  'ETU-001', 'L3 LGL'),
    ('Sow',    'Moussa', 'ETU-002', 'L3 LGL'),
    ('Ndiaye', 'Awa',    'ETU-003', 'L3 LRT'),
    ('Fall',   'Cheikh', 'ETU-004', 'L3 LRT');
