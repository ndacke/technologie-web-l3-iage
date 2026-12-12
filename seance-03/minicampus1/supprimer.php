<?php
require "connexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Méthode non autorisée : utilisez le bouton Supprimer.");
}

$id = (int) ($_POST["id"] ?? 0);

$requete = mysqli_prepare($connexion, "DELETE FROM etudiant WHERE idEtudiant = ?");
mysqli_stmt_bind_param($requete, "i", $id);
mysqli_stmt_execute($requete);

header("Location: index.php?message=supprime");
exit;
