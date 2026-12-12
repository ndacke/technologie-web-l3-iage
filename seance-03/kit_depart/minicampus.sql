-- MiniCampus : la base de données
-- À exécuter dans phpMyAdmin (onglet SQL) ou avec : mysql -u root < minicampus.sql

CREATE DATABASE IF NOT EXISTS minicampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE minicampus;

DROP TABLE IF EXISTS etudiants;

CREATE TABLE etudiants (
    idEtudiant     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomEtudiant    VARCHAR(100) NOT NULL,
    prenomEtudiant VARCHAR(100) NOT NULL,
    emailEtudiant  VARCHAR(150) NOT NULL,
    matricule      VARCHAR(20)  NOT NULL UNIQUE,
    classe         VARCHAR(20)  NOT NULL
);

INSERT INTO etudiants (nomEtudiant, prenomEtudiant, emailEtudiant, matricule, classe) VALUES
    ('Diop',   'Fatou',  'fatou.diop@exemple.sn',  'ETU-001', 'L3 LGL'),
    ('Sow',    'Moussa', 'moussa.sow@exemple.sn',  'ETU-002', 'L3 LGL'),
    ('Ndiaye', 'Awa',    'awa.ndiaye@exemple.sn',  'ETU-003', 'L3 LRT'),
    ('Fall',   'Cheikh', 'cheikh.fall@exemple.sn', 'ETU-004', 'L3 LRT');
