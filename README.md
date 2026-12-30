# Technologie Web – L3 IAGE

Les supports du cours de Mme Ndacke GUEYE : présentations, guides et code des travaux pratiques.

## Récupérer les fichiers

- Pour tout télécharger : bouton vert **Code**, puis **Download ZIP**.
- Pour un seul fichier : cliquer dessus, puis sur le bouton de téléchargement en haut à droite.

## Le projet du semestre

[Présentation du projet MiniCampus (PDF)](projet/MINICAMPUS_description_du_projet.pdf) : les objectifs, les règles de gestion, les tables, les fonctionnalités et les étapes.

## La base de données

Le fichier [base_de_donnees/minicampus.sql](base_de_donnees/minicampus.sql) crée la base `minicampus` et la table `etudiant` (`idEtudiant`, `prenomEtudiant`, `nomEtudiant`, `emailEtudiant`, `matricule`, `classe`) avec 4 étudiants. Dans phpMyAdmin, onglet **SQL** : coller son contenu, puis **Exécuter**.

## Bootstrap

Le dossier [bootstrap](bootstrap) contient Bootstrap 5.3.3, utilisable sans Internet. Le copier à côté de `index.php`, puis :

- dans `<head>` : `<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">`
- avant `</body>` : `<script src="bootstrap/js/bootstrap.bundle.min.js"></script>`

## Les séances

| Séance | Contenu | Fichiers |
|---|---|---|
| 1 | Le backend, PHP, la POO, les API REST, les installations | [Présentation](seance-01/SEANCE_01_notions_php_poo_backend_installations.pdf) · [exemples](seance-01/exemples) |
| 3 | MiniCampus en PHP simple : lister, ajouter, modifier, supprimer | [Guide minicampus1](seance-03/GUIDE_L3_IAGE_minicampus1.pdf) · [Guide minicampus2, MVC](seance-03/GUIDE_L3_IAGE_minicampus2.pdf) · [kit de départ](seance-03/kit_depart) · [code minicampus1](seance-03/minicampus1) |
| 5 | Exercice : le CRUD de la table produit en MVC | [Énoncé](seance-05/EXERCICE_CRUD_produit_MVC_L3_IAGE.pdf) |

## Lancer MiniCampus

1. Copier le dossier `minicampus1` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL dans XAMPP.
3. Dans phpMyAdmin, onglet **SQL** : exécuter le contenu de `minicampus.sql`.
4. Ouvrir `http://localhost/minicampus1/`.


## Le projet fait en classe

Le dossier [minicampus1](minicampus1) contient le projet tel qu’il est en classe (lister, ajouter, modifier, supprimer). Le copier dans `C:\xampp\htdocs\`, exécuter son fichier `minicampus.sql`, puis ouvrir `http://localhost/minicampus1/`.

Le dossier [minicampus2](minicampus2) contient le même projet rangé en modèle, vues et contrôleur, dans l’état de la séance (la liste). Le copier dans `C:\xampp\htdocs\`, puis ouvrir `http://localhost/minicampus2/`.
