<?php
require "connexion.php";

$classes = ["L3 LGL", "L3 LRT", "M1 MDS"];
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$etudiant = ["matricule" => "", "prenomEtudiant" => "", "nomEtudiant" => "", "emailEtudiant" => "", "classe" => ""];

if ($id > 0) {
    $requete = mysqli_prepare($connexion, "SELECT * FROM etudiant WHERE idEtudiant = ?");
    mysqli_stmt_bind_param($requete, "i", $id);
    mysqli_stmt_execute($requete);
    $etudiant = mysqli_fetch_assoc(mysqli_stmt_get_result($requete));

    if ($etudiant === null) {
        http_response_code(404);
        exit("Étudiant introuvable.");
    }
}

$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (["matricule", "prenomEtudiant", "nomEtudiant", "emailEtudiant", "classe"] as $champ) {
        $etudiant[$champ] = trim($_POST[$champ] ?? "");
        if ($etudiant[$champ] === "") {
            $erreurs[$champ] = "Ce champ est obligatoire.";
        }
    }
    if (!isset($erreurs["emailEtudiant"]) && !filter_var($etudiant["emailEtudiant"], FILTER_VALIDATE_EMAIL)) {
        $erreurs["emailEtudiant"] = "Adresse e-mail invalide.";
    }
    if (!isset($erreurs["classe"]) && !in_array($etudiant["classe"], $classes, true)) {
        $erreurs["classe"] = "Classe inconnue.";
    }

    if (!isset($erreurs["matricule"])) {
        $requete = mysqli_prepare($connexion, "SELECT COUNT(*) AS nombre FROM etudiant WHERE matricule = ? AND idEtudiant <> ?");
        mysqli_stmt_bind_param($requete, "si", $etudiant["matricule"], $id);
        mysqli_stmt_execute($requete);
        $ligne = mysqli_fetch_assoc(mysqli_stmt_get_result($requete));
        if ($ligne["nombre"] > 0) {
            $erreurs["matricule"] = "Ce matricule existe déjà.";
        }
    }

    if (count($erreurs) === 0) {
        if ($id === 0) {
            $requete = mysqli_prepare($connexion,
                "INSERT INTO etudiant (matricule, prenomEtudiant, nomEtudiant, emailEtudiant, classe) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($requete, "sssss",
                $etudiant["matricule"], $etudiant["prenomEtudiant"], $etudiant["nomEtudiant"], $etudiant["emailEtudiant"], $etudiant["classe"]);
            mysqli_stmt_execute($requete);
            header("Location: index.php?message=ajoute");
        } else {
            $requete = mysqli_prepare($connexion,
                "UPDATE etudiant SET matricule = ?, prenomEtudiant = ?, nomEtudiant = ?, emailEtudiant = ?, classe = ? WHERE idEtudiant = ?");
            mysqli_stmt_bind_param($requete, "sssssi",
                $etudiant["matricule"], $etudiant["prenomEtudiant"], $etudiant["nomEtudiant"], $etudiant["emailEtudiant"], $etudiant["classe"], $id);
            mysqli_stmt_execute($requete);
            header("Location: index.php?message=modifie");
        }
        exit;
    }
}

$titre = $id === 0 ? "Ajouter un étudiant" : "Modifier un étudiant";
$action = $id === 0 ? "formulaire.php" : "formulaire.php?id=" . $id;
$champs = ["matricule" => "Matricule", "prenomEtudiant" => "Prénom", "nomEtudiant" => "Nom", "emailEtudiant" => "E-mail"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titre ?> – MiniCampus</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar bg-primary mb-4" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">MiniCampus</a>
    </div>
</nav>

<main class="container" style="max-width: 640px">
    <h1 class="h3 mb-3"><?= $titre ?></h1>

    <form method="post" action="<?= $action ?>">
        <?php foreach ($champs as $champ => $libelle): ?>
            <div class="mb-3">
                <label class="form-label" for="<?= $champ ?>"><?= $libelle ?></label>
                <input class="form-control <?= isset($erreurs[$champ]) ? "is-invalid" : "" ?>" type="text"
                       id="<?= $champ ?>" name="<?= $champ ?>" value="<?= htmlspecialchars($etudiant[$champ]) ?>">
                <?php if (isset($erreurs[$champ])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($erreurs[$champ]) ?></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="mb-3">
            <label class="form-label" for="classe">Classe</label>
            <select class="form-select <?= isset($erreurs["classe"]) ? "is-invalid" : "" ?>" id="classe" name="classe">
                <option value="">-- choisir --</option>
                <?php foreach ($classes as $classe): ?>
                    <option <?= $classe === $etudiant["classe"] ? "selected" : "" ?>><?= htmlspecialchars($classe) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($erreurs["classe"])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($erreurs["classe"]) ?></div>
            <?php endif; ?>
        </div>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
        <a class="btn btn-link" href="index.php">Annuler</a>
    </form>
</main>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
