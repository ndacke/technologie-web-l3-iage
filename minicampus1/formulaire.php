<?php
require "db.php";

$classes = ["L3 LGL", "L3 LRT", "M1 MDS"];
$champs = ["matricule" => "Matricule", "prenomEtudiant" => "Prénom", "nomEtudiant" => "Nom", "emailEtudiant" => "E-mail"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
            $requete = mysqli_prepare($connexion,
                "INSERT INTO etudiant (matricule, prenomEtudiant, nomEtudiant, emailEtudiant, classe) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($requete, "sssss",
                $_POST["matricule"], $_POST["prenomEtudiant"], $_POST["nomEtudiant"], $_POST["emailEtudiant"], $_POST["classe"]);
            mysqli_stmt_execute($requete);
            header("Location: index.php?message=ajoute");
        
        exit;

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un étudiant – MiniCampus</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar bg-primary mb-4" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">MiniCampus</a>
    </div>
</nav>

<main class="container" style="max-width: 640px">
    <h1 class="h3 mb-3"><?= "AJOUT" ?></h1>
    <form method="post" action="formulaire.php">
        <?php foreach ($champs as $champ => $libelle): ?>
            <div class="mb-3">
                <label class="form-label" for="<?= $champ ?>"><?= $libelle ?></label>
                <input required class="form-control <?= isset($erreurs[$champ]) ? "is-invalid" : "" ?>" type="text"
                       id="<?= $champ ?>" name="<?= $champ ?>" value="">
                <?php if (isset($erreurs[$champ])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($erreurs[$champ]) ?></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="mb-3">
            <label class="form-label" for="classe">Classe</label>
            <select class="form-select" id="classe" name="classe">
                <option value="">-- choisir --</option>
                <?php foreach ($classes as $classe): ?>
                    <option><?= htmlspecialchars($classe) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
        <a class="btn btn-link" href="index.php">Annuler</a>
    </form>
</main>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
