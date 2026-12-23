<?php

//LISTE DES ETUDIANTS
function getEtudiants($connexion)
{
    $resultat = mysqli_query($connexion, "SELECT * FROM etudiant ");
    $etudiants = mysqli_fetch_all($resultat, MYSQLI_ASSOC);
    return $etudiants;
}

function addEtudiant($connexion)
{
    $query = mysqli_prepare(
        $connexion,
        "INSERT INTO etudiant (matricule, prenomEtudiant, nomEtudiant, emailEtudiant, classe) VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param(
        $query,
        "sssss",
        $_POST["matricule"],
        $_POST["prenomEtudiant"],
        $_POST["nomEtudiant"],
        $_POST["emailEtudiant"],
        $_POST["classe"]
    );
    mysqli_stmt_execute($query);
}

//MODIFICATION
function updateEtudiant($connexion)
{
    $query = mysqli_prepare(
        $connexion,
        "UPDATE etudiant SET matricule =?, prenomEtudiant = ? , nomEtudiant = ?, emailEtudiant = ? , classe = ? WHERE idEtudiant = ? "
    );
    mysqli_stmt_bind_param(
        $query,
        "sssssi",
        $_POST["matricule"],
        $_POST["prenomEtudiant"],
        $_POST["nomEtudiant"],
        $_POST["emailEtudiant"],
        $_POST["classe"],
        $id
    );
    mysqli_stmt_execute($query);
}

function findEtudiant() {

}
