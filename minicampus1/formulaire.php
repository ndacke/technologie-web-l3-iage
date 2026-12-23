<?php
require "db.php";

$classes = ["L3 LGL", "L3 LRT", "M1 MDS"];
$champs = ["matricule" => "Matricule", "prenomEtudiant" => "Prénom", "nomEtudiant" => "Nom", "emailEtudiant" => "E-mail"];

//recupération id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$etudiant = ["matricule" => "", "prenomEtudiant" => "", "nomEtudiant" => "", "emailEtudiant" => "", "classe" => ""];
$titre = $id === 0 ? 'Ajouter un étudiant' : "Modification d'un étudiant";
$action = $id === 0 ? 'formulaire.php' : "formulaire.php?id=$id";

//recupération d'un étudiant
if ($id > 0) {
    $query = mysqli_prepare($connexion, "SELECT * FROM etudiant WHERE idEtudiant = ?");
    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);
    $etudiant = mysqli_fetch_assoc(mysqli_stmt_get_result($query));
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //ajout d'un étudiant
    if ($id === 0) {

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
        header("Location: index.php?message=ajoute");
    } else {
        //MODIFICATION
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
         header("Location: index.php?message=modifie");
    }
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
        <h1 class="h3 mb-3"><?= $titre ?></h1>
        <form method="post" action="<?=  $action ?>">
            <?php foreach ($champs as $champ => $libelle): ?>
                <div class="mb-3">
                    <label class="form-label" for="<?= $champ ?>"><?= $libelle ?></label>
                    <input required class="form-control <?= isset($erreurs[$champ]) ? "is-invalid" : "" ?>" type="text"
                        id="<?= $champ ?>" name="<?= $champ ?>" value="<?= $etudiant[$champ] ?>">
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
                        <option <?= $classe === $etudiant['classe'] ? 'selected' : "" ?>><?= htmlspecialchars($classe) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="btn btn-primary" type="submit">Enregistrer</button>
            <a class="btn btn-danger" href="index.php">Annuler</a>
        </form>
    </main>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>