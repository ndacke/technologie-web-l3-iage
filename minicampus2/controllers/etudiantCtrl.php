<?php

function liste($connexion)
{
    $etudiants = getEtudiants($connexion);
    $titre = "Liste des étudiants";
    //redirection vers la vue
    require "views/header.php";
    require "views/etudiants/liste.php";
    require "views/footer.php";
}

function formulaire($connexion,  $id)
{
    $classes = ["L3 LGL", "L3 LRT", "M1 MDS"];
    $champs = ["matricule" => "Matricule", "prenomEtudiant" => "Prénom", "nomEtudiant" => "Nom", "emailEtudiant" => "E-mail"];
    $titre = $id === 0 ? 'Ajouter un étudiant' : "Modification d'un étudiant";
    $action = $id === 0 ? 'index.php?action=ajouter' : "index.php?action=modifier&id=$id";
    $etudiant = ["matricule" => "", "prenomEtudiant" => "", "nomEtudiant" => "", "emailEtudiant" => "", "classe" => ""];
    $mat = "";
    if ($id > 0) {
        $etudiant = findEtudiant($connexion, $id);
        $mat = $etudiant['matricule'];
    }else{
        $mat = generateMatricule($connexion);
    }

    //redirection vers la vue
    require "views/header.php";
    require "views/etudiants/formulaire.php";
    require "views/footer.php";
}

function enregistrer($connexion, $id)
{
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if ($id !== 0) {
            updateEtudiant($connexion, $id);
            header("Location: index.php?message=modifie");
        } else {
            addEtudiant($connexion);
            header("Location: index.php?message=ajoute");
        }
    }
}

function supprimer($connexion)
{
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $id = (int)($_POST['id'] ?? 0);
        delete($connexion, $id);
        header("Location: index.php?message=supprime");
    }
}
