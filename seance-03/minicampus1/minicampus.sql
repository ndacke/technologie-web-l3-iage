-- MiniCampus : la base de données
-- À exécuter dans phpMyAdmin (onglet SQL) ou avec : mysql -u root < minicampus.sql

CREATE DATABASE IF NOT EXISTS minicampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE minicampus;

DROP TABLE IF EXISTS etudiant;

CREATE TABLE etudiant (
    idEtudiant     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prenomEtudiant VARCHAR(100) NOT NULL,
    nomEtudiant    VARCHAR(100) NOT NULL,
    emailEtudiant  VARCHAR(150) NOT NULL,
    matricule      VARCHAR(20)  NOT NULL UNIQUE,
    classe         VARCHAR(20)  NOT NULL
);

INSERT INTO etudiant (prenomEtudiant, nomEtudiant, emailEtudiant, matricule, classe) VALUES
    ('Fatou',  'Diop',   'fatou.diop@exemple.sn',  'ETU-001', 'L3 LGL'),
    ('Moussa', 'Sow',    'moussa.sow@exemple.sn',  'ETU-002', 'L3 LGL'),
    ('Awa',    'Ndiaye', 'awa.ndiaye@exemple.sn',  'ETU-003', 'L3 LRT'),
    ('Cheikh', 'Fall',   'cheikh.fall@exemple.sn', 'ETU-004', 'L3 LRT');
