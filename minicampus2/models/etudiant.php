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
function updateEtudiant($connexion, $id)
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

function findEtudiant($connexion, $id)
{
    $query = mysqli_prepare($connexion, "SELECT * FROM etudiant WHERE idEtudiant = ?");
    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);
    $etudiant = mysqli_fetch_assoc(mysqli_stmt_get_result($query));
    return $etudiant;
}

function delete($connexion, $id){
    $query = mysqli_prepare($connexion, "DELETE FROM etudiant WHERE idEtudiant = ? ");
    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);
}

function generateMatricule($connexion){
    // $resultat = mysqli_query($connexion, "SELECT * FROM etudiant ORDER BY matricule DESC LIMIT 1 ");
     //$etudiants = mysqli_fetch_all($resultat, MYSQLI_ASSOC);
    //  $dernierEtudiant = $etudiants[0];
    $resultat = mysqli_query($connexion, "SELECT MAX(matricule) as dernier FROM etudiant ");
    $dernierMatriculeEtudiant = mysqli_fetch_assoc($resultat)["dernier"];
    $numero = $dernierMatriculeEtudiant === null ? 1 : (int)substr($dernierMatriculeEtudiant, 4) + 1; // 6 7 8
    return "ETU-" . str_pad($numero, 3, "0", STR_PAD_LEFT);
}
