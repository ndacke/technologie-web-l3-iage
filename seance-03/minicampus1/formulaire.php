<?php
require "connexion.php";

$classes = ["L3 LGL", "L3 LRT", "M1 MDS"];
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$etudiant = ["matricule" => "", "prenom" => "", "nom" => "", "email" => "", "classe" => ""];

if ($id > 0) {
    $requete = mysqli_prepare($connexion, "SELECT * FROM etudiants WHERE id = ?");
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
    foreach (["matricule", "prenom", "nom", "email", "classe"] as $champ) {
        $etudiant[$champ] = trim($_POST[$champ] ?? "");
        if ($etudiant[$champ] === "") {
            $erreurs[$champ] = "Ce champ est obligatoire.";
        }
    }
    if (!isset($erreurs["email"]) && !filter_var($etudiant["email"], FILTER_VALIDATE_EMAIL)) {
        $erreurs["email"] = "Adresse e-mail invalide.";
    }
    if (!isset($erreurs["classe"]) && !in_array($etudiant["classe"], $classes, true)) {
        $erreurs["classe"] = "Classe inconnue.";
    }

    if (!isset($erreurs["matricule"])) {
        $requete = mysqli_prepare($connexion, "SELECT COUNT(*) AS nombre FROM etudiants WHERE matricule = ? AND id <> ?");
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
                "INSERT INTO etudiants (matricule, prenom, nom, email, classe) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($requete, "sssss",
                $etudiant["matricule"], $etudiant["prenom"], $etudiant["nom"], $etudiant["email"], $etudiant["classe"]);
            mysqli_stmt_execute($requete);
            header("Location: index.php?message=ajoute");
        } else {
            $requete = mysqli_prepare($connexion,
                "UPDATE etudiants SET matricule = ?, prenom = ?, nom = ?, email = ?, classe = ? WHERE id = ?");
            mysqli_stmt_bind_param($requete, "sssssi",
                $etudiant["matricule"], $etudiant["prenom"], $etudiant["nom"], $etudiant["email"], $etudiant["classe"], $id);
            mysqli_stmt_execute($requete);
            header("Location: index.php?message=modifie");
        }
        exit;
    }
}

$titre = $id === 0 ? "Ajouter un étudiant" : "Modifier un étudiant";
$action = $id === 0 ? "formulaire.php" : "formulaire.php?id=" . $id;
$champs = ["matricule" => "Matricule", "prenom" => "Prénom", "nom" => "Nom", "email" => "E-mail"];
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
